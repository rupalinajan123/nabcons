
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
              <form role="form" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
                 
               <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

                <div class="box-body">
                    
                <div class="form-group row">
                  <div class="col-md-6">
                    <label for="exampleInputEmail1">Title English<font color="red">*</font></label>
                     <input type="text" autocomplete="off" placeholder="Title English" name="title_english" class="form-control" id="title_english" value="<?php echo $arr_data[0]['title_english'];?>">
                     <span class="error-red"><?php echo form_error('title_english'); ?></span>
                     <span class="text-danger" id="title_english_error" style="display:none"></span>
                  </div>

                  <div class="col-md-6">
                    <label for="exampleInputEmail1">Title Hindi<font color="red">*</font></label>
                     <input type="text" autocomplete="off" placeholder="Title Hindi" name="title_hindi" class="form-control" id="title_hindi" value="<?php echo $arr_data[0]['title_hindi'];?>">
                     <span class="error-red"><?php echo form_error('title_hindi'); ?></span>
                     <span class="text-danger" id="title_hindi_error" style="display:none"></span>
                  </div>
                </div>
                
                
                <div class="form-group row">
                  <div class="col-md-6">
                    <label for="year">Year<font color="red">*</font></label>
                    <input type="text" placeholder="Year" name="year" class="form-control" id="year" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');" pattern="[0-9]{4}" value="<?php echo $arr_data[0]['year'];?>">
                     <span class="error-red"><?php echo form_error('year'); ?></span>
                     <span class="text-danger" id="year_error" style="display:none"></span>
                  </div>
                  
                  <div class="col-md-6">
                      <label for="document">Upload Image<font color="red"></font></label>
                      <input type="file" name="image" id="image" class="form-control checkSize uploadImage" accept=".png,.jpg,.jpeg,.PNG,.JPEG,.JPG">
                     <span class="text-danger" id="image_error"  ></span><br/>
                      <span id="image_error" style="color: red"></span>
                       <small class="text-danger">Note: Please add only png/jpg/jprg with size 2mb File</small>
                      
                      <?php if(!empty($arr_data)){ ?>
                  <div class="form-group">
                    <label for="ext_doc">Existing Image : </label>
                    <div>
                      <a href="<?php echo base_url(); ?>uploads/growthstory/<?php echo $arr_data[0]['image']; ?>" target="_blank"><?php echo $arr_data[0]['image']; ?></a>
                      <input type="hidden" name="old_image" id="old_image" value="<?php echo $arr_data[0]['image']; ?>">
                    </div>
                  </div>
                <?php } ?>
                
                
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

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

<script>
function validateForm() 
{
    
    $("#title_english_error").hide();
    $("#title_hindi_error").hide();
    $("#year_error").hide();
    
    
 var title_english = $('#title_english').val();
  if (title_english == '' || title_english ==null) 
  {
    $('#title_english_error').text('Please Enter English Title.');
    $( "#title_english" ).focus();
    $('#title_english_error').show();
    return false;
  }
  
  var title_hindi = $('#title_hindi').val();
  if (title_hindi == '' || title_hindi ==null) 
  {
    $('#title_hindi_error').text('Please Enter Hindi Title.');
    $( "#title_hindi" ).focus();
    $('#title_hindi_error').show();
    return false;
  }
  
  var year = $('#year').val();
  if (year == '' || year ==null) 
  {
    $('#year_error').text('Please Enter Year.');
    $( "#year" ).focus();
    $('#year_error').show();
    return false;
  }
  
  
}
</script>




<script>
$(document).ready(function(){
 $('#year').blur(function(){
  var year = $('#year').val();
  
  if(year != '')
  {
   $.ajax({
    url:"<?php echo base_url(); ?>webmanager/growthstory/getyear",
    method:"POST",
    data:{year:year},
    success:function(data)
    {
        console.log(data);
        if(data == 'Matched')
        {
            
            $('#year_error').text('Record with Year '+year+' is already exist.');
            $( "#year" ).focus();
            $( "#year" ).val('');
            $('#year_error').show();
        }
        
    }
   });
  }
  else
  {
        $('#year_error').text('Please Enter Year.');
        $( "#year" ).focus();
        $('#year_error').show();
  }
 }); 
});
</script>