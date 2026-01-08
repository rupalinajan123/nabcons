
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
              <form role="form" method="post" enctype="multipart/form-data" id="blogForm" onsubmit="return validateForm()">
                 
               <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

               <input type="hidden" name="img_id" class="form-control" id="img_id" value="<?php echo $img; ?>" >

                <div class="box-body">

                  <?php //if($user_role == 'Admin')
                    //{ ?>
                <div class="row">
                  <div class="col-md-6">
                  <div class="form-group">
                    <label for="exampleInputEmail1">
                      Language <font color="red">*</font>
                    </label>
                    <select name="language" id="language" class="form-control" onchange="languageFunction(this.value)">
                    	<option value="both" <?php if(!empty($arr_data) && $arr_data[0]['language']=='both') { echo 'selected'; } ?> <?php echo set_select('language', 'both', true); ?>>Both</option>
                    	<option value="english" <?php if(!empty($arr_data) && $arr_data[0]['language']=='english') { echo 'selected'; } ?> <?php echo set_select('language', 'english', true); ?>>English</option>
                    	<option value="hindi" <?php if(!empty($arr_data) && $arr_data[0]['language']=='hindi') { echo 'selected'; } ?> <?php echo set_select('language', 'hindi', true); ?>>Hindi</option>
                      
                    </select>
                     <span class="error-red language_error">
                      <?php echo form_error('language'); ?></span>
                  </div>
                </div><?php //print_r($arr_data); ?>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="exampleInputEmail1">
                      Type <font color="red">*</font>
                    </label>
                    <select name="type" id="type" class="form-control">
                      <option value="">Please Select</option>
                      <option value="internal" <?php if(!empty($arr_data) && $arr_data[0]['type']=='internal') { echo 'selected'; } ?> <?php echo set_select('type', 'internal', true); ?>>Internal</option>
                      <option value="external" <?php if(!empty($arr_data) && $arr_data[0]['type']=='external') { echo 'selected'; } ?> <?php echo set_select('type', 'external', true); ?>>External</option>
                      <option value="both" <?php if(!empty($arr_data) && $arr_data[0]['type']=='both') { echo 'selected'; } ?> <?php echo set_select('type', 'both', true); ?>>Both</option>
                      
                    </select>
                     <span class="error-red type_error">
                      <?php echo form_error('type'); ?></span>
                  </div>
                </div>
              </div>
                <?php //} ?>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-group" id="name_english_div" <?php if(!empty($arr_data) && ($arr_data[0]['language']!='both' && $arr_data[0]['language']!='english')){?> style="display:none" <?php }?>>
                    <label for="exampleInputEmail1">
                      English Title <font color="red">*</font>
                    </label>
                    <input type="text" placeholder="English Title"  value="<?php echo !empty($arr_data)&&$arr_data[0]['name_english']!=''?$arr_data[0]['name_english']:set_value('name_english'); ?>"  name="name_english" class="form-control" id="name_english"   >
                    
                     <span class="error-red name_english_error">
                      <?php echo form_error('name_english'); ?></span>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group" id="name_hindi_div" <?php if(!empty($arr_data) && ($arr_data[0]['language']!='both' && $arr_data[0]['language']!='hindi')){?> style="display:none" <?php }?>>
                    <label for="exampleInputPassword1">
                     Hindi Title <font color="red">*</font>
                   </label>
                   <input type="text" placeholder="Hindi Title"  value="<?php echo !empty($arr_data)&&$arr_data[0]['name_hindi']!=''?$arr_data[0]['name_hindi']:set_value('name_hindi'); ?>"  name="name_hindi" class="form-control" id="name_hindi"  >
                   <span class="error-red name_hindi_error">
                   <?php echo form_error('name_hindi'); ?></span>
                 </div>
                </div>
              </div>

                 <div class="form-group" id="description_english_div" <?php if(!empty($arr_data) && ($arr_data[0]['language']!='both' && $arr_data[0]['language']!='english')){?> style="display:none" <?php }?>>
                    <label for="exampleInputPassword1">
                     English Description <font color="red">*</font>
                   </label>
                    <textarea  name="description_english" class="form-control ckeditor" id="description_english"  rows="5"  placeholder="Hindi Title" required><?php echo !empty($arr_data)&&$arr_data[0]['description_english']!=''?$arr_data[0]['description_english']:set_value('description_english'); ?>
                    </textarea>
                   <span class="error-red description_english_error">
                   <?php echo form_error('description_english'); ?></span>
                 </div>


                 <div class="form-group" id="description_hindi_div" <?php if(!empty($arr_data) && ($arr_data[0]['language']!='both' && $arr_data[0]['language']!='hindi')){?> style="display:none" <?php }?>>
                    <label for="exampleInputPassword1">
                     Hindi Description <font color="red">*</font>
                   </label>
                    <textarea  name="description_hindi" class="form-control ckeditor" id="description_hindi"  rows="5"  placeholder="Hindi Title" required><?php echo !empty($arr_data)&&$arr_data[0]['description_hindi']!=''?$arr_data[0]['description_hindi']:set_value('description_hindi'); ?>
                    </textarea>
                  <span class="error-red description_hindi_error">
                   <?php echo form_error('description_hindi'); ?></span>
                 </div>

                 <div class="row">
                  <div class="col-md-6">
                     <div class="form-group">
                      <label for="exampleInputEmail1">
                        Date  <font color="red">*</font>
                      </label>
                       <input type="text" autocomplete="off" placeholder="Date" name="blog_date" class="form-control" id="blog_date"   value="<?php echo !empty($arr_data)&&$arr_data[0]['blog_date']!=''?$arr_data[0]['blog_date']:set_value('blog_date');  ?>" >
                       <span class="error-red date_error"><?php echo form_error('blog_date'); ?></span>
                    </div>
                  </div>

                  <!-- <div class="form-group">
                  <label for="exampleInputEmail1">
                    Blog Type <font color="red">*</font>
                  </label>
                  <input type="text"  autocomplete="off" placeholder="Blog Type" name="blog_type" class="form-control" id="blog_type"   value="<?php echo !empty($arr_data)&&$arr_data[0]['blog_type']!=''?$arr_data[0]['blog_type']:set_value('blog_type');  ?>" required>
                   <span class="error-red"><?php echo form_error('blog_type'); ?></span>
                </div> -->

                <div class="col-md-6">
                   <div class="form-group">
                    <label for="exampleInputEmail1">
                      Image <font color="red">*</font>
                    </label>
                    <br/>
                    <div class="custom-file">

                    <input type="file" name="image_name" id="image_name" class="custom-file-input"  >
                      <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                    </div><br>
                    
                    <small style="color:red">Note: Please upload JPG/PNG/JPEG File with file size 2MB. Image resolution should be 1000 X 450. </small><br/>
                   <!--  <span class="error-red imageName"><?php //echo form_error('image_name'); ?></span> -->
                    <?php if(!empty($arr_data)){ ?>
                    <br/>
                    <a href="<?php echo base_url(); ?>uploads/blog/<?php echo $arr_data[0]['image_name']; ?>" target="_blank">View</a>
                    
                    <?php } ?>
                    <input type="hidden" name="old_image_name" id="old_image_name" value="<?php if(!empty($arr_data)){ echo $arr_data[0]['image_name']; } ?>">
                  </div>
                </div>
              </div>


                <?php 
                    if ($action == 'edit'){ 
                      $file_nameArr = explode('|',$arr_data[0]['file_name']); ?>
                    <div class="form-group">
                    <?php if (strpos($arr_data[0]['file_name'], '.png') !== false || strpos($arr_data[0]['file_name'], '.gif') !== false || strpos($arr_data[0]['file_name'], '.jpg') !== false || strpos($arr_data[0]['file_name'], '.bmp') !== false || strpos($arr_data[0]['file_name'], 'jpeg') !== false) { ?>
                      <label for="ext_image" id="ext_img">Existing Images</label>
                    <?php } ?>
                     <div class="row">
                      <?php 
                          for($i=0;$i<sizeof($file_nameArr);$i++){ 
                            if(!empty($file_nameArr[$i])){
                              if (file_exists($arr_data[0]['file_path'].$file_nameArr[$i])) { ?>
                                <div class="col-md-2" id="showimg_<?php echo $i; ?>">
                                  <!-- <div class="card-body"> -->
                                    <img src="<?php echo base_url().$arr_data[0]['file_path'].''.$file_nameArr[$i]; ?>" width="100" height="60">
                                    <i class="fa fa-close" title="remove" name="btn_remove" id="btn_remove" onclick="removeImg('<?php echo $arr_data[0]['id']; ?>', '<?php echo $arr_data[0]['file_path'].$file_nameArr[$i]; ?>', '<?php echo $i; ?>')"></i>
                                 <!--  </div> -->
                               </div> 
                          <?php } }
                            } ?>
                       </div> 
                    </div>
                  <?php } ?>



                  <center>
                    <div id="loading" class="divLoading"><p>Loading... <img src="<?php echo base_url(); ?>assets/admin/images/loading_image.gif" /></p></div>
                  </center>

                  <div class="filesStr">
                    <label for="title_hindi">Add Images in Album</label>
                    <input type="hidden" class="form-control" name="filesStr" id="filesStr" value="">
                    <div id="uploader"> </div>
                    <span id="file_error" class="error"></span>
                  </div>


                  	<br>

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

