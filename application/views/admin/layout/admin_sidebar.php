<!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
   <div class="sidbar-logo">
    <a href="<?php echo base_url() ?>" title="Go to Home" class="logo_head" style="font-size: 16px;">
     <img src="<?php echo base_url(); ?>assets/admin/images/logo-sm.png" alt="Logo" class="logoHead"></a> <!--class="brand-image img-circle elevation-3"-->
      <a href="<?php echo base_url() ?>webmanager/admin/dashboard" class="brand-link navbar-primary" style="font-size: 16px;"> <span class="brand-text font-weight-bold ">NABCONS User Panel</span>
    </a>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
       <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
        	  <?php
				$user_details =  get_user_details(); 
				if($user_details && $user_details['photo'] != NULL){
					$photo = $user_details['photo'];
				}else{
					$photo = 'user_dummy.png';
				}
			?>
          <img  src="<?php echo base_url(); ?>/assets/uploads/admin/user_image/<?php echo $photo; ?>"  class="user-image elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a class="d-block" style="cursor: default;">Welcome,<br/><?php echo $this->session->userdata('nabcons_full_name'); ?></a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
           
          <li class="nav-item has-treeview menu-open">
            <a href="#" class="nav-link active">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
             
          </li> -->
          <?php
            $controller_name = $this->router->fetch_class(); 
            $method = $this->router->fetch_method();
      		  $dashboard_access = hasPermission(1);
      		  $page_access = hasPermission(2);
      		  $banner_access = hasPermission(4);
      		  $whats_new_access = hasPermission(12);
      		  $tender_access = hasPermission(5);
      		  $blog_access = hasPermission(6);
      		  $testimonial_access = hasPermission(9);
      		  $contact_us_access = hasPermission(10);
      		  $career_access = hasPermission(11);
            $clientel_access = hasPermission(20);
            $empanelment_access = hasPermission(17);
            $leads_access = hasPermission(18);
            $nefs_access = hasPermission(19);
      
      $audit_log_access = hasPermission(13);

      $growthstory_access = hasPermission(21);
      $advisory_access = hasPermission(22);
      $circular_access = hasPermission(23);
      $event_access = hasPermission(3);
      $image_gallery_access = hasPermission(7);
      $video_gallery_access = hasPermission(8);

      $employee_master_access = hasPermission(14);
      $country_access = hasPermission(15);
      $states_access = hasPermission(16);
      $all_empanelment_access = hasPermission(27);

		  $home_access = ($page_access||$banner_access||$whats_new_access||$tender_access||$blog_access|| $testimonial_access||$contact_us_access||$career_access||$clientel_access||$growthstory_access)?true:false;
		  
		
		  $media_access = ($event_access||$image_gallery_access||$video_gallery_access)?true:false;
		  
		  
		  $master_access = ($employee_master_access||$country_access||$states_access)?true:false;   ?>
          
          
          <?php //if($dashboard_access){ ?>
          <li class="nav-item">
            <a href="<?php echo base_url(); ?>webmanager/admin/dashboard" class="nav-link">
              <i class="nav-icon fas fa-th"></i>
              <p>
                Dashboard <?php //print_r($all_employement_access); ?>
               <!--  <span class="right badge badge-danger">New</span> -->
              </p>
            </a>
          </li>
		  <?php //} ?>

		  <?php $home_array = array("pages", "banner", "write_to_us", "news", "tender", "career", 'growthstory','clients','career','contact','testimonials'); ?>
          <?php if($home_access){ ?> 
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
            <li class="nav-item has-treeview <?php if(in_array($controller_name, $home_array)) {
              echo 'menu-open';
            } ?>">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-home"></i>
                <p>Home<i class="right fas fa-angle-left"></i></p>
              </a>
              <ul class="nav nav-treeview">
               <?php if($page_access){ ?>
                <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/pages" class="nav-link <?php echo $controller_name == 'pages' ? 'active' : '' ?>" >
                    <i class="nav-icon fas fa-copy"></i>
                    <p>
                     Front Pages
                    </p>
                  </a>
                </li>
                <?php } ?> 
                <?php if($banner_access){ ?>
                <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/banner" class="nav-link <?php echo $controller_name == 'banner' ? 'active' : '' ?>">
                    <i class="nav-icon fas fa-object-group"></i>
                    <p>
                    Banner
                    </p>
                  </a>
                </li>
                <?php } ?> 
                <?php if($whats_new_access){ ?>
                 <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/whats_new" class="nav-link <?php echo $controller_name == 'whats_new' ? 'active' : '' ?>">
                    <i class="nav-icon fas fa-question-circle"></i>
                    <p>
                     Whats New
                    </p>
                  </a>
                </li>
			         <?php } ?> 
                <?php if($tender_access){ ?>
                <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/tender" class="nav-link <?php echo $controller_name == 'tender' ? 'active' : '' ?>">
                    <i class="nav-icon fas fa-legal"></i>
                    <p>
                    Tender
                    </p>
                  </a>
                </li>
                <?php } ?> 
                <!-- <?php if($blog_access){ ?>
                <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/blog" class="nav-link">
                    <i class="nav-icon fas fa-bold"></i>
                    <p>
                    Blog
                    </p>
                  </a>
                </li>
                <?php } ?>  -->
                <?php if($testimonial_access){ ?>
                <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/testimonials" class="nav-link <?php echo $controller_name == 'testimonials' ? 'active' : '' ?>">
                    <i class="nav-icon fas fa-thumbs-up"></i>
                    <p>
                     Testimonials
                    </p>
                  </a>
                </li>
                <?php } ?> 
                <?php if($contact_us_access){ ?>
                <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/contact" class="nav-link  <?php echo $controller_name == 'contact' ? 'active' : '' ?>">
                    <i class="nav-icon fas fa-phone square"></i>
                    <p>
                     Contact Enquiries
                    </p>
                  </a>
                </li>
                <?php } ?> 
                <?php if($career_access){ ?>
                <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/career" class="nav-link <?php echo $controller_name == 'career' ? 'active' : '' ?>">
                    <i class="nav-icon fas fa-trophy"></i>
                    <p>
                     Career
                    </p>
                  </a>
                </li>
                <?php } ?> 
                <?php if($clientel_access){ ?>
                <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/clients" class="nav-link <?php echo $controller_name == 'clients' ? 'active' : '' ?>">
                    <i class="nav-icon fas fa-trophy"></i>
                    <p>
                     Clientele
                    </p>
                  </a>
                </li>
                 <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/client_category" class="nav-link <?php echo $controller_name == 'client_category' ? 'active' : '' ?>">
                    <i class="nav-icon fas fa-trophy"></i>
                    <p>
                   Category  Clientele
                    </p>
                  </a>
                </li>
                <?php } ?> 
                <?php if($growthstory_access){ ?>
                <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/growthstory" class="nav-link <?php echo $controller_name == 'growthstory' ? 'active' : '' ?>">
                    <i class="nav-icon fas fa-users"></i>
                    <p>
                     Growth Story
                    </p>
                  </a>
                </li>
                <?php } ?>
              </ul>
            </li>
          </ul>
          <?php } ?> 

           <?php $media_array = array("events", "imgGallery", "videoGallery"); ?>
		<?php if($media_access){ ?>
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
            <li class="nav-item has-treeview <?php if(in_array($controller_name, $media_array)) {
              echo 'menu-open';
            } ?>">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-music"></i>
                <p>Media<i class="right fas fa-angle-left"></i></p>
              </a>
              <ul class="nav nav-treeview">
              <?php if($event_access){ ?>
                <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/events" class="nav-link <?php echo $controller_name == 'events' ? 'active' : '' ?>">
                    <i class="nav-icon fa fa-calendar"></i>
                    <p>
                     Events
                    </p>
                  </a>
                </li>
                <?php } ?>  
                <?php if($image_gallery_access){ ?>
                <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/imgGallery" class="nav-link <?php echo $controller_name == 'imgGallery' ? 'active' : '' ?>">
                    <i class="nav-icon fas fa-photo"></i>
                    <p>
                      Image Gallery
                    </p>
                  </a>
                </li>
                <?php } ?>  
                <?php if($video_gallery_access){ ?>
                <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/videoGallery" class="nav-link <?php echo $controller_name == 'videoGallery' ? 'active' : '' ?>">
                    <i class="nav-icon fas fa-file-video-o"></i>
                    <p>
                      Video Gallery
                    </p>
                  </a>
                </li>
                <?php } ?>  

                <?php if($video_gallery_access){ ?>
                <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/publication" class="nav-link <?php echo $controller_name == 'publication' ? 'active' : '' ?>">
                    <i class="nav-icon fas fa-file-video-o"></i>
                    <p>
                      Internal Publication
                    </p>
                  </a>
                </li>
                <?php } ?>
              </ul>
            </li>
          </ul>
		<?php } ?> 
         
             <?php $master_access_array = array("employee_master", "country", "states"); ?>

        <?php if($master_access){ ?> 
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
            <li class="nav-item has-treeview  <?php if(in_array($controller_name, $master_access_array)) {
              echo 'menu-open';
            } ?>">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>Master<i class="right fas fa-angle-left"></i></p>
              </a>
              <ul class="nav nav-treeview">
              <?php if($employee_master_access){ ?>
                <li class="nav-item active">
                  <a href="<?php echo base_url(); ?>webmanager/employee_master" class="nav-link <?php echo $controller_name == 'employee_master'  && $method == 'index' ? 'active' : '' ?>">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Employee Master</p>
                  </a>
                </li>

                <li class="nav-item active">
                  <a href="<?php echo base_url(); ?>webmanager/vertical_head" class="nav-link <?php echo $controller_name == 'vertical_head' ? 'active' : '' ?>">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Vertical Head Master</p>
                  </a>
                </li>


                <?php } ?>
                <?php if($country_access){ ?>
                <li class="nav-item active">
                  <a href="<?php echo base_url(); ?>webmanager/country" class="nav-link <?php echo $controller_name == 'country' ? 'active' : '' ?>">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Country</p>
                  </a>
                </li>
                <?php } ?>
                <?php if($states_access){ ?>
                <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/states" class="nav-link <?php echo $controller_name == 'states' ? 'active' : '' ?>">
                    <i class="far fa-circle nav-icon"></i>
                    <p>States</p>
                  </a>
                </li>
                <?php } ?>
              </ul>
            </li>
          </ul>
          <?php } ?>

          <?php $employee_array = array("nes"); ?>

          <?php if($empanelment_access){ ?>
             <li class="nav-item has-treeview  <?php if(in_array($controller_name, $employee_array)) {
              echo 'menu-open';
            } ?>">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-handshake"></i>
              <p>
                Empanelment
                <i class="fas fa-angle-left right"></i>
                <span class="badge badge-info right"></span>
              </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                <a href="<?php echo base_url(); ?>webmanager/nes/consultant_agency" class="nav-link <?php echo $controller_name == 'nes' && $method == 'consultant_agency' ? 'active' : '' ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Consultant Agency</p>
                </a>
              </li> 
              
              <li class="nav-item">
                <a href="<?php echo base_url(); ?>webmanager/nes/consultant_individual" class="nav-link <?php echo $controller_name == 'nes' && $method == 'consultant_individual' ? 'active' : '' ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Consultant Individual</p>
                </a>
              </li>
              
              <li class="nav-item">
                <a href="<?php echo base_url(); ?>webmanager/nes/vendor_agency" class="nav-link <?php echo $controller_name == 'nes' && $method == 'vendor_agency' ? 'active' : '' ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Vendor Agency</p>
                </a>
              </li>
              
              <li class="nav-item">
                <a href="<?php echo base_url(); ?>webmanager/nes/vendor_individual" class="nav-link <?php echo $controller_name == 'nes' && $method == 'vendor_individual' ? 'active' : '' ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Vendor Individual</p>
                </a>
              </li>
              <?php if($all_empanelment_access) { ?> 
              <li class="nav-item">
                <a href="<?php echo base_url(); ?>webmanager/nes/all_empanelment_list" class="nav-link <?php echo $controller_name == 'nes' && $method == 'all_empanelment_list' ? 'active' : '' ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>All Empanelments</p>
                </a>
              </li>
            <?php } ?>
            </ul>
          </li>
          <?php } ?>
          
          <?php if($nefs_access){ ?> 
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
            <li class="nav-item has-treeview <?php if($controller_name == 'NEFS_Project') {
              echo 'menu-open';
            } ?>">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-copy"></i>
                <p>
                  NEFS
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/NEFS_Project" class="nav-link <?php echo $controller_name == 'NEFS_Project'   ? 'active' : '' ?>">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Project</p>
                  </a>
                </li>
                   
                <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/reimbursible" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Reimbursible Cost</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/miscellaneous" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Miscellaneous Cost</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/master_rate_card" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Master Rate Card</p>
                  </a>
                </li>  
              </ul>
            </li>
          </ul>
		<?php } ?>


              <?php $employee_corner_array = array("advisory", "circular", "blog"); ?>
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
            <li class="nav-item has-treeview menu-open">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-copy"></i>
                <p>
                  Employee Corner
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/advisory/common_information" class="nav-link <?php echo $controller_name == 'advisory' && $method == 'common_information' ? 'active' : '' ?>">
                    <i class="far fa-circle nav-icon"></i>
                    <p>  
                    Data Repository
                    </p>
                  </a>
                </li>
                <?php //if($advisory_access){ ?> 
                  <li class="nav-item">
                    <a href="<?php echo base_url(); ?>webmanager/advisory" class="nav-link  <?php echo $controller_name == 'advisory'  && $method == 'index' ? 'active' : ''; ?>">
                      <i class="far fa-circle nav-icon"></i>
                      <p>Resources</p>
                    </a>
                  </li>
               <?php //} if($circular_access){?>
                  
              <li class="nav-item">
                    <a href="<?php echo base_url(); ?>webmanager/circular" class="nav-link  <?php echo $controller_name == 'circular'  ? 'active' : ''; ?>">
                      <i class="far fa-circle nav-icon"></i>
                      <p>
                       Circulars
                      </p>
                    </a>
                  </li>
             
               <?php //} // if($blog_access){?>
                  <li class="nav-item">
                    <a href="<?php echo base_url(); ?>webmanager/blog" class="nav-link <?php echo $controller_name == 'blog'  ? 'active' : ''; ?>">
                      <i class="far fa-circle nav-icon"></i>
                      <p>
                      Blog
                      </p>
                    </a>
                  </li>
               <?php //} ?>
                <li class="nav-item">
                  <a href="<?php echo base_url(); ?>webmanager/employee_master/user_directory/1/office" class="nav-link <?php echo $controller_name == 'employee_master'  && $method == 'user_directory' ? 'active' : ''; ?>" ><i class="far fa-circle nav-icon"></i><p>Search Employee</p></a>
                </li>
              </ul>
            </li>
          </ul>



          <?php if($leads_access){ ?> 
            <li class="nav-item <?php echo $controller_name == 'nlms'  && $method == 'leads' ? 'active' : ''; ?>">
              <a href="<?php echo base_url(); ?>webmanager/nlms/leads" class="nav-link <?php echo $controller_name == 'nlms'  && $method == 'leads' ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-magnet"></i>
                <p>
                 Leads
                </p>
              </a>
            </li>
          <?php } ?>

          <!-- <li class="nav-item">
            <a href="<?php //echo base_url(); ?>webmanager/internalcircular" class="nav-link">
              <i class="nav-icon fas fa-dot-circle-o"></i>
              <p>
               Internal Circular
              </p>
            </a>
          </li> -->

         <?php if($audit_log_access){ ?>
          <li class="nav-item <?php echo $controller_name == 'audit_log'   ? 'active' : ''; ?>">
            <a href="<?php echo base_url(); ?>webmanager/audit_log" class="nav-link <?php echo $controller_name == 'audit_log'   ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-check-square"></i>
              <p>
               Audit Log
              </p>
            </a>
          </li>
        <?php } ?>


       
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>




