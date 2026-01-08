<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1><?php echo $module_title.' - '.$office_title ; ?></h1>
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
              <div class="row">
                  <div class="col-sm-2">
                      </div>
                      <h5 style="margin-top:10px;">Offices</h5>
            <div class="col-sm-4 officedropdownid dropdownoffice" style="margin-top:6px;">
            <?php $office_list = $this->master_model->getRecords('office_master',array('is_deleted' => 0)); 
            
            if(count($office_list) > 0 ) 
              { ?>
                    <select  class="form-control" onchange="fetchOficeVeticalData();" id="officeselected">
                        <option value="" selected>Select Office</option>
                        <?php foreach($office_list as $rec){
                             if($rec['title']!='Corporate Office'){ 
                            ?>
                        
                        <option value="<?php echo $rec['id']; ?>" <?php if($rec['title'] == $office_title): ?> selected="selected" <?php endif; ?>><?php echo $rec['title']; ?></option>
                        <?php 
                        }}
                        ?>
                    </select>
              <?php
              }
              ?>
              
            </div>
            <h5 style="margin-top:10px;">Verticals</h5>
            <?php $corpooffice_list = $this->master_model->getRecords('dept_master',array('is_deleted' => 0)); ?>
            <div class="col-sm-4 corpofficedropdownid" style="margin-top:6px;">
                    <?php  if(count($corpooffice_list) > 0 ) 
              {
              ?>
                     <select  class="form-control" class="" onchange="fetchOficeVeticalData();" id="varticalselected">
                         <option value="" selected>Select Verticals</option>
                        <?php foreach($corpooffice_list as $corprec){
                            
                            ?>
                            <option value="<?php echo $corprec['id']; ?>" <?php if($corprec['title'] == $office_title): ?> selected="selected" <?php endif; ?>><?php echo $corprec['title']; ?></option>
                        
                        <?php 
                        
              }
                        ?>
                    </select>
              <?php
              }
              ?>
            </div>
            <div class="col-sm-2">
                
            </div>
            </div>
            <br>
            <center>
              <div class="loader" style="display:none;"></div>
              </center>
              <div id="tempdata">
            <div class="card-body table-responsive" style="overflow:hidden;">

              <?php $this->load->view('admin/layout/admin_alert'); ?>
              <?php  if(count($record) > 0 ) 
              { ?>
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th></th>
                      <th>Name</th> 
                      <th>Designation</th>
                      <th>Email</th>
                      <th>Phone</th>
                      <!--<th>Intercom</th>-->
                       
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
                      <td>
                        <div id="accordion">
                        <?php echo $val['full_name']; ?>
                             
                          <div class="collapse" id="collapse<?php echo $key; ?>" data-parent="#accordion" style="">
                             <div class="card-body">
                             <div class="col-md-12">
                             	<div class="row">
                					     <div class="col-md-2">
                                    <?php if($val['photo'] != NULL){ ?>
                                  <img class="img-circle img-responsive" src="<?php echo base_url();?>assets/uploads/admin/user_image/<?php echo $val['photo']; ?>">
                                 <?php }else{ ?>
                                    <img class="img-circle img-responsive" src="<?php echo base_url();?>assets/uploads/admin/user_image/user_dummy.png">
                				          <?php } ?>
                                    </div>
                                   <div class="col-md-10 pl-4">
                                   <div class="row">
                                       <div class="col-md-5"><strong>Emp Id</strong></div>
                                       <div class="col-md-7"><?php echo ": ".$val['emp_id']; ?></div>
                                   </div>
                                    <div class="row">
                                       <div class="col-md-5"><strong>Office</strong></div>
                                       <div class="col-md-7"><?php echo ": ".$val['office_name']; ?></div>
                                   </div>
                                    <div class="row">
                                       <div class="col-md-5"><strong>Department</strong></div>
                                       <div class="col-md-7"><?php echo ": ".$val['department']; ?></div>
                                   </div>
                                    <div class="row">
                                       <div class="col-md-5"><strong>Designation</strong></div>
                                       <div class="col-md-7"><?php echo ": ".$val['designation']; ?></div>
                                   </div>
                                    <div class="row">
                                       <div class="col-md-5"><strong>Section</strong></div>
                                       <div class="col-md-7"><?php echo ": ".$val['section']; ?></div>
                                   </div>
                                    <div class="row">
                                       <div class="col-md-5"><strong>Location</strong></div>
                                       <div class="col-md-7"><?php echo ": ".$val['location']; ?></div>
                                   </div>
                                   <div class="row">
                                       <div class="col-md-5"><strong>Alternate Email</strong></div>
                                       <div class="col-md-7"><?php echo ": ".$val['email_alt']; ?></div>
                                   </div>
                                   <div class="row">
                                       <div class="col-md-5"><strong>Alternate Mobile No</strong></div>
                                       <div class="col-md-7"> <?php echo ": ".$val['mobile_alt']; ?></div>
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
                      <td><?php echo $val['phone']; ?></td>
                      <!--<td><?php //echo $val['intercom_no']; ?></td>-->
                       
                    </tr>
                     
                    <?php $i++; }  ?>
                  </tfoot>
                </table>
                <?php } else
                {echo '<div class="alert alert-danger alert-dismissable">
                <i class="fa fa-ban"></i>
                <b>Alert!</b>
                Sorry No records available
              </div>' ; } ?>
            </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>