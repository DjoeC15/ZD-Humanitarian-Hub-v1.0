<?php
/**
 * Partner card. The logo only shows when the partner agreed to it.
 * Override in your theme: zd-hub/parts/partner-card.php
 *
 * @var array $args post_id
 * @package ZD_Humanitarian_Hub
 */

defined( 'ABSPATH' ) || exit;

$post_id = (int) $args['post_id'];
$url     = (string) zd_hub_field( '_zd_partner_url', $post_id );
$name    = get_the_title( $post_id );
$desc    = has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : wp_trim_words( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ), 30 );
?>
<article class="zd-card zd-partner-card">
	<div class="zd-partner-card__logo">
		<?php if ( zd_hub_partner_logo_allowed( $post_id ) ) : ?>
			<?php echo get_the_post_thumbnail( $post_id, 'medium', array( 'loading' => 'lazy', 'alt' => sprintf( /* translators: %s: partner name */ __( 'Logo of %s', 'zd-humanitarian-hub' ), $name ) ) ); ?>
		<?php else : ?>
			<span class="zd-partner-card__name-mark" aria-hidden="true"><?php echo esc_html( $name ); ?></span>
		<?php endif; ?>
	</div>
	<div class="zd-card__body">
		<h4 class="zd-card__title"><?php echo esc_html( $name ); ?></h4>
		<?php if ( $desc ) : ?>
			<p class="zd-card__excerpt"><?php echo esc_html( $desc ); ?></p>
		<?php endif; ?>
		<?php if ( $url ) : ?>
			<p><a class="zd-link" href="<?php echo esc_url( $url ); ?>" rel="noopener"><?php echo esc_html( preg_replace( '#^https?://(www\.)?#', '', untrailingslashit( $url ) ) ); ?></a></p>
		<?php endif; ?>
	</div>
</article>
