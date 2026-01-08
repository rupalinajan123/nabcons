
   <div class="body-inner">
     <!--  <div id="preloader">
         <div id="preloader-status"></div>
      </div> -->
      <div class="site-top">

         <header class="header-standard header-light" id="header">
            <div class="container-fluid">              
                  <div class="site-nav-inner">
                     <nav class="navbar navbar-expand-lg">
                        <div class="navbar-brand navbar-header">
                           <div class="logo">
                              <a href="<?php echo base_url(); ?>">
                                 <img src="<?php echo base_url(); ?>assets/front/images/logo.png" alt="">
                              </a>
                           </div>
                           <!-- logo end-->
                        </div>
                        <!-- Navbar brand end-->
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                           aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"><i class="icon icon-menu"></i></span></button>
                        <!-- End of Navbar toggler-->
                        <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
                           <?php //Menubar Header
                              $menu_info= $this->master_model->getRecords("page_master",array('url_word'=>"Menu"));
                              // echo "<pre>";
                              // print_r($menu_info);exit;
                              if($this->session->userdata('nabcons_site_language')=='EN'){
                                 $menu = str_replace("#url#", base_url(), $menu_info[0]['desc_english']);
                                 $menu = str_replace("{url}", 'javascript:void(0)', $menu);
                              }else{
                                 $menu = str_replace("#url#", base_url(), $menu_info[0]['desc_hindi']);
                                 $menu = str_replace("{url}", 'javascript:void(0)', $menu);
                              } 
                              echo $menu;
                           ?>
                           <!--Nav ul end-->
                        </div>
                        <div class="hdtop-right">
                           <select name="change_lan" class="form-control lang" onchange="change_language(this.value)">
                           <!-- <select name="change_lan" class="form-control lang" onchange="change_lang(this.value)"> -->
                              <option value="EN"  <?php if($this->session->userdata('nabcons_site_language')=='EN') { echo 'selected="selected"'; } ?>> English</option>
                              <option value="HI" <?php if($this->session->userdata('nabcons_site_language')=='HI') { echo 'selected="selected"'; }?>> हिंदी</option>
                           </select>

                           <div class="emp-login">
                              <a href="<?php echo base_url(''); ?>webmanager/login" class="btn btn-emplogin"><i class="fa fa-user"></i>
                                 <?php if($this->session->userdata('nabcons_site_language')=='EN') {?>
                                    Login
                                 <?php } else { ?>
                                    लॉगिन
                                 <?php } ?>
                              </a>
                           </div>
                        </div>
                     </nav>
                     <!--Collapse end-->
                    
                  </div>
                  <!--Site nav inner end-->
               
               <!-- Header wrapper end-->
            </div>
            <!--Container end-->
         </header>
         <!--Header end-->
     