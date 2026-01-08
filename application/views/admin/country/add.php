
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
              <form role="form" method="post">
                 
               <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

                <div class="box-body">
                  <div class="form-group row">
                    <div class="col-md-6">
                      <label for="exampleInputEmail1">
                        Sort Name <font color="red">*</font>
                      </label>
                      <input type="text" placeholder="Enter Sort Name"  value="<?php echo !empty($arr_data)&&$arr_data[0]['sortname']!=''?$arr_data[0]['sortname']:set_value('sortname'); ?>"  name="sortname" class="form-control" id="sortname">
                      
                       <span class="error-red">
                        <?php echo form_error('sortname'); ?></span>
                    </div>

                    <div class="col-md-6">
                      <label for="exampleInputEmail1">
                       Country Name <font color="red">*</font>
                      </label>
                      <input type="text" placeholder="Enter Country Name"  value="<?php echo !empty($arr_data)&&$arr_data[0]['name']!=''?$arr_data[0]['name']:set_value('name'); ?>"  name="name" class="form-control" id="name">
                      
                       <span class="error-red">
                        <?php echo form_error('name'); ?></span>
                    </div>
                  </div>


                  <div class="form-group row">
                    <div class="col-md-6">
                      <label for="exampleInputEmail1">
                        Phone Code <font color="red">*</font>
                      </label>
                      <input type="number" placeholder="Enter Phone Code"  value="<?php echo !empty($arr_data)&&$arr_data[0]['phonecode']!=''?$arr_data[0]['phonecode']:set_value('phonecode'); ?>"  name="phonecode" class="form-control" id="phonecode" >
                      
                       <span class="error-red">
                        <?php echo form_error('phonecode'); ?></span>
                    </div>
                  </div>

                </div>

              <div class="box-footer">
                <button type="submit" class="btn btn-primary sub_but" name="submit"  value="submit" >Submit</button>
              </div>
            </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</div>