<style>
  /* Make carousel full overlay */
  .carousel-item {
    position: relative;
    overflow: hidden;
  }

  /* Force image/video to fill banner area */
  .carousel-item img,
  .carousel-item video {
    width: 100%;
    height: 676px;
    /* Set your desired banner height */
    object-fit: cover;
  }

  /* Overlay text inside banner */
  .slider-content {
    position: absolute;
    top: 50%;
    left: 10%;
    transform: translateY(-50%);
    z-index: 10;
    color: #fff;
  }

  .contentbg {
    background: rgba(0, 0, 0, 0.5);
    padding: 20px;
    border-radius: 8px;
  }

  /* Make sure carousel is positioned correctly */
  #main-slide {
    position: relative;
    overflow: hidden;
  }

  /* Ensure video or image never hides controls */
  #main-slide video,
  #main-slide img {
    display: block;
    width: 100%;
    height: 676px;
    z-index: 1;
  }

  /* Controls on top of everything */
  .carousel-control-prev,
  .carousel-control-next {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 50px;
    height: 50px;
    background: rgba(0, 0, 0, 0.4);
    color: #fff;
    border-radius: 50%;
    z-index: 9999;
    display: flex;
    justify-content: center;
    align-items: center;
    /* Remove the transition from here */
    /* transition: background 0.3s ease; */
  }

  .carousel-control-prev:hover,
  .carousel-control-next:hover {
    background: rgba(0, 0, 0, 0.6);
  }

  /* Position left/right properly */
  .carousel-control-prev {
    left: 20px;
  }

  .carousel-control-next {
    right: 20px;
  }

  /* Fix icon visibility */
  .carousel-control-prev i,
  .carousel-control-next i {
    font-size: 24px;
    color: #fff;
    z-index: 10000;
    pointer-events: none;
  }
</style>

<!-- <div class="carousel slide carousel-fade" id="main-slide" data-ride="carousel"> -->
<div id="main-slide" class="carousel slide carousel-fade" data-ride="carousel" data-interval="false">


  <!-- Indicators -->
  <ol class="carousel-indicators visible-lg visible-md">
    <?php if (!empty($banner))
    {
      foreach ($banner as $key => $value)
      { ?>
        <li data-target="#main-slide" data-slide-to="<?php echo $key; ?>" class="<?php echo ($key == 0) ? 'active' : ''; ?>"></li>
    <?php }
    } ?>
  </ol>

  <!-- Carousel inner -->
  <div class="carousel-inner">
    <?php if (!empty($banner))
    {
      foreach ($banner as $key => $value)
      {

        $media_name = !empty($value['image_name']) ? $value['image_name'] : '';
        $media_url  = base_url() . 'uploads/banner/' . $media_name;
        $media_type = !empty($value['media_type']) ? $value['media_type'] : 'image';
    ?>
        <div class="carousel-item <?php echo ($key == 0) ? 'active' : ''; ?>" data-media-type="<?php echo $media_type; ?>">

          <?php if ($media_type == 'video')
          { ?>
            <video autoplay muted playsinline class="w-100">
              <source src="<?php echo $media_url; ?>" type="video/mp4">
              Your browser does not support the video tag.
            </video>
          <?php }
          else
          { ?>
            <img src="<?php echo $media_url; ?>" class="d-block w-100" alt="banner">
          <?php } ?>

          <!-- Text overlay -->
          <div class="slider-content text-left">
            <div class="col-md-8 contentbg">
              <p class="slider-description lead">
                <?php
                if ($this->session->userdata('nabcons_site_language') == 'EN')
                {
                  echo !empty($value['title_english']) ? $value['title_english'] : '';
                }
                else
                {
                  echo !empty($value['title_marathi']) ? $value['title_marathi'] : '';
                }
                ?>
              </p>
            </div>
          </div>
        </div>
    <?php }
    } ?>
  </div>

  <!-- Controls -->
  <a class="carousel-control-prev" href="#main-slide" role="button" data-slide="prev">
    <span><i class="fa fa-angle-left fa-2x text-white"></i></span>
  </a>
  <a class="carousel-control-next" href="#main-slide" role="button" data-slide="next">
    <span><i class="fa fa-angle-right fa-2x text-white"></i></span>
  </a>
</div>

<!-- Carousel end-->

