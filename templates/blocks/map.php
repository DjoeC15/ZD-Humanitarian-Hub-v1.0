<?php
/**
 * Projects map container. Leaflet is loaded by assets/js/zd-map.js when the
 * map scrolls into view. Override in your theme: zd-hub/blocks/map.php
 *
 * @var array $args markers, args
 * @package ZD_Humanitarian_Hub
 */

defined( 'ABSPATH' ) || exit;

$height = max( 240, min( 900, (int) $args['args']['height'] ) );
?>
<figure class="zd-map">
	<div class="zd-map__canvas" style="height:<?php echo (int) $height; ?>px"
		data-zd-map="<?php echo esc_attr( wp_json_encode( $args['markers'] ) ); ?>"
		data-zoom="<?php echo (int) $args['args']['zoom']; ?>"
		role="region" aria-label="<?php esc_attr_e( 'Map of projects', 'zd-humanitarian-hub' ); ?>">
		<noscript><?php esc_html_e( 'The map needs JavaScript. The projects are also listed on this page.', 'zd-humanitarian-hub' ); ?></noscript>
	</div>
	<figcaption class="zd-source">
		<?php
		/* translators: %d: number of projects on the map */
		echo esc_html( sprintf( _n( '%d project located', '%d projects located', count( $args['markers'] ), 'zd-humanitarian-hub' ), count( $args['markers'] ) ) );
		?>
		· © OpenStreetMap
	</figcaption>
	<ul class="zd-map__list screen-reader-text">
		<?php foreach ( $args['markers'] as $m ) : ?>
			<li><a href="<?php echo esc_url( $m['url'] ); ?>"><?php echo esc_html( $m['title'] ); ?></a><?php echo $m['place'] ? ' · ' . esc_html( $m['place'] ) : ''; ?></li>
		<?php endforeach; ?>
	</ul>
</figure>
