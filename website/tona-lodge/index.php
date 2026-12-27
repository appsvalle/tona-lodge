<?php
/**
 * Fallback template — TONA Lodge.
 * The homepage is rendered by front-page.php. This template covers any other view.
 * @package TONA Lodge / AppsValle ValleSites
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>
<section style="padding:140px 0 96px">
	<div class="wrap">
		<?php if ( have_posts() ) : ?>
			<div class="sec-head" style="margin-bottom:40px">
				<span class="eyebrow">TONA Lodge</span>
				<h2><?php echo esc_html( wp_get_document_title() ? get_the_title() : 'Latest' ); ?></h2>
			</div>
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class(); ?> style="margin-bottom:48px;border-bottom:1px solid var(--line);padding-bottom:32px">
					<h3 style="font-size:1.8rem;color:var(--forest);margin-bottom:.4em"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<div style="color:var(--muted)"><?php the_excerpt(); ?></div>
					<a class="btn btn-out" style="margin-top:14px" href="<?php the_permalink(); ?>">Read more</a>
				</article>
			<?php endwhile; ?>
			<div style="margin-top:30px"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<div class="sec-head">
				<span class="eyebrow">TONA Lodge</span>
				<h2>Nothing here yet</h2>
				<p>Please return to the <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:var(--clay)">homepage</a>.</p>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php get_footer();
