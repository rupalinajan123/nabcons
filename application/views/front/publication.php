<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<div class="banner-area" id="banner-area" style="background-image:url(<?php echo base_url(); ?>assets/front/images/banner/agriculture-banner.jpg);">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col banner-content">
        <div class="banner-heading">
          <h1 class="banner-title"><?php echo 'Internal Publication'; ?></h1>
          <div class="inner-breadcrumb">
            <ol class="breadcrumb">
              <li><a href="<?php echo base_url(); ?>">Home</a></li>
              <li><?php echo 'Internal Publication'; ?></li>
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
     <ul class="nav nav-tabs" id="myTab" role="tablist">
      <li class="nav-item active "><a class="nav-link animated fadeIn latest-a active  show" data-val="latest" href="#tab_one" data-toggle="tab"><span class="tab-text-title">Upcoming </span></a></li>
      <!-- list 1 end-->
      <li class="nav-item">
        <a class="nav-link animated fadeIn archive-a" href="#tab_two" data-val="archive" data-toggle="tab">
          <span class="tab-text-title">Past  </span></a></li>
          <!-- list 2 end-->

        </ul>
        <!-- Nav-tabs end-->
        <div class="tab-content">
          <div class="tab-pane animated fadeInRight active  latest-tab<?php /*  if($active_tab == 'latest'){  ?>active show <?php } */ ?>" id="tab_one">
            <div class="row">

             <?php if(!empty($arr_data)){ 
               foreach ($arr_data as $key => $value) {
             //   print_r($arr_data);
                 $r_date =  isset(
                   $value['start_date'])&&
                 $value['start_date']!='0000-00-00'?date('d F Y',strtotime($value['start_date'])):'';  
                 $e_date =  isset(
                   $value['end_date'])&&
                 $value['end_date']!='0000-00-00'?date('d F Y',strtotime($value['end_date'])):'';  

                 ?>
                 <div class="col-sm-4">
                   <div class="itemx">

                     <div class="latest-post">
                      <div class="post-body">
                         <div class="event_date"><?php echo $value['start_date']; ?></div>

                       <div class="post-title">
                         <!-- <a href="<?php echo base_url(); ?>media/event_details/<?php echo
                          $value['id']; ?>/upcoming"> -->
                          <?php if($this->session->userdata('nabcons_site_language')=='EN'){

                               echo isset(
                                 $value['title_english'])&&
                                 $value['title_english']!=''?$value['title_english']:'';

                                  $description1 = strip_tags($value['desc_english']); ?>

                                 
                                  <?php $description =   strlen($description1) > 180?mb_substr($description1,0,180).'...' :  $description1;
                               }else{
                                echo isset(
                                 $value['title_hindi'])&&
                                 $value['title_hindi']!=''?$value['title_hindi']:'';
                                  ?>

                                 
                                  <?php

                                 $description1 = strip_tags($value['desc_hindi']); 
                                $description =    strlen($description1) > 180?mb_substr($description1,0,180).'...' :  $description1;
                               }  ?>    
                               <br> <br>
                           <a href="<?php echo base_url(); ?>uploads/publication_files/<?php echo $value['doc_name']; ?>" class="download-btn" target="_blank"><span>Publication</span> <i class="fa fa-file-pdf-o"></i></a>

                               <!-- <img src="<?php echo base_url(); ?>assets/front/images/pdf-icon.png" alt="PDF Icon" style="width:16px;height:16px;" /> -->
                        <!-- </a> -->
                      </div>
                        
                        <div class="post-text">
                          <p> <?php echo  $description; ?>
                          </p>
                          <!-- <div class="text-left"><a href="<?php echo base_url(); ?>media/event_details/<?php echo $value['event_id']; ?>/upcoming">Read More <i class="fa fa-long-arrow-right"> </i></a></div> -->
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
              <!-- Tab pane 1 end-->
              <div class="tab-pane animated fadeInRight archive-tab <?php /*  if($active_tab == 'archive'){  ?>active show <?php } */ ?>" id="tab_two">           
            <div class="row">

             <?php if(!empty($arr_data_archive)){ 

               foreach ($arr_data_archive as $key => $value2) {
             //   print_r($arr_data);
                 $r_date =  isset(
                   $value2['start_date'])&&
                 $value2['start_date']!='0000-00-00'?date('d F Y',strtotime($value2['start_date'])):'';  
                 $e_date =  isset(
                   $value2['end_date'])&&
                 $value2['end_date']!='0000-00-00'?date('d F Y',strtotime($value2['end_date'])):'';  

                 ?>
                 <div class="col-sm-4">
                   <div class="itemx">

                     <div class="latest-post">
                      <div class="post-body">
                       <div class="post-title">
                       <a href="<?php echo base_url(); ?>uploads/publication_files/<?php echo $value2['doc_name']; ?>" class="download-btn" target="_blank">

                          <?php if($this->session->userdata('nabcons_site_language')=='EN'){

                               echo isset(
                                 $value2['title_english'])&&
                                 $value2['title_english']!=''?$value2['title_english']:'';

                                  $description1 = strip_tags($value2['desc_english']);
                                  $description =   strlen($description1) > 180?mb_substr($description1,0,180).'...' :  $description1;
                               }else{
                                echo isset(
                                 $value2['title_hindi'])&&
                                 $value2['title_hindi']!=''?$value2['title_hindi']:'';
                                 $description1 = strip_tags($value2['desc_hindi']); 
                                $description =    strlen($description1) > 180?mb_substr($description1,0,180).'...' :  $description1;
                               }  ?>                             
                        </a> </div>
                          <div class="event_date"><?php echo $value2['start_date']; ?></div>
                        <div class="post-text">
                          <p> <?php echo  $description; ?> </p>
                          <!-- <div class="text-left"><a href="<?php echo base_url(); ?>media/event_details/<?php echo $value2['event_id']; ?>/archive">Read More <i class="fa fa-long-arrow-right"> </i></a></div> -->
                        </div>
                      </div>
                    </div>
                    <!-- Latest post end-->
                  </div>
                </div>


                <?php } ?>   <?php }else{?> 

                <div cxlass="card">
                  <div cxlass="card-body">
                    <div cxlass="tender-box">
                      <h6 cxlass="card-title">
                        No Event Found..!!
                      </h6>
                    </div>
                  </div>
                </div>

                <?php } ?>
</div>


                <!-- Tab content info end-->               
              </div>
              <!-- Tab pane 2 end-->
            
            <!-- tab content-->

          </div>
        </div>
      </div>

    </div>

 </div>