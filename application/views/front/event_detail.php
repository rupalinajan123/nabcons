<div class="banner-area" id="banner-area" style="background-image:url(<?php echo base_url(); ?>assets/front/images/banner/bf-inner.jpg);">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col banner-content">
          <div class="banner-heading">
            <h1 class="banner-title"><?php echo 'News & Events'; ?></h1>
            <div class="inner-breadcrumb">
              <ol class="breadcrumb">
                <li><a href="<?php echo base_url(); ?>">Home</a></li>
                <li><?php echo 'News & Events'; ?></li>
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
<div class="wrapper inner-body news-events">
    <div class="container">
      <div class="blog-details">
      <div class="row">
        <div class="col-lg-8 news">
          <div class="item">              
               <div class="latest-post">
                  <div class="post-body">
                        <div class="event_date"><?php 
                                $start_date  =  isset(
                                 $arr_data[0]['start_date'])&&
                                 $arr_data[0]['start_date']!='0000-00-00'?date('d M Y',strtotime($arr_data[0]['start_date'])):''; 
                              $end_date  =  isset(
                                 $arr_data[0]['end_date'])&&
                                 $arr_data[0]['end_date']!='0000-00-00'?date('d M Y',strtotime($arr_data[0]['end_date'])):''; 

                             echo $start_date; ?></div>  

                     <h4 class="post-title">
                     <a href="javascript:void(0);"><?php 

                              if($this->session->userdata('nabcons_site_language')=='EN'){
                              echo isset($arr_data[0]['title_english'])&&$arr_data[0]['title_english']!=''?$arr_data[0]['title_english']:'';
                              }else{
                                    echo isset($arr_data[0]['title_hindi'])&&$arr_data[0]['title_hindi']!=''?$arr_data[0]['title_hindi']:'';
                              } ?></a></h4>
                        
                     <div class="post-text">
                        <p><?php 

                              if($this->session->userdata('nabcons_site_language')=='EN'){
                              $blog_data = isset($arr_data[0]['desc_english'])&&$arr_data[0]['desc_english']!=''?$arr_data[0]['desc_english']:'';
                              echo str_replace("#url#", base_url(), $blog_data);
                              }else{
                                  $blog_data = isset($arr_data[0]['desc_hindi'])&&$arr_data[0]['desc_hindi']!=''?$arr_data[0]['desc_hindi']:'';
                                  echo str_replace("#url#", base_url(), $blog_data);
                              } ?> </p>
                        
                     </div>
                  </div>
               </div>
               <!-- Latest post end-->
            </div>
        </div>

        <div class="col-lg-4">
          <div class="sidebar sidebar-left">
            <div class="widget recent-posts">
                <h3 class="widget-title">Key Events</h3>
                <ul class="unstyled clearfix">
                      <?php  if(!empty($arr_data_recent)){ 
                   foreach($arr_data_recent as $key => $value) {

                    $emonth  =  isset(
                                 $value['start_date'])&&
                                 $value['start_date']!='0000-00-00'?date('d M Y',strtotime($value['start_date'])):''; 
                    $enddate  =  isset(
                                 $value['end_date'])&&
                                 $value['end_date']!='0000-00-00'?date('d M Y',strtotime($value['end_date'])):''; 
                    ?>
                   <li class="media"> 
                      <div class="media-body media-middle"><span class="post-date"><i class="icon icon-calendar-full"></i><a href="<?php echo base_url(); ?>blog/details/<?php echo $value['event_id'];?>/<?php echo $type; ?>"> <?php echo $emonth; ?>- <?php echo $enddate; ?></a></span>
                         <h4 class="entry-title"><a href="<?php echo base_url(); ?>media/event_details/<?php echo $value['event_id'];?>/<?php echo $type; ?>">
                          <?php 
 
                              if($this->session->userdata('nabcons_site_language')=='EN'){
                              echo isset($value['title_english'])&&$value['title_english']!=''?cut_str(trim($value['title_english']),88):'';
                              }else{
                                    echo isset($value['title_hindi'])&&$value['title_hindi']!=''?cut_str(trim($value['title_hindi']),88):'';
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