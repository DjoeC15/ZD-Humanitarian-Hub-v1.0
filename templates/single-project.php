<?php
/**
 * Single project. Override in your theme: zd-hub/single-project.php
 * (or the standard single-humanitarian_project.php).
 *
 * @package ZD_Humanitarian_Hub
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="zd-page zd-page--project">
	<?php
	while ( have_posts() ) :
		the_post();
		$post_id  = get_the_ID();
		$p        = '_humanitarian_project_';
		$domains  = get_the_terms( $post_id, 'zd_domain' );
		$code     = (string) zd_hub_field( $p . 'code' );
		$scope    = (string) zd_hub_field( $p . 'scope' );
		$zones    = (array) zd_hub_field( $p . 'health_zones' );
		$donors   = (array) zd_hub_field( $p . 'donors' );
		$lead     = (int) zd_hub_field( $p . 'lead_partner' );
		$locals   = (array) zd_hub_field( $p . 'local_partners' );
		$gallery  = (array) zd_hub_field( $p . 'gallery' );
		$reports  = get_posts(
			array(
				'post_type'      => ZD_Hub_Fields::REPORT,
				'posts_per_page' => 20,
				'meta_query'     => array( array( 'key' => '_humanitarian_report_project_id', 'value' => $post_id ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		$names = static function ( array $ids ) {
			return array_filter( array_map( 'get_the_title', array_filter( $ids ) ) );
		};
		?>
		<article <?php post_class( 'zd-project' ); ?>>
			<header class="zd-page__header">
				<p class="zd-card__meta">
					<?php echo zd_hub_status_badge(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php if ( $domains && ! is_wp_error( $domains ) ) : ?>
						<?php foreach ( $domains as $d ) : ?>
							<a class="zd-label" href="<?php echo esc_url( get_term_link( $d ) ); ?>"><?php echo esc_html( $d->name ); ?></a>
						<?php endforeach; ?>
					<?php endif; ?>
				</p>
				<h1 class="zd-page__title"><?php the_title(); ?></h1>
				<?php if ( $code ) : ?>
					<p class="zd-source"><?php echo esc_html( $code ); ?></p>
				<?php endif; ?>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="zd-photo">
					<?php the_post_thumbnail( 'large', array( 'sizes' => '(max-width: 1200px) 100vw, 1200px' ) ); ?>
					<?php $caption = get_the_post_thumbnail_caption(); ?>
					<?php if ( $caption ) : ?>
						<figcaption class="zd-source"><?php echo esc_html( $caption ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php endif; ?>

			<?php echo ZD_Hub_Render::project_facts( array( 'postId' => $post_id ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

			<div class="zd-page__content">
				<?php if ( $scope ) : ?>
					<p class="zd-lead"><?php echo esc_html( $scope ); ?></p>
				<?php endif; ?>
				<?php the_content(); ?>
			</div>

			<?php if ( $donors || $lead || $locals || $zones ) : ?>
				<dl class="zd-details">
					<?php if ( $donors ) : ?>
						<dt><?php esc_html_e( 'Donors', 'zd-humanitarian-hub' ); ?></dt>
						<dd><?php echo esc_html( implode( ', ', $names( $donors ) ) ); ?></dd>
					<?php endif; ?>
					<?php if ( $lead ) : ?>
						<dt><?php esc_html_e( 'Lead partner', 'zd-humanitarian-hub' ); ?></dt>
						<dd><?php echo esc_html( get_the_title( $lead ) ); ?></dd>
					<?php endif; ?>
					<?php if ( $locals ) : ?>
						<dt><?php esc_html_e( 'Local partners', 'zd-humanitarian-hub' ); ?></dt>
						<dd><?php echo esc_html( implode( ', ', $names( $locals ) ) ); ?></dd>
					<?php endif; ?>
					<?php if ( $zones ) : ?>
						<dt><?php esc_html_e( 'Health zones', 'zd-humanitarian-hub' ); ?></dt>
						<dd><?php echo esc_html( implode( ', ', $zones ) ); ?></dd>
					<?php endif; ?>
				</dl>
			<?php endif; ?>

			<?php if ( $gallery ) : ?>
				<section class="zd-gallery" aria-label="<?php esc_attr_e( 'Photos', 'zd-humanitarian-hub' ); ?>">
					<?php foreach ( $gallery as $att ) : ?>
						<figure class="zd-photo">
							<?php echo wp_get_attachment_image( $att, 'medium_large', false, array( 'loading' => 'lazy' ) ); ?>
							<?php $c = wp_get_attachment_caption( $att ); ?>
							<?php if ( $c ) : ?>
								<figcaption class="zd-source"><?php echo esc_html( $c ); ?></figcaption>
							<?php endif; ?>
						</figure>
					<?php endforeach; ?>
				</section>
			<?php endif; ?>

			<?php if ( $reports ) : ?>
				<section class="zd-section">
					<h2><?php esc_html_e( 'Documents', 'zd-humanitarian-hub' ); ?></h2>
					<ul class="zd-doclist" role="list">
						<?php foreach ( $reports as $r ) : ?>
							<li class="zd-doclist__item"><?php zd_hub_template_part( 'parts/report-item', array( 'post_id' => $r->ID ) ); ?></li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endif; ?>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
