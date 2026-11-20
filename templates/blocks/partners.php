<?php
/**
 * Partners grouped by type. Override in your theme: zd-hub/blocks/partners.php
 *
 * @var array $args groups (type => [label, posts]), filters, args
 * @package ZD_Humanitarian_Hub
 */

defined( 'ABSPATH' ) || exit;

if ( empty( $args['groups'] ) ) {
	echo '<p class="zd-empty">' . esc_html__( 'No partners to show yet.', 'zd-humanitarian-hub' ) . '</p>';
	return;
}
$list_id = wp_unique_id( 'zd-partners-' );
?>
<div class="zd-partners">
	<?php echo ZD_Hub_Render::filters( $args['filters'], $list_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<div id="<?php echo esc_attr( $list_id ); ?>">
		<?php foreach ( $args['groups'] as $type => $group ) : ?>
			<section class="zd-group" data-zd-item data-f-ptype="<?php echo esc_attr( $type ); ?>">
				<h3 class="zd-group__title"><?php echo esc_html( $group['label'] ); ?></h3>
				<ul class="zd-grid zd-grid--partners" role="list">
					<?php foreach ( $group['posts'] as $partner ) : ?>
						<li class="zd-grid__item"><?php zd_hub_template_part( 'parts/partner-card', array( 'post_id' => $partner->ID ) ); ?></li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endforeach; ?>
	</div>
</div>
