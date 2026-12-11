<?php
/**
 * Plugin Name: Tallas en Loop para WooCommerce
 * Description: Muestra las tallas disponibles (con stock) como chips en la tarjeta de producto del catálogo/categoría y en la página de producto individual, sin necesidad de escribirlas en el título. Las tallas sin stock no se muestran.
 * Version: 2.1.0
 * Author: SQR
 * Text Domain: tallas-en-loop-wc
 * Requires Plugins: woocommerce
 */

// Evita acceso directo al archivo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Constantes útiles para rutas y URLs, usadas por los demás módulos
define( 'TEL_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'TEL_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'TEL_PLUGIN_VERSION', '2.1.0' );

/**
 * Carga los módulos del plugin y lo inicializa,
 * solo si WooCommerce está activo.
 */
function tel_inicializar_plugin() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        add_action( 'admin_notices', 'tel_aviso_woocommerce_requerido' );
        return;
    }

    require_once TEL_PLUGIN_DIR . 'includes/class-tel-attribute-reader.php';
    require_once TEL_PLUGIN_DIR . 'includes/class-tel-renderer.php';
    require_once TEL_PLUGIN_DIR . 'includes/class-tel-assets.php';

    $attribute_reader = new TEL_Attribute_Reader();
    $renderer          = new TEL_Renderer( $attribute_reader );
    $assets            = new TEL_Assets();

    $renderer->init();
    $assets->init();
}
add_action( 'plugins_loaded', 'tel_inicializar_plugin' );

/**
 * Aviso en el admin si WooCommerce no está activo.
 */
function tel_aviso_woocommerce_requerido() {
    echo '<div class="notice notice-error"><p><strong>Tallas en Loop para WooCommerce</strong> requiere que WooCommerce esté instalado y activo.</p></div>';
}
