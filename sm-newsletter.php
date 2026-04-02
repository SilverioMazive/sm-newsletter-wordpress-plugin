<?php
/**
 * Plugin Name: SM Newsletter
 * Plugin URI: https://www.linkedin.com/in/silveriomazive/
 * Description: Plugin feito para gerenciar newsletters. Para exibir o formulário de newsletter, adicione o shortcode <code>[sm_newsletter_form]</code> em uma página ou post.
 * Version: 1.0
 * Author: Silverio Tulio Mazive <silveriomazive@gmail.com>
 * Author URI: https://www.linkedin.com/in/silveriomazive/
 */

// Função para exibir o formulário de pesquisa
function sm_newsletter_search_form() {
    ?>
    <form method="get" action="">
        <input type="hidden" name="post_type" value="newsletter" />
        <?php
        $search_query = isset($_GET['s']) ? esc_attr($_GET['s']) : '';
        ?>
        <input type="text" name="s" value="<?php echo $search_query; ?>" placeholder="Pesquisar newsletters" />
        <input type="submit" class="button" value="Pesquisar" />
    </form>
    <?php
}

// Função para exibir a tabela de newsletters
function sm_newsletter_list_table() {
    ?>
    <h2>Lista de Newsletters</h2>
    <?php sm_newsletter_search_form(); ?>
    <table class="wp-list-table widefat fixed striped">
        <thead>
            <tr>
                <th><?php _e('Título', 'sm-newsletter'); ?></th>
                <th><?php _e('Data', 'sm-newsletter'); ?></th>
                <th><?php _e('Ações', 'sm-newsletter'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Consulta os posts do tipo 'newsletter'
            $args = array(
                'post_type'      => 'newsletter',
                'posts_per_page' => -1, // Mostra todos os newsletters
                'post_status'    => 'any', // Inclui rascunhos e na lixeira
                's'              => isset($_GET['s']) ? esc_attr($_GET['s']) : '', // Pesquisa
            );

            $newsletters = new WP_Query($args);

            if ($newsletters->have_posts()) :
                while ($newsletters->have_posts()) : $newsletters->the_post();
                    $post_id = get_the_ID();
                    ?>
                    <tr>
                        <td><?php the_title(); ?></td>
                        <td><?php the_date(); ?></td>
                        <td>
                            <a href="<?php echo get_edit_post_link(); ?>" class="button button-primary"><?php _e('Editar', 'sm-newsletter'); ?></a>
                            <?php if (get_post_status($post_id) === 'trash') : ?>
                                <a href="<?php echo get_edit_post_link(); ?>" class="button button-secondary"><?php _e('Restaurar', 'sm-newsletter'); ?></a>
                            <?php else : ?>
                                <a href="<?php echo get_delete_post_link($post_id); ?>" class="button button-secondary" onclick="return confirm('Tem certeza de que deseja mover esta newsletter para a lixeira?');"><?php _e('Mover para a Lixeira', 'sm-newsletter'); ?></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile;
            else : ?>
                <tr>
                    <td colspan="3"><?php _e('Nenhuma newsletter encontrada.', 'sm-newsletter'); ?></td>
                </tr>
            <?php endif;
            wp_reset_postdata();
            ?>
        </tbody>
    </table>
    <?php
}

// Função para listar todos os emails subscritos
function sm_newsletter_subscribed_list() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'sm_newsletter';
    $emails = $wpdb->get_results("SELECT * FROM $table_name", ARRAY_A);

    ?>
    <h2>Subscritos</h2>
    <table class="wp-list-table widefat fixed striped">
        <thead>
            <tr>
                <th><?php _e('ID', 'sm-newsletter'); ?></th>
                <th><?php _e('Email', 'sm-newsletter'); ?></th>
                <th><?php _e('Estado', 'sm-newsletter'); ?></th>
                <th><?php _e('Data', 'sm-newsletter'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($emails)) :
                foreach ($emails as $email) :
                    ?>
                    <tr>
                        <td><?php echo esc_html($email['id']); ?></td>
                        <td><?php echo esc_html($email['email']); ?></td>
                        <td><?php echo esc_html($email['estado']); ?></td>
                        <td><?php echo esc_html($email['data']); ?></td>
                    </tr>
                <?php endforeach;
            else : ?>
                <tr>
                    <td colspan="4"><?php _e('Nenhum subscrito encontrado.', 'sm-newsletter'); ?></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <?php
}