<!-- News Updates ----------------------->
<div class="news_ticker">
  <div class="container-fluid">
    <div class="ticker1 modern-ticker mt-round">
      <div class="mt-body">
        <div class="mt-news">

          <ul>
            <?php if (!empty($arr_data))
            {
              foreach ($arr_data as $key => $value)
              { ?>
                <li><a href="<?php echo base_url(); ?>uploads/tender/<?php echo $value['document']; ?>" target="_blank">
                    <?php
                    if ($this->session->userdata('nabcons_site_language') == 'EN')
                    {

                      echo isset(
                        $value['name_english']
                      ) &&
                        $value['name_english'] != '' ? $value['name_english'] : '';
                    }
                    else
                    {
                      echo isset(
                        $value['name_hindi']
                      ) &&
                        $value['name_hindi'] != '' ? $value['name_hindi'] : '';
                    }
                    ?>
                  </a></li>
            <?php
              }
            }
            ?>
            <!--<li><a href="javascript:void(0);">VC Link details for Pre-Bid Meeting- Integrated Terminal Yard, Peapully, Nandyal, Andhra Pradesh.</a></li>
                                  <li><a href="javascript:void(0);">RFP for Development, Operation and Maintenance of the Terminal Market Yard at Peapully, Nandyal, Andhra Pradesh.</a></li>-->
          </ul>
        </div>
        <div class="mt-controls">
          <div class="mt-prev"></div>
          <div class="mt-play mt-pause"></div>
          <div class="mt-next"></div>
        </div>
      </div>
    </div>
    <!-- /.ticker1 [news_ticker] -->
  </div>
  <!-- /.container [news_ticker] -->
</div>


<div class="about-pattern p-0 pt-1">
  <div class="">

    <div class="about-vectorImg py-5 my-5">
      <img src="<?php echo base_url(); ?>assets/front/images/ABOUT NABCONS website page (1).jpg" alt="img">
    </div>

  </div>

</div>




