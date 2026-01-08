<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1><?php 
if(isset($office_title) && $office_title!="")
{
    echo $module_title.' - '.$office_title ;  
}
else
{  echo $module_title ;   }
?></h1>
  </section>
 
<style>
.loader {
  border: 16px solid #f3f3f3;
  border-radius: 50%;
  border-top: 16px solid #3498db;
  width: 120px;
  height: 120px;
  -webkit-animation: spin 2s linear infinite; /* Safari */
  animation: spin 2s linear infinite;
}

.dataTables_wrapper.dt-bootstrap4{ width: 1300px }
#accordion .collapse{ font-size: 13px }

/* Safari */
@-webkit-keyframes spin {
  0% { -webkit-transform: rotate(0deg); }
  100% { -webkit-transform: rotate(360deg); }
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}
</style>
  <span class="clearfix"> </span>
  
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
            
          <!-- general form elements -->
          <div class="card card-primary card-outline">

            <div class="d-flex mt-2 ml-3">
             
              <a href="#" class="btn btn-info ml-2" data-toggle="modal" data-target="#modal-ho-depts">Corporate Offices</a>&nbsp;&nbsp;&nbsp;
               <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#modal-office-new">Offices</a>
            </div>

          
              <center>
              <div class="loader" style="display:none;"></div>
              </center>
              <div id="tempdata">
              <div class="card-body" style="overflow:hidden;">

              <?php $this->load->view('admin/layout/admin_alert'); ?>
              <?php  if(count($record) > 0 ) 
              { ?>
                <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th></th>
                      <th>Emp id</th>
                      <th>Name</th>
                      <th>Designation</th>
                      <th>Email</th>
                      
                      <th>Intercom</th>
                      <th>Mobile</th>
                      <th>Section</th>
                      <th>Location</th>
                     <!--  <th>Department Name</th>
                      <th>Location</th>
                      <th>Section</th> -->
                       
                    </tr>
                  </thead>
                  <tbody id="user-accordion">
                   <?php  $i = 1;
                   foreach($record as $key => $val) { ?> 
                     <tr>
                     <td>
                     <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse<?php echo $key; ?>" aria-expanded="false">
                     <i class="fa fa-plus-circle text-success"></i>
                     </button>
                     </td>
                     <td><?php echo $val['emp_id']; ?></td>
                      <td style="width:380px">
                        <div id="accordion">
                        <?php echo $val['full_name']; ?>
                             
                          <div class="collapse" id="collapse<?php echo $key; ?>" data-parent="#accordion" style="">
                             <div class="">
                             <div class="col-md-12">
                             	<div class="row">
                					     <div class="col-md-2">
                                    <?php if($val['photo'] != NULL){ ?>
                                  <img class="img-circle img-responsive" src="<?php echo base_url();?>assets/uploads/admin/user_image/<?php echo $val['photo']; ?>">
                                 <?php }else{ ?>
                                    <img class="img-circle img-responsive" src="<?php echo base_url();?>assets/uploads/admin/user_image/user_dummy.png">
                				          <?php } ?>
                                    </div>
                                   <div class="col-md-10 pl-1">
                                
                                    <div class="row">
                                       <div class="col-md-6"><strong>Office</strong></div>
                                       <div class="col-md-6"><?php echo ": ".$val['office_name']; ?></div>
                                   </div>
                                  
                                   <div class="row">
                                       <div class="col-md-6"><strong>Alternate Email</strong></div>
                                       <div class="col-md-6"><?php echo ": ".$val['email_alt']; ?></div>
                                   </div>
                                   <div class="row">
                                       <div class="col-md-6"><strong>Alternate Mobile No</strong></div>
                                       <div class="col-md-6"> <?php echo ": ".$val['mobile_alt']; ?></div>
                                   </div>
                                   <div class="row">
                                       <div class="col-md-6"><strong>Department</strong></div>
                                       <div class="col-md-6"> <?php echo ": ".$val['department']; ?></div>
                                   </div>
                                   <div class="row">
                                       <div class="col-md-6"><strong>Location</strong></div>
                                       <div class="col-md-6"> <?php echo ": ".$val['location']; ?></div>
                                   </div>
                                   <div class="row">
                                       <div class="col-md-6"><strong>Section</strong></div>
                                       <div class="col-md-6"> <?php echo ": ".$val['section']; ?></div>
                                   </div>
                                   
                                      
                                   
                                   </div>  
                                     
                                    
                                  
                                </div> 
                                </div>
                             </div>
                          </div>
                        </div>
                      </td>
                      <td><?php echo $val['designation']; ?></td>
                      <td><?php echo $val['email']; ?></td>
                     <td><?php echo $val['intercom_no']; ?></td>
                      <td><?php echo $val['phone']; ?></td>
                      <td><?php echo $val['section']; ?></td>
                      <td><?php echo $val['location']; ?></td>
                   
                       
                    </tr>
                     
                    <?php $i++; }  ?>
                  </tbody>
                </table>
              </div>
                <?php } else
                {echo '<div class="alert alert-danger alert-dismissable">
                <i class="fa fa-ban"></i>
                <b>Alert!</b>
                Sorry No records available.
              </div>' ; } ?>
            </div>
            </div> 
            <!--end data div-->
          </div>
        </div>
      </div>
    </div>
  </section>
</div>


<div class="modal fade" id="modal-office-new">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Offices</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
         
         <div class="row">
             
            <?php 
            $kx=0;
            $k=0;
            $this->db->where('title !="Corporate Office" ');
            $offices_list = $this->master_model->getRecords('office_master',array('is_deleted' => 0)); 
            if(count($offices_list) > 0 ) 
            {
                foreach($offices_list as $rec)
                {
                $kx++;
                if($rec['title']!='Corporate Office'){
                    $k++;
                    
                    if($k==1){ echo '<div class="col-sm-4">';  }
                ?>
                        <!--<div class="col-sm-4">
                        <h6><a href="<?php //echo base_url().$this->config->item('admin_panel_slug');?>/employee_master/user_directory/<?php //echo $rec['id']; ?>/office" style="text-decoration:none;"><?php //echo $rec['title']; ?></a></h6>
                        </div>-->
                        
                        <h6><a href="<?php echo base_url().$this->config->item('admin_panel_slug');?>/employee_master/user_directory/<?php echo $rec['id']; ?>/office" style="text-decoration:none;"><?php echo $rec['title']; ?></a></h6>
                             
              <?php
                        if($k==11 or count($offices_list)==$kx){ echo '</div>'; $k=0;   } //
                    }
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