<?php
/**
 * Projects grid. Override in your theme: zd-hub/blocks/projects.php
 *
 * @var array $args query (WP_Query), filters (array), args (block attributes)
 * @package ZD_Humanitarian_Hub
 */

defined( 'ABSPATH' ) || exit;

$query = $args['query'];
if ( ! $query->have_posts() ) {
	echo '<p class="zd-empty">' . esc_html__( 'No projects to show yet.', 'zd-humanitarian-hub' ) . '</p>';
	return;
}
$list_id = wp_unique_id( 'zd-projects-' );
?>
<div class="zd-projects">
	<?php echo ZD_Hub_Render::filters( $args['filters'], $list_id ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in renderer. ?>
	<ul class="zd-grid zd-projects__list" id="<?php echo esc_attr( $list_id ); ?>" role="list">
		<?php
		while ( $query->have_posts() ) :
			$query->the_post();
			$status = zd_hub_project_status();
			?>
			<li class="zd-grid__item" data-zd-item
				data-f-status="<?php echo esc_attr( $status ? $status['value'] : '' ); ?>"
				data-f-domain="<?php echo esc_attr( zd_hub_term_slugs( get_the_ID(), 'zd_domain' ) ); ?>"
				data-f-region="<?php echo esc_attr( zd_hub_term_slugs( get_the_ID(), 'project_region' ) ); ?>">
				<?php zd_hub_template_part( 'parts/project-card', array( 'post_id' => get_the_ID() ) ); ?>
			</li>
		<?php endwhile; ?>
	</ul>
</div>