<section class="ts-services bg-pattern-2 Operations">
  <div class="container">
    <div class="row text-center">
      <div class="col-md-12">
        <h2 class="section-title">
          <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
          { ?>
            Domains
          <?php }
          else
          { ?>
            कार्यक्षेत्र
          <?php } ?>
        </h2>
      </div>
    </div>
    <!-- Title row end-->
    <div class="row m-0 justify-content-center">
      <div class="custom-col-5 px-2 mb-3">
        <div class="ts-service-box">
          <div class="ts-service-image-wrapper">
            <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/services/Agriculture-Allied-Sectors.jpg" alt="Agriculture and Animal Husbandry">
            <div class="view-details">
              <a href="<?php echo base_url(''); ?>information/details/agriculture-and-animal-husbandry">
                <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
                { ?>
                  Get Details
                <?php }
                else
                { ?>
                  विवरण
                <?php } ?>
              </a>
            </div>
          </div>
          <div class="ts-service-content">
            <h3 class="service-title">
              <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
              { ?>
                <!-- Agriculture and Allied Sectors -->
                Agri, Livestock and Fisheries Solutions
              <?php }
              else
              { ?>
                कृषि और संबद्ध क्षेत्र
              <?php } ?>
            </h3>
          </div>
        </div>
        <!-- Service1 end-->
      </div>

      <div class="custom-col-5 px-2 mb-3">
        <div class="ts-service-box">
          <div class="ts-service-image-wrapper">
            <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/services/Food-Processing-Storage.jpg" alt="Food Processing and Storage">
            <div class="view-details">
              <a href="<?php echo base_url(''); ?>information/details/food-processing-and-storage">
                <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
                { ?>
                  Get Details
                <?php }
                else
                { ?>
                  विवरण
                <?php } ?>
              </a>
            </div>
          </div>
          <div class="ts-service-content">
            <h3 class="service-title">
              <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
              { ?>
                Food Processing and Storage
              <?php }
              else
              { ?>
                खाद्य प्रसंस्करण और भंडारण
              <?php } ?>
            </h3>
          </div>
        </div>
        <!-- Service7 end-->
      </div>
      <!-- Col 7 end-->


      <div class="custom-col-5 px-2 mb-3">
        <div class="ts-service-box">
          <div class="ts-service-image-wrapper">
            <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/services/Third-Party-Monitoring-Infrastructure.jpg" alt="Third Party Monitoring and Infrastructure">
            <div class="view-details">
              <a href="<?php echo base_url(''); ?>information/details/third-party-monitoring">
                <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
                { ?>
                  Get Details
                <?php }
                else
                { ?>
                  विवरण
                <?php } ?>
              </a>
            </div>
          </div>
          <div class="ts-service-content">
            <h3 class="service-title">
              <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
              { ?>
                Third Party Monitoring and Infrastructure
              <?php }
              else
              { ?>
                थर्ड पार्टी मॉनिटरिंग एंड इंफ्रास्ट्रक्चर
              <?php } ?>
            </h3>
          </div>
        </div>
        <!-- Service2 end-->
      </div>
      <!-- Col 2 end-->


      <div class="custom-col-5 px-2 mb-3">
        <div class="ts-service-box">
          <div class="ts-service-image-wrapper">
            <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/services/Banking-Finance.jpg" alt="Banking &amp; Finance">
            <div class="view-details">
              <a href="<?php echo base_url(''); ?>information/details/banking-and-finance">
                <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
                { ?>
                  Get Details
                <?php }
                else
                { ?>
                  विवरण
                <?php } ?>
              </a>
            </div>
          </div>
          <div class="ts-service-content">
            <h3 class="service-title">
              <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
              { ?>
                Banking &amp; Finance
              <?php }
              else
              { ?>
                बैंकिंग और वित्त
              <?php } ?>
            </h3>
          </div>
        </div>
        <!-- Service5 end-->
      </div>
      <!-- Col 5 end-->



      <div class="custom-col-5 px-2 mb-3">
        <div class="ts-service-box">
          <div class="ts-service-image-wrapper">
            <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/services/service8.jpg" alt="Socio-Economic Studies">
            <div class="view-details">
              <a href="<?php echo base_url(''); ?>information/details/socio-economic">
                <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
                { ?>
                  Get Details
                <?php }
                else
                { ?>
                  विवरण
                <?php } ?>
              </a>
            </div>
          </div>
          <div class="ts-service-content">
            <h3 class="service-title">
              <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
              { ?>
                Socio-Economic Studies
              <?php }
              else
              { ?>
                सामाजिक-आर्थिक
              <?php } ?>
            </h3>
          </div>
        </div>
        <!-- Service8 end-->
      </div>
      <!-- Col 8 end-->


      <div class="custom-col-5 px-2 mb-3">
        <div class="ts-service-box">
          <div class="ts-service-image-wrapper">
            <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/services/Global business solutions.jpg" alt="Climate Change">
            <div class="view-details">
              <a href="<?php echo base_url(''); ?>information/details/climate-change">
                <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
                { ?>
                  Get Details
                <?php }
                else
                { ?>
                  विवरण
                <?php } ?>
              </a>
            </div>
          </div>
          <div class="ts-service-content">
            <h3 class="service-title">
              <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
              { ?>
                Global Business Solutions
              <?php }
              else
              { ?>
                जलवायु परिवर्तन
              <?php } ?>
            </h3>
          </div>
        </div>
        <!-- Service5 end-->
      </div>
      <!-- Col 5 end-->

      <div class="custom-col-5 px-2 mb-3">
        <div class="ts-service-box">
          <div class="ts-service-image-wrapper">
            <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/services/International-Business-Climate-Change.jpg" alt="Climate Change">
            <div class="view-details">
              <a href="<?php echo base_url(''); ?>information/details/climate-change">
                <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
                { ?>
                  Get Details
                <?php }
                else
                { ?>
                  विवरण
                <?php } ?>
              </a>
            </div>
          </div>
          <div class="ts-service-content">
            <h3 class="service-title">
              <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
              { ?>
                Climate Solutions
              <?php }
              else
              { ?>
                जलवायु परिवर्तन
              <?php } ?>
            </h3>
          </div>
        </div>
        <!-- Service5 end-->
      </div>
      <!-- Col 5 end-->

      <div class="custom-col-5 px-2 mb-3">
        <div class="ts-service-box">
          <div class="ts-service-image-wrapper">
            <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/services/service6.jpg" alt="Skills for Livelihood">
            <div class="view-details">
              <a href="<?php echo base_url(''); ?>information/details/skills-for-livelihood">
                <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
                { ?>
                  Get Details
                <?php }
                else
                { ?>
                  विवरण
                <?php } ?>
              </a>
            </div>
          </div>
          <div class="ts-service-content">
            <h3 class="service-title">
              <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
              { ?>
                Livelihood and Skill Development
              <?php }
              else
              { ?>
                आजीविका के लिए कौशल
              <?php } ?>
            </h3>
          </div>
        </div>
        <!-- Service4 end-->
      </div>
      <!-- Col 4 end-->

      <!-- Col 1 end-->
      <div class="custom-col-5 px-2 mb-3">
        <div class="ts-service-box">
          <div class="ts-service-image-wrapper">
            <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/services/IT-Consultancy.jpg" alt="IT Consultancy">
            <div class="view-details">
              <a href="<?php echo base_url(''); ?>information/details/it-consultancy">
                <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
                { ?>
                  Get Details
                <?php }
                else
                { ?>
                  विवरण
                <?php } ?>
              </a>
            </div>
          </div>
          <div class="ts-service-content">
            <h3 class="service-title">
              <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
              { ?>
                Digital Soution and IT Consultancy
              <?php }
              else
              { ?>
                आईटी कंसल्टेंसी
              <?php } ?>
            </h3>
          </div>
        </div>
        <!-- Service5 end-->
      </div>


      <!-- Col 1 end-->
      <div class="custom-col-5 px-2 mb-3">
        <div class="ts-service-box">
          <div class="ts-service-image-wrapper">
            <img class="img-fluid" src="<?php echo base_url(); ?>assets/front/images/services/Water-Resources-Civil-Engineering.jpg" alt="IT Consultancy">
            <div class="view-details">
              <a href="<?php echo base_url(''); ?>information/details/water-resource-civil-engineering">
                <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
                { ?>
                  Get Details
                <?php }
                else
                { ?>
                  विवरण
                <?php } ?>
              </a>
            </div>
          </div>
          <div class="ts-service-content">
            <h3 class="service-title">
              <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
              { ?>
                Infrastructure Development and Natural Resources Management
              <?php }
              else
              { ?>
                जल संसाधन और सिविल इंजीनियरिंग वर्टिकल
              <?php } ?>
            </h3>
          </div>
        </div>
        <!-- Service5 end-->
      </div>

      <!-- Col 2 end-->
    </div>
    <!-- Content Row 2 end-->
  </div>
  <!-- Container end-->
