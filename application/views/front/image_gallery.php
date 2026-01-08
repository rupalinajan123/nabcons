
  <div class="banner-area" id="banner-area" style="background-image:url(<?php echo base_url(); ?>assets/front/images/banner/photo-gallery.jpg);">
     <div class="container">
        <div class="row justify-content-center">
           <div class="col banner-content">
              <div class="banner-heading">
                 <h1 class="banner-title"><?php if($this->session->userdata('nabcons_site_language')=='EN') {
                           echo 'Image Gallery';}else{ echo  'छवि गैलरी';}?></h1>
                 <div class="inner-breadcrumb">
                    <ol class="breadcrumb">
                        <li><a href="<?php echo base_url()?>home"><?php
               if($this->session->userdata('nabcons_site_language')=='EN'){
                      echo 'Home';}else{echo  'होम'; } ?></a></li>
                        <li><?php if($this->session->userdata('nabcons_site_language')=='EN') {
                           echo 'Image Gallery';}else{ echo  'छवि गैलरी';}?></li>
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
     <section class="news events-section" id="news">
     <div class="container">
        <div class="row"> 
        <?php if(!empty($imgGallery_data)) {
            foreach ($imgGallery_data as $key => $value) { ?>
              <h4><?php
               if($this->session->userdata('nabcons_site_language')=='EN')
                    {
                      
                      $imagetitle = $value['title'];
                    }
                    else{
                      $imagetitle = $value['title_hindi'];
                    }

               echo $imagetitle; ?></h4>
              <?php
              $file_nameArr1 = explode('|',$value['file_name']); 
              $file_nameArr = array_reverse($file_nameArr1); 
              for($i=0;$i<sizeof($file_nameArr);$i++){ 
               // for($i=sizeof($file_nameArr);sizeof($file_nameArr)>$i;$i--){ 
                if(!empty($file_nameArr[$i])){
                  if (file_exists($value['file_path'].$file_nameArr[$i])) {
                    $image = base_url().$value['file_path'].$file_nameArr[$i]; 
                      if($this->session->userdata('nabcons_site_language')=='EN')
                      {
                        
                        $imgtitle = $value['title'];
                      }
                      else{
                        $imgtitle = $value['title_hindi'];
                      }
                    ?> 
                    <div class="col-lg-4">
                        <div class="news-img">
                            <img src="<?php echo  $image; ?>" alt="">
                            <a href="<?php echo  $image; ?>" class="plusIcon zoom" data-fancybox="cl-group" data-caption="<?php echo $imgtitle;?>" tabindex="0"><i class="fa fa-search"></i></a>
                        </div>                        
                    </div>
          <?php  } 
               } 
             }
           } 
         }?>
      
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
<!-- End Back to Top-->