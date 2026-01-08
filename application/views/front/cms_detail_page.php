 <?php  if($page_details[0]['page_type']=='innerpage')
 {


 ?>
 <div class="banner-area" id="banner-area" style="background-image:url(<?php echo base_url(); ?>assets/front/images/banner/agriculture-banner.jpg);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col banner-content">
                    <div class="banner-heading">
                        <h1 class="banner-title">

<?php if (@$this->session->userdata('nabcons_site_language')=="EN") 
{ echo $page_details[0]['title_english'];} 
else {echo $page_details[0]['title_hindi'];}?> </h1>
                        <div class="inner-breadcrumb">
                            <ol class="breadcrumb">
                                <li><a href="<?php echo base_url(); ?>"><?php if (@$this->session->userdata('nabcons_site_language')=="EN") { echo 'Home';} else {echo 'होम';} ?> </a></li>


                                 <?php
                     $i=0;$url="";
                     if($breadcrums!="")
                     { $bread_array =explode('-',$breadcrums); 
                     foreach($bread_array as $bread)
                     {
                     if($bread_array!="")
                     {
                     $getbread = $this->master_model->getRecords("breadcrums",array("id"=>$bread));
                     //print_r($getbread); 
                     $first_bread =$getbread[0]['breadcrum'];
                     $index_val  = $getbread[0]['index'];
                     if($index_val==1 && $getbread[0]['url1']!="")
                     {$url=  $getbread[0]['url1'];   }
                     if($index_val==2 && $getbread[0]['url2']!="")
                     {$url= $getbread[0]['url2']; }
                     if($index_val==3 && $getbread[0]['url3']!="")
                     {$url= $getbread[0]['url3']; }
                     if($url!="")
                     { 
                     if (@$this->session->userdata('nabcons_site_language')=="EN"){ $bread_title = $getbread[0]['breadcrum'] ;  }
                     else {  $bread_title = $getbread[0]['breadcrums_mar'] ; }
                     // $bread_title="test";
                     echo '<li><a href='.base_url().$url.'>'.$bread_title.'  </a></li>';
                     }
                     }
                     $i++;
                     }
                     }
                     //active
                     ?>  


                                <li><?php if (@$this->session->userdata('nabcons_site_language')=="EN") 
{ echo $page_details[0]['title_english'];} 
else {echo $page_details[0]['title_hindi'];}?> </li>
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
            <div class="row">
                <?php if($page_details[0]['is_sidebar']=='yes') { ?>

                <div class="col-lg-3">
                    <div class="sidebar sidebar-left">
                      <?php 
                      $sidebar_data = $this->master_model->getRecords('page_master',array('url_word'=>$page_details[0]['selected_sidebar']));

                        if (@$this->session->userdata('nabcons_site_language')=="EN") {
                           echo str_replace("#url#", base_url(), $sidebar_data[0]['desc_english']);

                         } else {echo str_replace("#url#", base_url(), $sidebar_data[0]['desc_hindi']);} 


                        ?>
                          <?php //if($page_details[0]['is_key_resource_person']=='yes') { ?>
                        <!--   <div class="key-resource">
                            <h3 class="serviceTitle mt-0">Key Resource Person</h3>
                            <?php   if (@$this->session->userdata('nabcons_site_language')=="EN") {
                           echo str_replace("#url#", base_url(), $page_details[0]['resource_person_english']);

                         } else {echo str_replace("#url#", base_url(), $sidebar_data[0]['resource_person_hindi']);} ?>
                      </div> -->
                         <?php 
                      // }
                    ?>
                       
                        <!-- <div class="widget contat-box">
                            <div>
                                <h4>Contact us for help</h4>
                                <p>Agriculture and its allied activities play a prime role in indian economy.</p>
                                <a href="#">Contact Us <i class="fa fa-angle-right ml-2"></i></a>
                            </div>
                        </div> -->
                    </div>
                </div>
              

                <div class="col-lg-9">
                      <?php  
                        if (@$this->session->userdata('nabcons_site_language')=="EN") {
                           echo str_replace("#url#", base_url(), $page_details[0]['desc_english']);

                         } else {echo str_replace("#url#", base_url(), $page_details[0]['desc_hindi']);}  ?>
                      </div>
                  <?php } ?>

<?php if(!empty($growthstory_details)){?>
                        <div class="timeline">
                            
                            <!-- <h4 class="drkgrn">OUR GROWTH STORY</h4> -->
                           
                           <!--<h2 class="title">Our Growth Story</h2>-->
                           <div class="container-fluid">
                              <?php if(!empty($growthstory_details)){
                                foreach($growthstory_details as $key => $info) {
                                   ?>
                             
                              <div class="item">
                                <?php if(isset($info['image']) && $info['image']!="") { ?>
                                 <div class="img-box">
                                    <img class="img-fluid" src="<?php echo base_url(); ?>uploads/growthstory/<?php echo  $info['image']; ?>" alt="image">
                                 </div>
                                 <?php } ?>
                                 <div class="data">
                                    <h3><?php echo $info['year']; ?></h3>
                                    <?php if (@$this->session->userdata('nabcons_site_language')=="EN") 
                                            { 
                                            ?>
                                            <p><?php echo $info['title_english']; ?></p>
                                                
                                            <?php
                                            } 
                                            else 
                                            {
                                            ?>
                                            <p><?php echo $info['title_hindi']; ?></p>
                                            <?php
                                            }
                                    ?>
                                    
                                 </div>
                              </div>
                              <?php }  } ?>
                           </div>
                        </div>
 <?php } ?>



                   <?php if($page_details[0]['is_sidebar']==NULL) { ?>
                     <div class="col-lg-12">
                        <?php  
                        if (@$this->session->userdata('nabcons_site_language')=="EN") {
                           echo str_replace("#url#", base_url(), $page_details[0]['desc_english']);

                         } else {echo str_replace("#url#", base_url(), $page_details[0]['desc_hindi']);}  ?>
                    </div>
                 

                   </div>
                    <?php } ?>
            </div>
        </div>
         <?php //if($page_details[0]['is_feature']=='yes') { ?>
      

               <?php  
                        // if (@$this->session->userdata('nabcons_site_language')=="EN") {
                        //    echo str_replace("#url#", base_url(), $page_details[0]['feature_english']);

                        //  } else {echo str_replace("#url#", base_url(), $page_details[0]['feature_hindi']);}  ?>
               
          <?php // } ?>

        </div>

    </div>
    <?php } //innerpage type if 
    
    ?>

<script type="text/javascript" src="<?php echo base_url(); ?>assets/front/js/jquery.js"></script>
    <script type="text/javascript">

       	var urltitle = '<?php echo $page_details[0]['url_word'] ?>'
       	$("#"+urltitle+"")

		$(document).ready(function (){
			$('.service-menu li').each(function(){
				var className = $(this).attr('class');

				//get last uri segment 
				var url = $(location).attr('href'),
			    parts = url.split("/"),
			    last_part = parts[parts.length-1];
			    
			    if(className == last_part)
			    {
			    	$("."+className+" a").addClass("active");
			    }
			});
		});


    </script>
