<div class="banner-area" id="banner-area" style="background-image:url(<?php echo base_url() ?>assets/front/images/banner/bf-inner.jpg);">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col banner-content">
          <div class="banner-heading">
            <h1 class="banner-title">Careers with NABCONS</h1>
            <div class="inner-breadcrumb">
              <ol class="breadcrumb">
                <li><a href="<?php echo base_url(); ?>">Home</a></li>
                <li>Career </li>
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
    <div class="container-fluid">
      
      <!--<div class="clearfix"></div>-->
      <div class="row">
           <div class="col-lg-3">
          <div class="sidebar sidebar-left">
            <div class="widget no-padding no-border">
              <ul class="service-menu">
                
                <li>
                    <?php if($menu == 'ccs') { 
								$class = "active"; 
							} 
							else { $class = ""; } ?>
							<a href="<?php echo base_url(); ?>career/ccs" class="<?php echo $class; ?>">Core Contractual Staff (CCS)</a></li>
                
                  
                <li>
                    <?php if($menu == 'pbcs') { 
								$class = "active"; 
							} 
							else { $class = ""; } ?>
							<a href="<?php echo base_url(); ?>career/pbcs" class="<?php echo $class; ?>">Project Based Consulting Staff (PBCS)</a></li>
             <li class="our-mission"><a href="<?php echo base_url(); ?>information/details/lifeatnabcons">Life at NABCONS</a></li>
                
              </ul>
            </div>
          </div>
        </div>
        <div class="col-lg-9">
          
          <div class="career-section">
              
              <div class="search-box">
                <form class="newsletter-form" action="" method="post">
                  <!-- <input type="hidden" name="selected_tab" id="selected_tab" value="<?php   $active_tab; ?>"> -->
                  <div class="form-group row">
                    <div class="col-lg-10">
                          <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>" />


                     <input class="form-control form-control-lg" id="search" type="text" autocomplete="off" name="search" placeholder="Search Jobs" value="<?php echo isset($search)&&$search!=''?$search:''; ?>">
                     <button class="btn btn-primary"><i class="fa fa-search"></i></button>
                   </div>
                   <div class="col-lg-2 text-left">
                      <a class="btn btn-warning btn-reset" href="<?php echo base_url(); ?>career"  >Reset</a>
                  </div>
                  </div>
                </form>
              </div>


