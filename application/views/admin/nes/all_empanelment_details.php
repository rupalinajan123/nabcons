<div class="content-wrapper" style="min-height: 946px;">


  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
        <?php echo $module_title; ?>
        <div style="float:right; padding:2px;">
          <a  href="<?php echo $module_url_path; ?>/all_empanelment_list"><button class="btn bg-info margin">Back</button></a>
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
         <h5 class="admin-title">General Details</h5>
          <table class="table table-bordered table-striped">
           <tbody> 
            <tr>
              <td width="17"><strong>Name of the Agency</strong></td>
              <td width="32"><?php echo $record['name']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Core sector of business</strong></td>
              <td width="32"><?php echo $sector_master[0]['title']; ?></td>
            </tr>
             <tr>
              <td width="17"><strong>Other sectors of business</strong></td>
              <td width="32"><?php echo $record['sectors']; ?></td>
            </tr>
             <tr>
              <td width="17"><strong>Services</strong></td>
              <td width="32"><?php echo $record['service']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Nature of organization</strong></td>
              <td width="32"><?php echo $record['nature_of_organization']; ?> &nbsp;&nbsp;&nbsp; <?php if($record && isset($record['registration_doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['registration_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Date of Establishment / Incorporation</strong></td>
              <td width="32"><?php echo date('d-m-Y',strtotime($record['incorporation_date'])); ?> &nbsp;&nbsp;&nbsp; <?php if($record && isset($record['incorporate_doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['incorporate_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
            </tr>
            
            <tr>
              <td width="17"><strong>Whether Single State or Multiple State Organization?</strong></td>
              <td width="32"><?php echo $record['state_single_multiple']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>States</strong></td>
              <td width="32"><?php echo $record['state_single_multiple_stored']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Number of Years of Establishment</strong></td>
              <td width="32"><?php echo $record['years_establishment']; ?></td>
            </tr>
            
             <tr>
              <td width="17"><strong>Name of head of the organization</strong></td>
              <td width="32"><?php echo $record['head_name']; ?></td>
            </tr>
             <tr>
              <td width="17"><strong>Designation of head of the organization</strong></td>
              <td width="32"><?php echo $record['head_designation']; ?></td>
            </tr>
             <tr>
              <td width="17"><strong>Registered office address</strong></td>
              <td width="32"><?php echo $record['address']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>State</strong></td>
              <td width="32"><?php echo $record['state']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Pincode</strong></td>
              <td width="32"><?php echo $record['pincode']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Correspondence office address</strong></td>
              <td width="32"><?php echo $record['corraddress']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Correspondence State</strong></td>
              <td width="32"><?php echo $record['corr_state']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Correspondence Pincode</strong></td>
              <td width="32"><?php echo $record['corr_pincode']; ?></td>
            </tr>
             <tr>
              <td width="17"><strong>Email id</strong></td>
              <td width="32"><?php echo $record['email']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Primary Contact Name</strong></td>
              <td width="32"><?php echo $record['pricontactname']; ?></td>
            </tr> 
            <tr>
              <td width="17"><strong>Primary Contact Email</strong></td>
              <td width="32"><?php echo $record['pricontactemail']; ?></td>
            </tr> 
             <tr>
              <td width="17"><strong>Primary Contact Mobile</strong></td>
              <td width="32"><?php echo $record['phone']; ?></td>
            </tr> 
            <tr>
              <td width="17"><strong>Secondary Contact Name</strong></td>
              <td width="32"><?php echo $record['seccontactname']; ?></td>
            </tr> 
            <tr>
              <td width="17"><strong>Secondary Contact Email</strong></td>
              <td width="32"><?php echo $record['seccontactemail']; ?></td>
            </tr> 
             <tr>
              <td width="17"><strong>Secondary Contact Mobile</strong></td>
              <td width="32"><?php echo $record['seccontact']; ?></td>
            </tr> 
             <tr>
              <td width="17"><strong>PAN card number </strong></td>
              <td width="32"><?php echo $record['pan_card_no']; ?> &nbsp;&nbsp;&nbsp; <?php if($record && isset($record['pan_card_doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['pan_card_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
            </tr>
             <!--<tr>
              <td width="17"><strong>Aadhar card number</strong></td>
              <td width="32"><?php echo $record['aadhar_card_no']; ?> &nbsp;&nbsp;&nbsp; <?php if($record && isset($record['aadhar_card_doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['aadhar_card_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
            </tr>-->
             <tr>
              <td width="17"><strong>GST number</strong></td>
              <td width="32"><?php echo $record['gst_no']; ?> &nbsp;&nbsp;&nbsp; <?php if($record && isset($record['gst_doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['gst_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
            </tr>

            <tr>
              <td width="17"><strong>HSN / SAC</strong></td>
              <td width="32">
                <?php if(!empty($record['hsn_sac'])) { ?> 
                  <?php foreach ($record['hsn_sac'] as $value) { ?>
                    <?php echo $value['title']; ?>&nbsp;&nbsp;&nbsp;  
                    <?php if(isset($value['doc'])) { ?> 
                      <a href="<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $value['doc']; ?>" title="Download the document" download><i class="fa fa-file"></i></a> 
                    <?php } ?> <br>
                  <?php } ?>
                <?php } ?>
              </td>
            </tr>

             <tr>
              <td width="17"><strong>MSME number</strong></td>
              <td width="32"><?php echo $record['msme_no']; ?> &nbsp;&nbsp;&nbsp; <?php if($record && isset($record['msme_doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['msme_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
            </tr>
            <tr>
              <td width="17"><strong>DIPP number</strong></td>
              <td width="32"><?php echo $record['dipa_no']; ?> &nbsp;&nbsp;&nbsp; <?php if($record && isset($record['dipa_doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['dipa_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Bank account number</strong></td>
              <td width="32"><?php echo $record['bank_account_no']; ?> &nbsp;&nbsp;&nbsp; <?php if($record && isset($record['bank_doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $record['bank_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
            </tr>
            <tr>
              <td width="17"><strong>IFSC code</strong></td>
              <td width="32"><?php echo $record['ifsc_code']; ?></td>
            </tr>  
            <?php if(isset($record['hsn_sac']) && !empty($record['hsn_sac'])){ ?> 
            	<?php foreach($record['hsn_sac'] as $key => $val){ ?>   
                <tr>
                <?php if($key == 0) { ?>
                  <td width="17" rowspan="<?php echo count($record['hsn_sac']); ?>"><strong>HSN / SAC</strong></td>
                 <?php } ?> 	
                  		<td width="32"><?php echo $val['title']; ?> &nbsp;&nbsp;&nbsp; <?php if($val && isset($val['doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/vendor_individual/<?php echo $val['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
                
                </tr>
                <?php } ?> 
            <?php } ?>  
            </tbody>
          </table> 
          
          <h5 class="mt-2 admin-title">Financial Details</h5>
          <table class="table table-bordered table-striped">
               <tbody> 
               <tr>
                  <td colspan="3"><strong>Year</strong></td>
                  <td colspan="3"><strong>Turn Over</strong></td>
                  <td colspan="2"><strong>Net Worth</strong></td>
                  <td colspan="2"><strong>Profit</strong></td>
                 
               </tr>
               <?php if(isset($record['financial_details']) && !empty($record['financial_details'])){ ?> 
                	<?php foreach($record['financial_details'] as $key => $val){ ?>  
                <tr> 
                  <td colspan="3"><?php echo $val['financial_year']; ?></td>
              <td colspan="3"><?php echo $val['turn_over']; ?></td>
              <td colspan="2"><?php echo $val['net_worth']; ?></td>
              <td colspan="2"><?php echo $val['profit']; ?></td>
                  
                </tr> 
                 <?php } ?> 
                <?php } ?>
                
               </tbody>
             </table>
          

          <h5 class="mt-2 admin-title">Manpower Details</h5>
          <table class="table table-bordered table-striped">
           <tbody>
           <?php if($record && array_key_exists('assignments',$record) && !empty($record['assignments'])){ ?> 
           <tr><td colspan="10"><b>List of assignments undertaken</b></td>
            <tr>
              <td width="17"><strong>Year</strong></td>
              <td width="17"><strong>Assignment project</strong></td>
              <td width="17"><strong>Duration</strong></td>
              <td width="17"><strong>Location</strong></td>
              <td width="17"><strong>Client</strong></td>
              <td width="17"><strong>Position held</strong></td>
              <td width="17"><strong>Activity performed</strong></td>
              <td width="17"><strong>Weigtage</strong></td>
              <td width="17"><strong>Work Order</strong></td>
              <td width="17"><strong>Completion Certificate</strong></td>               
            </tr>
            <?php foreach($record['assignments'] as $key => $val){ ?>  
            <tr> 
              <td><?php echo $val['year']; ?></td>
              <td><?php echo $val['assignment']; ?></td>
              <td><?php echo $val['duration']; ?></td>
              <td><?php echo $val['location']; ?></td>
              <td><?php echo $val['client']; ?></td>
              <td><?php echo $val['position']; ?></td>
              <td><?php echo $val['activity']; ?></td>
              <td><?php echo $val['weigtage']; ?></td>
              <td><?php if(array_key_exists('work_order_doc',$val) && $val['work_order_doc'] != NULL){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $val['work_order_doc']; ?>" title = "Download copy of work order" download><i class="fa fa-file"></i></a><?php } ?></td>
              <td><?php if(array_key_exists('certificate_doc',$val) && $val['certificate_doc'] != NULL){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $val['certificate_doc']; ?>" title = "Download completion certificate" download><i class="fa fa-file"></i></a><?php } ?></td>
            </tr>
            <?php } ?>
            <?php } ?>
             <?php if($record && array_key_exists('qualification',$record) && !empty($record['qualification'])){ ?> 
           <tr><td colspan="10"><b>Name & Educational Qualifications</b></td>
            <tr>
              <td><strong>Name</strong></td>
              <td><strong>Age</strong></td>
              <td><strong>Degree</strong></td>
              <td><strong>Institute/University</strong></td>
              <td><strong>Sector</strong></td>
              <td><strong>Year</strong></td>
              <td><strong>CV</strong></td>
              <td><strong>Copy of degree</strong></td>
              <td colspan="2"><strong>Experience Certificate</strong></td>
                            
            </tr>
            <?php foreach($record['qualification'] as $key => $val){ ?>  
            <tr> 
              <td><?php echo $val['name']; ?></td>
              <td><?php echo $val['age']; ?></td>
              <td><?php echo $val['degree']; ?></td>
              <td><?php echo $val['institute']; ?></td>
              <td><?php echo $val['sector']; ?></td>
              <td><?php echo $val['year']; ?></td> 
              <td><?php if(array_key_exists('cv',$val) && $val['cv'] != NULL){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $val['cv']; ?>" title = "Download" download><i class="fa fa-file"></i></a><?php } ?></td>
              <td><?php if(array_key_exists('degree_doc',$val) && $val['degree_doc'] != NULL){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $val['degree_doc']; ?>" title = "Download" download><i class="fa fa-file"></i></a><?php } ?></td>
              <td colspan="2"><?php if(array_key_exists('exp_doc',$val) && $val['exp_doc'] != NULL){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $val['exp_doc']; ?>" title = "Download experience certificate" download><i class="fa fa-file"></i></a><?php } ?></td>
               
            </tr>
            <?php } ?>
            <?php } ?>
            <!--<tr><td colspan="10"><b>Manpower details</b></td>
            <tr>
              <td colspan="3"><strong>Total Manpower Strength (Permenant staff)</strong></td>
              <td colspan="3"><strong>No of specialist manpower</strong></td>
              <td colspan="4"><strong>Presence (International/National or both) Name and office details</strong></td>
           </tr>
            <tr> 
              <td colspan="3"><?php echo $record['total_manpower']; ?></td>
              <td colspan="3"><?php echo $record['specialist_manpower']; ?></td>
              <td colspan="4"><?php echo $record['presence']; ?></td>
            </tr>-->
            
            <tr><td colspan="10"><b>Manpower details</b></td></tr>
            <tr>
            <td colspan="10" style="background-color: white;">
        
                <table class="table table-bordered table-striped">
               <tbody> 
               <tr>
                  <td colspan="3"><strong>Total Manpower Strength (Permenant staff)</strong></td>
                  <td colspan="3"><strong>No of specialist manpower</strong></td>
                  <td colspan="2"><strong>Presence (International/National or both) Name and office details</strong></td>
               </tr>
               <?php if(isset($record['manpower_details']) && !empty($record['manpower_details'])){ ?> 
                	<?php foreach($record['manpower_details'] as $key => $val){ ?>  
                <tr> 
                  <td colspan="3"><?php echo $val['total_manpower']; ?></td>
                  <td colspan="3"><?php echo $val['specialist_manpower']; ?></td>
                  <td colspan="2"><?php echo $val['presence']; ?></td>
                </tr> 
                 <?php } ?> 
                <?php } ?>
               </tbody>
             </table>
             </td>
            </tr>
            
            
            <tr>
              <td colspan="4"><strong>Preferred regions / states for taking up the assignments</strong></td>
              <td colspan="6"><?php echo $record['preferred_region']; ?></td>
            </tr>
            <?php if(isset($record['awards']) && !empty($record['awards'])){ ?> 
            	<?php foreach($record['awards'] as $key => $val){ ?>   
                <tr>
                <?php if($key == 0) { ?>
                  <td colspan="4" rowspan="<?php echo count($record['awards']); ?>"><strong>Awards & publication</strong></td>
                 <?php } ?> 	
                  		<td colspan="6"><?php echo $val['title']; ?> &nbsp;&nbsp;&nbsp; <?php if($val && isset($val['doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $val['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
                
                </tr>
                <?php } ?> 
            <?php } ?>
            <tr><td colspan="10"><b>Employment Record</b></td>
            <tr>
              <td colspan="3"><strong>Period from</strong></td>
              <td colspan="3"><strong>Period to</strong></td>
              <td colspan="2"><strong>Position held</strong></td>
              <td colspan="2"><strong>Organization</strong></td>
           </tr>
            <tr> 
              <td colspan="3"><?php echo date('d-m-Y',strtotime($record['employment_from'])); ?></td>
              <td colspan="3"><?php echo date('d-m-Y',strtotime($record['employment_to'])); ?></td>
              <td colspan="2"><?php echo $record['position']; ?></td>
              <td colspan="2"><?php echo $record['organization']; ?></td>
            </tr>
            <tr>
              <td colspan="4"><strong>Previously Worked with NABCONS?</strong></td>
              <td colspan="6"><?php if(isset($record['assignment_name']) && $record['assignment_name'] != NULL){echo "Yes"; } else { echo "No"; } ?></td>
            </tr> 
            <tr><td colspan="10"><b>Assignment Details</b></td></tr>
            <tr>
            <td colspan="10" style="background-color: white;">
        
                <table class="table table-bordered table-striped">
               <tbody> 
               <tr>
                  <td colspan="3"><strong>Name of the Assignment</strong></td>
                  <td colspan="3"><strong>Consultancy Fees</strong></td>
                  <td colspan="2"><strong>Survey Sample</strong></td>
                  <td colspan="2"><strong>Year (Start Date-End Date)</strong></td>
                  <td colspan="2"><strong>Survey of Location</strong></td>
                 
               </tr>
               <?php if(isset($record['assignment_details']) && !empty($record['assignment_details'])){ ?> 
                	<?php foreach($record['assignment_details'] as $key => $val){ ?>  
                <tr> 
                  <td colspan="3"><?php echo $val['assignment_name']; ?></td>
                  <td colspan="3"><?php echo $val['consultancy_fees']; ?></td>
                  <td colspan="2"><?php echo $val['survey_sample']; ?></td>
                  <td colspan="2"><?php echo $val['assignment_year']; ?></td>
                  <td colspan="2"><?php echo $val['survey_location']; ?></td>
                  
                </tr> 
                 <?php } ?> 
                <?php } ?>
                
               </tbody>
             </table>
             </td>
            </tr>
            <tr>
              <td width="17" colspan="4"><strong>Are you empaneled with Government Agency?</strong></td>
              <td width="32" colspan="6"><?php echo $record['empanelled']; ?></td>
            </tr>
            <tr>
              <td width="17" colspan="4"><strong>Empanelled Description</strong></td>
              <td width="32" colspan="6"><?php echo $record['empanelled_desc']; ?></td>
            </tr>
            
           </tbody>
         </table> 
        </div>
      </div>
    </div>
  </div>
</section>
</div>