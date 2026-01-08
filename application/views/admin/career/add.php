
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
              <form role="form" method="post" enctype="multipart/form-data" name="career_form" onsubmit="return dateCompare();">
                 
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

                 <div class="form-group row">
                  <div class="col-md-6">
                    <label for="exampleInputEmail1">Document Title English<font color="red">*</font></label>
                     <input type="text" autocomplete="off" placeholder="Document Title English" name="document_name_english" class="form-control" id="document_name_english"   value="<?php echo !empty($arr_data)&&$arr_data[0]['document_name_english']!=''?$arr_data[0]['document_name_english']:set_value('document_name_english');  ?>">
                  </div>

                  <div class="col-md-6">
                    <label for="exampleInputEmail1">Document Title Hindi<font color="red">*</font></label>
                     <input type="text" autocomplete="off" placeholder="Document Title Hindi" name="document_name_hindi" class="form-control" id="document_name_hindi"   value="<?php echo !empty($arr_data)&&$arr_data[0]['document_name_hindi']!=''?$arr_data[0]['document_name_hindi']:set_value('document_name_hindi');  ?>">
                     <span class="error-red"><?php echo form_error('document_name_hindi'); ?></span>
                  </div>
                </div>

                <div class="form-group row">
                  <div class="col-md-6">
                    <label for="date">From Date<font color="red">*</font></label>
                     <input type="date" autocomplete="off" placeholder="Date" name="career_start_date" class="form-control" id="career_start_date" value="<?php echo !empty($arr_data)&&$arr_data[0]['career_start_date']!=''?$arr_data[0]['career_start_date']:set_value('career_start_date');  ?>" required>
                  </div>
                  
                  <div class="col-md-6">
                    <label for="date">To Date<font color="red">*</font></label>
                     <input type="date" autocomplete="off" placeholder="Date" name="career_end_date" class="form-control" id="career_end_date" value="<?php echo !empty($arr_data)&&$arr_data[0]['career_end_date']!=''?$arr_data[0]['career_end_date']:set_value('career_end_date');  ?>" required>
                  </div>
                   </div>

                   <div class="form-group  row">
                  <div class="col-md-6">
                    <label for="link">Link</label>
                    <input type="text" placeholder="URL" name="url" class="form-control" id="url" value="<?php echo !empty($arr_data)&&$arr_data[0]['url']!=''?$arr_data[0]['url']:set_value('url');  ?>"  >
                     <span class="error-red"><?php echo form_error('url'); ?></span>
                  </div>
                  
                  <div class="col-md-6">
                    <label for="url_title_english">Link Title English </label>
                     <input type="text" autocomplete="off" placeholder="Link Title English" name="url_title_english" class="form-control" id="url_title_english"   value="<?php echo !empty($arr_data)&&$arr_data[0]['url_title_english']!=''?$arr_data[0]['url_title_english']:set_value('url_title_english');  ?>" >
                     <span class="error-red"><?php echo form_error('url_title_english'); ?></span>
                  </div>
                  </div>
                 

                <div class="form-group row">
                  

                  <div class="col-md-6">
                    <label for="url_title_hindi">Link Title Hindi </label>
                    <input type="text" autocomplete="off" placeholder="Link Title Hindi" name="url_title_hindi" class="form-control" id="url_title_hindi"   value="<?php echo !empty($arr_data)&&$arr_data[0]['url_title_hindi']!=''?$arr_data[0]['url_title_hindi']:set_value('url_title_hindi');  ?>" >
                     <span class="error-red"><?php echo form_error('url_title_hindi'); ?></span>
                  </div>
                </div>


                <div class="form-group">
                  <label for="document">Upload PDF File<font color="red">*</font> </label>
                  <input type="file" name="document" id="document" class="form-control">
                    <span id="file_error" class="text-danger" style="color: red"></span>
                  <span style="color: red">Note: Please add only PDF File with size upto 2MB</span>
                </div>

                 <?php if(!empty($arr_data)){ ?>
                  <div class="form-group">
                    <label for="ext_doc">Existing Document : </label>
                    <div>
                      <a href="<?php echo base_url(); ?>uploads/career/<?php echo $arr_data[0]['document']; ?>" target="_blank"><?php echo $arr_data[0]['document']; ?></a>
                      <input type="hidden" name="old_document" id="old_document" value="<?php echo $arr_data[0]['document']; ?>">
                    </div>
                  </div>
                <?php } ?>
                
                
                <div class="form-group row">
                  <div class="col-md-6">
                    <label for="employeetypes">Employee Types<font color="red">*</font></label>
                     <select name="employeetypes" class="form-control" id="employeetypes">
                         <option value="">Select Employee Type</option>
                         <option value="Core Contractual Staff (CCS)" <?php if(!empty($arr_data)&&$arr_data[0]['employeetypes']!=''){ if($arr_data[0]['employeetypes']=='Core Contractual Staff (CCS)') { echo 'selected="selected"'; }} else { echo 'Core Contractual Staff (CCS)'; } ?>>Core Contractual Staff (CCS)</option>
                         <option value="Project Based Consulting Staff (PBCS)" <?php if(!empty($arr_data)&&$arr_data[0]['employeetypes']!=''){ if($arr_data[0]['employeetypes']=='Project Based Consulting Staff (PBCS)') { echo 'selected="selected"'; }} else { echo 'Project Based Consulting Staff (PBCS)'; } ?>>Project Based Consulting Staff (PBCS)</option>
                         
                     </select>
                     <span class="error-red"><?php echo form_error('employeetypes'); ?></span>
                  </div>

                  <div class="col-md-6">
                    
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
    function dateCompare()
    {
      var fromDate=$("#career_start_date"). val();
      var toDate=$("#career_end_date"). val();
      if (fromDate != '' || fromDate !=null && toDate != '' || toDate !=null) 
        {
            if(toDate < fromDate)
            {
                alert("To Date should be Greater than From Date");
                return false;
            }
            else
            {
                return true;
            }
        }
    }
</script>