<?php
/**
 * Reports archive. Override in your theme: zd-hub/archive-report.php
 *
 * @package ZD_Humanitarian_Hub
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="zd-page zd-page--reports">
	<header class="zd-page__header">
		<h1 class="zd-page__title"><?php post_type_archive_title(); ?></h1>
	</header>
	<?php echo ZD_Hub_Render::reports( array( 'number' => 200 ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
</main>
<?php
get_footer();
