<?php get_header(); ?>

            <div class="wd-title-bar">
		    	<div class="row">
			  		<div class="large-12 columns wd-title-section_l">
			        	<h2><?php the_title(); ?></h2>
		      		</div>
		      	</div>
			</div>

			<main id="l-main" class="row single-post">
            <div class="large-8 main column">
            	<?php if (have_posts()) : 
            		  while (have_posts()) : the_post();
            		?>
	            <div class="blog-page">
		           <?php  the_post_thumbnail('locksmith_blog-thumb');  ?>
                <div class="blog-body clearfix p-t-20">
                  <?php the_content() ?>
                </div>
                    <ul class="post-infos clearfix">
                        <li>
                            <?php echo esc_html__('By:','locksmith') ?> <a href="<?php the_author_link() ?>" ><?php the_author() ?></a>
                        </li>

                        <?php if(has_tag()){ ?>
                            <li class="tag"> <?php the_tags(); ?></li>
                        <?php } ?>
                        <li class="category">
                            <?php echo esc_html__('Category:','locksmith') ?> <?php  the_category(', '); ?>
                        </li>
                        <li class="comment-count">
                            <a href="<?php comments_link(); ?>"><?php comments_number( '0', '1', '% responses' ); echo esc_html__(' Comments', 'locksmith') ?></a>
                        </li>
                    </ul>

	            </div>
	            
	            <?php if (comments_open() || get_comments_number()){
		              comments_template( '', true );
		            } 
				endwhile;
				endif; ?>
				<?php wp_link_pages( array( 'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'locksmith' ), 'after' => '</div>' ) ); ?>
            </div>
           <?php get_sidebar(); ?>
        </main>

<?php get_footer(); ?>