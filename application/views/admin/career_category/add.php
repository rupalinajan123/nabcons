
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
     <?php echo $page_title; ?>
     <?php if(!empty($arr_data)) { ?>
     <div style="float:right; padding:2px;">
      <a  href="<?php echo $module_url_path; ?>/add"><button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp; <?php echo $page_title; ?></button></a>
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
                    <div class="row">
                        <div class="col-md-4">
                          <input type="text" name="english_title"  class="form-control" id="english_title" required placeholder="English Title">                   
 
                        </div>
                        <div class="col-md-4">
                          <input type="text" name="hindi_title"  class="form-control" id="hindi_title" required placeholder="Hindi Title">  
                        </div>
                        <div class="col-md-4">
                          <input type="file" name="image[]" class="form-control imagecls" required/>
                            <a href="javascript:void(0);" class="btn btn-success append"><span class="fa fa-plus"></span></a> 
                    <span class="file_error_image"></span>
                        </div>
                    </div>
                  </div>


                  <div class="form-group">
                    <label for="exampleInputEmail1">
                      Category Title<font color="red">*</font>
                    </label>
<textarea placeholder="English Tender" name="category_title" class="form-control" id="category_title"  rows="3"  required><?php  if(!empty($arr_data)&&$arr_data[0]['category_title']!=''){ echo $arr_data[0]['category_title']; }else{ echo set_value('category_title'); } ?>
</textarea>
                    
                      <?php echo form_error('category_title'); ?>
                  </div>
                   
 

                 <div class="form-group">
                  <label for="exampleInputEmail1">
                    Image <font color="red">*</font>
                  </label>
                  <br/>

                  <input type="file" name="career_image" id="career_image" class="form-control">

                  <?php if(!empty($arr_data)){ ?>
                  <br/>
                   <img src="<?php echo base_url(); ?>uploads/career/<?php echo $arr_data[0]['career_image']; ?>"  width="50%"/>
                 
                  <input type="hidden" name="old_image" id="old_image" value="<?php echo $arr_data[0]['career_image']; ?>">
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