</section>

<section class="ts-features">
  <div class="">
    <div class="row text-center">
      <div class="col-md-12">
        <h2 class="section-title">
          <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
          { ?>
            Area of Expertise
          <?php }
          else
          { ?>
            विशेषज्ञता का क्षेत्र
          <?php } ?>
        </h2>
      </div>
    </div>
    <div class="feature-section">
      <div class="row">
        <div class="col-md-12 d-flex justify-content-center">
          <div class="featureBox feature-box1 ts-bg1">
            <div class="ts-feature text-center">
              <div class="ts-feature-info">
                <div class="icon">
                  <img src="<?php echo base_url(); ?>assets/front/images/expert/Icons/1.png" alt="Project Management Consultancy">
                </div>
                <h3 class="ts-feature-title">
                  <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
                  { ?>
                    Project Management Consultancy
                  <?php }
                  else
                  { ?>
                    परियोजना प्रबंधन परामर्श
                  <?php } ?>
                </h3>
              </div>
            </div>
            <!-- feature 1 end-->
          </div>
          <!-- Col end-->
          <div class="featureBox feature-box1 ts-bg2">
            <div class="ts-feature text-center">
              <div class="ts-feature-info">
                <div class="icon">
                  <img src="<?php echo base_url(); ?>assets/front/images/expert/Icons/2.png" alt="Agritech Advisory Services">
                </div>
                <h3 class="ts-feature-title">
                  <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
                  { ?>
                    Agritech Advisory Services
                  <?php }
                  else
                  { ?>
                    एग्रीटेक सलाहकार सेवाएं
                  <?php } ?>
                </h3>
              </div>
            </div>
            <!-- feature 2 end-->
          </div>
          <!-- Col end-->
          <div class="featureBox feature-box1 ts-bg3">
            <div class="ts-feature text-center">
              <div class="ts-feature-info">
                <div class="icon">
                  <img src="<?php echo base_url(); ?>assets/front/images/expert/Icons/3.png" alt="Technical/Knowledge Support Agency">
                </div>
                <h3 class="ts-feature-title">
                  <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
                  { ?>
                    Technical/Knowledge Support Agency
                  <?php }
                  else
                  { ?>
                    तकनीकी ज्ञान सहायता एजेंसी
                  <?php } ?>
                </h3>
              </div>
            </div>
            <!-- feature 3 end-->
          </div>
          <!-- Col end-->
          <div class="featureBox feature-box1 ts-bg4">
            <div class="ts-feature text-center">
              <div class="ts-feature-info">
                <div class="icon">
                  <img src="<?php echo base_url(); ?>assets/front/images/expert/Icons/4.png" alt="Water Information Management System">
                </div>
                <h3 class="ts-feature-title">
                  <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
                  { ?>
                    Water Information Management System
                  <?php }
                  else
                  { ?>
                    जल सूचना प्रबंधन प्रणाली
                  <?php } ?>
                </h3>
              </div>
            </div>
            <!-- feature 3 end-->
          </div>
          <!-- Col end-->
          <div class="featureBox feature-box1 ts-bg5">
            <div class="ts-feature text-center">
              <div class="ts-feature-info">
                <div class="icon">
                  <img src="<?php echo base_url(); ?>assets/front/images/expert/Icons/5.png" alt="End to end services in Animal Husbandry/Fisheries">
                </div>
                <h3 class="ts-feature-title">
                  <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
                  { ?>
                    End to end services in Animal Husbandry/Fisheries
                  <?php }
                  else
                  { ?>
                    पशुपालन / मत्स्य पालन में सेवाओं की समाप्ति
                  <?php } ?>
                </h3>
              </div>
            </div>
            <!-- feature 3 end-->
          </div>
          <!-- Col end-->
        </div>
      </div>
      <div class="row">
        <div class="col-md-12 d-flex justify-content-center">
          <div class="featureBox feature-box1 ts-bg6">
            <div class="ts-feature text-center">
              <div class="ts-feature-info">
                <div class="icon">
                  <img src="<?php echo base_url(); ?>assets/front/images/expert/Icons/6.png" alt="Value Chain Management">
                </div>
                <h3 class="ts-feature-title">
                  <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
                  { ?>
                    Value Chain Management
                  <?php }
                  else
                  { ?>
                    मूल्य श्रृंखला प्रबंधन
                  <?php } ?>
                </h3>
              </div>
            </div>
            <!-- feature 3 end-->
          </div>
          <!-- Col end-->

          <div class="featureBox feature-box1 ts-bg7">
            <div class="ts-feature text-center">
              <div class="ts-feature-info">
                <div class="icon">
                  <img src="<?php echo base_url(); ?>assets/front/images/expert/Icons/7.png" alt="Monitoring and Evaluation">
                </div>
                <h3 class="ts-feature-title">
                  <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
                  { ?>
                    Monitoring and Evaluation
                  <?php }
                  else
                  { ?>
                    जाचना और परखना
                  <?php } ?>
                </h3>
              </div>
            </div>
            <!-- feature 3 end-->
          </div>
          <!-- Col end-->

          <div class="featureBox feature-box1 ts-bg8">
            <div class="ts-feature text-center">
              <div class="ts-feature-info">
                <div class="icon">
                  <img src="<?php echo base_url(); ?>assets/front/images/expert/Icons/8.png" alt="Preparation of Banking Policies">
                </div>
                <h3 class="ts-feature-title">
                  <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
                  { ?>
                    Preparation of Banking Policies
                  <?php }
                  else
                  { ?>
                    बैंकिंग नीतियों की तैयारी
                  <?php } ?>
                </h3>
              </div>
            </div>
            <!-- feature 3 end-->
          </div>
          <!-- Col end-->

          <div class="featureBox feature-box1 ts-bg9">
            <div class="ts-feature text-center">
              <div class="ts-feature-info">
                <div class="icon">
                  <img src="<?php echo base_url(); ?>assets/front/images/expert/Icons/9.png" alt="">
                </div>
                <h3 class="ts-feature-title">
                  <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
                  { ?>
                    Detailed Project Report (DPR) services
                  <?php }
                  else
                  { ?>
                    विस्तृत परियोजना रिपोर्ट (डीपीआर) सेवाएं
                  <?php } ?>
                </h3>
              </div>
            </div>
            <!-- feature 3 end-->
          </div>
          <!-- Col end-->
          <div class="featureBox feature-box1 ts-bg2">
            <div class="ts-feature text-center">
              <div class="ts-feature-info">
                <div class="icon">
                  <img src="<?php echo base_url(); ?>assets/front/images/expert/Icons/10.png" alt="CSR Advisory Services">
                </div>
                <h3 class="ts-feature-title">
                  <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
                  { ?>
                    CSR Advisory Services
                  <?php }
                  else
                  { ?>
                    सीएसआर सलाहकार सेवाएं
                  <?php } ?>
                </h3>
              </div>
            </div>
            <!-- feature 2 end-->
          </div>
          <!-- Col end-->
        </div>
      </div>
    </div>
    <!-- Row end-->
  </div>
  <!-- Container end-->