<div class="wrapper inner-body tenders-bg">
    <div class="container">
      <!-- <div class="tender-filter">

      </div> -->
      <div class="featured-tab">
       <ul class="nav nav-tabs" id="myTab" role="tablist">
          <li class="nav-item"><a class="nav-link animated fadeIn latest-a active show" data-val="latest" href="#tab_one" data-toggle="tab"><span class="tab-text-title">Latest Careers </span></a></li>
          <!-- list 1 end-->
          <li class="nav-item">
            <a class="nav-link animated fadeIn archive-a" href="#tab_two" data-val="archive" data-toggle="tab">
              <span class="tab-text-title">Archives Careers </span></a></li>
          <!-- list 2 end-->
         
       </ul>
       <!-- Nav-tabs end-->
       <div class="tab-content">
          <div class="tab-pane animated fadeInRight latest-tab active show" id="tab_one">   
                      <ul>
                <?php if(!empty($arr_data)){ 
                    foreach ($arr_data as $key => $value) {
                      # code...
                ?>
                <li>
                  <div class="career-box">
                    <h4>

                      <?php
                                if($this->session->userdata('nabcons_site_language')=='EN'){

                                 echo isset(
                                   $value['name_english'])&&
                                   $value['name_english']!=''?$value['name_english']:'';
                                 }else{
                                  echo isset(
                                   $value['name_hindi'])&&
                                   $value['name_hindi']!=''?$value['name_hindi']:'';
                                 }

                                    ?>

                      </h4>
                    <h6><?php echo  isset($value['career_date'])&&$value['career_date']!=''?$value['career_date']:'';  ?></h6>
                    <p>&nbsp;</p>
                    <!-- <p>Prospecting for potential new clients in Enterprise Accounts in respective regions and should have passion for selling Cloud Services and Cloud Solutions. Expected to build strong relationship...</p> -->
                    <ul class="tender-btn">
                      <li>
                        <a href="<?php echo base_url(); ?>uploads/career/<?php echo $value['document']; ?>" target="_blank"  class="download-btn"><span>

                          <?php
                                if($this->session->userdata('nabcons_site_language')=='EN'){

                                 echo isset(
                                   $value['document_name_english'])&&
                                   $value['document_name_english']!=''?$value['document_name_english']:'';
                                 }else{
                                  echo isset(
                                   $value['document_name_hindi'])&&
                                   $value['document_name_hindi']!=''?$value['document_name_hindi']:'';
                                 }

                                    ?>

                          </span> <i class="fa fa-file-pdf-o"></i></a>
                       
                             <img src="<?php echo base_url(); ?>assets/front/images/print.jpg" id="<?php echo base_url(); ?>uploads/career/<?php echo $value['document']; ?>" class="share-wdt" onclick="printfile(this.id)" />
                                                      
                              <div class="addthis_toolbox at_medium addthis_share_btn ">
                                  <a href="http://addthis.com/bookmark.php" class="addthis_button_compact at300m"><span>
                                      <img src="<?php echo base_url(); ?>assets/front/images/share-button.jpg" class="share-wdt" /></span></a>
                              </div>
                      </li>
                      
                                      
                                     
                                     
                      <?php if($value['url']!=''){ ?>
                      <li>
                        <a  target="_blank"  href="<?php echo $value['url']; ?>"  class="download-btn"><span>
                          <?php
                                if($this->session->userdata('nabcons_site_language')=='EN'){

                                 echo isset(
                                   $value['url_title_english'])&&
                                   $value['url_title_english']!=''?$value['url_title_english']:'';
                                 }else{
                                  echo isset(
                                   $value['url_title_hindi'])&&
                                   $value['url_title_hindi']!=''?$value['url_title_hindi']:'';
                                 }  ?> </span> <i class="fa fa-link"></i></a>
                      </li>
                      <?php } ?>
                      
                      
                      
                      
                      <?php 
                                                $this->db->where('is_delete','no');
                                                $this->db->where('is_active','yes');
                                                $this->db->where('career_id',$value['id']);
                                     $arr_cori = $this->master_model->getRecords('career_document');
                                    
                                     foreach($arr_cori as $key => $new_value)
                                      {

                                          $icon =      get_icone($new_value['document']);

                                        ?>

                                        <li>
                                    <a href="<?php echo base_url(); ?>uploads/careerdocuments/<?php echo $new_value['document']; ?>" class="download-btn" download="true"><span><?php 

                                 if($this->session->userdata('nabcons_site_language')=='EN'){

                                 echo isset(
                                   $new_value['english_title'])&&
                                   $new_value['english_title']!=''?$new_value['english_title']:'';
                                 }else{
                                  echo isset(
                                   $new_value['hindi_title'])&&
                                   $new_value['hindi_title']!=''?$new_value['hindi_title']:'';
                                 }


                                  

                                     ?> </span> <i class="<?php echo $icon; ?>"></i></a>
                                  </li>

                                     <?php } ?>
                                     
                    </ul>
                     
                  </div>
                </li>
                <?php  } }else{ ?> 
                  <li>
                    <div class="career-box"> No record found ..!!
                    </div>
                  </li>
                <?php } ?>
               
              </ul>
          </div>
          <!-- Tab pane 1 end-->
          <div class="tab-pane animated fadeInRight archive-tab" id="tab_two">           
              <ul>
                <?php if(!empty($arr_data_archive)){ 
                    foreach ($arr_data_archive as $key => $value) {
                      # code...
                  
                ?>
                <li>
                  <div class="career-box">
                    <h4>

                      <?php
                                if($this->session->userdata('nabcons_site_language')=='EN'){

                                 echo isset(
                                   $value['name_english'])&&
                                   $value['name_english']!=''?$value['name_english']:'';
                                 }else{
                                  echo isset(
                                   $value['name_hindi'])&&
                                   $value['name_hindi']!=''?$value['name_hindi']:'';
                                 }

                                    ?>

                      </h4>
                    <h6><?php echo  isset($value['career_date'])&&$value['career_date']!=''?$value['career_date']:'';  ?></h6>
                    <p>&nbsp;</p>
                    <!-- <p>Prospecting for potential new clients in Enterprise Accounts in respective regions and should have passion for selling Cloud Services and Cloud Solutions. Expected to build strong relationship...</p> -->
                    <ul class="tender-btn">
                      <li>
                        <a href="<?php echo base_url(); ?>uploads/career/<?php echo $value['document']; ?>" target="_blank"  class="download-btn"><span>

                          <?php
                                if($this->session->userdata('nabcons_site_language')=='EN'){

                                 echo isset(
                                   $value['document_name_english'])&&
                                   $value['document_name_english']!=''?$value['document_name_english']:'';
                                 }else{
                                  echo isset(
                                   $value['document_name_hindi'])&&
                                   $value['document_name_hindi']!=''?$value['document_name_hindi']:'';
                                 }

                                    ?>

                          </span> <i class="fa fa-file-pdf-o"></i></a>
                       
                             <img src="<?php echo base_url(); ?>assets/front/images/print.jpg" id="<?php echo base_url(); ?>uploads/career/<?php echo $value['document']; ?>" class="share-wdt" onclick="printfile(this.id)" />
                                                      
                              <div class="addthis_toolbox at_medium addthis_share_btn ">
                                  <a href="http://addthis.com/bookmark.php" class="addthis_button_compact at300m"><span>
                                      <img src="<?php echo base_url(); ?>assets/front/images/share-button.jpg" class="share-wdt" /></span></a>
                              </div>
                      </li>
                      
                                      
                                     
                                     
                      <?php if($value['url']!=''){ ?>
                      <li>
                        <a  target="_blank"  href="<?php echo $value['url']; ?>"  class="download-btn"><span>
                          <?php
                                if($this->session->userdata('nabcons_site_language')=='EN'){

                                 echo isset(
                                   $value['url_title_english'])&&
                                   $value['url_title_english']!=''?$value['url_title_english']:'';
                                 }else{
                                  echo isset(
                                   $value['url_title_hindi'])&&
                                   $value['url_title_hindi']!=''?$value['url_title_hindi']:'';
                                 }  ?> </span> <i class="fa fa-link"></i></a>
                      </li>
                      <?php } ?>
                      
                      
                      
                      
                      <?php 
                                                $this->db->where('is_delete','no');
                                                $this->db->where('is_active','yes');
                                                $this->db->where('career_id',$value['id']);
                                     $arr_cori = $this->master_model->getRecords('career_document');
                                    
                                     foreach($arr_cori as $key => $new_value)
                                      {

                                          $icon =      get_icone($new_value['document']);

                                        ?>

                                        <li>
                                    <a href="<?php echo base_url(); ?>uploads/careerdocuments/<?php echo $new_value['document']; ?>" class="download-btn" download="true"><span><?php 

                                 if($this->session->userdata('nabcons_site_language')=='EN'){

                                 echo isset(
                                   $new_value['english_title'])&&
                                   $new_value['english_title']!=''?$new_value['english_title']:'';
                                 }else{
                                  echo isset(
                                   $new_value['hindi_title'])&&
                                   $new_value['hindi_title']!=''?$new_value['hindi_title']:'';
                                 }


                                  

                                     ?> </span> <i class="<?php echo $icon; ?>"></i></a>
                                  </li>

                                     <?php } ?>
                                     
                    </ul>
                     
                  </div>
                </li>
                <?php  } }else{ ?> 
                  <li>
                    <div class="career-box"> No record found ..!!
                    </div>
                  </li>
                <?php } ?>
               
              </ul>
                  
          </div>
          <!-- Tab pane 2 end-->
       </div>
       <!-- tab content-->
       
    </div>
    </div>
  </div>







      
              
          </div>
         
        </div>

      </div>
    </div>

    


  </div>