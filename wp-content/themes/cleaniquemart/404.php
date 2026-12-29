<?php
/**
 * 404 Error Page Template (Theme Cleanique Mart)
 *
 * @package CleaniqueMart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$theme_uri = get_template_directory_uri();
?>

<!-- Hero Section Only -->
<section id="section-404-hero" class="ct-section ct-section-with-shape-divider" style="position:relative;background:linear-gradient(135deg, #0037ff 0%, #001f99 100%);color:#ffffff;padding:120px 20px;text-align:center;overflow:hidden;min-height:calc(100vh - 70px);display:flex;align-items:center;">
	<div class="ct-section-inner-wrap" style="max-width:680px;margin:0 auto;position:relative;z-index:2;width:100%;">

		<div class="cm-badge-glass-hero" style="margin:0 auto 20px auto;display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.25);padding:6px 18px;border-radius:999px;font-size:13px;font-weight:700;backdrop-filter:blur(6px);text-transform:uppercase;letter-spacing:1px;">
			<span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#ef4444;box-shadow:0 0 10px #ef4444;"></span>
			Error 404 &bull; Halaman Tidak Ditemukan
		</div>

		<h1 class="ct-headline atomic-primary-heading" style="font-family:'Lexend',sans-serif;font-size:clamp(36px, 6vw, 62px);font-weight:900;line-height:1.15;margin:12px auto 22px auto;color:#ffffff;text-shadow:0 2px 20px rgba(0,0,0,0.2);">
			Ups! Halaman<br>Tidak Tersedia
		</h1>

		<p class="ct-text-block atomic-subheading" style="font-size:clamp(15px, 2vw, 17px);line-height:1.7;color:rgba(255,255,255,0.85);max-width:520px;margin:0 auto 40px auto;">
			Halaman yang Anda tuju mungkin telah dipindahkan atau alamat URL tidak tepat. Kembali ke beranda atau hubungi CS kami.
		</p>

		<div style="display:flex;align-items:center;justify-content:center;gap:14px;flex-wrap:wrap;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display:inline-flex;align-items:center;gap:8px;background:#ffffff;color:#0c00ff;font-family:'Lexend',sans-serif;font-size:15px;font-weight:800;padding:14px 30px;border-radius:14px;text-decoration:none;box-shadow:0 6px 24px rgba(0,0,0,0.15);transition:transform 0.2s,box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 10px 30px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='none';this.style.boxShadow='0 6px 24px rgba(0,0,0,0.15)';">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
				Kembali ke Beranda
			</a>
			<a href="<?php echo esc_url( cleaniquemart_get_wa_url( 'Halo CS Cleanique Mart, saya mengalami kendala tautan halaman 404 di website.' ) ); ?>" target="_blank" rel="noopener noreferrer" style="display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,0.12);color:#ffffff;border:1.5px solid rgba(255,255,255,0.3);font-family:'Lexend',sans-serif;font-size:15px;font-weight:700;padding:14px 28px;border-radius:14px;text-decoration:none;backdrop-filter:blur(8px);transition:background 0.2s,border-color 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.22)';this.style.borderColor='rgba(255,255,255,0.5)';" onmouseout="this.style.background='rgba(255,255,255,0.12)';this.style.borderColor='rgba(255,255,255,0.3)';">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2 22l4.978-1.304A9.96 9.96 0 0 0 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18a7.96 7.96 0 0 1-4.076-1.113l-.292-.174-3.038.796.812-2.965-.19-.305A7.96 7.96 0 0 1 4 12c0-4.411 3.589-8 8-8s8 3.589 8 8-3.589 8-8 8z"/></svg>
				Hubungi CS WhatsApp
			</a>
		</div>

	</div>

	<!-- Subtle wave at bottom -->
	<div style="position:absolute;bottom:0;left:0;width:100%;line-height:0;z-index:1;color:rgba(255,255,255,0.06);">
		<svg viewBox="0 0 1440 320" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" style="width:100%;height:80px;display:block;">
			<path d="M60.0736562,199.999824 C74.730684,216.560111 96.1461381,227.000176 120,227.000176 C143.853862,227.000176 165.269316,216.560111 179.926344,199.999824 L180.073656,199.999824 C194.730684,216.560111 216.146138,227.000176 240,227.000176 C263.853862,227.000176 285.269316,216.560111 299.926344,199.999824 L300.073656,199.999824 C314.730684,216.560111 336.146138,227.000176 360,227.000176 C383.853862,227.000176 405.269316,216.560111 419.926344,199.999824 L420.073656,199.999824 C434.730684,216.560111 456.146138,227.000176 480,227.000176 C503.853862,227.000176 525.269316,216.560111 539.926344,199.999824 L540.073656,199.999824 C554.730684,216.560111 576.146138,227.000176 600,227.000176 C623.853862,227.000176 645.269316,216.560111 659.926344,199.999824 L660.073656,199.999824 C674.730684,216.559935 696.146138,227 720,227 C743.853862,227 765.269316,216.559935 779.926344,199.999824 L780.073656,199.999824 C794.730684,216.560111 816.146138,227.000176 840,227.000176 C863.853862,227.000176 885.269316,216.560111 899.926344,199.999824 L900.073656,199.999824 C914.730684,216.560111 936.146138,227.000176 960,227.000176 C983.853862,227.000176 1005.26932,216.560111 1019.92634,199.999824 L1020.07366,199.999824 C1034.73068,216.560111 1056.14614,227.000176 1080,227.000176 C1103.85386,227.000176 1125.26932,216.560111 1139.92634,199.999824 L1140.07366,199.999824 C1154.73068,216.560111 1176.14614,227.000176 1200,227.000176 C1223.85386,227.000176 1245.26932,216.560111 1259.92634,199.999824 L1260.07366,199.999824 C1274.73068,216.560111 1296.14614,227.000176 1320,227.000176 C1343.85386,227.000176 1365.26932,216.560111 1379.92634,199.999824 L1380.07366,199.999824 C1394.73068,216.560111 1416.14614,227.000176 1440,227.000176 L1440,319.999824 L0,319.999824 L0,227.000176 C23.8538619,227.000176 45.269316,216.560111 59.9263438,199.999824 L60.0736562,199.999824 Z" fill="currentColor"></path>
		</svg>
	</div>

	<!-- Bubble decoration -->
	<img alt="" src="<?php echo esc_url( $theme_uri ); ?>/assets/images/bubble.webp" class="ct-image" style="position:absolute;top:0;right:0;width:420px;opacity:0.1;pointer-events:none;" />
</section>

<?php
get_footer();
