<div class="wrap">
    <h1><?php esc_html_e('Dane do bazy danych zewnętrznego magazynu', 'update-stock'); ?></h1>
    
    <div class="notice notice-info">
        <p><strong><?php esc_html_e('Status połączenia', 'update-stock'); ?>:</strong> 
        <?php echo $this->stock->conn() 
            ? '<span style="color: green; font-weight: bold;">' . esc_html__('połączono', 'update-stock') . '</span>' 
            : '<span style="color: red; font-weight: bold;">' . esc_html__('błąd', 'update-stock') . '</span>'; ?>
        </p>
    </div>
    
    <!-- Zakładki nawigacyjne -->
    <div class="nav-tab-wrapper">
        <a href="#database-settings" class="nav-tab nav-tab-active"><?php esc_html_e('Ustawienia bazy danych', 'update-stock'); ?></a>
        <a href="#stock-update" class="nav-tab"><?php esc_html_e('Aktualizacja stanu', 'update-stock'); ?></a>
        <a href="#additional-settings" class="nav-tab"><?php esc_html_e('Ustawienia dodatkowe', 'update-stock'); ?></a>
    </div>
    
    <!-- Ustawienia bazy danych -->
    <div id="database-settings" class="tab-content" style="display: block;">
        <form action="<?php echo esc_url(admin_url('admin.php?page=update-stock')); ?>" method="post">
            <?php wp_nonce_field('update_db_settings_nonce', '_wpnonce'); ?>
            <input type="hidden" name="action" value="db">
            <table class="form-table">
                <tbody>
                <tr>
                    <th scope="row">
                        <label for="host"><?php esc_html_e('Host', 'update-stock'); ?></label>
                    </th>
                    <td>
                        <input type="text" id="host" value="<?php echo esc_attr(get_option('plugin_update_stock_db_host')); ?>" name="host" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="db_name"><?php esc_html_e('Nazwa bazy', 'update-stock'); ?></label>
                    </th>
                    <td>
                        <input type="text" id="db_name" value="<?php echo esc_attr(get_option('plugin_update_stock_db_name')); ?>" name="db_name" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="user"><?php esc_html_e('Nazwa użytkownika', 'update-stock'); ?></label>
                    </th>
                    <td>
                        <input type="text" id="user" value="<?php echo esc_attr(get_option('plugin_update_stock_db_user')); ?>" name="user" class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="password"><?php esc_html_e('Hasło', 'update-stock'); ?></label>
                    </th>
                    <td>
                        <input type="password" id="password" value="<?php echo esc_attr(get_option('plugin_update_stock_db_password')); ?>" name="password" class="regular-text">
                    </td>
                </tr>
                </tbody>
            </table>

            <p class="submit"><input type="submit" value="<?php esc_attr_e('Zapisz', 'update-stock'); ?>" class="button-primary"></p>
        </form>
    </div>
    
    <!-- Aktualizacja stanu magazynowego -->
    <div id="stock-update" class="tab-content" style="display: none;">
        <div class="card">
            <h2><?php esc_html_e('Status aktualizacji', 'update-stock'); ?></h2>
            <p><?php esc_html_e('Ostatnia aktualizacja stanów magazynowych', 'update-stock'); ?>: <strong id="last-update-time"><?php echo esc_html(get_option('plugin_update_stock_latest_update')); ?></strong></p>
            
            <h3><?php esc_html_e('Manualna aktualizacja stanu magazynowego', 'update-stock'); ?></h3>
            <form id="manual-update-form" action="<?php echo esc_url(admin_url('admin.php?page=update-stock')); ?>" method="post">
                <?php wp_nonce_field('update_stock_action', '_wpnonce'); ?>
                <input type="hidden" name="action" value="update_stock">
                <p class="submit">
                    <button type="submit" id="update-stock-button" class="button-primary">
                        <span class="dashicons dashicons-update"></span> 
                        <?php esc_html_e('Aktualizuj stany magazynowe', 'update-stock'); ?>
                    </button>
                </p>
            </form>
            
            <!-- AJAX aktualizacja -->
            <h3><?php esc_html_e('Szybka aktualizacja (AJAX)', 'update-stock'); ?></h3>
            <p><?php esc_html_e('Kliknij przycisk poniżej, aby zaktualizować stany magazynowe bez przeładowania strony.', 'update-stock'); ?></p>
            <button id="ajax-update-button" class="button-secondary">
                <span class="dashicons dashicons-update"></span> 
                <?php esc_html_e('Aktualizuj przez AJAX', 'update-stock'); ?>
            </button>
            <div id="ajax-result" style="margin-top: 10px; padding: 10px; display: none;"></div>
        </div>
    </div>
    
    <!-- Ustawienia dodatkowe -->
    <div id="additional-settings" class="tab-content" style="display: none;">
        <form action="<?php echo esc_url(admin_url('admin.php?page=update-stock')); ?>" method="post">
            <?php wp_nonce_field('update_additional_settings_nonce', '_wpnonce'); ?>
            <input type="hidden" name="action" value="strict_stock">
            <table class="form-table">
                <tbody>
                <tr>
                    <th scope="row">
                        <label for="strict_mode"><?php esc_html_e('Tryb ścisły', 'update-stock'); ?></label>
                    </th>
                    <td>
                        <input type="checkbox" id="strict_mode" name="strict_mode" value="yes" <?php checked(get_option('plugin_update_stock_strict_mode'), 'yes'); ?>>
                        <span class="description"><?php esc_html_e('Czy aktualizacja stanu magazynowego ma być w trybie ścisłym?', 'update-stock'); ?></span>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="is_delivery_text_transform"><?php esc_html_e('Tekst dostawy', 'update-stock'); ?></label>
                    </th>
                    <td>
                        <input type="checkbox" id="is_delivery_text_transform" name="is_delivery_text_transform" value="yes" <?php checked(get_option('plugin_update_stock_is_delivery_text_transform'), 'yes'); ?>>
                        <span class="description"><?php esc_html_e('Czy wyświetlać tekst dostawy produktu? (jeśli niski stan magazynowy)', 'update-stock'); ?></span>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="is_delivery_form_info"><?php esc_html_e('Formularz zapytania', 'update-stock'); ?></label>
                    </th>
                    <td>
                        <input type="checkbox" id="is_delivery_form_info" name="is_delivery_form_info" value="yes" <?php checked(get_option('plugin_update_stock_is_delivery_form_info'), 'yes'); ?>>
                        <span class="description"><?php esc_html_e('Czy wyświetlać formularz o zapytanie produktu? (jeśli niski stan magazynowy)', 'update-stock'); ?></span>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="delivery_email"><?php esc_html_e('Email do zapytań', 'update-stock'); ?></label>
                    </th>
                    <td>
                        <input type="email" id="delivery_email" class="regular-text" value="<?php echo esc_attr(get_option('plugin_update_stock_delivery_email')); ?>" name="delivery_email">
                        <p class="description"><?php esc_html_e('Na jaki email mają być wysyłane zapytania o produkt?', 'update-stock'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="delivery_text_transform"><?php esc_html_e('Tekst do wyświetlenia', 'update-stock'); ?></label>
                    </th>
                    <td>
                        <textarea id="delivery_text_transform" name="delivery_text_transform" rows="5" class="large-text code"><?php echo esc_textarea(get_option('plugin_update_stock_delivery_text_transform')); ?></textarea>
                        <p class="description"><?php esc_html_e('Aby tekst się wyświetlał, należy na stronie produktu dodać shortcode: [delivery_date]', 'update-stock'); ?></p>
                        
                        <div class="variables-help" style="background: #f9f9f9; padding: 10px; margin-top: 10px; border-left: 4px solid #ffcd38;">
                            <h4><?php esc_html_e('Dostępne zmienne:', 'update-stock'); ?></h4>
                            <ul>
                                <li><code>{delivery_date}</code> - <?php esc_html_e('data dostawy', 'update-stock'); ?></li>
                                <li><code>{qty}</code> - <?php esc_html_e('ilość produktu z magazynu', 'update-stock'); ?></li>
                                <li><code>{sku}</code> - <?php esc_html_e('kod SKU produktu', 'update-stock'); ?></li>
                                <li><code>{red}</code> i <code>{/red}</code> - <?php esc_html_e('formatowanie tekstu na czerwono', 'update-stock'); ?></li>
                                <li><code>{bold}</code> i <code>{/bold}</code> - <?php esc_html_e('pogrubienie tekstu', 'update-stock'); ?></li>
                            </ul>
                            
                            <h4><?php esc_html_e('Przykład:', 'update-stock'); ?></h4>
                            <code><?php esc_html_e('Produkt o sku: {sku} jest aktualnie {red}niedostępny{/red} a termin dostawy przewidujemy na {red}{delivery_date}{/red}', 'update-stock'); ?></code>
                        </div>
                    </td>
                </tr>
                </tbody>
            </table>
            
            <p class="submit"><input type="submit" value="<?php esc_attr_e('Zapisz ustawienia dodatkowe', 'update-stock'); ?>" class="button-primary"></p>
        </form>
    </div>
</div>

<!-- Skrypt JavaScript do obsługi zakładek i aktualizacji AJAX -->
<script type="text/javascript">
jQuery(document).ready(function($) {
    // Obsługa zakładek
    $('.nav-tab-wrapper a').on('click', function(e) {
        e.preventDefault();
        
        // Ukryj wszystkie zakładki
        $('.tab-content').hide();
        
        // Usuń klasę aktywną ze wszystkich przycisków
        $('.nav-tab').removeClass('nav-tab-active');
        
        // Aktywuj wybraną zakładkę
        $(this).addClass('nav-tab-active');
        
        // Pokaż odpowiednią zawartość
        $($(this).attr('href')).show();
    });
    
    // Obsługa aktualizacji AJAX
    $('#ajax-update-button').on('click', function() {
        var button = $(this);
        var resultDiv = $('#ajax-result');
        
        // Zmień tekst przycisku i wyłącz go
        button.html('<span class="dashicons dashicons-update spinning"></span> <?php esc_html_e('Aktualizacja...', 'update-stock'); ?>');
        button.prop('disabled', true);
        
        // Wykonaj żądanie AJAX
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'update_stock_now',
                security: '<?php echo wp_create_nonce('update_stock_nonce'); ?>'
            },
            success: function(response) {
                if (response.success) {
                    resultDiv.html('<div class="notice notice-success inline"><p>' + response.data.message + '</p></div>');
                    $('#last-update-time').text(response.data.lastUpdate);
                } else {
                    resultDiv.html('<div class="notice notice-error inline"><p>' + response.data.message + '</p></div>');
                }
            },
            error: function() {
                resultDiv.html('<div class="notice notice-error inline"><p><?php esc_html_e('Wystąpił błąd podczas komunikacji z serwerem.', 'update-stock'); ?></p></div>');
            },
            complete: function() {
                button.html('<span class="dashicons dashicons-update"></span> <?php esc_html_e('Aktualizuj przez AJAX', 'update-stock'); ?>');
                button.prop('disabled', false);
                resultDiv.show();
            }
        });
    });
    
    // Dodanie stylu do animacji ikonki aktualizacji
    $('<style>.spinning { animation: spin 2s linear infinite; } @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }</style>').appendTo('head');
});
</script>
