<div class="banner-area" id="banner-area" style="background-image:url(<?php echo base_url(); ?>assets/front/images/banner/agriculture-banner.jpg);">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col banner-content">
          <div class="banner-heading">
            <h1 class="banner-title">Tenders</h1>
            <div class="inner-breadcrumb">
              <ol class="breadcrumb">
                <li><a href="<?php echo base_url(); ?>">Home</a></li>
                <li>Tenders</li>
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
 <div class="wrapper inner-body tenders-bg">
    <div class="container">
      <div class="tender-filter">
	  <form method="get" action="" name="frm-tender">
      <input type="hidden" name="selected_tab" id="selected_tab" value="<?php echo $active_tab; ?>">
        <div class="row">
          <div class="col-md-4">
            <div class="row">
              <label class="col-sm-2 col-form-label">Year</label>
              <div class="col-sm-10">
                <select class="form-control" id="year" name="year">
                  <option value="">Select Year</option>
                  <?php $year = date('Y'); 

                    for($i=$year;$i>$year-5;$i--){ ?>
                    <option <?  if($i==$year){ ?> selected="selected";  <?php } ?> value="<?php echo $i; ?>"><?php echo $i; ?></option>  

                  <?php } ?>
                  
                </select>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="row">
              <label class="col-sm-2 col-form-label">Month</label>
              <div class="col-sm-10">
                <select class="form-control" id="month" name="month">
                  <option value="">Select Month</option>
                <?php   for($i=1;$i<13;$i++){   ?>
                <option value="<?php echo $i; ?>" <?  if($month==$i){ ?> selected='selected';  <?php } ?>  ><?php echo date('F',strtotime('01.'.$i.'.'.date('Y'))); ?></option>
                <?php } ?>
                
                  
                </select>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <button type="Submit" class="btn btn-primary btn-sm">Submit</button>
            &nbsp;
            <a href="<?php echo base_url(); ?>tender" class="btn btn-warning">Reset</a>
            
          </div>
        
        </div>
		</form>
      </div>
      <div class="featured-tab">
       <ul class="nav nav-tabs" id="myTab" role="tablist">
          <li class="nav-item"><a class="nav-link animated fadeIn latest-a" data-val="latest" href="#tab_one" data-toggle="tab"><span class="tab-text-title">Latest Tenders </span></a></li>
          <!-- list 1 end-->
          <li class="nav-item">
            <a class="nav-link animated fadeIn archive-a" href="#tab_two" data-val="archive" data-toggle="tab">
              <span class="tab-text-title">Archives Tenders </span></a></li>
          <!-- list 2 end-->
         
       </ul>
       <!-- Nav-tabs end-->
       <div class="tab-content">
          <div class="tab-pane animated fadeInRight  latest-tab <?php if($active_tab == 'latest') { ?> active show <?php } ?>" id="tab_one">   
            <?php if(!empty($arr_data)){ 
                     foreach ($arr_data as $key => $value) {
                           $r_date =  isset(
                                 $value['start_date'])&&
                                 $value['start_date']!='0000-00-00'?date('d F Y',strtotime($value['start_date'])):'';  
                           $e_date =  isset(
                                 $value['end_date'])&&
                                 $value['end_date']!='0000-00-00'?date('d F Y',strtotime($value['end_date'])):'';  

                         ?>
                         <div class="card">
                          <div class="card-body">
                            <div class="tender-box">
                              <h6 class="card-title"><?php
                              if($this->session->userdata('nabcons_site_language')=='EN'){

                               echo isset(
                                 $value['name_english'])&&
                                 $value['name_english']!=''?$value['name_english']:'';
                               }else{
                                echo isset(
                                 $value['name_hindi'])&&
                                 $value['name_hindi']!=''?$value['name_hindi']:'';
                               }

                                  ?></h6>
                              
                              <div class="tender-list">
                                <div class="tender-list-inner"><span>Release Date:</span> <strong><?php echo $r_date; ?></strong></div>
                                <div class="tender-list-inner"><span>Last date for submission </span> <strong><?php echo $e_date; ?> <!-- up to 14:00 hrs: --></strong></div>
                              </div>
                              <ul class="tender-btn">
                                <li>
                                  <a href="<?php echo base_url(); ?>uploads/tender/<?php echo $value['document']; ?>" class="download-btn" target="_blank"><span>Tender</span> <i class="fa fa-file-pdf-o"></i></a>
                                </li>
                                <?php 

                                     
                                    
                                              $this->db->where('is_delete','no');
                                              $this->db->where('is_active','yes');
                                              $this->db->where('tender_id',$value['id']);
                                   $arr_cori = $this->master_model->getRecords('nabcons_tender_corigendum');
                                  
                                   foreach($arr_cori as $key => $new_value)
                                    { 

                                        $icon =      get_icone($new_value['document']);

                                      ?>

                                      <li>
                                  <a href="<?php echo base_url(); ?>uploads/documents/<?php echo $new_value['document']; ?>" class="download-btn" target="_blank"><span><?php 

                               if($this->session->userdata('nabcons_site_language')=='EN'){

                               echo $new_value['english_title'];
                               }else{
                                echo $new_value['hindi_title'];
                               }


                                

                                   ?> </span> <i class="<?php echo $icon; ?>"></i></a>
                                </li>

                                   <?php } ?>
                              </ul>
                            </div>
                          </div>
                         </div>
                         <?php } }else{?> 

                          <div class="card">
                          <div class="card-body">
                            <div class="tender-box">
                              <h6 class="card-title">
                                No Tender Found..!!
                              </h6>
                            </div>
                          </div>
                        </div>

                         <?} ?>

             
             <!-- Tab content info end-->               
          </div>
          <!-- Tab pane 1 end-->
          <div class="tab-pane animated fadeInRight archive-tab <?php if($active_tab == 'archive'){  ?>active show <?php } ?>" id="tab_two">           
          
               <?php if(!empty($arr_data_archive)){ 
                     foreach ($arr_data_archive as $key => $value_archive) {
                           $r_date =  isset(
                                 $value_archive['start_date'])&&
                                 $value_archive['start_date']!='0000-00-00'?date('d F Y',strtotime($value_archive['start_date'])):'';  
                           $e_date =  isset(
                                 $value_archive['end_date'])&&
                                 $value_archive['end_date']!='0000-00-00'?date('d F Y',strtotime($value_archive['end_date'])):'';  

                         ?>
                         <div class="card">
                          <div class="card-body">
                            <div class="tender-box">
                              <h6 class="card-title"><?php 

                              if($this->session->userdata('nabcons_site_language')=='EN'){

                               echo isset(
                                 $value_archive['name_english'])&&
                                 $value_archive['name_english']!=''?$value_archive['name_english']:'';
                               }else{
                                echo isset(
                                 $value_archive['name_hindi'])&&
                                 $value_archive['name_hindi']!=''?$value_archive['name_hindi']:'';
                               }

                              ?></h6>
                              
                              <div class="tender-list">
                                <div class="tender-list-inner"><span>Release Date:</span> <strong><?php echo $r_date; ?></strong></div>
                                <div class="tender-list-inner"><span>Last date for submission </span> <strong><?php echo $e_date; ?> <!-- up to 14:00 hrs: --></strong></div>
                              </div>
                              <ul class="tender-btn">
                                <li>
                                  <a href="<?php echo base_url(); ?>uploads/tender/<?php echo $value_archive['document']; ?>" class="download-btn" target="_blank"><span>Tender</span> <i class="fa fa-file-pdf-o"></i></a>
                                </li>
                                  <?php     
                                              $this->db->where('is_delete','no');
                                            $this->db->where('is_active','yes');
                                              $this->db->where('tender_id',$value_archive['id']);
                                   $arr_cori = $this->master_model->getRecords('nabcons_tender_corigendum');
                                  
                                   foreach($arr_cori as $key => $new_value2)
                                    {
                                      $icon2 =      get_icone($new_value2['document']);

                                     ?>

                                      <li>
                                  <a href="<?php echo base_url(); ?>uploads/documents/<?php echo $new_value2['document']; ?>" class="download-btn" target="_blank"><span><?php 

                                   if($this->session->userdata('nabcons_site_language')=='EN'){

                               echo isset(
                                 $new_value2['english_title'])&&
                                 $new_value2['english_title']!=''?$new_value2['english_title']:'';
                               }else{
                                echo isset(
                                 $new_value2['hindi_title'])&&
                                 $new_value2['hindi_title']!=''?$new_value2['hindi_title']:'';
                               } ?> </span> <i class="<?php echo $icon2; ?>"></i></a>
                                </li>

                                   <?php } ?>
                              </ul>
                            </div>
                          </div>
                         </div>
                        <?php } }else{?> 

                          <div class="card">
                          <div class="card-body">
                            <div class="tender-box">
                              <h6 class="card-title">
                                No Tender Found..!!
                              </h6>
                            </div>
                          </div>
                        </div>

                         <?} ?>
           

           
             <!-- Tab content info end-->               
          </div>
          <!-- Tab pane 2 end-->
       </div>
       <!-- tab content-->
       
    </div>
    </div>
  </div>

