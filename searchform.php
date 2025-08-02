<?php
/**
 * The template for displaying search forms in Locksmith
 *
 */
?>

<form action="<?php echo esc_url( home_url( '/' ) ); ?>" class="searchform" id="searchform" method="get">
				<div>
					
					<input type="text" id="s" name="s"  placeholdere="<?php echo esc_attr__( 'Search &hellip;', 'locksmith' ); ?>">
					<input type="submit" value="<?php echo esc_attr__('Search','locksmith') ?>" id="searchsubmit">
				</div>
</form>