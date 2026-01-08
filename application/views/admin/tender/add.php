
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
              <form role="form" method="post" enctype="multipart/form-data" name="tender_form" id="tender_form">
                 
               <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

                <div class="box-body">

                  <div class="form-group row">
                    <div class="col-md-6">
                      <label for="title_english">Title in English<font color="red">*</font></label>
                      <textarea name="name_english" class="form-control" id="name_english"  rows="3"   placeholder="Title in English"><?php if(!empty($arr_data)&&$arr_data[0]['name_english']!=''){ echo $arr_data[0]['name_english']; }else{ echo
                       set_value('name_english'); } ?></textarea>
                    </div>
                    
                    <div class="col-md-6">
                      <label for="title_hindi">Title in Hindi<font color="red">*</font></label>
                      <textarea name="name_hindi" class="form-control" id="name_hindi"  rows="3"   placeholder="Title in Hindi"><?php if(!empty($arr_data)&&$arr_data[0]['name_hindi']!=''){ echo $arr_data[0]['name_hindi']; }else{ echo
                       set_value('name_hindi'); } ?></textarea>
                     </div>
                  </div>

                 <div class="form-group row">
                  <div class="col-md-6">
                    <label for="start_date">Start Date<font color="red">*</font></label>
                     <input type="date" placeholder="Start date" name="start_date" class="form-control" id="start_date"   value="<?php echo !empty($arr_data)&&$arr_data[0]['start_date']!=''?$arr_data[0]['start_date']:set_value('start_date'); ?>" onchange="set_date()">
                  </div>

                  <div class="col-md-6">
                    <label for="end_date">End Date<font color="red">*</font></label>
                    <input type="date"  placeholder="End Date" name="end_date" class="form-control" id="end_date" value="<?php echo !empty($arr_data)&&$arr_data[0]['end_date']!=''?$arr_data[0]['end_date']:set_value('end_date');?>" onchange="set_date()">
                    <span id="end_dt_error" style="color: red"></span>
                  </div>
                </div>


                <div class="form-group row">
                  <div class="col-md-6">
                  <label for="document">Upload PDF File<font color="red">*</font></label>
                  <input type="file" name="document" id="document" class="form-control checkSize">
                  <label  class="text-danger" ></label><br/>
                  <span id="file_error " style="color: red"></span>
                  <span style="color: red">Note: Please add only PDF File with size upto 2MB</span>
                </div>

                <div class="col-md-6">
                 <?php if(!empty($arr_data)){ ?>
                  <div class="form-group">
                    <label for="ext_doc">Existing Document : </label>
                    <div>
                      <a href="<?php echo base_url(); ?>uploads/tender/<?php echo $arr_data[0]['document']; ?>" target="_blank"><?php echo $arr_data[0]['document']; ?></a>
                      <input type="hidden" name="old_document" id="old_document" value="<?php echo $arr_data[0]['document']; ?>">
                    </div>
                  </div>
                  <?php } ?>
                </div>
              </div>

                <div class="form-group">
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="add_in_whats_new" <?php echo !empty($arr_data)&&$arr_data[0]['add_in_whats_new'] =='yes'? 'checked': '';?> >
                    <label class="form-check-label" for="exampleCheck1">Add in Whats New</label>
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

<script type="text/javascript">

 
</script>


