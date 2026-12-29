<?php 
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
$enable_blog	= get_theme_mod('enable_blog',daddy_plus_flixita_get_default_option( 'enable_blog' ));
$blog_ttl		= get_theme_mod('blog_ttl',daddy_plus_flixita_get_default_option( 'blog_ttl' ));
$blog_subttl	= get_theme_mod('blog_subttl',daddy_plus_flixita_get_default_option( 'blog_subttl' ));
$blog_desc		= get_theme_mod('blog_desc',daddy_plus_flixita_get_default_option( 'blog_desc' ));
$blog_cat		= get_theme_mod('blog_cat');
$blog_num		= get_theme_mod('blog_num','4');
if($enable_blog=='1'):
?>	
<section id="flixita-blog-section" class="blog-section st-py-default flixita-main-blog">
	<div class="container">
		<?php flixita_section_header($blog_ttl,$blog_subttl,$blog_desc); ?>
		<div class="row">
			<div class="col-12 wow fadeInUp">
				<div class="row g-4 blog-wrapper">
					<div class="<?php if ( is_active_sidebar('frontpage-sidebar-primary') ){ esc_attr_e('col-lg-8 wow fadeInUp','daddy-plus'); } else { esc_attr_e('col-lg-12 wow fadeInUp','daddy-plus'); } ?>">
					<?php 
						$flixita_post_args = array( 'post_type' => 'post', 'category__in' => $blog_cat, 'posts_per_page' => $blog_num,'post__not_in'=>get_option("sticky_posts")) ; 	
						
						$flixita_wp_query = new WP_Query($flixita_post_args);
						if($flixita_wp_query)
						{	
						$i = 0;
						while($flixita_wp_query->have_posts()):$flixita_wp_query->the_post();
					?>
							<?php get_template_part('template-parts/content','page-ls');  ?>
					<?php endwhile; } ?>
					</div>
					<?php if ( is_active_sidebar( 'frontpage-sidebar-primary' ) ) : ?>
						<div class="col-lg-4 pl-lg-4">
							<div class="sidebar">
								<?php dynamic_sidebar( 'frontpage-sidebar-primary'); ?>
							 </div>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>