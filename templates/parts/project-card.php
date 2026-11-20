<?php
/**
 * Project card. Override in your theme: zd-hub/parts/project-card.php
 *
 * @var array $args post_id, heading_level (default 3)
 * @package ZD_Humanitarian_Hub
 */

defined( 'ABSPATH' ) || exit;

$post_id  = (int) $args['post_id'];
$level    = isset( $args['heading_level'] ) ? max( 2, min( 6, (int) $args['heading_level'] ) ) : 3;
$domains  = zd_hub_term_names( $post_id, 'zd_domain' );
$place    = (string) zd_hub_field( '_humanitarian_project_location_description', $post_id );
$start    = (string) zd_hub_field( '_humanitarian_project_start_date', $post_id );
$end      = (string) zd_hub_field( '_humanitarian_project_end_date', $post_id );
$code     = (string) zd_hub_field( '_humanitarian_project_code', $post_id );
$progress = zd_hub_field( '_humanitarian_project_impact_percentage', $post_id );
$pdate    = (string) zd_hub_field( '_humanitarian_project_progress_date', $post_id );
$period   = implode( ' – ', array_filter( array( zd_hub_year( $start ), zd_hub_year( $end ) ) ) );
?>
<article class="zd-card zd-project-card">
	<?php if ( has_post_thumbnail( $post_id ) ) : ?>
		<div class="zd-card__media">
			<?php echo get_the_post_thumbnail( $post_id, 'medium_large', array( 'loading' => 'lazy', 'sizes' => '(max-width: 560px) 100vw, (max-width: 900px) 50vw, 380px', 'alt' => '' ) ); ?>
		</div>
	<?php endif; ?>
	<div class="zd-card__body">
		<p class="zd-card__meta">
			<?php echo zd_hub_status_badge( $post_id ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in helper. ?>
			<?php if ( $domains ) : ?>
				<span class="zd-label"><?php echo esc_html( implode( ', ', $domains ) ); ?></span>
			<?php endif; ?>
		</p>
		<h<?php echo (int) $level; ?> class="zd-card__title">
			<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"><?php echo esc_html( get_the_title( $post_id ) ); ?></a>
		</h<?php echo (int) $level; ?>>
		<?php if ( has_excerpt( $post_id ) ) : ?>
			<p class="zd-card__excerpt"><?php echo esc_html( get_the_excerpt( $post_id ) ); ?></p>
		<?php endif; ?>
		<?php if ( $code || $place || $period ) : ?>
			<p class="zd-source"><?php echo esc_html( implode( ' · ', array_filter( array( $code, $place, $period ) ) ) ); ?></p>
		<?php endif; ?>
		<?php if ( '' !== $progress && $pdate ) : ?>
			<div class="zd-progress">
				<div class="zd-progress__bar" role="progressbar" aria-valuenow="<?php echo (int) $progress; ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?php esc_attr_e( 'Progress', 'zd-humanitarian-hub' ); ?>">
					<span style="width:<?php echo (int) $progress; ?>%"></span>
				</div>
				<p class="zd-source">
					<?php
					/* translators: 1: percentage, 2: date */
					echo esc_html( sprintf( __( '%1$s %% as of %2$s', 'zd-humanitarian-hub' ), zd_hub_number( $progress ), zd_hub_date( $pdate ) ) );
					?>
				</p>
			</div>
		<?php endif; ?>
	</div>
</article>
