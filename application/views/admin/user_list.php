<?php $this->load->view('admin/admin_sidebar'); ?>
<div class="content-wrapper" style="min-height: 946px;">
    <!-- Content Header (Page header) -->
    <section class="content-header p-3">
      <h1>  Users  
     <?php if($this->uri->segment('3') == 'edit' && $user_info) { ?> 
      <div style="float:right;"><a href="<?php echo base_url(); ?>webmanager/users/all">
        <button class="btn btn-primary margin ">Add New User</button></a></div>
        <?php } ?>
        </h1>
     </section>
    <!-- Main content -->
    <section class="content">
      <div class="row">
          <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="invoice callout ">         
                 <?php if ($this->session->flashdata('error_message') != "" || validation_errors()) { ?>
           <div class="alert alert-danger alert-dismissible"> <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
           <h4><i class="icon fa fa-check"></i> Alert!</h4> <?php echo $this->session->flashdata('error_message'); echo validation_errors();   ?></div>
           <?php } ?>
          <?php if ($this->session->flashdata('success_message') != "") { ?>
          <div class="alert alert-success alert-dismissable">
            <i class="fa fa-ban"></i>
            <button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>
          <b>Alert!</b> <?php echo $this->session->flashdata('success_message'); ?>          </div>
          <?php }  ?>
          
          
              <?php 
         
          if($this->uri->segment('3') == 'edit' && $user_info) {      ?>
            

                   <form action="" method="post"  >
                    <span class="clearfix"> </span>
                    <div class="row">
                   <div class="col-md-6">
                  <strong> Full Name:</strong>  <input type="text" name="full_name" class="form-control" value="<?php echo $user_info[0]['full_name']; ?>">
                    </div>
                    <span class="col-md-6">
                   <strong>Username:</strong>  <input type="text" name="username" class="form-control" readonly="readonly" value="<?php echo $user_info[0]['username']; ?>">
                    </span>
                    <span class="col-md-6">
                    <strong>Password:</strong> <input type="password" name="password" class="form-control"  value="">
                    <small style="color:#F00;">Note: <?php if($user_info[0]['password']) { echo 'Password is already added. Add only if you want to change password.'; }?></small>
                    </span>
                    
                   
                    <span class="col-md-6">
                     <strong>Email:</strong>
                        <input type="email" name="email" class="form-control"  value="<?php echo $user_info[0]['email']; ?>">
                    </span>
                    
                     <span class="col-md-6">
                     <strong>Phone No.</strong>
                     <input type="text" name="phone" id="phone" class="form-control" value="<?php echo $user_info[0]['phone']; ?>">
                     <span class="error" id="err_phone" style="color:red;"></span>
                                <span class="error" id="err_phone_min" style="color:red;"></span>
                                <span class="error" id="err_phone_max" style="color:red;"></span>
                    </span>
          
              
                     
                    <span class="col-md-6">
                    <div>&nbsp;</div>
                      <button type="submit" id="submit1" name="submit"  value="submit" class="btn btn-primary user_forms">Update User</button>
                    </span>
                    <div>&nbsp;</div>
                    </div>
              </form>
                <?php } else { ?>


                <form action="" method="post"  >
                    <div class="row">
                   <span class="col-sm-6">
                   <strong>Full Name:</strong>  <input type="text" name="full_name" class="form-control" value="<?php echo set_value('full_name') ?>">
                    </span>
                    <span class="col-sm-6">
                   <strong>Username:</strong>  <input type="text" name="username" class="form-control"  value="<?php echo set_value('username') ?>">
                    </span>
                    <span class="col-sm-6">
                    <strong>Password:</strong> <input type="password" name="password" class="form-control"  value="">
                    </span>
                    
                   
                    
                      <span class="col-sm-6">
                     <strong>Email:</strong>
                        <input type="email" name="email" class="form-control"  value="<?php echo set_value('email') ?>">
                    </span>
                    
                     <span class="col-md-6">
                     <strong>Phone No.</strong>
                     <input type="text" name="phone" id="phone" class="form-control" value="<?php echo set_value('phone') ?>">
                     <span class="error" id="err_phone" style="color:red;"></span>
                                <span class="error" id="err_phone_min" style="color:red;"></span>
                                <span class="error" id="err_phone_max" style="color:red;"></span>
                    </span>
          
              
 
                    </span>
                    
                    <span class="col-md-4">
                    <div>&nbsp;</div>
                      <button type="submit"   name="submit" value="submit"  class="btn btn-primary user_forms">Add User</button>
             <div>&nbsp;</div>
                    </span>
                  </div>
               </form>
                <?php } ?>
                 <span class="clearfix"> </span>
                <div class="row">
                 <div class="col-md-12">
              <!-- general form elements -->
              <div class="card-primary">
                <div class="card-body table-responsive"> 
                <table id="example3"  class="table table-bordered table-striped"  style="overflow:hidden; ">
          <thead>
            <tr>
              <th>No.</th>
              <th>Full Name</th>
              <th>Username</th>    
              <th>&nbsp;</th>
            </tr>
          </thead>
                    <tbody>
            <?php if(!empty($users)){ $i=1;
              
            foreach($users as $user){                     
              ?>
              <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo ucfirst($user['full_name']); ?></td>
                <td><?php echo $user['username']; ?></td>
                 
                
                <td>
                <?php // print_r($is_superadmin);?>
                  <a href="<?php echo base_url().'webmanager/users/edit/'.$user['id']; ?>" ><button class="btn btn-primary"> Edit</button></a>
                  
                   <?php  if($user['user_status']=="Active"){ ?>
              <a href="<?php echo base_url(); ?>webmanager/users/changeStatus/<?php echo $user['id'].'/'.$user['user_status'] ;?>"><button class="btn btn-success btn-sm" data-toggle="tooltip" title="Active"><span class="fa fa-check"></span></button> </a><?php }
              
              else if($user['user_status']=="Block"){ ?>
              <a href="<?php echo base_url(); ?>webmanager/users/changeStatus/<?php echo $user['id'].'/'.$user['user_status']; ?>"><button class="btn btn-danger btn-sm" data-toggle="tooltip" title="Block"><span class="fa fa-ban"></span></button> </a><?php } ?>
                
                </td>
              </tr>
              <?php } }  ?>
          </tbody>
        </table>
        </div> </div> </div></div>
            </div>
         
          <!-- /.box -->
         </div>
       </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js">