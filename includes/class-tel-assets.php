<?php
/**
 * TEL_Assets
 *
 * Responsable de cargar el CSS del plugin.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class TEL_Assets {

    /**
     * Registra el hook de carga de estilos.
     */
    public function init() {
        add_action( 'wp_enqueue_scripts', array( $this, 'cargar_estilos' ) );
    }

    /**
     * Encola el CSS del plugin.
     *
     * IMPORTANTE: se carga en todo el sitio (sin condicionar por is_shop(),
     * is_product(), etc.) a propósito. Los chips de tallas pueden aparecer
     * en cualquier página donde se use el shortcode [products] o el bloque
     * de WooCommerce (home, páginas normales, Elementor, widgets...),
     * y esos contextos no son detectables de forma confiable con las
     * funciones condicionales de WooCommerce. Como el archivo pesa
     * menos de 1KB, el costo de cargarlo siempre es despreciable
     * comparado con el riesgo de que falte en algún contexto.
     */
    public function cargar_estilos() {
        wp_enqueue_style(
            'tel-tallas-en-loop',
            TEL_PLUGIN_URL . 'assets/css/tallas-en-loop.css',
            array(),
            TEL_PLUGIN_VERSION
        );
    }
}
