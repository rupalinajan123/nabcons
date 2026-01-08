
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
              <td width="18%"><strong><?php echo 'English Title'; ?></strong></td>
              <td><?php echo   $arr_data[0]['name_english']; ?></td>
            </tr>
            
            <tr>
              <td><strong><?php echo 'Hindi Title ';  ?></strong></td>
              <td><?php echo $arr_data[0]['name_hindi']; ?></td>
            </tr>
            
            <tr>
              <td><strong><?php echo 'Start Date' ?></strong></td>
              <td><?php echo $arr_data[0]['career_start_date']; ?></td>
            </tr>
               <tr>
              <td><strong><?php echo 'End Date' ?></strong></td>
              <td><?php echo $arr_data[0]['career_end_date']; ?></td>
            </tr>
            
            
            <tr>
              <td><strong><?php echo 'URL Title English' ?></strong></td>
              <td><?php echo $arr_data[0]['url_title_english']; ?></td>
            </tr>

            <tr>
              <td><strong><?php echo 'URL Title Hindi' ?></strong></td>
              <td><?php echo $arr_data[0]['url_title_hindi']; ?></td>
            </tr>
            
            
            <tr>
              <td><strong><?php echo 'URL' ?></strong></td>
              <td><?php echo $arr_data[0]['url']; ?></td>
            </tr>


            <tr>
              <td><strong><?php echo 'Document Title English' ?></strong></td>
              <td><?php echo $arr_data[0]['document_name_english']; ?></td>
            </tr>

            <tr>
              <td><strong><?php echo 'Document Title Hindi' ?></strong></td>
              <td><?php echo $arr_data[0]['document_name_hindi']; ?></td>
            </tr>
            
            <tr>
              <td><strong><?php echo 'Employee Type' ?></strong></td>
              <td><?php echo $arr_data[0]['employeetypes']; ?></td>
            </tr>
            
             <td><strong><?php echo 'Document' ?></strong></td>
            <td>    <a href="<?php echo base_url(); ?>uploads/career/<?php echo $arr_data[0]['document']; ?>" target="_blank">View</a></td>
              
            </tr>

          </table>
        </div>
      </div>
    </div>
  </div>
</section>
</div>