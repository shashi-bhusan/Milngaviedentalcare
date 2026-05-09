<?php
/**
 * The template for displaying all pages.
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * @package WordPress
 * @subpackage Twenty_Eleven
 * @since Twenty Eleven 1.0
 */

get_header(); ?>
<div class="p_cont">
<?php while ( have_posts() ) : the_post(); ?><h1><? the_title(); ?></h1>
    <? the_content(); ?><?php endwhile; wp_reset_query();// end of the loop. ?></div>
<?php get_footer(); ?>