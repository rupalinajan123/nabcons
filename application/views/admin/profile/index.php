<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1><?php echo $page_title; ?></h1>
          </div>
          <!--<div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">User Profile</li>
            </ol>
          </div>-->
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-3">

            <!-- Profile Image -->
            <div class="card card-primary card-outline">
              <div class="card-body box-profile">
                <div class="text-center">
                <?php if(isset($record) && !empty($record) && $record['photo']){ ?>
                  <img src="<?php echo base_url();?>assets/uploads/admin/user_image/<?php echo $record['photo']; ?>" height="128" width="128">
                <?php }else{ ?>
                	<img src="<?php echo base_url();?>assets/uploads/admin/user_image/user_dummy.png" height="128" width="128">
                <?php } ?>       
                </div>

                <h3 class="profile-username text-center"><?php echo $record['full_name']; ?></h3>

                <p class="text-muted text-center"><?php echo $record['designation']; ?></p> 
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->

            <!-- About Me Box -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">About</h3>
              </div>

              <!-- /.card-header -->
              <div class="card-body">
              	<strong><i class="fas fa-map-marker-alt mr-1"></i> Location</strong>

                <p class="text-muted"><?php echo $record['location']; ?></p>

                <hr>
                
                <strong><i class="fas fa-book mr-1"></i> Department</strong>

                <p class="text-muted">
                  <?php echo $record['department']; ?>
                </p> 
                <hr> 

                <strong><i class="fas fa-pencil-alt mr-1"></i> Section</strong>

               <p class="text-muted">
                  <?php echo $record['section']; ?>
                </p> 
                <hr>

                <strong><i class="far fa-file-alt mr-1"></i> Office</strong>

                <p class="text-muted"> 
                  <?php echo $record['office_name']; ?>
                </p>
                
                <hr />
                <a href="<?php echo base_url(); ?>webmanager/employee_master/user_directory/1/office" class="btn btn-primary btn-block"><b>Search Employee</b></a><br/>
                <a href="<?php echo base_url(); ?>webmanager/profile/changepass" class="btn btn-info btn-block"><b>Change Password</b></a> 
                <!--<a href="#" class="btn btn-primary btn-block" data-toggle="modal" data-target="#modal-loc-search"><b>Search Employee</b></a>-->
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
          <div class="col-md-9">
          <div class="col-md-12">
          <div class="box box-primary">
          <?php  /*?><?php $this->load->view('admin/layout/admin_alert'); ?><?php */ ?>
           <?php if ($this->session->flashdata('error_message') != "")  { ?>
                <div class="alert alert-danger alert-dismissable p-10" style="margin: 10px;">
                  <i class="fa fa-ban"></i>
                  <button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>
                  <b>Alert!</b> <?php echo $this->session->flashdata('error_message'); ?>          </div>
                  <?php } else if ($this->session->flashdata('success_message') != "" && empty($upload_errors)) { ?>
                  <div class="alert alert-success alert-dismissable" style="margin: 10px;">
                    <i class="fa fa-check"></i>
                    <button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>
                    <b>Success!</b> <?php echo $this->session->flashdata('success_message'); ?>          </div>
                    <?php }  ?>
        
          <div class="card card-primary card-outline">
            <div class="card-body  table-responsive">
              <form role="form" method="post" enctype="multipart/form-data">

               <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

               <div class="box-body">
               
               <div class="form-group row">
                	<div class="col-md-6">
                      <label for="emp_id">Employee ID<font color="red">*</font></label>
                      <input type="text" name="emp_id" id="emp_id" placeholder="Employee Id" value="<?php echo set_value('emp_id', (isset($record) && !empty($record)) ? $record['emp_id'] : '') ?>"  class="form-control" readonly="readonly"   required="">
    
                      <span class="error-red"><?php echo form_error('emp_id'); ?></span>
                      </div>
                      <div class="col-md-6">
                        <label for="emp_id">Email ID<font color="red">*</font></label> 
                        <input type="email" name="email" id="email" placeholder="Email ID" value="<?php echo set_value('email', (isset($record) && !empty($record)) ? $record['email'] : '') ?>"  class="form-control"    required="" readonly="readonly">
    
                        <span class="error-red"><?php echo form_error('email'); ?></span>
                       </div>
					</div>
                    
                <div class="form-group row">
                	<div class="col-md-6">
                      <label for="emp_id">Full Name<font color="red">*</font></label> 
                       <input type="text" name="full_name" id="full_name" placeholder="Full Name" value="<?php echo set_value('full_name', (isset($record) && !empty($record)) ? $record['full_name'] : '') ?>"  class="form-control"    required=""> 
                      <span class="error-red"><?php echo form_error('full_name'); ?></span>
                      </div>
                      <div class="col-md-6">
                        <label for="emp_id">Photo</label> 
                           <div class="custom-file">
                         <input class="custom-file-input imageUpload checkSize"  id="photo" name="photo" type="file" />
                         <span class="text-danger"></span>
                         <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                        <span class="error-red "><br/><?php if(isset($upload_errors) && isset($upload_errors['photo'])) { echo $upload_errors['photo']; }  ?></span>
                          <small style="color:red"><br/>Note: Please upload PNG/JPG/JPEG in size range 100KB to 2MB</small>
                      </div>
                       </div>
					</div> 
                    
                    <div class="form-group row">
                	<div class="col-md-6">
                      <label for="emp_id">Designation<font color="red">*</font></label> 
                      <select class="form-control"   name="designation" id="designation">
                        <option value="">Select Designation</option>
                        <?php if(!empty($arr_designation)){  
                          foreach($arr_designation as $key => $value){ ?>
                          <option value="<?php echo isset($value['title'])&&$value['title']!=''?$value['title']:''; ?>"   <?php     if(isset($record) && !empty($record) && $record['designation']== $value['title']) {   ?> selected="selected" <?php } ?>   ><?php echo isset($value['title'])&&$value['title']!=''?$value['title']:''; ?></option>

                        <?php } } ?>
                      </select>
                       <!-- <input type="text" name="designation" id="designation" placeholder="Designation" value="<?php echo set_value('designation', (isset($record) && !empty($record)) ? $record['designation'] : '') ?>"  class="form-control"    required="">  -->
                      <span class="error-red"><?php echo form_error('designation'); ?></span>
                      </div>
                      <div class="col-md-6">
                      <label for="emp_id">Alternate Email ID</label> 
                       <input type="text" name="email_alt" id="email_alt" placeholder="Alternate Email" value="<?php echo set_value('email_alt', (isset($record) && !empty($record)) ? $record['email_alt'] : '') ?>"  class="form-control"> 
                      <span class="error-red"><?php echo form_error('email_alt'); ?></span>
                      </div>
					</div>
                    
                    <div class="form-group row">
                	<div class="col-md-6">
                      <label for="telephone">Telephone Number</label>
                      <input type="text" name="telephone" id="telephone" placeholder="Telephone Number" value="<?php echo set_value('telephone', (isset($record) && !empty($record)) ? $record['telephone'] : '') ?>" 
                       class="form-control numberOnlyValidation">
    
                      <span class="error-red"><?php echo form_error('telephone'); ?></span>
                      </div>
                      <div class="col-md-6">
                        <label for="intercom">Intercom</label> 
                        <input type="text" name="intercom_no" id="intercom_no" placeholder="Intercom" value="<?php echo set_value('intercom_no', (isset($record) && !empty($record)) ? $record['intercom_no'] : '') ?>"  class="form-control numberOnlyValidation">
    
                        <span class="error-red"><?php echo form_error('intercom_no'); ?></span>
                       </div>
					</div>
                    
                    <div class="form-group row">
                	<div class="col-md-6">
                      <label for="phone">Mobile Number<font color="red">*</font></label>
                      <input type="text" name="phone" id="phone" placeholder="Mobile Number" value="<?php echo set_value('phone', (isset($record) && !empty($record)) ? $record['phone'] : '') ?>"  class="form-control numberOnlyValidation notAllowedZero"    required="">
    
                      <span class="error-red"><?php echo form_error('phone'); ?></span>
                      </div>
                      <div class="col-md-6">
                        <label for="intercom">Alternate Mobile Number</label> 
                        <input type="text" name="mobile_alt" id="mobile_alt" placeholder="Mobile Number" value="<?php echo set_value('mobile_alt', (isset($record) && !empty($record)) ? $record['mobile_alt'] : '') ?>"  class="form-control  numberOnlyValidation notAllowedZero">
    
                        <span class="error-red"><?php echo form_error('mobile_alt'); ?></span>
                       </div>
					</div>
                    
                    <div class="form-group row">
                	<div class="col-md-6">
                      <label for="office">Office<font color="red">*</font></label> 
                      <select name="office" id="office" class="form-control">
                      	<option value="">-- Select --</option> 
                        
                        <?php foreach($office_list_co as $rec1): ?>
              <option value="<?php echo $rec1['id']; ?>" <?php echo set_select('office', $rec1['id']); ?> <?php if(isset($record['office']) && $record['office'] == $rec1['id']): ?> selected="selected" <?php endif; ?>><?php echo $rec1['title']; ?></option>
            <?php endforeach; ?>  
                       <?php foreach($office_list as $rec): ?>
							<option value="<?php echo $rec['id']; ?>" <?php echo set_select('office', $rec['id']); ?> <?php if(isset($record['office']) && $record['office'] == $rec['id']): ?> selected="selected" <?php endif; ?>><?php echo $rec['title']; ?></option>
						<?php endforeach; ?>  
					</select>
    
                      <span class="error-red"><?php echo form_error('office'); ?></span>
                      </div>
                      <div class="col-md-6">
                          <?php //print_r($record); ?>
                       <span id="ajaxdepartment">
                            <label for="department">Department/Verticals<font color="red"></font></label>
                            <select id="department" class="form-control" name="department">
                                <option value="">--Select Department--</option>
                                <?php foreach($corpo_office_data as $data) {  ?>
                                <option value="<?php echo $data["title"];  ?>"     <?php  if(isset($record['department']) && $record['department'] == $data['title']){ echo 'selected="selected"' ;   } ?> ><?php echo $data["title"];  ?></option>
                                <?php } ?>
                            </select>
                        </span>
                        <span class="error-red"><?php echo form_error('department'); ?></span>
                       </div>
					</div>
                    
                    <div class="form-group row">
                	<div class="col-md-6">
                      <label for="section">Section<font color="red">*</font></label>
                      <input type="text" name="section" id="section" placeholder="Section" value="<?php echo set_value('section', (isset($record) && !empty($record)) ? $record['section'] : '') ?>"  class="form-control"    required="">
    
                      <span class="error-red"><?php echo form_error('section'); ?></span>
                      </div>
                      <div class="col-md-6">
                        <label for="location">Location<font color="red">*</font></label> 
                        <input type="text" name="location" id="location" placeholder="Location" value="<?php echo set_value('location', (isset($record) && !empty($record)) ? $record['location'] : '') ?>"  class="form-control"    required="">
    
                        <span class="error-red"><?php echo form_error('location'); ?></span>
                       </div>
					</div>
				
            	</div>
                <div class="box-footer pull-right">
                  <button type="submit" class="btn btn-primary sub_but" name="submit"  value="submit" >Save</button>
                </div>
                </form>
          </div>
                </div>

                </div>
              
            </div>
        
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  
	<!--Location modal Popup Box-->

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
                    <select  class="form-control" >
                     <!--  onchange="getValueofoffice(this.value);" -->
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
                     <select  class="form-control" class="" >
                     <!--  onchange="getValueofCorpoffice(this.value);" -->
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
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->
      
     
      
      <form id="myform" action="" method="post"></form>
      
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<!-- <script>
$(document).ready(function(){
 $('#office').change(function(){
  var office = $('#office').val();
  if(office != '')
  {
   $.ajax({
    url:"<?php echo base_url(); ?>webmanager/profile/getcorporateoffice",
    method:"POST",
    data:{office:office},
    success:function(data)
    {
        console.log(data);
        
        $('#ajaxdepartment').empty();
        $('#ajaxdepartment').html(data);
    }
   });
  }
  else
  {
   $('#department').html('<option value="">Select Department</option>');
   
  }
 }); 
});



</script> -->