<script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>
<script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>


<!-- File upload library -->

<script type="text/javascript" src="//ajax.googleapis.com/ajax/libs/jqueryui/1.10.2/jquery-ui.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/admin/plupload-2.3.6/js/plupload.full.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/admin/plupload-2.3.6/js/jquery.ui.plupload/jquery.ui.plupload.js"></script>



<script type="text/javascript">
    var img_id = $('#img_id').val()
    var site_url = "<?php echo base_url(); ?>webmanager/blog/upload/"+img_id;
    var removeImg_url = "<?php echo base_url(); ?>webmanager/blog/removeImg/"+img_id;
//alert(site_url)
    $('#blogForm').submit(function(e) {
        var filesStr = '';
        if ($('#uploader').plupload('getFiles').length > 0) {

          var data = JSON.stringify($('#uploader').plupload('getFiles'));
          $.each(JSON.parse(data), function(idx, obj) {
            //filesArr.push(obj.name);
         //   alert(obj.name);
            filesStr = filesStr+obj.name+'|';
       //     alert(filesStr);
            var final_str = filesStr.slice(0, -1) //'abcde'
            $('#filesStr').val(final_str);
            //$('#image_form').submit();
          });
        } else {
          <?php if($action == 'add') {?>
         // $('#file_error').text("You must have at least one file in the queue.");
          //return false;
         <?php } else if($action == 'edit') { 
            if(sizeof($file_nameArr) == 0){ ?>
              $('#file_error').text("You must have at least one file in the queue.");
              return false;
            <?php } } ?>
        }
        //return false; // Keep the form from submitting
      });
    
