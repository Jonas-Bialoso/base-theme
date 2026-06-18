<?php
/**
 * Options page do tema — contato, redes sociais e links dos botões.
 * Tudo num único option array `bsx_settings`. Leitura: bsx_opt('chave','default').
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/* Redes sociais suportadas: chave => rótulo. */
function bsx_socials() {
	return array(
		'instagram' => 'Instagram',
		'facebook'  => 'Facebook',
		'linkedin'  => 'LinkedIn',
		'youtube'   => 'YouTube',
		'tiktok'    => 'TikTok',
		'twitter'   => 'X (Twitter)',
		'threads'   => 'Threads',
		'whatsapp'  => 'WhatsApp (link)',
	);
}

/* ---- defaults ---- */
function bsx_opt_defaults() {
	$d = array(
		'phone'             => '',
		'email'             => '',
		'whatsapp'          => '',   // número (ex.: 5511999999999), p/ montar wa.me
		'address'           => '',
		'contact_url'       => '#contato',
		'btn_primary_url'   => '#contato',
		'btn_secondary_url' => '#contato',
		'btn_primary_label'   => 'Fale conosco',
		'btn_secondary_label' => 'Saiba mais',
	);
	foreach ( bsx_socials() as $k => $label ) { $d[ 'social_' . $k ] = ''; }
	return $d;
}

/* ---- leitura ---- */
function bsx_opt( $key, $fallback = '' ) {
	$o = get_option( 'bsx_settings', array() );
	if ( isset( $o[ $key ] ) && $o[ $key ] !== '' ) return $o[ $key ];
	$d = bsx_opt_defaults();
	if ( isset( $d[ $key ] ) && $d[ $key ] !== '' ) return $d[ $key ];
	return $fallback;
}

/* ---- atributos de link p/ botões de CTA ----
   Externo (http/https) => href + target="_blank" rel="noopener". Âncora => só href. */
function bsx_attrs_from_url( $url ) {
	$url = trim( (string) $url );
	if ( preg_match( '#^https?://#i', $url ) ) {
		return 'href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer"';
	}
	return 'href="' . esc_attr( $url === '' ? '#contato' : $url ) . '"';
}
function bsx_link_attrs( $key, $fallback = '#contato' ) {
	echo bsx_attrs_from_url( bsx_opt( $key, $fallback ) );
}

/* ---- render das redes sociais (só as preenchidas), abrindo em nova guia ---- */
function bsx_render_socials( $class = 'bsx-socials' ) {
	$out = '';
	foreach ( bsx_socials() as $k => $label ) {
		$url = bsx_opt( 'social_' . $k );
		if ( ! $url ) continue;
		$out .= '<a class="' . esc_attr( $class ) . '__link ' . esc_attr( $class ) . '__link--' . $k . '" '
			. 'href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer" '
			. 'aria-label="' . esc_attr( $label ) . '">' . esc_html( $label ) . '</a>';
	}
	if ( $out ) echo '<div class="' . esc_attr( $class ) . '">' . $out . '</div>';
}

/* =========================================================================
 * Página de opções
 * ========================================================================= */
add_action( 'admin_menu', function () {
	add_menu_page( 'Tema', 'Tema', 'manage_options', 'bsx-options', 'bsx_options_page', 'dashicons-admin-customizer', 59 );
} );

add_action( 'admin_init', function () {
	register_setting( 'bsx_settings_group', 'bsx_settings', array(
		'type'              => 'array',
		'sanitize_callback' => 'bsx_sanitize_settings',
		'default'           => bsx_opt_defaults(),
	) );
} );

