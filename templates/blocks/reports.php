<?php
/**
 * Reports list. Override in your theme: zd-hub/blocks/reports.php
 *
 * @var array $args posts (WP_Post[]), filters, args
 * @package ZD_Humanitarian_Hub
 */

defined( 'ABSPATH' ) || exit;

if ( empty( $args['posts'] ) ) {
	echo '<p class="zd-empty">' . esc_html__( 'No documents published yet.', 'zd-humanitarian-hub' ) . '</p>';
	return;
}
$list_id = wp_unique_id( 'zd-reports-' );
?>
<div class="zd-reports">
	<?php echo ZD_Hub_Render::filters( $args['filters'], $list_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<ul class="zd-doclist" id="<?php echo esc_attr( $list_id ); ?>" role="list">
		<?php foreach ( $args['posts'] as $report ) : ?>
			<li class="zd-doclist__item" data-zd-item
				data-f-year="<?php echo esc_attr( ZD_Hub_Render::report_year( $report ) ); ?>"
				data-f-type="<?php echo esc_attr( zd_hub_term_slugs( $report->ID, 'report_category' ) ); ?>">
				<?php zd_hub_template_part( 'parts/report-item', array( 'post_id' => $report->ID ) ); ?>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
