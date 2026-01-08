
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
              <td width="13%"><strong>Title in English</strong></td>
              <td><?php echo $events[0]['title_english']; ?></td>
            </tr>

            <tr>
              <td><strong>Title in Hindi</strong></td>
              <td><?php echo $events[0]['title_hindi']; ?></td>
            </tr>

            <tr>
              <td><strong>Description English</strong></td>
              <td><?php echo str_replace("#url#", base_url(), $events[0]['desc_english']); ?></td>
            </tr>
                                
             <tr>
              <td><strong>Start Date</strong></td>
              <td><?php echo date('d-m-Y',strtotime($events[0]['start_date'])); ?></td>
            </tr>

              <tr>
              <td><strong>End Date</strong></td>
              <td><?php echo date('d-m-Y',strtotime($events[0]['end_date'])); ?></td>
            </tr>
                       
             <tr>
              <td><strong>Description Hindi</strong></td>
              <td><?php echo str_replace("#url#", base_url(), $events[0]['desc_hindi']); ?></td>
            </tr>
         
          
            <tr>
              <td><strong>Last modified on</strong></td>
              <td><?php if($events[0]['modified_dt'] == '0000-00-00 00:00:00'){ echo $events[0]['created_dt']; } else { echo $events[0]['modified_dt']; } ?></td>
            </tr>

            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
</div>