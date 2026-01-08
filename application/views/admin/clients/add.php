
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
     <?php echo $page_title; ?>
     
     <div style="float:right; padding:2px;">
     <a  href="<?php echo $module_url_path; ?>"><button class="btn bg-info margin">&nbsp; Back </button></a>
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
              <form role="form" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
                 
               <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

                <div class="box-body">
                 <div class="row col-md-12">
                  <div class="col-md-6">
                      <div class="form-group">
                      <label for="document">Upload Image File<font color="red">*</font></label>
 
                      <input type="file" name="image" id="image" class="form-control checkSize uploadImage" accept=".png,.jpg,.jpeg,.PNG,.JPEG,.JPG">
                      <small style="color:red">Note: Please upload image of 250 X 180 resolution.</small>
                    
                      <span id="image_error"  class="text-danger"  style="color: red"></span>
                      <span class="text-danger" id="image_error" style="display:none"></span>
                      </div>
                  </div>
                

                  <div class="col-md-6">
                       <div class="form-group">
                      <label for="document">Select Category<font color="red">*</font></label>
                       <select name="category" id="category" class="form-control" required="">
                        <?php if(!empty($arr_cat)){ 
                          foreach ($arr_cat as $key => $value) { ?>
                             <option value="<?php echo $value['id']; ?>"  ><?php echo $value['name_english']; ?></option>
                        <?php   }
                          ?>

                        <?php } ?>

                         
                       </select>
                       </div>  
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                    <label for="link">Client Official Website URL<font color="red">*</font></label>
                    <input type="text" placeholder="https://example.com" name="url" class="form-control " id="url" pattern="http(s?)(:\/\/)((www.)?)(([^.]+)\.)?([a-zA-z0-9\-_]+)(.com|.net|.gov|.org|.in|.uk|.de|.ch)(\/[^\s]*)?" value="<?php echo set_value('url'); ?>"  >
                     <span class="error-red"><?php echo form_error('url'); ?></span>
                     <span class="text-danger" id="url_error" style="display:none"></span>
                  </div>
                   </div>
                

              </div>

              <div class="box-footer">
                <button type="submit" class="btn btn-primary sub_but" name="submit"  value="submit" >Submit</button>
              </div></div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</div>



<script>
function validateForm() 
{
     
    $("#image_error").hide();
    $("#url_error").hide();
    
  var image = $('#image').val();
 
  if (image == '' || image ==null) 
  {
    $('#image_error').text('Please Choose Image.');
    $( "#image" ).focus();
    $('#image_error').show();
    return false;
  }

  
  var url = $('#url').val();
  if (url == '' || url ==null) 
  {
    $('#url_error').text('Please Enter URL.');
    $( "#url" ).focus();
    $('#url_error').show();
    return false;
  }

   
}

  
  
  
 
  

</script>