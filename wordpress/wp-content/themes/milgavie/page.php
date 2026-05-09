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
<div class="left"><?php while ( have_posts() ) : the_post(); ?><h1><? the_title(); ?></h1>
    <? the_content(); ?><?php endwhile; wp_reset_query();// end of the loop. ?></div>
<div class="right">
<a href="https://pps.sfd.co/rNZC" target="_blank"><img src="<?php bloginfo('stylesheet_directory'); ?>/images/appointment.png" class="appoint"></a>
   <h2>Enquiry form</h2>
       <div class="contact-form">

          
<form method="post" action="https://www.securedent.net/submit.ashx" enctype="multipart/form-data" >

<input type="hidden" name="form_uid" value="4c532a8a-ea7c-474c-9d67-6319fb0ce105">     

            <ul>
              <li><input name="patient-name" type="text" placeholder="Your name*"><i class="fa fa-user fa-fw"></i></li>
              <li><input name="submit_by" type="text" placeholder="Email address*"><i class="fa fa-envelope fa-fw"></i></li>
              <li><input name="patient-tel" type="text" placeholder="Telephone"><i class="fa fa-phone fa-fw"></i></li>
              <li><textarea name="patient-message" placeholder="Your Message*"></textarea><i class="fa fa-comment fa-fw"></i></li>
              <li><input type="submit" value="Submit form" class="submit"></li>
            </ul>    
          
          <input name="required" type="hidden" value="patient-name,submit_by">
          <input type="hidden" name="data_order" value="patient-name,submit_by,patient-tel,patient-message">
          <input name="ok_url" type="hidden" id="ok_url" value="https://www.milngaviedentalcare.com/thanks/">
          <input name="not_ok_url" type="hidden" id="not_ok_url" value="https://www.milngaviedentalcare.com/sorry/">

          </form>

        </div>							
</div>
</div>
    
<?php get_footer(); ?>