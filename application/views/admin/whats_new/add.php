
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
              <form role="form" id="WhatsNewForm" method="post" enctype="multipart/form-data">
                 
               <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

                <div class="box-body">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail1">
                          English Whats New <font color="red">*</font>
                        </label>
                        <textarea placeholder="English Whats New" name="name_english" class="form-control" id="name_english"rows="3"><?php if(!empty($arr_data)&&$arr_data[0]['name_english']!=''){ echo $arr_data[0]['name_english']; }else{ echo set_value('name_english'); } ?></textarea>
                        
                          <?php echo form_error('name_english'); ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                          <label for="exampleInputPassword1">
                           Hindi Whats New <font color="red">*</font>
                         </label>
                        <textarea placeholder="Hindi Whats New" name="name_hindi" class="form-control" id="name_hindi"  rows="3"  ><?php  if(!empty($arr_data)&&$arr_data[0]['name_hindi']!=''){ echo $arr_data[0]['name_hindi']; }else{ echo set_value('name_hindi'); } ?></textarea>
                       
                         <?php echo form_error('name_hindi'); ?>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail1">
                          Start Date  <font color="red">*</font>
                        </label>
                         <input type="date" autocomplete="off" placeholder="Start date" name="start_date" class="form-control" id="start_date"   value="<?php echo !empty($arr_data)&&$arr_data[0]['start_date']!=''?$arr_data[0]['start_date']:set_value('start_date');  ?>" >
                         <span class="error-red"><?php echo form_error('start_date'); ?></span>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail1">
                          End Date  <font color="red">*</font>
                        </label>
                        <input type="date"  autocomplete="off" placeholder="End Date" name="end_date" class="form-control" id="end_date"   value="<?php echo !empty($arr_data)&&$arr_data[0]['end_date']!=''?$arr_data[0]['end_date']:set_value('end_date');  ?>" >
                         <span class="error-red"><?php echo form_error('end_date'); ?></span>
                      </div>
                    </div>
                  </div>


                  <?php 
                  $doc_to_upload = '';
                   if(!empty($arr_data)&&$arr_data[0]['doc_to_upload']!='')
                   {
                       $doc_to_upload =$arr_data[0]['doc_to_upload'];
                   }
                    /*{ $doc_to_upload = 'link'; }else{ $doc_to_upload = 'document'; }*/ ?>

                <div class="row">
                  <div class="col-md-6">
                     <div class="form-group">
                        <label for="exampleInputEmail1">
                          Document to upload 
                        </label>
                           <input type="radio" name="doc_to_upload" id="doc_to_upload" value="link" class="doc_to_upload" <?php  if( isset( $doc_to_upload)&& ($doc_to_upload == 'link')){ ?> checked="checked"; <?php } ?>  >&nbsp;Link &nbsp;
                           <input type="radio" name="doc_to_upload" id="doc_to_upload" value="document" class="doc_to_upload"  <?php   if(isset( $doc_to_upload)&& ($doc_to_upload == 'document')){ ?> checked="checked"; <?php } ?> >&nbsp;Document
                           <br/>
                           <span class="error-red commonError"><?php echo form_error('doc_to_upload'); ?></span>
                      </div>
                    
                  </div>
                  
                </div>

                  <div class="row main-div" >
                    <div class="col-md-6 link" <?php if($doc_to_upload !='' && $doc_to_upload=='link' ) { }else{?> style="display: none;" <?php } ?> >
                      <div class="form-group">
                        <label for="exampleInputEmail1">
                          Link English <small style="color:blue">(Note: Please upload either document or link)</small>
                        </label>
                         <input type="text" autocomplete="off" placeholder="Link English" name="link_english" class="form-control" id="link_english"   value="<?php echo !empty($arr_data)&&$arr_data[0]['link_english']!=''?$arr_data[0]['link_english']:set_value('link_english');  ?>" >
                         <span class="error-red linkError"><?php echo form_error('link_english'); ?></span>
                      </div>
                    </div>
                    <div class="col-md-6 upload-document" <?php if($doc_to_upload !='' && $doc_to_upload=='document' ) { }else{?> style="display: none;" <?php } ?>>

                     <div class="form-group">
                      <label for="exampleInputEmail1">
                        Document English <font color="red">*</font> <small style="color:blue">(Note: Please upload pdf file  with max file size 2MB)</small>
                      </label>
                       <div class="xxinput-group">
                          <div class="custom-file">
                           <input type="file" name="document_english" id="document_english" class="custom-file-input checkSize">
                            <span class="text-danger"></span>
                            <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                          </div>
                        </div>
                        <span class="documentError error-red"><?php echo form_error('document_english'); ?></span>

                 
                        

                        <?php if(!empty($arr_data) && !empty($arr_data[0]['document_english'])){ ?>
                        <br/>
                        <a href="<?php echo base_url(); ?>uploads/whats_new/<?php echo $arr_data[0]['document_english']; ?>" target="_blank">View</a>

                        <input type="hidden" name="old_document_english" id="old_document_english" value="<?php echo $arr_data[0]['document_english']; ?>">
                        <?php } else { ?>
                          <input type="hidden" name="old_document_english" id="old_document_english" value="">
                        <?php } ?>

                      </div>
                    </div>

                     <div class="col-md-6 upload-document" <?php if($doc_to_upload !='' && $doc_to_upload=='document' ) { }else{?> style="display: none;" <?php } ?>>
                    <div class="form-group">
                      <label for="exampleInputEmail1">
                        Document Hindi <small style="color:blue">(Note: Please upload pdf file with max file size 2MB)</small>
                      </label>
                      <div class="oldinput-group">
                          <div class="custom-file">
                            <input type="file" name="document_hindi" id="document_hindi" class="custom-file-input checkSize">
                            <span class="text-danger"></span>
                          <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                        </div>
                      </div>

                      <?php if(!empty($arr_data[0]['document_hindi'])){ ?>
                      <br/>
                      <a href="<?php echo base_url(); ?>uploads/whats_new/<?php echo $arr_data[0]['document_hindi']; ?>" target="_blank">View</a>
                      <input type="hidden" name="old_document_hindi" id="old_document_hindi" value="<?php echo $arr_data[0]['document_hindi']; ?>">
                      <?php } ?>
                    </div>
                  </div>
                  </div>
                 </div>
             <div class="box-footer">
                <button type="submit" class="btn btn-primary whats_new_sub_btn" name="submit"  value="submit" >Submit</button>
              </div>
            </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</div>

