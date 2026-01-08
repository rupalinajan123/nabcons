<div class="banner-area" id="banner-area" style="background-image:url(<?php echo base_url(); ?>assets/front/images/banner/bf-inner.jpg);">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col banner-content">
          <div class="banner-heading">
            <h1 class="banner-title">Blogs</h1>
            <div class="inner-breadcrumb">
              <ol class="breadcrumb">
                <li><a href="<?php echo base_url(); ?>">Home</a></li>
                <li>Blog</li>
              </ol>

            </div>
          </div>
        </div>
        <!-- Col end-->
      </div>
      <!-- Row end-->
    </div>
    <!-- Container end-->
  </div>
<div class="wrapper inner-body">
    <div class="container">
      <div class="blog-details">
      <div class="row">
        
        <div class="col-lg-9 news">
          <div class="item">
               <div class="news-img">
                <?php
                      $img2 = isset($arr_data[0]['image_name'])&&$arr_data[0]['image_name']!=''?$arr_data[0]['image_name']:'';
                  $img = base_url().'/uploads/blog/'.$img2;

                    $date =  isset($arr_data[0]['blog_date'])&&$arr_data[0]['blog_date']!=''?explode('-',$arr_data[0]['blog_date']):'';
                    ?>
                  <img src="<?php echo  $img; ?>" alt="">
                  <span class="post-item-date"><i><?php echo $date[2];  ?></i>
                    
                    <?php echo  date('M',strtotime($arr_data[0]['blog_date'])); ?></span>
               </div>
               <div class="latest-post">
                  <div class="post-body">
                     <h4 class="post-title">
                     <a href="#"><?php 

                              if($this->session->userdata('nabcons_site_language')=='EN'){
                              echo isset($arr_data[0]['name_english'])&&$arr_data[0]['name_english']!=''?$arr_data[0]['name_english']:'';
                              }else{
                                    echo isset($arr_data[0]['name_hindi'])&&$arr_data[0]['name_hindi']!=''?$arr_data[0]['name_hindi']:'';
                              } ?></a></h4>
                     <div class="post-text">
                        <p><?php 

                              if($this->session->userdata('nabcons_site_language')=='EN'){
                              $blog_data = isset($arr_data[0]['description_english'])&&$arr_data[0]['description_english']!=''?$arr_data[0]['description_english']:'';
                              echo str_replace("#url#", base_url(), $blog_data);
                              }else{
                                  $blog_data = isset($arr_data[0]['description_hindi'])&&$arr_data[0]['description_hindi']!=''?$arr_data[0]['description_hindi']:'';
                                  echo str_replace("#url#", base_url(), $blog_data);
                              } ?> </p>
                        
                     </div>
                  </div>

                   <div class="owl-carousel news-slider">
                     <?php $file_nameArr = explode('|',$arr_data[0]['file_name']);
                       for($i=0;$i<sizeof($file_nameArr);$i++) { 
                          if(!empty($file_nameArr[$i])){
                            if (file_exists($arr_data[0]['file_path'].$file_nameArr[$i])) { ?>
                         <div class="item">
                            <img src="<?php echo base_url().$arr_data[0]['file_path'].''.$file_nameArr[$i]; ?>" alt="blog-images">
                         </div>
                        <?php } }
                    } ?>
                  </div>
            
               </div>
               <!-- Latest post end-->
            </div>
            <!-- slider -->

           
        </div>

        <div class="col-lg-3">
          <div class="sidebar sidebar-left">
            <div class="widget recent-posts">
                <h3 class="widget-title">Popular Posts</h3>
                <ul class="unstyled clearfix">
                      <?php  if(!empty($arr_data_recent)){ 
                   foreach($arr_data_recent as $key => $value) {

                     $emonth  =  isset(
                                 $value['blog_date'])&&
                                 $value['blog_date']!='0000-00-00'?date('d M Y',strtotime($value['blog_date'])):''; 
                    ?>
                   <li class="media"> 
                      <div class="media-body media-middle"><span class="post-date"><i class="icon icon-calendar-full"></i><a href="<?php echo base_url(); ?>blog/details/<?php echo $value['id'];?>"> <?php echo $emonth; ?></a></span>
                         <h4 class="entry-title"><a href="<?php echo base_url(); ?>blog/details/<?php echo $value['id'];?>">
                          <?php 

                              if($this->session->userdata('nabcons_site_language')=='EN'){
                              echo isset($value['name_english'])&&$value['name_english']!=''?cut_str(trim($value['name_english']),88):'';
                              }else{
                                    echo isset($value['name_hindi'])&&$value['name_hindi']!=''?cut_str(trim($value['name_hindi']),88):'';
                              } ?>  </a></h4>
                      </div>
                      <div class="clearfix"></div>
                   </li>
                   <?php }} ?>
                   <!-- 1st post end-->
                   
                   <!-- 3rd post end-->
                </ul>
             </div>

             
           
          </div>
        </div>

      </div>
      </div>
    </div>

   
    


  </div>