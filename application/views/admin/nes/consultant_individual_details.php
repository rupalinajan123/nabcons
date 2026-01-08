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
              <td width="17"><strong>Name of the individual</strong></td>
              <td width="32"><?php echo $record['name']; ?></td>
            </tr>
             <tr>
              <td width="17"><strong>Date of birth</strong></td>
              <td width="32"><?php echo date('d-m-Y',strtotime($record['dob'])); ?></td>
            </tr>
             <tr>
              <td width="17"><strong>Gender</strong></td>
              <td width="32"><?php echo $record['gender']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Category</strong></td>
              <td width="32"><?php echo $record['category']; ?></td>
            </tr>
             <tr>
              <td width="17"><strong>Email id</strong></td>
              <td width="32"><?php echo $record['email']; ?></td>
            </tr>
             <tr>
              <td width="17"><strong>Contact details</strong></td>
              <td width="32"><?php echo $record['phone']; ?></td>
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
              <td width="17"><strong>Address</strong></td>
              <td width="32"><?php echo $record['address']; ?></td>
            </tr>
             <tr>
              <td width="17"><strong>PAN card number </strong></td>
              <td width="32"><?php echo $record['pan_card_no']; ?> &nbsp;&nbsp;&nbsp; <?php if($record && isset($record['pan_card_doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $record['pan_card_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
            </tr>
             <tr>
              <td width="17"><strong>Aadhar card number</strong></td>
              <td width="32"><?php echo $record['aadhar_card_no']; ?> &nbsp;&nbsp;&nbsp; <?php if($record && isset($record['aadhar_card_doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $record['aadhar_card_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
            </tr>
             <tr>
              <td width="17"><strong>GST number</strong></td>
              <td width="32"><?php echo $record['gst_no']; ?> &nbsp;&nbsp;&nbsp; <?php if($record && isset($record['gst_doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $record['gst_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
            </tr>
            <tr>
              <td width="17"><strong>HSN / SAC</strong></td>
              <td width="32">
                <?php if(!empty($record['hsn_sac'])) { ?> 
                  <?php foreach ($record['hsn_sac'] as $value) { ?>
                    <?php echo $value['title']; ?>&nbsp;&nbsp;&nbsp;  
                    <?php if(isset($value['doc'])) { ?> 
                      <a href="<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $value['doc']; ?>" title="Download the document" download><i class="fa fa-file"></i></a> 
                    <?php } ?> <br>
                  <?php } ?>
                <?php } ?>
              </td>
            </tr>
             <tr>
              <td width="17"><strong>MSME number</strong></td>
              <td width="32"><?php echo $record['msme_no']; ?> &nbsp;&nbsp;&nbsp; <?php if($record && isset($record['msme_doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $record['msme_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
            </tr>
            <tr>
              <td width="17"><strong>DIPP number</strong></td>
              <td width="32"><?php echo $record['dipa_no']; ?> &nbsp;&nbsp;&nbsp; <?php if($record && isset($record['dipa_doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $record['dipa_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Bank account number</strong></td>
              <td width="32"><?php echo $record['bank_account_no']; ?> &nbsp;&nbsp;&nbsp; <?php if($record && isset($record['bank_doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $record['bank_doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
            </tr>
            <tr>
              <td width="17"><strong>IFSC code</strong></td>
              <td width="32"><?php echo $record['ifsc_code']; ?></td>
            </tr>
            
            <tr>
              <td width="17"><strong>Core Sector for Empanelment</strong></td>
              <td width="32"><?php echo $record['coresectors']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Other Sectors for Empanelment</strong></td>
              <td width="32"><?php echo $record['sectors']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Area of expertise</strong></td>
              <td width="32"><?php echo $record['area_of_expertise']; ?></td>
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
            <?php if(isset($record['education']) && !empty($record['education'])){ ?> 
            	<?php foreach($record['education'] as $key => $val){ ?>   
                <tr>
                <?php if($key == 0) { ?>
                  <td width="17" rowspan="<?php echo count($record['education']); ?>"><strong>Educational Qualification</strong></td>
                 <?php } ?> 	
                  		<td width="32"><?php echo $val['title']; ?></td>                
                </tr>
                <?php } ?> 
            <?php } ?>
            <tr ><td colspan="2"><b>Language Known</b></td></tr>
            <tr>
                <td colspan="2" style="background-color: white;">
                
                  <table class="table table-bordered table-striped">
                       <tbody> 
                       <tr>
                          <td colspan="3"><strong>Language</strong></td>
                          <td colspan="3"><strong>Read</strong></td>
                          <td colspan="2"><strong>Write</strong></td>
                          <td colspan="2"><strong>Speak</strong></td>
                         
                       </tr>
                       <?php if(isset($record['language']) && !empty($record['language'])){ ?> 
                        	<?php foreach($record['language'] as $key => $val){ ?>  
                        <tr> 
                          <td colspan="3"><?php echo $val['language']; ?></td>
                          <td colspan="3"><?php echo $val['read']; ?></td>
                          <td colspan="2"><?php echo $val['write']; ?></td>
                          <td colspan="2"><?php echo $val['speak']; ?></td>
                          
                        </tr> 
                         <?php } ?> 
                        <?php } ?>
                        
                       </tbody>
                     </table>
                </td>
            </tr>
            
            <tr ><td colspan="2"><b>Educational qualification</b></td></tr>
            <tr>
                <td colspan="2" style="background-color: white;">
                    
                    <table class="table table-bordered table-striped">
               <tbody> 
               <tr>
                  <td colspan="3"><strong>Course Details</strong></td>
                  <td colspan="3"><strong>Passing Year</strong></td>
                  <td colspan="2"><strong>University/Institute</strong></td>
                  <td colspan="2"><strong>Duration</strong></td>
                  <td colspan="2"><strong>Percentage/Grade</strong></td>
                  <td colspan="2"><strong>Document</strong></td>
                 
               </tr>
               <?php if(isset($record['educational_details']) && !empty($record['educational_details'])){ ?> 
                	<?php foreach($record['educational_details'] as $key => $val){ ?>  
                <tr> 
                  <td colspan="3"><?php echo $val['coursedetails']; ?></td>
                  <td colspan="3"><?php echo $val['passingyear']; ?></td>
                  <td colspan="2"><?php echo $val['university_or_institute']; ?></td>
                  <td colspan="2"><?php echo $val['duration']; ?></td>
                  <td colspan="2"><?php echo $val['percentage_or_grade']; ?></td>
                  <td colspan="2"><?php if($val && isset($val['document'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $val['document']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
                  
                </tr> 
                 <?php } ?> 
                <?php } ?>
                
               </tbody>
             </table> 
                  
                </td>
            </tr>
            
            
            
            <?php if(isset($record['computer_proficiency']) && !empty($record['computer_proficiency'])){ ?> 
            	<?php foreach($record['computer_proficiency'] as $key => $val){ ?>   
                <tr>
                <?php if($key == 0) { ?>
                  <td width="17" rowspan="<?php echo count($record['computer_proficiency']); ?>"><strong>Computer Proficiency</strong></td>
                 <?php } ?> 	
                  		<td width="32"><?php echo $val['title']; ?> &nbsp;&nbsp;&nbsp; <?php if($val && isset($val['doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $val['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
                
                </tr>
                <?php } ?> 
            <?php } ?>
            <?php if(isset($record['awards']) && !empty($record['awards'])){ ?> 
            	<?php foreach($record['awards'] as $key => $val){ ?>   
                <tr>
                <?php if($key == 0) { ?>
                  <td width="17" rowspan="<?php echo count($record['awards']); ?>"><strong>Awards & publication</strong></td>
                 <?php } ?> 	
                  		<td width="32"><?php echo $val['title']; ?> &nbsp;&nbsp;&nbsp; <?php if($val && isset($val['doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $val['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
                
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
                   <?php if(isset($record['experience_arr']) && !empty($record['experience_arr'])){ ?> 
                    	<?php foreach($record['experience_arr'] as $key => $val){ ?>  
                    <tr> 
                      <td colspan="3"><?php echo $val['title']; ?></td>
                      <td colspan="3"><?php echo $val['designation']; ?></td>
                      <td colspan="2"><?php echo date('d-m-Y',strtotime($val['from_date'])); ?></td>
                      <td colspan="2"><?php echo date('d-m-Y',strtotime($val['to_date'])); ?></td>
                      <td colspan="2"><?php if($val && isset($val['doc'])){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $val['doc']; ?>" title = "Download the document" download><i class="fa fa-file"></i></a><?php } ?></td>
                    </tr> 
                     <?php } ?> 
                    <?php } ?>
                    
                   </tbody>
                 </table>
                  
                </td>
            </tr>
            
            
            
            <tr>
              <td width="17"><strong>Total Number of Experience in Years</strong></td>
              <td width="32"><?php echo $record['experience']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Do you have membership in any Institution?</strong></td>
              <td width="32"><?php echo $record['have_membership']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Enter membership detail</strong></td>
              <td width="32"><?php echo $record['membership_details']; ?></td>
            </tr>
            
            <tr>
              <td width="17"><strong>Do you have past experience in research ?</strong></td>
              <td width="32"><?php echo $record['have_pastexp_in_research']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Enter experience in research detail</strong></td>
              <td width="32"><?php echo $record['pastexp_in_research_details']; ?></td>
            </tr>
            
            <tr>
              <td width="17"><strong>Do you have past experience in consultancy ? </strong></td>
              <td width="32"><?php echo $record['have_pastexp_in_consultancy']; ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Enter experience in consultancy detail</strong></td>
              <td width="32"><?php echo $record['pastexp_in_consultancy_details']; ?></td>
            </tr>
            
            <tr>
              <td width="17"><strong>CV</strong></td>
              <td width="32"><?php if(isset($record['cv']) && $record['cv']){ ?><a href = "<?php echo base_url();?>assets/uploads/nes/consultant_individual/<?php echo $record['cv']; ?>" title = "Download the cv" download>Download</a><?php } ?></td>
            </tr>
            <tr>
              <td width="17"><strong>Reference</strong></td>
              <td width="32"><?php echo $record['reference']; ?></td>
            </tr>
            
            
            </tbody>
          </table>
         
        </div>
      </div>
    </div>
  </div>
</section>
</div>
 
 