</script>
<?php $this->load->view("admin/layout/upload"); ?>

<script type="text/javascript">


  function languageFunction(lang)
  {
      if(lang=='english')
      {
          $('#name_english_div').show();
          $('#name_hindi_div').hide();
          $('#description_english_div').show();
          $('#description_hindi_div').hide();

          $('#name_english').val('');
          $('#name_hindi').val('');
          CKEDITOR.instances['description_english'].setData('');
          CKEDITOR.instances['description_hindi'].setData('');

      }
      else if(lang=='hindi')
      {
          $('#name_english_div').hide();
          $('#name_hindi_div').show();
          $('#description_english_div').hide();
          $('#description_hindi_div').show();

          $('#name_english').val('');
          $('#name_hindi').val('');
          CKEDITOR.instances['description_english'].setData('');
          CKEDITOR.instances['description_hindi'].setData('');
      }
      else
      {
          $('#name_english_div').show();
          $('#name_hindi_div').show();
          $('#description_english_div').show();
          $('#description_hindi_div').show();

          $('#name_english').val('');
          $('#name_hindi').val('');
          CKEDITOR.instances['description_english'].setData('');
          CKEDITOR.instances['description_hindi'].setData('');
      }
  }


 $('#image_name').bind('change', function() {
     //this.files[0].size gets the size of your file.
      var file_size = this.files[0].size;
       var file_name = $(this).val();
       var file_extension = file_name.split('.').pop();
       var allowedExtensions = ['jpg','png','jpeg'];
       $('.imageName').html("").show();

       if(!allowedExtensions.includes(file_extension))
       {
          $('.imageName').html("Please select valid image").show();
          $('.error').remove();
          $(this).val('');
          return false;
       }

      if(file_size>2097152) {
         $('.imageName').html("File size is greater than 2MB").show();
         $('.error').remove();
        $(this).val('');
        return false;
      } 
      
  });


