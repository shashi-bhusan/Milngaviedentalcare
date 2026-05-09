<?php
/**
 * The Header for our theme.
 *
 * Displays all of the <head> section and everything up till <div id="main">
 *
 * @package WordPress
 * @subpackage Twenty_Eleven
 * @since Twenty Eleven 1.0
 */
?><!DOCTYPE html>
<!--[if IE 6]>
<html id="ie6" <?php language_attributes(); ?>>
<![endif]-->
<!--[if IE 7]>
<html id="ie7" <?php language_attributes(); ?>>
<![endif]-->
<!--[if IE 8]>
<html id="ie8" <?php language_attributes(); ?>>
<![endif]-->
<!--[if !(IE 6) | !(IE 7) | !(IE 8)  ]><!-->
<html <?php language_attributes(); ?>>
<!--<![endif]-->
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta name="MobileOptimized" content="0">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php
	/*
	 * Print the <title> tag based on what is being viewed.
	 */
	global $page, $paged;

	wp_title( '|', true, 'right' );

	// Add the blog name.
	bloginfo( 'name' );

	// Add the blog description for the home/front page.
	$site_description = get_bloginfo( 'description', 'display' );
	if ( $site_description && ( is_home() || is_front_page() ) )
		echo " | $site_description";

	// Add a page number if necessary:
	if ( $paged >= 2 || $page >= 2 )
		echo ' | ' . sprintf( __( 'Page %s', 'twentyeleven' ), max( $paged, $page ) );

	?></title>
<link rel="profile" href="http://gmpg.org/xfn/11" />
<link href="http://maxcdn.bootstrapcdn.com/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet">
<link rel='stylesheet' href='http://fonts.googleapis.com/css?family=Open+Sans:400,800,700italic,700,600italic,600,400italic,300italic,300|Roboto:100,300,400,500,700&amp;subset=latin,latin-ext' type='text/css' />
<link rel="stylesheet" type="text/css" media="all" href="<?php bloginfo( 'stylesheet_url' ); ?>" />
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>" />
<!--[if lt IE 9]>
<script src="<?php echo get_template_directory_uri(); ?>/js/html5.js" type="text/javascript"></script>
<![endif]-->
<?php
	/* We add some JavaScript to pages with the comment form
	 * to support sites with threaded comments (when in use).
	 */
	if ( is_singular() && get_option( 'thread_comments' ) )
		wp_enqueue_script( 'comment-reply' );

	/* Always have wp_head() just before the closing </head>
	 * tag of your theme, or you will break many plugins, which
	 * generally use this hook to add elements to <head> such
	 * as styles, scripts, and meta tags.
	 */
	wp_head();
?>
<script src="http://code.jquery.com/jquery-1.10.1.js" type="text/javascript"></script>
<!-- bxSlider Javascript file -->
<script src="<?php bloginfo('stylesheet_directory'); ?>/jquery.bxslider.min.js"></script>
<!-- bxSlider CSS file -->
<link href="<?php bloginfo('stylesheet_directory'); ?>/jquery.bxslider.css" rel="stylesheet" />
<script src="<?php bloginfo('stylesheet_directory'); ?>/jquery.capSlide.js" type="text/javascript"></script>
<script type="text/javascript">
jQuery(document).ready(function(jQuery){
			  jQuery(window).load(function(){
var stickyOffset = jQuery('.shailan-dropdown-menu-widget').offset().top;

jQuery(window).scroll(function(){
  var sticky = jQuery('.shailan-dropdown-menu-widget'),
      scroll = jQuery(window).scrollTop();

  if (scroll >= stickyOffset) sticky.addClass('fixed');
  else sticky.removeClass('fixed');
});
jQuery('.slider1').bxSlider({
    slideWidth: 284,
    minSlides: 1,
    maxSlides: 4,
	moveSlides: 1,
	pager: false,
    slideMargin: 10,
	controls: false,
auto : 'true'
  });
  jQuery(".ic_container").capslide({
caption_color : 'white',
caption_bgcolor : '#999',
overlay_bgcolor : '#46c5f1',
border : '',
showcaption : true
}); 
});
});
</script>



<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-89045710-1', 'auto');
  ga('send', 'pageview');

</script>





</head>

<body <?php body_class(); ?>>
<div class="logo"><a href="<?php bloginfo( 'wpurl' ); ?>"><img src="<?php bloginfo('stylesheet_directory'); ?>/images/logo.png" width="400" height="91" alt=""/></a></div>
<div class="contact"><i class="fa fa-envelope-o"></i><a href="#">info@milngaviedentalcare.com</a>     <i class="fa fa-phone"></i>Call us 0141 956 6278 </div>
<div class="h_right"><ul class="footer_social_links">
                <li><a href="https://www.facebook.com/milngaviedentalcare"><i class="fa fa-facebook" target="_blank"></i></a></li>
                <!--<li><a href="https://twitter.com/milngaviedental"><i class="fa fa-twitter target="_blank""></i></a></li>-->
                <li><a href="https://www.google.co.uk/search?q=milngavie+dental+care&oq=milngavie+dental+care&aqs=chrome.0.69i59j69i60j69i61j69i60.4290j0j7&sourceid=chrome&ie=UTF-8#lrd=0x4888453743ddc021:0x380d714df8db90bf,1"><i class="fa fa-google-plus target="_blank""></i></a></li>
                <!--<li><a href="http://www.pinterest.com/milngaviedental/"><i class="fa fa-pinterest target="_blank""></i></a></li>-->
                <li><a href="https://www.instagram.com/mdcstaff/"><i class="fa fa-instagram target="_blank""></i></a></li>
            </ul>
            <a href="https://pps.sfd.co/rNZC" target="_blank" class="appoint">Click to make an appointment</a></div>
<?php shailan_dropdown_menu(); ?>
<div class="slider"><?php 
    echo do_shortcode("[metaslider id=153]"); 
?></div>