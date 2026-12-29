<?php
/**
 * Custom Post Type: Cabang Mitra & Outlet
 *
 * Mendaftarkan CPT 'cleanique_outlet' untuk mengelola data outlet/cabang mitra secara dinamis.
 *
 * @package CleaniqueMart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 1. Register Custom Post Type & Taxonomy
 */
function cleaniquemart_register_outlet_cpt() {
	// Taxonomy: Wilayah / Region
	$tax_labels = array(
		'name'              => _x( 'Wilayah Cabang', 'taxonomy general name', 'cleaniquemart' ),
		'singular_name'     => _x( 'Wilayah', 'taxonomy singular name', 'cleaniquemart' ),
		'search_items'      => __( 'Cari Wilayah', 'cleaniquemart' ),
		'all_items'         => __( 'Semua Wilayah', 'cleaniquemart' ),
		'parent_item'       => __( 'Induk Wilayah', 'cleaniquemart' ),
		'parent_item_colon' => __( 'Induk Wilayah:', 'cleaniquemart' ),
		'edit_item'         => __( 'Edit Wilayah', 'cleaniquemart' ),
		'update_item'       => __( 'Perbarui Wilayah', 'cleaniquemart' ),
		'add_new_item'      => __( 'Tambah Wilayah Baru', 'cleaniquemart' ),
		'new_item_name'     => __( 'Nama Wilayah Baru', 'cleaniquemart' ),
		'menu_name'         => __( 'Wilayah', 'cleaniquemart' ),
	);

	register_taxonomy( 'outlet_region', array( 'cleanique_outlet' ), array(
		'hierarchical'      => true,
		'labels'            => $tax_labels,
		'show_ui'           => true,
		'show_admin_column' => true,
		'query_var'         => true,
		'rewrite'           => array( 'slug' => 'wilayah-outlet' ),
		'show_in_rest'      => true,
	) );

	// CPT: Cabang Mitra / Outlet
	$labels = array(
		'name'                  => _x( 'Cabang Mitra', 'Post Type General Name', 'cleaniquemart' ),
		'singular_name'         => _x( 'Cabang Mitra', 'Post Type Singular Name', 'cleaniquemart' ),
		'menu_name'             => __( 'Cabang Mitra', 'cleaniquemart' ),
		'name_admin_bar'        => __( 'Cabang Mitra', 'cleaniquemart' ),
		'archives'              => __( 'Arsip Cabang Mitra', 'cleaniquemart' ),
		'attributes'            => __( 'Atribut Cabang', 'cleaniquemart' ),
		'parent_item_colon'     => __( 'Induk Cabang:', 'cleaniquemart' ),
		'all_items'             => __( 'Semua Cabang Mitra', 'cleaniquemart' ),
		'add_new_item'          => __( 'Tambah Cabang Baru', 'cleaniquemart' ),
		'add_new'               => __( 'Tambah Baru', 'cleaniquemart' ),
		'new_item'              => __( 'Cabang Baru', 'cleaniquemart' ),
		'edit_item'             => __( 'Edit Cabang', 'cleaniquemart' ),
		'update_item'           => __( 'Perbarui Cabang', 'cleaniquemart' ),
		'view_item'             => __( 'Lihat Cabang', 'cleaniquemart' ),
		'view_items'            => __( 'Lihat Cabang Mitra', 'cleaniquemart' ),
		'search_items'          => __( 'Cari Cabang Mitra', 'cleaniquemart' ),
		'not_found'             => __( 'Tidak ada cabang ditemukan', 'cleaniquemart' ),
		'not_found_in_trash'    => __( 'Tidak ada cabang di tong sampah', 'cleaniquemart' ),
		'featured_image'        => __( 'Foto Outlet / Cabang', 'cleaniquemart' ),
		'set_featured_image'    => __( 'Pilih Foto Outlet', 'cleaniquemart' ),
		'remove_featured_image' => __( 'Hapus Foto Outlet', 'cleaniquemart' ),
		'use_featured_image'    => __( 'Gunakan sebagai Foto Outlet', 'cleaniquemart' ),
	);

	$args = array(
		'label'               => __( 'Cabang Mitra', 'cleaniquemart' ),
		'description'         => __( 'Manajemen data cabang dan depot mitra Cleanique Mart', 'cleaniquemart' ),
		'labels'              => $labels,
		'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'taxonomies'          => array( 'outlet_region' ),
		'hierarchical'        => false,
		'public'              => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'menu_position'       => 20,
		'menu_icon'           => 'dashicons-store',
		'show_in_admin_bar'   => true,
		'show_in_nav_menus'   => true,
		'can_export'          => true,
		'has_archive'         => false,
		'exclude_from_search' => false,
		'publicly_queryable'  => true,
		'capability_type'     => 'post',
		'show_in_rest'        => true,
		'rewrite'             => array( 'slug' => 'outlet', 'with_front' => false ),
	);

	register_post_type( 'cleanique_outlet', $args );
}
add_action( 'init', 'cleaniquemart_register_outlet_cpt', 0 );

/**
 * 2. Meta Boxes untuk Detail Informasi Outlet
 */
