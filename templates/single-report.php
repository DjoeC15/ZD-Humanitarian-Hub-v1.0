<?php
/**
 * Single report. Override in your theme: zd-hub/single-report.php
 *
 * @package ZD_Humanitarian_Hub
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="zd-page zd-page--report">
	<?php
	while ( have_posts() ) :
		the_post();
		$file    = zd_hub_report_file();
		$project = (int) zd_hub_field( '_humanitarian_report_project_id' );
		$date    = (string) zd_hub_field( '_humanitarian_report_date' );
		$summary = (string) zd_hub_field( '_humanitarian_report_summary' );
		?>
		<article <?php post_class( 'zd-report' ); ?>>
			<header class="zd-page__header">
				<p class="zd-label"><?php echo esc_html( implode( ', ', array_merge( zd_hub_term_names( get_the_ID(), 'report_category' ), array( ZD_Hub_Render::report_year( get_post() ) ) ) ) ); ?></p>
				<h1 class="zd-page__title"><?php the_title(); ?></h1>
				<?php if ( $date ) : ?>
					<p class="zd-source"><?php echo esc_html( zd_hub_date( $date ) ); ?></p>
				<?php endif; ?>
			</header>
			<div class="zd-page__content">
				<?php if ( $summary ) : ?>
					<p class="zd-lead"><?php echo esc_html( $summary ); ?></p>
				<?php endif; ?>
				<?php the_content(); ?>
			</div>
			<?php if ( $file ) : ?>
				<p>
					<a class="zd-button" href="<?php echo esc_url( $file['url'] ); ?>" download><?php esc_html_e( 'Download', 'zd-humanitarian-hub' ); ?></a>
					<span class="zd-source"><?php echo esc_html( implode( ' · ', array_filter( array( $file['format'], $file['size'], $file['languages'] ) ) ) ); ?></span>
				</p>
			<?php endif; ?>
			<?php if ( $project && 'publish' === get_post_status( $project ) ) : ?>
				<p><?php esc_html_e( 'Project:', 'zd-humanitarian-hub' ); ?> <a class="zd-link" href="<?php echo esc_url( get_permalink( $project ) ); ?>"><?php echo esc_html( get_the_title( $project ) ); ?></a></p>
			<?php endif; ?>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
