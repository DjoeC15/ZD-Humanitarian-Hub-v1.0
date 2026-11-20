<?php
/**
 * Project figures, each with its source line. Override: zd-hub/parts/project-facts.php
 *
 * @var array $args facts, post_id
 * @package ZD_Humanitarian_Hub
 */

defined( 'ABSPATH' ) || exit;
?>
<dl class="zd-facts">
	<?php foreach ( $args['facts'] as $fact ) : ?>
		<div class="zd-fact zd-fact--<?php echo esc_attr( $fact['key'] ); ?>">
			<dt class="zd-fact__label"><?php echo esc_html( $fact['label'] ); ?></dt>
			<dd class="zd-fact__value"><?php echo esc_html( $fact['value'] ); ?></dd>
			<?php if ( $fact['source'] ) : ?>
				<dd class="zd-fact__source zd-source"><?php echo esc_html( $fact['source'] ); ?></dd>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>
</dl>
