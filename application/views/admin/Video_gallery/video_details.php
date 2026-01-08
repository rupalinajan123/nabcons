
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
              <td><?php echo $video_info[0]['title']; ?></td>
            </tr>

            <tr>
              <td><strong>Title in Hindi</strong></td>
              <td><?php echo $video_info[0]['title_hindi']; ?></td>
            </tr>

            <tr>
              <td><strong>Image</strong></td>
              <td><img src="<?php echo base_url().$video_info[0]['image']; ?>" height="50" width="50"></td>
            </tr>

            <tr>
              <td><strong>Link</strong></td>
              <td><?php echo $video_info[0]['link']; ?></td>
            </tr>
          
            <tr>
              <td><strong>Last modified on</strong></td>
              <td><?php if($video_info[0]['modified_dt'] == '0000-00-00 00:00:00'){ echo $video_info[0]['created_dt']; } else { echo $video_info[0]['modified_dt']; } ?></td>
            </tr>

            </tfoot>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
</div>