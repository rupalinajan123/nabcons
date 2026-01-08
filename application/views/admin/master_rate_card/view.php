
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
              <td width="18%"><strong><?php echo 'Category'; ?></strong></td>
              <td><?php echo $arr_data[0]['category']; ?></td>
            </tr>
            
            <tr>
              <td><strong><?php echo 'Position Name';  ?></strong></td>
              <td><?php echo $arr_data[0]['position_name']; ?></td>
            </tr>
            
            <tr>
              <td><strong><?php echo 'Sector' ?></strong></td>
              <td><?php echo $arr_data[0]['sector']; ?></td>
            </tr>
               <tr>
              <td><strong><?php echo 'Specialization' ?></strong></td>
              <td><?php echo $arr_data[0]['specialization']; ?></td>
            </tr>
            
            
            <tr>
              <td><strong><?php echo 'Minimum Experience' ?></strong></td>
              <td><?php echo $arr_data[0]['min_experience']; ?></td>
            </tr>

            <tr>
              <td><strong><?php echo 'Minimum Qualification' ?></strong></td>
              <td><?php echo $arr_data[0]['min_qualification']; ?></td>
            </tr>
            
            
            <tr>
              <td><strong><?php echo 'location' ?></strong></td>
              <td><?php echo $arr_data[0]['location']; ?></td>
            </tr>
            
            <tr>
              <td><strong><?php echo 'Payment Category' ?></strong></td>
              <td><?php echo $arr_data[0]['payment_category']; ?></td>
            </tr>

            <tr>
              <td><strong><?php echo 'Amount' ?></strong></td>
              <td><?php echo $arr_data[0]['amount']; ?></td>
            </tr>

          </table>
        </div>
      </div>
    </div>
  </div>
</section>
</div>