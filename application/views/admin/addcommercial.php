<style type="text/css">
  #preloader-loader {
position: fixed;
top: 0;
left: 0;
right: 0;
bottom: 0;
z-index: 9999;
overflow: hidden;
background: rgba(0,0,0,0.5);
}

#preloader-loader:before {
content: "";
position: fixed;
top: calc(50% - 30px);
left: calc(50% - 30px);
border: 6px solid #f2f2f2;
border-top: 6px solid #c80032;
border-radius: 50%;
width: 60px;
height: 60px;
-webkit-animation: animate-preloader 1s linear infinite;
animation: animate-preloader 1s linear infinite;
}
</style>
<div id="preloader-loader" style="display:none;"></div>
<div class="content-wrapper" style="min-height: 946px;">
    <section class="content-header p-3">
      <h1>
          <?php echo $page_title; ?>
          <div style="float:right; padding:2px;">
            <a  href="<?php echo $module_url_path; ?>/leads"><button class="btn bg-info margin">&nbsp;Back </button></a>
          </div>
      </h1> 
    </section>
    <!-- Content Header (Page header) -->
    <!-- <section class="content-header p-3">
      <h1>
       <?php echo $page_title; ?>
       <div style="float:right; padding:2px;">
      
      </div>  
      </h1>
    </section> -->
