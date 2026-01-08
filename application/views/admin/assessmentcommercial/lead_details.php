
<div class="content-wrapper" style="min-height: 946px;">


  <!-- Content Header (Page header) -->
  <section class="content-header">
   <?php echo $module_title; ?>
   <div style="float:right; padding:2px;">
    <a  href="<?php echo $module_url_path; ?>"><button class="btn bg-info margin"><i class="fa fa-arrow-left"></i>&nbsp;Back </button></a>
  </div>  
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
              <td width="17"><strong><?php echo 'Lead Type'; ?></strong></td>
              <td width="32"> <?php
                            if($lead_info[0]['leadtype'] == '0')
                            {
                                echo 'Internal';
                            }
                            else
                            {
                                echo 'External';
                            }
                            ?> 
              </td>
            </tr>
            <tr>
              <td width="17"><strong><?php echo 'Name'; ?></strong></td>
              <td width="32"><?php echo $lead_info[0]['name']; ?></td>
            </tr>
            
            <tr>
              <td width="17"><strong><?php echo 'Email ID';  ?></strong></td>
              <td width="32"><?php echo $lead_info[0]['emailid']; ?></td>
            </tr>
            
            <tr>
              <td><strong><?php echo 'Mobile Number' ?></strong></td>
              <td><?php echo $lead_info[0]['mobile']; ?></td>
            </tr>
            
            <?php
            if($lead_info[0]['leadtype'] == '0')
                {
            ?>
            <tr>
              <td><strong><?php echo 'Type of Lead' ?></strong></td>
              <td><?php echo $lead_info[0]['type_of_lead']; ?></td>
            </tr>
            <?php
                }
                ?>
            
            
            <?php
            if($lead_info[0]['leadtype'] == '0')
                {
            ?>
            <tr>
              <td><strong><?php echo 'Source of Lead' ?></strong></td>
              <td><?php echo $lead_info[0]['source_of_lead']; ?></td>
            </tr>
            <?php
                }
                ?>
            
            <?php
            if($lead_info[0]['leadtype'] == '0')
                            {
            ?>
            <tr>
              <td><strong><?php echo 'Area of Operation' ?></strong></td>
              <td><?php echo $lead_info[0]['sectors_or_area_of_operation']; ?></td>
            </tr>
            <?php
            }
            ?>
            
            <?php
            if($lead_info[0]['leadtype'] == '1')
                {
            ?>
            <tr>
              <td><strong><?php echo 'Type of Service' ?></strong></td>
              <td><?php echo $lead_info[0]['type_of_services']; ?></td>
            </tr>
            <?php
            }
            ?>
            
            <?php
            if($lead_info[0]['leadtype'] == '1')
                {
            ?>
            <tr>
              <td><strong><?php echo 'Core Sector of Business' ?></strong></td>
              <td><?php echo $lead_info[0]['core_sector_business']; ?></td>
            </tr>
            <?php
            }
            ?>
            
            <tr>
              <td><strong><?php echo 'Lead Description' ?></strong></td>
              <td><?php echo $lead_info[0]['lead_description']; ?></td>
            </tr>
            
            <tr>
              <td><strong><?php echo 'Document' ?></strong></td>
              <td>
                  <?php
                            if($lead_info[0]['document'] != '')
                            {
                                if($lead_info[0]['leadtype'] == '0')
                                {
                            ?>
                                        <a href="<?php echo base_url(); ?>uploads/leads/internal/<?php echo $lead_info[0]['document']; ?>" download ><button class="btn btn-primary btn-sm">Download </button> </a>
                                <?php
                                }
                                else
                                {
                                ?>
                                <a href="<?php echo base_url(); ?>uploads/leads/external/<?php echo $lead_info[0]['document']; ?>" download ><button class="btn btn-primary btn-sm">Download </button> </a>
                                <?php
                                }
                            }
                            else
                            {
                                echo '';
                            }
                            ?>
              </td>
            </tr>
            
            <tr>
              <td><strong><?php echo 'Link' ?></strong></td>
              <td><?php echo $lead_info[0]['link']; ?></td>
            </tr>
            
            <tr>
              <td><strong><?php echo 'Last modified on' ?></strong></td>
              <td><?php echo $show_last_modified; ?> </td>
              <tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
</div>