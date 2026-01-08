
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
                      State Name <font color="red">*</font>
                    </label>
                    <input type="text" placeholder="Enter State Name"  value="<?php echo !empty($arr_data)&&$arr_data[0]['name']!=''?$arr_data[0]['name']:set_value('name'); ?>"  name="name" class="form-control" id="name">
                    
                     <span class="error-red">
                      <?php echo form_error('name'); ?></span>
                  </div>

                  <div class="col-md-6">
                    <label for="exampleInputEmail1">
                      Country <font color="red">*</font>
                    </label>
                    <select name="country_id" class="form-control">
                          <option value="">--Select Country--</option>
                           <?php foreach ($countries_info as $key => $value): ?>
                              <?php if($value['id'] == $arr_data[0]['country_id']) { ?>
                                <option value="<?php echo $value['id']; ?>" selected><?php echo $value['name']; ?></option>
                              <?php } else { ?>
                                <option value="<?php echo $value['id']; ?>"><?php echo $value['name']; ?></option>
                              <?php } ?>
                           <?php endforeach ?>

                    </select>
                    <span class="error-red">
                      <?php echo form_error('country_id'); ?></span>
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