<!--Location modal Popup Box-->
<!-- <form id="myform" action="" method="post"></form> -->


<!--Location modal Popup Box-->

<?php $office_list = $this->master_model->getRecords('office_master',array('is_deleted' => 0)); ?>
<?php $corpooffice_list = $this->master_model->getRecords('dept_master',array('is_deleted' => 0)); ?>

  <div class="modal fade" id="modal-loc-search">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Location List</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
         
         <div class="row">
                <div class="col-sm-12 mb-2 ">
                <select class="form-control dropdownofficecorporateoffice"  onchange="getDropdouwn()">
                    <option value="" selected>Select Type</option>
                    <option value="Office">Offices</option>
                    <option value="Corporate Office">Corporate Office</option>
                </select>
            </div>
            
         
                <div class="col-sm-12 officedropdownid dropdownoffice mb-2" id="" style="display:none" >
                    
                    <?php  if(count($office_list) > 0 ) 
              { ?>
                    <select  class="form-control" onchange="getValueofoffice(this.value);">
                        <option value="" selected>Select Office</option>
                        <?php foreach($office_list as $rec){
                             if($rec['title']!='Corporate Office'){ 
                            ?>
                        <option value="<?php echo $rec['id']; ?>"><?php echo $rec['title']; ?></option>
                        <?php 
                        }}
                        ?>
                    </select>
              <?php
              }
              ?>
              
            </div>
            

                <div class="col-sm-12 corpofficedropdownid"  style ="display:none" id="">
                    <?php  if(count($corpooffice_list) > 0 ) 
              {
              ?>
                     <select  class="form-control" onchange="getValueofCorpoffice(this.value);">
                         <option value="" selected>Select Verticals</option>
                        <?php foreach($corpooffice_list as $corprec){
                            
                            ?>
                        <option value="<?php echo $corprec['id']; ?>"><?php echo $corprec['title']; ?></option>
                        <?php 
                        
              }
                        ?>
                    </select>
              <?php
              }
              ?>
            </div>
            
       
        
        
             
          </div>
        
         
        
          </div>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
  <!-- /.modal -->
  
<!-- Paste code below the sidebar (below </aside> div) -->


<form id="myform" action="" method="post"></form>



  
  
  
  
  
  
  <div class="modal fade" id="modal-ho-depts">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Verticals</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
         
         <div class="row">
            <?php 

             $kx=0;
            $k=0;
            $this->db->order_by('title','asc');
            $corpooffices_list = $this->master_model->getRecords('dept_master',array('is_deleted' => 0)); 
               if(count($corpooffices_list) > 0 ) 
              { 
                  foreach($corpooffices_list as $corprec){
                    $kx++;  $k++;
                     if($k==1){ echo '<div class="col-sm-6">';  }
                  ?>
                  
                    <h6><a href="<?php echo base_url().$this->config->item('admin_panel_slug');?>/employee_master/user_directory/<?php echo $corprec['id']; ?>/corporate" style="text-decoration: none;"><?php echo $corprec['title']; ?></a></h6>
               
              <?php  if($k==7 ){ echo '</div>'; $k=0;   }
              }
              }
              ?>
              
            
          </div>
          </div>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
  <!-- /.modal -->