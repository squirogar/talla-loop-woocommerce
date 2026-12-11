<?php
/**
 * TEL_Attribute_Reader
 *
 * Responsable de leer las variaciones de un producto WooCommerce
 * y devolver la lista de tallas con stock disponible, ya ordenadas.
 * No imprime nada en pantalla — solo maneja datos.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class TEL_Attribute_Reader {

    /**
     * Nombre del atributo de talla en WooCommerce.
     * Si tu atributo es "global" (creado en Productos > Atributos),
     * el slug lleva el prefijo "pa_", ej. 'attribute_pa_talla'.
     * Si es un atributo "personalizado" (creado directo en el producto),
     * no lleva prefijo, ej. 'attribute_talla'.
     */
    private $attribute_slug = 'attribute_pa_talla';

    /**
     * Nombre de la taxonomía del atributo global, usado para traducir
     * el slug (ej. "l") al nombre real del término (ej. "L").
     * Dejar vacío ('') si el atributo es personalizado, no global.
     */
    private $taxonomy = 'pa_talla';

    /**
     * Orden de referencia para tallas alfabéticas (letras).
     * Cualquier talla no listada aquí se manda al final, en orden alfabético normal.
     */
    private $orden_letras = array(
        'XXS'  => 0,
        'XS'   => 1,
        'S'    => 2,
        'M'    => 3,
        'L'    => 4,
        'XL'   => 5,
        'XXL'  => 6,
        'XXXL' => 7,
    );

    /**
     * Devuelve las tallas disponibles (con stock) de un producto variable,
     * ya ordenadas (numérico ascendente o según tabla de letras).
     *
     * @param WC_Product $product
     * @return array Nombres de tallas disponibles, ordenados. Vacío si no aplica.
     */
    public function get_tallas_disponibles( $product ) {
        if ( ! $product instanceof WC_Product || ! $product->is_type( 'variable' ) ) {
            return array();
        }

        $variations = $product->get_available_variations();

        if ( empty( $variations ) ) {
            return array();
        }

        $tallas = array();

        foreach ( $variations as $variation ) {
            // Solo incluir si tiene stock
            if ( empty( $variation['is_in_stock'] ) ) {
                continue;
            }

            $talla_slug = isset( $variation['attributes'][ $this->attribute_slug ] )
                ? $variation['attributes'][ $this->attribute_slug ]
                : '';

            if ( '' === $talla_slug ) {
                continue;
            }

            $tallas[] = $this->resolver_nombre_talla( $talla_slug );
        }

        if ( empty( $tallas ) ) {
            return array();
        }

        usort( $tallas, array( $this, 'comparar_tallas' ) );

        return $tallas;
    }

    /**
     * Traduce el slug de una talla (ej. "l") a su nombre visible (ej. "L").
     * Si el atributo es global, busca el término real en la taxonomía.
     * Si es personalizado (sin taxonomía), devuelve el slug tal cual.
     */
    private function resolver_nombre_talla( $talla_slug ) {
        if ( empty( $this->taxonomy ) ) {
            return $talla_slug;
        }

        $term = get_term_by( 'slug', $talla_slug, $this->taxonomy );

        return $term ? $term->name : $talla_slug;
    }

    /**
     * Compara dos tallas para ordenarlas correctamente.
     * - Si ambas son numéricas (35, 40, 41.5): orden numérico ascendente.
     * - Si ambas son alfabéticas (XS, S, M, L...): orden según $orden_letras.
     * - Si se mezclan (no debería pasar en la práctica): numéricas primero.
     */
    private function comparar_tallas( $a, $b ) {
        $a_es_numero = is_numeric( $a );
        $b_es_numero = is_numeric( $b );

        if ( $a_es_numero && $b_es_numero ) {
            return $a <=> $b;
        }

        if ( ! $a_es_numero && ! $b_es_numero ) {
            $a_key = isset( $this->orden_letras[ strtoupper( $a ) ] ) ? $this->orden_letras[ strtoupper( $a ) ] : 999;
            $b_key = isset( $this->orden_letras[ strtoupper( $b ) ] ) ? $this->orden_letras[ strtoupper( $b ) ] : 999;

            if ( 999 === $a_key && 999 === $b_key ) {
                return strcasecmp( $a, $b );
            }

            return $a_key <=> $b_key;
        }

        return $a_es_numero ? -1 : 1;
    }
}
