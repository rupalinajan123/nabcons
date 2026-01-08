
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
     <?php echo $page_title; ?>
      
     <div style="float:right; padding:2px;">
      <a  href="<?php echo $module_url_path; ?>/document/<?php echo $id; ?>"><button class="btn bg-info margin">Back</button></a>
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
                    <div class="row">
                        <div class="col-md-3">
                          <input type="text" name="english_title[]"  class="form-control" id="english_title" required placeholder="English Title">                   
 
                        </div>
                        <div class="col-md-3">
                          <input type="text" name="hindi_title[]"  class="form-control" id="hindi_title" required placeholder="Hindi Title">  
                        </div>
                        <div class="col-md-3">
                          <div class="custom-file">
                          <input type="file" name="image[]" class="custom-file-input  imagecls thumbnail_imagecls checkSize" required/>
                          <span class="text-danger"></span>
                          <small class="text-danger">Please upload PDF/DOC/text files with file size 2MB</small>
                            <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                        </div>
                        </div>
                        <div class="col-md-3"><a href="javascript:void(0);" class="btn btn-success append sub_but chk_dates"><span class="fa fa-plus"></span></a> 
                        </div>
                        
                    <span class="file_error_image"></span>
                    </div>
                  </div>
                  <div class="form-group addtr">
                    <div class="row">
                        <div class="col-md-9">
                         &nbsp;
                        </div>
                        

                        <div class="col-md-2 ">  
                            
                        </div>  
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