</section>

<section class="ts-featured-cases">
  <div class="container-fluid">
    <!-- <div class="section-title-vertical">
               <h2 class="section-title">Featured Cases</h2>
            </div> -->
    <!-- Title row end-->
    <div class="row">
      <div class="owl-carousel owl-theme featured-cases-slide" id="featured-cases-slide">

        <div class="item">
          <div class="featured-projects-content">
            <div class="row">

              <?php
              if (@$this->session->userdata('nabcons_site_language') == "EN")
              {
                echo str_replace("#url#", base_url(), $chairman_desk[0]['desc_english']);
              }
              else
              {
                echo str_replace("#url#", base_url(), $chairman_desk[0]['desc_hindi']);
              }  ?>
            </div>
          </div>
        </div>
        <!-- Item 1 end-->

        <div class="item">
          <div class="featured-projects-content">
            <div class="row">
              <?php
              if (@$this->session->userdata('nabcons_site_language') == "EN")
              {
                echo str_replace("#url#", base_url(), $md_desk[0]['desc_english']);
              }
              else
              {
                echo str_replace("#url#", base_url(), $md_desk[0]['desc_hindi']);
              }  ?>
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

<section xclass="quote-area bg-overlay overlay-color" id="quote-area">
  <div class="">

    <?php if (!empty($growthstory_data))
    { ?>
      <div class="timeline">
        <div class="row text-center">
          <div class="col-md-12">
            <h2 class="section-title">OUR GROWTH STORY</h2>
          </div>
        </div>
        <!-- <h4 class="drkgrn">OUR GROWTH STORY</h4> -->

        <!--<h2 class="title">Our Growth Story</h2>-->
        <div class="container-fluid">


          <div class="img-box">
            <img class="img-fluid" src="<?php echo base_url(); ?>uploads/growthstory/Timeline of NABCONS.jpg" alt="image">
          </div>
        </div>
      </div>
    <?php } ?>

  </div>
