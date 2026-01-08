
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
              <td><strong>Title in English</strong></td>
              <td><?php echo $image_info[0]['title']; ?></td>
            </tr>

            <tr>
              <td><strong>Title in Hindi</strong></td>
              <td><?php echo $image_info[0]['title_hindi']; ?></td>
            </tr>

            <tr>
              <td><strong>Images</strong></td>
              <td>
              <div class="row">
              <?php 
              $file_nameArr = explode('|',$image_info[0]['file_name']); 
              
                for($i=0;$i<sizeof($file_nameArr);$i++){ 
                
                  if(!empty($file_nameArr[$i])){
                
                    if (file_exists($image_info[0]['file_path'].$file_nameArr[$i])) {  ?>
                      <div class="card img_gallery" id="showimg_<?php echo $i; ?>">
                        <div class="card-body">
                          <img src="<?php echo base_url().$image_info[0]['file_path'].'/'.$file_nameArr[$i]; ?>" height="50" width="50">
                        </div>
                      </div>
                    <?php  } 
                  } 
                }?> 
              </div>
              </td>
            </tr>
          
            <tr>
              <td><strong>Last modified on</strong></td>
              <td><?php if($image_info[0]['modified_dt'] == '0000-00-00 00:00:00'){ echo $image_info[0]['created_dt']; } else { echo $image_info[0]['modified_dt']; } ?></td>
            </tr>

            </tfoot>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
</div>