<span class="clearfix"> </span>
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
                <form role="form" method="post" enctype="multipart/form-data">
                <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>"> 
                <input type="hidden" name="leadid" class="form-control" id="leadid"  value="<?php echo $page_info[0]['leadid']; ?>" >
                    <div class="box-body">
                      <div class="row">
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Name<font color="red">*</font>
                            </label>
                            <input type="text" name="name" class="form-control" id="name"  value="<?php echo $page_info[0]['name']; ?>" readonly>
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Email <font color="red">*</font>
                            </label>
                            <input type="text" name="emailid" class="form-control" id="emailid"  value="<?php echo $page_info[0]['emailid']; ?>" readonly>
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Mobile <font color="red">*</font>
                            </label>
                            <input type="text" name="mobile" class="form-control" id="mobile"  value="<?php echo $page_info[0]['mobile']; ?>" readonly>
                          </div>
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Type of Lead <font color="red">*</font>
                            </label>
                            <select name="type_of_lead" id="type_of_lead" class="form-control" >
                                <option value="">Select Type of Lead</option>
                                <option value="EOI" <?php if($page_info[0]['type_of_lead']=='EOI') {echo 'selected="selected"' ; } ?>>EOI</option>
                                <option value="BID" <?php if($page_info[0]['type_of_lead']=='BID') {echo 'selected="selected"' ; } ?>>BID</option>
                                <option value="QUOTE" <?php if($page_info[0]['type_of_lead']=='QUOTE') {echo 'selected="selected"' ; } ?>>QUOTE</option>
                                <option value="SAP" <?php if($page_info[0]['type_of_lead']=='SAP') {echo 'selected="selected"' ; } ?>>SAP</option>
                                <option value="DPR" <?php if($page_info[0]['type_of_lead']=='DPR') {echo 'selected="selected"' ; } ?>>DPR</option>
                                <option value="ME" <?php if($page_info[0]['type_of_lead']=='ME') {echo 'selected="selected"' ; } ?>>ME</option>
                                <option value="Impact Assessment (IA)" <?php if($page_info[0]['type_of_lead']=='Impact Assessment (IA)') {echo 'selected="selected"' ; } ?>>Impact Assessment (IA)</option>
                                <option value="PMC" <?php if($page_info[0]['type_of_lead']=='PMC') {echo 'selected="selected"' ; } ?>>PMC</option>
                                <option value="TPM/IA" <?php if($page_info[0]['type_of_lead']=='TPM/IA') {echo 'selected="selected"' ; } ?>>TPM/IA</option>
                                <option value="Documentation" <?php if($page_info[0]['type_of_lead']=='Documentation') {echo 'selected="selected"' ; } ?>>Documentation</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Sectors or Area of Operations <font color="red">*</font>
                            </label>
                            <select name="area_of_operation" id="area_of_operation" class="form-control" >
                                <option value="">Select Sectors or Area of Operations</option>
                                <option value="Agriculture" <?php if($page_info[0]['sectors_or_area_of_operation']=='Agriculture') {echo 'selected="selected"' ; } ?>>Agriculture</option>
                                <option value="AH" <?php if($page_info[0]['sectors_or_area_of_operation']=='AH') {echo 'selected="selected"' ; } ?>>Animal Husbandry</option>
                                <option value="FP" <?php if($page_info[0]['sectors_or_area_of_operation']=='FP') {echo 'selected="selected"' ; } ?>>Food Processing</option>
                                <option value="Infrastructure" <?php if($page_info[0]['sectors_or_area_of_operation']=='Infrastructure') {echo 'selected="selected"' ; } ?>>Infrastructure (Civil)</option>
                                <option value="CC" <?php if($page_info[0]['sectors_or_area_of_operation']=='CC') {echo 'selected="selected"' ; } ?>>Climate Change</option>
                                <option value="SES" <?php if($page_info[0]['sectors_or_area_of_operation']=='SES') {echo 'selected="selected"' ; } ?>>Socio-economic studies</option>
                                <option value="SL" <?php if($page_info[0]['sectors_or_area_of_operation']=='SL') {echo 'selected="selected"' ; } ?>>Skills for livelihood</option>
                                <option value="Banking" <?php if($page_info[0]['sectors_or_area_of_operation']=='Banking') {echo 'selected="selected"' ; } ?>>Banking others (kindly mention)</option>
                              </select>
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Type of Service <font color="red">*</font>
                            </label>
                            <select name="type_of_services" id="type_of_services" class="form-control" >
                            <option value="">Select Type of Service</option>
                            <option value="DPR" <?php if($page_info[0]['type_of_services']=='DPR') {echo 'selected="selected"' ; } ?>>DPR</option>
                            <option value="ME" <?php if($page_info[0]['type_of_services']=='ME') {echo 'selected="selected"' ; } ?>>ME</option>
                            <option value="IA" <?php if($page_info[0]['type_of_services']=='IA') {echo 'selected="selected"' ; } ?>>IA</option>
                            <option value="SAP" <?php if($page_info[0]['type_of_services']=='SAP') {echo 'selected="selected"' ; } ?>>SAP</option>
                            <option value="others" <?php if($page_info[0]['type_of_services']=='others') {echo 'selected="selected"' ; } ?>>others</option>
                          </select>
                          </div>
                        </div>
                      </div>
                   
                      <div class="form-group">
                        <label for="exampleInputEmail1">
                            Lead Description <font color="red">*</font>
                        </label>
                       <textarea type="text" placeholder="Lead Description" id="lead_description" name="lead_description" class="form-control ckeditor" ><?php echo set_value('lead_description'); ?><?php echo $page_info[0]['lead_description']; ?></textarea>
                      </div>
                  
                      <div class="form-group addtr">
                        <label for="exampleInputEmail1">
                            Document <font color="red">*</font> &nbsp;
                              <?php if(isset($page_info[0]['document']) && $page_info[0]['document']!=''){ ?>
                             <a href="<?php echo base_url(); ?>uploads/leads/internal/<?php echo $page_info[0]['document']; ?>" target="_blank" download> Previous Document </a>
                              <?php } ?>
                        </label>
                       <div class="custom-file">
                         <input type="file" name="document" id="document" class="custom-file-input" accept=".png,.jpg,.jpeg,.pdf,.zip,.doc" value="<?php echo set_value('document'); ?>" >
                         <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                       </div>
                        <a href="javascript:void(0);" class="btn btn-success appendleads "><span class="fa fa-plus"></span></a> 
                      
                      </div>
                   
                      <div class="form-group ">
                      <?php if(isset($extraDoc) && !empty($extraDoc)) { ?>
                        <?php foreach($extraDoc as  $key => $res  ){ ?>
                        <div  id="extraDoc<?php echo $res['id']; ?>">
                          <a href="<?php echo base_url(); ?>uploads/leads/internal/<?php echo $res['document']; ?>"   target="_blank" download>   Previous Document <?php echo $key+1; ?></a> <a href="javascript:void(0);" class="btn btn-danger removePrevious"   data-id="<?php echo $res['id']; ?>"><span class="fa fa-minus"></span></a> </div>
                        <?php } ?>
                        <?php } ?>
                      </div>
                   
                      <div class="row">
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Lead Link (If Any) <font color="red">*</font>
                            </label>
                           <input type="url" name="link" id="link"   class="form-control" pattern="https?://.+" value="<?php echo isset($page_info[0]['link']) && $page_info[0]['link']!=''?$page_info[0]['link']:set_value('link'); ?>">

                           <?php if(isset($page_info[0]['link']) && $page_info[0]['link']!=''){ ?>
                           <a href="<?php echo $page_info[0]['link']; ?>" target="_blank"> Previous Link </a>
                            <?php } ?>
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Turn Over Criteria <font color="red">*</font>
                            </label>
                           <input type="text" name="turn_over_criteria" id="turn_over_criteria" class="form-control" placeholder="Turn Over Criteria" value="<?php echo !empty($assementData)&&$assementData[0]['turn_over_criteria']!=''?$assementData[0]['turn_over_criteria']:set_value('turn_over_criteria'); ?>" >
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Eligibility Criteria <font color="red">*</font>
                            </label>
                           <input type="text" name="eligibility_criteria" id="eligibility_criteria" class="form-control" placeholder="Eligibility Criteria" value="<?php  echo !empty($assementData)&&$assementData[0]['eligibility_criteria']!=''?$assementData[0]['eligibility_criteria']:set_value('eligibility_criteria'); ?>" >
                          </div>
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Other 1 <font color="red">*</font>
                            </label>
                           <input type="text" name="other1" id="other1" class="form-control" placeholder="Other 1" value="<?php echo !empty($assementData)&&$assementData[0]['other1']!=''?$assementData[0]['other1']:set_value('other1'); ?>" >
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Other 2 <font color="red">*</font>
                            </label>
                           <input type="text" name="other2" id="other2" class="form-control" placeholder="Other 2" value="<?php echo !empty($assementData)&&$assementData[0]['other2']!=''?$assementData[0]['other2']:set_value('other2'); ?>" >
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Other 3 <font color="red">*</font>
                            </label>
                           <input type="text" name="other3" id="other3" class="form-control" placeholder="Other 3" value="<?php echo !empty($assementData)&&$assementData[0]['other3']!=''?$assementData[0]['other3']:set_value('other3'); ?>" >
                          </div>
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Total Years of operation <font color="red">*</font>
                            </label>
                           <input type="text" name="total_years_operation" id="total_years_operation" class="form-control" placeholder="Total Years of operation" value="<?php echo !empty($assementData)&&$assementData[0]['total_years_operation']!=''?$assementData[0]['total_years_operation']:set_value('total_years_operation'); ?>" >
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Specialization <font color="red">*</font>
                            </label>
                           <input type="text" name="specialization" id="specialization" class="form-control" placeholder="Specialization" value="<?php echo !empty($assementData)&&$assementData[0]['specialization']!=''?$assementData[0]['specialization']:set_value('specialization'); ?>" >
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Years of Experience <font color="red">*</font>
                            </label>
                           <input type="text" name="years_of_experience" id="years_of_experience" class="form-control" placeholder="Years of Experience" value="<?php echo !empty($assementData)&&$assementData[0]['years_of_experience']!=''?$assementData[0]['years_of_experience']:set_value('years_of_experience'); ?>" >
                          </div>
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Total Nos. of Project <font color="red">*</font>
                            </label>
                           <input type="text" name="total_number_of_projects" id="total_number_of_projects" class="form-control" placeholder="Total Nos. of Project" value="<?php echo  !empty($assementData)&&$assementData[0]['total_number_of_projects']!=''?$assementData[0]['total_number_of_projects']:set_value('total_number_of_projects'); ?>" >
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Total Staff <font color="red">*</font>
                            </label>
                           <input type="text" name="total_staff" id="total_staff" class="form-control" placeholder="Total Staff" value="<?php echo !empty($assementData)&&$assementData[0]['total_staff']!=''?$assementData[0]['total_staff']:set_value('total_staff'); ?>" >
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Other Details <font color="red">*</font>
                            </label>
                           <input type="text" name="other_details" id="other_details" class="form-control" placeholder="Other Details" value="<?php echo !empty($assementData)&&$assementData[0]['other_details']!=''?$assementData[0]['other_details']:set_value('other_details'); ?>" >
                          </div>
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Remark <font color="red">*</font>
                            </label>
                           <input type="text" name="remark" id="remark" class="form-control" placeholder="Remark" value="<?php echo  !empty($assementData)&&$assementData[0]['remark']!=''?$assementData[0]['remark']:set_value('remark'); ?>" >
                          </div>
                        </div>
                        <div class="col-md-4">
                           <div class="form-group">
                            <label for="exampleInputEmail1">
                                Expected Date of Submission <font color="red">*</font>
                            </label>
                           <input type="text" name="expected_date_submission" id="expected_date_submission" class="form-control form_datetime" placeholder="Expected Date of Submission" value="<?php echo !empty($assementData)&&$assementData[0]['expected_date_submission']!=''?$assementData[0]['expected_date_submission']:set_value('expected_date_submission'); ?>" autocomplete="off">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                Action <font color="red">*</font>
                            </label>
                           <select id="action" name="action" class="form-control">
                                                  <option value="">Select Action</option>
                                                  <option  <?php if(isset($assementData) && !empty($assementData) && $assementData[0]['action']=='Forward') {echo 'selected="selected"' ; } ?> value="Forward">Forward</option>
                                                  <option  <?php if(isset($assementData) && !empty($assementData) && $assementData[0]['action']=='Completed') {echo 'selected="selected"' ; } ?> value="Completed">Completed</option>
                                                  <option  <?php if(isset($assementData) && !empty($assementData) && $assementData[0]['action']=='Hold') {echo 'selected="selected"' ; } ?>  value="Hold">Hold</option>
                                                  <option  <?php if(isset($assementData) && !empty($assementData) && $assementData[0]['action']=='Reopen') {echo 'selected="selected"' ; } ?>  value="Reopen">Reopen</option>
                                                  <option  <?php if(isset($assementData) && !empty($assementData) && $assementData[0]['action']=='Cancel') {echo 'selected="selected"' ; } ?> value="Cancel">Cancel</option>
                                              </select>
                          </div>
                        </div>
                      </div>

                      <div class="row">
                         <div class="col-sm-6">
                            <div class="form-group">
                        <label for="exampleInputEmail1">
                            Assign for Review Id <font color="red">*</font>
                        </label>
                       <input type="text" name="assign_employee" id="assign_employee" class="form-control"  placeholder="Assign Employee" value="<?php echo !empty($assementData)&&$assementData[0]['assign_employee']!=''?$assementData[0]['assign_employee']:set_value('assign_employee'); ?>" >
                          <div class="text-danger"></div>

                       </div>
                         </div>
                         <div class="col-sm-6">
                            <div class="form-group">
                        <label for="exampleInputEmail1">
                            Employee Name <font color="red">*</font>
                        </label>
                        <input type="text" name="assign_employee_name" id="assign_employee_name" class="form-control assign_employee_name" placeholder="Employee Name" value="">
                        <div class="text-danger"></div>
                       </div>
                         </div>
                       </div>
                  </div>
                    
                  <!--   
                    <div class="box-body">
                     
                      <div class="row">
                         <div class="col-md-6">   
                          <label for="exampleInputEmail1">
                              Assign Employee <font color="red">*</font>
                          </label>
                          <div class="form-group row">
                            <div class="col-md-3">
                               <input type="text" name="assign_employee" id="assign_employee" class="form-control"  placeholder="Assign Employee" value="<?php echo !empty($assementData)&&$assementData[0]['assign_employee']!=''?$assementData[0]['assign_employee']:set_value('assign_employee'); ?>" >
                             </div>
                             <div class="col-md-9">
                                <div class="assign_employee_name"><?php echo $emp_name; ?></div>
                             </div>
                           </div>
                         </div>
                         
                       </div>                      
                      
                    </div> -->
                    <div class="clearfix">&nbsp;</div>
                      <div class="box-footer">
                        <button type="submit" class="btn btn-primary sub_but" name="submit" id="add_tender">Submit</button>
                      </div>
                    </form>
                </div>
         	 </div>
         </div>
       </div>
      </div>
     </section>

   </div>