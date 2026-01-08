<style type="text/css">
   .field-icon {
  float: right;
  margin-left: -25px;
  margin-top: -25px;
  position: relative;
  z-index: 2;
}

.container{
  padding-top:50px;
  margin: auto;
}
</style>
<div class="content-wrapper" style="min-height: 946px;">
   <!-- Content Header (Page header) -->
   <section class="content-header p-3">
      <h1>
         <?php echo $module_title; ?>
      </h1>
   </section>
   <span class="clearfix"> </span>
   <?php $back = $this->uri->segment(3);?>
   <!-- Main content -->
   <section class="content">
   <div class="container-fluid">
      <div class="row">
         <!-- left column -->
         <div class="col-md-12">
            <!-- general form elements -->
            <div class="card card-primary card-outline">
               <div class="card-body table-responsive" style="overflow:hidden;">
                  <?php 
                     if ($msg != "" || validation_errors()!="" )
                           { ?> 
                  <div class="alert alert-danger alert-dismissible">
                     <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                     <h4><i class="icon fa fa-ban"></i> Alert!</h4>
                     <?php echo validation_errors();  echo $msg;?>
                  </div>
                  <?php } ?>
                  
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
                    
                  <div class="card-body  table-responsive">
                     <form role="form" method="post" enctype="multipart/form-data">
                          <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                        <div class="form-group row">
                           <div class="col-md-3">
                              <label for="emp_id">Old Password<font color="red">*</font></label>
                           </div>
                           <div class="col-md-6">
                              <input type="password" class="form-control" placeholder="Old Password" autofocus name="oldusername" id="old_password">
                              <span class="fa fa-fw fa-eye field-icon" onclick="viewOldPassword()"></span>
                           </div>
                        </div>
                        <div class="form-group row">
                           <div class="col-md-3">
                              <label for="emp_id">New Password<font color="red">*</font></label>
                           </div>
                           <div class="col-md-6">
                              <input type="password" class="form-control" placeholder="New Password" name="newpassword" id="password">
                              <span class="fa fa-fw fa-eye field-icon" onclick="viewNewPassword()"></span>
                              
                           </div>
                        </div>
                        <div class="form-group row">
                           <div class="col-md-3">
                              <label for="emp_id">Confirm New Password<font color="red">*</font></label>
                           </div>
                           <div class="col-md-6">
                              <input type="password" class="form-control" placeholder="Confirm Password" name="conpassword" id="confirm_password">
                              <span class="fa fa-fw fa-eye field-icon" onclick="viewConfirmPassword()"></span>
                           </div>
                        </div>

                         <input type="hidden" name="form_type" value="changepass_form" />
                  <div class="form-group row">
                  <div class="col-md-3"></div>
                  <div class="col-md-6">
                  <button type="submit" class="btn btn-primary sub_but" name="submit"  value="submit" >Save</button>
                  </div>

                  
                  </div>
                 
                  </div>
               </div>
            </div>
            </form>
            </p>
         </div>
      </div>
   </div>
</div>
<!-- /.box -->

<script type="text/javascript">
   function viewOldPassword() {
      var x = document.getElementById("old_password");
      if (x.type === "password") {
         x.type = "text";
      } else {
         x.type = "password";
      }
   }

   function viewNewPassword() {
      var x = document.getElementById("password");
      if (x.type === "password") {
         x.type = "text";
      } else {
         x.type = "password";
      }
   }

   function viewConfirmPassword() {
      var x = document.getElementById("confirm_password");
      if (x.type === "password") {
         x.type = "text";
      } else {
         x.type = "password";
      }
   }
</script>