</section>


<section class="home-tender">
  <div class="container">
    <ul class="nav nav-pills" id="pills-tab" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" data-toggle="pill" data-target="#tenders">Tenders</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" data-toggle="pill" data-target="#circulars">Circulars</button>
      </li>
    </ul>


    <div class="tab-content" id="pills-tabContent">
      <div class="tab-pane fade show active" id="tenders">
        <div class="tender-slider owl-carousel owl-theme" id="tender-slider">
          <?php if (!empty($arr_data))
          {
            foreach ($arr_data as $key => $value)
            {
              $r_date =  isset(
                $value['start_date']
              ) &&
                $value['start_date'] != '0000-00-00' ? date('d F Y', strtotime($value['start_date'])) : '';
              $e_date =  isset(
                $value['end_date']
              ) &&
                $value['end_date'] != '0000-00-00' ? date('d F Y', strtotime($value['end_date'])) : '';

          ?>

              <div class="tender-item">
                <h5>
                  <?php
                  if ($this->session->userdata('nabcons_site_language') == 'EN')
                  {

                    echo isset(
                      $value['name_english']
                    ) &&
                      $value['name_english'] != '' ? $value['name_english'] : '';
                  }
                  else
                  {
                    echo isset(
                      $value['name_hindi']
                    ) &&
                      $value['name_hindi'] != '' ? $value['name_hindi'] : '';
                  }

                  ?>
                </h5>
                <div class="ft-tender">
                  <a href="<?php echo base_url(); ?>uploads/tender/<?php echo $value['document']; ?>" target="_blank" class="ic"><i class="fa fa-file-pdf-o"></i></a>
                  <div class="data">
                    <h6><span>Release Date:</span> <?php echo $r_date; ?></h6>
                    <h6><span>Last date: </span> <?php echo $e_date; ?></h6>
                  </div>
                </div>
              </div>
          <?php }
          }
          else
          {
            echo 'No Tenders Found..!!';
          }
          ?>

          <!--<div class="tender-item">
                 <h5>REQUEST FOR PROPOSAL (RFP) FOR DESIGN, DEVELOPMENT & IMPLEMENTATION OF INTEGRATED AGRICULTURE DATA HUB AND DIGITAL FARMER SERVICES PLATFORM WITH 5 YEARS OF OPERATION & MAINTENANCE</h5>
                 <div class="ft-tender">
                    <a class="ic"><i class="fa fa-file-pdf-o"></i></a>
                    <div class="data">
                       <h6><span>Release Date:</span> 1 August 2023</h6>
                       <h6><span>Last date: </span> 31 December 2023</h6>
                    </div>
                 </div>
              </div>

             <div class="tender-item">
                 <h5>VC Link details for Pre-Bid Meeting- Integrated Terminal Yard, Peapully, Nandyal, Andhra Pradesh.</h5>
                 <div class="ft-tender">
                    <a class="ic"><i class="fa fa-file-pdf-o"></i></a>
                    <div class="data">
                       <h6><span>Release Date:</span> 1 August 2023</h6>
                       <h6><span>Last date: </span> 31 December 2023</h6>
                    </div>
                 </div>
              </div>

              <div class="tender-item">
                 <h5>RFP for Development, Operation and Maintenance of the Terminal Market Yard at Peapully, Nandyal, Andhra Pradesh.</h5>
                 <div class="ft-tender">
                    <a class="ic"><i class="fa fa-file-pdf-o"></i></a>
                    <div class="data">
                       <h6><span>Release Date:</span> 1 August 2023</h6>
                       <h6><span>Last date: </span> 31 December 2023</h6>
                    </div>
                 </div>
              </div>-->
        </div>
      </div>

      <div class="tab-pane fade" id="circulars">
        <div class="tender-slider owl-carousel owl-theme" id="circular-slider">

          <?php if (!empty($circular_info))
          {
            $i = 0;
            foreach ($circular_info as $key => $value)
            {
              $i++;
              $r_date =  isset(
                $value['circular_date']
              ) &&
                $value['circular_date'] != '0000-00-00' ? date('d F Y', strtotime($value['circular_date'])) : '';
          ?>
              <div class="tender-item">
                <h5><?php echo $value['circular_title']; ?></h5>
                <div class="ft-tender">
                  <?php
                  if ($this->session->userdata('nabcons_site_language') == 'EN')
                  {
                    $document = base_url() . 'uploads/circular/' . $value['english_document'];
                  }
                  else
                  {
                    $document = base_url() . 'uploads/circular/' . $value['hindi_document'];
                  }
                  ?>
                  <a href="<?php echo $document; ?>" target="_blank" class="ic"><i class="fa fa-file-pdf-o"></i></a>
                  <div class="data">
                    <h6><span>Circular Date:</span> <?php echo $r_date ?></h6>
                    <!--<h6><span>Last date: </span> 31 December 2023</h6>-->
                  </div>
                </div>
              </div>
          <?php }
          }
          else
          {
            echo 'No Circulars Found..!!';
          }
          ?>

          <!--<div class="tender-item">
                 <h5>REQUEST FOR PROPOSAL (RFP) FOR DESIGN, DEVELOPMENT & IMPLEMENTATION OF INTEGRATED AGRICULTURE DATA HUB AND DIGITAL FARMER SERVICES PLATFORM WITH 5 YEARS OF OPERATION & MAINTENANCE</h5>
                 <div class="ft-tender">
                    <a class="ic"><i class="fa fa-file-pdf-o"></i></a>
                    <div class="data">
                       <h6><span>Release Date:</span> 1 August 2023</h6>
                       <h6><span>Last date: </span> 31 December 2023</h6>
                    </div>
                 </div>
              </div>

             <div class="tender-item">
                 <h5>VC Link details for Pre-Bid Meeting- Integrated Terminal Yard, Peapully, Nandyal, Andhra Pradesh.</h5>
                 <div class="ft-tender">
                    <a class="ic"><i class="fa fa-file-pdf-o"></i></a>
                    <div class="data">
                       <h6><span>Release Date:</span> 1 August 2023</h6>
                       <h6><span>Last date: </span> 31 December 2023</h6>
                    </div>
                 </div>
              </div>

              <div class="tender-item">
                 <h5>RFP for Development, Operation and Maintenance of the Terminal Market Yard at Peapully, Nandyal, Andhra Pradesh.</h5>
                 <div class="ft-tender">
                    <a class="ic"><i class="fa fa-file-pdf-o"></i></a>
                    <div class="data">
                       <h6><span>Release Date:</span> 1 August 2023</h6>
                       <h6><span>Last date: </span> 31 December 2023</h6>
                    </div>
                 </div>
              </div>-->

        </div>
      </div>
    </div>
  </div>
