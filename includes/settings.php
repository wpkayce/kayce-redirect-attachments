<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/** Register option + add Settings page under Settings → Kayce Basics */
add_action( 'admin_init', function () {
	register_setting(
		'kayce_basics_settings_group',
		'kayce_basics_settings',
		[
			'type'              => 'array',
			'sanitize_callback' => function ( $in ) {
				$out = is_array( $in ) ? $in : [];
				$target = $out['target'] ?? 'parent';
				$out['target'] = in_array( $target, [ 'parent', 'file' ], true ) ? $target : 'parent';

				$out['extlinks_enabled'] = ! empty( $out['extlinks_enabled'] );
				$xt = $out['extlinks_target'] ?? '_blank';
				$out['extlinks_target'] = in_array( $xt, [ '_blank', '_self' ], true ) ? $xt : '_blank';

				$rel = trim( (string) ( $out['extlinks_rel'] ?? 'nofollow noopener ugc' ) );
				// Normalize spaces, strip weird chars
				$rel = preg_replace( '/[^a-zA-Z0-9_\-\s]/', '', $rel );
				$rel = preg_replace( '/\s+/', ' ', $rel );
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

	add_settings_section( 'kayce_basics_section', '', '__return_false', 'kayce_basics' );

	add_settings_field(
		'kayce_target',
		esc_html__( 'Attachment pages redirect to', 'kayce-attachments-extlinks' ),
		function () {
			$o = kayce_basics_get_settings();
			?>
<label><input type="radio" name="kayce_basics_settings[target]" value="parent"
        <?php checked( $o['target'], 'parent' ); ?> />
    <?php esc_html_e( 'Parent post (fallback to file URL)', 'kayce-attachments-extlinks' ); ?></label><br>
<label><input type="radio" name="kayce_basics_settings[target]" value="file"
        <?php checked( $o['target'], 'file' ); ?> />
    <?php esc_html_e( 'File URL (fallback to parent if public)', 'kayce-attachments-extlinks' ); ?></label>
<?php
		},
		'kayce_basics',
		'kayce_basics_section'
	);

	add_settings_field(
		'kayce_extlinks_enabled',
		esc_html__( 'External links handler', 'kayce-attachments-extlinks' ),
		function () {
			$o = kayce_basics_get_settings(); ?>
<lab