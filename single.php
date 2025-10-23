
 <h5 class="menu-title mt-2"><?php the_title()?></h5>
  <?php
   $imgepth=wp_get_attachment_image_src(get_post_thumbnail_id(),'large');
     
  ?>
  <img src="<?php echo $imgepth[0]?>">
  <div><?php echo get_the_date();?></div> 
    <div><?php get_the_author_meta('display_name');?></div> 
 <div><?php the_content()?></div> 
    <div><?php comments_template()?></div> 
  </div>
</div>