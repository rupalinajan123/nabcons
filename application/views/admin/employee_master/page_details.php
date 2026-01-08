
<div class="content-wrapper" style="min-height: 946px;">


  <!-- Content Header (Page header) -->
  <section class="content-header  p-3">
    <h1>
   <?php echo $module_title; ?>
   <div style="float:right; padding:2px;">
    <a  href="<?php echo $module_url_path; ?>"><button class="btn bg-info margin"><i class="fa fa-arrow"></i>&nbsp;Back </button></a>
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
              <td width="17"><strong><?php echo 'Name'; ?></strong></td>
              <td width="32"><?php echo   $arr_data[0]['prefix']." ".$arr_data[0]['name']; ?></td>
            </tr>
            
            <tr>
              <td width="17"><strong><?php echo 'Company Name';  ?></strong></td>
              <td width="32"><?php echo $arr_data[0]['company_name']; ?></td>
            </tr>
            
            <tr>
              <td><strong><?php echo 'Address' ?></strong></td>
              <td><?php echo $arr_data[0]['address']; ?></td>
            </tr>
            
            
            <tr>
              <td><strong><?php echo 'Country' ?></strong></td>
              <td><?php echo $arr_data[0]['country']; ?></td>
            </tr>
            <tr>
              <td><strong><?php echo 'State' ?></strong></td>
              <td><?php echo $arr_data[0]['state']; ?></td>
            </tr>
            <tr>
              <td><strong><?php echo 'Mobile' ?></strong></td>
              <td><?php echo $arr_data[0]['mobile_no']; ?></td>
            </tr>
            
            <tr>
              <td><strong><?php echo 'ISD' ?></strong></td>
              <td><?php echo $arr_data[0]['isd']; ?></td>
            </tr>

            <tr>
             <td><strong><?php echo 'STD' ?></strong></td>
            <td><?php echo $arr_data[0]['std']; ?></td>
              
            </tr>

            <tr>
              <td><strong><?php echo 'FAX' ?></strong></td>
              <td><?php echo $arr_data[0]['fax']; ?></td>
            </tr>
            <tr>
              <td><strong><?php echo 'Message' ?></strong></td>
              <td> <?php echo $arr_data[0]['message']; ?></td> 
            </tr>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
</div>