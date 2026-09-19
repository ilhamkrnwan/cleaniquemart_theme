<?php
/**
 * Single Outlet Template (Local SEO Landing Page)
 *
 * @package CleaniqueMart
 */

get_header();

$post_id   = get_the_ID();
$city_name = get_post_meta( $post_id, '_outlet_city', true );
if ( empty( $city_name ) ) {
	$city_name = get_the_title();
}

$address    = get_post_meta( $post_id, '_outlet_address', true );
$landmark   = get_post_meta( $post_id, '_outlet_landmark', true );
$hours      = get_post_meta( $post_id, '_outlet_hours', true );
$status     = get_post_meta( $post_id, '_outlet_status', true );
$maps_query = get_post_meta( $post_id, '_outlet_maps_query', true );
$maps_embed = get_post_meta( $post_id, '_outlet_maps_embed', true );
$services   = get_post_meta( $post_id, '_outlet_services', true );
$facilities = get_post_meta( $post_id, '_outlet_facilities', true );

$phone = get_post_meta( $post_id, '_outlet_phone_wa', true );
if ( empty( $phone ) ) {
	$phone = get_theme_mod( 'cleaniquemart_wa_phone', '087885590088' );
}

$wa_branch_url = cleaniquemart_get_wa_url( 'Halo ' . get_the_title() . ', saya ingin memesan sabun isi ulang curah / parfum laundry di outlet Anda.', $phone );

$gmaps_url = ! empty( $maps_query ) ? ( filter_var( $maps_query, FILTER_VALIDATE_URL ) ? $maps_query : 'https://www.google.com/maps/search/?api=1&query=' . urlencode( $maps_query ) ) : 'https://www.google.com/maps/search/?api=1&query=' . urlencode( get_the_title() . ' ' . $address );

$embed_query = ! empty( $maps_query ) && ! filter_var( $maps_query, FILTER_VALIDATE_URL ) ? $maps_query : ( ! empty( $address ) ? ( get_the_title() . ' ' . $address ) : get_the_title() );

$fragrances = array(
	'Apple Green', 'Aqua Fresh', 'Baby Orchid', 'Bond', 'Bougenville', 
	'Bubble Gum', 'Bvlgary Extreme', 'Dunhill Blue', 'Exotic Green', 'Green Tea', 
	'J-Lo Luxury', 'Lavender', 'Melon', 'Molto Blue', 'Ocean Fresh', 
	'Orchid Floral', 'Orchid Smooth', 'Orchid Mystique', 'Orchid Passion', 'Orchid Love', 
	'Polo', 'Phylux', 'Phoenix', 'Sakura', 'Snappy', 
	'Strawberry', 'Vanilla', 'Violet', 'Lily', 'Kopi'
);

$gallery_items = function_exists( 'cleaniquemart_get_outlet_gallery_items' ) ? cleaniquemart_get_outlet_gallery_items( $post_id ) : array();

$instagram_meta = get_post_meta( $post_id, '_outlet_instagram', true );
$tiktok_meta    = get_post_meta( $post_id, '_outlet_tiktok', true );
$facebook_meta  = get_post_meta( $post_id, '_outlet_facebook', true );

$ig_url        = ! empty( $instagram_meta ) ? $instagram_meta : 'https://www.instagram.com/cleaniquemart_official';
$tiktok_url    = ! empty( $tiktok_meta ) ? $tiktok_meta : 'https://www.tiktok.com/@cleaniquemart.official';
$fb_url        = ! empty( $facebook_meta ) ? $facebook_meta : 'https://www.facebook.com/cleaniquemart.official';
$canonical_url = get_permalink( $post_id );
$share_title   = 'Pusat Isi Ulang Sabun Curah di ' . $city_name . ' - ' . get_the_title();
$share_wa_text = 'Tempat isi ulang sabun curah & chemical laundry resmi di ' . $city_name . ': ' . get_the_title() . ' ' . $canonical_url;
?>

