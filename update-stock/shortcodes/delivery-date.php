<?php

function get_row_data_by_sku(string $sku): object|false
{
    $data = get_option('plugin_update_stock_latest_data');
    if ($data) {
        $data = json_decode($data);
        foreach ($data as $item) {
            if ($item->sku === $sku) return $item;
        }
    }
    return false;
}

function get_html_box_info_product(): string
{
    global $wp;
    $current_link = home_url($wp->request);
    $to = get_option('plugin_update_stock_delivery_email');

    // Pobierz SKU produktu
    $product = wc_get_product(get_the_ID());
    $sku = $product ? $product->get_sku() : '';

    $html = '
        <style>
            .question_product {
                display: flex;
                flex-wrap: wrap;
            }
            .question_product input {
                width: 100%;
                padding: 5px 10px;
            }
            .question_product input[type="submit"]:hover {
                cursor: pointer;
            }
            .question_product textarea {
                width: 100%;
                padding: 5px 10px;
            }
        </style>
        <form action="' . UPDATE_STOCK_URL . '/info-email.php" style="width: 100%;max-width: initial;" class="question_product" method="POST">
            <input style="margin-bottom: 10px;" type="text" name="name" placeholder="' . esc_attr__('Imię', 'update-stock') . '" required="">
            <input style="margin-bottom: 10px;" type="email" name="email" placeholder="' . esc_attr__('Email', 'update-stock') . '" required="">
            <input type="hidden" name="product_question">
            <input type="hidden" name="product_id" value="' . esc_attr(get_the_ID()) . '">
            <input type="hidden" name="sku" value="' . esc_attr($sku) . '">
            <input type="hidden" name="to" value="' . esc_attr($to) . '">
            <input type="hidden" name="question_product" value="' . esc_url($current_link) . '">
            <input type="hidden" name="name_product" value="' . esc_attr(get_the_title()) . '">
            <textarea style="margin-bottom: 10px; height: 70px;" name="message" rows="3" cols="10" placeholder="' . esc_attr__('Ile mat potrzebujesz, masz dodatkowe pytania?', 'update-stock') . '" required=""></textarea>
            <input style="display: block; width: 100%; padding: 10px; cursor: pointer; border: none; outline: none; background: #ffcd38; color: #000; letter-spacing: 1px;" type="submit" value="' . esc_attr__('WYŚLIJ', 'update-stock') . '">
        </form>
    ';
    if (isset($_GET['sent']) && $_GET['sent'] === 'true') {
        $html = '<p style="width: 100%; max-width: initial; background: #ffcd38; padding: 10px 20px; text-align: center; color: #000;">' . esc_html__('Dziękujemy za przesłanie formularza, przedstawimy ofertę najszybciej jak to możliwe.', 'update-stock') . '</p>';
    }
    return $html;
}

function delivery_text_transform(object $data): string
{
    $result = '';
    $is_show_text = get_option('plugin_update_stock_is_delivery_text_transform') === 'yes';
    $text = get_option('plugin_update_stock_delivery_text_transform');
    $is_form_info = get_option('plugin_update_stock_is_delivery_form_info') === 'yes';
    
    if ($text && $is_show_text) {
        $text_transformed = str_replace(
            ['{sku}', '{delivery_date}', '{qty}', '{red}', '{/red}', '{bold}', '{/bold}'], 
            [$data->sku, $data->data_dostawy, $data->ilosc, '<span style="color: #e02b20;">', '</span>', '<b>', '</b>'], 
            $text
        );
        $result .= '<p style="font-size: 18px;color: black;">' . wp_kses_post($text_transformed) . '</p>';
    }
    
    if ($is_form_info) {
        $result .= get_html_box_info_product();
    }
    
    return $result;
}

function delivery_func(array $atts = []): string
{
    if (is_product()) {
        $product = wc_get_product(get_the_ID());
        
        if (!$product) {
            return '';
        }
        
        $qty = $product->get_stock_quantity();
        $sku_product = $product->get_sku();
        $strict_mode = get_option('plugin_update_stock_strict_mode') === 'yes';
        
        if ($sku_product) {
            $row_data = get_row_data_by_sku($sku_product);
            
            if ($row_data) {
                $text = delivery_text_transform($row_data);
                if ($text && (($strict_mode && $row_data->ilosc == 0) || (!$strict_mode && $qty <= 2))) {
                    return $text;
                }
            }
        }
    }
    
    return '';
}
add_shortcode('delivery_date', 'delivery_func');
