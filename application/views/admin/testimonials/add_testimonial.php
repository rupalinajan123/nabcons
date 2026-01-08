
<style type="text/css">
  form .error {
    color: #ff0000;
  }
</style>

<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
     <?php echo $page_title; ?>
     <div style="float:right; padding:2px;">
      <a  href="<?php echo base_url(); ?>webmanager/testimonials"><button class="btn bg-info margin">Back</button></a>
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
            <? $this->load->view('admin/layout/admin_alert') ?>
            <div class="card card-primary card-outline">
              <div class="card-body  table-responsive">

                <form action="<?php echo base_url(); ?>webmanager/testimonials/submit/<?php echo $action; ?>/0" method="post" enctype="multipart/form-data" id="tstmonial_form" name="tstmonial_form">
                  <!-- <div class="validateform"> -->

                    <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                  
                    <input type="hidden" name="tstmonial_id" class="form-control" id="tstmonial_id" value="<?php echo $tstmonial_id; ?>">

                    <div class="box-body">
                      <div class="form-group row">
                        <div class="col-md-6">
                          <label for="title">Title in English<font color="red">*</font></label>
                          <textarea type="text" placeholder="Title in English" id="title" name="title" class="form-control"><?php if($action == 'edit') { echo $testimonial_data[0]['title']; } ?></textarea>
                        </div>

                        <div class="col-md-6">
                          <label for="title_hindi">Title in Hindi<font color="red">*</font></label>
                          <textarea type="text" placeholder="Title in Hindi" id="title_hindi" name="title_hindi" class="form-control"><?php if($action == 'edit') { echo $testimonial_data[0]['title_hindi']; } ?></textarea>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-md-6">
                          <label for="description">Description in English<font color="red">*</font></label>
                          <textarea type="text" placeholder="Description in English" id="description" name="description" class="form-control"><?php if($action == 'edit') { echo $testimonial_data[0]['description']; } ?></textarea>
                        </div>

                        <div class="col-md-6">
                          <label for="description_hindi">Description in Hindi<font color="red">*</font></label>
                          <textarea type="text" placeholder="Description in Hindi" id="description_hindi" name="description_hindi" class="form-control"><?php if($action == 'edit') { echo $testimonial_data[0]['description_hindi']; } ?></textarea>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-md-6">
                          <label for="person_name">Name of Person English<font color="red">*</font></label>
                          <input type="text" placeholder="Name of Person English" name="person_name" class="form-control" id="person_name" value="<?php if($action == 'edit') { echo $testimonial_data[0]['person_name']; } ?>">
                        </div>

                        <div class="col-md-6">
                          <label for="pname_hindi">Name of Person Hindi<font color="red">*</font></label>
                          <input type="text" placeholder="Name of Person Hindi" name="pname_hindi" class="form-control" id="pname_hindi" value="<?php if($action == 'edit') { echo $testimonial_data[0]['pname_hindi']; } ?>">
                        </div>
                      </div>
                           
                      <div class="form-group row">
                        <div class="col-md-6">
                          <label for="designation">Designation in English<font color="red">*</font>
                          </label>
                          <input type="text" placeholder="Designation in English" name="designation" class="form-control" id="designation" value="<?php if($action == 'edit') { echo $testimonial_data[0]['designation']; } ?>">
                        </div>

                        <div class="col-md-6">
                          <label for="designation_hindi">Designation in Hindi<font color="red">*</font>
                          </label>
                          <input type="text" placeholder="Designation in Hindi" name="designation_hindi" class="form-control" id="designation_hindi" value="<?php if($action == 'edit') { echo $testimonial_data[0]['designation_hindi']; } ?>">
                        </div>
                      </div>


 			                <div class="form-group row">
                        <div class="col-md-6">
                          <label for="company_addr">Company Address in English<font color="red">*</font>
                          </label>
                          <textarea type="text" placeholder="Company Address in English" id="company_addr" name="company_addr" class="form-control"><?php if($action == 'edit') { echo $testimonial_data[0]['company_addr']; } ?></textarea>
                        </div>

                        <div class="col-md-6">
                          <label for="company_addr_hindi">Company Address in Hindi<font color="red">*</font>
                          </label>
                          <textarea type="text" placeholder="Company Address in Hindi" id="company_addr_hindi" name="company_addr_hindi" class="form-control"><?php if($action == 'edit') { echo $testimonial_data[0]['company_addr_hindi']; } ?></textarea>
                        </div>
                      </div>
                      
                      <?php if ($action == 'edit'){ ?>
                        <?php if(!empty($testimonial_data[0]['image'])) { ?>
                          <div class="form-group">
                            <label for="ext_image">Existing Images</label>
                            <div class="row">
                          
                              <div class="card" id="showimg_0">
                                <div class="card-body">
                                  <img src="<?php echo base_url().$testimonial_data[0]['image']; ?>" width="100" height="60">
                                  <i class="fa fa-close" title="remove" name="btn_remove" id="btn_remove" onclick="removeImg('<?php echo $tstmonial_id; ?>', '<?php echo $testimonial_data[0]['image']; ?>', 0)"></i>
                                </div>
                              </div> 
                          
                            </div> 
                          </div>
                        <?php } ?>

                       <div id="loading" class="divLoading"><p>Loading... <img src="<?php echo base_url(); ?>assets/admin/images/loading_image.gif" /></p></div>

                      <?php } ?>
 

                      <div class="form-group row">
                        <div class="col-md-6">
                        <label for="image">Image<font color="red">*</font></label><br/>
                        <div class="custom-file">
                          <input type="file" name="files" id="files"   <?php if($action == 'edit') { ?> value="<?php echo $testimonial_data[0]['image']; ?>" <?php } ?> class="custom-file-input checkSize" >
                          <span class="text-danger"></span>
                         <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                          <span style="color: red">Note: Please add jpg/png/jpeg/gif file with size upto 2MB</span>
                      </div>
                        <span id="file_error" style="color: red"></span>
                      </div>
                    </div>

                      <div class="box-footer">
                       <button type="submit" class="btn btn-primary sub_but" name="submit"  value="submit" >Submit</button>
                        <!--<a  href="<?php echo base_url(); ?>webmanager/testimonials"><button type="button" class="btn bg-info margin">back</button></a>-->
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
    var tstmonial_id = $('#tstmonial_id').val()
    var site_url = "";
    var removeImg_url = "<?php echo site_url(); ?>webmanager/testimonials/removeImg/"+tstmonial_id;
    $("#loading").hide();
    
</script>

<?php $this->load->view("admin/layout/upload"); ?>

<?php //$this->load->view("admin/layout/client_validation"); ?>