<style>
.cm-outlet-gallery-item {
	transition: all 0.25s ease;
}
.cm-outlet-gallery-item:hover {
	transform: translateY(-3px);
	box-shadow: 0 10px 24px rgba(0, 71, 165, 0.16) !important;
	border-color: #0047A5 !important;
}
.cm-outlet-gallery-item img {
	transition: transform 0.4s ease;
}
.cm-outlet-gallery-item:hover img {
	transform: scale(1.05);
}
@media (max-width: 680px) {
	.cm-outlet-gallery-grid {
		grid-template-columns: 1fr !important;
		gap: 14px !important;
	}
	.cm-outlet-gallery-item {
		height: 220px !important;
	}
}
</style>

<main id="main-content" class="cm-main-content">
	<section class="cm-hero" style="padding-bottom:3.5rem;">
		<div class="cm-container cm-container-narrow" style="text-align:center;">
			<div class="cm-badge-glass-hero cm-badge-glass-hero-dark" style="margin-bottom:18px;">
				<?php echo esc_html( $status ? $status : 'Cabang Resmi Cleanique Mart' ); ?>
			</div>
			<h1 class="cm-hero-title"><?php the_title(); ?></h1>
			<p class="cm-hero-lead">
				Hanya Disini pusat isi ulang sabun di <?php echo esc_html( $city_name ); ?> paling lengkap !!! Kualitas pabrik langsung berizin edar resmi Kemenkes RI.
			</p>
			<div class="cm-hero-cta-group" style="justify-content:center; gap:12px; flex-wrap:wrap;">
				<a href="<?php echo esc_url( $wa_branch_url ); ?>" class="cm-btn cm-btn-emerald cm-btn-lg" target="_blank" rel="noopener noreferrer">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2 22l4.978-1.304A9.96 9.96 0 0 0 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18a7.96 7.96 0 0 1-4.076-1.113l-.292-.174-3.038.796.812-2.965-.19-.305A7.96 7.96 0 0 1 4 12c0-4.411 3.589-8 8-8s8 3.589 8 8-3.589 8-8 8z"/></svg>
					Hubungi WhatsApp <?php echo esc_html( $city_name ); ?>
				</a>
				<?php if ( $gmaps_url ) : ?>
					<a href="<?php echo esc_url( $gmaps_url ); ?>" class="cm-btn cm-btn-secondary cm-btn-lg" target="_blank" rel="noopener noreferrer">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
						Petunjuk Arah Maps
					</a>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="cm-section">
		<div class="cm-container cm-container-narrow">
			<div style="font-size:1.05rem;line-height:1.8;color:var(--cm-dark-800);display:flex;flex-direction:column;gap:2rem;">
				
				<?php if ( has_post_thumbnail() ) : 
					$featured_full_url = get_the_post_thumbnail_url( $post_id, 'full' );
				?>
					<div style="border-radius:var(--cm-radius-lg); overflow:hidden; box-shadow:0 8px 24px rgba(0,0,0,0.08); max-height:450px;">
						<a href="<?php echo esc_url( $featured_full_url ); ?>" 
						   class="cm-lightbox-trigger" 
						   data-title="<?php the_title_attribute(); ?>" 
						   data-desc="Foto Gerai Resmi Cleanique Mart <?php echo esc_attr( $city_name ); ?>"
						   title="<?php the_title_attribute(); ?>"
						   style="display:block; position:relative; overflow:hidden;">
							<?php the_post_thumbnail( 'full', array( 'style' => 'width:100%; height:100%; object-fit:cover; display:block;' ) ); ?>
						</a>
					</div>
				<?php endif; ?>

				<!-- Section 1 -->
				<div style="background:#FFFFFF;border:1px solid var(--cm-border);border-radius:var(--cm-radius-lg);padding:2rem;">
					<h2 style="font-family:var(--cm-font-heading);font-size:1.5rem;font-weight:800;color:var(--cm-primary-900);margin-bottom:0.75rem;">
						Pusat Isi Ulang Sabun <?php echo esc_html( $city_name ); ?>
					</h2>
					<p>
						Tempatnya jualan sabun di <?php echo esc_html( $city_name ); ?>, <strong><?php the_title(); ?></strong> menyediakan sabun untuk kebutuhan usaha laundry komersial dan pemakaian rumah tangga sehari-hari. Sedia deterjen matic, deterjen extra busa, softener pelembut, sabun cuci piring konsentrat, sabun pel lantai, serta paket bahan konsentrat hemat.
					</p>
					<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
						<?php if ( get_the_content() ) : ?>
							<div style="margin-top:1rem;padding-top:1rem;border-top:1px dashed var(--cm-border);">
								<?php the_content(); ?>
							</div>
						<?php endif; ?>
					<?php endwhile; endif; ?>
				</div>

				<!-- Section: Galeri Foto Outlet -->
				<?php if ( ! empty( $gallery_items ) ) : ?>
					<div style="background:#FFFFFF;border:1px solid var(--cm-border);border-radius:var(--cm-radius-lg);padding:2rem;">
						<div style="margin-bottom:1.5rem;padding-bottom:1rem;border-bottom:1px solid var(--cm-border);">
							<h2 style="font-family:var(--cm-font-heading);font-size:1.4rem;font-weight:800;color:var(--cm-primary-900);margin:0;display:flex;align-items:center;gap:8px;">
								<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0047A5" stroke-width="2.2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
								Galeri Foto Gerai &amp; Depot Sabun
							</h2>
						</div>

						<div class="cm-gallery-grid cm-outlet-gallery-grid" style="display:grid;grid-template-columns:repeat(2, 1fr);gap:16px;">
							<?php foreach ( $gallery_items as $item ) : ?>
							<a href="<?php echo esc_url( $item['url'] ); ?>" 
							   class="cm-lightbox-trigger cm-outlet-gallery-item" 
							   data-title="<?php echo esc_attr( $item['title'] ); ?>" 
							   data-desc="<?php echo esc_attr( $item['desc'] ); ?>"
							   title="<?php echo esc_attr( $item['title'] ); ?>"
							   style="position:relative;display:block;height:210px;border-radius:12px;overflow:hidden;background:#0f172a;border:1px solid #e2e8f0;text-decoration:none;box-shadow:0 2px 10px rgba(0,0,0,0.05);">
								
								<img src="<?php echo esc_url( $item['url'] ); ?>" 
								     alt="<?php echo esc_attr( $item['title'] ); ?>" 
								     loading="lazy"
								     style="width:100%;height:100%;object-fit:cover;display:block;">

								<!-- Gradient Overlay & Clean Title Only -->
								<div style="position:absolute;bottom:0;left:0;right:0;padding:14px 16px;background:linear-gradient(to top, rgba(15,23,42,0.85) 0%, rgba(15,23,42,0.2) 65%, transparent 100%);color:#ffffff;pointer-events:none;">
									<div style="font-family:var(--cm-font-heading);font-size:13.5px;font-weight:700;line-height:1.35;text-shadow:0 1px 3px rgba(0,0,0,0.6);">
										<?php echo esc_html( $item['title'] ); ?>
									</div>
								</div>
							</a>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>


				<!-- Section 2: 30 Fragrances -->
				<div style="background:#FFFFFF;border:1px solid var(--cm-border);border-radius:var(--cm-radius-lg);padding:2rem;">
					<h2 style="font-family:var(--cm-font-heading);font-size:1.5rem;font-weight:800;color:var(--cm-primary-900);margin-bottom:0.75rem;">
						Parfum Laundry <?php echo esc_html( $city_name ); ?> (30 Varian Aroma)
					</h2>
					<p style="margin-bottom:1rem;">
						Tempatnya jualan parfum laundry di <?php echo esc_html( $city_name ); ?>. Menyediakan bibit pewangi pakaian waterbase &amp; solvent grade A standar hotel:
					</p>
					<div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
						<?php foreach ( $fragrances as $f ) : ?>
							<span style="background:var(--cm-cyan-100);color:var(--cm-primary-800);font-size:0.8125rem;font-weight:700;padding:0.35rem 0.75rem;border-radius:var(--cm-radius-pill);">
								<?php echo esc_html( $f ); ?>
							</span>
						<?php endforeach; ?>
					</div>
				</div>

				<!-- Section 3: Dishwashing & Floor Cleaner -->
				<div style="background:#FFFFFF;border:1px solid var(--cm-border);border-radius:var(--cm-radius-lg);padding:2rem;">
					<h2 style="font-family:var(--cm-font-heading);font-size:1.5rem;font-weight:800;color:var(--cm-primary-900);margin-bottom:0.75rem;">
						Sabun Cuci Piring &amp; Karbol Lantai <?php echo esc_html( $city_name ); ?>
					</h2>
					<p>
						Menghadirkan sabun cuci piring berkualitas tinggi di <?php echo esc_html( $city_name ); ?> untuk kebutuhan rumah tangga hingga usaha kuliner, warung makan, dan restoran. Formula konsentratnya efektif mengangkat lemak membandel, hemat pemakaian, dan aman untuk peralatan makan.
					</p>
				</div>

				<!-- Section 4: Google Maps Embed Card -->
				<div style="background:#FFFFFF;border:1px solid var(--cm-border);border-radius:var(--cm-radius-lg);overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,0.04);">
					<div style="padding:1.25rem 1.75rem; border-bottom:1px solid var(--cm-border); display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
						<h3 style="font-family:var(--cm-font-heading);font-size:1.25rem;font-weight:800;color:var(--cm-primary-900);margin:0;display:flex;align-items:center;gap:8px;">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0047A5" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
							Peta Lokasi Google Maps
						</h3>
						<?php if ( $gmaps_url ) : ?>
							<a href="<?php echo esc_url( $gmaps_url ); ?>" class="cm-btn cm-btn-secondary" target="_blank" rel="noopener noreferrer" style="font-size:0.85rem; padding:6px 14px; border-radius:8px;">
								<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="3 11 22 2 13 21 11 13 3 11"></polygon></svg>
								Buka Aplikasi Maps
							</a>
						<?php endif; ?>
					</div>
					<div style="position:relative; width:100%; height:400px; background:#f1f5f9; line-height:0;">
						<?php if ( ! empty( $maps_embed ) && strpos( $maps_embed, '<iframe' ) !== false ) : ?>
							<div style="width:100%; height:100%;">
								<?php echo preg_replace( '/<iframe/i', '<iframe style="width:100% !important; height:100% !important; border:0 !important; display:block !important;"', $maps_embed ); ?>
							</div>
						<?php else : ?>
							<iframe 
								src="https://maps.google.com/maps?q=<?php echo urlencode( $embed_query ); ?>&t=&z=15&ie=UTF8&iwloc=&output=embed" 
								width="100%" 
								height="100%" 
								style="border:0; width:100%; height:100%; display:block;" 
								allowfullscreen="" 
								loading="lazy" 
								referrerpolicy="no-referrer-when-downgrade">
							</iframe>
						<?php endif; ?>
					</div>
				</div>

				<!-- Location & Contact Info -->
				<div style="background:var(--cm-light-200);border:1px solid var(--cm-border);border-radius:var(--cm-radius-lg);padding:2rem;text-align:center;">
					<h3 style="font-family:var(--cm-font-heading);font-size:1.25rem;font-weight:800;margin-bottom:0.5rem;">
						Kunjungi Alamat Outlet Kami di <?php echo esc_html( $city_name ); ?>
					</h3>
					<?php if ( $address ) : ?>
						<p style="color:var(--cm-dark-700);margin-bottom:0.5rem;font-weight:600;"><?php echo esc_html( $address ); ?></p>
					<?php endif; ?>
					<?php if ( $landmark ) : ?>
						<p style="color:var(--cm-dark-600);margin-bottom:0.75rem;font-size:0.95rem;"><em>Patokan: <?php echo esc_html( $landmark ); ?></em></p>
					<?php endif; ?>
					<?php if ( $hours ) : ?>
						<p style="color:var(--cm-dark-600);margin-bottom:1.5rem;font-size:0.9rem;display:flex;align-items:center;justify-content:center;gap:6px;">
							<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
							<span>Jam Buka: <?php echo esc_html( $hours ); ?></span>
						</p>
					<?php endif; ?>
					<div style="display:flex; justify-content:center; gap:10px; flex-wrap:wrap;">
						<a href="<?php echo esc_url( $wa_branch_url ); ?>" class="cm-btn cm-btn-emerald" target="_blank" rel="noopener noreferrer">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2 22l4.978-1.304A9.96 9.96 0 0 0 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18a7.96 7.96 0 0 1-4.076-1.113l-.292-.174-3.038.796.812-2.965-.19-.305A7.96 7.96 0 0 1 4 12c0-4.411 3.589-8 8-8s8 3.589 8 8-3.589 8-8 8z"/></svg>
							Pesan Sabun Isi Ulang via WA
						</a>
						<?php if ( $gmaps_url ) : ?>
							<a href="<?php echo esc_url( $gmaps_url ); ?>" class="cm-btn cm-btn-secondary" target="_blank" rel="noopener noreferrer">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
								Buka di Google Maps
							</a>
						<?php endif; ?>
					</div>

					<!-- Media Sosial Gerai & Bagikan -->
					<div style="margin-top:1.5rem;padding-top:1.25rem;border-top:1px solid var(--cm-border);display:flex;flex-direction:column;gap:1rem;">
						<div style="display:flex;align-items:center;justify-content:center;gap:12px;flex-wrap:wrap;">
							<span style="font-size:0.875rem;font-weight:700;color:var(--cm-dark-700);">Media Sosial Gerai:</span>
							<a href="<?php echo esc_url( $ig_url ); ?>" target="_blank" rel="noopener noreferrer" title="Instagram Gerai" style="display:inline-flex;align-items:center;gap:5px;padding:6px 12px;background:#fdf2f8;border:1px solid #fbcfe8;border-radius:8px;color:#db2777;font-size:0.8125rem;font-weight:700;text-decoration:none;">
								<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
								<span>Instagram</span>
							</a>
							<a href="<?php echo esc_url( $tiktok_url ); ?>" target="_blank" rel="noopener noreferrer" title="TikTok Gerai" style="display:inline-flex;align-items:center;gap:5px;padding:6px 12px;background:#f8fafc;border:1px solid #cbd5e1;border-radius:8px;color:#0f172a;font-size:0.8125rem;font-weight:700;text-decoration:none;">
								<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.298-.002.595.042.88.13V9.4a6.33 6.33 0 0 0-1-.08A6.34 6.34 0 0 0 3 15.66a6.34 6.34 0 0 0 10.86 4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-2.04-.52 4.79 4.79 0 0 1-1-.87l1.04-.79c.92.83 2.1 1.3 3.32 1.33v-3.4c-.12-.02-.24-.03-.36-.04z"/></svg>
								<span>TikTok</span>
							</a>
							<a href="<?php echo esc_url( $fb_url ); ?>" target="_blank" rel="noopener noreferrer" title="Facebook Gerai" style="display:inline-flex;align-items:center;gap:5px;padding:6px 12px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;color:#1877f2;font-size:0.8125rem;font-weight:700;text-decoration:none;">
								<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
								<span>Facebook</span>
							</a>
						</div>

						<div style="display:flex;align-items:center;justify-content:center;gap:8px;flex-wrap:wrap;">
							<span style="font-size:0.875rem;font-weight:700;color:var(--cm-dark-700);">Bagikan:</span>
							<a href="https://api.whatsapp.com/send?text=<?php echo urlencode( $share_wa_text ); ?>" target="_blank" rel="noopener noreferrer" title="Bagikan ke WhatsApp" style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;color:#16a34a;text-decoration:none;">
								<svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2 22l4.978-1.304A9.96 9.96 0 0 0 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18a7.96 7.96 0 0 1-4.076-1.113l-.292-.174-3.038.796.812-2.965-.19-.305A7.96 7.96 0 0 1 4 12c0-4.411 3.589-8 8-8s8 3.589 8 8-3.589 8-8 8z"/></svg>
							</a>
							<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode( $canonical_url ); ?>" target="_blank" rel="noopener noreferrer" title="Bagikan ke Facebook" style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;color:#1877f2;text-decoration:none;">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
							</a>
							<a href="https://twitter.com/intent/tweet?text=<?php echo urlencode( $share_title ); ?>&url=<?php echo urlencode( $canonical_url ); ?>" target="_blank" rel="noopener noreferrer" title="Bagikan ke X" style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;background:#f8fafc;border:1px solid #cbd5e1;border-radius:8px;color:#0f172a;text-decoration:none;">
								<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
							</a>
							<button onclick="shareOrCopyOutlet()" title="Salin Tautan" style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;background:#f8fafc;border:1px solid #cbd5e1;border-radius:8px;color:#475569;cursor:pointer;">
								<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
							</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Closing CTA Gerai Mitra -->
	<section style="background:#0f172a;color:#ffffff;padding:48px 20px;text-align:center;">
		<div style="max-width:720px;margin:0 auto;">
			<h2 style="font-family:var(--cm-font-heading);font-size:clamp(20px,2.5vw,26px);font-weight:800;color:#ffffff;margin:0 0 10px 0;line-height:1.3;">
				Pesan Sabun Isi Ulang di <?php the_title(); ?>
			</h2>
			<p style="font-size:14.5px;color:#94a3b8;margin:0 0 24px 0;line-height:1.6;">
				Kunjungi gerai kami langsung di <?php echo esc_html( $city_name ); ?> atau hubungi via WhatsApp untuk cek stok dan pemesanan pasokan laundry.
			</p>
			<div style="display:flex;justify-content:center;gap:12px;flex-wrap:wrap;">
				<a href="<?php echo esc_url( $wa_branch_url ); ?>" class="cm-btn cm-btn-emerald" target="_blank" rel="noopener noreferrer" style="font-weight:700;padding:12px 26px;border-radius:999px;">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2 22l4.978-1.304A9.96 9.96 0 0 0 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18a7.96 7.96 0 0 1-4.076-1.113l-.292-.174-3.038.796.812-2.965-.19-.305A7.96 7.96 0 0 1 4 12c0-4.411 3.589-8 8-8s8 3.589 8 8-3.589 8-8 8z"/></svg>
					Hubungi via WhatsApp
				</a>
				<?php if ( $gmaps_url ) : ?>
				<a href="<?php echo esc_url( $gmaps_url ); ?>" class="cm-btn cm-btn-secondary" target="_blank" rel="noopener noreferrer" style="font-weight:600;padding:12px 24px;border-radius:999px;border:1px solid rgba(255,255,255,0.2);background:rgba(255,255,255,0.1);color:#fff;">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="3 11 22 2 13 21 11 13 3 11"></polygon></svg>
					Petunjuk Arah Maps
				</a>
				<?php endif; ?>
			</div>
			<?php if ( $address ) : ?>
			<div style="margin-top:20px;font-size:13px;color:#94a3b8;display:flex;align-items:center;justify-content:center;gap:16px;flex-wrap:wrap;line-height:1.5;">
				<span style="display:inline-flex;align-items:center;gap:6px;">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
					<span><?php echo esc_html( $address ); ?></span>
				</span>
				<?php if ( $hours ) : ?>
				<span style="color:#475569;display:inline-block;">•</span>
				<span style="display:inline-flex;align-items:center;gap:6px;">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
					<span><?php echo esc_html( $hours ); ?></span>
				</span>
				<?php endif; ?>
			</div>
			<?php endif; ?>

			<!-- Sosmed & Share Row in Closing CTA -->
			<div style="margin-top:22px;padding-top:18px;border-top:1px solid rgba(255,255,255,0.1);display:flex;align-items:center;justify-content:center;gap:18px;flex-wrap:wrap;">
				<div style="display:flex;align-items:center;gap:10px;">
					<span style="font-size:12px;color:#94a3b8;font-weight:600;">Sosmed Gerai:</span>
					<a href="<?php echo esc_url( $ig_url ); ?>" target="_blank" rel="noopener noreferrer" title="Instagram Gerai" style="color:#cbd5e1;transition:color 0.2s;display:inline-flex;" onmouseover="this.style.color='#f472b6'" onmouseout="this.style.color='#cbd5e1'">
						<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
					</a>
					<a href="<?php echo esc_url( $tiktok_url ); ?>" target="_blank" rel="noopener noreferrer" title="TikTok Gerai" style="color:#cbd5e1;transition:color 0.2s;display:inline-flex;" onmouseover="this.style.color='#ffffff'" onmouseout="this.style.color='#cbd5e1'">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.298-.002.595.042.88.13V9.4a6.33 6.33 0 0 0-1-.08A6.34 6.34 0 0 0 3 15.66a6.34 6.34 0 0 0 10.86 4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-2.04-.52 4.79 4.79 0 0 1-1-.87l1.04-.79c.92.83 2.1 1.3 3.32 1.33v-3.4c-.12-.02-.24-.03-.36-.04z"/></svg>
					</a>
					<a href="<?php echo esc_url( $fb_url ); ?>" target="_blank" rel="noopener noreferrer" title="Facebook Gerai" style="color:#cbd5e1;transition:color 0.2s;display:inline-flex;" onmouseover="this.style.color='#60a5fa'" onmouseout="this.style.color='#cbd5e1'">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
					</a>
				</div>
				<span style="color:#475569;display:inline-block;">•</span>
				<div style="display:flex;align-items:center;gap:10px;">
					<span style="font-size:12px;color:#94a3b8;font-weight:600;">Bagikan:</span>
					<a href="https://api.whatsapp.com/send?text=<?php echo urlencode( $share_wa_text ); ?>" target="_blank" rel="noopener noreferrer" title="Bagikan ke WhatsApp" style="color:#cbd5e1;transition:color 0.2s;display:inline-flex;" onmouseover="this.style.color='#4ade80'" onmouseout="this.style.color='#cbd5e1'">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2 22l4.978-1.304A9.96 9.96 0 0 0 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18a7.96 7.96 0 0 1-4.076-1.113l-.292-.174-3.038.796.812-2.965-.19-.305A7.96 7.96 0 0 1 4 12c0-4.411 3.589-8 8-8s8 3.589 8 8-3.589 8-8 8z"/></svg>
					</a>
					<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode( $canonical_url ); ?>" target="_blank" rel="noopener noreferrer" title="Bagikan ke Facebook" style="color:#cbd5e1;transition:color 0.2s;display:inline-flex;" onmouseover="this.style.color='#60a5fa'" onmouseout="this.style.color='#cbd5e1'">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
					</a>
					<button onclick="shareOrCopyOutlet()" title="Salin Tautan" style="background:none;border:none;padding:0;color:#cbd5e1;cursor:pointer;display:inline-flex;transition:color 0.2s;" onmouseover="this.style.color='#38bdf8'" onmouseout="this.style.color='#cbd5e1'">
						<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
					</button>
				</div>
			</div>
		</div>
	</section>