</section>

<!-- Quote area end-->

<section class="clients-area" id="clients-area">
  <div class="container-fluid">
    <div class="text-center">
      <h2 class="section-title">OUR CLIENTELE</h2>
    </div>
    <div class="row">
      <div class="col-sm-12 owl-carousel owl-theme text-center partners" id="partners-carousel">
        <?php
        if (!empty($clients))
        {
          foreach ($clients as $key => $cvalue)
          {

        ?>
            <figure class="item partner-logo">

              <a href="<?php echo $cvalue['url']; ?>" target="_blank">
                <img class="img-fluid" src="<?php echo base_url(); ?>uploads/clients/<?php echo $cvalue['image']; ?>" alt="image">
              </a>
            </figure>
        <?php
          }
        }
        ?>

      </div>
      <!-- Owl carousel end-->
      <div class="link-custom view-details">
        <a class="readmore" href="<?php echo base_url(''); ?>clientele">
          <?php if ($this->session->userdata('nabcons_site_language') == 'EN')
          { ?>
            Explore Clientele
          <?php }
          else
          { ?>
            एक्स्प्लोर क्लाइंट
          <?php } ?>
        </a>
      </div>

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
                <h4 class="ts-facts-num"><span class="counterUp">22</span>+</h4>
                <p class="facts-desc"> Years of Experiance</p>
              </div>
            </div>
            <!-- Facts end-->
          </div>
          <!-- Col 1 end-->
          <div class="col-md-2">
            <div class="ts-facts"><span class="facts-icon"><img src="<?php echo base_url(); ?>assets/front/images/counter/ico2.png" alt="img"></span>
              <div class="ts-facts-content">
                <h4 class="ts-facts-num"><span class="counterUp">4000</span>+</h4>
                <!-- <span style="color:#000;"> approx.</span> -->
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
                <h4 class="ts-facts-num"><span class="counterUp">900</span>+</h4>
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

