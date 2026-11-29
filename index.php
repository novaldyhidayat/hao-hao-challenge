<?php
/**
 * Fallback template. Renders standard posts/pages content.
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
	if ( have_posts() ) :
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
		the_posts_pagination();
	else :
		?>
		<p><?php esc_html_e( 'No content found.', 'novaldy-custom' ); ?></p>
		<?php
	endif;
	?>
</div>

<?php
get_footer();
