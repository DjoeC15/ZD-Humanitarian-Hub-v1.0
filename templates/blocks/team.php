<?php
/**
 * Team grouped by unit. Override in your theme: zd-hub/blocks/team.php
 *
 * @var array $args groups (unit => [label, posts]), filters, args
 * @package ZD_Humanitarian_Hub
 */

defined( 'ABSPATH' ) || exit;

if ( empty( $args['groups'] ) ) {
	return; // Nothing public yet (no consent given): render nothing.
}
$list_id = wp_unique_id( 'zd-team-' );
?>
<div class="zd-team">
	<?php echo ZD_Hub_Render::filters( $args['filters'], $list_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<div id="<?php echo esc_attr( $list_id ); ?>">
		<?php foreach ( $args['groups'] as $unit => $group ) : ?>
			<section class="zd-group" data-zd-item data-f-unit="<?php echo esc_attr( $unit ); ?>">
				<h3 class="zd-group__title"><?php echo esc_html( $group['label'] ); ?></h3>
				<ul class="zd-grid zd-grid--team" role="list">
					<?php foreach ( $group['posts'] as $member ) : ?>
						<li class="zd-grid__item"><?php zd_hub_template_part( 'parts/team-card', array( 'post_id' => $member->ID ) ); ?></li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endforeach; ?>
	</div>
</div>