function validateForm() 
{
    
    $(".language_error").hide();
    $('.type_error').hide();
    $(".name_english_error").hide();
    $(".name_hindi_error").hide();
    $(".description_english_error").hide();
    $(".description_hindi_error").hide();
    $(".date_error").hide();
    $(".imageName").hide();
    
    
 var submiform='';
  
  var type =$('#type').val();
 
  if (type == '' || type ==null) 
  {
    $('.type_error').text('Please Select Type.');
    $('.type_error').show();
    submiform=false;
  }

    
 var language =$('#language').val();
 
  if (language == '' || language ==null) 
  {
    $('.language_error').text('Please Select Language.');
    $('.language_error').show();
    submiform=false;
  }




  if(language=='both' || language=='english')
  {
    var name_english = $('#name_english').val();
    
    if (name_english == '' || name_english ==null) 
    {
      $('.name_english_error').text('Please Enter English Name.');
      $('.name_english_error').show();
      submiform=false;
    }

    //var description_english = $('#description_english').val();
    var description_english = CKEDITOR.instances.description_english.getData();
    
    if (description_english == '' || description_english ==null) 
    {
      $('.description_english_error').text('Please Enter English Description.');
      $('.description_english_error').show();
      submiform=false;
    }
  }

  if(language=='both' || language=='hindi')
  {
    var name_hindi = $('#name_hindi').val();
    
    if (name_hindi == '' || name_hindi ==null) 
    {
      $('.name_hindi_error').text('Please Enter Hindi Name.');
      $('.name_hindi_error').show();
      submiform=false;
    }

    //var description_hindi = $('#description_hindi').val();
    var description_hindi = CKEDITOR.instances.description_hindi.getData();
    
    if (description_hindi == '' || description_hindi ==null) 
    {
      $('.description_hindi_error').text('Please Enter Hindi Description.');
      $('.description_hindi_error').show();
      submiform=false;
    }
  }

  var blog_date = $('#blog_date').val();
  
  if (blog_date == '' || blog_date ==null) 
  {
    $('.date_error').text('Please Enter Date');
    $('.date_error').show();
    submiform=false;
  }

  var old_image_name = $('#old_image_name').val();
  var image_name = $('#image_name').val();
  
  
/*  if (old_image_name == '' && image_name == '') 
  {
    $('.imageName').text('Please Select Image');
    $('.imageName').show();
    submiform=false;
  }*/
  

  if(submiform==='')
  {
      return true;
  }
  else
  {
     return false; 
  }
  
  
  
}
</script>