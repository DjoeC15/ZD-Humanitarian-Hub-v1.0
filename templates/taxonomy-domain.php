<?php
/**
 * Intervention domain page. Override in your theme: zd-hub/taxonomy-domain.php
 *
 * @package ZD_Humanitarian_Hub
 */

defined( 'ABSPATH' ) || exit;

get_header();

$term       = get_queried_object();
$lead       = (string) ZD_Hub_Term_Meta::get( $term->term_id, 'zd_domain_lead' );
$image      = (int) ZD_Hub_Term_Meta::get( $term->term_id, 'zd_domain_image' );
$activities = (array) ZD_Hub_Term_Meta::get( $term->term_id, 'zd_domain_activities' );
$news       = get_posts(
	array(
		'post_type'      => 'post',
		'posts_per_page' => 3,
		'tax_query'      => array( array( 'taxonomy' => 'zd_domain', 'terms' => $term->term_id ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
	)
);
?>
<main id="main" class="zd-page zd-page--domain">
	<header class="zd-page__header">
		<p class="zd-label"><?php esc_html_e( 'Intervention domain', 'zd-humanitarian-hub' ); ?></p>
		<h1 class="zd-page__title"><?php single_term_title(); ?></h1>
		<?php if ( $lead ) : ?>
			<p class="zd-lead"><?php echo esc_html( $lead ); ?></p>
		<?php endif; ?>
	</header>

	<?php if ( $image ) : ?>
		<figure class="zd-photo">
			<?php echo wp_get_attachment_image( $image, 'large', false, array( 'sizes' => '(max-width: 1200px) 100vw, 1200px' ) ); ?>
			<?php $c = wp_get_attachment_caption( $image ); ?>
			<?php if ( $c ) : ?>
				<figcaption class="zd-source"><?php echo esc_html( $c ); ?></figcaption>
			<?php endif; ?>
		</figure>
	<?php endif; ?>

	<?php if ( term_description() ) : ?>
		<div class="zd-page__content"><?php echo wp_kses_post( term_description() ); ?></div>
	<?php endif; ?>

	<?php if ( $activities ) : ?>
		<section class="zd-section">
			<h2><?php esc_html_e( 'What we do', 'zd-humanitarian-hub' ); ?></h2>
			<ul class="zd-list">
				<?php foreach ( $activities as $line ) : ?>
					<li><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>

	<section class="zd-section">
		<h2><?php esc_html_e( 'Projects', 'zd-humanitarian-hub' ); ?></h2>
		<?php echo ZD_Hub_Render::projects( array( 'domain' => $term->slug, 'number' => 50, 'showFilters' => false ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</section>

	<?php if ( $news ) : ?>
		<section class="zd-section">
			<h2><?php esc_html_e( 'News', 'zd-humanitarian-hub' ); ?></h2>
			<ul class="zd-grid" role="list">
				<?php foreach ( $news as $n ) : ?>
					<li class="zd-grid__item">
						<article class="zd-card">
							<div class="zd-card__body">
								<p class="zd-source"><?php echo esc_html( get_the_date( '', $n ) ); ?></p>
								<h3 class="zd-card__title"><a href="<?php echo esc_url( get_permalink( $n ) ); ?>"><?php echo esc_html( get_the_title( $n ) ); ?></a></h3>
							</div>
						</article>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>
</main>
<?php
get_footer();
