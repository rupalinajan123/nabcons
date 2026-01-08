
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
     <?php echo $page_title; ?>

     <div style="float:right; padding:2px;">
       <a  href="<?php echo $module_url_path; ?>"><button class="btn bg-info margin">Back</button></a>
     </div>  

   </h1>
 </section>
 <span class="clearfix"> </span>
 <!-- Main content -->
 <section class="content">
  <div class="container-fluid">
    <div class="row">
      <!-- left column -->
      <div class="col-md-12">
        <!-- general form elements -->
        <div class="box box-primary">
          <?php $this->load->view('admin/layout/admin_alert'); ?>
          <div class="card card-primary card-outline">
            <div class="card-body  table-responsive">
              <form role="form" method="post" enctype="multipart/form-data">

               <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

               <div class="box-body">
                <div class="form-group row">
                	<div class="col-md-6">
                      <label for="exampleInputEmail1">
                        Full Name<font color="red">*</font>
                      </label>
                      <input type="text" placeholder="Full Name"  value="<?php echo !empty($user_info)&&$user_info[0]['full_name']!=''?$user_info[0]['full_name']:set_value('full_name'); ?>"  name="full_name" class="form-control" id="full_name"   required="">
    
                      <span class="error-red">
                        <?php echo form_error('full_name'); ?></span>
                      </div>
                      <div class="col-md-6">
                        <label for="exampleInputPassword1">
                          Email <font color="red">*</font>
                        </label>
                        <input type="email" placeholder="Email"  value="<?php echo !empty($user_info)&&$user_info[0]['email']!=''?$user_info[0]['email']:set_value('email'); ?>"  name="email" class="form-control" id="email"   required="">
    
                        <span class="error-red">
                         <?php echo form_error('email'); ?></span>
                       </div>
					</div>
                    
                   <div class="form-group row">
                   <div class="col-md-6">
                    <label for="exampleInputPassword1">
                     Mobile Number<font color="red">*</font>
                   </label>
                   <input type="text" placeholder="Mobile Number"  value="<?php echo !empty($user_info)&&$user_info[0]['phone']!=''?$user_info[0]['phone']:set_value('phone'); ?>"  name="phone" class="form-control numberOnlyValidation notAllowedZero" id="phone" minlength="7"  maxlength="12" required="">
                   <span class="error-red">
                     <?php echo form_error('description_english'); ?></span>
                   </div>


                   <div class="col-md-6">
                    <label for="exampleInputPassword1">
                     Username <font color="red">*</font>
                   </label>
                   <input type="text" placeholder="username"  value="<?php echo !empty($user_info)&&$user_info[0]['username']!=''?$user_info[0]['username']:set_value('username'); ?>" <?php if( !empty($user_info) && $user_info[0]['username']!=''){ ?> readonly  <?php } ?>  name="username" class="form-control spaceNotAllowed" id="username"   required=""  >
                   <span class="error-red">
                     <?php echo form_error('username'); ?></span>

                   </div>
                   </div>
                   
                   <div class="form-group row">
                   <div class="col-md-6">
                    <label for="exampleInputPassword1">
                     Password 
                      <?php if( empty($user_info) ){ ?> 
                     <font color="red">*</font> <?php } ?>
                   </label>
                   <div class="input-group">
                     <input type="password" placeholder="Password"   name="password" class="form-control spaceNotAllowed" id="password">

                     <span class="input-group-text toggle-password"><i class="fa fa-eye"></i></span>
                  </div>
                   <?php if(!empty($user_info)){ ?> <span class="error-red">*</span> If you want to change the password, please fill above textbox.  <?php } ?>
                   <span class="error-red">
                     <?php echo form_error('password'); ?></span>

                   </div>
                    <div class="col-md-6">
                    <label for="exampleInputPassword1">
                     Confirm Password    <?php if( empty($user_info) ){ ?> 
                     <font color="red">*</font> <?php } ?>
                   </label>
                   <input type="password" placeholder="Confirm Password"   name="cpassword" class="form-control spaceNotAllowed" id="cpassword"   >
                  
                   <span class="error-red">
                     <?php echo form_error('cpassword'); ?></span>

                   </div>
                   <div class="col-md-6">
                    <label for="exampleInputEmail1">
                      User Role  <font color="red">*</font>
                    </label>
                    <select name="user_role" id="user_role" class="form-control" required="">
                      <option value="User">User </option>
                      <option value="Admin">Admin</option>
                    </select>
                    <span class="error-red"><?php echo form_error('blog_date'); ?></span>
                  </div>
                  </div>
                  
                  <div class="form-group row">
                   <div class="col-md-6">
                    <label for="emp_id">
                     Employee Id <font color="red">*</font>
                   </label>
                   <input maxlength="5" type="text" placeholder="Employee Id" value="<?php echo set_value('emp_id', (isset($user_info) && !empty($user_info)) ? $user_info[0]['emp_id'] : '') ?>" name="emp_id" class="form-control numberOnlyValidation" id="emp_id"   required="">
                   <span class="error-red">
                     <?php echo form_error('emp_id'); ?></span>

                   </div>
                   </div>

                     <div class="row">
            <div class="col-xs-12 col-md-12 col-sm-12">

              <div class="box-body table-responsive">
                <table id="tblusers" class="table table-bordered table-striped" style="width: 50%;">
                  <thead>
                    <tr>
                      <th>Module Name</th>
                      <th>Permissions</th>
                    </tr>
                   <!-- <tr>
                      <th></th>
                       <th>Add <input type="checkbox" name="is_view_all"
                        id="is_view_all">  </th> 
                         <th width="2%">Publish<input type="checkbox" name="is_publish_all" 
                          id="is_publish_all"> </th> 
                      
                    </tr>-->
                  </thead>
                  <tbody>
                    <?php foreach ($module_list as $k => $v) { ?>
                    <tr>
                      <td><?php echo $v['module_name'] ?></td>
                    
                      <td><input type="checkbox" name="is_view[]" class="v_check is_view_<?php echo $v['id'] ?> checkboxView" data-id="<?php echo $v['id'] ?>"   <?php if(!empty($user_info) && $user_info[0]['permission'] && in_array($v['id'],explode(',',$user_info[0]['permission']))){  ?>  checked="checked" <?php  }  ?>    value="<?php echo $v['id']; ?>"></td>
                     
                      <?php /*?><td><input type="checkbox" name="is_publish[]"  class="is_chk uc_<?php echo $v['id'] ?> checkboxPublish "  <?php if(!empty($user_permission) && @$user_permission[0]['is_publish']!=''){  if(in_array($v['id'],explode(',',$user_permission[0]['is_publish']))){ ?>  checked="checked" <?php }  }  ?>    data-id="<?php echo $v['id'] ?>"  value="<?php echo $v['id']; ?>"></td><?php */?>
                     
                      
                    </tr>
                    <?php }?>
                  </tbody>
                </table>
                <div id="permission_error"></div>
              </div>

            </div>
          </div>
                </div>

                <div class="box-footer">
                  <button type="submit" class="btn btn-primary sub_but" name="submit"  value="submit" >Submit</button>
                </div></div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div> 