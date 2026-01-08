<div class="content-wrapper" style="min-height: 946px;">


  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
        <?php echo $module_title; ?>
        <div style="float:right; padding:2px;">
          <a  href="<?php echo $module_url_path; ?>"><button class="btn bg-info margin">Back</button></a>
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
              <td width="17"><strong>Name of the Agency </strong></td>
              <td width="32"><?php echo $record['name']; ?></td>
            </tr> 
             <tr>
              <td width="17"><strong>Nature of organization</strong></td>
              <td width="32"><?php echo $record['nature_of_organization']; ?> &nbsp;&nbsp;&nbsp; <?php if($record && isset($record['registration_doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/vendor_agency/<?php echo $record['registration_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
            </tr>
             <tr>
              <td width="17"><strong>Email id</strong></td>
              <td width="32"><?php echo $record['email']; ?></td>
            </tr>
             <tr>
              <td width="17"><strong>Mobile Number</strong></td>
              <td width="32"><?php echo $record['phone']; ?></td>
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
              <td width="17"><strong>Primary Contact Designation</strong></td>
              <td width="32"><?php echo $record['pridesination']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Primary Contact No</strong></td>
              <td width="32"><?php echo $record['pricontactno']; ?></td>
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
              <td width="17"><strong>Secondary Contact Designation</strong></td>
              <td width="32"><?php echo $record['secdesignation']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Secondary Contact No</strong></td>
              <td width="32"><?php echo $record['seccontact']; ?></td>
            </tr>
            
            
            
            
             <tr>
              <td width="17"><strong>Register Address</strong></td>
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
              <td width="17"><strong>Correspondence Address</strong></td>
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
              <td width="17"><strong>PAN card number </strong></td>
              <td width="32"><?php echo $record['pan_card_no']; ?> &nbsp;&nbsp;&nbsp; <?php if($record && isset($record['pan_card_doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/vendor_agency/<?php echo $record['pan_card_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
            </tr>
             <!--<tr>
              <td width="17"><strong>Aadhar card number</strong></td>
              <td width="32"><?php echo $record['aadhar_card_no']; ?> &nbsp;&nbsp;&nbsp; <?php if($record && isset($record['aadhar_card_doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/vendor_agency/<?php echo $record['aadhar_card_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
            </tr>-->
             <tr>
              <td width="17"><strong>GST number</strong></td>
              <td width="32"><?php echo $record['gst_no']; ?> &nbsp;&nbsp;&nbsp; <?php if($record && isset($record['gst_doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/vendor_agency/<?php echo $record['gst_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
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
              <td width="32"><?php echo $record['msme_no']; ?> &nbsp;&nbsp;&nbsp; <?php if($record && isset($record['msme_doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/vendor_agency/<?php echo $record['msme_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
            </tr>
            <tr>
              <td width="17"><strong>DIPA number</strong></td>
              <td width="32"><?php echo $record['dipa_no']; ?> &nbsp;&nbsp;&nbsp; <?php if($record && isset($record['dipa_doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/vendor_agency/<?php echo $record['dipa_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Bank account number</strong></td>
              <td width="32"><?php echo $record['bank_account_no']; ?> &nbsp;&nbsp;&nbsp; <?php if($record && isset($record['bank_doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/vendor_agency/<?php echo $record['bank_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
            </tr>
            <tr>
              <td width="17"><strong>IFSC code</strong></td>
              <td width="32"><?php echo $record['ifsc_code']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Core Sector for Epanelment</strong></td>
              <td width="32"><?php echo $record['coresectors']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Sector of Services</strong></td>
              <td width="32"><?php //echo $record['sector']; ?>
                    <?php foreach($sector_master as $sector)
                    {
                        echo $sector['title'].', ';
                    }
                    ?>
              </td>
            </tr>
            
            <?php if(isset($record['hsn_sac']) && !empty($record['hsn_sac'])){ ?> 
            	<?php foreach($record['hsn_sac'] as $key => $val){ ?>   
                <tr>
                <?php if($key == 0) { ?>
                  <td width="17" rowspan="<?php echo count($record['hsn_sac']); ?>"><strong>HSN / SAC</strong></td>
                 <?php } ?> 	
                  		<td width="32"><?php echo $val['title']; ?> &nbsp;&nbsp;&nbsp; <?php if($val && isset($val['doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/vendor_agency/<?php echo $val['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
                
                </tr>
                <?php } ?> 
            <?php } ?>
            
            
            <tr ><td colspan="2"><b>Past experience</b></td></tr>
            <tr>
                <td colspan="2" style="background-color: white;">
                
                  <table class="table table-bordered table-striped">
                   <tbody> 
                   <tr>
                      <td colspan="3"><strong>Org Name</strong></td>
                      <td colspan="3"><strong>Designation</strong></td>
                      <td colspan="2"><strong>From Date</strong></td>
                      <td colspan="2"><strong>To Date</strong></td>
                      <td colspan="2"><strong>Upload</strong></td>
                   </tr>
                   <?php if(isset($record['experience']) && !empty($record['experience'])){ ?> 
                    	<?php foreach($record['experience'] as $key => $val){ ?>  
                    <tr> 
                      <td colspan="3"><?php echo $val['title']; ?></td>
                      <td colspan="3"><?php echo $val['designation']; ?></td>
                      <td colspan="2"><?php echo date('d-m-Y',strtotime($val['from_date'])); ?></td>
                      <td colspan="2"><?php echo date('d-m-Y',strtotime($val['to_date'])); ?></td>
                      <td colspan="2"><?php if($val && isset($val['doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/vendor_agency/<?php echo $val['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
                    </tr> 
                     <?php } ?> 
                    <?php } ?>
                    
                   </tbody>
                 </table>
                </td>
            </tr>
            
            <tr ><td colspan="2"><b>Financial Details</b></td></tr>
            <tr>
                <td colspan="2" style="background-color: white;">
                
                  <table class="table table-bordered table-striped">
                   <tbody> 
                   <tr>
                      <td colspan="3"><strong>Year</strong></td>
                      <td colspan="3"><strong>Turn Over</strong></td>
                      <td colspan="2"><strong>Net Worth</strong></td>
                      <td colspan="2"><strong>Profit</strong></td>
                   </tr>
                   <?php if(isset($record['financials']) && !empty($record['financials'])){ ?> 
                    	<?php foreach($record['financials'] as $key => $val){ ?>  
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
                </td>
            </tr>
            
            
            <tr>
              <td width="17"><strong>Are you empaneled with Government Agency?</strong></td>
              <td width="32"><?php echo $record['empanelled']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Empanelled Description</strong></td>
              <td width="32"><?php echo $record['empanelled_desc']; ?></td>
            </tr>
            
            </tbody>
          </table> 
          
          
          
          
          
          
          
        </div>
      </div>
    </div>
  </div>
</section>
</div>
 
 