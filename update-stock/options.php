<?php

// Ten plik powinien być ładowany tylko w kontekście admin lub ajax_admin,
// a nie podczas regularnego ładowania wtyczki

// Obsługa formularzy tylko gdy przekazano akcję POST
if (is_admin() && isset($_POST['action'])) {
    
    // Formularz ustawień bazy danych
    if ($_POST['action'] === 'db') {
        update_option('plugin_update_stock_db_host', $_POST['host']);
        update_option('plugin_update_stock_db_name', $_POST['db_name']);
        update_option('plugin_update_stock_db_user', $_POST['user']);
        update_option('plugin_update_stock_db_password', $_POST['password']);
    }
    
    // Formularz ustawień dodatkowych
    if ($_POST['action'] === 'strict_stock') {
        $strict_mode = isset($_POST['strict_mode']) && $_POST['strict_mode'] === 'yes' ? 'yes' : 'no';
        update_option('plugin_update_stock_strict_mode', $strict_mode);
    
        update_option('plugin_update_stock_delivery_email', $_POST['delivery_email']);    
    
        $is_delivery_text_transform = isset($_POST['is_delivery_text_transform']) && $_POST['is_delivery_text_transform'] === 'yes' ? 'yes' : 'no';
        update_option('plugin_update_stock_is_delivery_text_transform', $is_delivery_text_transform);
    
        $is_delivery_form_info = isset($_POST['is_delivery_form_info']) && $_POST['is_delivery_form_info'] === 'yes' ? 'yes' : 'no';
        update_option('plugin_update_stock_is_delivery_form_info', $is_delivery_form_info);
    
        $delivery_text_transform = isset($_POST['delivery_text_transform']) ? $_POST['delivery_text_transform'] : '';
        update_option('plugin_update_stock_delivery_text_transform', $delivery_text_transform);
    }
}
