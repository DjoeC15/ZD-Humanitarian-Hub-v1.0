<?php
/**
 * Projects archive. Override in your theme: zd-hub/archive-project.php
 *
 * @package ZD_Humanitarian_Hub
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="zd-page zd-page--projects">
	<header class="zd-page__header">
		<h1 class="zd-page__title"><?php post_type_archive_title(); ?></h1>
	</header>
	<?php echo ZD_Hub_Render::projects( array( 'number' => 100 ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
</main>
<?php
get_footer();
