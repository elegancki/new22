<?php

class Stock
{
    private $host, $db_name, $user, $password, $conn = null;
    
    function __construct($_host, $_db_name, $_user, $_password)
    {
        $this->host = $_host;
        $this->db_name = $_db_name;
        $this->user = $_user;
        $this->password = $_password;
    }

    function conn()
    {
        $dsn = "mysql:host={$this->host};dbname={$this->db_name}";
        $user = $this->user;
        $passwd = $this->password;

        try {
            $pdo = new PDO($dsn, $user, $passwd, array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"));
            $this->conn = $pdo;
            return true;
        } catch (Exception $e) {
            error_log('Błąd połączenia z bazą danych: ' . $e->getMessage());
            return false;
        }
    }

    function update_woocommerce_stock()
    {
        // Sprawdź czy WooCommerce jest w pełni załadowany
        if (!function_exists('WC') || !WC()->is_loaded()) {
            error_log('WooCommerce nie jest w pełni załadowany. Aktualizacja stanów magazynowych nie powiodła się.');
            return false;
        }
        
        try {
            $stock_products = $this->get_stock_products();

            foreach ($stock_products as $data) {
                $sku = $data['sku'];
                $qty = (int) $data['ilosc'];
                $product_id = $this->get_woocommerce_product_by_sku($sku);
                $strict_mode = get_option('plugin_update_stock_strict_mode') === 'yes' ? true : false;

                if ($qty > 0 && $product_id) {
                    $this->update_woocommerce_product_stock($product_id, $qty);
                } else if ($strict_mode && $product_id) {
                    $this->update_woocommerce_product_stock($product_id, $qty);
                } else if ($product_id) {
                    $this->update_woocommerce_product_stock($product_id, 2);
                }
            }
            
            return true;
        } catch (Exception $e) {
            error_log('Błąd podczas aktualizacji stanów magazynowych: ' . $e->getMessage());
            return false;
        }
    }

    function query($sql_query)
    {
        if (!$this->conn) {
            $this->conn();
        }

        try {
            $query = $this->conn->query($sql_query);
            $result = $query->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (Exception $e) {
            error_log('Błąd zapytania SQL: ' . $e->getMessage());
            return array();
        }
    }

    function get_woocommerce_product_by_sku($sku)
    {
        global $wpdb;
        $product_id = $wpdb->get_var($wpdb->prepare("SELECT post_id FROM $wpdb->postmeta WHERE meta_key='_sku' AND meta_value='%s' LIMIT 1", $sku));
        if ($product_id) {
            return (int) $product_id;
        }
        return false;
    }

    function update_woocommerce_product_stock($product_id, $qty)
    {
        // Sprawdź czy WooCommerce jest w pełni załadowany
        if (!function_exists('wc_get_product')) {
            error_log('WooCommerce nie jest w pełni załadowany. Nie można zaktualizować produktu ID: ' . $product_id);
            return false;
        }
        
        try {
            $product = wc_get_product($product_id);

            if (!$product) {
                error_log('Produkt o ID ' . $product_id . ' nie został znaleziony.');
                return false;
            }

            // Ustaw ilość
            $product->set_stock_quantity($qty);
            
            // Ustaw status
            if ($qty > 0) {
                $product->set_stock_status('instock');
            } else {
                $product->set_stock_status('outofstock');
            }
            
            // Zapisz zmiany
            $product->save();
            
            // Aktualizuj datę ostatniej aktualizacji
            update_option('plugin_update_stock_latest_update', date('Y-m-d H:i:s'));
            
            return $product;
        } catch (Exception $e) {
            error_log('Błąd podczas aktualizacji produktu ID ' . $product_id . ': ' . $e->getMessage());
            return false;
        }
    }

    function get_stock_products()
    {
        try {
            $products = $this->query('SELECT * FROM produkty;');
            update_option('plugin_update_stock_latest_data', json_encode($products));
            return $products;
        } catch (Exception $e) {
            error_log('Błąd podczas pobierania danych produktów: ' . $e->getMessage());
            return array();
        }
    }
}
