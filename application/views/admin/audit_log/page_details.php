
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
              <td width="17"><strong><?php echo 'Log Title'; ?></strong></td>
              <td width="32"><?php echo   $arr_data[0]['logs_title']; ?></td>
            </tr>
            
            <tr>
              <td width="17"><strong><?php echo 'Log Description ';  ?></strong></td>
              <td width="32"><?php echo  isset($arr_data[0]['logs_description'])&&$arr_data[0]['logs_description']!=''?$arr_data[0]['logs_description']:''; ?></td>
            </tr>
            
            <tr>
              <td><strong><?php echo 'Log Previous Description ' ?></strong></td>
              <td><?php echo  isset($arr_data[0]['logs_previous_data'])&&$arr_data[0]['logs_previous_data']!=''?$arr_data[0]['logs_previous_data']:''; ?></td>
            </tr>
            
            
            <tr>
              <td><strong><?php echo 'Added By' ?></strong></td>
              <td><?php echo $user_data[0]['full_name']; ?></td>
            </tr>

             <tr>
              <td><strong><?php echo 'IP Address' ?></strong></td>
              <td><?php echo $arr_data[0]['ip_address']; ?></td>

            </td>
            </tr>
            <tr>
              <td><strong><?php echo 'Log Type' ?></strong></td>
              <td><?php echo $arr_data[0]['log_type']; ?></td>
            </tr>
            
            
            <tr>
              <td><strong><?php echo 'Created On' ?></strong></td>
              <td><?php echo $arr_data[0]['log_created_on']; ?>  </td>
            </tr>

           
             

          </table>
        </div>
      </div>
    </div>
  </div>
</section>
</div>