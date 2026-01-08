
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
              <form role="form" method="post" name="master_rate_card_form">
                 
               <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

                <div class="box-body">
                  <div class="form-group row">
                    <div class="col-md-6">
                      <label for="title_english">Category<font color="red">*</font></label>
                      <input placeholder="Category" name="category" class="form-control" id="category" value="<?php  if(!empty($arr_data)&&$arr_data[0]['category']!=''){ echo $arr_data[0]['category']; }else{ echo set_value('category'); } ?>">
                    </div>
                    <div class="col-md-6">
                      <label for="title_english">Position Name<font color="red">*</font></label>
                      <input placeholder="Position Name" name="position_name" class="form-control" id="position_name" value="<?php  if(!empty($arr_data)&&$arr_data[0]['position_name']!=''){ echo $arr_data[0]['position_name']; }else{ echo set_value('position_name'); } ?>">
                    </div>
                  </div>
                  <div class="form-group row">
                    <div class="col-md-6">
                      <label for="title_english">Sector<font color="red">*</font></label>
                      <select name="sector" id="sector" class="form-control" >
                          <option value="">Select Sectors</option>
                          <option value="Agriculture" <?php if(isset($arr_data[0]['sector']) && $arr_data[0]['sector'] == "Agriculture") {echo 'selected' ; }?>>Agriculture</option>
                          <option value="Animal Husbandry" <?php if(isset($arr_data[0]['sector']) && $arr_data[0]['sector'] == "Animal Husbandry") {echo 'selected' ; }?> >Animal Husbandry</option>
                          <option value="Food Processing" <?php if(isset($arr_data[0]['sector']) && $arr_data[0]['sector'] == "Food Processing") {echo 'selected' ; }?>>Food Processing</option>
                          <option value="Infrastructure" <?php if(isset($arr_data[0]['sector']) && $arr_data[0]['sector'] == "Infrastructure") {echo 'selected' ; }?>>Infrastructure (Civil)</option>
                          <option value="Climate Change" <?php if(isset($arr_data[0]['sector']) && $arr_data[0]['sector'] == "Climate Change") {echo 'selected' ; }?>>Climate Change</option>
                          <option value="Socio-Economic Studies" <?php if(isset($arr_data[0]['sector']) && $arr_data[0]['sector'] == "Socio-Economic Studies") {echo 'selected' ; }?>>Socio-Economic Studies</option>
                          <option value="Skills for Livelihood" <?php if(isset($arr_data[0]['sector']) && $arr_data[0]['sector'] == "Skills for Livelihood") {echo 'selected' ; }?>>Skills for Livelihood</option>
                          <option value="Banking" <?php if(isset($arr_data[0]['sector']) && $arr_data[0]['sector'] == "Banking") {echo 'selected' ; }?>>Banking others (kindly mention)</option>
                          <option value="IT Consultancy" <?php if(isset($arr_data[0]['sector']) && $arr_data[0]['sector'] == "IT Consultancy") {echo 'selected' ; }?>>IT Consultancy</option>
                      </select>
                    </div>
                    <div class="col-md-6">
                      <label for="title_english">Specialization<font color="red">*</font></label>
                      <input placeholder="Specialization" name="specialization" class="form-control" id="specialization" value="<?php  if(!empty($arr_data)&&$arr_data[0]['specialization']!=''){ echo $arr_data[0]['specialization']; }else{ echo set_value('specialization'); } ?>">
                    </div>
                  </div>
                  <div class="form-group row">
                    <div class="col-md-6">
                      <label for="title_english">Minimum Experience<font color="red">*</font></label>
                      <input placeholder="Minimum Experience" name="min_experience" class="form-control" id="min_experience" value="<?php  if(!empty($arr_data)&&$arr_data[0]['min_experience']!=''){ echo $arr_data[0]['min_experience']; }else{ echo set_value('min_experience'); } ?>">
                    </div>
                    <div class="col-md-6">
                      <label for="title_english">Minimum Qualification<font color="red">*</font></label>
                      <input placeholder="Minimum Qualification" name="min_qualification" class="form-control" id="min_qualification" value="<?php  if(!empty($arr_data)&&$arr_data[0]['min_qualification']!=''){ echo $arr_data[0]['min_qualification']; }else{ echo set_value('min_qualification'); } ?>">
                    </div>
                  </div>
                  <div class="form-group row">
                    <div class="col-md-6">
                      <label for="title_english">Location<font color="red">*</font></label>
                      <input placeholder="Location" name="location" class="form-control" id="location" value="<?php  if(!empty($arr_data)&&$arr_data[0]['location']!=''){ echo $arr_data[0]['location']; }else{ echo set_value('location'); } ?>">
                    </div>
                    <div class="col-md-6">
                      <label for="title_english">Payment Category<font color="red">*</font></label>
                      <input placeholder="Payment Category" name="payment_category" class="form-control" id="payment_category" value="<?php  if(!empty($arr_data)&&$arr_data[0]['payment_category']!=''){ echo $arr_data[0]['payment_category']; }else{ echo set_value('payment_category'); } ?>">
                    </div>
                  </div>
                  <div class="form-group row">
                    <div class="col-md-6">
                      <label for="title_english">Amount<font color="red">*</font></label>
                      <input placeholder="Amount" name="amount" class="form-control" id="amount" value="<?php  if(!empty($arr_data)&&$arr_data[0]['amount']!=''){ echo $arr_data[0]['amount']; }else{ echo set_value('amount'); } ?>">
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

<script>
   
</script>