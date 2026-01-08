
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
              <form role="form" method="post" enctype="multipart/form-data">
                 
               <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

                <div class="box-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">
                      English Title <font color="red">*</font>
                    </label>

                    <input type="text" placeholder="English Title" name="title_english" class="form-control" id="title_english"  value="<?php echo !empty($arr_data)&&$arr_data[0]['title_english']!=''?$arr_data[0]['title_english']:set_value('title_english'); ?>" required>
                     <span class="error-red"> <?php echo form_error('title_english'); ?> </span>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputPassword1">
                     Hindi Title <font color="red">*</font>
                   </label>
                   <input type="text" placeholder="Hindi Title" name="title_marathi" class="form-control" id="title_marathi"   value="<?php echo !empty($arr_data)&&$arr_data[0]['title_marathi']!=''?$arr_data[0]['title_marathi']:set_value('title_marathi');  ?>" required>
                   <span class="error-red"> <?php echo form_error('title_marathi'); ?></span>
                 </div>

                 <div class="form-group">
                  <label for="exampleInputEmail1">
                    URL  <font color="red">*</font>
                  </label>
                  <input type="text" placeholder="Link" name="link" class="form-control" id="link"   value="<?php echo !empty($arr_data)&&$arr_data[0]['link']!=''?$arr_data[0]['link']:set_value('link');  ?>" required>
                   <span class="error-red"><?php echo form_error('link'); ?></span>
                </div>
                 <div class="form-group">
                  <label for="exampleInputEmail1">
                    Sort  <font color="red">*</font>
                  </label>
                  <input type="text" placeholder="Sort" name="sort" class="form-control" id="link"   value="<?php echo !empty($arr_data)&&$arr_data[0]['sort']!=''?$arr_data[0]['sort']:set_value('sort');  ?>" required>
                   <span class="error-red"><?php echo form_error('sort'); ?></span>
                </div>

                <div class="form-group">
                  <label for="media_type">
                    Media Type <font color="red">*</font>
                  </label>
                  <select name="media_type" id="media_type" class="form-control" required>
                    <option>Select Media Type</option>
                    <option value="image" <?php echo (!empty($arr_data) && $arr_data[0]['media_type']=='image') ? 'selected' : ''; ?>>Image</option>
                    <option value="video" <?php echo (!empty($arr_data) && $arr_data[0]['media_type']=='video') ? 'selected' : ''; ?>>Video</option>
                  </select>
                  <span class="error-red"> <?php echo form_error('media_type'); ?> </span>
                </div>

              <div class="form-group">
                  <label for="exampleInputEmail1">
                    Banner Media<font color="red">*</font>
                  </label>
                  <br/>
                    <div class="custom-file">
                  <input type="file" name="image_name" id="media_name"  class="custom-file-input checkSize uploadImage" >
                  <span class="text-danger"></span>
                   <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                    </div><br>
                    <small style="color:red">Note: For image, upload PNG/JPG with max file size 5MB. For video, upload MP4/WEBM with max file size 10MB</small>

                  <?php if(!empty($arr_data)){ ?>
                  <br/>
                  <?php if($arr_data[0]['media_type'] == 'image'){ ?>
                  <img src="<?php echo base_url(); ?>uploads/banner/<?php echo $arr_data[0]['media_name']; ?>" width="50%">
                  <?php } else { ?>
                  <video src="<?php echo base_url(); ?>uploads/banner/<?php echo $arr_data[0]['media_name']; ?>" width="50%" controls></video>
                  <?php } ?>
                  <input type="hidden" name="old_media_name" id="old_media_name" value="<?php echo $arr_data[0]['media_name']; ?>">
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