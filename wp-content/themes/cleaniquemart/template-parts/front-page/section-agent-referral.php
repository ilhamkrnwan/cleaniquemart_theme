<?php
/**
 * Front Page Component Wrapper: Banner Peluang Agen Cleanique Laundry
 *
 * Delegates rendering to the reusable template-parts/components/banner-agent.php
 * component so the banner can be dropped onto any page template.
 *
 * @package CleaniqueMart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section id="section-agent-referral" class="ct-section cm-agent-banner" aria-labelledby="cm-agent-heading">
	<div class="ct-section-inner-wrap cm-agent-banner-inner">
		<?php
		get_template_part(
			'template-parts/components/banner-agent',
			null,
			array(
				'id'         => 'cm-agent-wa-cta',
				'heading_id' => 'cm-agent-heading',
			)
		);
		?>
	</div>
</section>
