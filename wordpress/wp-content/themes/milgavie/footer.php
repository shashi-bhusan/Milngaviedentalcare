<div class="ourservices"><h3>Our services</h3>
 <div class="sb slider1"><?php query_posts('cat=4&showposts=4&order=ASC'); ?>
<?php while ( have_posts() ) : the_post(); ?><div id="capslide_img_cont" class="ic_container service slide">
   <div class="overlay" style="display:none;"></div><div class="ic_caption"><div class="title"><? the_title(); ?></div>
     <div class="ic_text">
     <div class="additionnal"><? the_content(); ?>
     </div></div>
   </div>
   <?php 
if ( has_post_thumbnail() ) { 
  the_post_thumbnail('medium');
} 
?></div><?php endwhile; wp_reset_query();// end of the loop. ?>
</div>
</div>
<div class="footboxes">
<div class="inner">
  <div class="about box"><?php query_posts('p=180'); ?>
<?php while ( have_posts() ) : the_post(); ?><h4><?php the_title(); ?></h4><?php the_content(); ?><?php endwhile; wp_reset_query(); // end of the loop. ?></div>
  <div class="address box"><?php query_posts('p=184'); ?>
<?php while ( have_posts() ) : the_post(); ?><h4><?php the_title(); ?></h4><?php the_content(); ?><?php endwhile; wp_reset_query(); // end of the loop. ?></div>
  <div class="map box"><?php query_posts('p=186'); ?>
<?php while ( have_posts() ) : the_post(); ?><h4><?php the_title(); ?></h4><?php the_content(); ?><?php endwhile; wp_reset_query(); // end of the loop. ?></div>
  <div class="newsletter box"><?php query_posts('p=189'); ?>
<?php while ( have_posts() ) : the_post(); ?><h4><?php the_title(); ?></h4><?php the_content(); ?><?php endwhile; wp_reset_query(); // end of the loop. ?></div>
</div></div>
<div class="foot">
<div class="inner">
  <div class="left">Milngavie Dental Care. Copyright 2014. All Rights Reserved. <i class="fa fa-map-marker icon-large"></i> Suite 6, Douglas House, 42 Main Street, Milngavie, East Dunbartonshire, Glasgow G62 6BU<br><br>
</div>
  <div class="right"><ul class="footer_social_links">
                <li><a href="https://www.facebook.com/milngaviedentalcare"><i class="fa fa-facebook" target="_blank"></i></a></li>
                <!--<li><a href="https://twitter.com/milngaviedental"><i class="fa fa-twitter target="_blank""></i></a></li>-->
                <li><a href="https://www.google.co.uk/search?q=milngavie+dental+care&oq=milngavie+dental+care&aqs=chrome.0.69i59j69i60j69i61j69i60.4290j0j7&sourceid=chrome&ie=UTF-8#lrd=0x4888453743ddc021:0x380d714df8db90bf,1"><i class="fa fa-google-plus target="_blank""></i></a></li>
                <!--<li><a href="http://www.pinterest.com/milngaviedental/"><i class="fa fa-pinterest target="_blank""></i></a></li>-->
                <li><a href="https://www.instagram.com/mdcstaff/"><i class="fa fa-instagram target="_blank""></i></a></li>
            </ul></div>
            </div>
</div>
<?php wp_footer(); ?>
</body>
</html>