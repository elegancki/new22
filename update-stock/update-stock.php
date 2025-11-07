<?php

/**
 * Plugin Name: Aktualizacja stanów magazynowych
 * Author: Daniel Koziaraa
 * Author URI: https://danielkoziara.pl/
 */

define('UPDATE_STOCK_URL', WP_PLUGIN_URL . '/' . 'update-stock');

date_default_timezone_set('Europe/Warsaw');

// Przenosimy require options.php do miejsca, gdzie WordPress jest już w pełni załadowany
require __DIR__ . "/stock.class.php";
require __DIR__ . "/shortcodes/delivery-date.php";

class App
{
    public $stock = null;
    function __construct()
    {
        $host = get_option('plugin_update_stock_db_host');
        $db_name = get_option('plugin_update_stock_db_name');
        $user = get_option('plugin_update_stock_db_user');
        $password = get_option('plugin_update_stock_db_password');

        $this->stock = new Stock($host, $db_name, $user, $password);

        add_action('admin_menu', array($this, 'add_to_menu'));
    }

    function add_to_menu()
    {
        add_menu_page(
            __('Aktualizacja magazynu', 'update-stock'),
            __('Aktualizacja magazynu', 'update-stock'),
            'manage_options',
            'update-stock',
            array($this, 'admin_page_view'),
            'dashicons-schedule',
            100
        );
    }

    function admin_page_view()
    {
        // Ładujemy options.php tylko gdy jest to potrzebne - w panelu administracyjnym
        require_once __DIR__ . "/options.php";
        include_once(__DIR__ . "/view/index.php");
    }
}

// Inicjalizacja wtyczki po załadowaniu WordPressa i WooCommerce
function init_update_stock() {
    // Tylko sprawdzamy czy WooCommerce jest aktywny
    if (in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins')))) {
        $app = new App();

        // WAŻNE: nie aktualizujemy stanów magazynowych tutaj
    }
}
add_action('plugins_loaded', 'init_update_stock');

// Obsługa formularza aktualizacji stanów magazynowych
function handle_update_stock_form() {
    if (isset($_POST['action']) && $_POST['action'] === 'update_stock') {
        if (!current_user_can('manage_options')) {
            wp_die('Brak uprawnień');
        }

        $app = new App();
        $app->stock->update_woocommerce_stock();
    }
}
// Używamy hooka 'init', który jest wywoływany po pełnej inicjalizacji WooCommerce
add_action('init', 'handle_update_stock_form', 20);

register_activation_hook(__FILE__, 'my_activation');

function my_activation()
{
    if (!wp_next_scheduled('update_stock_products_cron')) {
        wp_schedule_event(time(), 'hourly', 'update_stock_products_cron');
    }
}

// Zmieniamy hook dla CRON-a, aby był wykonywany później
add_action('update_stock_products_cron', 'do_this_hourly');
function do_this_hourly()
{
    // Upewniamy się że WooCommerce jest w pełni załadowany
    if (function_exists('WC') && WC()->is_loaded()) {
        $app = new App();
        $app->stock->update_woocommerce_stock();
    }
}

register_deactivation_hook(__FILE__, 'my_deactivation');

function my_deactivation()
{
    wp_clear_scheduled_hook('update_stock_products_cron');
}
