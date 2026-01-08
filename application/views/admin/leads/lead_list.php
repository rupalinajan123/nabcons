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

     <?php echo 'Leads'; ?>
     <div style="float:right; padding:2px;">
      <a href="<?php echo base_url()?>webmanager/nlms/lead_overview_report" title="Download the Document"><button class="btn bg-info margin"> Lead Overview Report</button> </a>
      <a href="<?php echo base_url()?>webmanager/nlms/lead_report" title="Download the Document"><button class="btn bg-info margin"> Lead Count Report</button> </a>
    <a href="<?php echo base_url()?>webmanager/nlms/generate_excel?area_of_operation=<?php if(isset($_POST['area_of_operation'])) { echo $_POST['area_of_operation']; } ?>&start_date=<?php if(isset($_POST['start_date'])) { echo $_POST['start_date']; } ?>&end_date=<?php if(isset($_POST['end_date'])) { echo $_POST['end_date']; } ?>" title="Download the Document"><button class="btn bg-info margin"><span class="fa fa-download"></span> Download Excel</button> </a>
      <a  href="<?php echo base_url(); ?>webmanager/nlms/add_leads"><button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp;Add New Lead</button></a>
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
              
            <form method="post" action="">
            <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
            <div class="form-group row">
                <div class="col-md-4">
                    <label for="start_date">Area of Operations<font color="red"></font></label>
                     <select name="area_of_operation" id="area_of_operation" class="form-control" >
                                    <option value="">Select Sectors or Area of Operations</option>
                                    <option value="Agriculture" <?php if(isset($_POST['area_of_operation']) && $_POST['area_of_operation'] == "Agriculture") {echo 'selected' ; }?>>Agriculture</option>
                                    <option value="Animal Husbandry" <?php if(isset($_POST['area_of_operation']) && $_POST['area_of_operation'] == "Animal Husbandry") {echo 'selected' ; }?> >Animal Husbandry</option>
                                    <option value="Food Processing" <?php if(isset($_POST['area_of_operation']) && $_POST['area_of_operation'] == "Food Processing") {echo 'selected' ; }?>>Food Processing</option>
                                    <option value="Infrastructure" <?php if(isset($_POST['area_of_operation']) && $_POST['area_of_operation'] == "Infrastructure") {echo 'selected' ; }?>>Infrastructure (Civil)</option>
                                    <option value="Climate Change" <?php if(isset($_POST['area_of_operation']) && $_POST['area_of_operation'] == "Climate Change") {echo 'selected' ; }?>>Climate Change</option>
                                    <option value="Socio-Economic Studies" <?php if(isset($_POST['area_of_operation']) && $_POST['area_of_operation'] == "Socio-Economic Studies") {echo 'selected' ; }?>>Socio-Economic Studies</option>
                                    <option value="Skills for Livelihood" <?php if(isset($_POST['area_of_operation']) && $_POST['area_of_operation'] == "Skills for Livelihood") {echo 'selected' ; }?>>Skills for Livelihood</option>
                                    <option value="Banking" <?php if(isset($_POST['area_of_operation']) && $_POST['area_of_operation'] == "Banking") {echo 'selected' ; }?>>Banking others (kindly mention)</option>
                                    <option value="IT Consultancy" <?php if(isset($_POST['area_of_operation']) && $_POST['area_of_operation'] == "IT Consultancy") {echo 'selected' ; }?>>IT Consultancy</option>
                                </select>
                                <span class="text-danger" id="area_of_operation_error" style="display:none"></span>
                  </div>
                  <div class="col-md-3">
                    <label for="start_date">From Lead Date<font color="red"></font></label>
                     <input type="date" placeholder="Start date" name="start_date" class="form-control" id="start_date" value="<?php if(isset($_POST['start_date'])) { echo $_POST['start_date']; } ?>">
                     <span class="text-danger" id="start_date_error" style="display:none"></span>
                  </div>

                  <div class="col-md-3">
                    <label for="end_date">To Lead Date<font color="red"></font></label>
                    <input type="date"  placeholder="End Date" name="end_date" class="form-control" id="end_date" value="<?php if(isset($_POST['end_date'])) { echo $_POST['end_date']; } ?>">
                    <span class="text-danger" id="end_date_error" style="display:none"></span>
                  </div>
                  
                  <div class="col-md-2">
                      <label>&nbsp;</label><br>
                    <input type="submit" name="submit" class="btn btn-success btn-sm" value="Search">
                    <input type="button" name="reset" class="btn btn-info btn-sm" value="Reset" onclick="window.location='<?php echo base_url()?>webmanager/nlms/leads'">
                    <span></span>
                  </div>
            </div>
        </form>

            
                <?php  if(count($lead_info) > 0 ) 
                { ?>
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                       <tr>
                        <th style="width: 1px;">No.</th>
                        <!--<th style="width: 10px;">Lead Type</th>-->
                        <th style="width: 10px;">Name</th>
                        <th style="width: 23px;">Description</th>
                        <th style="width: 10px;">Area of Operations</th>
                        <th style="width: 8px;">Email</th>
                        <th style="width: 8px;">Lead Date</th>
                        <th style="width: 40px;">Action</th>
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
                        <?php /* ?><td>
                            <?php
                            
                            if($info['leadtype'] == '0')
                            {
                                echo 'Internal';
                            }
                            else
                            {
                                echo 'External';
                            }
                            ?>
                        </td><?php */ ?>
                        <td><?php if(strlen($info['name']) > 50){ echo substr($info['name'],0,50).'...'; } else { echo $info['name']; } ; ?></td>
                        <td><?php if(strlen($info['lead_description']) > 50){ echo substr($info['lead_description'],0,50).'...'; } else { echo $info['lead_description']; } ; ?></td>
                        <td><?php echo $info['sectors_or_area_of_operation']; ?></td>
                        <td><?php if(strlen($info['emailid']) > 40){ echo substr($info['emailid'],0,40).'...'; } else { echo $info['emailid']; }  ; ?></td>
                        
                        <td><?php echo date('d-m-Y',strtotime($info['leaddate'])); ?></td>
                        <td class="lead-actions">
                            
                            
                           <!--Condition for Assessment-->
                           
                          <?php
                          $assmt_info =  $this->master_model->getRecords("nabcons_assessment",array("ldid"=>$info['leadid']));
                          
                              if(!empty($info['assesment_date']) && ($info['assesment_by'] == $emp_id || in_array($emp_id,$makerid) || $adm_record[0]['user_role'] == 'Admin' || $info['vertical_submission_by'] == $emp_id  || $info['costing_by'] == $emp_id ))
                              {
                                  if(!empty($assmt_info) && $assmt_info[0]['action'] == 'Hold')
                                  {
                                      ?>
                                <a href="<?php echo base_url();?>webmanager/nlms/addcommercial/<?php echo $info['leadid']; ?>"><button class="btn btn-alert btn-sm">Assessment</button></a>  
                                      <?php
                                  }else{
                             ?>
                                <a href="<?php echo base_url();?>webmanager/nlms/addcommercial/<?php echo $info['leadid']; ?>"><button class="btn btn-success btn-sm">Assessment</button></a>
                             <?php
                                  }
                              }
                              ?>
                              
                            <?php
                              
                              if(empty($info['assesment_date']) && $info['assesment_by'] == $emp_id)
                              {
                                if(!empty($assmt_info) && $assmt_info[0]['action'] == 'Hold')
                                  {
                                      ?>
                                <a href="<?php echo base_url();?>webmanager/nlms/addcommercial/<?php echo $info['leadid']; ?>"><button class="btn btn-alert btn-sm">Assessment</button></a>  
                                      <?php
                                  }else{
                             
                             ?>
                                <a href="<?php echo base_url();?>webmanager/nlms/addcommercial/<?php echo $info['leadid']; ?>"><button class="btn btn-warning btn-sm">Assessment</button></a>
                             <?php
                              }
                              }
                              ?>
                              
                              
                              
                          <!--Condition for Verification-->
                          <?php
                          $ver_info =  $this->master_model->getRecords("nabcons_assessment_verification",array("ldid"=>$info['leadid']));
                          
                            //   if($info['verification_by'] == $emp_id || (!empty($info['verification_date'] && (in_array($emp_id,$makerid) || $info['assesment_by'] == $emp_id))))
                              
                              if(!empty($info['verification_date']) && ($info['verification_by'] == $emp_id || in_array($emp_id,$makerid) || $adm_record[0]['user_role'] == 'Admin' || $info['assesment_by'] == $emp_id || $info['vertical_submission_by'] == $emp_id || $info['costing_by'] == $emp_id))
                              
                              {
                                  if(!empty($ver_info) && $ver_info[0]['action'] == 'Forward' && $ver_info[0]['final_submit'] == '1')
                                    {
                                      ?>
                                      <a href="<?php echo base_url();?>webmanager/nlms/verification/<?php echo $info['leadid']; ?>"><button class="btn btn-success btn-sm"> Verification</button></a>
                                      <?php
                                    }else if($ver_info[0]['action'] != 'Hold'){
                                    	?>
                                    	<a href="<?php echo base_url();?>webmanager/nlms/verification/<?php echo $info['leadid']; ?>"><button class="btn btn-warning btn-sm">Verification</button></a>  
                                    	<?php
                                    }
                              }
                          ?>
                          
                          <?php
                              if(!empty($ver_info) && $ver_info[0]['action'] == 'Hold')
                                {
                                	?>
                                	<a href="<?php echo base_url();?>webmanager/nlms/verification/<?php echo $info['leadid']; ?>"><button class="btn btn-alert btn-sm">Verification</button></a> 
                                	<?php
                                }
                               else if(empty($info['verification_date']) && $info['verification_by'] == $emp_id)
                                {
                             if(!empty($assmt_info) && $assmt_info[0]['action'] == 'Forward' && $assmt_info[0]['final_submit'] == '1')
                                    {
                                      ?>
                                  <a href="<?php echo base_url();?>webmanager/nlms/verification/<?php echo $info['leadid']; ?>"><button class="btn btn-warning btn-sm">Verification</button></a>  
                             <?php
                                  }}
                                      ?>
                              
                          
                          
                          <!--Condition for Vertical Submission-->
                          <?php
                          
                        //   if($info['vertical_submission_by'] == $emp_id || (!empty($info['vertical_submission_date'] && (in_array($emp_id,$makerid) || $info['assesment_by'] == $emp_id || $info['verification_by'] == $emp_id))))
                          if(!empty($info['vertical_submission_date']) && ($info['vertical_submission_by'] == $emp_id || in_array($emp_id,$makerid) || $adm_record[0]['user_role'] == 'Admin' || $info['assesment_by'] == $emp_id || $info['verification_by'] == $emp_id))
                          {
                              if(!empty($ver_info && $ver_info[0]['action'] == 'Forward' && $ver_info[0]['final_submit'] == '1'))
                                    {
                          ?>
                          <a href="<?php echo base_url();?>webmanager/nlms/verticalsubmission/<?php echo $info['leadid']; ?>"><button class="btn btn-success btn-sm">Vertical Submission</button></a>
                          <?php
                                    }
                          }
                          ?>
                          
                          
                          <?php
                              
                              if(empty($info['vertical_submission_date']) && $info['vertical_submission_by'] == $emp_id)
                              {

                                if(!empty($ver_info && $ver_info[0]['action'] == 'Forward' && $ver_info[0]['final_submit'] == '1'))
                                    {

                             ?>
                                <a href="<?php echo base_url();?>webmanager/nlms/verticalsubmission/<?php echo $info['leadid']; ?>"><button class="btn btn-warning btn-sm">Vertical Submission</button></a>
                             <?php
                              } }
                              ?>
                              
                              
                          
                          <!--Condition for Costing-->
                          <?php
                          $vert_info =  $this->master_model->getRecords("nabcons_verticalsubmission",array("lead_id"=>$info['leadid']));
                          
                        //   if($info['costing_by'] == $emp_id || (!empty($info['costing_date'] && (in_array($emp_id,$makerid) || $info['assesment_by'] == $emp_id || $info['verification_by'] == $emp_id))))
                          if(!empty($info['costing_date']) && ($info['costing_by'] == $emp_id || in_array($emp_id,$makerid) || $adm_record[0]['user_role'] == 'Admin' || $info['assesment_by'] == $emp_id || $info['verification_by'] == $emp_id || $info['vertical_submission_by'] == $emp_id))
                          {
                              if(!empty($ver_info && $vert_info[0]['final_submit'] == '1'))
                                    {
                          ?>
                          <a href="<?php echo base_url();?>webmanager/nlms/costing/<?php echo $info['leadid']; ?>"><button class="btn btn-success btn-sm">Costing</button></a>
                          <?php
                                    }
                          }
                          ?>
                          
                          
                          <?php
                              
                              if(empty($info['costing_date']) && $info['costing_by'] == $emp_id)
                              {
                                if(!empty($ver_info && $vert_info[0]['final_submit'] == '1'))
                                    {
                             ?>
                                <a href="<?php echo base_url();?>webmanager/nlms/costing/<?php echo $info['leadid']; ?>"><button class="btn btn-warning btn-sm">Costing</button></a>
                             <?php
                                  }
                              }
                              ?>
                              
                              
                              
                          
                          <!--Condition for Close Lead-->
                          <?php
                        //   if($info['closing_lead_by'] == $emp_id || (!empty($info['closing_lead_date'] && (in_array($emp_id,$makerid) || $info['assesment_by'] == $emp_id))))
                          
                          if(!empty($info['closing_lead_date']) && ($info['closing_lead_by'] == $emp_id || in_array($emp_id,$makerid) || $adm_record[0]['user_role'] == 'Admin' || $info['assesment_by'] == $emp_id))
                          {
                          ?>
                          <a href="<?php echo base_url();?>webmanager/nlms/closinglead/<?php echo $info['leadid']; ?>"><button class="btn btn-success btn-sm">Close Lead</button></a>
                          <?php
                          }
                          ?>
                          
                          <?php
                              
                              if(empty($info['closing_lead_date']) && $info['closing_lead_by'] == $emp_id)
                              {
                             ?>
                                <a href="<?php echo base_url();?>webmanager/nlms/closinglead/<?php echo $info['leadid']; ?>"><button class="btn btn-warning btn-sm">Close Lead</button></a>
                             <?php
                              }
                              ?>
                          
                          
                          <!--Condition for Lead Status-->
                          
                          <?php
                           
                                if(!empty($info['lead_final_status']) && (in_array($emp_id,$makerid) || $adm_record[0]['user_role'] == 'Admin' || $info['assesment_by'] == $emp_id))
                                {
                                	if($info['lead_final_status']=='Put On Hold')
                                	{
                                		?>
                                	<a href="javascript:void(0);"><button class="btn btn-alert btn-sm"><?php echo $info['lead_final_status']; ?></button></a>	
                                		<?php
                                	}else{
                                ?>

                            <a href="javascript:void(0);"><button class="btn btn-primary btn-sm"><?php echo $info['lead_final_status']; ?></button></a>
                             <?php
                             		}
                              }
                              ?>
                          
                         
                           
                          <!--Condition for Assign and Details-->
                            <?php
                            $emp_id =  $this->session->userdata('nabcons_emp_id'); 
                            $emp_record = $this->master_model->getRecords("nabcons_module_setting",array('role'=>'BDU Admin'));
                            $headid = (explode(",",$emp_record[0]['head']));
                            
                            if(empty($info['assesment_by']) && in_array($emp_id,$headid))
                            { 
                            ?>
                                <a href="<?php echo base_url();?>webmanager/nlms/lead_details/<?php echo $info['leadid'];  ?>" ><button class="btn btn-info btn-sm">Assign</button></a>
                            <?php
                           }
                           elseif(empty($info['assesment_date']) && in_array($emp_id,$headid))
                            {
                            ?>
                                <a href="<?php echo base_url();?>webmanager/nlms/lead_details/<?php echo $info['leadid'];  ?>" ><button class="btn btn-info btn-sm">Reassign</button></a>
                            <?php
                            }
                        
                           elseif(in_array($emp_id,$headid) || $adm_record[0]['user_role'] == 'Admin' || $info['assesment_by'] == $emp_id || $info['vertical_submission_by'] == $emp_id || $info['closing_lead_by'] == $emp_id || $info['lead_added_by'] == $emp_id)
                           {
                            
                            ?>
                            <a href="<?php echo base_url();?>webmanager/nlms/lead_details/<?php echo $info['leadid'];  ?>" ><button class="btn btn-info btn-sm">Details</button></a>
                            <?php
                                    }
                                    
                            elseif($info['verification_by'] == $emp_id)
                            {
                                    if(!empty($assmt_info && $assmt_info[0]['action'] == 'Forward' && $assmt_info[0]['final_submit'] == '1'))
                                   
                                    {
                                        ?>
                                        <a href="<?php echo base_url();?>webmanager/nlms/lead_details/<?php echo $info['leadid'];  ?>" ><button class="btn btn-info btn-sm">Details</button></a>
                                        <?php
                                    }
                           }
                           elseif($info['costing_by'] == $emp_id)
                            {
                                    if(!empty($ver_info && $ver_info[0]['action'] == 'Forward' && $ver_info[0]['final_submit'] == '1'))
                                    {
                                        ?>
                                        <a href="<?php echo base_url();?>webmanager/nlms/lead_details/<?php echo $info['leadid'];  ?>" ><button class="btn btn-info btn-sm">Details</button></a>
                                        <?php
                                    }
                           }
                           ?>
                           
                           <?php
                           
                                if(!empty($info['lead_final_status']) && (in_array($emp_id,$makerid) || $adm_record[0]['user_role'] == 'Admin' || $info['assesment_by'] == $emp_id))
                                {
                                ?>
                            <a title="Download PDF" href="<?php echo base_url(); ?>webmanager/nlms/generate_pdf/<?php echo $info['leadid'];  ?>"><i class="far fa-file-pdf" style="font-size:20px"></i></a>
                             <?php
                              }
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