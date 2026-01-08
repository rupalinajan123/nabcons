
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
     <?php echo $page_title; ?>
     <div style="float:right; padding:2px;">
      <a  href="<?php echo base_url(); ?>webmanager/imgGallery"><button class="btn bg-info margin">Back</button></a>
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
            <?php $this->load->view('admin/layout/admin_alert') ?>
            <div class="card card-primary card-outline">
              <div class="card-body  table-responsive">

                <form action="<?php echo base_url(); ?>webmanager/imgGallery/submit/<?php echo $action; ?>/0" method="post" enctype="multipart/form-data" id="image_form" name="image_form">
                  <!-- <div class="validateform"> --> 

                  <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                    
                    <input type="hidden" name="img_id" class="form-control" id="img_id" value="<?php echo $img_id; ?>" >

                    <div class="box-body">
                      <div class="form-group">
                        <div class="form-group">
                          <label for="title_label">Album Title in English<font color="red">*</font></label>
                          <input type="text" placeholder="Title in English" name="title" class="form-control" id="title"  
                          value="<?php if($action == 'edit') { echo $image_data[0]['title']; } ?>">
                        </div>

                        <div class="form-group">
                          <label for="title_label">Album Title in Hindi<font color="red">*</font></label>
                          <input type="text" placeholder="Title in Hindi" name="title_hindi" class="form-control" id="title_hindi" value="<?php if($action == 'edit') { echo $image_data[0]['title_hindi']; } ?>">
                        </div>
                        
                        <?php 
                        if ($action == 'edit'){ 
                          $file_nameArr = explode('|',$image_data[0]['file_name']); ?>
                        <div class="form-group">
                        <?php if (strpos($image_data[0]['file_name'], '.png') !== false || strpos($image_data[0]['file_name'], '.gif') !== false || strpos($image_data[0]['file_name'], '.jpg') !== false || strpos($image_data[0]['file_name'], '.bmp') !== false || strpos($image_data[0]['file_name'], 'jpeg') !== false) { ?>
                          <label for="ext_image" id="ext_img">Existing Images</label>
                        <?php } ?>
                         <div class="row">
                          <?php 
                              for($i=0;$i<sizeof($file_nameArr);$i++){ 
                                if(!empty($file_nameArr[$i])){
                                  if (file_exists($image_data[0]['file_path'].$file_nameArr[$i])) { ?>
                                    <div class="col-md-2" id="showimg_<?php echo $i; ?>">
                                      <!-- <div class="card-body"> -->
                                        <img src="<?php echo base_url().$image_data[0]['file_path'].'/'.$file_nameArr[$i]; ?>" width="100" height="60">
                                        <i class="fa fa-close" title="remove" name="btn_remove" id="btn_remove" onclick="removeImg('<?php echo $img_id; ?>', '<?php echo $image_data[0]['file_path'].$file_nameArr[$i]; ?>', '<?php echo $i; ?>')"></i>
                                     <!--  </div> -->
                                   </div> 
                              <?php } }
                                } ?>
                           </div> 
                        </div>
                      <?php } ?>
                      </div>  

                      <center>
                        <div id="loading" class="divLoading"><p>Loading... <img src="<?php echo base_url(); ?>assets/admin/images/loading_image.gif" /></p></div>
                      </center>

                      <div class="filesStr">
                        <label for="title_hindi">Add Images in Album</label>
                        <input type="hidden" class="form-control" name="filesStr" id="filesStr" value="">
                        <div id="uploader"> </div>
                        <span id="file_error" class="error"></span>
                      </div> 

                      <br/>
                      <div class="box-footer">
                       <button type="submit" class="btn btn-primary sub_but" name="submit" value="submit" id="btn_submit">Submit</button>
                        <!--<a  href="<?php //echo base_url(); ?>webmanager/imgGallery"><button type="button" class="btn bg-info margin">Back</button></a>-->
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

<!-- File upload library -->
<script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>
<script type="text/javascript" src="//ajax.googleapis.com/ajax/libs/jqueryui/1.10.2/jquery-ui.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/admin/plupload-2.3.6/js/plupload.full.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/admin/plupload-2.3.6/js/jquery.ui.plupload/jquery.ui.plupload.js"></script>

<?php $this->load->view("admin/layout/upload"); ?>

<script type="text/javascript">
    var img_id = $('#img_id').val()
    var site_url = "<?php echo site_url(); ?>webmanager/imgGallery/upload/"+img_id;
    var removeImg_url = "<?php echo site_url(); ?>webmanager/imgGallery/removeImg/"+img_id;

    $('#image_form').submit(function(e) {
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
          $('#file_error').text("You must have at least one file in the queue.");
          return false;
         <?php } else if($action == 'edit') { 
            if(sizeof($file_nameArr) == 0){ ?>
              $('#file_error').text("You must have at least one file in the queue.");
              return false;
            <?php } } ?>
        }
        //return false; // Keep the form from submitting
      });
    
</script>