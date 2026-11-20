<?php
/**
 * One report in a document list. Override: zd-hub/parts/report-item.php
 *
 * @var array $args post_id, heading_level (default 3)
 * @package ZD_Humanitarian_Hub
 */

defined( 'ABSPATH' ) || exit;

$post_id = (int) $args['post_id'];
$level   = isset( $args['heading_level'] ) ? max( 2, min( 6, (int) $args['heading_level'] ) ) : 3;
$file    = zd_hub_report_file( $post_id );
$types   = zd_hub_term_names( $post_id, 'report_category' );
$summary = (string) zd_hub_field( '_humanitarian_report_summary', $post_id );
$year    = ZD_Hub_Render::report_year( get_post( $post_id ) );
$title   = get_the_title( $post_id );
?>
<article class="zd-doc">
	<div class="zd-doc__main">
		<p class="zd-doc__meta">
			<span class="zd-label"><?php echo esc_html( implode( ', ', array_merge( $types, array( $year ) ) ) ); ?></span>
		</p>
		<h<?php echo (int) $level; ?> class="zd-doc__title">
			<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"><?php echo esc_html( $title ); ?></a>
		</h<?php echo (int) $level; ?>>
		<?php if ( $summary ) : ?>
			<p class="zd-doc__summary"><?php echo esc_html( $summary ); ?></p>
		<?php endif; ?>
		<?php if ( $file ) : ?>
			<p class="zd-source"><?php echo esc_html( implode( ' · ', array_filter( array( $file['format'], $file['size'], $file['languages'] ) ) ) ); ?></p>
		<?php endif; ?>
	</div>
	<?php if ( $file ) : ?>
		<a class="zd-button zd-doc__download" href="<?php echo esc_url( $file['url'] ); ?>" download
			aria-label="<?php echo esc_attr( sprintf( /* translators: 1: document title, 2: format and size */ __( 'Download %1$s (%2$s)', 'zd-humanitarian-hub' ), $title, implode( ', ', array_filter( array( $file['format'], $file['size'] ) ) ) ) ); ?>">
			<?php esc_html_e( 'Download', 'zd-humanitarian-hub' ); ?>
		</a>
	<?php endif; ?>
</article>
