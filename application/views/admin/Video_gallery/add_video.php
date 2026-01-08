<?php echo  '------------------------------------'.$this->router->fetch_class();?>
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
     <?php echo $page_title; ?>
     <div style="float:right; padding:2px;">
      <a  href="<?php echo base_url(); ?>webmanager/videoGallery"><button class="btn bg-info margin">Back</button></a>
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

                <form action="<?php echo base_url(); ?>webmanager/videoGallery/submit/<?php echo $action; ?>/0" method="post" enctype="multipart/form-data" id="video_form" name="video_form">
                
                  <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                    
                    <input type="hidden" name="video_id" class="form-control" id="video_id" value="<?php echo $video_id; ?>">

                    <div class="box-body">
                      <div class="form-group">
                        <label for="title">Title in English<font color="red">*</font></label>
                        <input type="text" placeholder="Title in English" name="title" class="form-control" id="title" value="<?php if($action == 'edit') { echo $video_data[0]['title']; } ?>">
                      </div>     

                      <div class="form-group">
                        <label for="title_hindi">Title in Hindi<font color="red">*</font></label>
                        <input type="text" placeholder="Title in Hindi" name="title_hindi" class="form-control" id="title_hindi" value="<?php if($action == 'edit') { echo $video_data[0]['title_hindi']; } ?>">
                      </div>

                      <?php if ($action == 'edit'){ ?>
                        <?php if(!empty($video_data[0]['image'])) { ?>
                          <div class="form-group">
                            <label for="ext_image">Existing Images</label>
                            <div class="row">
                          
                              <div class="card" id="showimg_0">
                                <div class="card-body">
                                  <img src="<?php echo base_url().$video_data[0]['image']; ?>" width="100" height="60">
                                  <i class="fa fa-close" title="remove" name="btn_remove" id="btn_remove" onclick="removeImg('<?php echo $video_id; ?>', '<?php echo $video_data[0]['image']; ?>', 0)"></i>
                                </div>
                              </div> 
                          
                            </div> 
                          </div>

                          <input type="hidden" name="old_img" value="<?php echo $video_data[0]['image'];?>">
                        <?php } ?>

                       <div id="loading" class="divLoading"><p>Loading... <img src="<?php echo base_url(); ?>assets/admin/images/loading_image.gif" /></p></div>



                      <?php } ?>

                      <div class="form-group">
                        <label for="image">Image<font color="red">*</font></label>
                        <input type="file" name="files" id="files" class="form-control checkSize uploadImage">
                        <span id="file_error" style="color: red" class="text-danger"></span>
                        <small class="text-danger">Note: Please upload PNG/JPG/JPEG with max file size 2MB</small>
                      </div>


                      <div class="form-group">
                        <label for="link">Video Link<font color="red">*</font>&nbsp;&nbsp;<span style="color: blue"></font>Note: Please add only You Tube video Link. </label>
                        <input type="text" placeholder="Link" name="link" class="form-control" id="link"  
                        value="<?php if($action == 'edit') { echo $video_data[0]['link']; } ?>">

                      </div>
                      
                      <div class="box-footer">
                       <button type="submit" class="btn btn-primary sub_but" name="submit"  value="submit" >Submit</button>
                        <!--<a  href="<?php echo base_url(); ?>webmanager/videoGallery"><button type="button" class="btn bg-info margin">Back</button></a>-->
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

<script type="text/javascript">
    var video_id = $('#video_id').val()
    var site_url = "";
    var removeImg_url = "<?php echo site_url(); ?>webmanager/VideoGallery/removeImg/"+video_id;
</script>
<?php $this->load->view("admin/layout/upload"); ?>