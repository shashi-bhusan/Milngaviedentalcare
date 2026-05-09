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
<div class="left">
	<article id="error-404">
		<header class="entry-header">
			<h1 class="entry-title">Page not Found</h1>
		</header><!-- .entry-header -->

		<div class="entry-content">
			<p>The page you were looking for could not be found.</p>
		</div><!-- .entry-content -->
	</article></div>
<div class="right">
<a href="#"><img src="<?php bloginfo('stylesheet_directory'); ?>/images/appointment.png" class="appoint"></a>
        <h2>Enquiry Form</h2>
						<label for="name" class="blocklabel">Your Name*</label>
								<input name="yourname" class="input_bg1" id="name" value="" type="text">

								<label for="email" class="blocklabel">E-Mail*</label>
							<input name="email" class="input_bg1" id="email" value="" type="text">

							<label for="phone" class="blocklabel">Phone*</label>
							<input id="phone" name="phone" placeholder="+91 999999999" class="input_bg1" type="email">
                            <label for="reason">Your Enquiry</label>
							<textarea name="message" class="textarea_bg" id="message" rows="3"></textarea><br>
                            <input name="Send" value="SUBMIT" class="comment_submit" id="send" type="submit">
							
</div>
</div>

<?php get_footer(); ?>