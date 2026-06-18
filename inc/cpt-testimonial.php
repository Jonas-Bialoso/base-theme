<?php
/**
 * CPT: Depoimentos (bsx_testimonial)
 * Aparece no carrossel da página Resultados (.res-testim).
 * Campos: título (nome/clínica), thumbnail = imagem destacada (poster),
 *         _bsx_video_url = link do vídeo (YouTube/Vimeo/mp4).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', function () {
	register_post_type( 'bsx_testimonial', array(
		'labels' => array(
			'name'               => 'Depoimentos',
			'singular_name'      => 'Depoimento',
			'add_new'            => 'Adicionar novo',
			'add_new_item'       => 'Adicionar depoimento',
			'edit_item'          => 'Editar depoimento',
			'new_item'           => 'Novo depoimento',
			'view_item'          => 'Ver depoimento',
			'search_items'       => 'Buscar depoimentos',
			'not_found'          => 'Nenhum depoimento encontrado',
			'all_items'          => 'Todos os depoimentos',
			'menu_name'          => 'Depoimentos',
		),
		'public'              => false,
		'show_ui'             => true,
		'show_in_rest'        => true,
		'menu_icon'           => 'dashicons-format-video',
		'menu_position'       => 26,
		'supports'            => array( 'title', 'thumbnail', 'page-attributes' ),
		'hierarchical'        => false,
		'has_archive'         => false,
		'rewrite'             => false,
	) );
} );

/* Meta box — link do vídeo */
add_action( 'add_meta_boxes', function () {
	add_meta_box(
		'bsx_testimonial_meta',
		'Depoimento — vídeo',
		'bsx_testimonial_metabox',
		'bsx_testimonial',
		'normal',
		'high'
	);
} );

function bsx_testimonial_metabox( $post ) {
	wp_nonce_field( 'bsx_testimonial_save', 'bsx_testimonial_nonce' );
	$video = get_post_meta( $post->ID, '_bsx_video_url', true );
	?>
	<p>
		<label for="bsx_video_url"><strong>Link do vídeo</strong> (YouTube, Vimeo ou .mp4)</label><br>
		<input type="url" id="bsx_video_url" name="bsx_video_url" value="<?php echo esc_attr( $video ); ?>"
		       class="widefat" placeholder="https://www.youtube.com/watch?v=...">
	</p>
	<p class="description">A imagem destacada (à direita) é o poster que aparece no card. O título é o nome da clínica/profissional.</p>
	<?php
}

add_action( 'save_post_bsx_testimonial', function ( $post_id ) {
	if ( ! isset( $_POST['bsx_testimonial_nonce'] ) || ! wp_verify_nonce( $_POST['bsx_testimonial_nonce'], 'bsx_testimonial_save' ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;
	if ( isset( $_POST['bsx_video_url'] ) ) {
		update_post_meta( $post_id, '_bsx_video_url', esc_url_raw( $_POST['bsx_video_url'] ) );
	}
} );
