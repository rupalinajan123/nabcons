
  <div class="banner-area" id="banner-area" style="background-image:url(<?php echo base_url(); ?>assets/front/images/banner/photo-gallery.jpg);">
     <div class="container">
        <div class="row justify-content-center">
           <div class="col banner-content">
              <div class="banner-heading">
                 <h1 class="banner-title">Latest Events</h1>
                 <div class="inner-breadcrumb">
                    <ol class="breadcrumb">
                        <li><a href="<?php echo base_url()?>home">Home</a></li>
                        <li>Latest Events</li>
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
     <div class="container-fluid">
        <!-- <div class="row text-center">
           <div class="col-md-12">
              <h2 class="section-title"><span>Don't Miss</span>Our Events</h2>
           </div>
        </div> -->
        <div class="row eventTab-section"> 

          <div class="col-lg-3">
            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">

             <!--  <li class="nav-item" role="presentation">
                <a class="nav-link active" data-toggle="pill" href="#pills-home">Event1</a>
              </li>


              <li class="nav-item" role="presentation">
                <a class="nav-link" data-toggle="pill" href="#pills-profile">NABCONS Meeting</a>
              </li> 
              <li class="nav-item" role="presentation">
                <a class="nav-link" data-toggle="pill" href="#pills-contact">Test Event</a>
              </li>-->
                <?php if(!empty($event_data)) {
                    foreach ($event_data as $key => $value) { 
                      if($this->session->userdata('nabcons_site_language')=='EN')
                      {
                        $title = $value['title_english'];
                      }else {
                        $title = $value['title_hindi'];
                      }
                    ?>
                      <li class="nav-item <?php if ($key == 0) {?>  active <?php } ?>" role="presentation">
                <a class="nav-link <?php if ($key == 0) {?>  active  show<?php } ?>" data-toggle="pill" href="#<?php echo $value['event_id'];?>"><?php echo $title;?></a>
              </li>
              <? } }?>

            </ul>
          </div>
        

          <div class="col-lg-9">
            <div class="tab-content" id="pills-tabContent">
              
              <?php if(!empty($event_data)) {
              foreach ($event_data as $key => $value) { 
              ?>
              <div class="tab-pane fade  <?php if ($key == 0) {?> show  active <?php } ?>" id="<?php echo $value['event_id'];?>">
                 <div class="row">
                <?php $file_nameArr = explode('|',$value['file_name']); 
                  for($i=0;$i<sizeof($file_nameArr);$i++){ 
                    if(!empty($file_nameArr[$i])){
                      if (file_exists($value['file_path'].$file_nameArr[$i])) {
                        $image = base_url().$value['file_path'].$file_nameArr[$i]; ?>
                          <div class="col-lg-4">
                            <div class="news-img">
                              <img src="<?php echo  $image; ?>" alt="">
                              <a href="<?php echo  $image; ?>" class="plusIcon zoom" data-fancybox="cl-group" data-caption="<?php echo $value['title_english'];?>" tabindex="0"><i class="fa fa-search"></i></a>
                            </div>                        
                          </div>
                        <?php } 
                      } 
                    }?>
                  </div>
                  </div>
                <?php  }
                } ?> 

              </div>
            </div>

        </div>
        <!-- End of Event Tab -->




        <?/*php if(!empty($event_data)) {
            foreach ($event_data as $key => $value) { ?>
                <label><?php echo $value['title_english'];?></label>
              <?php $file_nameArr = explode('|',$value['file_name']); 
              for($i=0;$i<sizeof($file_nameArr);$i++){ 
                if(!empty($file_nameArr[$i])){
                  $image = base_url().$value['file_path'].$file_nameArr[$i]; ?> 
                  <div class="col-lg-4">
                      <div class="news-img">
                          <img src="<?php echo  $image; ?>" alt="">
                          <a href="<?php echo  $image; ?>" class="plusIcon zoom" data-fancybox="cl-group" data-caption="<?php echo $value['title_english'];?>" tabindex="0"><i class="fa fa-search"></i></a>
                      </div>                        
                  </div>
          <?php } 
              } 
            }
          } */?>
      
       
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