function bsx_sanitize_settings( $in ) {
	$out = get_option( 'bsx_settings', bsx_opt_defaults() );
	$in  = is_array( $in ) ? $in : array();
	foreach ( $in as $k => $v ) {
		if ( in_array( $k, array( 'phone', 'whatsapp' ), true ) ) {
			$out[ $k ] = sanitize_text_field( $v );
		} elseif ( $k === 'email' ) {
			$out[ $k ] = sanitize_email( $v );
		} elseif ( $k === 'address' ) {
			$out[ $k ] = sanitize_textarea_field( $v );
		} elseif ( strpos( $k, 'label' ) !== false ) {
			$out[ $k ] = sanitize_text_field( $v );
		} else { // urls (social_*, contact_url, btn_*) — aceita # e âncoras
			$out[ $k ] = ( $v === '' || $v[0] === '#' ) ? sanitize_text_field( $v ) : esc_url_raw( $v );
		}
	}
	return $out;
}

function bsx_options_page() {
	$o = get_option( 'bsx_settings', bsx_opt_defaults() );
	$g = function ( $k ) use ( $o ) { return isset( $o[ $k ] ) ? $o[ $k ] : ''; };
	?>
	<div class="wrap">
		<h1>Configurações do site</h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'bsx_settings_group' ); ?>

			<h2>Contato</h2>
			<table class="form-table" role="presentation">
				<tr><th><label for="bsx_phone">Telefone</label></th><td><input type="text" id="bsx_phone" name="bsx_settings[phone]" value="<?php echo esc_attr( $g('phone') ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="bsx_email">E-mail</label></th><td><input type="email" id="bsx_email" name="bsx_settings[email]" value="<?php echo esc_attr( $g('email') ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="bsx_whatsapp">WhatsApp (número)</label></th><td><input type="text" id="bsx_whatsapp" name="bsx_settings[whatsapp]" value="<?php echo esc_attr( $g('whatsapp') ); ?>" class="regular-text" placeholder="5511999999999"></td></tr>
				<tr><th><label for="bsx_address">Endereço</label></th><td><textarea id="bsx_address" name="bsx_settings[address]" rows="2" class="large-text"><?php echo esc_textarea( $g('address') ); ?></textarea></td></tr>
				<tr><th><label for="bsx_contact_url">Link de contato (botões "Contato")</label></th><td><input type="text" id="bsx_contact_url" name="bsx_settings[contact_url]" value="<?php echo esc_attr( $g('contact_url') ); ?>" class="regular-text" placeholder="https://wa.me/... ou #contato"></td></tr>
			</table>

			<h2>Redes sociais</h2>
			<p class="description">Cole a URL completa. Em branco = ícone não aparece. Todos abrem em nova guia.</p>
			<table class="form-table" role="presentation">
				<?php foreach ( bsx_socials() as $k => $label ) : ?>
				<tr><th><label for="bsx_social_<?php echo $k; ?>"><?php echo esc_html( $label ); ?></label></th><td><input type="url" id="bsx_social_<?php echo $k; ?>" name="bsx_settings[social_<?php echo $k; ?>]" value="<?php echo esc_attr( $g( 'social_' . $k ) ); ?>" class="regular-text" placeholder="https://"></td></tr>
				<?php endforeach; ?>
			</table>

			<h2>Botões principais</h2>
			<table class="form-table" role="presentation">
				<tr><th><label for="bsx_btn_primary_label">Texto do botão primário</label></th><td><input type="text" id="bsx_btn_primary_label" name="bsx_settings[btn_primary_label]" value="<?php echo esc_attr( $g('btn_primary_label') ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="bsx_btn_primary_url">Link do botão primário</label></th><td><input type="text" id="bsx_btn_primary_url" name="bsx_settings[btn_primary_url]" value="<?php echo esc_attr( $g('btn_primary_url') ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="bsx_btn_secondary_label">Texto do botão secundário</label></th><td><input type="text" id="bsx_btn_secondary_label" name="bsx_settings[btn_secondary_label]" value="<?php echo esc_attr( $g('btn_secondary_label') ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="bsx_btn_secondary_url">Link do botão secundário</label></th><td><input type="text" id="bsx_btn_secondary_url" name="bsx_settings[btn_secondary_url]" value="<?php echo esc_attr( $g('btn_secondary_url') ); ?>" class="regular-text"></td></tr>
			</table>

			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
