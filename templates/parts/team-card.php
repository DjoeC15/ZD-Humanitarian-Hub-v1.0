<?php
/**
 * Team member card. Only called for members with publication consent.
 * Override in your theme: zd-hub/parts/team-card.php
 *
 * @var array $args post_id
 * @package ZD_Humanitarian_Hub
 */

defined( 'ABSPATH' ) || exit;

$post_id = (int) $args['post_id'];
if ( ! zd_hub_member_is_public( $post_id ) ) {
	return;
}
$role  = (string) zd_hub_field( '_zd_team_role', $post_id );
$email = (string) zd_hub_field( '_zd_team_email', $post_id );
$phone = (string) zd_hub_field( '_zd_team_phone', $post_id );
$name  = get_the_title( $post_id );
?>
<article class="zd-card zd-member">
	<?php if ( has_post_thumbnail( $post_id ) ) : ?>
		<div class="zd-member__photo">
			<?php echo get_the_post_thumbnail( $post_id, 'medium', array( 'loading' => 'lazy', 'alt' => $name ) ); ?>
		</div>
	<?php endif; ?>
	<div class="zd-card__body">
		<h4 class="zd-card__title"><?php echo esc_html( $name ); ?></h4>
		<?php if ( $role ) : ?>
			<p class="zd-member__role"><?php echo esc_html( $role ); ?></p>
		<?php endif; ?>
		<?php if ( $email || $phone ) : ?>
			<ul class="zd-member__contact" role="list">
				<?php if ( $email ) : ?>
					<li><a class="zd-link" href="<?php echo esc_url( 'mailto:' . antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( $phone ) : ?>
					<li><a class="zd-link" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^\d+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li>
				<?php endif; ?>
			</ul>
		<?php endif; ?>
	</div>
</article>
