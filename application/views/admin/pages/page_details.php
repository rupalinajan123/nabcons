
<div class="content-wrapper" style="min-height: 946px;">


  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
     <h1>
   <?php echo $module_title; ?>
   <div style="float:right; padding:2px;">
    <a  href="<?php echo $module_url_path; ?>"><button class="btn bg-info margin">Back </button></a>
  </div>  
  </h1>
</section>
<!-- Content Header (Page header) -->


<!-- Main content -->
<section class="content">
 <div class="container-fluid">
  <div class="row">
    <!-- left column -->
    <div class="col-md-12">
      <!-- general form elements -->
      <div class="card card-primary card-outline">
       
        <?php $this->load->view('admin/layout/admin_alert'); ?>
        
        <div class="card-body table-responsive">
          <table id="ex" class="table table-bordered table-striped">
           <tbody>
            <tr>
              <td width="17"><strong><?php echo 'English Title'; ?></strong></td>
              <td width="32"><?php echo $page_info[0]['title_english']; ?></td>
            </tr>
            
            <tr>
              <td width="17"><strong><?php echo 'Hindi Title';  ?></strong></td>
              <td width="32"><?php echo $page_info[0]['title_hindi']; ?></td>
            </tr>
            
            <tr>
              <td><strong><?php echo 'Url Title' ?></strong></td>
              <td><?php echo $page_info[0]['url_word']; ?></td>
            </tr>
            
            
            <tr>
              <td><strong><?php echo 'Meta Keywords' ?></strong></td>
              <td><?php echo $page_info[0]['meta_keyword']; ?></td>
            </tr>
            
            
            <tr>
              <td><strong><?php echo 'Meta Description' ?></strong></td>
              <td><?php echo $page_info[0]['meta_desc']; ?></td>
            </tr>
            
            
            
            <tr>
             <td><strong><?php echo 'Page Description (English)' ?></strong></td>
             <td>
              <textarea type="text" id="desc_english" name="desc_english" class="form-control ckeditor">
                <?php echo $page_info[0]['desc_english']; ?></textarea>
              </td>
              
            </tr>
            
            
            
            
            
            <tr>
              <td><strong><?php echo 'Page Description (Hindi)' ?></strong></td>
              <td><textarea type="text" id="desc_hindi" name="desc_hindi" class="form-control ckeditor" ><?php echo $page_info[0]['desc_hindi']; ?></textarea></td> 
            </tr>
            
            <tr>
              <td><strong><?php echo 'Status' ?></strong></td>
              <td><?php echo $page_info[0]['status']; ?></td> 
            </tr>
            
            
            
            
            
            
            
            <tr>
              <td><strong><?php echo 'Last modified on' ?></strong></td>
              <td><?php echo $show_last_modified; ?> </td>
              
            </tfoot>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
</div>