// Registra o tipo de post personalizado 'newsletter'
function sm_register_newsletter_post_type() {
    $labels = array(
        'name'               => _x('Newsletters', 'post type general name', 'sm-newsletter'),
        'singular_name'      => _x('Newsletter', 'post type singular name', 'sm-newsletter'),
        'menu_name'          => _x('Newsletters', 'admin menu', 'sm-newsletter'),
        'name_admin_bar'     => _x('Newsletter', 'add new on admin bar', 'sm-newsletter'),
        'add_new'            => _x('Adicionar Novo', 'newsletter', 'sm-newsletter'),
        'add_new_item'       => __('Adicionar Novo Newsletter', 'sm-newsletter'),
        'new_item'           => __('Novo Newsletter', 'sm-newsletter'),
        'edit_item'          => __('Editar Newsletter', 'sm-newsletter'),
        'view_item'          => __('Ver Newsletter', 'sm-newsletter'),
        'all_items'          => __('Todos os Newsletters', 'sm-newsletter'),
        'search_items'       => __('Procurar Newsletters', 'sm-newsletter'),
        'parent_item_colon'  => __('Newsletters Pai:', 'sm-newsletter'),
        'not_found'          => __('Nenhuma newsletter encontrada.', 'sm-newsletter'),
        'not_found_in_trash' => __('Nenhuma newsletter encontrada na lixeira.', 'sm-newsletter'),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'newsletter'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 20,
        'supports'           => array('title', 'editor', 'thumbnail'),
    );

    register_post_type('newsletter', $args);
}
add_action('init', 'sm_register_newsletter_post_type');

// Adiciona suporte para o Classic Editor
function sm_newsletter_editor_support() {
    add_post_type_support('newsletter', 'editor');
}
add_action('init', 'sm_newsletter_editor_support');

// Função para criar a tabela 'sm_newsletter' ao ativar o plugin
function sm_newsletter_create_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'sm_newsletter';
    
    // SQL para criar a tabela
    $charset_collate = $wpdb->get_charset_collate();
    
    $sql = "CREATE TABLE $table_name (
        id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        email VARCHAR(255) NOT NULL,
        estado VARCHAR(50) NOT NULL,
        data TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

// Registra a função para criar a tabela ao ativar o plugin
register_activation_hook(__FILE__, 'sm_newsletter_create_table');

// Registra o shortcode para exibir o formulário de newsletter
function sm_newsletter_shortcode() {
    ob_start();
    include plugin_dir_path(__FILE__) . 'templates/newsletter-form.php';
    return ob_get_clean();
}
add_shortcode('sm_newsletter_form', 'sm_newsletter_shortcode');

// Enfileira os estilos e scripts
function sm_newsletter_enqueue_assets() {
    wp_enqueue_style('sm-newsletter-style', plugin_dir_url(__FILE__) . 'assets/css/style.css');
    wp_enqueue_script('sm-newsletter-script', plugin_dir_url(__FILE__) . 'assets/js/script.js', array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'sm_newsletter_enqueue_assets');

// Função para enviar emails ao publicar ou atualizar uma newsletter
function sm_send_newsletter_on_publish($post_id) {
    if (get_post_type($post_id) !== 'newsletter') {
        return;
    }

    $post_status = get_post_status($post_id);
    if ($post_status !== 'publish') {
        return;
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'sm_newsletter';
    $emails = $wpdb->get_col($wpdb->prepare("SELECT email FROM $table_name WHERE estado = %s", 'on'));

    $post_title = get_the_title($post_id);
    $post_link = get_permalink($post_id);
    $post_content = apply_filters('the_content', get_post_field('post_content', $post_id));

    $subject = "Nova Newsletter: $post_title";
    $message = "<p>Olá, temos uma nova newsletter para você!</p>";
    $message .= "<p>Título: $post_title</p>";
    $message .= "<p>Link: <a href=\"$post_link\">$post_link</a></p>";
    $message .= "<p>Conteúdo:<br />$post_content</p>";

    $headers = array('Content-Type: text/html; charset=UTF-8');

    $email_sent = false;
    foreach ($emails as $email) {
        if (is_email($email)) {
            $email_sent = wp_mail($email, $subject, $message, $headers);
            if (!$email_sent) {
                error_log("Erro ao enviar e-mail para $email");
            }
        }
    }

    if (!$email_sent) {
        error_log("Falha ao enviar e-mails para newsletters.");
    }
}


add_action('save_post', 'sm_send_newsletter_on_publish');

// Adiciona a página de Subscritos ao menu do plugin
function sm_newsletter_admin_menu() {
    add_submenu_page(
        'edit.php?post_type=newsletter',
        'Subscritos',
        'Subscritos',
        'manage_options',
        'sm-newsletter-subscribed-list',
        'sm_newsletter_subscribed_list'
    );
}
add_action('admin_menu', 'sm_newsletter_admin_menu');
