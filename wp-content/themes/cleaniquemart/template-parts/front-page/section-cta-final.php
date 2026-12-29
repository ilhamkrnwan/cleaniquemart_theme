<?php
/**
 * Front Page Component: CTA Final WhatsApp
 *
 * @package CleaniqueMart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cta_wa_url = cleaniquemart_get_wa_url( 'Halo *cleaniquemart.com* Saya Tertarik Membuka Usaha Kemitraan Cleanique Mart di Area Saya' );
?>
<section id="section-1110-100" class="ct-section" aria-labelledby="headline-1112-100">
	<div class="ct-section-inner-wrap">
		<div id="div_block-1111-100" class="ct-div-block">
			<h2 id="headline-1112-100" class="ct-headline atomic-secondary-heading">Tertarik untuk buka usaha bisnis dengan Cleanique Mart di area Anda?</h2>
			<p id="text_block-1228-100" class="ct-text-block atomic-subheading">Hubungi tim kami sekarang juga lewat WhatsApp di bawah ini.</p>
			<div id="div_block-1238-100" class="ct-div-block">
				<a id="link-1332-100" class="ct-link cm-btn-wa cm-btn-wa-light" href="<?php echo esc_url( $cta_wa_url ); ?>" target="_blank" rel="nofollow noopener">
					<svg class="cm-btn-wa-icon" aria-hidden="true"><use xlink:href="#FontAwesomeicon-whatsapp"></use></svg>
					<span>Hubungi Tim Kemitraan</span>
					<svg class="cm-btn-arrow" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 3 5 5-5 5"/></svg>
				</a>
			</div>
		</div>
	</div>
</section>
