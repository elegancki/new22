<?php

// Załaduj WordPress, aby zapewnić dostęp do funkcji WooCommerce
require_once($_SERVER['DOCUMENT_ROOT'] . '/wp-load.php');

// Funkcja do bezpośredniego pobrania SKU z obiektu produktu
function get_sku_from_product(int $product_id): string 
{
    $product = wc_get_product($product_id);
    if (!$product) {
        return 'SKU nie znaleziono';
    }

    // Pobierz SKU bezpośrednio z obiektu produktu
    return $product->get_sku() ?: 'SKU nie znaleziono';
}

// Sprawdzamy, czy formularz został przesłany i zabezpieczamy dane
if (isset($_POST['product_question'])) {
    // Sanityzacja danych wejściowych
    $to = sanitize_email($_POST['to']);
    $email = sanitize_email($_POST['email']);
    $name_product = sanitize_text_field($_POST['name_product']);
    $link = esc_url_raw($_POST['question_product']);
    $name = sanitize_text_field($_POST['name']);
    $message = sanitize_textarea_field($_POST['message']);
    $product_id = absint($_POST['product_id']); // ID produktu przesyłane z formularza
    
    // Sprawdzenie, czy dane są poprawne
    if (!is_email($to) || !is_email($email) || empty($product_id)) {
        wp_die('Nieprawidłowe dane formularza', 'Błąd', ['response' => 400]);
    }

    // Pobierz SKU bezpośrednio z danych produktu
    $SKU = get_sku_from_product($product_id);

    // Przygotuj treść wiadomości e-mail
    $content = 'Zapytanie o produkt: ' . esc_html($name_product) . '<br>';
    $content .= 'Link do produktu: <a href="' . esc_url($link) . '" target="_blank">' . esc_html($name_product) . '</a><br><br>';
    $content .= 'Imię klienta: ' . esc_html($name) . '<br>';
    $content .= 'Email klienta: ' . esc_html($email) . '<br>';
    $content .= 'Dodatkowa wiadomość od klienta:<br>' . nl2br(esc_html($message)) . '<br>';
    $content .= 'SKU produktu: ' . esc_html($SKU) . '<br>';

    // Ustaw temat wiadomości z SKU
    $subject = 'Zapytanie o produkt garda.pl - SKU: ' . $SKU;

    // Ustaw nagłówki wiadomości e-mail
    $headers = [];
    $headers[] = 'Content-Type: text/html; charset=UTF-8';
    $headers[] = 'From: garda.pl <dominik@garda.pl>';
    $headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';

    // Wyślij wiadomość e-mail przez WordPress API
    $mail_sent = wp_mail($to, $subject, $content, $headers);
    
    if (!$mail_sent) {
        error_log('Błąd wysyłania e-maila z zapytaniem o produkt: ' . $SKU);
    }

    // Przekierowanie na stronę produktu z parametrem ?sent=true
    wp_redirect($link . '?sent=true');
    exit;
}
