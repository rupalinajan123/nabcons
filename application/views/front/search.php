<div class="banner-area" id="banner-area" style="background-image:url(<?php echo base_url() ?>assets/front/images/banner/bf-inner.jpg);">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col banner-content">
        <div class="banner-heading">
          <h1 class="banner-title">Search</h1>
          <div class="inner-breadcrumb">
            <ol class="breadcrumb">
              <li><a href="<?php echo base_url(); ?>">Home</a></li>
              <li>Search <?php echo  isset($keyword)&&$keyword!=''?" : ".$keyword:'';?> </li>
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
    <div class="search-box">
      <form class="newsletter-form" action="" method="post">
        <div class="form-group row">
          <div class="col-lg-10">
            <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>" />

           <input class="form-control form-control-lg" id="keyword" type="text" autocomplete="off" name="keyword" placeholder="Search" value="<?php echo  isset($keyword)&&$keyword!=''?$keyword:'';?>">
           <button class="btn btn-primary"><i class="fa fa-search"></i></button>
         </div>
         <div class="col-lg-2 text-left">
          <a class="btn btn-warning btn-reset" href="<?php echo base_url(); ?>search"  >Reset</a>
        </div>
      </div>
    </form>
  </div>
  <div class="row">

    <div class="col-lg-12">
      <?php if(!empty($aSearch_page)){  ?>
        <div class="career-section">
          <h3>Page</h3>
          <ul>
            <?php 
            foreach($aSearch_page as $key => $value) {  ?>
              <li>
                <div class="career-box">
                  <h4>
                    <a href="<?php echo base_url(); ?>information/details/<?php echo $value['url_word']; ?>">
                     <?php 

                     if($this->session->userdata('nabcons_site_language')=='EN'){
                      echo isset($value['title_english'])&&$value['title_english']!=''?$value['title_english']:'';
                    }else{
                      echo isset($value['title_hindi'])&&$value['title_hindi']!=''?$value['title_hindi']:'';
                    } ?></a> </h4>


                    <p><?php 

                    if($this->session->userdata('nabcons_site_language')=='EN'){
                      echo isset($value['desc_english'])&&$value['desc_english']!=''?cut_str(strip_tags($value['desc_english']),254):'';
                    }else{
                      echo isset($value['desc_hindi'])&&$value['desc_hindi']!=''?cut_str(strip_tags($value['desc_hindi']),254):'';
                    }

                    ?> </p>
                  </div>
                </li>
                <?php  }  ?> 
              </ul>
            </div>
            <?php } ?>
      <?php if(!empty($aSearch_career)){  ?>
      <div class="career-section">

        <h3>Career</h3>
        <ul>

          <?php  foreach ($aSearch_career as $key => $value) { ?>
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
              </ul>

            </div>
          </li>
          <?php  }  ?> 


        </ul>
      </div>
      <?php } ?>

      <?php if(!empty($aSearch_tender)){   ?>
      <div class="career-section"> 
        <h3>Tender</h3>
        <?php

        foreach ($aSearch_tender as $key => $value) {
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
                <a href="<?php echo base_url(); ?>uploads/tender/<?php echo $value['document']; ?>" class="download-btn" download="true"><span>Tender</span> <i class="fa fa-file-pdf-o"></i></a>
              </li>
              <?php 



              $this->db->where('tender_id',$value['id']);
              $arr_cori = $this->master_model->getRecords('nabcons_tender_corigendum');

              foreach($arr_cori as $key => $new_value)
              { 

                $icon =      get_icone($new_value['document']);

                ?>

                <li>
                  <a href="<?php echo base_url(); ?>uploads/documents/<?php echo $new_value['document']; ?>" class="download-btn" download="true"><span><?php 

                  if($this->session->userdata('nabcons_site_language')=='EN'){

                   echo isset(
                     $new_value['english_title'])&&
                   $new_value['english_title']!=''?$new_value['english_title']:'';
                 }else{
                  echo isset(
                   $new_value['english_hindi'])&&
                  $new_value['english_hindi']!=''?$new_value['english_hindi']:'';
                }




                ?> </span> <i class="<?php echo $icon; ?>"></i></a>
              </li>

              <?php } ?>
            </ul>
          </div>
        </div>
      </div>
      <?php }  ?>
    </div>
    <?php } ?>


    <?php if(!empty($aSearch_Blog)){  ?>
    <div class="career-section">
      <h3>Blog</h3>
      <ul>
        <?php
        foreach($aSearch_Blog as $key => $value) { 

          $e_date =  isset(
           $value['blog_date'])&&
          $value['blog_date']!='0000-00-00'?date('d F,y',strtotime($value['blog_date'])):''; 
          ?>
          <li>
            <div class="career-box">
              <h4>
                <a href="<?php echo base_url(); ?>blog/details/<?php echo $value['id']; ?>">
                 <?php 

                 if($this->session->userdata('nabcons_site_language')=='EN'){
                  echo isset($value['name_english'])&&$value['name_english']!=''?$value['name_english']:'';
                }else{
                  echo isset($value['name_hindi'])&&$value['name_hindi']!=''?$value['name_hindi']:'';
                } ?></a> </h4>
                <h6><?php echo  $e_date;  ?></h6>
                <p>&nbsp;</p>
                <p><?php 

                if($this->session->userdata('nabcons_site_language')=='EN'){
                  echo isset($value['description_english'])&&$value['description_english']!=''?cut_str(strip_tags($value['description_english']),254):'';
                }else{
                  echo isset($value['description_hindi'])&&$value['description_hindi']!=''?cut_str(strip_tags($value['description_hindi']),254):'';
                }

                ?> </p>
              </div>
            </li>
            <?php  }  ?> 
          </ul>
        </div>
        <?php } ?>

        

            <?php if(empty($aSearch_page) && empty($aSearch_career) && empty($aSearch_tender) && empty($aSearch_Blog)){ ?>
            <div  class="career-section">
              <div class="card">
                <div class="card-body">
                  <div class="tender-box">
                    <h6 class="card-title">
                     No records to display..!!
                   </h6>
                 </div>
               </div>
             </div>
           </div>

           <?php } ?>
         </div>
       </div>
     </div>
   </div>