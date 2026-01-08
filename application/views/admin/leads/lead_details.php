<div class="content-wrapper" style="min-height: 946px;">


  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
        <?php echo 'Lead Details'; ?>
        <div style="float:right; padding:2px;">
          <a  href="<?php echo $module_url_path; ?>/leads"><button class="btn bg-info margin">Back</button></a>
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
              <td><?php echo $lead_info[0]['type_of_service']; ?></td>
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
                  <?php foreach($exleadDoc as  $key => $res  ){ ?>
                  <div class="col-md-4">
                    <a  class="lead-prev-doc" href="<?php echo base_url(); ?>uploads/leads/document/<?php echo $res['document']; ?>" target="_blank" download><?php echo ucfirst($res['document_about']); ?></a>
                  </div>
                <?php } ?>
              </td>
            </tr>
            
            <tr>
              <td><strong><?php echo 'Link' ?></strong></td>
              <td><?php echo $lead_info[0]['link']; ?></td>
            </tr>
            
            <tr>
              <td><strong><?php echo 'Lead Date' ?></strong></td>
              <td><?php echo date('d-m-Y',strtotime($lead_info[0]['last_modified'])); ?></td>
            </tr>
            
            <?php if(!empty($lead_info[0]['lead_added_by'])) { ?>
            <tr>
                <?php
                $emp_nm = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$lead_info[0]['lead_added_by']));
                ?>
              <td><strong><?php echo 'Lead Added By' ?></strong></td>
              <td><?php echo $emp_nm[0]['full_name']; ?></td>
            </tr>
            <?php } ?>
            
            <?php if(!empty($lead_info[0]['lead_final_status'])) { ?>
            <tr>
              <td><strong><?php echo 'Lead Status';  ?></strong></td>
              <td><?php echo $lead_info[0]['lead_final_status'];  ?></td>
            </tr>
            <?php } ?>

            <?php   if($lead_info[0]['assesment_date'] != NULL && $lead_info[0]['assesment_date'] != '0000-00-00')  { ?>
             <tr>
              <td><strong><?php echo 'Assesment Assign to Employee ID';  ?></strong></td>
              <td><?php echo $lead_info[0]['assesment_by'];  ?></td>
            </tr>
            <?php } ?>
            </tbody>
          </table>

            <?php   if($lead_info[0]['assesment_date'] == NULL || $lead_info[0]['assesment_date'] == '0000-00-00')  { ?>
            <?php
                    $emp_id =  $this->session->userdata('nabcons_emp_id');
                    //$emp_record = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$emp_id));
                    $emp_record = $this->master_model->getRecords("nabcons_module_setting",array('role'=>'BDU Admin'));
                    
                    if($emp_record[0]['head'] == $emp_id)
                        {
                     ?>
          <div class="card card-primary p-3">
             <!--<form method="post" id="assignForm" onsubmit="return validateForm()">-->
             <form role="form" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
              <input type="hidden" name="leadId" value="<?php echo $lead_info[0]['leadid']; ?>">
              <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" id="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>"> 
              <div class="row">
                <div class="col-sm-6">
                  <div class="form-group">
                    <label for="exampleInputEmail1">
                        Assign BDU Coordinator <font color="red">*</font>
                    </label>
                    <input type="text" name="assign_employee" id="assign_employee" class="form-control"  placeholder="Assign Employee" value="<?php echo !empty($lead_info)&&$lead_info[0]['assesment_by']!=''?$lead_info[0]['assesment_by']:set_value('assesment_by'); ?>" >
                    <div class="text-danger"></div>
                    <span class="text-danger" id="assign_employee_error" style="display:none"></span>

                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="form-group">
                    <label for="exampleInputEmail1">
                      Employee Name <font color="red">*</font>
                    </label>
                    <?php if(!empty($lead_info) && $lead_info[0]['assesment_by']!='') {
                        $emp_nm = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$lead_info[0]['assesment_by']));
                    ?>
                    <input type="text" name="assign_employee_name" class="form-control assign_employee_name" placeholder="Employee Name" value="<?php echo $emp_nm[0]['full_name']; ?>" readonly>
                    
                    <? } 
                    else
                    {?>
                    <input type="text" name="assign_employee_name" id="assign_employee_name" class="form-control assign_employee_name" placeholder="Employee Name" value="" readonly>
                    <?php } ?>
                    
                    
                    <div class="text-danger"></div>
                  </div>
                </div>
                </div>
                <div class="row">
                <div class="col-md-12">
                    
                        <input type="submit" name="submit" class="btn btn-success" value="Submit">

                          <a href="<?php echo base_url(); ?>webmanager/employee_master/user_directory" class="btn btn-primary" target="_blank"><b>Search Employee</b></a> 

                          
                        <?php 
                        }
                        ?>
                      
                </div>
              </div>
            </form>
          </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
</section>
</div>

<script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>

 <script>
function validateForm() 
{
    getCSRFToken();
  
  var assign_employee = $('#assign_employee').val();
  if (assign_employee == '' || assign_employee ==null) 
  {
    
    $('#assign_employee_error').text('Please Assign for Review');
    $( "#assign_employee" ).focus();
    $('#assign_employee_error').show();
    return false;
  }
  

}
</script>