<?php
/**
 * TEL_Renderer
 *
 * Responsable de enganchar los hooks de WooCommerce y de imprimir
 * los chips de tallas en cada contexto (loop de tienda/categoría,
 * página de producto individual). No calcula datos — se los pide
 * a TEL_Attribute_Reader.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class TEL_Renderer {

    /**
     * @var TEL_Attribute_Reader
     */
    private $attribute_reader;

    public function __construct( TEL_Attribute_Reader $attribute_reader ) {
        $this->attribute_reader = $attribute_reader;
    }

    /**
     * Registra los hooks de WordPress/WooCommerce.
     * Se llama explícitamente desde el bootstrap del plugin.
     */
    public function init() {
        add_action( 'woocommerce_after_shop_loop_item_title', array( $this, 'mostrar_tallas_loop' ), 15 );
        add_action( 'woocommerce_single_product_summary', array( $this, 'mostrar_tallas_producto' ), 6 );
    }

    /**
     * Imprime los chips de tallas disponibles en la tarjeta del loop (tienda/categoría).
     */
    public function mostrar_tallas_loop() {
        global $product;

        if ( ! $product instanceof WC_Product ) {
            return;
        }

        $tallas = $this->attribute_reader->get_tallas_disponibles( $product );
        $this->imprimir_chips( $tallas, 'loop' );
    }

    /**
     * Imprime los chips de tallas disponibles en la página de producto individual,
     * justo debajo del título (antes del precio).
     */
    public function mostrar_tallas_producto() {
        global $product;

        if ( ! $product instanceof WC_Product ) {
            return;
        }

        $tallas = $this->attribute_reader->get_tallas_disponibles( $product );
        $this->imprimir_chips( $tallas, 'producto' );
    }

    /**
     * Imprime el HTML de los chips para un contexto dado.
     *
     * @param array  $tallas   Lista de nombres de tallas ya ordenadas.
     * @param string $contexto 'loop' o 'producto', determina la clase CSS del wrapper.
     */
    private function imprimir_chips( $tallas, $contexto ) {
        if ( empty( $tallas ) ) {
            return;
        }

        $clase_wrapper = 'loop' === $contexto ? 'tel-tallas-loop' : 'tel-tallas-producto';

        echo '<div class="' . esc_attr( $clase_wrapper ) . '">';
        foreach ( $tallas as $talla ) {
            echo '<span class="tel-talla-chip">' . esc_html( $talla ) . '</span>';
        }
        echo '</div>';
    }
}
