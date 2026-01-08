
<div class="content-wrapper" style="min-height: 946px;">


  <!-- Content Header (Page header) -->
  <section class="content-header  p-3">
    <h1>
   <?php echo $module_title; ?>
   <div style="float:right; padding:2px;">
    <a  href="<?php echo $module_url_path; ?>"><button class="btn bg-info margin"><i class="fa fa-arrow"></i>Back</button></a>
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
              <td width="20%"><strong><?php echo 'English Title'; ?></strong></td>
              <td><?php echo   $arr_data[0]['name_english']; ?></td>
            </tr>
            
            <tr>
              <td><strong><?php echo 'Hindi Title ';  ?></strong></td>
              <td><?php echo $arr_data[0]['name_hindi']; ?></td>
            </tr>
            
            <tr>
              <td><strong><?php echo 'Start Date' ?></strong></td>
              <td><?php echo $arr_data[0]['start_date']; ?></td>
            </tr>
            
            
            <tr>
              <td><strong><?php echo 'End Date' ?></strong></td>
              <td><?php echo $arr_data[0]['end_date']; ?></td>
            </tr>

            <?php if(!empty($arr_data[0]['link_english'])) { ?>
             <tr>
              <td><strong><?php echo 'Link' ?></strong></td>
              <td> <a  href="<?php echo $arr_data[0]['link_english']; ?>" target="_blank">Link </a></td>
            </tr>
            <?php } ?>
            
            <?php if(!empty($arr_data[0]['document_english'])) { ?>
            <tr>
              <td><strong><?php echo 'Document English' ?></strong></td>
              <td>  <a href="<?php echo base_url(); ?>uploads/whats_new/<?php echo $arr_data[0]['document_english']; ?>" target="_blank">English View</a> <br/>
                       </td>
            </tr>
            <?php } ?>

            <?php if(!empty($arr_data[0]['document_hindi'])) { ?>
            <tr>
              <td><strong><?php echo 'Document Hindi' ?></strong></td>
              <td> <a href="<?php echo base_url(); ?>uploads/whats_new/<?php echo $arr_data[0]['document_hindi']; ?>" target="_blank">Hindi View</a> </td>
            </tr>
            <?php } ?>
            
             

          </table>
        </div>
      </div>
    </div>
  </div>
</section>
</div>