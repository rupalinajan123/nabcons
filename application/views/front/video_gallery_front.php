<style type="text/css">
  .ytp-pause-overlay{
    display: none!important;
  }
  .ytp-pause-overlay.ytp-scroll-min {    
    display: none !important;
}
</style>
      <div class="banner-area" id="banner-area" style="background-image:url(<?php echo base_url(); ?>assets/front/images/banner/photo-gallery.jpg);">
         <div class="container">
            <div class="row justify-content-center">
               <div class="col banner-content">
                  <div class="banner-heading">
                     <h1 class="banner-title"><?php
                    if($this->session->userdata('nabcons_site_language')=='EN')
                    {
                      
                      echo 'Video Gallery';
                    }
                    else{
                       echo  'वीडियो गैलरी';
                    }

                 ?></h1>
                     <div class="inner-breadcrumb">
                        <ol class="breadcrumb">
                            <li><a href="<?php echo base_url()?>home"><?php
               if($this->session->userdata('nabcons_site_language')=='EN'){
                      echo 'Home';}else{echo  'घर'; } ?></a></li>
                            <li><?php
                    if($this->session->userdata('nabcons_site_language')=='EN')
                    {
                      
                      echo 'Video Gallery';
                    }
                    else{
                       echo  'वीडियो गैलरी';
                    }

                 ?></li>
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

    <div class="wrapper mb-5">
      <section class="news events-section video-gallery" id="news">
        <div class="container">
          <div class="row">  

           <?php if(!empty($video_data)) {
            foreach ($video_data as $key => $value) { ?>          
              <div class="col-lg-4">
                <?php if (file_exists($value['image'])) {
                    if($this->session->userdata('nabcons_site_language')=='EN')
                    {
                      
                      $videotitle = $value['title'];
                    }
                    else{
                      $videotitle = $value['title_hindi'];
                    }
                  ?><!-- 
<iframe width="640" height="360" src="https://www.youtube.com/embed/u7pCgFHszI4?rel=0&enablejsapi=1" frameborder="0" id="widget2"></iframe>  --> 
                  <div class="news-img"> 
                    <img src="<?php echo base_url().$value['image'];?>" alt="">  
                 <!--  <iframe width="640" height="360" src="https://www.youtube.com/embed/u7pCgFHszI4?rel=0&amp;enablejsapi=1" frameborder="0" id="widget2"></iframe> --> 
                 
                   <a href="<?php echo $value['link'];?>?rel=0&showinfo=0" class="box-shadow-ripples" data-caption="<?php echo $videotitle;?>" data-fancybox="cl-group"><i class="fa fa-play "></i></a> 
                  <!--  <a src="https://www.youtube.com/embed/u7pCgFHszI4?rel=0&enablejsapi=1"    class="box-shadow-ripples" data-caption="<?php echo $videotitle;?>" data-fancybox="cl-group"><i class="fa fa-play "></i></a>   -->
                  </div>  
                   <p class="videotitle"><?php
               if($this->session->userdata('nabcons_site_language')=='EN')
                    {
                      
                      $imagetitle = $value['title'];
                    }
                    else{
                      $imagetitle = $value['title_hindi'];
                    }

               echo $imagetitle; ?></p>   
                  <?php } ?>                     
              </div>
            <?php } } ?>
               <!-- Col small news end-->
            </div>
            <!-- Content row end-->
         </div>
         <!-- Container end-->
      </section>
      <!-- News end-->
        
    </div>
   
    <div class="back-to-top affix" id="back-to-top" data-spy="affix" data-offset-top="10">
        <button class="btn btn-primary" title="Back to Top"><i class="fa fa-angle-double-up"></i>
        <!-- icon end-->
        </button>
        <!-- button end-->
    </div>
   


