function cleaniquemart_add_outlet_meta_boxes() {
	add_meta_box(
		'cleanique_outlet_details',
		__( 'Informasi & Detail Cabang Mitra', 'cleaniquemart' ),
		'cleaniquemart_render_outlet_meta_box',
		'cleanique_outlet',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'cleaniquemart_add_outlet_meta_boxes' );

function cleaniquemart_render_outlet_meta_box( $post ) {
	wp_nonce_field( 'cleaniquemart_save_outlet_meta', 'cleaniquemart_outlet_nonce' );

	$city       = get_post_meta( $post->ID, '_outlet_city', true );
	$address    = get_post_meta( $post->ID, '_outlet_address', true );
	$landmark   = get_post_meta( $post->ID, '_outlet_landmark', true );
	$phone      = get_post_meta( $post->ID, '_outlet_phone_wa', true );
	$hours      = get_post_meta( $post->ID, '_outlet_hours', true );
	$status     = get_post_meta( $post->ID, '_outlet_status', true );
	$maps_query = get_post_meta( $post->ID, '_outlet_maps_query', true );
	$maps_embed = get_post_meta( $post->ID, '_outlet_maps_embed', true );
	$services   = get_post_meta( $post->ID, '_outlet_services', true );
	$facilities = get_post_meta( $post->ID, '_outlet_facilities', true );
	$gallery    = get_post_meta( $post->ID, '_outlet_gallery', true );
	$instagram  = get_post_meta( $post->ID, '_outlet_instagram', true );
	$tiktok     = get_post_meta( $post->ID, '_outlet_tiktok', true );
	$facebook   = get_post_meta( $post->ID, '_outlet_facebook', true );
	$shopee      = get_post_meta( $post->ID, '_outlet_shopee', true );
	$shopee_name = get_post_meta( $post->ID, '_outlet_shopee_name', true );
	$tiktok_shop = get_post_meta( $post->ID, '_outlet_tiktok_shop', true );
	$testimonial = get_post_meta( $post->ID, '_outlet_testimonial', true );
	$video_embed = get_post_meta( $post->ID, '_outlet_video_embed', true );
	$ig_post     = get_post_meta( $post->ID, '_outlet_ig_post', true );

	if ( empty( $hours ) ) {
		$hours = 'Senin – Minggu: 08.00 – 20.00 WIB';
	}
	if ( empty( $status ) ) {
		$status = 'Mitra Resmi Terverifikasi';
	}
	if ( empty( $phone ) ) {
		$phone = '087885590088';
	}
	?>
	<style>
		.cm-meta-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
		.cm-meta-table th { width: 220px; text-align: left; padding: 12px 10px; font-weight: 600; vertical-align: top; border-bottom: 1px solid #f0f0f1; }
		.cm-meta-table td { padding: 12px 10px; vertical-align: top; border-bottom: 1px solid #f0f0f1; }
		.cm-meta-table input[type="text"], .cm-meta-table textarea, .cm-meta-table select { width: 100%; max-width: 600px; }
		.cm-meta-desc { color: #646970; font-size: 12px; margin-top: 4px; display: block; }
	</style>

	<table class="cm-meta-table">
		<tr>
			<th><label for="outlet_city"><?php esc_html_e( 'Kota / Kabupaten & Provinsi', 'cleaniquemart' ); ?></label></th>
			<td>
				<input type="text" id="outlet_city" name="outlet_city" value="<?php echo esc_attr( $city ); ?>" placeholder="Contoh: Kota Depok, Jawa Barat" />
				<span class="cm-meta-desc">Kota atau wilayah cabang untuk filter pencarian.</span>
			</td>
		</tr>
		<tr>
			<th><label for="outlet_address"><?php esc_html_e( 'Alamat Lengkap Outlet', 'cleaniquemart' ); ?></label></th>
			<td>
				<textarea id="outlet_address" name="outlet_address" rows="3" placeholder="Contoh: Jl. Raya Tapos 17-A depan Perumahan Permata Cimanggis, Tapos, Kota Depok, Jawa Barat 16457"><?php echo esc_textarea( $address ); ?></textarea>
				<span class="cm-meta-desc">Alamat fisik lengkap depot sabun mitra.</span>
			</td>
		</tr>
		<tr>
			<th><label for="outlet_landmark"><?php esc_html_e( 'Patokan / Landmark Lokasi', 'cleaniquemart' ); ?></label></th>
			<td>
				<input type="text" id="outlet_landmark" name="outlet_landmark" value="<?php echo esc_attr( $landmark ); ?>" placeholder="Contoh: Tepat di depan gerbang utama Perumahan..." />
				<span class="cm-meta-desc">Petunjuk arah atau patokan memudahkan pengunjung.</span>
			</td>
		</tr>
		<tr>
			<th><label for="outlet_phone_wa"><?php esc_html_e( 'Nomor WhatsApp / Telepon Cabang', 'cleaniquemart' ); ?></label></th>
			<td>
				<input type="text" id="outlet_phone_wa" name="outlet_phone_wa" value="<?php echo esc_attr( $phone ); ?>" placeholder="Contoh: 087885590088" />
				<span class="cm-meta-desc">Nomor WhatsApp untuk pesanan isi ulang / informasi cabang.</span>
			</td>
		</tr>
		<tr>
			<th><label for="outlet_hours"><?php esc_html_e( 'Jam Operasional / Buka', 'cleaniquemart' ); ?></label></th>
			<td>
				<input type="text" id="outlet_hours" name="outlet_hours" value="<?php echo esc_attr( $hours ); ?>" placeholder="Contoh: Senin – Minggu: 08.00 – 20.00 WIB" />
			</td>
		</tr>
		<tr>
			<th><label for="outlet_status"><?php esc_html_e( 'Status Kemitraan', 'cleaniquemart' ); ?></label></th>
			<td>
				<input type="text" id="outlet_status" name="outlet_status" value="<?php echo esc_attr( $status ); ?>" placeholder="Contoh: Mitra Resmi Terverifikasi" />
			</td>
		</tr>
		<tr>
			<th><label for="outlet_maps_query"><?php esc_html_e( 'Kueri / Link Google Maps', 'cleaniquemart' ); ?></label></th>
			<td>
				<input type="text" id="outlet_maps_query" name="outlet_maps_query" value="<?php echo esc_attr( $maps_query ); ?>" placeholder="Contoh: Cleanique+Mart+Tapos+Depok atau URL Google Maps" />
				<span class="cm-meta-desc">Digunakan untuk tombol navigasi Google Maps dan kueri embed otomatis.</span>
			</td>
		</tr>
		<tr>
			<th><label for="outlet_maps_embed"><?php esc_html_e( 'Kode Embed / Iframe Google Maps (Opsional)', 'cleaniquemart' ); ?></label></th>
			<td>
				<textarea id="outlet_maps_embed" name="outlet_maps_embed" rows="3" placeholder="Tempel kode <iframe> dari Google Maps jika ingin menggunakan peta spesifik"><?php echo esc_textarea( $maps_embed ); ?></textarea>
				<span class="cm-meta-desc">Opsional: Jika dikosongkan, sistem akan otomatis membuat embed peta interaktif dari alamat dan kueri Google Maps di atas.</span>
			</td>
		</tr>
		<tr>
			<th><label for="outlet_services"><?php esc_html_e( 'Daftar Layanan Unggulan', 'cleaniquemart' ); ?></label></th>
			<td>
				<textarea id="outlet_services" name="outlet_services" rows="5" placeholder="Tulis 1 layanan per baris"><?php echo esc_textarea( is_array( $services ) ? implode( "\n", $services ) : $services ); ?></textarea>
				<span class="cm-meta-desc">Tulis satu layanan per baris (akan otomatis dijadikan poin-poin checklist).</span>
			</td>
		</tr>
		<tr>
			<th><label for="outlet_facilities"><?php esc_html_e( 'Fasilitas Outlet', 'cleaniquemart' ); ?></label></th>
			<td>
				<textarea id="outlet_facilities" name="outlet_facilities" rows="4" placeholder="Tulis 1 fasilitas per baris"><?php echo esc_textarea( is_array( $facilities ) ? implode( "\n", $facilities ) : $facilities ); ?></textarea>
				<span class="cm-meta-desc">Tulis satu fasilitas per baris (contoh: Area Parkir Luas, Pembayaran QRIS).</span>
			</td>
		</tr>
		<tr>
			<th><label for="outlet_gallery"><?php esc_html_e( 'Galeri Foto Gerai (Opsional)', 'cleaniquemart' ); ?></label></th>
			<td>
				<textarea id="outlet_gallery" name="outlet_gallery" rows="4" placeholder="Masukkan URL foto atau nama file gambar di assets/images/ (1 foto per baris)"><?php echo esc_textarea( is_array( $gallery ) ? implode( "\n", $gallery ) : $gallery ); ?></textarea>
				<span class="cm-meta-desc">Opsional: Masukkan URL foto gerai, dispenser refill, atau interior (1 per baris). Jika dikosongkan, sistem akan otomatis menampilkan kurasi galeri foto resmi outlet Cleanique Mart.</span>
			</td>
		</tr>
		<tr>
			<th><label for="outlet_instagram"><?php esc_html_e( 'Link Instagram Gerai', 'cleaniquemart' ); ?></label></th>
			<td>
				<input type="text" id="outlet_instagram" name="outlet_instagram" value="<?php echo esc_attr( $instagram ); ?>" placeholder="Contoh: https://instagram.com/cleaniquemart_tapos" />
				<span class="cm-meta-desc">URL profil Instagram gerai mitra atau akun resmi Cleanique Mart.</span>
			</td>
		</tr>
		<tr>
			<th><label for="outlet_tiktok"><?php esc_html_e( 'Link TikTok Gerai', 'cleaniquemart' ); ?></label></th>
			<td>
				<input type="text" id="outlet_tiktok" name="outlet_tiktok" value="<?php echo esc_attr( $tiktok ); ?>" placeholder="Contoh: https://tiktok.com/@cleaniquemart.depok" />
				<span class="cm-meta-desc">URL profil TikTok gerai mitra.</span>
			</td>
		</tr>
		<tr>
			<th><label for="outlet_facebook"><?php esc_html_e( 'Link Facebook Gerai', 'cleaniquemart' ); ?></label></th>
			<td>
				<input type="text" id="outlet_facebook" name="outlet_facebook" value="<?php echo esc_attr( $facebook ); ?>" placeholder="Contoh: https://facebook.com/cleaniquemart.tapos" />
				<span class="cm-meta-desc">URL Halaman Facebook gerai mitra.</span>
			</td>
		</tr>
		<tr>
			<th><label for="outlet_shopee"><?php esc_html_e( 'Marketplace Shopee', 'cleaniquemart' ); ?></label></th>
			<td>
				<input type="text" id="outlet_shopee" name="outlet_shopee" value="<?php echo esc_attr( $shopee ); ?>" placeholder="Contoh: https://shopee.co.id/... atau Cleanique Wangi Pacitan" style="margin-bottom:6px;" />
				<input type="text" id="outlet_shopee_name" name="outlet_shopee_name" value="<?php echo esc_attr( $shopee_name ); ?>" placeholder="Nama Toko Shopee (Contoh: Cleanique Wangi Pacitan)" />
				<span class="cm-meta-desc">Link dan nama toko Shopee resmi gerai mitra.</span>
			</td>
		</tr>
		<tr>
			<th><label for="outlet_tiktok_shop"><?php esc_html_e( 'Marketplace TikTok Shop', 'cleaniquemart' ); ?></label></th>
			<td>
				<input type="text" id="outlet_tiktok_shop" name="outlet_tiktok_shop" value="<?php echo esc_attr( $tiktok_shop ); ?>" placeholder="Contoh: cleaniquemartpacitan atau https://www.tiktok.com/@cleaniquemartpacitan" />
				<span class="cm-meta-desc">Username atau URL toko TikTok Shop cabang mitra.</span>
			</td>
		</tr>
		<tr>
			<th><label for="outlet_testimonial"><?php esc_html_e( 'Testimoni Mitra Cabang', 'cleaniquemart' ); ?></label></th>
			<td>
				<textarea id="outlet_testimonial" name="outlet_testimonial" rows="4" placeholder="Cerita atau kutipan pengalaman mitra selama menjalankan bisnis Cleanique Mart"><?php echo esc_textarea( $testimonial ); ?></textarea>
				<span class="cm-meta-desc">Kutipan testimoni pemilik gerai/mitra yang akan ditampilkan di card ulasan.</span>
			</td>
		</tr>
		<tr>
			<th><label for="outlet_video_embed"><?php esc_html_e( 'Embed Video TikTok (Opsional)', 'cleaniquemart' ); ?></label></th>
			<td>
				<textarea id="outlet_video_embed" name="outlet_video_embed" rows="4" placeholder="Tempel kode embed TikTok seperti <blockquote class='tiktok-embed' ...>"><?php echo esc_textarea( $video_embed ); ?></textarea>
				<span class="cm-meta-desc">Kode embed resmi video TikTok (review atau liputan gerai).</span>
			</td>
		</tr>
		<tr>
			<th><label for="outlet_ig_post"><?php esc_html_e( 'Postingan / Video Instagram (Opsional)', 'cleaniquemart' ); ?></label></th>
			<td>
				<input type="text" id="outlet_ig_post" name="outlet_ig_post" value="<?php echo esc_attr( $ig_post ); ?>" placeholder="Contoh: https://www.instagram.com/p/DY3hZfJv82S/" />
				<span class="cm-meta-desc">Link postingan reel atau video Instagram liputan gerai.</span>
			</td>
		</tr>
	</table>
	<?php
}

/**
 * 3. Simpan Post Meta
 */
function cleaniquemart_save_outlet_meta( $post_id ) {
	if ( ! isset( $_POST['cleaniquemart_outlet_nonce'] ) || ! wp_verify_nonce( $_POST['cleaniquemart_outlet_nonce'], 'cleaniquemart_save_outlet_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array(
		'_outlet_city'       => 'sanitize_text_field',
		'_outlet_landmark'   => 'sanitize_text_field',
		'_outlet_phone_wa'   => 'sanitize_text_field',
		'_outlet_hours'      => 'sanitize_text_field',
		'_outlet_status'     => 'sanitize_text_field',
		'_outlet_maps_query' => 'sanitize_text_field',
		'_outlet_address'     => 'sanitize_textarea_field',
		'_outlet_instagram'   => 'esc_url_raw',
		'_outlet_tiktok'      => 'esc_url_raw',
		'_outlet_facebook'    => 'esc_url_raw',
		'_outlet_shopee'      => 'sanitize_text_field',
		'_outlet_shopee_name' => 'sanitize_text_field',
		'_outlet_tiktok_shop' => 'sanitize_text_field',
		'_outlet_testimonial' => 'sanitize_textarea_field',
		'_outlet_ig_post'     => 'sanitize_text_field',
	);

	foreach ( $fields as $meta_key => $sanitizer ) {
		$post_key = substr( $meta_key, 1 );
		if ( isset( $_POST[ $post_key ] ) ) {
			update_post_meta( $post_id, $meta_key, call_user_func( $sanitizer, $_POST[ $post_key ] ) );
		}
	}

	// Maps Embed (Allowed HTML iframe)
	if ( isset( $_POST['outlet_maps_embed'] ) ) {
		$allowed_html = array(
			'iframe' => array(
				'src'             => true,
				'width'           => true,
				'height'          => true,
				'style'           => true,
				'frameborder'     => true,
				'allowfullscreen' => true,
				'loading'         => true,
				'referrerpolicy'  => true,
			),
		);
		update_post_meta( $post_id, '_outlet_maps_embed', wp_kses( trim( $_POST['outlet_maps_embed'] ), $allowed_html ) );
	}

	// Video Embed (TikTok / Video Embed HTML)
	if ( isset( $_POST['outlet_video_embed'] ) ) {
		$allowed_video_html = array(
			'blockquote' => array(
				'class'         => true,
				'cite'          => true,
				'data-video-id' => true,
				'style'         => true,
			),
			'section'    => array(),
			'a'          => array(
				'target' => true,
				'title'  => true,
				'href'   => true,
			),
			'script'     => array(
				'async' => true,
				'src'   => true,
			),
			'iframe'     => array(
				'src'             => true,
				'width'           => true,
				'height'          => true,
				'style'           => true,
				'frameborder'     => true,
				'allowfullscreen' => true,
			),
		);
		update_post_meta( $post_id, '_outlet_video_embed', wp_kses( trim( $_POST['outlet_video_embed'] ), $allowed_video_html ) );
	}

	// Services (array)
	if ( isset( $_POST['outlet_services'] ) ) {
		$lines = explode( "\n", str_replace( "\r", "", $_POST['outlet_services'] ) );
		$services = array();
		foreach ( $lines as $line ) {
			$trimmed = trim( sanitize_text_field( $line ) );
			if ( ! empty( $trimmed ) ) {
				$services[] = $trimmed;
			}
		}
		update_post_meta( $post_id, '_outlet_services', $services );
	}

	// Facilities (array)
	if ( isset( $_POST['outlet_facilities'] ) ) {
		$lines = explode( "\n", str_replace( "\r", "", $_POST['outlet_facilities'] ) );
		$facilities = array();
		foreach ( $lines as $line ) {
			$trimmed = trim( sanitize_text_field( $line ) );
			if ( ! empty( $trimmed ) ) {
				$facilities[] = $trimmed;
			}
		}
		update_post_meta( $post_id, '_outlet_facilities', $facilities );
	}

	// Gallery (array)
	if ( isset( $_POST['outlet_gallery'] ) ) {
		$lines = explode( "\n", str_replace( "\r", "", $_POST['outlet_gallery'] ) );
		$gallery_list = array();
		foreach ( $lines as $line ) {
			$trimmed = trim( sanitize_text_field( $line ) );
			if ( ! empty( $trimmed ) ) {
				$gallery_list[] = $trimmed;
			}
		}
		update_post_meta( $post_id, '_outlet_gallery', $gallery_list );
	}
}
add_action( 'save_post_cleanique_outlet', 'cleaniquemart_save_outlet_meta' );

/**
 * 4. Custom Admin Columns di Dashboard
 */
function cleaniquemart_outlet_admin_columns( $columns ) {
	$new_columns = array(
		'cb'          => $columns['cb'],
		'thumbnail'   => __( 'Foto', 'cleaniquemart' ),
		'title'       => __( 'Nama Cabang Mitra', 'cleaniquemart' ),
		'city'        => __( 'Kota / Lokasi', 'cleaniquemart' ),
		'phone'       => __( 'WhatsApp Cabang', 'cleaniquemart' ),
		'status'      => __( 'Status', 'cleaniquemart' ),
		'taxonomy-outlet_region' => __( 'Wilayah', 'cleaniquemart' ),
		'date'        => $columns['date'],
	);
	return $new_columns;
}
add_filter( 'manage_cleanique_outlet_posts_columns', 'cleaniquemart_outlet_admin_columns' );

function cleaniquemart_outlet_admin_custom_column( $column, $post_id ) {
	switch ( $column ) {
		case 'thumbnail':
			if ( has_post_thumbnail( $post_id ) ) {
				echo get_the_post_thumbnail( $post_id, array( 60, 45 ), array( 'style' => 'border-radius:6px; object-fit:cover;' ) );
			} else {
				echo '<span style="color:#aaa; font-size:11px;">(Belum ada)</span>';
			}
			break;

		case 'city':
			$city = get_post_meta( $post_id, '_outlet_city', true );
			echo esc_html( $city ? $city : '-' );
			break;

		case 'phone':
			$phone = get_post_meta( $post_id, '_outlet_phone_wa', true );
			if ( $phone ) {
				echo '<a href="' . esc_url( 'https://wa.me/' . preg_replace( '/^0/', '62', preg_replace( '/\D/', '', $phone ) ) ) . '" target="_blank" style="color:#25D366; font-weight:600;">' . esc_html( $phone ) . '</a>';
			} else {
				echo '-';
			}
			break;

		case 'status':
			$status = get_post_meta( $post_id, '_outlet_status', true );
			echo '<span style="display:inline-block; padding:2px 8px; background:#e8f5e9; color:#2e7d32; border-radius:12px; font-size:11px; font-weight:600;">' . esc_html( $status ? $status : 'Mitra Resmi' ) . '</span>';
			break;
	}
}
add_action( 'manage_cleanique_outlet_posts_custom_column', 'cleaniquemart_outlet_admin_custom_column', 10, 2 );

/**
 * 5. Helper Function: Ambil Semua Outlet (Database dengan Fallback)
 */
function cleaniquemart_get_all_outlets() {
	$query = new WP_Query( array(
		'post_type'      => 'cleanique_outlet',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
	) );

	$theme_uri = get_template_directory_uri();
	$outlets   = array();

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$post_id = get_the_ID();

			$regions = get_the_terms( $post_id, 'outlet_region' );
			$region_slug = 'semua';
			$region_lbl  = 'Semua Wilayah';
			if ( ! empty( $regions ) && ! is_wp_error( $regions ) ) {
				$region_slug = $regions[0]->slug;
				$region_lbl  = $regions[0]->name;
			}

			// Normalized region filter slug for UI buttons (e.g. jawa-timur -> jatim, jawa-tengah-diy -> jateng-diy)
			$filter_slug = $region_slug;
			if ( 'jawa-timur' === $region_slug ) {
				$filter_slug = 'jatim';
			} elseif ( 'jawa-tengah-diy' === $region_slug ) {
				$filter_slug = 'jateng-diy';
			}

			// Image
			$image_url = '';
			if ( has_post_thumbnail( $post_id ) ) {
				$image_url = get_the_post_thumbnail_url( $post_id, 'large' );
			}

			$services   = get_post_meta( $post_id, '_outlet_services', true );
			$facilities = get_post_meta( $post_id, '_outlet_facilities', true );

			$outlets[] = array(
				'id'          => get_post_field( 'post_name', $post_id ),
				'post_id'     => $post_id,
				'name'        => get_the_title(),
				'permalink'   => get_permalink( $post_id ),
				'region'      => $filter_slug,
				'region_slug' => $region_slug,
				'region_lbl'  => $region_lbl,
				'city'        => get_post_meta( $post_id, '_outlet_city', true ),
				'addr'        => get_post_meta( $post_id, '_outlet_address', true ),
				'landmark'    => get_post_meta( $post_id, '_outlet_landmark', true ),
				'phone'       => get_post_meta( $post_id, '_outlet_phone_wa', true ),
				'hours'       => get_post_meta( $post_id, '_outlet_hours', true ),
				'image'       => $image_url,
				'maps_query'  => get_post_meta( $post_id, '_outlet_maps_query', true ),
				'maps_embed'  => get_post_meta( $post_id, '_outlet_maps_embed', true ),
				'status'      => get_post_meta( $post_id, '_outlet_status', true ),
				'services'    => is_array( $services ) ? $services : array(),
				'facilities'  => is_array( $facilities ) ? $facilities : array(),
				'gallery'     => get_post_meta( $post_id, '_outlet_gallery', true ),
				'instagram'   => get_post_meta( $post_id, '_outlet_instagram', true ),
				'tiktok'      => get_post_meta( $post_id, '_outlet_tiktok', true ),
				'facebook'    => get_post_meta( $post_id, '_outlet_facebook', true ),
				'shopee'      => get_post_meta( $post_id, '_outlet_shopee', true ),
				'shopee_name' => get_post_meta( $post_id, '_outlet_shopee_name', true ),
				'tiktok_shop' => get_post_meta( $post_id, '_outlet_tiktok_shop', true ),
				'testimonial' => get_post_meta( $post_id, '_outlet_testimonial', true ),
				'video_embed' => get_post_meta( $post_id, '_outlet_video_embed', true ),
				'ig_post'     => get_post_meta( $post_id, '_outlet_ig_post', true ),
				'content'     => get_post_field( 'post_content', $post_id ),
			);
		}
		wp_reset_postdata();
	}

	return $outlets;
}

/**
 * 6. Auto-Seeder: Jika data CPT masih kosong di database, buatkan data awal mitra
 */
function cleaniquemart_maybe_seed_outlets() {
	if ( ! is_admin() ) {
		return;
	}

	$seeded = get_option( 'cleaniquemart_outlets_seeded_v1', false );
	if ( $seeded ) {
		return;
	}

	// Cek apakah sudah ada post
	$count = wp_count_posts( 'cleanique_outlet' );
	if ( isset( $count->publish ) && $count->publish > 0 ) {
		update_option( 'cleaniquemart_outlets_seeded_v1', true );
		return;
	}

	$default_outlets = array(
		array(
			'slug'       => 'cleanique-mart-tapos-depok',
			'name'       => 'Cleanique Mart Tapos Depok',
			'region'     => 'Jabodetabek',
			'city'       => 'Kota Depok, Jawa Barat',
			'addr'       => 'Jl. Raya Tapos 17-A depan Perumahan Permata Cimanggis, Tapos, Kota Depok, Jawa Barat 16457',
			'landmark'   => 'Tepat di depan gerbang utama Perumahan Permata Cimanggis',
			'phone'      => '087885590088',
			'hours'      => 'Senin – Minggu: 08.00 – 20.00 WIB',
			'maps_query' => 'Cleanique+Mart+Tapos+Depok',
			'status'     => 'Mitra Resmi Terverifikasi',
			'services'   => array(
				'Depot Isi Ulang Sabun Curah (Deterjen Matic, Softener, Cuci Piring, Karbol Lantai, Pembersih Kaca)',
				'Koleksi Lengkap 30 Varian Bibit Parfum Laundry Grade A',
				'Penjualan Biang Sabun Konsentrat 5 Liter Hemat Pabrik',
				'Menerima Wadah & Jerigen Sendiri (Refill Station Ramah Lingkungan)',
				'Layanan Antar / Delivery Order & COD Area Tapos & Sekitarnya',
			),
			'facilities' => array(
				'Akses Jalan & Parkir Mobil / Motor Mudah',
				'Pembayaran QRIS (BCA/GoPay/OVO/ShopeePay) & Tunai',
				'Dispenser Higienis Standar PKRT Kemenkes RI',
				'Konsultasi Gratis Pemilihan Varian Parfum & Sabun Usaha',
			),
		),
		array(
			'slug'       => 'cleanique-mart-jakarta-timur',
			'name'       => 'Cleanique Mart Jakarta Timur',
			'region'     => 'Jabodetabek',
			'city'       => 'DKI Jakarta',
			'addr'       => 'Jl. Cipinang Kebembem I No. 24, RT.007/RW.7, Cipinang, Kec. Pulo Gadung, Kota Jakarta Timur, DKI Jakarta 13240',
			'landmark'   => 'Kawasan Cipinang Kebembem I, Pulo Gadung, Jakarta Timur',
			'phone'      => '087885590088',
			'hours'      => 'Senin – Minggu: 08.00 – 20.00 WIB',
			'maps_query' => 'Cleanique+Mart+Jakarta+Timur',
			'status'     => 'Mitra Resmi Terverifikasi',
			'services'   => array(
				'Isi Ulang Sabun Curah Laundry Komersial & Rumah Tangga',
				'30 Varian Parfum Laundry Tahan Lama Standar Hotel',
				'Paket Biang Konsentrat Cuci Piring & Deterjen Bikin Sendiri',
				'Refill Jerigen 5L & 20L untuk Usaha Laundry Kiloan',
				'Layanan Antar Express Area Pulo Gadung & Cipinang',
			),
			'facilities' => array(
				'Lokasi Strategis di Pusat Jakarta Timur',
				'Menerima Pembayaran QRIS & Transfer Bank',
				'Kran Dispenser Presisi & Higienis',
				'Konsultasi Formulasi Langsung Tim Ahli',
			),
		),
		array(
			'slug'       => 'cleanique-mart-maguwoharjo',
			'name'       => 'Cleanique Mart Maguwoharjo',
			'region'     => 'Jawa Tengah & DIY',
			'city'       => 'Sleman, D.I. Yogyakarta',
			'addr'       => 'Jl. Raya Tajem No. 6 RT/RW 02/30 Maguwoharjo, Kec. Depok, Kabupaten Sleman, D.I. Yogyakarta 55281',
			'landmark'   => 'Jalan Raya Tajem KM 1.5, Dekat Kampus Unriyo Maguwoharjo',
			'phone'      => '087885590088',
			'hours'      => 'Senin – Minggu: 08.00 – 20.00 WIB',
			'maps_query' => 'Cleanique+Mart+Tajem+Maguwoharjo',
			'status'     => 'Mitra Resmi Terverifikasi',
			'services'   => array(
				'Pusat Isi Ulang Sabun Curah Sleman & Jogja Timur',
				'Parfum Laundry 30 Varian Aroma (Waterbase & Solvent Grade A)',
				'Stok Biang Sabun 5L Siap Aduk untuk Laundry & Kos-kosan',
				'Harga Grosir untuk Pembelian Jerigen Usaha Laundry',
				'Layanan COD Maguwoharjo, Condongcatur & Seturan',
			),
			'facilities' => array(
				'Area Parkir Luas Pinggir Jalan Raya Tajem',
				'Pembayaran Cashless QRIS Semua Bank/E-Wallet',
				'Kran Higienis Cepat Standar Lab Pabrik',
				'Tersedia Sampel Tester Aroma Gratis',
			),
		),
		array(
			'slug'       => 'cleanique-mart-boyolali',
			'name'       => 'Cleanique Mart Boyolali',
			'region'     => 'Jawa Tengah & DIY',
			'city'       => 'Boyolali, Jawa Tengah',
			'addr'       => 'Jalan Jinten No. 10, Kel. Pulisen, Kec. Boyolali, Kabupaten Boyolali, Jawa Tengah 57316',
			'landmark'   => 'Pusat Kota Boyolali, Dekat Simpang Lima Boyolali',
			'phone'      => '087885590088',
			'hours'      => 'Senin – Minggu: 08.00 – 20.00 WIB',
			'maps_query' => 'Cleanique+Mart+Boyolali',
			'status'     => 'Mitra Resmi Terverifikasi',
			'services'   => array(
				'Depot Sabun Curah Resmi Terbesar di Boyolali',
				'Parfum Laundry Tahan Lama 30 Varian Favorit',
				'Biang Konsentrat Hemat Biaya Operasional Laundry',
				'Pengisian Galon & Botol Satuan Bebas Pilih Varian',
				'Pesan Antar Wilayah Boyolali Kota & Sekitarnya',
			),
			'facilities' => array(
				'Akses Truk & Mobil Sangat Nyaman',
				'Sistem Kasir Digital & Pembayaran QRIS',
				'Stok Bahan Kimia Pembersih Lengkap',
				'Garansi Kualitas Busa & Kekentalan',
			),
		),
	);

	foreach ( $default_outlets as $data ) {
		$post_id = wp_insert_post( array(
			'post_title'   => $data['name'],
			'post_name'    => $data['slug'],
			'post_type'    => 'cleanique_outlet',
			'post_status'  => 'publish',
			'post_content' => 'Hadir sebagai pusat distribusi dan depot isi ulang sabun curah resmi terpercaya di ' . $data['city'] . '.',
		) );

		if ( $post_id && ! is_wp_error( $post_id ) ) {
			// Set Term Region
			wp_set_object_terms( $post_id, $data['region'], 'outlet_region' );

			// Set Post Meta
			update_post_meta( $post_id, '_outlet_city', $data['city'] );
			update_post_meta( $post_id, '_outlet_address', $data['addr'] );
			update_post_meta( $post_id, '_outlet_landmark', $data['landmark'] );
			update_post_meta( $post_id, '_outlet_phone_wa', $data['phone'] );
			update_post_meta( $post_id, '_outlet_hours', $data['hours'] );
			update_post_meta( $post_id, '_outlet_status', $data['status'] );
			update_post_meta( $post_id, '_outlet_maps_query', $data['maps_query'] );
			update_post_meta( $post_id, '_outlet_services', $data['services'] );
			update_post_meta( $post_id, '_outlet_facilities', $data['facilities'] );
		}
	}

	update_option( 'cleaniquemart_outlets_seeded_v1', true );
}
add_action( 'admin_init', 'cleaniquemart_maybe_seed_outlets' );

/**
 * 7. Pretty URL Rewrite Rules: /mitra/<slug>/ -> detail-mitra
 */
function cleaniquemart_outlet_rewrite_rules() {
	add_rewrite_tag( '%mitra%', '([^&/]+)' );
	add_rewrite_rule( '^mitra/([^/]+)/?$', 'index.php?pagename=detail-mitra&mitra=$matches[1]', 'top' );
	add_rewrite_rule( '^mitra/?$', 'index.php?pagename=mitra-cleanique-mart', 'top' );
}
add_action( 'init', 'cleaniquemart_outlet_rewrite_rules', 10 );

function cleaniquemart_outlet_query_vars( $vars ) {
	$vars[] = 'mitra';
	return $vars;
}
add_filter( 'query_vars', 'cleaniquemart_outlet_query_vars' );

function cleaniquemart_flush_rewrite_on_update() {
	if ( get_option( 'cleaniquemart_rewrite_version' ) !== '2.1.1' ) {
		cleaniquemart_outlet_rewrite_rules();
		flush_rewrite_rules( false );
		update_option( 'cleaniquemart_rewrite_version', '2.1.1' );
	}
}
add_action( 'init', 'cleaniquemart_flush_rewrite_on_update', 20 );

/**
 * 8. Helper Function: Dapatkan List Foto Galeri untuk Outlet
 *
 * @param array|int|WP_Post $outlet Data outlet array atau Post ID / WP_Post
 * @param string            $img_dir Base URL assets/images/
 * @return array Array of gallery items [ ['url' => '', 'title' => '', 'desc' => '', 'badge' => ''] ]
 */
function cleaniquemart_get_outlet_gallery_items( $outlet, $img_dir = '' ) {
	if ( empty( $img_dir ) ) {
		$img_dir = get_template_directory_uri() . '/assets/images/';
	}

	$outlet_id      = '';
	$outlet_name    = '';
	$custom_gallery = array();
	$featured_img   = '';

	if ( is_numeric( $outlet ) || $outlet instanceof WP_Post ) {
		$post = get_post( $outlet );
		if ( $post ) {
			$outlet_id   = $post->post_name;
			$outlet_name = $post->post_title;
			$meta_gal    = get_post_meta( $post->ID, '_outlet_gallery', true );
			if ( ! empty( $meta_gal ) ) {
				$custom_gallery = is_array( $meta_gal ) ? $meta_gal : array_filter( array_map( 'trim', explode( "\n", str_replace( "\r", "", $meta_gal ) ) ) );
			}
			if ( has_post_thumbnail( $post->ID ) ) {
				$featured_img = get_the_post_thumbnail_url( $post->ID, 'large' );
			}
		}
	} elseif ( is_array( $outlet ) ) {
		$outlet_id   = isset( $outlet['id'] ) ? $outlet['id'] : ( isset( $outlet['slug'] ) ? $outlet['slug'] : '' );
		$outlet_name = isset( $outlet['name'] ) ? $outlet['name'] : 'Cleanique Mart';
		if ( ! empty( $outlet['gallery'] ) ) {
			$custom_gallery = is_array( $outlet['gallery'] ) ? $outlet['gallery'] : array_filter( array_map( 'trim', explode( "\n", str_replace( "\r", "", $outlet['gallery'] ) ) ) );
		}
		if ( ! empty( $outlet['image'] ) ) {
			$featured_img = ( strpos( $outlet['image'], 'http' ) === 0 ) ? $outlet['image'] : ( $img_dir . $outlet['image'] );
		}
	}

	// Jika ada custom gallery yang diisi di admin, gunakan itu
	if ( ! empty( $custom_gallery ) ) {
		$items  = array();
		$badges = array( 'Tampak Depan', 'Refill Station', 'Interior Toko', 'Display Produk', 'Fasilitas Gerai' );
		foreach ( $custom_gallery as $idx => $url ) {
			$url = trim( $url );
			if ( empty( $url ) ) continue;
			$full_url = ( strpos( $url, 'http' ) === 0 ) ? $url : ( $img_dir . $url );
			$badge    = isset( $badges[ $idx % count( $badges ) ] ) ? $badges[ $idx % count( $badges ) ] : 'Dokumentasi Gerai';
			$items[]  = array(
				'url'   => $full_url,
				'title' => $badge . ' - ' . $outlet_name,
				'desc'  => 'Dokumentasi foto resmi di gerai ' . $outlet_name . '.',
				'badge' => $badge,
			);
		}
		if ( ! empty( $items ) ) {
			return $items;
		}
	}

	// Kurasi foto berdasarkan spesifikasi cabang
	$clean_id = str_replace( 'cleanique-mart-', '', $outlet_id );
	$items    = array();

	switch ( $clean_id ) {
		case 'tapos-depok':
			$items = array(
				array(
					'url'   => $img_dir . 'cleanique-mart-tapos-depok.webp',
					'title' => 'Tampak Depan Gerai Tapos Depok',
					'desc'  => 'Gerai resmi Cleanique Mart Tapos Depok di depan Perumahan Permata Cimanggis dengan plang gerai resmi dan parkir luas.',
					'badge' => 'Tampak Depan',
				),
				array(
					'url'   => $img_dir . 'cleanique-mart-palembang-refil-sabun.webp',
					'title' => 'Stasiun Pengisian Sabun Curah (Refill Station)',
					'desc'  => 'Fasilitas dispenser kran higienis standar Kemenkes RI untuk isi ulang sabun deterjen, softener, dan cuci piring.',
					'badge' => 'Refill Station',
				),
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Jakarta-Timur-Dalam-Toko.webp',
					'title' => 'Suasana Interior & Rak Stok Persediaan',
					'desc'  => 'Ruang depot bersih dan tertata rapi dengan stok jerigen konsentrat sabun dan kemasan siap curah.',
					'badge' => 'Interior Depot',
				),
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Situbondo-Produk.webp',
					'title' => 'Display Produk & 30 Varian Bibit Parfum Laundry',
					'desc'  => 'Etalase lengkap 30 varian bibit parfum laundry grade A standar hotel dan deterjen matic hemat.',
					'badge' => 'Etalase Produk',
				),
			);
			break;

		case 'jakarta-timur':
			$items = array(
				array(
					'url'   => $img_dir . 'cleanique-mart-jakarta-timur-thumbnail.webp',
					'title' => 'Tampak Depan Cleanique Mart Jakarta Timur',
					'desc'  => 'Gerai resmi di Cipinang Pulo Gadung Jakarta Timur melayani kebutuhan sabun curah dan laundry.',
					'badge' => 'Tampak Depan',
				),
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Jakarta-Timur-Toko-scaled.webp',
					'title' => 'Stasiun Refill Sabun Curah Jakarta Timur',
					'desc'  => 'Dispenser isi ulang sabun curah ramah lingkungan dengan takaran presisi dan higienis.',
					'badge' => 'Refill Station',
				),
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Jakarta-Timur-Dalam-Toko.webp',
					'title' => 'Interior Toko & Rak Sabun Lengkap',
					'desc'  => 'Penataan rapi stok deterjen cair, pelicin setrika, softener, dan cairan pembersih lantai.',
					'badge' => 'Interior Toko',
				),
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Situbondo-Produk.webp',
					'title' => 'Pilihan Parfum Laundry & Bahan Konsentrat',
					'desc'  => 'Koleksi 30 varian aroma parfum laundry tahan lama dan biang konsentrat hemat biaya pabrik.',
					'badge' => 'Display Produk',
				),
			);
			break;

		case 'boyolali':
			$items = array(
				array(
					'url'   => $img_dir . 'Thumbnail-Mitra-Cleanique-Mart-Boyolali.webp',
					'title' => 'Tampak Depan Gerai Cleanique Mart Boyolali',
					'desc'  => 'Gerai resmi di Jl. Jinten Pulisen Boyolali dekat pusat kota dan Simpang Lima Boyolali.',
					'badge' => 'Tampak Depan',
				),
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Boyolali-Refil-Station.webp',
					'title' => 'Dispenser Pengisian Sabun Curah Boyolali',
					'desc'  => 'Refill station higienis berizin edar resmi Kemenkes RI untuk sabun deterjen dan softener pelembut.',
					'badge' => 'Refill Station',
				),
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Boyolali-Depan.webp',
					'title' => 'Area Parkir & Akses Toko Boyolali',
					'desc'  => 'Akses jalan protokol mudah dengan tempat parkir lapang untuk kendaraan roda dua maupun mobil.',
					'badge' => 'Fasilitas Gerai',
				),
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Boyolali-Depan-3.webp',
					'title' => 'Pelayanan Konsumen & Display Produk',
					'desc'  => 'Pelayanan cepat dan ramah dengan konsultasi pemilihan aroma bibit pewangi pakaian gratis.',
					'badge' => 'Pelayanan',
				),
			);
			break;

		case 'jambi':
			$items = array(
				array(
					'url'   => $img_dir . 'Thumbnail-Mitra-Cleanique-Mart-Jambi.webp',
					'title' => 'Tampak Depan Gerai Cleanique Mart Jambi',
					'desc'  => 'Pusat isi ulang sabun curah dan parfum laundry terlengkap di Tambak Sari, Jambi Selatan.',
					'badge' => 'Tampak Depan',
				),
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Jambi-Refill-Station.webp',
					'title' => 'Stasiun Pengisian Refill Sabun Jambi',
					'desc'  => 'Dispenser sabun curah berkualitas pabrik dengan takaran akurat dan higienis.',
					'badge' => 'Refill Station',
				),
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Jambi-Dalam-Toko.webp',
					'title' => 'Suasana Toko & Rak Persediaan',
					'desc'  => 'Toko nyaman dan bersih menyediakan aneka kemasan botol serta jerigen untuk konsumen.',
					'badge' => 'Interior Toko',
				),
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Jambi.webp',
					'title' => 'Display Produk & Stok Sabun',
					'desc'  => 'Ketersediaan deterjen busa, softener pelembut, cuci piring, dan parfum laundry grade A.',
					'badge' => 'Koleksi Produk',
				),
			);
			break;

		case 'situbondo':
			$items = array(
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Situbondo-Depan.webp',
					'title' => 'Tampak Depan Cleanique Mart Situbondo',
					'desc'  => 'Outlet resmi melayani masyarakat Panarukan Situbondo untuk isi ulang sabun hemat berkualitas.',
					'badge' => 'Tampak Depan',
				),
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Situbondo-1.webp',
					'title' => 'Interior Depot & Refill Station Situbondo',
					'desc'  => 'Stasiun isi ulang dengan kontainer bersih dan kran dispenser modern ramah lingkungan.',
					'badge' => 'Refill Station',
				),
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Situbondo-Produk.webp',
					'title' => 'Display Produk & Varian Parfum Laundry',
					'desc'  => 'Aneka aroma parfum laundry populer, deterjen konsentrat, dan sabun cuci piring wangi jeruk nipis.',
					'badge' => 'Display Produk',
				),
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Boyolali-Refil-Station.webp',
					'title' => 'Dispenser Higienis Standar PKRT',
					'desc'  => 'Sistem pengisian cepat dan higienis memudahkan pelanggan membawa wadah sendiri dari rumah.',
					'badge' => 'Fasilitas Gerai',
				),
			);
			break;

		case 'malang':
			$items = array(
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Malang-Depan-Toko.webp',
					'title' => 'Tampak Depan Gerai Cleanique Mart Malang',
					'desc'  => 'Gerai resmi di Jl. Mayjen Sungkono Kedungkandang Kota Malang dekat GOR Ken Arok.',
					'badge' => 'Tampak Depan',
				),
				array(
					'url'   => $img_dir . 'cleanique-mart-palembang-refil-sabun.webp',
					'title' => 'Stasiun Refill Sabun Curah Higienis',
					'desc'  => 'Dispenser kran modern dan higienis standar Kemenkes RI untuk isi ulang hemat.',
					'badge' => 'Refill Station',
				),
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Jakarta-Timur-Dalam-Toko.webp',
					'title' => 'Suasana Toko & Stok Persediaan',
					'desc'  => 'Persediaan deterjen laundry matic, karbol wangi sereh, dan pembersih lantai.',
					'badge' => 'Suasana Toko',
				),
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Situbondo-Produk.webp',
					'title' => 'Display Aneka Sabun & Parfum Laundry',
					'desc'  => '30 varian bibit parfum laundry standar hotel dan deterjen konsentrat hemat.',
					'badge' => 'Koleksi Produk',
				),
			);
			break;

		case 'pacitan':
			$items = array(
				array(
					'url'   => $img_dir . 'Thumbnail-Mitra-Cleanique-Mart-Pacitan.webp',
					'title' => 'Tampak Depan Gerai Cleanique Mart Pacitan',
					'desc'  => 'Gerai resmi Cleanique Mart di Pacitan melayani kebutuhan sabun curah dan chemical laundry berstandar resmi Kemenkes RI.',
					'badge' => 'Tampak Depan',
				),
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Pacitan-Refill-Station.webp',
					'title' => 'Stasiun Pengisian Sabun Curah (Refill Station)',
					'desc'  => 'Dispenser kran higienis standar lab pabrik untuk isi ulang deterjen matic, softener, dan cuci piring hemat s/d 50%.',
					'badge' => 'Refill Station',
				),
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Pacitan-Produk.webp',
					'title' => 'Display Produk & Koleksi Parfum Laundry',
					'desc'  => 'Etalase 30 pilihan varian bibit parfum laundry standar hotel dan biang konsentrat hemat biaya.',
					'badge' => 'Display Produk',
				),
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Pacitan-Interior.webp',
					'title' => 'Interior Toko & Rak Persediaan Sabun',
					'desc'  => 'Ruang depot bersih, tertata rapi, menyediakan jerigen kemasan dan menerima botol isi ulang dari rumah.',
					'badge' => 'Interior Toko',
				),
			);
			break;

		default:
			$front_img = ! empty( $featured_img ) ? $featured_img : ( $img_dir . 'cleanique-mart-tapos-depok.webp' );
			$items     = array(
				array(
					'url'   => $front_img,
					'title' => 'Tampak Depan Gerai ' . $outlet_name,
					'desc'  => 'Gerai resmi Cleanique Mart ' . $outlet_name . ' melayani isi ulang sabun curah dan deterjen laundry.',
					'badge' => 'Tampak Depan',
				),
				array(
					'url'   => $img_dir . 'cleanique-mart-palembang-refil-sabun.webp',
					'title' => 'Stasiun Pengisian Sabun Curah (Refill Station)',
					'desc'  => 'Dispenser kran higienis standar Kemenkes RI, bebas bawa wadah atau jerigen sendiri dari rumah.',
					'badge' => 'Refill Station',
				),
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Jakarta-Timur-Dalam-Toko.webp',
					'title' => 'Suasana Toko & Rak Persediaan Sabun',
					'desc'  => 'Penataan rapi stok sabun, jerigen konsentrat 5L, dan kemasan siap curah.',
					'badge' => 'Interior Depot',
				),
				array(
					'url'   => $img_dir . 'Cleanique-Mart-Situbondo-Produk.webp',
					'title' => 'Display Produk & 30 Varian Parfum Laundry',
					'desc'  => 'Pilihan lengkap 30 aroma parfum pakaian tahan lama dan deterjen hemat biaya.',
					'badge' => 'Etalase Produk',
				),
			);
			break;
	}

	return $items;
}
