<div class="banner-area" id="banner-area" style="background-image:url(<?php echo base_url(); ?>assets/front/images/banner/agriculture-banner.jpg);">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col banner-content">
            <div class="banner-heading">
               <h1 class="banner-title">NABCONS Zonal and Nodal Officers</h1>
               <div class="inner-breadcrumb">
                  <ol class="breadcrumb">
                     <li><a href="<?php echo base_url(); ?>">Home</a></li>
                     <li>NABCONS Zonal and Nodal Officers</li>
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
<div class="wrapper inner-body clientel">
   <div class="container">
      <div class="row">
         <div class="col-lg-12">
            <!--Satish New-->
            <div class="featured-tab">
               <ul class="nav nav-tabs" id="myTab" role="tablist">
                  <li class="nav-item active">
                     <a class="nav-link animated fadeIn latest-a active show" href="#tab_one" data-toggle="tab">
                     <span class="tab-text-title">Zonal Offices </span></a>
                  </li>
                  

                  <li class="nav-item">
                     <a class="nav-link animated fadeIn archive-a" href="#tab_three" data-toggle="tab">
                     <span class="tab-text-title">Name of Nodal Officers </span></a>
                  </li>

                  <li class="nav-item">
                     <a href="//www.nabard.org/contact.aspx?id=6&cid=19" class="nav-link animated fadeIn archive-a" target="_blank" >
                     <span class="tab-text-title">Regional Offices </span></a>
                  </li>

                  <li class="nav-item">
                     <a href="//www.nabard.org/contact.aspx?id=6&cid=20" class="nav-link animated fadeIn archive-a" target="_blank" >
                     <span class="tab-text-title">District Offices </span></a>
                  </li>

                  <!-- list 2 end-->
               </ul>
               <div class="row">
                  <div class="col-lg-12">
                     <div class="tab-content">
                        <div class="clearfix">&nbsp;</div>
                        <div class="tab-pane animated fadeInRight active  latest-tab" id="tab_one">
                           <?php  foreach($zonaloffices as $key => $val ){ 
                              ?>
                           <?php
                              if($this->session->userdata('nabcons_site_language')=='EN')
                                   {
                                     
                                     $title = $val['title_english'];
                                   }
                                   else{
                                     $title = $val['title_hindi'];
                                   }
                              
                               ?>
                      
                           <div class="row justify-content-center">
                              
                                 <?php  if($this->session->userdata('nabcons_site_language')=='EN')
                                    { ?>
                                 <div class="row">
                                    <?php echo $val['desc_english']; ?>
                                 </div>
                                 <?php  
                                    }
                                    else{
                                        
                                        ?>
                                 <div class="row">
                                    <?php echo $val['desc_hindi']; ?>
                                 </div>
                                 <?php } }?>
                      
                           </div>
                        </div>
                     
                       
                        <div class="tab-pane animated fadeInRight latest-tab" id="tab_three">
                          <?php  foreach($nodaloffices as $key => $val ){ 
                              ?>
                           <?php
                              if($this->session->userdata('nabcons_site_language')=='EN')
                                   {
                                     
                                     $title = $val['title_english'];
                                   }
                                   else{
                                     $title = $val['title_hindi'];
                                   }
                              
                               ?>
                         
                           <div class="row justify-content-center">
                              
                                 <?php  if($this->session->userdata('nabcons_site_language')=='EN')
                                    { ?>
                                 <div class="row">
                                    <?php echo $val['desc_english']; ?>
                                 </div>
                                 <?php  
                                    }
                                    else{
                                        
                                        ?>
                                 <div class="row">
                                    <?php echo $val['desc_hindi']; ?>
                                 </div>
                                 <?php } }?>
                        </div>
                     </div>
                     <!-- End of Tab content -->
                  </div>
               </div>
            </div>
            <!--Satish New End-->
         </div>
      </div>
   </div>
</div>
</div>