</main>

<!-- Toast Notification -->
<div id="cm-copy-toast" style="position:fixed;bottom:24px;left:50%;transform:translateX(-50%) translateY(20px);background:#0f172a;color:#fff;padding:12px 24px;border-radius:999px;font-size:13.5px;font-weight:700;opacity:0;transition:all 0.3s ease;z-index:9999;white-space:nowrap;pointer-events:none;display:inline-flex;align-items:center;gap:8px;box-shadow:0 10px 25px rgba(0,0,0,0.3);">
	<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
	<span id="cm-toast-text">Alamat berhasil disalin ke clipboard!</span>
</div>

<script>
function showCopyToast(msg) {
	var t = document.getElementById('cm-copy-toast');
	var textEl = document.getElementById('cm-toast-text');
	if (textEl && msg) {
		textEl.textContent = msg;
	}
	t.style.opacity = '1';
	t.style.transform = 'translateX(-50%) translateY(0)';
	setTimeout(function() {
		t.style.opacity = '0';
		t.style.transform = 'translateX(-50%) translateY(20px)';
	}, 2500);
}
function copyPageUrl() {
	var url = <?php echo wp_json_encode( $canonical_url ); ?>;
	if (navigator.clipboard) {
		navigator.clipboard.writeText(url).then(function() {
			showCopyToast('Tautan gerai berhasil disalin ke clipboard!');
		});
	}
}
function shareOrCopyOutlet() {
	var shareData = {
		title: <?php echo wp_json_encode( get_the_title() . ' - Cleanique Mart' ); ?>,
		text: <?php echo wp_json_encode( 'Pusat Isi Ulang Sabun Curah Resmi di ' . $city_name . ' - ' . get_the_title() ); ?>,
		url: <?php echo wp_json_encode( $canonical_url ); ?>
	};
	if (navigator.share) {
		navigator.share(shareData).catch(function() {});
	} else {
		copyPageUrl();
	}
}
</script>

<?php
get_footer();
