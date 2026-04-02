<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['sm_newsletter_submit'])) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'sm_newsletter';
    
    // Sanitiza o email
    $submitted_email = sanitize_email($_POST['sm_newsletter_email']);
    $estado = 'on'; // Estado fixo como 'on'
    
    // Verifica se o email é válido
    if (is_email($submitted_email)) {
        // Verifica se o email já está na base de dados
        $email_exists = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE email = %s",
            $submitted_email
        ));

        if ($email_exists > 0) {
            // Email já registrado, exibe uma mensagem de aviso
            echo '<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
                    <script>
                        swal({
                            title: "Email já registrado!",
                            text: "O email ' . esc_html($submitted_email) . ' já subscreveu ao nosso newsletter.",
                            icon: "warning",
                            button: "OK"
                        });
                    </script>';
        } else {
            // Insere o novo email na base de dados
            $wpdb->insert(
                $table_name,
                array(
                    'email' => $submitted_email,
                    'estado' => $estado,
                    'data' => current_time('mysql'),
                ),
                array(
                    '%s', // Formato do email
                    '%s', // Formato do estado
                    '%s', // Formato da data
                )
            );

            // Exibe a mensagem de sucesso
            echo '<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
                    <script>
                        swal({
                            title: "Sucesso!",
                            text: "O email ' . esc_html($submitted_email) . ' foi registrado na nossa base de dados para receber o nosso newsletter. Agradecemos!",
                            icon: "success",
                            button: "OK"
                        });
                    </script>';
        }
    } else {
        // Email inválido, exibe uma mensagem de erro
        echo '<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
            <script>
                swal({
                    title: "Erro!",
                    text: "Por favor, insira um endereço de email válido.",
                    icon: "error",
                    button: "OK"
                });
            </script>';
    }
}
?>

<!-- Formulário de inscrição -->
<div class="sm_newsletter_container">
    <form method="post" action="" class="sm_newsletter_form">
        <label for="sm_newsletter_email" class="sm_newsletter_label">Assinar para newsletter:</label>
        <input type="email" name="sm_newsletter_email" id="sm_newsletter_email" placeholder="Insira seu e-mail" class="sm_newsletter_input" required />
        <input type="hidden" name="sm_newsletter_estado" value="on" />
        <input type="submit" name="sm_newsletter_submit" value="Inscrever-se" class="sm_newsletter_button" />
    </form>
    <p class="sm_newsletter_disclaimer">
        Ao clicar em Inscrever-se, você confirma que leu e concorda com nossas diretrizes e condições de uso.
    </p>
</div>