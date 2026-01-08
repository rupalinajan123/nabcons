
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
     <?php echo $page_title; ?>
     <?php if(!empty($arr_data)) { ?>
     <div style="float:right; padding:2px;">
      <a  href="<?php echo $module_url_path; ?>"><button class="btn bg-info margin"><i class="fa fa-user"></i>&nbsp; Users List</button></a>
    </div>  
    <?php } ?>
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
                  <div class="form-group">
                    <label for="exampleInputEmail1">
                    From Email <font color="red">*</font>
                    </label>
<input type="text"  placeholder="From Email" name="from_mail" class="form-control" id="from_mail"  rows="3"  value="<?php  if(!empty($arr_data)&&$arr_data[0]['from_mail']!=''){ echo $arr_data[0]['from_mail']; }else{ echo set_value('from_mail'); } ?>" required>

                    
                      <?php echo form_error('from_mail'); ?>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputPassword1">
                     Mail Body <font color="red">*</font>
                   </label>
                  <textarea placeholder="Mail Body" name="body" class="form-control ckeditor" id="body"  rows="5"  required><?php  if(!empty($arr_data)&&$arr_data[0]['body']!=''){ echo $arr_data[0]['body']; }else{ echo set_value('body'); } ?>  </textarea>
                 
                   <?php echo form_error('body'); ?>
                 </div>

                 <div class="form-group">
                  <label for="exampleInputEmail1">
                    BCC<font color="red">*</font>
                  </label>
                   <input type="text" autocomplete="off" placeholder="BCC" name="bcc" class="form-control" id="bcc"   value="<?php echo !empty($arr_data)&&$arr_data[0]['bcc']!=''?$arr_data[0]['bcc']:set_value('bcc');  ?>" required>
                   <span class="error-red"><?php echo form_error('bcc'); ?></span>
                </div>

             
                 <div class="form-group">
                  <label for="exampleInputEmail1">
                    Attachment <font color="red">*</font>
                  </label>
                  <br/>

                  <input type="file" name="document" id="document" class="form-control">
                

                  <?php if(!empty($arr_data)){ ?>
                  <br/>
                  <a href="<?php echo base_url(); ?>uploads/email_attachment/<?php echo $arr_data[0]['attachment']; ?>" target="_blank">View</a>
                  <input type="hidden" name="old_attachment" id="old_attachment" value="<?php echo $arr_data[0]['attachment']; ?>">
                  <?php } ?>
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