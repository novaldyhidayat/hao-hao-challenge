<?php
/**
 * Single page. Content via WordPress editor + meta-boxes.
 *
 * @package NovaldyCustom
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="nvd-container nvd-page">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class(); ?>>
			<header class="nvd-page__header">
				<h1 class="nvd-page__title"><?php the_title(); ?></h1>
			</header>
			<div class="nvd-page__content nvd-prose">
				<?php the_content(); ?>
			</div>
		</article>
		<?php
	endwhile;
	?>
</div>

<?php
get_footer();
