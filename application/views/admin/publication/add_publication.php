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
      <a  href="<?php echo base_url(); ?>webmanager/publication"><button class="btn bg-info margin">Back</button></a>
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
                
                <form action="<?php echo base_url(); ?>webmanager/publication/submit/<?php echo $action; ?>/<?php echo $id; ?>" method="post" enctype="multipart/form-data" id="event_form" name="event_form">
                  <!-- <div class="validateform"> -->

                    <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                    
                    <input type="hidden" name="id" class="form-control" id="event_id" value="<?php echo $id; ?>" >

                    <div class="box-body">
                      <div class="form-group">
                        <label for="title_english">Title in English<font color="red">*</font></label>
                        <input type="text" placeholder="Title in English" name="title_english" class="form-control" id="title_english"  
                        value="<?php if($action == 'edit') { echo $publication_data[0]['title_english']; } ?>" >    <span class="error-red">
                   <?php echo form_error('title_english'); ?></span>
                      </div>

                      <div class="form-group">
                        <label for="title_hindi">Title in Hindi<font color="red">*</font></label>
                        <input type="text" placeholder="Title in Hindi" name="title_hindi" class="form-control" id="title_hindi" value="<?php if($action == 'edit') { echo $publication_data[0]['title_hindi']; } ?>" >
                        <span class="error-red"><?php echo form_error('title_hindi'); ?></span>
                      </div>

                 <div class="form-group">
                  <div class="row">
                  <div class="col-md-6">
                    <label for="start_date">Start Date<font color="red">*</font></label>
                     <input type="date" placeholder="Start date" name="start_date" class="form-control" id="start_date"   value="<?php echo !empty($publication_data)&&$publication_data[0]['start_date']!=''?$publication_data[0]['start_date']:set_value('start_date'); ?>" onchange="set_date()"> <span class="error-red">
                   <?php echo form_error('start_date'); ?></span>
                 </div>                 

                  <div class="col-md-6">
                    <label for="end_date">End Date<font color="red">*</font></label>
                    <input type="date"  placeholder="End Date" name="end_date" class="form-control" id="end_date" value="<?php echo !empty($publication_data)&&$publication_data[0]['end_date']!=''?$publication_data[0]['end_date']:set_value('end_date');?>" onchange="set_date()">
                    <span class="error-red">
                   <?php echo form_error('end_date'); ?></span>
                 </div>

                 <div class="col-md-6">
                        <div class="form-group">
                              <label for="document">
                                Hindi File 
                              </label>
                              <br/>
                              <input type="file" name="doc_name" id="hindi_doc_document" class="form-control checkSize uploadDoc">
                               <span class="text-danger"></span>
                              <span class="text-danger" id="hindi_doc_error" style="display:none"></span>
                              <small style="color:red">Note: Please upload pdf/doc/txt/xls/xlsx with max file size 20MB</small>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                              <label for="document">
                                English File <font color="red">*</font>
                              </label>
                              <br/>
                              <input type="file" name="doc_name" id="english_doc_document" class="form-control checkSize uploadDoc">
                               <span class="text-danger"></span>
                              <span class="text-danger" id="english_doc_error" style="display:none"></span>
                               <small style="color:red">Note: Please upload pdf/doc/txt/xls/xlsx with max file size 20MB</small>
                        </div>
                      </div>
                  </div>

                      <br>
                      <div class="box-footer  ">
                       <button type="submit" class="btn btn-primary sub_but" name="submit"  value="submit" id="btn_submit">Submit</button>
                        <!--<a  href="<?php echo base_url(); ?>webmanager/events"><button type="button" class="btn bg-info margin">back</button></a>-->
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
  var site_url = '<?php echo base_url() ; ?>'
</script>
<!-- File upload library -->
<script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>
<script type="text/javascript" src="//ajax.googleapis.com/ajax/libs/jqueryui/1.10.2/jquery-ui.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/admin/plupload-2.3.6/js/plupload.full.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/admin/plupload-2.3.6/js/jquery.ui.plupload/jquery.ui.plupload.js"></script>

<?php $this->load->view("admin/layout/upload"); ?>
