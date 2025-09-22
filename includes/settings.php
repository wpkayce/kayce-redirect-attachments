<?php
if (! defined('ABSPATH')) {
    exit;
}

/**
 * Register option + add a tiny Settings page under Settings → Kayce Redirect
 */
function kayce_ra_admin_init()
{
    // Register one option that stores an array, e.g. ['target' => 'parent'|'file']
    register_setting(
        'kayce_ra_settings_group',
        'kayce_ra_settings',
        [
            'type'              => 'array',
            'sanitize_callback' => 'kayce_ra_sanitize_settings',
            'default'           => ['target' => 'parent'],
        ]
    );

    // One section (we keep it empty)
    add_settings_section(
        'kayce_ra_section',
        '',
        '__return_false',
        'kayce_ra_settings'
    );

    // A single field: radio buttons for target
    add_settings_field(
        'kayce_ra_target',
        esc_html__('Redirect to', 'kayce-redirect-attachments'),
        'kayce_ra_field_target',
        'kayce_ra_settings',
        'kayce_ra_section'
    );
}
add_action('admin_init', 'kayce_ra_admin_init');

function kayce_ra_sanitize_settings($in)
{
    $out = is_array($in) ? $in : [];
    $val = isset($out['target']) ? $out['target'] : 'parent';
    $out['target'] = in_array($val, ['parent', 'file'], true) ? $val : 'parent';
    return $out;
}

/** Field renderer */
function kayce_ra_field_target()
{
    $opts   = get_option('kayce_ra_settings', ['target' => 'parent']);
    $target = isset($opts['target']) ? $opts['target'] : 'parent';
?>
    <label>
        <input type="radio" name="kayce_ra_settings[target]" value="parent" <?php checked($target, 'parent'); ?> />
        <?php esc_html_e('Parent post (fallback to file if no public parent)', 'kayce-redirect-attachments'); ?>
    </label>
    <br>
    <label>
        <input type="radio" name="kayce_ra_settings[target]" value="file" <?php checked($target, 'file'); ?> />
        <?php esc_html_e('File URL (fallback to parent if public)', 'kayce-redirect-attachments'); ?>
    </label>
<?php
}

/** Add the Settings page under Settings menu */
function kayce_ra_admin_menu()
{
    add_options_page(
        __('Kayce Redirect', 'kayce-redirect-attachments'),
        __('Kayce Redirect', 'kayce-redirect-attachments'),
        'manage_options',
        'kayce-redirect-attachments',
        'kayce_ra_render_page'
    );
}
add_action('admin_menu', 'kayce_ra_admin_menu');

/** Page HTML */
function kayce_ra_render_page()
{
    if (! current_user_can('manage_options')) {
        return;
    }
?>
    <div class="wrap">
        <h1><?php esc_html_e('Kayce Redirect Attachment Pages', 'kayce-redirect-attachments'); ?></h1>
        <form action="options.php" method="post">
            <?php
            settings_fields('kayce_ra_settings_group'); // nonce + binds option
            do_settings_sections('kayce_ra_settings');  // prints our field
            submit_button();
            ?>
        </form>
        <p class="description">
            <?php esc_html_e('Tip: Developers can still override via the kayce_attachment_redirect_target filter.', 'kayce-redirect-attachments'); ?>
        </p>
    </div>
<?php
}
