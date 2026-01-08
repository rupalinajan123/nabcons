<div class="banner-area" id="banner-area" style="background-image:url(<?php echo base_url(); ?>assets/front/images/banner/agriculture-banner.jpg);">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col banner-content">
          <div class="banner-heading">
            <h1 class="banner-title">Clientele</h1>
            <div class="inner-breadcrumb">
              <ol class="breadcrumb">
                <li><a href="<?php echo base_url(); ?>">Home</a></li>
                <li>Clientele</li>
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
 <div class="wrapper inner-body clientel tenders-bg">
    <div class="container-fluid">
      <div class="featured-tab">
      <ul class="nav nav-tabs" id="myTab" role="tablist">
      <li class="nav-item active">
        <a class="nav-link animated fadeIn latest-a active show" href="#tab_one" data-toggle="tab">
          <span class="tab-text-title">Clientele </span></a>
      </li>
      <!-- list 1 end-->
      <li class="nav-item">
        <a class="nav-link animated fadeIn archive-a" href="#tab_two" data-toggle="tab">
          <span class="tab-text-title">Testimonial  </span></a></li>
          <!-- list 2 end-->

        </ul>

       <div class="row">                
          <div class="col-lg-12">
             <div class="tab-content">                  

              <div class="clearfix">&nbsp;</div>
              <div class="tab-pane animated fadeInRight active  latest-tab" id="tab_one">
              <?php  if(!empty($arr_stateGov)){
               
                  foreach($arr_stateGov as $key => $val ){ 
                 ?>
               
              <div class="tab-pane fade active show" id="category1<?php echo $val['id']?>">
                <h2 class="column-title title-small"><?php
            if($this->session->userdata('nabcons_site_language')=='EN')
              {
                
                $title = $val['name_english'];
              }
              else{
                $title = $val['name_hindi'];
              }

         echo $title; ?></h2>
                
                <div class="row">
                 <?php
                  $this->db->where('category',$val['id']);
                 $isExists = $this->master_model->getRecords('nabcons_clients',array('is_delete'=>'no'));
                 foreach($isExists as $key => $value2) { ?>
                  
                  <div class="col-lg-2 col-md-4 col-sm-6">
                     
                  <a href="<?php echo $value2['url']; ?>" target="_blank" class="img-box">
                    <img src="<?php echo base_url(); ?>uploads/clients/<?php echo $value2['image']; ?>"  alt="img">
                      </a>
                    
                  </div>
                     
                  <?php } ?>
                   
                </div>

              </div> 
       
              <?php } } ?> </div>
             	 
              <div class="tab-pane animated fadeInRight latest-tab" id="tab_two">
                <div class="row justify-content-center" >
                <div class="col-lg-8 align-self-center  quote-area">
                  <div class="owl-carousel owl-theme testimonial-slide owl-dark  pt-0" id="testimonial-slide">

                  <?php  
                  if(!empty($testimonials)){ 
                     foreach($testimonials as $key => $value) {
                        if($value['status'] == 1){
                           if($this->session->userdata('nabcons_site_language')=='EN')
                            {
                              $title = $value['title'];
                              $description = $value['description'];
                              $person_name = $value['person_name'];
                              $designation = $value['designation'];
                              $company_addr = $value['company_addr'];
                              
                            }else {
                                $title = $value['title_hindi'];
                                $description = $value['description_hindi'];
                              $person_name = $value['pname_hindi'];
                              $designation = $value['designation_hindi'];
                              $company_addr = $value['company_addr_hindi'];
                            }
                    ?>   
                     <div class="item">
                        <div class="quote-item quote-square">
                           <span class="quote-text"><h3><?php echo $title; ?></h3>
                           <?php echo $description; ?></span>
                           <div class="quote-item-footer">
                              <img class="testimonial-thumb" src="<?php echo base_url().$value['image']?>" alt="testimonial">
                              <div class="quote-item-info">
                                 <p class="quote-author"> <?php echo $person_name; ?> <span> - <?php echo $designation; ?></span></p>
                                 <p><?php echo $company_addr; ?></p>
                              </div>
                           </div>
                        </div>
                        <!-- Quote item end-->
                     </div>
                     <!-- Item 4 end-->
                  <?php } } } ?>

                  <?php /*?>  <div class="item">
                        <div class="quote-item quote-square">
                           <span class="quote-text"><h3>Farm household survey under JICA data collection survey on agriculture sector in Northeast India</h3>
                           This is to certify that all works on the contract have been completed on 14th February 2015 in accordance with the terms of reference specified in the contract.</span>
                           <div class="quote-item-footer">
                              <img class="testimonial-thumb" src="images/2.jpg" alt="testimonial">
                              <div class="quote-item-info">
                                 <p class="quote-author"> Kenichi Shibuta <span>- Team Leader</span></p>
                                 <p>JICA Survey Team, For Data Collection Survey on Agriculture Sector in Northeast India</p>
                              </div>
                           </div>
                        </div>
                        <!-- Quote item end-->
                     </div>
                     <!-- Item 1 end-->
                     <div class="item">
                        <div class="quote-item quote-square">
                           <span class="quote-text"><h3>Third Party Monitoring of Projects under Special Plan Assistance projects (2011-12 to 2014-15) in Arunachal Pradesh</h3>
                           This is to certify that M/s NABCONS has successfully carried out the monitoring of the assigned 498 Projects (279 Projects for the Year 2011-12 & 2012-13 + 219 projects for the year 2013-14 & 2013-14) for under the aforesaid work with utmost professionalism and in a time bound manner.</span>
                           <div class="quote-item-footer">
                              <img class="testimonial-thumb" src="images/2.jpg" alt="testimonial">
                              <div class="quote-item-info">
                                 <p class="quote-author"> Mokir Eshi Ori <span>- Director </span></p>
                                 <p>Monitoring & Evaluation Division, Department of Finance, Planning & Investment Govt. of Arunachal Pradesh</p>
                              </div>
                           </div>
                        </div>
                        <!-- Quote item end-->
                     </div>
                     <!-- Item 2 end-->

                     <div class="item">

                        <div class="quote-item quote-square">
                           <span class="quote-text"><h3>Preparation of Pre-Feasibility Study Report for construction of 190 Rural Godowns in Assam</h3>
                           Model Plan and estimates of 600MT capacity have been incorporated. The document suits our requirement.</span>
                           <div class="quote-item-footer">
                              <img class="testimonial-thumb" src="images/2.jpg" alt="testimonial">
                              <div class="quote-item-info">
                                 <p class="quote-author"> Rupak Kumar Mazumdar <span> </span></p>
                                 <p>Registrar of Co-op: Societies Assam, Khanapara Guwahati-22</p>
                              </div>
                           </div>
                        </div>
                        <!-- Quote item end-->
                     </div>
                     <!-- Item 3 end-->

                     <div class="item">
                        <div class="quote-item quote-square">
                           <span class="quote-text"><h3>Preparation of DPR & Post DPR services for setting up of Temperature controlled Warehouse at Dharuhera, Hyderabad & Mumbai</h3>
                           NABCONS has satisfactorily completed the assignment as per the Terms of Reference in relation to TCW at Hyderabad which was commissioned on 11th March 2016.</span>
                           <div class="quote-item-footer">
                              <img class="testimonial-thumb" src="images/2.jpg" alt="testimonial">
                              <div class="quote-item-info">
                                 <p class="quote-author"> Rakesh R Chaudhary <span> </span></p>
                                 <p>Balmer Lawrie Logistics</p>
                              </div>
                           </div>
                        </div>
                        <!-- Quote item end-->
                     </div>
                     <!-- Item 4 end-->
                  <?php */ ?>
                     
                     
                  </div>
                  <!-- Testimonial carousel end-->
               </div>
               </div>
              </div>

            </div>
            <!-- End of Tab content -->
          </div>

      </div>
    </div>
      
    </div>
  </div>

