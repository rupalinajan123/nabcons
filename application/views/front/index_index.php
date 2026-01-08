      <div class="carousel slide carousel-fade" id="main-slide" data-ride="carousel">
         <!-- Indicators-->
         <ol class="carousel-indicators visible-lg visible-md">
             <?php if(!empty($banner)){ 
                   foreach($banner as $key => $value) { 
                     $x = $key-1;
                     ?>
            <li data-target="#main-slide" <?php if($x==0){ ?> class="active" <?php } ?>> data-slide-to="<?php echo $x; ?>"></li>
             
            <?php }} ?>
         </ol>
         <!-- Indicators end-->
         <!-- Carousel inner-->
         <div class="carousel-inner">
            <!-- Carousel item 7 end-->
           <?php  if(!empty($banner)){ 
                   foreach($banner as $key => $value) {
                      $img2 = isset($value['image_name'])&&$value['image_name']!=''?$value['image_name']:'';
                  $img = base_url().'/uploads/banner/'.$img2;
                    ?>
            <div class="carousel-item  <?php if($key==0){ ?>  active <?php } ?>" style="background-image:url(<?php echo $img; ?>);">
               <div class="container-fluid">
                  <div class="slider-content text-left">
                     <div class="col-md-8 contentbg">
                        <p class="slider-description lead"><?php 
                        if($this->session->userdata('nabcons_site_language')=='EN')
                        {

                           echo isset($value['title_english'])&&$value['title_english']!=''?$value['title_english']:''; 
                        }else {
                           echo isset($value['title_marathi'])&&$value['title_marathi']!=''?$value['title_marathi']:''; 
                        }


                           ?></p>
                        <div class="link-custom">
                           <a class="readmore" target="_blank"  href="<?php echo isset($value['link'])&&$value['link']!=''?$value['link']:'javascript:void(0)'; ?>">Case Study</a>
                        </div>
                     </div>
                     <!-- Col end-->
                  </div>
                  <!-- Slider content end-->
               </div>
               <!-- Container end-->
            </div>
            <?php } }  ?>
           
            
            <!-- Carousel item 1 end-->

           

         </div>
         <!-- Carousel inner end-->
         <!-- Controllers-->
            <a class="left carousel-control carousel-control-prev" href="#main-slide" data-slide="prev"><span><i class="fa fa-angle-left"></i></span></a>
         <a class="right carousel-control carousel-control-next" href="#main-slide" data-slide="next"><span><i class="fa fa-angle-right"></i></span></a>

         <div class="whats-new">
            <h3 class="title"><span>What's New</span></h3>
            <div class="whatsnew-slider">
            <?php  if(!empty($whtsnew)){ 
                   foreach($whtsnew as $key => $res) { ?>
               <div class="item">
                  <h6><?php   echo !empty($res['start_date'])&&$res['start_date']!=''?date('F d, Y',strtotime($res['start_date'])):''; ?></h6>
                    <h4>
                  <?php  if($this->session->userdata('nabcons_site_language')=='EN') { ?>
                <a href="<?php echo  $res['link_english']; ?>" target="_blank"><?php echo !empty($res['name_english'])&&$res['name_english']!=''?$res['name_english']:''; ?></a>
                  <?php }else{ ?>
                  <a href="<?php echo  $res['link_hindi']; ?>" target="_blank"><?php echo !empty($res['name_hindi'])&&$res['name_hindi']!=''?$res['name_hindi']:''; ?></a>

                  <?php } ?>
                  </h4>
               </div>
            <?php } } ?>
                
               
            </div>

            <div class="footer-social">
               <h5>Follow Us</h5>
              <ul>
                  <li><a href="https://facebook.com"><i class="fa fa-facebook"></i></a></li>
                  <li><a href="https://twitter.com/"><i class="fa fa-twitter"></i></a></li>
                  <li><a href="https://in.linkedin.com/"><i class="fa fa-linkedin"></i></a></li>
              </ul>
            </div>

         </div>

      </div>
      <!-- Carousel end-->

      <div class="about-pattern">
         <div class="container-fluid">
            <?php 
                      $about_nabcons_data = $this->master_model->getRecords('page_master',array('url_word'=>'about-nabcons'));

                        if (@$this->session->userdata('nabcons_site_language')=="EN") {
                           echo str_replace("#url#", base_url(), $about_nabcons_data[0]['desc_english']);

                         } else {echo str_replace("#url#", base_url(), $about_nabcons_data[0]['desc_hindi']);} 


                        ?>
            
            <!-- Main row end-->
         </div>
         <!-- Container 1 end-->
      </div>

      <!-- <div class="box-seat box-seat-full section-margin">
         <div class="inner-img" data-dsn-grid="moveUp">
               <img src="<?php echo base_url(); ?>assets/front/images/bg02.jpg" alt="">
         </div>
         <div class="pro-text">
            <h2> Mission and Vision of NABCONS </h2>
            <p>To emerge as the leading organization in providing consultacy and advisory services for facilitating development of agriculture and rural sector in india and developing world </p>
            <p>NABARD has led the evolution of the "Self Help Group (SHG) ï¿½ Bank convergence model" as a cost effective, sustainable mechanism for providing financial services to the unreached poor.</p>

            <div class="link-custom">
               <a class="readmore" href="#">Read More</a>
            </div>
         </div>
      </div> -->
      

     <section class="ts-services bg-pattern-2 Operations">
         <div class="container">
            <div class="row text-center">
               <div class="col-md-12">
                  <h2 class="section-title"> Sectors of Operations</h2>
               </div>
            </div>
            <!-- Title row end-->
            <div class="row m-0">
               <div class="col-lg-3 col-md-12 p-0">
                  <div class="ts-service-box">
                     <div class="ts-service-image-wrapper">
                        <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/services/service1.jpg" alt="Agriculture and Animal Husbandry">
                        <div class="view-details">
                           <a href="agriculture-and-allied-sector.php">Get Details</a>
                        </div>
                     </div>
                     <div class="ts-service-content">
                        <h3 class="service-title">Agriculture and Animal Husbandry</h3> 
                     </div>
                  </div>
                  <!-- Service1 end-->
               </div>
               <!-- Col 1 end-->
               <div class="col-lg-3 col-md-12 p-0">
                  <div class="ts-service-box">
                     <div class="ts-service-image-wrapper">
                        <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/services/service5.jpg" alt="International Business">
                        <div class="view-details">
                           <a href="#">Get Details</a>
                        </div>
                     </div>
                     <div class="ts-service-content">
                        <h3 class="service-title">International Business</h3>
                     </div>
                  </div>
                  <!-- Service5 end-->
               </div>
               <!-- Col 2 end-->

               <div class="col-lg-3 col-md-12 p-0">
                  <div class="ts-service-box">
                     <div class="ts-service-image-wrapper">
                        <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/services/service2.jpg" alt="Third Party Monitoring and Infrastructure">
                        <div class="view-details">
                           <a href="thirdparty.php">Get Details</a>
                        </div>
                     </div>
                     <div class="ts-service-content">
                        <h3 class="service-title">Third Party Monitoring and Infrastructure</h3>   
                     </div>
                  </div>
                  <!-- Service2 end-->
               </div>
               <!-- Col 2 end-->
            
               <div class="col-lg-3 col-md-12 p-0">
                  <div class="ts-service-box">
                     <div class="ts-service-image-wrapper">
                        <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/services/service6.jpg" alt="Skills for Livelihood">
                        <div class="view-details">
                           <a href="skills.php">Get Details</a>
                        </div>
                     </div>
                     <div class="ts-service-content">
                        <h3 class="service-title">Skills for Livelihood</h3>
                     </div>
                  </div>
                  <!-- Service4 end-->
               </div>
               <!-- Col 4 end-->

               <div class="col-lg-3 col-md-12 p-0">
                  <div class="ts-service-box">
                     <div class="ts-service-image-wrapper">
                        <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/services/service3.jpg" alt="Climate Change">
                        <div class="view-details">
                           <a href="climate-change.php">Get Details</a>
                        </div>
                     </div>
                     <div class="ts-service-content">
                        <h3 class="service-title">Climate Change</h3>            
                     </div>
                  </div> 
                  <!-- Service5 end-->
               </div>
               <!-- Col 5 end-->

               <div class="col-lg-3 col-md-12 p-0">
                  <div class="ts-service-box">
                     <div class="ts-service-image-wrapper">
                        <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/services/service7.jpg" alt="Banking &amp; Finance">
                        <div class="view-details">
                           <a href="banking-and-finance.php">Get Details</a>
                        </div>
                     </div>
                     <div class="ts-service-content">
                        <h3 class="service-title">Banking &amp; Finance</h3>            
                     </div>
                  </div> 
                  <!-- Service5 end-->
               </div>
               <!-- Col 5 end-->               
            
               <div class="col-lg-3 col-md-12 p-0">
                  <div class="ts-service-box">
                     <div class="ts-service-image-wrapper">
                        <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/services/service4.jpg" alt="Food Processing and Storage">
                        <div class="view-details">
                           <a href="food-processing.php">Get Details</a>
                        </div>
                     </div>
                     <div class="ts-service-content">
                        <h3 class="service-title">Food Processing and Storage</h3>
                     </div>
                  </div>
                  <!-- Service7 end-->
               </div>
               <!-- Col 7 end-->

               <div class="col-lg-3 col-md-12 p-0">
                  <div class="ts-service-box">
                     <div class="ts-service-image-wrapper">
                        <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/services/service8.jpg" alt="Socio-Economic Studies">
                        <div class="view-details">
                           <a href="socio-economics.php">Get Details</a>
                        </div>
                     </div>
                     <div class="ts-service-content">
                        <h3 class="service-title">Socio-Economic Studies</h3>
                     </div>
                  </div>
                  <!-- Service8 end-->
               </div>
               <!-- Col 8 end-->

               
            </div>
            <!-- Content Row 2 end-->
         </div>
         <!-- Container end-->
      </section>

      <section class="ts-features">
         <div class="">
         <div class="row text-center">
               <div class="col-md-12">
                  <h2 class="section-title">Area of Expertise</h2>
               </div>
            </div>
            <div class="feature-section">
               <div class="featureBox feature-box1">
                  <div class="ts-feature text-center">
                     <div class="ts-feature-info ts-bg1">
                        <div class="icon">
                           <img src="<?php echo base_url(); ?>assets/front/images/expert/icon1.png" alt="Monitoring and Evaluation">
                        </div>
                        <h3 class="ts-feature-title">Monitoring and Evaluation</h3>
                     </div>
                  </div>
                  <!-- feature 1 end-->
               </div>
               <!-- Col end-->
               <div class="featureBox feature-box1">
                  <div class="ts-feature text-center">
                     <div class="ts-feature-info ts-bg2">
                        <div class="icon">
                           <img src="<?php echo base_url(); ?>assets/front/images/expert/icon3.png" alt="Feasibility studies">
                        </div>
                        <h3 class="ts-feature-title">Feasibility studies</h3>
                     </div>
                  </div>
                  <!-- feature 2 end-->
               </div>
               <!-- Col end-->
               <div class="featureBox feature-box1">
                  <div class="ts-feature text-center">
                     <div class="ts-feature-info ts-bg3">
                        <div class="icon">
                           <img src="<?php echo base_url(); ?>assets/front/images/expert/icon3.png" alt="Banking Solutions">
                        </div>
                        <h3 class="ts-feature-title">Banking Solutions </h3>
                     </div>
                  </div>
                  <!-- feature 3 end-->
               </div>
               <!-- Col end-->
               <div class="featureBox feature-box1">
                  <div class="ts-feature text-center">
                     <div class="ts-feature-info ts-bg4">
                        <div class="icon">
                           <img src="<?php echo base_url(); ?>assets/front/images/expert/icon7.png" alt="Geo Informatics Services">
                        </div>
                        <h3 class="ts-feature-title">Geo Informatics Services</h3>
                     </div>
                  </div>
                  <!-- feature 3 end-->
               </div>
               <!-- Col end-->
               <div class="featureBox feature-box1">
                  <div class="ts-feature text-center">
                     <div class="ts-feature-info ts-bg5">
                        <div class="icon">
                           <img src="<?php echo base_url(); ?>assets/front/images/expert/icon5.png" alt="Project Management Consultancy">
                        </div>
                        <h3 class="ts-feature-title">Project Management Consultancy &amp; Advisory Services</h3>
                     </div>
                  </div>
                  <!-- feature 3 end-->
               </div>
               <!-- Col end-->
               <div class="featureBox feature-box1">
                  <div class="ts-feature text-center">
                     <div class="ts-feature-info ts-bg6">
                        <div class="icon">
                           <img src="<?php echo base_url(); ?>assets/front/images/expert/icon6.png" alt="Capacity Building">
                        </div>
                        <h3 class="ts-feature-title">Capacity Building</h3>
                     </div>
                  </div>
                  <!-- feature 3 end-->
               </div>
               <!-- Col end-->

               <div class="featureBox feature-box1">
                  <div class="ts-feature text-center">
                     <div class="ts-feature-info ts-bg7">
                        <div class="icon">
                           <img src="<?php echo base_url(); ?>assets/front/images/expert/icon4.png" alt="Diagnostic Studies">
                        </div>
                        <h3 class="ts-feature-title">Diagnostic Studies</h3>
                     </div>
                  </div>
                  <!-- feature 3 end-->
               </div>
               <!-- Col end-->

               <div class="featureBox feature-box1">
                  <div class="ts-feature text-center">
                     <div class="ts-feature-info ts-bg8">
                        <div class="icon">
                           <img src="<?php echo base_url(); ?>assets/front/images/expert/icon8.png" alt="">
                        </div>
                        <h3 class="ts-feature-title">Impact assessment</h3>
                     </div>
                  </div>
                  <!-- feature 3 end-->
               </div>
               <!-- Col end-->

               <div class="featureBox feature-box1">
                  <div class="ts-feature text-center">
                     <div class="ts-feature-info ts-bg9">
                        <div class="icon">
                           <img src="<?php echo base_url(); ?>assets/front/images/expert/icon9.png" alt="">
                        </div>
                        <h3 class="ts-feature-title">Detailed Project Report (DPR) services</h3>
                     </div>
                  </div>
                  <!-- feature 3 end-->
               </div>
               <!-- Col end-->

            </div>
            <!-- Row end-->
         </div>
         <!-- Container end-->
      </section>

       <section class="ts-featured-cases">
         <div class="container">
            <!-- <div class="section-title-vertical">
               <h2 class="section-title">Featured Cases</h2>
            </div> -->
            <!-- Title row end-->
            <div class="row">
               <div class="owl-carousel owl-theme featured-cases-slide" id="featured-cases-slide">
                  <div class="item">
                     <div class="featured-projects-content">
                     <div class="row">
                        <div class="features-slider-img col-md-5">
                           <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/pages/cmd.jpg" alt="">
                        </div>
                        <div class="col-md-7">
                           <h2 class="column-title"> Message from Chairman’s Desk <span>Dr. Govinda Rajulu Chintala</span></h2>
                           <h6 class="mb-3">Chairman, NABARD</h6>
                           <p class="intro-desc">NABCONS with its focus on ‘Wisdom Beyond Business’ has emerged as the leading consultancy organisation in its domain areas across the country. With its flourishing Business Operations, its name is considered in the top echelons of consultancy firms in the country. (Shortlisted for 'Top 10 Most Promising International Corporate Consultants 2019’ by Consultants Review Magazine)</p>
                           <p class="intro-desc">Its proud parentage of NABARD notwithstanding, NABONS had its share of trials and tribulations that, in fact, only matured it. It is an achievement of no small measure that NABCONS today is perceived as a premier consultancy organization in the country in its domain area; no less laudable is the ever growing diversity of its activities and expertise.</p>
                           <div class="link-custom">
                              <a class="readmore" href="#">Read More</a>
                           </div>
                        </div>
                        
                     </div>
                     </div>
                  </div>
                  
                  <!-- Item 1 end-->
                  <div class="item">
                     <div class="featured-projects-content">
                     <div class="row">
                        <div class="features-slider-img col-md-5">
                           <img src="<?php echo base_url(); ?>assets/front/images/pages/managing-director.jpg" class="img-fluid" alt="">
                        </div>
                        <div class="col-md-7">
                           <h2 class="column-title"> Message from MD’s Desk <span>Shri K Venkateswara Rao</span></h2>
                           <h6 class="mb-3">Managing Director, NABCONS</h6>
                           <p class="intro-desc">It is a matter of great satisfaction that over the years NABCONS, has grown into a premier organization delivering advisory services in Agriculture and Allied Sectors across the country. </p>
                           <p class="intro-desc">NABCONS in its rich 17 years of experience has handled over 2200 assignments covering gamut of sectors viz. Agriculture, Food Processing, Skills for livelihood, Socio-economic studies, Animal husbandry, Climate change, Natural Resource Management, etc. A highly dedicated and committed team comprising of domain experts from diversified sectors ensures quality delivery of assignments in these sectors.</p>
                           <div class="link-custom">
                              <a class="readmore" href="#">Read More</a>
                           </div>
                        </div>
                        
                     </div>
                     </div>
                  </div>
                  <!-- Item 2 end-->
                 
               </div>
               <!-- Featured Projects slider end-->
            </div>
            <!-- Content row end-->
         </div>
         <!-- Container end-->
      </section>
      <!-- Featured projects end-->

      

      <section class="quote-area bg-overlay overlay-color" id="quote-area">
         <div class="container">
            <div class="row">
              
               <div class="col-lg-12 align-self-center">
                  <div class="owl-carousel owl-theme testimonial-slide owl-dark" id="testimonial-slide">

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
               <!-- Col end-->
            </div>
            <!-- Content row end-->
         </div>
         <!-- Container end-->
      </section>
      <!-- Quote area end-->

      <section class="clients-area" id="clients-area">
         <div class="container">
            <div class="row">
               <div class="col-sm-12 owl-carousel owl-theme text-center partners" id="partners-carousel">
                  <figure class="item partner-logo">
                     <a href="#">
                        <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/clients/client1.png" alt="">
                     </a>
                  </figure>
                  <figure class="item partner-logo">
                     <a href="#">
                        <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/clients/client2.png" alt="">
                     </a>
                  </figure>
                  
                  <figure class="item partner-logo">
                     <a href="#">
                        <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/clients/client4.png" alt="">
                     </a>
                  </figure>
                  <figure class="item partner-logo">
                     <a href="#">
                        <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/clients/client5.png" alt="">
                     </a>
                  </figure>
                  <figure class="item partner-logo last">
                     <a href="#">
                        <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/clients/client6.png" alt="">
                     </a>
                  </figure>
                  <figure class="item partner-logo last">
                     <a href="#">
                        <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/clients/client7.png" alt="">
                     </a>
                  </figure>
               </div>
               <!-- Owl carousel end-->
            </div>
            <!-- Content row end-->
         </div>
         <!-- Container end-->
      </section>
      <!-- Partners end-->

      <section class="ts-facts-area" id="ts-facts-area">
         <div class="container-fluid">
            <div class="row">              
               <div class="col-md-12 text-center">
                 
                  <div class="row facts-wrapper text-center">
                     <div class="col-md-2">
                        <div class="ts-facts"><span class="facts-icon"><img src="<?php echo base_url(); ?>assets/front/images/counter/ico1.png" alt="img"></span>
                           <div class="ts-facts-content">
                              <h4 class="ts-facts-num"><span class="counterUp">17</span></h4>
                              <p class="facts-desc"> Years of Experiance</p>
                           </div>
                        </div>
                        <!-- Facts end-->
                     </div>
                     <!-- Col 1 end-->
                     <div class="col-md-2">
                        <div class="ts-facts"><span class="facts-icon"><img src="<?php echo base_url(); ?>assets/front/images/counter/ico2.png" alt="img"></span>
                           <div class="ts-facts-content">
                              <h4 class="ts-facts-num"><span class="counterUp">2500</span>+</h4>
                              <p class="facts-desc">Assignment to the Credit</p>
                           </div>
                        </div>
                        <!-- Facts end-->
                     </div>
                     <!-- Col 1 end--> 

                     <div class="col-md-2">
                        <div class="ts-facts facts-col"><span class="facts-icon"><img src="<?php echo base_url(); ?>assets/front/images/counter/ico3.png" alt="img"></span>
                           <div class="ts-facts-content">
                              <h4 class="ts-facts-num"><span class="counterUp">31</span></h4>
                              <p class="facts-desc">Offices in all State Capital</p>
                           </div>
                        </div>
                        <!-- Facts end-->
                     </div>
                     <!-- Col 1 end-->
                     <div class="col-md-2">
                        <div class="ts-facts"><span class="facts-icon"><img src="<?php echo base_url(); ?>assets/front/images/counter/ico4.png" alt="img"></span>
                           <div class="ts-facts-content">
                              <h4 class="ts-facts-num"><span class="counterUp">421</span></h4>
                              <p class="facts-desc">District Offices of NABARD</p>
                           </div>
                        </div>
                        <!-- Facts end-->
                     </div>
                     <!-- Col 1 end-->

                     <div class="col-md-2">
                        <div class="ts-facts facts-col"><span class="facts-icon"><img src="<?php echo base_url(); ?>assets/front/images/counter/ico5.png" alt="img"></span>
                           <div class="ts-facts-content">
                              <h4 class="ts-facts-num"><span class="counterUp">400 </span>+</h4>
                              <p class="facts-desc">Clients Globally</p>
                           </div>
                        </div>
                        <!-- Facts end-->
                     </div>
                     <!-- Col 1 end-->
                     <div class="col-md-2">
                        <div class="ts-facts"><span class="facts-icon"><img src="<?php echo base_url(); ?>assets/front/images/counter/ico6.png" alt="img"></span>
                           <div class="ts-facts-content">
                              <h4 class="ts-facts-num"><span class="counterUp">1,00,000</span>+</h4>
                              <p class="facts-desc">Samples Covered in Single Survey</p>
                           </div>
                        </div>
                        <!-- Facts end-->
                     </div>

                  </div>
                  <!-- Row End -->
               </div>
               <!-- Content Row 2 end-->
            </div>
            <!-- Col end-->
         </div>
         <!-- Container end-->
      </section>

      <section class="news" id="news">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <h2 class="column-title title-small"><span>News Events and Blogs</span> Blogs</h2>
               </div>
            </div>
            <div class="row">
            <div class="news-slider owl-carousel owl-theme">
               <!-- Col big news end-->
                  <?php  if(!empty($blog)){ 
                   foreach($blog as $key => $value) {
                      $img2 = isset($value['image_name'])&&$value['image_name']!=''?$value['image_name']:'';
                  $img = base_url().'/uploads/blog/'.$img2; 
                    $e_date =  isset(
                                 $value['blog_date'])&&
                                 $value['blog_date']!='0000-00-00'?date('d',strtotime($value['blog_date'])):''; 
                                     
                                 $emonth  =  isset(
                                 $value['blog_date'])&&
                                 $value['blog_date']!='0000-00-00'?date('F',strtotime($value['blog_date'])):''; 
                  ?>
                  <div class="item">
                     <div class="news-img">
                        <img src="<?php echo $img; ?>" alt="">
                        <span class="post-item-date"><i><?php echo $e_date; ?></i> <?php echo  date('M',strtotime($value['blog_date'])); ?></span>
                     </div>
                     <div class="latest-post">
                        <div class="post-body">
                           <h4 class="post-title">
                           <a href="<?php echo base_url(); ?>blog/details/<?php echo $value['id'];?>">
                              <?php 

                              if($this->session->userdata('nabcons_site_language')=='EN'){
                              echo isset($value['name_english'])&&$value['name_english']!=''?$value['name_english']:'';
                              }else{
                                    echo isset($value['name_hindi'])&&$value['name_hindi']!=''?$value['name_hindi']:'';
                              }

                               ?>
                                 
                              </a></h4>
                           <div class="post-text">
                              <p><?php 

                              if($this->session->userdata('nabcons_site_language')=='EN'){
                              echo isset($value['description_english'])&&$value['description_english']!=''?cut_str(strip_tags($value['description_english']),254):'';
                              }else{
                                  echo isset($value['description_hindi'])&&$value['description_hindi']!=''?cut_str(strip_tags($value['description_hindi']),800):'';
                              }

                               ?> </p>
                              <div class="text-left"><a href="<?php echo base_url(); ?>blog/details/<?php echo $value['id'];?>">Read More <i class="fa fa-long-arrow-right"> </i></a></div>
                           </div>
                        </div>
                     </div>
                     <!-- Latest post end-->
                  </div>
                  <!-- Col end-->
                  <?php } } ?>
                   
                  <!-- Col end-->
                  
               <!-- Col small news end-->
            </div>
            <!-- Content row end-->
            </div>
         </div>
         <!-- Container end-->
      </section>
      <!-- News end-->

      

   
      <div class="back-to-top affix" id="back-to-top" data-spy="affix" data-offset-top="10">
         <button class="btn btn-primary" title="Back to Top"><i class="fa fa-angle-double-up"></i>
            <!-- icon end-->
         </button>
         <!-- button end-->
      </div>
      <!-- End Back to Top-->
