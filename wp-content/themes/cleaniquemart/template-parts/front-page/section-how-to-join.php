<?php
/**
 * Front Page Component: Cara Bergabung
 *
 * Clear 4-step numbered onboarding list with high-contrast WhatsApp CTA.
 *
 * @package CleaniqueMart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$theme_uri = get_template_directory_uri();
$wa_url    = cleaniquemart_get_wa_url( 'Halo *cleaniquemart.com* Saya Mau Minta Informasi Tentang Mitra Cleanique Mart' );

$steps = array(
	array(
		'num'   => '01',
		'title' => 'Isi formulir pendaftaran',
		'desc'  => 'Hubungi tim kami via WhatsApp untuk mulai registrasi dan cek ketersediaan area.',
	),
	array(
		'num'   => '02',
		'title' => 'Pilih paket kemitraan',
		'desc'  => 'Tentukan paket yang paling sesuai dengan kebutuhan lokasi dan target usaha Anda.',
	),
	array(
		'num'   => '03',
		'title' => 'Jadwalkan presentasi & survei lokasi',
		'desc'  => 'Tim kami memaparkan konsep depot serta mengecek kesiapan tempat usaha Anda.',
	),
	array(
		'num'   => '04',
		'title' => 'DP tanda jadi minimal <span>50%</span>',
		'desc'  => 'Konfirmasi tanda jadi di muka untuk mengunci area dan memulai persiapan outlet.',
	),
);
?>
<section id="section-1021-100" class="ct-section cm-htj-section" aria-labelledby="headline-1025-100">
	<div class="ct-section-inner-wrap">
		<div id="new_columns-1022-100" class="ct-new-columns">
			<div id="div_block-1023-100" class="ct-div-block">
				<h2 id="headline-1025-100" class="ct-headline atomic-secondary-heading">Cara Bergabung</h2>
				<p class="cm-htj-lead">Empat langkah jelas dari pendaftaran awal hingga persiapan depot Cleanique Mart Anda.</p>

				<ol id="div_block-1027-100" class="cm-htj-steps">
					<?php foreach ( $steps as $step ) : ?>
						<li class="cm-htj-step">
							<span class="cm-htj-step-num" aria-hidden="true"><?php echo esc_html( $step['num'] ); ?></span>
							<div class="cm-htj-step-body">
								<h3 class="cm-htj-step-title"><?php echo wp_kses( $step['title'], array( 'span' => array() ) ); ?></h3>
								<p class="cm-htj-step-desc"><?php echo esc_html( $step['desc'] ); ?></p>
							</div>
						</li>
					<?php endforeach; ?>
				</ol>

				<a id="link-1326-100" class="cm-btn-wa cm-htj-cta" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="nofollow noopener">
					<svg class="cm-btn-wa-icon" aria-hidden="true"><use xlink:href="#FontAwesomeicon-whatsapp"></use></svg>
					<span>Konsultasi via WhatsApp</span>
					<svg class="cm-btn-arrow" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 3 5 5-5 5"/></svg>
				</a>
			</div>

			<div id="div_block-1040-100" class="ct-div-block">
				<a href="<?php echo esc_url( $theme_uri ); ?>/assets/images/hero-section.webp" class="cm-lightbox-trigger" data-title="Konsep Depot Cleanique Mart" data-desc="Desain Interior &amp; Tata Letak Outlet Sabun Modern" title="Konsep Depot Cleanique Mart">
					<div style="position:relative; width:100%; display:block;">
						<img id="image-1041-100" alt="Konsep Depot Cleanique Mart" src="<?php echo esc_url( $theme_uri ); ?>/assets/images/hero-section.webp" class="ct-image" srcset="<?php echo esc_url( $theme_uri ); ?>/assets/images/hero-section.webp 1000w, <?php echo esc_url( $theme_uri ); ?>/assets/images/hero-section-768x400.webp 768w, <?php echo esc_url( $theme_uri ); ?>/assets/images/hero-section-300x156.webp 300w" sizes="(max-width: 768px) 100vw, 540px" width="1000" height="521" loading="lazy" decoding="async" />
						<span class="cm-review-zoom-badge"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line><line x1="11" y1="8" x2="11" y2="14"></line><line x1="8" y1="11" x2="14" y2="11"></line></svg>Perbesar</span>
					</div>
				</a>
			</div>
		</div>
	</div>
</section>