<?php /*?><section class="news" id="news">
   <div class="container">
      <div class="row">
         <div class="col-md-12">
            <h2 class="column-title title-small">
               <?php if($this->session->userdata('nabcons_site_language')=='EN') { ?>
                  <span>News Events and Blogs</span>Blogs
               <?php } else { ?>
                  <span>समाचार घटनाएँ और ब्लॉग</span>ब्लॉग
               <?php } ?>
            </h2>
         </div>
      </div>
      <div class="row">
      <div class="news-slider owl-carousel owl-theme">
         
            <?php  if(!empty($blog)){ 
               // echo "<pre>";
               // print_r($blog);
             foreach($blog as $key => $value) {
               if($value['type'] == 'external' || $value['type'] == 'both') {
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
               
            </div>
            
            <?php } } } ?>
      </div>
      </div>
   </div>
   </section><?php */ ?>




<div class="back-to-top affix" id="back-to-top" data-spy="affix" data-offset-top="10">
  <button class="btn btn-primary" title="Back to Top"><i class="fa fa-angle-double-up"></i>
    <!-- icon end-->
  </button>
  <!-- button end-->
</div>
<!-- End Back to Top-->

<!--Front Pop-Up!-->
<!-- <div id="front_loan" class="modal fade">
    <div class="modal-dialog" style="align-items: center;">
        <div class="modal-content" style="height: 47vw;
    width: 68vw; right:40%">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <img src="assets/front/images/front_pop_up.jpg" class="img-fluid" style="height: 40vw;
    width: 70vw;">
            </div>
        </div>
    </div>
</div> -->

<script>
  $(document).ready(function() {
    var $carousel = $('#main-slide');

    function handleSlide() {
      var $activeItem = $carousel.find('.carousel-item.active');
      var mediaType = $activeItem.data('media-type');

      if (mediaType === 'video') {
        var video = $activeItem.find('video').get(0);
        if (video) {
          video.onended = function() {
            $carousel.carousel('next');
          };
        }
      } else {
        // For images, slide after 5 seconds
        setTimeout(function() {
          $carousel.carousel('next');
        }, 5000);
      }
    }

    // Run handleSlide on initial load
    handleSlide();

    // Run handleSlide on every slide transition
    $carousel.on('slid.bs.carousel', function() {
      handleSlide();
    });
  });
</script>