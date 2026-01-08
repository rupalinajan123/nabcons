
<h2 style="text-align: left;">Consultant Agency
<img src="<?php echo base_url(); ?>assets/front/images/logo.png" style="text-align: right;margin-left: 50px;width: 330px; height: 60px;">
</h2>

<table  style="height: calc(2.25rem + 2px);color: #495057;border: 1px solid #ced4da;background-color: #f2f2f2;width: 100%">
  <tbody>
    <?php if(!empty($records['name'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Name of the Agency :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['name']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['org_name'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Organization Name :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['org_name']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['dob'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Date of Birth :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['dob']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['gender'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Gender :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['gender']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['category'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Category :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['category']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['email'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Email :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['email']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['state'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>State :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['state']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['state_single_multiple'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Whether Single State or Multiple State Organization ? :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['state_single_multiple']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['state_single_multiple_stored'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>States :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['state_single_multiple_stored']; ?></label></td>
	    </tr>
	<?php } ?>

	<?php if(!empty($records['pincode'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Pincode :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['pincode']; ?></label></td>
	    </tr>
	<?php } ?>
	
	<?php if(!empty($records['address'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Address :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['address']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['corraddress'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Correspondence Office Address :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['corraddress']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['corr_state'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Correspondence State :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['corr_state']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['corr_pincode'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Correspondence Pincode :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['corr_pincode']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['phone'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Phone :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['phone']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['pricontactname'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Primary Contact Name :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['pricontactname']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['pricontactemail'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Primary Contact Email :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['pricontactemail']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['pricontactno'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Primary Contact Mobile :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['pricontactno']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['seccontactname'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Secondary Contact Name :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['seccontactname']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['seccontactemail'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Secondary Contact Email :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['seccontactemail']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['seccontact'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Secondary Contact Mobile :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['seccontact']; ?></label></td>
	    </tr>
	<?php } ?>
	 <?php if(!empty($records['coresectors'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Core Sectors :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['coresectors']; ?></label></td>
	    </tr>
	<?php } ?> 
	<?php if(!empty($records['sectors'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Sectors :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['sectors']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['empanelled'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Are you empaneled with Government Agency? :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['empanelled']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['empanelled_desc'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Empanelled Description :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['empanelled_desc']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['service'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Service :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['service']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['years_establishment'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Years Establishment :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['years_establishment']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['area_of_expertise'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Area of Expertise :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['area_of_expertise']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['nature_of_organization'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Nature of Organization :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['nature_of_organization']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['registration_doc'])) { ?>
      <tr>
          <td width="50%" style="padding: 5px;"><label><strong>Registration Document :</strong></label></td>
      <?php /*?><td width="50%" style="padding: 5px;"><a href="<?php echo base_url(); ?>assets/uploads/nes/consultant_agency/<?php echo $records['registration_doc']; ?>" target="_blank" >Click Here</a></td><?php */?>
      <td width="50%" style="padding: 5px;"><a href="<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$records['registration_doc'] ?>" target="_blank" >Click Here</a></td>
      </tr>
  	<?php } ?>
	<?php if(!empty($records['incorporation_date'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Incorporation Date :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['incorporation_date']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['incorporate_doc]'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Incorporate Document :</strong></label></td>
			<?php /*?><td width="50%" style="padding: 5px;"><a href="<?php echo base_url(); ?>assets/uploads/nes/consultant_agency/<?php echo $records['incorporate_doc]']; ?>" target="_blank" >Click Here</a></td><?php */?>
			<td width="50%" style="padding: 5px;"><a href="<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$records['incorporate_doc'] ?>" target="_blank" >Click Here</a></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['head_name'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Head Name :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['head_name']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['head_designation'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Head Designation :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['head_designation']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['pan_card_no'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Pan Card Number :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['pan_card_no']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['pan_card_doc'])) { ?>
      <tr>
          <td width="50%" style="padding: 5px;"><label><strong>Pan Card Document :</strong></label></td>
      <?php /*?><td width="50%" style="padding: 5px;"><a href="<?php echo base_url(); ?>assets/uploads/nes/consultant_agency/<?php echo $records['pan_card_doc']; ?>" target="_blank" >Click Here</a></td><?php */?>
      <td width="50%" style="padding: 5px;"><a href="<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$records['pan_card_doc'] ?>" target="_blank" >Click Here</a></td>
      </tr>
  	<?php } ?>
	<?php if(!empty($records['aadhar_card_no'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Aadhar Card Number :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['aadhar_card_no']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['aadhar_card_doc'])) { ?>
      <tr>
          <td width="50%" style="padding: 5px;"><label><strong>Aadhar Card Document :</strong></label></td>
      <?php /*?><td width="50%" style="padding: 5px;"><a href="<?php echo base_url(); ?>assets/uploads/nes/consultant_agency/<?php echo $records['aadhar_card_doc']; ?>" target="_blank" >Click Here</a></td><?php */?>
      <td width="50%" style="padding: 5px;"><a href="<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$records['aadhar_card_doc'] ?>" target="_blank" >Click Here</a></td>
      </tr>
  	<?php } ?>
	<?php if(!empty($records['gst_no'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>GST Number :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['gst_no']; ?></label></td>
	    </tr>
	<?php }?>
	<?php if(!empty($records['gst_doc'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>GST Document :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label>
				<?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $records['gst_doc']; ?>" title = "Download the document" download>Click Here</a><?php */?>
				<a class="viewfile" href="<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$records['gst_doc'] ?>" target="_blank" >Click Here</a>
			</label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['msme_no'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>MSME Number :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['msme_no']; ?></label></td>
	    </tr>
	<?php }?>
	<?php if(!empty($records['msme_doc'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>MSME Document :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label>
				<?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $records['msme_doc']; ?>" title = "Download the document" download>Click Here</a><?php */?>
			    <a class="viewfile" href="<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$records['msme_doc'] ?>" target="_blank" >Click Here</a>
			</label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['dipa_no'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>DIPA Number :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['dipa_no']; ?></label></td>
	    </tr>
	<?php }?>
	<?php if(!empty($records['dipa_doc'])) { ?>    
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>DIPA Document :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label>
				<?php /*?><a class="viewfile" href = "<?php echo base_url();?>assets/uploads/nes/consultant_agency/<?php echo $records['dipa_doc']; ?>" title = "Download the document" download>Click Here</a><?php */?>
			    <a class="viewfile" href="<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$records['dipa_doc'] ?>" target="_blank" >Click Here</a>
			</label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['bank_account_no'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Bank Account Number :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['bank_account_no']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['bank_doc'])) { ?>
      <tr>
          <td width="50%" style="padding: 5px;"><label><strong>Bank Document :</strong></label></td>
      <?php /*?><td width="50%" style="padding: 5px;"><a href="<?php echo base_url(); ?>assets/uploads/nes/consultant_agency/<?php echo $records['bank_doc']; ?>" target="_blank" >Click Here</a></td><?php */?>
      <td width="50%" style="padding: 5px;"><a href="<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$records['bank_doc']; ?>" target="_blank" >Click Here</a></td>
      </tr>
  	<?php } ?>
	<?php if(!empty($records['ifsc_code'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>IFSC Code :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['ifsc_code']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['reference'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Reference :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['reference']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['experience'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Experience :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['experience']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['have_membership'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Have Membership :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['have_membership']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['membership_details'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Membership Details :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['membership_details']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['have_pastexp_in_research'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Have Past Experience in Research :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['have_pastexp_in_research']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['pastexp_in_research_details'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Past Experience in Research Details :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['pastexp_in_research_details']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['have_pastexp_in_consultancy'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Have Past Experience in Consultancy :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['have_pastexp_in_consultancy']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['pastexp_in_consultancy_details'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Past Experience in Consultancy Details :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['pastexp_in_consultancy_details']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['year'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Year :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['year']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['turn_over'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Turn Over :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['turn_over']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['net_worth'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Net Worth :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['net_worth']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['profit'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Profit :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['profit']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['total_manpower'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Total Manpower :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['total_manpower']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['specialist_manpower'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Specialist Manpower :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['specialist_manpower']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['presence'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Presence :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['presence']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['preferred_region'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Preferred Region :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['preferred_region']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['employment_from'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Employment From :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['employment_from']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['employment_to'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Employment To :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['employment_to']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['position'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Position :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['position']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['organization'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Organization :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['organization']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['assignment_name'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Assignment Name :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['assignment_name']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['consultancy_fees'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Consultancy Fees :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['consultancy_fees']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['assignment_year'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Assignment Year :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['assignment_year']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['survey_location'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Survey Location :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['survey_location']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['added_date'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Added Date :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['added_date']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['updated_date'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Updated Date :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['updated_date']; ?></label></td>
	    </tr>
	<?php } ?>
	<?php if(!empty($records['vertical_status'])) { ?>
	    <tr>
	      	<td width="50%" style="padding: 5px;"><label><strong>Vertical Status :</strong></label></td>
			<td width="50%" style="padding: 5px;"><label><?php echo $records['vertical_status']; ?></label></td>
	    </tr>
	<?php } ?>
  </tbody>
</table>
	
	<?php if(!empty($records['hsn_sac'])) { ?>
		<tr>
			<td style="margin-top: 50px;" width="100%"><h3>HSN SAC Details</h3></td>
		</tr>
		<table style="height: calc(2.25rem + 2px);color: #495057;border: 1px solid #ced4da;background-color: #f2f2f2;width: 100%">
			<thead>
				<tr>
					<th width="20%">Sr. No.</th>
					<th width="30%">Title</th>
					<th width="20%">Document</th>
					<th width="30%">Added Date</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($records['hsn_sac'] as $key => $value) { ?>
				<tr>
					<td  width="20%" style="padding: 5px;"><?php echo $key+1; ?></td>
					<td  width="30%" style="padding: 5px;"><?php echo $value['title']; ?></td>
					<?php /*?><td  width="20%" style="padding: 5px;"><a href="<?php echo base_url(); ?>assets/uploads/nes/consultant_agency/<?php echo $value['doc']; ?>" target="_blank" >Click Here</a></td><?php */?>
					<td width="20%" style="padding: 5px;"><a href="<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$value['doc']; ?>" target="_blank" >Click Here</a></td>
					<td  width="30%" style="padding: 5px;"><?php echo $value['added_date']; ?></td>
			    </tr>
				<?php } ?>
		    </tbody>
	    </table>
	<?php } ?>

	<?php if(!empty($records['experience_arr'])) { ?>
		<tr>
			<td style="margin-top: 50px;" width="100%"><h3>Experience Details</h3></td>
		</tr>
		<table  style="height: calc(2.25rem + 2px);color: #495057;border: 1px solid #ced4da;background-color: #f2f2f2;width: 100%">
			<thead>
				<tr>
					<th width="10%">Sr. No.</th>
					<th width="15%">Title</th>
					<th width="15%">Designation</th>
					<th width="15%">From Date</th>
					<th width="15%">To Date</th>
					<th width="30%">Document</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($records['experience_arr'] as $key => $value) { ?>
				<tr>
					<td  width="10%" style="padding: 5px;"><?php echo $key+1; ?></td>
					<td  width="15%" style="padding: 5px;"><?php echo $value['title']; ?></td>
					<td  width="15%" style="padding: 5px;"><?php echo $value['designation']; ?></td>
					<td  width="15%" style="padding: 5px;"><?php echo $value['from_date']; ?></td>
					<td  width="15%" style="padding: 5px;"><?php echo $value['to_date']; ?></td>
					<?php /*?><td  width="30%" style="padding: 5px;"><a href="<?php echo base_url(); ?>assets/uploads/nes/consultant_agency/<?php echo $value['doc']; ?>" target="_blank" >Click Here</a></td><?php */?>
                    <td width="30%" style="padding: 5px;"><a href="<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$value['doc']; ?>" target="_blank" >Click Here</a></td>					
			    </tr>
				<?php } ?>
		    </tbody>
	    </table>
	<?php } ?>

	<?php if(!empty($records['language'])) { ?>
		<tr>
			<td style="margin-top: 50px;" width="100%"><h3>Language</h3></td>
		</tr>
		<table  style="height: calc(2.25rem + 2px);color: #495057;border: 1px solid #ced4da;background-color: #f2f2f2;width: 100%">
			<thead>
				<tr>
					<th width="15%">Sr. No.</th>
					<th width="25%">Language</th>
					<th width="20%">Read</th>
					<th width="20%">Write</th>
					<th width="20%">Speak</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($records['language'] as $key => $value) { ?>
				<tr>
					<td  width="15%" style="padding: 5px;"><?php echo $key+1; ?></td>
					<td  width="25%" style="padding: 5px;"><?php echo $value['language']; ?></td>
					<td  width="20%" style="padding: 5px;"><?php echo $value['read']; ?></td>
					<td  width="20%" style="padding: 5px;"><?php echo $value['write']; ?></td>
					<td  width="20%" style="padding: 5px;"><?php echo $value['speak']; ?></td>
			    </tr>
				<?php } ?>
		    </tbody>
	    </table>
	<?php } ?>

	<?php if(!empty($records['computer_proficiency'])) { ?>
		<tr>
			<td style="margin-top: 50px;" width="100%"><h3>Computer Proficiency</h3></td>
		</tr>
		<table  style="height: calc(2.25rem + 2px);color: #495057;border: 1px solid #ced4da;background-color: #f2f2f2;width: 100%">
			<thead>
				<tr>
					<th width="20%">Sr. No.</th>
					<th width="40%">Title</th>
					<th width="40%">Added Date</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($records['computer_proficiency'] as $key => $value) { ?>
				<tr>
					<td  width="20%" style="padding: 5px;"><?php echo $key+1; ?></td>
					<td  width="40%" style="padding: 5px;"><?php echo $value['title']; ?></td>
					<td  width="40%" style="padding: 5px;"><?php echo $value['added_date']; ?></td>
			    </tr>
				<?php } ?>
		    </tbody>
	    </table>
	<?php } ?>

	<?php if(!empty($records['awards'])) { ?>
		<tr>
			<td style="margin-top: 50px;" width="100%"><h3>Awards</h3></td>
		</tr>
		<table  style="height: calc(2.25rem + 2px);color: #495057;border: 1px solid #ced4da;background-color: #f2f2f2;width: 100%">
			<thead>
				<tr>
					<th width="20%">Sr. No.</th>
					<th width="40%">Title</th>
					<th width="40%">Added Date</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($records['awards'] as $key => $value) { ?>
				<tr>
					<td  width="20%" style="padding: 5px;"><?php echo $key+1; ?></td>
					<td  width="40%" style="padding: 5px;"><?php echo $value['title']; ?></td>
					<td  width="40%" style="padding: 5px;"><?php echo $value['added_date']; ?></td>
			    </tr>
				<?php } ?>
		    </tbody>
	    </table>
	<?php } ?>

	<?php if(!empty($records['assignments'])) { ?>
		<tr>
			<td style="margin-top: 50px;" width="100%"><h3>Assignments</h3></td>
		</tr>
		<table  style="height: calc(2.25rem + 2px);color: #495057;border: 1px solid #ced4da;background-color: #f2f2f2;width: 100%">
			<thead>
				<tr>
					<th width="5%">Sr. No.</th>
					<th width="10%">Year</th>
					<th width="10%">Assignment</th>
					<th width="10%">Duration</th>
					<th width="10%">Location</th>
					<th width="10%">Client</th>
					<th width="10%">Position</th>
					<th width="10%">Activity</th>
					<th width="10%">Weightage</th>
					<th width="15%">Document</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($records['assignments'] as $key => $value) { ?>
				<tr>
					<td  width="5%" style="padding: 5px;"><?php echo $key+1; ?></td>
					<td  width="10%" style="padding: 5px;"><?php echo $value['year']; ?></td>
					<td  width="10%" style="padding: 5px;"><?php echo $value['assignment']; ?></td>
					<td  width="10%" style="padding: 5px;"><?php echo $value['duration']; ?></td>
					<td  width="10%" style="padding: 5px;"><?php echo $value['location']; ?></td>
					<td  width="10%" style="padding: 5px;"><?php echo $value['client']; ?></td>
					<td  width="10%" style="padding: 5px;"><?php echo $value['position']; ?></td>
					<td  width="10%" style="padding: 5px;"><?php echo $value['activity']; ?></td>
					<td  width="10%" style="padding: 5px;"><?php echo $value['weigtage']; ?></td>
					<?php /*?><td  width="15%" style="padding: 5px;"><a href="<?php echo base_url(); ?>assets/uploads/nes/consultant_agency/<?php echo $value['work_order_doc']; ?>" target="_blank" >Click Here</a></td><?php */?>
			        <td width="15%" style="padding: 5px;"><a href="<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$value['work_order_doc']; ?>" target="_blank" >Click Here</a></td>	
			    </tr>
				<?php } ?>
		    </tbody>
	    </table>
	<?php } ?>

	<?php if(!empty($records['qualification'])) { ?>
		<tr>
			<td style="margin-top: 50px;" width="100%"><h3>Qualification</h3></td>
		</tr>
		<table  style="height: calc(2.25rem + 2px);color: #495057;border: 1px solid #ced4da;background-color: #f2f2f2;width: 100%">
			<thead>
				<tr>
					<th width="5%">Sr. No.</th>
					<th width="10%">Name</th>
					<th width="10%">Age</th>
					<th width="10%">Degree</th>
					<th width="15%">Institute</th>
					<th width="10%">Sector</th>
					<th width="10%">Year</th>
					<th width="15%">Degree Document</th>
					<th width="15%">Experience Document</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($records['qualification'] as $key => $value) { ?>
				<tr>
					<td  width="5%" style="padding: 5px;"><?php echo $key+1; ?></td>
					<td  width="10%" style="padding: 5px;"><?php echo $value['name']; ?></td>
					<td  width="10%" style="padding: 5px;"><?php echo $value['age']; ?></td>
					<td  width="10%" style="padding: 5px;"><?php echo $value['degree']; ?></td>
					<td  width="15%" style="padding: 5px;"><?php echo $value['institute']; ?></td>
					<td  width="10%" style="padding: 5px;"><?php echo $value['sector']; ?></td>
					<td  width="10%" style="padding: 5px;"><?php echo $value['year']; ?></td>
					<?php /*?><td  width="15%" style="padding: 5px;"><a href="<?php echo base_url(); ?>assets/uploads/nes/consultant_agency/<?php echo $value['degree_doc']; ?>" target="_blank" >Click Here</a></td><?php */?>
					<td width="15%" style="padding: 5px;"><a href="<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$value['degree_doc']; ?>" target="_blank" >Click Here</a></td>
					<?php /*?><td  width="15%" style="padding: 5px;"><a href="<?php echo base_url(); ?>assets/uploads/nes/consultant_agency/<?php echo $value['exp_doc']; ?>" target="_blank" >Click Here</a></td><?php */?>
					<td width="15%" style="padding: 5px;"><a href="<?php echo base_url(); ?>nes_empanelment/downloadfile/<?php echo 'consultant_agency___'.$value['exp_doc']; ?>" target="_blank" >Click Here</a></td>
			    </tr>
				<?php } ?>
		    </tbody>
	    </table>
	<?php } ?>

	<?php if(!empty($records['financial_details'])) { ?>
		<tr>
			<td style="margin-top: 50px;" width="100%"><h3>Financial Details</h3></td>
		</tr>
		<table  style="height: calc(2.25rem + 2px);color: #495057;border: 1px solid #ced4da;background-color: #f2f2f2;width: 100%">
			<thead>
				<tr>
					<th width="10%">Sr. No.</th>
					<th width="25%">Financial Year</th>
					<th width="25%">Turn Over</th>
					<th width="20%">Net Worth</th>
					<th width="20%">Profit</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($records['financial_details'] as $key => $value) { ?>
				<tr>
					<td  width="10%" style="padding: 5px;"><?php echo $key+1; ?></td>
					<td  width="25%" style="padding: 5px;"><?php echo $value['financial_year']; ?></td>
					<td  width="25%" style="padding: 5px;"><?php echo $value['turn_over']; ?></td>
					<td  width="20%" style="padding: 5px;"><?php echo $value['net_worth']; ?></td>
					<td  width="20%" style="padding: 5px;"><?php echo $value['profit']; ?></td>
			    </tr>
				<?php } ?>
		    </tbody>
	    </table>
	<?php } ?>

	<?php if(!empty($records['educational_details'])) { ?>
		<tr>
			<td style="margin-top: 50px;" width="100%"><h3>Educational Details</h3></td>
		</tr>
		<table  style="height: calc(2.25rem + 2px);color: #495057;border: 1px solid #ced4da;background-color: #f2f2f2;width: 100%">
			<thead>
				<tr>
					<th width="5%">Sr. No.</th>
					<th width="20%">Course Details</th>
					<th width="20%">Passing Year</th>
					<th width="20%">University/Institute</th>
					<th width="15%">Duration</th>
					<th width="20%">Percentage/Grade</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($records['educational_details'] as $key => $value) { ?>
				<tr>
					<td  width="5%" style="padding: 5px;"><?php echo $key+1; ?></td>
					<td  width="20%" style="padding: 5px;"><?php echo $value['coursedetails']; ?></td>
					<td  width="20%" style="padding: 5px;"><?php echo $value['passingyear']; ?></td>
					<td  width="20%" style="padding: 5px;"><?php echo $value['university_or_institute']; ?></td>
					<td  width="15%" style="padding: 5px;"><?php echo $value['duration']; ?></td>
					<td  width="20%" style="padding: 5px;"><?php echo $value['percentage_or_grade']; ?></td>
			    </tr>
				<?php } ?>
		    </tbody>
	    </table>
	<?php } ?>

	<?php if(!empty($records['manpower_details'])) { ?>
		<tr>
			<td style="margin-top: 50px;" width="100%"><h3>Manpower Details</h3></td>
		</tr>
		<table  style="height: calc(2.25rem + 2px);color: #495057;border: 1px solid #ced4da;background-color: #f2f2f2;width: 100%">
			<thead>
				<tr>
					<th width="10%">Sr. No.</th>
					<th width="30%">Total Manpower</th>
					<th width="30%">No of Specialist Manpower</th>
					<th width="30%">Presence</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($records['manpower_details'] as $key => $value) { ?>
				<tr>
					<td  width="10%" style="padding: 5px;"><?php echo $key+1; ?></td>
					<td  width="30%" style="padding: 5px;"><?php echo $value['total_manpower']; ?></td>
					<td  width="30%" style="padding: 5px;"><?php echo $value['specialist_manpower']; ?></td>
					<td  width="30%" style="padding: 5px;"><?php echo $value['presence']; ?></td>
			    </tr>
				<?php } ?>
		    </tbody>
	    </table>
	<?php } ?>



