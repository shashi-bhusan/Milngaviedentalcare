<?php
/**
 * Template name: Home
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
   if(isset($_POST['submit']))
 {

$patientname=$_POST['patientname'];
$submitby=$_POST['submitby'];
$patienttel=$_POST['patienttel'];
$patientmessage=$_POST['patientmessage'];
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

// More headers
$headers .= 'From: info@milngaviedentalcare.com' . "\r\n";
// $headers .= 'Cc: sivastien.blradsolutions@gmail.com' . "\r\n";
$headers .= 'Cc: richasdentaldiary@gmail.com' . "\r\n";


$message="Patient Name :$patientname<br><br>Email :$submitby<br><br>Telephone No :$patienttel<br><br>Message :$patientmessage";
        
$sub="Enquiry from Website";
        

$to="info@milngaviedentalcare.com";

$test=mail($to,$sub,$message,$headers);
if($test)
{
header("Location:https://milngaviedentalcare.com/thanks/");
}else
{
header("Location:https://milngaviedentalcare.com/sorry/");
}
}

get_header(); ?>

<div class="p_cont">
<div class="left"><?php while ( have_posts() ) : the_post(); ?><h1><? the_title(); ?></h1>
    <? the_content(); ?><?php endwhile; wp_reset_query();// end of the loop. ?></div>
<div class="right">
<a href="https://pps.sfd.co/rNZC" target="_blank"><img src="<?php bloginfo('stylesheet_directory'); ?>/images/appointment.png" class="appoint"></a>
        <h2>Booking form</h2>
		<div class="contact-form">

<form name="contact_form" class="default-form" method="post">
           <ul>
              <li><input name="patientname" type="text" placeholder="Your name*"><i class="fa fa-user fa-fw"></i></li>
              <li><input name="submitby" type="text" placeholder="Email address*"><i class="fa fa-envelope fa-fw"></i></li>
              <li><input name="patienttel" type="text" placeholder="Telephone"><i class="fa fa-phone fa-fw"></i></li>
              <li><textarea name="patientmessage" placeholder="Your Message*"></textarea><i class="fa fa-comment fa-fw"></i></li>
              <li><input type="submit" value="Submit form" name= "submit" class="submit"></li>
            </ul>            
       

          </form>
          

        </div>						
</div>
</div>
    
<?php get_footer(); ?>