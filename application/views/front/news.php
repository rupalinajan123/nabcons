<div class="banner-area" id="banner-area" style="background-image:url(<?php echo base_url(); ?>assets/front/images/banner/agriculture-banner.jpg);">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col banner-content">
        <div class="banner-heading">
          <h1 class="banner-title"><?php 
          if($this->session->userdata('nabcons_site_language')=='EN') {
                           echo "What's New";}else{ echo  'नया क्या है';}?>
          </h1>
          <div class="inner-breadcrumb">
            <ol class="breadcrumb">
              <li><a href="<?php echo base_url(); ?>"><?php
               if($this->session->userdata('nabcons_site_language')=='EN'){
                      echo 'Home';}else{echo  'होम'; } ?></a></li>
              <li><?php
              if($this->session->userdata('nabcons_site_language')=='EN') {
              echo "What's New";}else{ echo  'नया क्या है';}?>
              </li>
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
<div class="wrapper inner-body tenders-bg news-events">
  <div class="container-fluid">

    <div class="featured-tab">
        
          <div class="latest-tab<?php /*  if($active_tab == 'latest'){  ?>active show <?php } */ ?>" id="tab_one">
            <div class="row">                
             <?php if(!empty($whtsnew)){ 
               foreach ($whtsnew as $key => $res) {
             //   print_r($arr_data);
                 $r_date =  isset(
                   $res['start_date'])&&
                 $res['start_date']!='0000-00-00'?date('d F Y',strtotime($res['start_date'])):'';  
                 $e_date =  isset(
                   $res['end_date'])&&
                 $res['end_date']!='0000-00-00'?date('d F Y',strtotime($res['end_date'])):'';  

                 ?>
                 <div class="col-sm-3">
                   <div class="itemx">
                     <div class="latest-post">
                      <div class="post-body">
                          <!-- <div class="post-title"><a></a></div> -->
                         <div class="event_date"><?php echo date('d F Y',strtotime($res['start_date'])); ?></div>
                        
                        <div class="post-text">
                          <p> 
                          <?php if($this->session->userdata('nabcons_site_language')=='EN') { ?>

                            <?php echo !empty($res['name_english'])&&$res['name_english']!=''?$res['name_english']:'}'; ?>
                              <?php }else{ ?>
            
                              <?php echo !empty($res['name_hindi'])&&$res['name_hindi']!=''?$res['name_hindi']:'}'; ?>
                              <?php } ?>
                          </p>
                          <div class="text-left"><a target="_blank" href="<?php if(!empty($res['link_english'])) { echo $res['link_english']; } 
                            else if(!empty($res['document_english'])) { echo base_url('uploads/whats_new/'.$res['document_english'].''); } 
                            else if(!empty($res['tender_doc'])) { echo base_url('uploads/tender/'.$res['tender_doc'].''); } 
                            else if(!empty($res['career_doc'])) { echo base_url('uploads/career/'.$res['career_doc'].''); } 
                            else if(!empty($res['event_id'])){ echo base_url('media/event_details/'.$res['event_id'].''); } ?>">Read More <i class="fa fa-long-arrow-right"> </i></a></div>
                        </div>
                      </div>
                    </div>
                    <!-- Latest post end-->
                  </div>
                </div>


                <?php } ?>   <?php }else{?> 

                <div cclass="card">
                  <div xclass="card-body">
                    <div xclass="tender-box">
                      <h6 xclass="card-title">
                        No Event Found..!!
                      </h6>
                    </div>
                  </div>
                </div>

                <?php } ?>
                </div>

                <!-- Tab content info end-->               
              </div>
             
        </div>
      </div>

    </div>

 </div>