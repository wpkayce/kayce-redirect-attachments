<?php
if (! defined('ABSPATH')) exit;

/** Register option + add Settings page under Settings → Kayce Basics */
add_action('admin_init', function () {
    register_setting(
        'kayce_basics_settings_group',
        'kayce_basics_settings',
        [
            'type'              => 'array',
            'sanitize_callback' => function ($in) {
                $out = is_array($in) ? $in : [];
                $target = $out['target'] ?? 'parent';
                $out['target'] = in_array($target, ['parent', 'file'], true) ? $target : 'parent';

                $out['extlinks_enabled'] = ! empty($out['extlinks_enabled']);
                $xt = $out['extlinks_target'] ?? '_blank';
                $out['extlinks_target'] = in_array($xt, ['_blank', '_self'], true) ? $xt : '_blank';

                $rel = trim((string) ($out['extlinks_rel'] ?? 'nofollow noopener ugc'));
                // Normalize spaces, strip weird chars
                $rel = preg_replace('/[^a-zA-Z0-9_\-\s]/', '', $rel);
                $rel = preg_replace('/\s+/', ' ', $rel);
                $out['extlinks_rel'] = $rel ?: 'nofollow noopener ugc';

                return $out;
            },
            'default'           => [
                'target'           => 'parent',
                'extlinks_enabled' => true,
                'extlinks_target'  => '_blank',
                'extlinks_rel'     => 'nofollow noopener ugc',
            ],
        ]
    );

    add_settings_section('kayce_basics_section', '', '__return_false', 'kayce_basics');

    add_settings_field(
        'kayce_target',
        esc_html__('Attachment pages redirect to', 'kayce-attachments-extlinks'),
        function () {
            $o = kayce_basics_get_settings();
?>
<label><input type="radio" name="kayce_basics_settings[target]" value="parent"
        <?php checked($o['target'], 'parent'); ?> />
    <?php esc_html_e('Parent post (fallback to file URL)', 'kayce-attachments-extlinks'); ?></label><br>
<label><input type="radio" name="kayce_basics_settings[target]" value="file" <?php checked($o['target'], 'file'); ?> />
    <?php esc_html_e('File URL (fallback to parent if public)', 'kayce-attachments-extlinks'); ?></label>
<?php
        },
        'kayce_basics',
        'kayce_basics_section'
    );

    add_settings_field(
        'kayce_extlinks_enabled',
        esc_html__('External links handler', 'kayce-attachments-extlinks'),
        function () {
            $o = kayce_basics_get_settings(); ?>
<label><input type="checkbox" name="kayce_basics_settings[extlinks_enabled]" value="1"
        <?php checked(! empty($o['extlinks_enabled'])); ?> />
    <?php esc_html_e('Enable (open external links in new tab and add rel)', 'kayce-attachments-extlinks'); ?></label>
<?php
        },
        'kayce_basics',
        'kayce_basics_section'
    );

    add_settings_field(
        'kayce_extlinks_target',
        esc_html__('External links target', 'kayce-attachments-extlinks'),
        function () {
            $o = kayce_basics_get_settings(); ?>
<label><input type="radio" name="kayce_basics_settings[extlinks_target]" value="_blank"
        <?php checked($o['extlinks_target'], '_blank'); ?> /> _blank</label>
&nbsp;&nbsp;
<label><input type="radio" name="kayce_basics_settings[extlinks_target]" value="_self"
        <?php checked($o['extlinks_target'], '_self'); ?> /> _self</label>
<?php
        },
        'kayce_basics',
        'kayce_basics_section'
    );

    add_settings_field(
        'kayce_extlinks_rel',
        esc_html__('rel attributes for external links', 'kayce-attachments-extlinks'),
        function () {
            $o = kayce_basics_get_settings(); ?>
<input type="text" class="regular-text" name="kayce_basics_settings[extlinks_rel]"
    value="<?php echo esc_attr($o['extlinks_rel']); ?>" />
<p class="description">
    <?php esc_html_e('Space-separated, e.g. "nofollow noopener ugc".', 'kayce-attachments-extlinks'); ?></p>
<?php
        },
        'kayce_basics',
        'kayce_basics_section'
    );
});

add_action('admin_menu', function () {
    add_options_page(
        __('Kayce Basics', 'kayce-attachments-extlinks'),
        __('Kayce Basics', 'kayce-attachments-extlinks'),
        'manage_options',
        'kayce-basics',
        function () {
            if (! current_user_can('manage_options')) return; ?>
<div class="wrap">
    <h1><?php esc_html_e('Kayce Attachments & External Links', 'kayce-attachments-extlinks'); ?></h1>
    <form action="options.php" method="post">
        <?php
                settings_fields('kayce_basics_settings_group');
                do_settings_sections('kayce_basics');
                submit_button();
                ?>
    </form>
</div>
<?php
        }
    );
});