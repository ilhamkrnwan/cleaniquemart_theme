<?php
/**
 * Template Part: Mitra Showcase (Kisah Sukses Mitra & Dokumentasi Gerai)
 * Matches cleaniquemart.com live site
 *
 * @package CleaniqueMart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$img_dir = get_template_directory_uri() . '/assets/images/';
$wa_url  = cleaniquemart_get_wa_url( 'Halo *cleaniquemart.com* Saya Mau Minta Informasi Tentang Kemitraan Cleanique Mart*' );
?>

<section class="cm-section cm-section-alt cm-mitra-section" id="mitra">
	<div class="cm-container">
		<div class="cm-section-header">
			<div class="cm-eyebrow cm-eyebrow-cyan">Kisah Sukses Mitra</div>
			<h2 class="cm-section-title">Gabung Jadi Mitra Kami dengan Berbagai Keuntungan</h2>
			<p class="cm-section-subtitle">
				Para mitra kami membuktikan sendiri bagaimana bisnis sabun curah Cleanique Mart memberikan kepastian pasokan, legalitas aman, dan repeat order yang terus mengalir.
			</p>
		</div>

		<!-- Mitra Cards Grid -->
		<div class="cm-mitra-grid">
			<!-- Mitra 1: Ibu Idha (Temanggung) -->
			<div class="cm-mitra-card">
				<div class="cm-mitra-visual">
					<img 
						src="https://cleaniquemart.com/wp-content/uploads/2025/03/temanggung.webp" 
						alt="Cleanique Mart Pacitan - Ibu Idha"
						loading="lazy"
						class="cm-mitra-img"
						onerror="this.src='<?php echo esc_url( $img_dir . 'WhatsApp-Image-2022-06-06-at-11.33.29-1.jpeg' ); ?>';"
					>
					<span class="cm-mitra-badge">Temanggung, Jawa Tengah</span>
				</div>
				<div class="cm-mitra-body">
					<p class="cm-mitra-quote">
						"Selama menjalankan bisnis, banyak ilmu dan pembelajaran yang didapat. Alhamdulillah ada mimin konsultan yang siap membantu, bila bingung terkait product knowledge-nya. Namun, karena minimnya pengguna refil sabun secara offline, perlu usaha lebih untuk mengembangkannya. Semoga kedepannya, dari pihak CM bisa membantu memberikan ide/tips/ilmu buat mengembangkan usaha ini secara online/offline. Terima kasih dan sukses selalu🙏🏻"
					</p>
					<div class="cm-mitra-author">
						<div class="cm-mitra-avatar">WD</div>
						<div>
							<h3 class="cm-mitra-name">Ibu Idha</h3>
							<p class="cm-mitra-role">Mitra Cleanique Mart Pacitan (2 Cabang)</p>
						</div>
					</div>
				</div>
			</div>

			<!-- Mitra 2: Pak Abdul Aziz (Palembang) -->
			<div class="cm-mitra-card">
				<div class="cm-mitra-visual">
					<img 
						src="https://cleaniquemart.com/wp-content/uploads/2025/03/palembang.webp" 
						alt="Cleanique Mart Palembang - Pak Abdul Aziz"
						loading="lazy"
						class="cm-mitra-img"
						onerror="this.src='<?php echo esc_url( $img_dir . 'Salinan-DEPO-CLEANIQUE-FULL-STD-640x640.png' ); ?>';"
					>
					<span class="cm-mitra-badge">Palembang, Sumatera Selatan</span>
				</div>
				<div class="cm-mitra-body">
					<p class="cm-mitra-quote">
						"Peluang bisnis sabun isi ulang curah ini luar biasa di Palembang. Kami mengembangkan jaringan distribusi chemical laundry dan pembersih rumah tangga. <strong>Permintaan sabun curah dan repeat order pelanggan sangat tinggi</strong> setiap minggunya!"
					</p>
					<div class="cm-mitra-author">
						<div class="cm-mitra-avatar" style="background:var(--cm-emerald-600);">JR</div>
						<div>
							<h3 class="cm-mitra-name">Pak Abdul Aziz</h3>
							<p class="cm-mitra-role">Mitra Cleanique Mart Palembang (Kemuning)</p>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Photo Collage of Real Outlet Stores -->
		<div class="cm-collage-wrap" style="margin-top:2.5rem;">
			<img 
				src="https://cleaniquemart.com/wp-content/uploads/2025/03/photo-collage.webp" 
				alt="Dokumentasi Gerai Outlet Mitra Cleanique Mart di Berbagai Kota" 
				loading="lazy"
				class="cm-collage-img"
				onerror="this.src='<?php echo esc_url( $img_dir . 'Cleanique-Mart-Jakarta-Timur-Dalam-Toko.webp' ); ?>';"
			>
		</div>
	</div>
</section>
