<?php
/**
 * Reusable Component: Banner Peluang Agen Cleanique Laundry
 *
 * Usage:
 *   get_template_part( 'template-parts/components/banner-agent' );
 *
 * Or with custom arguments:
 *   get_template_part( 'template-parts/components/banner-agent', null, array(
 *       'id'              => 'cm-agent-wa-cta',
 *       'badge'           => 'Dapatkan Kesempatan Langka!',
 *       'title_top'       => 'Jadi Agen Cleanique Laundry,',
 *       'title_highlight' => 'Bangun Pasif Income Tiap Bulan!',
 *       'description'     => '...',
 *       'benefits'        => array( array( 'icon' => 'chart', 'label' => 'Komisi Menarik' ), ... ),
 *       'cta_label'       => 'Daftar Agen Sekarang',
 *       'wa_message'      => '...',
 *       'cta_url'         => '',
 *       'image_url'       => '',
 *       'image_alt'       => '...',
 *       'heading_tag'     => 'h2',
 *       'extra_class'     => '',
 *   ) );
 *
 * @package CleaniqueMart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$defaults = array(
	'id'              => 'cm-agent-wa-cta-' . wp_unique_id(),
	'heading_id'      => 'cm-agent-heading-' . wp_unique_id(),
	'badge'           => 'Kesempatan Langka!',
	'floating_badge'  => "Dapatkan Penawaran\nTerbatas!",
	'title_top'       => 'Jadi Agen Cleanique Laundry,',
	'title_highlight' => 'Bangun Pasif Income Tiap Bulan!',
	'description'     => 'Kenalkan sistem kasir laundry digital lewat Kode Referral pribadi Anda. Selama outlet aktif berlangganan, komisi bulanan terus mengalir ke rekening Anda tanpa buka toko atau stok barang.',
	'benefits'        => array(
		array(
			'icon'  => 'chart',
			'label' => "Komisi\nMenarik",
		),
		array(
			'icon'  => 'shield',
			'label' => "Mudah &\nAman",
		),
		array(
			'icon'  => 'handshake',
			'label' => "Dukungan\nPenuh",
		),
	),
	'cta_label'       => 'Daftar Agen Sekarang',
	'wa_message'      => 'Halo *cleaniquemart.com*, saya tertarik mendapatkan kesempatan menjadi Agen Cleanique Laundry (Kode Referral). Mohon informasi syarat pendaftaran dan rincian skema komisinya.',
	'cta_url'         => '',
	'image_url'       => get_template_directory_uri() . '/assets/images/banner-agen-visual.webp?v=' . CLEANIQUEMART_VERSION,
	'image_alt'       => 'Handuk bersih, botol deterjen, mesin cuci modern, dan grafik pertumbuhan peluang agen laundry',
	'heading_tag'     => 'h2',
	'extra_class'     => '',
);

$opts = wp_parse_args( isset( $args ) && is_array( $args ) ? $args : array(), $defaults );

$cta_url = ! empty( $opts['cta_url'] ) ? $opts['cta_url'] : cleaniquemart_get_wa_url( $opts['wa_message'] );

$allowed_tags = array( 'h2', 'h3', 'h4', 'p' );
$heading_tag  = in_array( $opts['heading_tag'], $allowed_tags, true ) ? $opts['heading_tag'] : 'h2';

$icon_svgs = array(
	'chart'     => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4 20h16a1 1 0 1 0 0-2H5V4a1 1 0 1 0-2 0v15a1 1 0 0 0 1 1Zm4-3a1 1 0 0 0 1-1v-4a1 1 0 1 0-2 0v4a1 1 0 0 0 1 1Zm4 0a1 1 0 0 0 1-1V9a1 1 0 1 0-2 0v7a1 1 0 0 0 1 1Zm4 0a1 1 0 0 0 1-1v-5a1 1 0 1 0-2 0v5a1 1 0 0 0 1 1ZM8.7 10.7l3.3-3.3 2.3 2.3a1 1 0 0 0 1.4 0l4-4a1 1 0 1 0-1.4-1.4L15 7.6l-2.3-2.3a1 1 0 0 0-1.4 0l-4 4a1 1 0 0 0 1.4 1.4Z"/></svg>',
	'shield'    => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2 4 5.2v6.1c0 5 3.4 9.7 8 10.7 4.6-1 8-5.7 8-10.7V5.2L12 2Zm-1.1 13.7-3.4-3.4 1.4-1.4 2 2 4.6-4.6 1.4 1.4-6 6Z"/></svg>',
	'handshake' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 13v-1a8 8 0 0 1 16 0v1"/><rect x="2" y="12" width="4" height="6" rx="1.5" fill="currentColor" stroke="none"/><rect x="18" y="12" width="4" height="6" rx="1.5" fill="currentColor" stroke="none"/><path d="M20 18a3 3 0 0 1-3 3h-3"/><circle cx="13" cy="21" r="1.2" fill="currentColor" stroke="none"/></svg>',
);

$card_classes = trim( 'cm-agent-comp-card ' . $opts['extra_class'] );
?>
<div class="<?php echo esc_attr( $card_classes ); ?>">
	<div class="cm-agent-comp-media">
		<img
			src="<?php echo esc_url( $opts['image_url'] ); ?>"
			alt="<?php echo esc_attr( $opts['image_alt'] ); ?>"
			width="1280"
			height="720"
			loading="lazy"
			decoding="async"
			class="cm-agent-comp-img"
		/>
		<?php if ( ! empty( $opts['floating_badge'] ) ) : ?>
			<div class="cm-agent-comp-float-badge">
				<span class="cm-agent-comp-float-icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18 3a1 1 0 0 0-1.5-.86L9.4 6.2A2 2 0 0 1 8.4 6.5H5a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h1.1l1.2 4.8A1.5 1.5 0 0 0 8.75 21.5h1.5a1.5 1.5 0 0 0 1.46-1.85L10.7 15.5l5.8 3.36A1 1 0 0 0 18 18V3Zm2.5 5.2a1 1 0 0 0-1.1 1.66 2 2 0 0 1 0 2.28 1 1 0 1 0 1.1 1.66 4 4 0 0 0 0-5.6Z"/></svg>
				</span>
				<span class="cm-agent-comp-float-text"><?php echo nl2br( esc_html( $opts['floating_badge'] ) ); ?></span>
			</div>
		<?php endif; ?>
	</div>

	<svg class="cm-agent-comp-wave-left" viewBox="0 0 360 110" preserveAspectRatio="none" aria-hidden="true">
		<path d="M0 110V35C70 72 170 96 360 110H0Z" fill="#0047A5"/>
		<path d="M0 24C80 68 180 94 315 110H292C168 95 72 72 0 35Z" fill="#FACC15"/>
	</svg>

	<svg class="cm-agent-comp-wave-right" viewBox="0 0 420 120" preserveAspectRatio="none" aria-hidden="true">
		<path d="M420 120V16C330 68 205 102 0 120H420Z" fill="#0047A5"/>
		<path d="M420 6C325 60 202 98 30 120H58C214 98 330 65 420 16Z" fill="#FACC15"/>
	</svg>

	<div class="cm-agent-comp-content">
		<?php if ( ! empty( $opts['badge'] ) ) : ?>
			<p class="cm-agent-comp-badge"><?php echo esc_html( $opts['badge'] ); ?></p>
		<?php endif; ?>

		<<?php echo tag_escape( $heading_tag ); ?> id="<?php echo esc_attr( $opts['heading_id'] ); ?>" class="cm-agent-comp-heading">
			<span class="cm-agent-comp-title-top"><?php echo esc_html( $opts['title_top'] ); ?></span>
			<?php if ( ! empty( $opts['title_highlight'] ) ) : ?>
				<span class="cm-agent-comp-title-pill"><?php echo esc_html( $opts['title_highlight'] ); ?></span>
			<?php endif; ?>
		</<?php echo tag_escape( $heading_tag ); ?>>

		<svg class="cm-agent-comp-accent-line" viewBox="0 0 220 14" fill="none" aria-hidden="true">
			<path d="M4 10.5C58 2.8 134 1.6 216 6.2" stroke="#FACC15" stroke-width="5" stroke-linecap="round"/>
		</svg>

		<?php if ( ! empty( $opts['description'] ) ) : ?>
			<p class="cm-agent-comp-desc"><?php echo esc_html( $opts['description'] ); ?></p>
		<?php endif; ?>

		<?php if ( ! empty( $opts['benefits'] ) && is_array( $opts['benefits'] ) ) : ?>
			<ul class="cm-agent-comp-benefits">
				<?php foreach ( $opts['benefits'] as $benefit ) :
					$icon_key = isset( $benefit['icon'] ) ? $benefit['icon'] : 'shield';
					$icon_svg = isset( $icon_svgs[ $icon_key ] ) ? $icon_svgs[ $icon_key ] : $icon_svgs['shield'];
					$label    = isset( $benefit['label'] ) ? $benefit['label'] : '';
					if ( '' === $label ) {
						continue;
					}
					?>
					<li class="cm-agent-comp-benefit">
						<span class="cm-agent-comp-benefit-icon" aria-hidden="true"><?php echo $icon_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="cm-agent-comp-benefit-label"><?php echo nl2br( esc_html( $label ) ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php if ( ! empty( $opts['cta_label'] ) ) : ?>
			<a id="<?php echo esc_attr( $opts['id'] ); ?>" class="cm-agent-comp-cta" href="<?php echo esc_url( $cta_url ); ?>" target="_blank" rel="nofollow noopener">
				<svg class="cm-agent-comp-cta-wa" aria-hidden="true"><use xlink:href="#FontAwesomeicon-whatsapp"></use></svg>
				<span><?php echo esc_html( $opts['cta_label'] ); ?></span>
				<svg class="cm-agent-comp-cta-arrow" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 3 5 5-5 5"/></svg>
			</a>
		<?php endif; ?>
	</div>
</div>
