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
      <a  href="<?php echo base_url(); ?>webmanager/events"><button class="btn bg-info margin">Back</button></a>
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
                
                <form action="<?php echo base_url(); ?>webmanager/events/submit/<?php echo $action; ?>/<?php echo $event_id; ?>" method="post" enctype="multipart/form-data" id="event_form" name="event_form">
                  <!-- <div class="validateform"> -->

                    <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                    
                    <input type="hidden" name="event_id" class="form-control" id="event_id" value="<?php echo $event_id; ?>" >

                    <div class="box-body">
                      <div class="form-group">
                        <label for="title_english">Title in English<font color="red">*</font></label>
                        <input type="text" placeholder="Title in English" name="title_english" class="form-control" id="title_english"  
                        value="<?php if($action == 'edit') { echo $event_data[0]['title_english']; } ?>" >    <span class="error-red">
                   <?php echo form_error('title_english'); ?></span>
                      </div>

                      <div class="form-group">
                        <label for="title_hindi">Title in Hindi<font color="red">*</font></label>
                        <input type="text" placeholder="Title in Hindi" name="title_hindi" class="form-control" id="title_hindi" value="<?php if($action == 'edit') { echo $event_data[0]['title_hindi']; } ?>" >
                        <span class="error-red"><?php echo form_error('title_hindi'); ?></span>
                      </div>

                        <div class="form-group">
                    <label for="exampleInputPassword1">
                     English Description <font color="red">*</font>
                   </label>
 

      <textarea  name="description_english" class="form-control ckeditor"  id="desc_english"  rows="5"  placeholder="Hindi Title" ><?php if(!empty($event_data) && $event_data[0]['desc_english']!='' && $action == 'edit')
        { echo $event_data[0]['desc_english']; }else{echo set_value('desc_english');} ?></textarea>
                   <span class="error-red">
                   <?php echo form_error('description_english'); ?></span>
                 </div>


                 <div class="form-group">
                    <label for="exampleInputPassword1">
                     Hindi Description <font color="red">*</font>
                   </label>
                    <textarea  name="description_hindi" class="form-control ckeditor" 
                    id="desc_hindi"  rows="5"  placeholder="Hindi Title" ><?php echo !empty($event_data)&&$event_data[0]['desc_hindi']!=''?$event_data[0]['desc_hindi']:set_value('desc_hindi'); ?>
                    </textarea><span class="error-red">
                   <?php echo form_error('description_hindi'); ?></span>
                  
                  <div class="row">
                  <div class="col-md-6">
                    <label for="start_date">Start Date<font color="red">*</font></label>
                     <input type="date" placeholder="Start date" name="start_date" class="form-control" id="start_date"   value="<?php echo !empty($event_data)&&$event_data[0]['start_date']!=''?$event_data[0]['start_date']:set_value('start_date'); ?>" onchange="set_date()"> <span class="error-red">
                   <?php echo form_error('start_date'); ?></span>
                 </div>
                  
                    

                  <div class="col-md-6">
                    <label for="end_date">End Date<font color="red">*</font></label>
                    <input type="date"  placeholder="End Date" name="end_date" class="form-control" id="end_date" value="<?php echo !empty($event_data)&&$event_data[0]['end_date']!=''?$event_data[0]['end_date']:set_value('end_date');?>" onchange="set_date()">
                    <span class="error-red">
                   <?php echo form_error('end_date'); ?></span>
                 </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <div class="form-check mt-3">
                        <input type="checkbox" class="form-check-input" name="add_in_whats_new" <?php echo !empty($event_data)&&$event_data[0]['add_in_whats_new'] =='yes'? 'checked': '';?> >
                        <label class="form-check-label" for="exampleCheck1">Add in Whats New</label>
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

<?php 


//$this->load->view("admin/layout/client_validation"); ?>
<!-- 
<script type="text/javascript">
    var event_id = $('#event_id').val()
    var site_url = "<?php echo site_url(); ?>webmanager/events/upload/"+event_id;
    var removeImg_url = "<?php echo site_url(); ?>webmanager/events/removeImg/"+event_id;

    $('#event_form').submit(function(e) {
      var filesStr = '';
      if ($('#uploader').plupload('getFiles').length > 0) {
        var data = JSON.stringify($('#uploader').plupload('getFiles'));
        $.each(JSON.parse(data), function(idx, obj) {
          //filesArr.push(obj.name);
          filesStr = filesStr+obj.name+'|';
          var final_str = filesStr.slice(0, -1) //'abcde'
          $('#filesStr').val(final_str);
          //$('#event_form').submit();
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
   
</script> -->

 <? /*<div class="form-group">
    <label for="url">URL<font color="red">*</font></label>
    <input type="text" placeholder="URL" name="url" class="form-control" id="url" value="<?php if($action == 'edit') { echo $event_data[0]['url']; } ?>" >
  </div>
       
  <div class="form-group">
    <label for="desc_english">Event Description (English) <font color="red">*</font>
    </label>
    <textarea type="text" placeholder="Page Description (English)" id="desc_english" name="desc_english" class="form-control ckeditor"  required><?php if($action == 'edit') { echo $event_data[0]['desc_english']; } ?></textarea>
  </div>

  <div class="form-group">
    <label for="desc_marathi">Event Description (Marathi )<font color="red">*</font>
    </label>
    <textarea type="text" placeholder="Page Description (Marathi)" id="desc_marathi" name="desc_marathi" required class="form-control ckeditor"><?php if($action == 'edit') { echo $event_data[0]['desc_marathi']; } ?></textarea>
  </div>
  
  <div class="form-group">
    <label for="status">Select Status<font color="red">*</font>
    </label>
    <select name="status" id="status" style="width:30% " class="form-control" required>
      <option <?php if($action == 'edit') { if ($event_data[0]['status'] == 'A') {?> selected="selected" <? } }?> value="A">Active</option>
      <option <?php if($action == 'edit') { if ($event_data[0]['status'] == 'I') {?> selected="selected" <? } }?> value="I">Inactive</option>
    </select>
    </div> */ ?>


       <!--  <div class="form-group">
     <label for="event_image">Event Image<font color="red">*</font></label>
     <br/>
     <input type="file" name="files[]" id="image_name" class="form-control" multiple="">
    </div> -->