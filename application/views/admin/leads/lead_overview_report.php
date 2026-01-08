<style>
    .btn-alert{
            background: #8A2BE2;
            color: white;
    }
    .btn-alert:hover{
            color: white;
    }
</style>
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>

     <?php echo 'Lead Overview Report'; ?>
     <div style="float:right; padding:2px;">
      <a  href="<?php echo base_url(); ?>webmanager/nlms/generate_excel_overview_report"><button class="btn bg-info margin"><span class="fa fa-download"></span> Download Excel</button></a>
      <a  href="<?php echo base_url(); ?>webmanager/nlms/leads"><button class="btn bg-info margin">&nbsp;Back</button></a>
    </div>  


  </h1>
</section>

<span class="clearfix"> </span>
<?php $back = $this->uri->segment(3);?>
<!-- Main content -->
<section class="content">
  <div class="container-fluid">
    <div class="row">
      <!-- left column -->
      <div class="col-md-12">
        <!-- general form elements -->
        <div class="card card-primary card-outline">
        
        

          <div class="card-body table-responsive" style="overflow:hidden;">
              <?php $this->load->view('admin/layout/admin_alert'); ?>
            
                <?php  if(count($lead_info) > 0 ) 
                { ?>
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                       <tr>
                        <th style="width: 1px;">No.</th>
                        <th style="width: 10px;">Type Of Lead</th>
                        <th style="width: 10px;">Area of Operations</th>
                        <th style="width: 8px;">Lead Description</th>
                        <!-- <th style="width: 8px;">Lead Date</th> -->
                        <th style="width: 40px;">Submission Date</th>
                        <th style="width: 40px;">Pending Action</th>
                        <th style="width: 40px;">Pending At</th>
                        <th style="width: 40px;">Pending Since (Days)</th>
                      </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $emp_id =  $this->session->userdata('nabcons_emp_id'); 
                            $emp_record = $this->master_model->getRecords("nabcons_module_setting",array('role'=>'BDU Admin'));
                            $makerid = (explode(",",$emp_record[0]['maker']));
                            array_push($makerid,$emp_record[0]['head']);
                            
                            $adm_record = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$emp_id));
                            ?>
                     <?php  
                     $i=1;
                     foreach($lead_info as $info) 
                     { 
                         if($info['lead_added_by'] == $emp_id || $info['assesment_by'] == $emp_id || $info['verification_by'] == $emp_id || $info['vertical_submission_by'] == $emp_id || $info['costing_by'] == $emp_id || $info['closing_lead_by'] == $emp_id || $adm_record[0]['user_role'] == 'Admin' || in_array($emp_id,$makerid))
                         {
                       ?>
                       <tr>
                        <td><?php echo $i; ?></td>
                      
                        <td><?php echo $info['type_of_lead']; ?></td>
                        
                        <td><?php echo $info['sectors_or_area_of_operation']; ?></td>

                        <?php $description = strip_tags($info['lead_description']);
                        if (strlen($description) > 500) {

                            // truncate description
                            $descriptionCut = substr($description, 0, 100);
                            $endPoint = strrpos($descriptionCut, ' ');

                            //if the description doesn't contain any space then it will cut without word basis.
                            $description = $endPoint? substr($descriptionCut, 0, $endPoint) : substr($descriptionCut, 0);
                            $description .= '....';
                        } ?>


                        <td><?php echo $description; ?></td>
                        
                        
                        <!-- <td><?php echo date('d-m-Y',strtotime($info['leaddate'])); ?></td> -->
                        <td><?php echo date('d-m-Y',strtotime($info['last_modified'])); ?></td>
                        <td class="lead-actions">
                          <?php
                          $assmt_info =  $this->master_model->getRecords("nabcons_assessment",array("ldid"=>$info['leadid']));

                            $ver_info =  $this->master_model->getRecords("nabcons_assessment_verification",array("ldid"=>$info['leadid']));
                            $vert_info =  $this->master_model->getRecords("nabcons_verticalsubmission",array("lead_id"=>$info['leadid']));
                          
                              
                            if(empty($info['lead_assigned_by']) )
                            {
                                  echo 'Leads Pending At BDU Allocation Stage';
                                  $pendingAtName = 'BDU';
                            }
                            else if(!empty($info['lead_assigned_by']) && $info['vertical_submission_by']=='')
                            {
                                echo 'Leads Under BDU Assessment State';
                                $pendingAt = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$info['lead_assigned_by']));
                                $pendingAtName = $pendingAt[0]['full_name'];
                            }
                            else if(!empty($info['lead_assigned_by']) && $info['vertical_submission_by']=='')
                            {
                                  echo 'Leads pending for vertical allotment';
                                  $pendingAt = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$info['lead_assigned_by']));
                                  $pendingAtName = $pendingAt[0]['full_name'];
                            }
                            
                            else if(!empty($info['vertical_submission_by']) && empty($info['costing_by']) )
                            {
                                  echo 'Leads Pending at Vertical Spock Allotment';
                                  $pendingAt = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$info['vertical_submission_by']));
                                  $pendingAtName = $pendingAt[0]['full_name'];
                            }
                          else if(!empty($info['costing_by']) && empty($info['closing_lead_by']) )
                          {
                                  echo 'Leads Pending at Vertical Costing Submission';
                                  $pendingAt = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$info['costing_by']));
                                  $pendingAtName = $pendingAt[0]['full_name'];
                          }
                          
                          else if(!empty($info['costing_by']) && !empty($info['closing_lead_by']) && empty($info['lead_final_status']) )
                          {
                                  echo 'Leads Pending for Final Submission';
                                  $pendingAt = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$info['closing_lead_by']));
                                  $pendingAtName = $pendingAt[0]['full_name'];
                          }
                          
                          else if(!empty($info['costing_by']) && !empty($info['closing_lead_by']) && !empty($info['lead_final_status']) && $info['lead_final_status']!='Put On Hold' )
                          {
                                echo 'Leads Submitted';
                                $pendingAtName = '';
                          }
                          else if(!empty($info['costing_by']) && !empty($info['closing_lead_by']) && !empty($info['lead_final_status']) && $info['lead_final_status']=='Put On Hold' )
                          {
                                echo 'Leads Submitted On Hold';
                                $pendingAt = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$info['closing_lead_by']));
                                  $pendingAtName = $pendingAt[0]['full_name'];
                          }
                           
                          ?>
                        
                        </td>
                        <td>
                          <?php echo $pendingAtName; ?>
                        </td>
                        <td>
                          <?php
                          $date1 = date_create(date('Y-m-d',strtotime($info['last_modified'])));
                          $date2 = date_create(date('Y-m-d'));

                          //difference between two dates
                          $diff = date_diff($date1,$date2);

                          //count days
                          $no_of_days = $diff->format("%a");
                          echo $no_of_days.' Days';
                          ?>
                        </td>
                      </tr>
                      <?php $i++; } } ?>
                    </tfoot>
                  </table>
                  <?php } else
                  {echo '<div class="alert alert-danger alert-dismissable">
                  <i class="fa fa-ban"></i>
                  <b>Alert!</b>
                  Sorry No records available
                </div>' ; } ?>
              </div>
            </div>
            <!-- /.box -->







          </div>
        </div>
        <!--/.col (left) -->
        <!-- right column -->

        <!--/.col (right) -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>