<?php
/**
 * CPT: Logos (bsx_logo) — faixa de marcas/clientes na home (.logo-marquee).
 * Campos: título (nome da marca), logo = imagem destacada, _bsx_logo_url (link opcional).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', function () {
	register_post_type( 'bsx_logo', array(
		'labels' => array(
			'name'          => 'Logos',
			'singular_name' => 'Logo',
			'add_new'       => 'Adicionar novo',
			'add_new_item'  => 'Adicionar logo',
			'edit_item'     => 'Editar logo',
			'new_item'      => 'Novo logo',
			'all_items'     => 'Todos os logos',
			'search_items'  => 'Buscar logos',
			'not_found'     => 'Nenhum logo encontrado',
			'menu_name'     => 'Logos',
		),
		'public'        => false,
		'show_ui'       => true,
		'show_in_rest'  => true,
		'menu_icon'     => 'dashicons-images-alt2',
		'menu_position' => 28,
		'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
		'hierarchical'  => false,
		'has_archive'   => false,
		'rewrite'       => false,
	) );
} );

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'bsx_logo_meta', 'Logo — link (opcional)', 'bsx_logo_metabox', 'bsx_logo', 'normal', 'high' );
} );

function bsx_logo_metabox( $post ) {
	wp_nonce_field( 'bsx_logo_save', 'bsx_logo_nonce' );
	$url = get_post_meta( $post->ID, '_bsx_logo_url', true );
	?>
	<p>
		<label for="bsx_logo_url"><strong>Link do site da marca</strong> (opcional)</label><br>
		<input type="url" id="bsx_logo_url" name="bsx_logo_url" value="<?php echo esc_attr( $url ); ?>" class="widefat" placeholder="https://...">
	</p>
	<p class="description">A imagem da marca é a <strong>imagem destacada</strong>. O título é o nome (usado no alt). A ordem segue o campo "Ordem" (Atributos).</p>
	<?php
}

add_action( 'save_post_bsx_logo', function ( $post_id ) {
	if ( ! isset( $_POST['bsx_logo_nonce'] ) || ! wp_verify_nonce( $_POST['bsx_logo_nonce'], 'bsx_logo_save' ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;
	if ( isset( $_POST['bsx_logo_url'] ) ) update_post_meta( $post_id, '_bsx_logo_url', esc_url_raw( $_POST['bsx_logo_url'] ) );
} );
