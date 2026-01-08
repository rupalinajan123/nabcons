
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
     <?php echo $page_title; ?>
     
     <div style="float:right; padding:2px;">
     <a  href="<?php echo $module_url_path; ?>"><button class="btn bg-info margin">Back </button></a>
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
              <form role="form" method="post" enctype="multipart/form-data" name="career_form">
                 
               <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

                <div class="box-body">

                  <div class="form-group row">
                    <div class="col-md-6">
                      <label for="title_english">Title in English<font color="red">*</font></label>
                      <input placeholder="English Name" name="name_english" class="form-control" id="name_english"  rows="3" value="<?php  if(!empty($arr_data)&&$arr_data[0]['name_english']!=''){ echo $arr_data[0]['name_english']; }else{ echo set_value('name_english'); } ?>">
                    </div>

                    <div class="col-md-6">
                      <label for="title_hindi">Title in Hindi<font color="red">*</font></label>
                      <input placeholder="Hindi name" name="name_hindi" class="form-control" id="name_hindi"  rows="3" value="<?php  if(!empty($arr_data)&&$arr_data[0]['name_hindi']!=''){ echo $arr_data[0]['name_hindi']; }else{ echo set_value('name_hindi'); } ?>">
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