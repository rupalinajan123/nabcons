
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
              <td width="22%"><strong>Title in English</strong></td>
              <td><?php echo $testimonials[0]['title']; ?></td>
            </tr>

            <tr>
              <td><strong>Title in Hindi</strong></td>
              <td><?php echo $testimonials[0]['title_hindi']; ?></td>
            </tr>
         
            <tr>
             <td><strong>Description in English</strong></td>
             <td>
              <textarea type="text" id="description" name="description" class="form-control"><?php echo $testimonials[0]['description']; ?></textarea>
              </td>
            </tr>

            <tr>
             <td><strong>Description in Hindi</strong></td>
             <td>
              <textarea type="text" id="description_hindi" name="description_hindi" class="form-control"><?php echo $testimonials[0]['description_hindi']; ?></textarea>
              </td>
            </tr>
            
            <tr>
              <td><strong>Image</strong></td>
              <td><img src="<?php echo base_url().$testimonials[0]['image']; ?>" height="50" width="50"></td>
            </tr>
            
            <tr>
              <td><strong>Person Name in English</strong></td>
              <td><?php echo $testimonials[0]['person_name']; ?></td>
            </tr>

            <tr>
              <td><strong>Person Name in Hindi</strong></td>
              <td><?php echo $testimonials[0]['pname_hindi']; ?></td>
            </tr>
            
            <tr>
             <td><strong>Designation in English</strong></td>
             <td>
              <textarea type="text" id="company_addr" name="company_addr" class="form-control"><?php echo $testimonials[0]['company_addr']; ?></textarea>
              </td>
            </tr>

            <tr>
             <td><strong>Designation in Hindi</strong></td>
             <td>
              <textarea type="text" id="company_addr_hindi" name="company_addr_hindi" class="form-control"><?php echo $testimonials[0]['company_addr_hindi']; ?></textarea>
              </td>
            </tr>
            
            <tr>
              <td><strong>Status</strong></td>
              <td><?php if($testimonials[0]['status'] == '1') { echo  'Active '; } else { echo 'Inactive'; } ?> </td> 
            </tr>
          
            <tr>
              <td><strong>Last modified on</strong></td>
              <td><?php if($testimonials[0]['modified_dt'] == '0000-00-00 00:00:00'){ echo $testimonials[0]['created_dt']; } else { echo $testimonials[0]['modified_dt']; } ?></td>
            </tr>

            </tfoot>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
</div>