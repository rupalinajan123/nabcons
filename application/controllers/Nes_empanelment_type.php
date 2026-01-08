<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Nes_empanelment_type extends CI_Controller {
	 
	function __construct() {

        parent::__construct();
		$this->load->helper('nes_helper');
		//$this->lang->load('nes','english');
		if(is_nes_logged_in() === false){
			redirect('nes_empanelment');
		} 
	}
	
	/*This controller handles NES form based on empanelment type*/
	
	
	public function index()
	{
		// Redirect to the page based on empanelment type
		access_page();	
	}
	
	public function consultant_agency()
	{
		if(has_form_access(1) === false){
			redirect('nes_empanelment/profile');
		} 
		$this->vertical_validation();
		$data['record'] = array();
		$data['record'] = $this->master_model->getRecord("nes_basic_details", array('nes_login_id'=>$this->session->nes_login_id,'is_deleted'=>0)); 
		
		if($data['record']&& $data['record']['id']){ 
			$data['record']['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$data['record']['id'],'is_deleted'=>0),array('title','doc')); 
			$data['record']['assignments'] = $this->master_model->getRecords("nes_bd_assignments", array('basic_details_id'=>$data['record']['id'],'is_deleted'=>0)); 
			$data['record']['qualification'] = $this->master_model->getRecords("nes_bd_qualification", array('basic_details_id'=>$data['record']['id'],'is_deleted'=>0)); 
			$data['record']['awards'] = $this->master_model->getRecords("nes_bd_awards", array('basic_details_id'=>$data['record']['id'],'is_deleted'=>0),array('title','doc')); 
			$data['record']['financials'] = $this->master_model->getRecords("nabcons_nes_bd_financial_details", array('basic_details_id'=>$data['record']['id'],'is_deleted'=>0)); 
			$data['record']['manpower'] = $this->master_model->getRecords("nabcons_nes_bd_manpower_details", array('basic_details_id'=>$data['record']['id'],'is_deleted'=>0)); 
			$data['record']['assignment'] = $this->master_model->getRecords("nabcons_nes_bd_name_of_assignment_details", array('basic_details_id'=>$data['record']['id'],'is_deleted'=>0)); 
			//print_r($data['record']['financials']);exit;
			if($data['record']['sector']!=NULL){
				$data['record']['sector'] = explode(',',$data['record']['sector']);
			}
			
			if($data['record']['state_single_multiple_stored']!=NULL && $data['record']['state_single_multiple']=='multiple'){
				$data['record']['state_single_multiple_stored'] = explode(',',$data['record']['state_single_multiple_stored']);
			}
		}else{
			
			$login_data = $this->master_model->getRecord("nes_register", array('id'=>$this->session->nes_login_id,'is_deleted'=>0),array('name','email')); 
			$data['record']['name'] = $login_data['name'];
			$data['record']['email'] = $login_data['email'];
			$data['record']['financials'] = array();
			$data['record']['manpower'] = array();
			$data['record']['assignment'] = array();
			
			 
		}
		 
		 
		$current_year = date('Y');
		$data['year_list'] = range($current_year, $current_year-5);
		$data['sectors'] = $this->master_model->getRecords("nes_sector_master",array('is_deleted'=>0,'is_active'=>1)); 
		$data['state'] = $this->master_model->getRecords("states",array('country_id'=>'101'));
		$data['states'] = $this->master_model->getRecords("states",array('country_id'=>'101'));
		
		$data['middle_content'] = 'empanelment_type/consultant_agency';
		$this->load->view('front/common_view',$data); 
	}
	
	 
	
	public function save_general_details($action = NULL)
	{   
		$error = false; 
		$errors = array();
		$message = "";
		
		$this->vertical_validation();
		
		$post = $this->input->post();   
		
		$this->form_validation->set_rules('name', 'Name', 'trim|required'); 
		$this->form_validation->set_rules('nature', 'Nature of organization', 'trim|required');
		$this->form_validation->set_rules('establish_date', 'Date of Establishment', 'callback_checkDateFormat');
		$this->form_validation->set_rules('years_establishment', 'Number of Years Establishment', 'trim|required|numeric');
		$this->form_validation->set_rules('ho_name', 'Name of the HO', 'trim|required'); 
		$this->form_validation->set_rules('ho_desig', 'Designation of the HO', 'trim|required'); 
		$this->form_validation->set_rules('email', 'Email id', 'trim|required|valid_email');
		$this->form_validation->set_rules('pricontactname', 'Name', 'required');
		$this->form_validation->set_rules('pricontactemail', 'Email', 'trim|required|valid_email');
		$this->form_validation->set_rules('contact', 'Mobile', 'trim|required|regex_match[/^[1-9]{1}[0-9]+/]');
		$this->form_validation->set_rules('seccontactname', 'Name', 'required');
		$this->form_validation->set_rules('seccontactemail', 'Email', 'trim|required|valid_email');
		$this->form_validation->set_rules('seccontact', 'Mobile', 'trim|required|regex_match[/^[1-9]{1}[0-9]+/]');
		$this->form_validation->set_rules('address', 'Address', 'required');
		$this->form_validation->set_rules('sector[]', 'Sector', 'required');
		$this->form_validation->set_rules('coresector', 'Core Sector', 'required');
		$this->form_validation->set_rules('state', 'State', 'required');
		$this->form_validation->set_rules('pincode', 'Pincode', 'trim|required|numeric|min_length[6]|max_length[6]');
		$this->form_validation->set_rules('service', 'Service', 'required');
		$this->form_validation->set_rules('corraddress', 'address', 'required');
		$this->form_validation->set_rules('corr_state', 'state', 'required');
		$this->form_validation->set_rules('corr_pincode', 'Pincode', 'trim|required|numeric|min_length[6]|max_length[6]');
		$this->form_validation->set_rules('pan_card_no', 'Pan card number', 'required|callback_is_pancard_valid');
		//$this->form_validation->set_rules('aadhar_card_no', 'Aadhar card number', 'callback_is_aadhar_valid|required');
		$this->form_validation->set_rules('gst', 'GST', 'required');
		if($post && isset($post['gst']) && $post['gst'] == "yes"){
			$this->form_validation->set_rules('gst_no', 'GST number', 'callback_gst_valid');
			$this->form_validation->set_rules('hsn_sac', 'HSN/SAC', 'required');
		}
		$this->form_validation->set_rules('msme', 'MSME', 'required');
		if($post && isset($post['msme']) && $post['msme'] == "yes"){
			$this->form_validation->set_rules('msme_no', 'MSME number', 'required');
		}
		$this->form_validation->set_rules('dipa', 'DIPA', 'required');
		if($post && isset($post['dipa']) && $post['dipa'] == "yes"){
			$this->form_validation->set_rules('dipa_no', 'DIPA', 'required');
		}
		$this->form_validation->set_rules('bank_account', 'Bank account', 'required');
		if($post && isset($post['bank_account']) && $post['bank_account'] == "yes"){
			$this->form_validation->set_rules('bank_account_no', 'Bank account number', 'required');
			$this->form_validation->set_rules('ifsc_code', 'IFSC code', 'required|regex_match[/[A-Z|a-z]{4}[0][a-zA-Z0-9]{6}$/]');
		} 
		
		$this->form_validation->set_rules('state_single_multiple', 'Select State', 'required');
		if($post && isset($post['state_single_multiple']) && $post['state_single_multiple'] == "single")
		{
		    $this->form_validation->set_rules('single_state', 'Select single state', 'required');
		}
		else
		{
		    $this->form_validation->set_rules('multi_state[]', 'Select multiple state', 'required');
		}
		
			
		
		
		
		if($this->form_validation->run()){
			// check if record already exists for this login 
			$record_id = 0;
			$nes_login_id = $this->session->nes_login_id;
			$record = $this->master_model->getRecordByFieldValue('nes_basic_details','nes_login_id',$nes_login_id);
			if($record && $record['id']>0){ 
				$record_id = $record['id'];  
				//$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('title','doc'));
				//$record['assignments'] = $this->master_model->getRecords("nes_bd_assignments", array('basic_details_id'=>$data['record']['id'],'is_deleted'=>0)); 
				//$record['qualification'] = $this->master_model->getRecords("nes_bd_qualification", array('basic_details_id'=>$data['record']['id'],'is_deleted'=>0));   
			}  
			 
			$files = $_FILES;
			
			// Nature 
			//if(!$error){
				$registration_doc = NULL; 	
				if ($files && $files['nature_upload']['name']) {// if file exists 				 
					$config['file_name']     = 'nat_' . time();
					$config['upload_path']      = './assets/uploads/nes/consultant_agency/';
					$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
					//$config['max_size']         = '5000';							 
					$nat_upload_res  = $this->master_model->upload_file('nature_upload', $files, $config);
						 
					if (isset($nat_upload_res[0]) && !empty($nat_upload_res[0])) {
						$registration_doc = $nat_upload_res[0][0];  
					} else {
						$error = true;
						$errors['div-nature-upload'] = $nat_upload_res[1]; 
					} 
				}else{
					if($record_id>0){
						$registration_doc = $record['registration_doc'];
					}else{
						$error = true;
						$errors['div-nature-upload'] = "Please upload the document"; 
					}
					
				}
			//}
			
			//Establishment/incorporation
			//if(!$error){
				$incorporate_doc = NULL; 	
				if ($files && $files['establish_upload']['name']) {// if file exists 				 
					$config['file_name']     = 'est_' . time();
					$config['upload_path']      = './assets/uploads/nes/consultant_agency/';
					$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
					//$config['max_size']         = '5000';							 
					$est_upload_res  = $this->master_model->upload_file('establish_upload', $files, $config);
						 
					if (isset($est_upload_res[0]) && !empty($est_upload_res[0])) {
						$incorporate_doc = $est_upload_res[0][0];  
					} else {
						$error = true;
						$errors['div-establish-upload'] = $est_upload_res[1]; 
					} 
				}else{
					if($record_id>0){
						$incorporate_doc = $record['incorporate_doc'];
					}else{
						$error = true;
						$errors['div-establish-upload'] = "Please upload the document"; 
					}
					
				}
			//}
			
			//PAN card
			//if(!$error){
				$pan_card_doc = NULL; 	
				if ($files && $files['pan_card_upload']['name']) {// if file exists 				 
					$config['file_name']     = 'pan_' . time();
					$config['upload_path']      = './assets/uploads/nes/consultant_agency/';
					$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
					//$config['max_size']         = '5000';							 
					$pan_upload_res  = $this->master_model->upload_file('pan_card_upload', $files, $config);
						 
					if (isset($pan_upload_res[0]) && !empty($pan_upload_res[0])) {
						$pan_card_doc = $pan_upload_res[0][0];  
					} else {
						$error = true;
						$errors['div-pan-card-upload'] = $pan_upload_res[1]; 
					} 
				}else{
					if($record_id>0){
						$pan_card_doc = $record['pan_card_doc'];
					}else{
						$error = true;
						$errors['div-pan-card-upload'] = "Please upload the document"; 
					}
					
				}
			//}
			
			
			//GST
			//if(!$error){
				$gst_doc = NULL; 	
				if($post['gst'] == "yes"){
					if ($files && $files['gst_upload']['name']) {// if file exists 				 
						$config['file_name']     = 'gst_' . time();
						$config['upload_path']      = './assets/uploads/nes/consultant_agency/';
						$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						//$config['max_size']         = '5000';							 
						$gst_upload_res  = $this->master_model->upload_file('gst_upload', $files, $config);
							 
						if (isset($gst_upload_res[0]) && !empty($gst_upload_res[0])) {
							$gst_doc = $gst_upload_res[0][0];  
						} else {
							$error = true;
							$errors['div-gst-upload'] = $gst_upload_res[1]; 
						} 
					}else{
						if($record_id>0 && $record['gst_doc'] != NULL){
							$gst_doc = $record['gst_doc'];
						}else{
							$error = true;
							$errors['div-gst-upload'] = "Please upload the document"; 
						}	
						
					}
				}
			//}
			
			//MSME
			//if(!$error){
				$msme_doc = NULL; 	
				if($post['msme'] == "yes"){
					if ($files && $files['msme_upload']['name']) {// if file exists 				 
						$config['file_name']     = 'msme_' . time();
						$config['upload_path']      = './assets/uploads/nes/consultant_agency/';
						$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						//$config['max_size']         = '5000';							 
						$msme_upload_res  = $this->master_model->upload_file('msme_upload', $files, $config);
							 
						if (isset($msme_upload_res[0]) && !empty($msme_upload_res[0])) {
							$msme_doc = $msme_upload_res[0][0];  
						} else {
							$error = true;
							$errors['div-msme-upload'] = $msme_upload_res[1]; 
						} 
					}else{
						if($record_id>0 && $record['msme_doc'] != NULL){ 
							$msme_doc = $record['msme_doc'];
						}else{
							$error = true;
							$errors['div-msme-upload'] = "Please upload the document"; 
						}
						
					}
				}
			//}
				
			//DIPA
			//if(!$error){
				$dipa_doc = NULL; 	
				if($post['dipa'] == "yes"){
					if ($files && $files['dipa_upload']['name']) {// if file exists 				 
						$config['file_name']     = 'dipa_' . time();
						$config['upload_path']      = './assets/uploads/nes/consultant_agency/';
						$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						//$config['max_size']         = '5000';							 
						$dipa_upload_res  = $this->master_model->upload_file('dipa_upload', $files, $config);
							 
						if (isset($dipa_upload_res[0]) && !empty($dipa_upload_res[0])) {
							$dipa_doc = $dipa_upload_res[0][0];  
						} else {
							$error = true;
							$errors['div-dipa-upload'] = $dipa_upload_res[1]; 
						} 
					}else{
						if($record_id>0 && $record['dipa_doc'] != NULL){
							$dipa_doc = $record['dipa_doc'];
						}else{
							$error = true;
							$errors['div-dipa-upload'] = "Please upload the document"; 
						}
						
					}
				}
			//}
			
			//Bank Account
			//if(!$error){
				$bank_doc = NULL; 	
				if($post['bank_account'] == "yes"){
					if ($files && $files['bank_upload']['name']) {// if file exists 				 
						$config['file_name']     = 'bank_' . time();
						$config['upload_path']      = './assets/uploads/nes/consultant_agency/';
						$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						//$config['max_size']         = '5000';							 
						$bank_upload_res  = $this->master_model->upload_file('bank_upload', $files, $config);
							 
						if (isset($bank_upload_res[0]) && !empty($bank_upload_res[0])) {
							$bank_doc = $bank_upload_res[0][0];  
						} else {
							$error = true;
							$errors['div-bank-upload'] = $bank_upload_res[1]; 
						} 
					}else{
						 if($record_id>0 && $record['bank_doc'] != NULL){
							$bank_doc = $record['bank_doc'];
						}else{
							$error = true;
							$errors['div-bank-upload'] =  "Please upload the document"; 
						} 
						
					}
				} 
			//}
			
			 
			
			//HSN/SAC 
			//if(!$error){
			if($post['gst'] == "yes" && $post['hsn_sac'] == "yes"){
				$hs_title_arr = $this->input->post('hsn_sac_title'); 
				$hs_hidden_arr = $this->input->post('hsn_sac_hidden'); 
				
				$hs_insert_arr = array();
				for($i = 0; $i < count($hs_title_arr); $i++){
					if(!$hs_title_arr[$i]['title']){
						$error = true;
						$errors['dynamic_hsn_sac'] = "Please enter the details"; 
						break;
					}
					 $hs_sub_arr = array();  
					 if($files['hsn_sac_upload']['name'][$i]){						 
						$hs_file_arr =  array ('hsn_sac_upload' => array('name' => $files['hsn_sac_upload']['name'][$i],
																			'type' =>$files['hsn_sac_upload']['type'][$i],
																			'tmp_name' =>$files['hsn_sac_upload']['tmp_name'][$i],
																			'error' =>$files['hsn_sac_upload']['error'][$i],
																			'size' => $files['hsn_sac_upload']['size'][$i]));
						
						$config = array();
						$config['upload_path'] 	 = './assets/uploads/nes/consultant_agency/';
						
						$config['allowed_types'] = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						
						$config['file_name'] = 'hs_'.$i.time();
						//$config['max_size']         = '5000';							 
						$hs_upload_res  = $this->master_model->upload_file('hsn_sac_upload', $hs_file_arr, $config);
						if (isset($hs_upload_res[0]) && !empty($hs_upload_res[0])) {
							$hsn_sac_doc = $hs_upload_res[0][0]; 						
						} else {
							$error = true;
							$errors['dynamic_hsn_sac'] = $hs_upload_res[1]; 
							break;
						} 	  
					 }else{
						//if($record_id>0 && $record['hsn_sac'][$i]){
						if(isset($hs_hidden_arr[$i]) && $hs_hidden_arr[$i]['doc']){
							$hsn_sac_doc = $hs_hidden_arr[$i]['doc'];
						}else{
							$error = true;
							$errors['dynamic_hsn_sac'] = 	"Please upload the document of ".$hs_title_arr[$i]['title'];
							break;
						} 
					 }
					$hs_sub_arr['doc']  = $hsn_sac_doc; 
					$hs_sub_arr['title']  = $hs_title_arr[$i]['title']; 
					$hs_sub_arr['added_date'] = date('Y-m-d H:i:s');
					$hs_sub_arr['added_by_id'] = $this->session->nes_login_id;
					$hs_sub_arr['is_active'] = 1;  
					array_push($hs_insert_arr,$hs_sub_arr);
				}
			} 
		//}
			
			if($post['state_single_multiple'] == "single")
    		{
    		    $state_single_multiple_stored=$post['single_state'];
    		}
    		else
    		{
    		    $state_single_multiple_stored = implode(',',$post['multi_state']); 
    		}
			
			if($error == false && $action != "validate"){ 
				$this->db->trans_begin();					
					$sector = implode(',',$post['sector']);
					$login_data = $this->master_model->getRecord("nes_register", array('id'=>$this->session->nes_login_id,'is_deleted'=>0),array('name','email')); 
                    $post['name'] = $login_data['name'];
                    $post['email'] = $login_data['email'];
					
					
					
					$data_array = array('name' => $post['name'], 
							'nature_of_organization' => $post['nature'],
							'registration_doc' => $registration_doc,
							'incorporation_date' => date('Y-m-d',strtotime($post['establish_date'])),
							'years_establishment' => $post['years_establishment'],
							'incorporate_doc' => $incorporate_doc,
							'head_name' => $post['ho_name'],
							'head_designation' => $post['ho_desig'],
							
							'state_single_multiple' => $post['state_single_multiple'],
							'state_single_multiple_stored' => $state_single_multiple_stored,
							
							'email' => $post['email'],
							'address' => $post['address'],
							'corraddress' => $post['corraddress'],
							'corr_state' => $post['corr_state'],
							'corr_pincode' => $post['corr_pincode'],
							'pricontactname' => $post['pricontactname'], 
							'pricontactemail' => $post['pricontactemail'], 
							'phone' => $post['contact'], 
							'seccontactname' => $post['seccontactname'], 
							'seccontactemail' => $post['seccontactemail'], 
							'seccontact' => $post['seccontact'], 
							'sector' => $sector,
							'coresector' => $post['coresector'],
							'state' => $post['state'],
							'pincode' => $post['pincode'],
							'service' => $post['service'],
							'pan_card_no' => $post['pan_card_no'],
							'pan_card_doc' => $pan_card_doc,
							//'aadhar_card_no' => $post['aadhar_card_no'],
							//'aadhar_card_doc' => $aadhar_card_doc,
							'gst_no' => ($post['gst'] == "yes")?$post['gst_no']:NULL,
							'gst_doc' => ($post['gst'] == "yes")?$gst_doc:NULL,
							'msme_no' => ($post['msme'] == "yes")?$post['msme_no']:NULL,
							'msme_doc' => ($post['msme'] == "yes")?$msme_doc:NULL,
							'dipa_no' => ($post['dipa'] == "yes")?$post['dipa_no']:NULL,
							'dipa_doc' => ($post['dipa'] == "yes")?$dipa_doc:NULL,
							'bank_account_no' => ($post['bank_account'] == "yes")?$post['bank_account_no']:NULL,
							'ifsc_code' => ($post['bank_account'] == "yes")?$post['ifsc_code']:NULL,
							'bank_doc' => ($post['bank_account'] == "yes")?$bank_doc:NULL 
							);
							
					// check if record already exists for this login 
					$nes_login_id = $this->session->nes_login_id;
					$record = $this->master_model->getRecordByFieldValue('nes_basic_details','nes_login_id',$nes_login_id);
					if($record && $record['id']>0){ 
						$record_id = $record['id']; 
					}  
					if($record_id>0){// already exists						
						$data_array['updated_date'] = date('Y-m-d H:i:s');
						$data_array['updated_by_id'] = $this->session->nes_login_id; 
						$update = $this->master_model->updateRecord('nes_basic_details',$data_array,array('id' => $record_id));
					}else{
						// insert data						
						$data_array['added_date'] = date('Y-m-d H:i:s');
						$data_array['added_by_id'] = $this->session->nes_login_id;
						$data_array['is_active'] = 1;
						$data_array['nes_login_id'] = $this->session->nes_login_id; 
						$record_id = $this->master_model->insertRecord('nes_basic_details',$data_array,true); 
					}
					if($record_id>0){
						$this->session->set_userdata('nes_record_id',$record_id);
					} 
					
					if($post['gst'] == "no" || $post['hsn_sac'] == "no"){
						//find if any record already exist for this record_id
						$hsn_sac_ids = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('id')); 
						// soft delete all existing records for this id
						if($hsn_sac_ids){ 
							$hsn_sac_id = implode(',',array_column($hsn_sac_ids,'id')); 
							$this->master_model->updateRecord('nes_bd_hsn_sac',array('is_deleted'=>1,'deleted_date'=>date('Y-m-d H:i:s'),'deleted_by_id'=>$this->session->nes_login_id),'id in ('.$hsn_sac_id.')');
							//echo $this->db->last_query();exit;
						}
					}
					
					if($post['gst'] == "yes" && $post['hsn_sac'] == "yes" && !empty($hs_insert_arr)){
						//find if any record already exist for this record_id
						$hsn_sac_ids = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('id')); 
						// soft delete all existing records for this id
						if($hsn_sac_ids){ 
							$hsn_sac_id = implode(',',array_column($hsn_sac_ids,'id')); 
							$this->master_model->updateRecord('nes_bd_hsn_sac',array('is_deleted'=>1,'deleted_date'=>date('Y-m-d H:i:s'),'deleted_by_id'=>$this->session->nes_login_id),'id in ('.$hsn_sac_id.')');
							//echo $this->db->last_query();exit;
						}
						// insert all submitted
						foreach($hs_insert_arr as $k => $v){
							$hs_insert_arr[$k]['basic_details_id'] = $record_id;
						}
						$this->master_model->insertBatch('nes_bd_hsn_sac', $hs_insert_arr); 
					}
					
				if ($this->db->trans_status() === FALSE || $error){
						$this->db->trans_rollback();
						$error = true;
						//$this->session->set_flashdata('nes_va_error','Something went wrong! Please try again.');
						 
				 }else{
						$this->db->trans_commit();
						$status = "success";
						//$this->session->set_flashdata('nes_va_success','Registration successful!'); 
				}
			} 
		}else{	
			$error = "true"; 
			$message = "Please enter correct details!"; 
			
			$errors['div-name'] =  form_error('name');
			$errors['div-state_single_multiple'] =  form_error('state_single_multiple');
			$errors['div-single_state'] =  form_error('single_state');
			$errors['div-multi_state'] =  form_error('multi_state[]');
			$errors['div-sector'] =  form_error('sector[]');
			$errors['div-service'] =  form_error('service');
			$errors['div-nature'] =  form_error('nature');
			$errors['div-nature-upload'] =  form_error('nature_upload');
			$errors['div-establish-date'] =  form_error('establish_date');
			$errors['div-years_establishment'] =  form_error('years_establishment');
			$errors['div-establish-upload'] =  form_error('establish_upload');
			$errors['div-ho-name'] =  form_error('ho_name');
			$errors['div-ho-desig'] =  form_error('ho_desig');
			$errors['div-address'] =  form_error('address');
			$errors['div-corraddress'] =  form_error('corraddress');
			$errors['div-email'] =  form_error('email');
			$errors['div-pricontactname'] =  form_error('pricontactname');
			$errors['div-pricontactemail'] =  form_error('pricontactemail');
			$errors['div-pricontact'] =  form_error('contact');
			$errors['div-seccontactname'] =  form_error('seccontactname');
			$errors['div-seccontactemail'] =  form_error('seccontactemail');
			$errors['div-seccontact'] =  form_error('seccontact');
			$errors['div-pan-card-no'] =  form_error('pan_card_no');			 
			//$errors['div-aadhar-card-no'] =  form_error('aadhar_card_no');			 
			$errors['div-gst'] =  form_error('gst');
			$errors['div-gst-no'] =  form_error('gst_no');			 
			$errors['div-msme'] =  form_error('msme');
			$errors['div-msme-no'] =  form_error('msme_no');			 
			$errors['div-dipa'] =  form_error('dipa');
			$errors['div-dipa-no'] =  form_error('dipa_no');			 
			$errors['div-bank'] =  form_error('bank_account');			
			$errors['div-acc-no'] =  form_error('bank_account_no');
			$errors['div-ifsc'] =  form_error('ifsc_code');
			$errors['div-coresector'] =  form_error('coresector');
			$errors['div-state'] =  form_error('state');
			$errors['div-pincode'] =  form_error('pincode');
			$errors['div-hsn-sac'] =  form_error('hsn_sac');
			
		}
		
		if($error){			 
			$message = (!$message)?"Please enter correct details!":$message; 
			$status = "error";			 
		}else{
			$status = "success";
			$message = "General Details Submitted Successfully!";
			if($action && $action == 'validate'){
				$message = "Validation successful!";
			}
			if($action && $action == 'draft'){
				$message = "General Details Save & Draft Successfully!";
			}
		}
		
		$json = array(
                'status' => $status,
                'message' => $message,
				'errors' => $errors
            );
		$this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($json));
	}
	
	public function save_financial_details_old($action = NULL)
	{   
		$error = false; 
		$errors = array();
		$message = "";
		
		$this->vertical_validation();
		
		$post = $this->input->post();  
		$this->form_validation->set_rules('year', 'Year', 'required');
		$this->form_validation->set_rules('turn_over', 'Turn over', 'required');
		$this->form_validation->set_rules('net_worth', 'Net worth', 'required');
		$this->form_validation->set_rules('profit', 'Profit', 'required');
		
		if($this->form_validation->run()){
			if($this->session->userdata('nes_record_id')){
				$record_id = $this->session->userdata('nes_record_id');		
			}else{
				$nes_login_id = $this->session->nes_login_id;
				$record = $this->master_model->getRecordByFieldValue('nes_basic_details','nes_login_id',$nes_login_id);
				if($record && $record['id']>0){
					$record_id = $record['id'];
				}else{
					$error == true;
				}
			} 
			 		
			if($error == false && $record_id>0 && $action != "validate"){
				$this->db->trans_begin(); 
				$update_array = array(  
							'year' => $post['year'],
							'turn_over' => $post['turn_over'],
							'net_worth' => $post['net_worth'],
							'profit' => $post['profit'],
							'updated_date' => date('Y-m-d H:i:s'),
							'updated_by_id' => $this->session->nes_login_id
							);
					
					 
					$update = $this->master_model->updateRecord('nes_basic_details',$update_array,array('id' => $record_id));
					
					 
				if ($this->db->trans_status() === FALSE || $error){
					$this->db->trans_rollback();
					$error = true;
				 }else{
						$this->db->trans_commit();
						$status = "success";
				}
			} 
		}else{	
			$error = "true"; 
			$message = "Please enter correct details!"; 
			
			$errors['div-year'] =  form_error('year');
			$errors['div-turn-over'] =  form_error('turn_over');
			$errors['div-net-worth'] =  form_error('net_worth');
			$errors['div-profit'] =  form_error('profit');
			
		}
		
		if($error){			 
			$message = (!$message)?"Please enter correct details!":$message; 
			$status = "error";			 
		}else{
			$status = "success";
			$message = "Financial Details Submitted Successfully!";
			if($action && $action == 'validate'){
				$message = "Validation successful!";
			}
		}
		
		$json = array(
                'status' => $status,
                'message' => $message,
				'errors' => $errors
            );
		$this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($json));
	}
	
	public function save_financial_details($action = NULL)
	{
	    $error = false; 
		$errors = array();
		$message = "";
		
		$this->vertical_validation();
		
		//$post = $this->input->post();  
// 		print_r($_POST);
// 		exit;
        if(isset($_POST['financial_year'])){
		for($i=0;$i<count($_POST['financial_year']);$i++){
    		$this->form_validation->set_rules('financial_year['.$i.']', 'Year', 'required');
    		$this->form_validation->set_rules('turn_over['.$i.']', 'Turn over', 'required');
    		$this->form_validation->set_rules('net_worth['.$i.']', 'Net worth', 'required');
    		$this->form_validation->set_rules('profit['.$i.']', 'Profit', 'required');
		}
		if($this->form_validation->run())
		{
            $res = $this->master_model->deleteRecord('nes_bd_financial_details','added_by_id',$this->session->nes_login_id);
		    
    		$data['record'] = $this->master_model->getRecord("nes_basic_details", array('nes_login_id'=>$this->session->nes_login_id,'is_deleted'=>0)); 
    			
    	    $financial_year = !empty($_POST['financial_year'])?$_POST['financial_year']:array();
            $basic_details_id = $data['record']['id'];
    
            if(!empty($financial_year))
            {
               
                for($i=0;$i<count($_POST['financial_year']);$i++){
                  
                    $inserted_multiple = array(
                        'basic_details_id'   => $basic_details_id,
                        'financial_year' =>  $this->input->post('financial_year['.$i.']'),
                        'turn_over'     => $this->input->post('turn_over['.$i.']'),
                        'net_worth'    => $this->input->post('net_worth['.$i.']'),
                        'profit'    => $this->input->post('profit['.$i.']'),
                        'added_date' => date('Y-m-d H:i:s'),
    					'added_by_id' => $this->session->nes_login_id
                    );
                    $this->master_model->insertRecord("nes_bd_financial_details",$inserted_multiple);
    
                }
            }
               
		}else{	
			$error = "true"; 
			$message = "Please enter correct details!"; 
			
 			$errors['div-year'] =  form_error('year');
 			$errors['div-turn-over'] =  form_error('turn_over');
 			$errors['div-net-worth'] =  form_error('net_worth');
 			$errors['div-profit'] =  form_error('profit');
			
		}
		
		if($error){			 
			$message = (!$message)?"Please enter all details!":$message; 
			$status = "error";			 
		}else{
			$status = "success";
			$message = "Financial Details Submitted Successfully!";
			if($action && $action == 'validate'){
				$message = "Validation successful!";
			}
			if($action && $action == 'draft'){
				$message = "Financial Details Save & Draft Successfully!";
			}
		}
        }else{
            
            $status = "success";
			$message = "Financial Details Submitted Successfully!";
			if($action && $action == 'validate'){
				$message = "Validation successful!";
			}
			if($action && $action == 'draft'){
				$message = "Financial Details Save & Draft Successfully!";
			}
            
        }
		
		$json = array(
                'status' => $status,
                'message' => $message,
				'errors' => $errors
            );
		$this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($json));
	}
	
	public function save_manpower_details($action = NULL)
	{   
		$error = false; 
		$errors = array();
		$message = "";
		$first_submit = 0;	
		
		$this->vertical_validation();
		
		$post = $this->input->post();  
// 		$this->form_validation->set_rules('total_manpower', 'Total manpower strength', 'required');
// 		$this->form_validation->set_rules('specialist_manpower', 'No of specialist manpower', 'required');
// 		$this->form_validation->set_rules('presence', 'presence name and office details', 'required');
		$this->form_validation->set_rules('preferred_region', 'Preferred region/state', 'required');
		$this->form_validation->set_rules('employment_from', 'Employment period from', 'required');
		$this->form_validation->set_rules('employment_to', 'Employment period to', 'required');
		$this->form_validation->set_rules('position', 'Position held', 'required');
		$this->form_validation->set_rules('organization', 'Organization', 'required');
		$this->form_validation->set_rules('prev_work', 'Select', 'required');
		
// 		if($post && $post['prev_work'] == "yes"){
// 			$this->form_validation->set_rules('assignment_name', 'Assignment name', 'required');
// 			$this->form_validation->set_rules('consultancy_fees', 'Consultancy fees', 'required');
// 			$this->form_validation->set_rules('survey_sample', 'Survey sample', 'required');
// 			$this->form_validation->set_rules('assignment_year', 'Year', 'required');
// 			$this->form_validation->set_rules('survey_location', 'Survey location', 'required');
// 		}
		if(isset($_POST['total_manpower']))
		{
    		for($i=0;$i<count($_POST['total_manpower']);$i++){
        		$this->form_validation->set_rules('total_manpower['.$i.']', 'Total Manpower', 'required');
        		$this->form_validation->set_rules('specialist_manpower['.$i.']', 'Specialist Manpower', 'required');
        		$this->form_validation->set_rules('presence['.$i.']', 'presence', 'required');
        		
    		}
		}
		
		//echo $_POST['empanelled'][0];exit;
		
		if($post && isset($_POST['assignment_name']) && isset($post['prev_work'])  && $post['prev_work'] == "yes")
		{
    		for($i=0;$i<count($_POST['assignment_name']);$i++){
        		$this->form_validation->set_rules('assignment_name['.$i.']', 'Assignment Name', 'required');
        		$this->form_validation->set_rules('consultancy_fees['.$i.']', 'Consultancy Fees', 'required');
        		$this->form_validation->set_rules('survey_sample['.$i.']', 'Survey Sample', 'required');
        		$this->form_validation->set_rules('assignment_year['.$i.']', 'Year Start End Date', 'required');
        		$this->form_validation->set_rules('survey_location['.$i.']', 'Survey Location', 'required');
        		//$this->form_validation->set_rules('empanelled['.$i.']', 'empanelled', 'required');
        		
        		//if($_POST['empanelled'][$i]=='yes')
        		//{
        		//    $this->form_validation->set_rules('empanelled_desc['.$i.']', 'empanelled Descrption', 'required');
        		//}
    		}
		}
		
		$this->form_validation->set_rules('empanelled_1', 'Empanelled', 'trim|required');
		if($post && isset($post['empanelled_1']) && $post['empanelled_1'] == "yes")
		{
		    $this->form_validation->set_rules('empanelled_desc_1', 'empanelled desc', 'trim|required');
		}
		
		
		if($this->form_validation->run()){
			$record_id = 0;
			$nes_login_id = $this->session->nes_login_id;
			$record = $this->master_model->getRecordByFieldValue('nes_basic_details','nes_login_id',$nes_login_id);
			if($record && $record['id']>0){ 
				$record_id = $record['id'];  
			}  
			$files = $_FILES;
			
			//prev_work_doc
			//if(!$error){
				$previous_work_doc = NULL; 	
				if($post['prev_work'] == "yes"){
					if ($files && $files['prev_work_doc']['name']) {// if file exists 				 
						$config['file_name']     = 'pw_' . time();
						$config['upload_path']      = './assets/uploads/nes/consultant_agency/';
						$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						//$config['max_size']         = '5000';							 
						$pw_upload_res  = $this->master_model->upload_file('prev_work_doc', $files, $config);
							 
						if (isset($pw_upload_res[0]) && !empty($pw_upload_res[0])) {
							$previous_work_doc = $pw_upload_res[0][0];  
						} else {
							$error = true;
							$errors['div-prev-doc'][] = $pw_upload_res[1]; 
						} 
					}else{
						if($record_id>0 && $record['previous_work_doc'] != NULL){
							$previous_work_doc = $record['previous_work_doc'];
						}else{
							$error = true;
							$errors['div-prev-doc'][] = "Please upload the document"; 
						}
						
					}
				}
			//}
			
			// Awards & publication
			//if(!$error){
				$award_title_arr = $this->input->post('award_title');
				$award_hidden_arr = $this->input->post('award_hidden');
				
				$award_insert_arr = array();
				for($i = 0; $i < count($award_title_arr); $i++){
				 	if(!$award_title_arr[$i]['title']){
				 		//$error = true;
				 		//$errors['dynamic_award'][] = "Please enter the details"; 
				 		//break;
				 	}
					 $award_sub_arr = array(); 
					 if($files['award_upload']['name'][$i]){
						 $award_file_arr =  array ('award_upload' => array('name' => $files['award_upload']['name'][$i],
																			'type' =>$files['award_upload']['type'][$i],
																			'tmp_name' =>$files['award_upload']['tmp_name'][$i],
																			'error' =>$files['award_upload']['error'][$i],
																			'size' => $files['award_upload']['size'][$i]));
						
						$config = array();
						$config['upload_path'] 	 = './assets/uploads/nes/consultant_agency/';
						
						$config['allowed_types'] = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						
						$config['file_name'] = 'award_'.$i.time();
						//$config['max_size']         = '5000';							 
						$award_upload_res  = $this->master_model->upload_file('award_upload', $award_file_arr, $config);
						if (isset($award_upload_res[0]) && !empty($award_upload_res[0])) {
							$award_doc = $award_upload_res[0][0]; 						
						} 
				// 		else {
				// 			$error = true;
				// 			$errors['dynamic_award'][] = $award_upload_res[1]; 
				// 			break;
				// 		} 	  
					 }else{
						
						if(isset($award_hidden_arr[$i]) && $award_hidden_arr[$i]['doc']){
							$award_doc = $award_hidden_arr[$i]['doc'];
						}
				 		else{
				 			if($award_title_arr[$i]['title']!=''){
				 			$error = true;
				 			$errors['dynamic_award'][] = "Please upload the document of ".$award_title_arr[$i]['title'];
				 			break;
				 			}
				 		} 
					 }
					 
					//$award_sub_arr['doc']  =(isset($award_upload_res[0]) && !empty($award_upload_res[0]))? $award_doc : '' ; 
					//$award_sub_arr['title']  = (isset($award_upload_res[0]) && !empty($award_upload_res[0]))? $award_title_arr[$i]['title'] : ''; 
					//$award_sub_arr['added_date'] = (isset($award_upload_res[0]) && !empty($award_upload_res[0]))? date('Y-m-d H:i:s') :'' ;
					//$award_sub_arr['added_by_id'] = (isset($award_upload_res[0]) && !empty($award_upload_res[0]))? $this->session->nes_login_id : '';
					//$award_sub_arr['is_active'] = (isset($award_upload_res[0]) && !empty($award_upload_res[0]))? 1 : '';  
					 
					 
					$award_sub_arr['doc']  =$award_doc; 
					$award_sub_arr['title']  = $award_title_arr[$i]['title']; 
					$award_sub_arr['added_date'] = date('Y-m-d H:i:s');
					$award_sub_arr['added_by_id'] = $this->session->nes_login_id;
					$award_sub_arr['is_active'] = 1;
					if($award_title_arr[$i]['title']!='')  
					array_push($award_insert_arr,$award_sub_arr);
				}
			//}
			
			//List of assignments
			 
			//if(!$error){
				$assign_year_arr = $this->input->post('assign_year');
				$assign_project_arr = $this->input->post('assign_project');
				$assign_duration_arr = $this->input->post('assign_duration');
				$assign_location_arr = $this->input->post('assign_location');
				$assign_client_arr = $this->input->post('assign_client');
				$assign_position_arr = $this->input->post('assign_position');
				$assign_activity_arr = $this->input->post('assign_activity');
				$assign_weightage_arr = $this->input->post('assign_weightage');
				
				$assign_work_order_arr = $this->input->post('work_order_hidden');
				$assign_certificate_arr = $this->input->post('comp_certificate_hidden');
				
				$assign_insert_arr = array();
				for($i = 0; $i < count($assign_year_arr); $i++){
					if(!$assign_year_arr[$i]['value'] || !$assign_project_arr[$i]['value'] || !$assign_duration_arr[$i]['value'] || !$assign_location_arr[$i]['value'] || !$assign_client_arr[$i]['value'] || !$assign_position_arr[$i]['value'] || !$assign_activity_arr[$i]['value'] || !$assign_weightage_arr[$i]['value']){
						$error = true;
						$errors['div-assignment'][] = "Please enter assignment details"; 
						break;
					}
					 $assign_sub_arr = array(); 
					 
					 //work order upload 
					 if($files['work_order_upload']['name'][$i]){
						 $work_order_file_arr =  array ('work_order_upload' => array('name' => $files['work_order_upload']['name'][$i],
																			'type' =>$files['work_order_upload']['type'][$i],
																			'tmp_name' =>$files['work_order_upload']['tmp_name'][$i],
																			'error' =>$files['work_order_upload']['error'][$i],
																			'size' => $files['work_order_upload']['size'][$i]));
						
						$config = array();
						$config['upload_path'] 	 = './assets/uploads/nes/consultant_agency/';
						
						$config['allowed_types'] = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						$config['file_name'] = 'wo_'.$i.time();
						//$config['max_size']         = '5000';							 
						$work_order_res  = $this->master_model->upload_file('work_order_upload', $work_order_file_arr, $config);
						
						if (isset($work_order_res[0]) && !empty($work_order_res[0])) {
							$work_order_doc = $work_order_res[0][0];  					
						} 
						else {
							$error = true;
							$errors['div-assignment'][] = $work_order_res[1]; 
							break;
						} 	  
					 }else{
						//if($record_id>0 && $record['assignments'][$i]){
						if(isset($assign_work_order_arr[$i]) && $assign_work_order_arr[$i]['doc']){
							$work_order_doc = $assign_work_order_arr[$i]['doc'];
						}
						
				// 		else{
				// 			$error = true;
				// 			$errors['div-assignment'][] = "Please upload copy of work order of ".$assign_project_arr[$i]['value'];
				// 			break;
				// 		} 
					 }
					 //comp_certificate_upload 
					 if($files['comp_certificate_upload']['name'][$i]){
						 $comp_certificate_arr =  array ('comp_certificate_upload' => array('name' => $files['comp_certificate_upload']['name'][$i],
																			'type' =>$files['comp_certificate_upload']['type'][$i],
																			'tmp_name' =>$files['comp_certificate_upload']['tmp_name'][$i],
																			'error' =>$files['comp_certificate_upload']['error'][$i],
																			'size' => $files['comp_certificate_upload']['size'][$i]));
						
						$config = array();
						$config['upload_path'] 	 = './assets/uploads/nes/consultant_agency/';
						
						$config['allowed_types'] = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						$config['file_name'] = 'cc_'.$i.time();
						//$config['max_size']         = '5000';							 
						$comp_certificate_res  = $this->master_model->upload_file('comp_certificate_upload', $comp_certificate_arr, $config);
						
						
						
						if (isset($comp_certificate_res[0]) && !empty($comp_certificate_res[0])) {
							$comp_certificate_doc = $comp_certificate_res[0][0];  				
						} else {
							$error = true;
							$errors['div-assignment'][] = $comp_certificate_res[1]; 
							break;
						} 	  
					 }else{
						//if($record_id>0 && $record['assignments'][$i]){
						if(isset($assign_certificate_arr[$i]) && $assign_certificate_arr[$i]['doc']){
							$comp_certificate_doc = $assign_certificate_arr[$i]['doc'];
						}
				// 		else{
				// 			$error = true;
				// 			$errors['div-assignment'][] = "Please upload the completion certificate of ".$assign_project_arr[$i]['value'];
				// 			break;
				// 		} 
					 }
					 
					 
					//if($work_order_doc && $comp_certificate_doc){							
							$assign_sub_arr['year']  = $assign_year_arr[$i]['value']; 
							$assign_sub_arr['assignment']  = $assign_project_arr[$i]['value']; 
							$assign_sub_arr['duration']  = $assign_duration_arr[$i]['value']; 
							$assign_sub_arr['location']  = $assign_location_arr[$i]['value']; 
							$assign_sub_arr['client']  = $assign_client_arr[$i]['value']; 
							$assign_sub_arr['position']  = $assign_position_arr[$i]['value']; 
							$assign_sub_arr['activity']  = $assign_activity_arr[$i]['value']; 
							$assign_sub_arr['weigtage']  = $assign_weightage_arr[$i]['value'];
							//$assign_sub_arr['work_order_doc']  = (isset($assign_work_order_arr[$i]) && $assign_work_order_arr[$i]['doc']) ? $work_order_doc : '';
							//$assign_sub_arr['certificate_doc']  = (isset($assign_certificate_arr[$i]) && $assign_certificate_arr[$i]['doc']) ? $comp_certificate_doc :'';
							$assign_sub_arr['work_order_doc']  = $work_order_doc;
							$assign_sub_arr['certificate_doc']  = $comp_certificate_doc; 
							$assign_sub_arr['added_date'] = date('Y-m-d H:i:s');
							$assign_sub_arr['added_by_id'] = $this->session->nes_login_id;
							$assign_sub_arr['is_active'] = 1;  
							array_push($assign_insert_arr,$assign_sub_arr);
					//	}
				}
			//}
			//echo '<pre>';
			//print_r($assign_insert_arr);
			//echo '</pre>'; 
			//exit;
			
			// List of educational qulaification
			 //if(!$error){
				$qn_name_arr = $this->input->post('qn_name');
				$qn_age_arr = $this->input->post('qn_age');
				$qn_degree_arr = $this->input->post('qn_degree');
				$qn_institute_arr = $this->input->post('qn_institute');
				$qn_sector_arr = $this->input->post('qn_sector');
				$qn_year_arr = $this->input->post('qn_year');
				
				$qn_cv_arr = $this->input->post('cv_hidden');
				$qn_degree_doc_arr = $this->input->post('degree_hidden');
				$qn_exp_doc_arr = $this->input->post('exp_cert_hidden');
				 
				// atleast 2 records
				if(count($qn_name_arr)<2){
					$error = true;
					$errors['div-qn'][] = "Please enter the details of at least 2 Key persons / sector";  
				}
				
				$qn_insert_arr = array();
				for($i = 0; $i < count($qn_name_arr); $i++){
					if(!$qn_name_arr[$i]['value'] || !$qn_age_arr[$i]['value'] || !$qn_degree_arr[$i]['value'] || !$qn_institute_arr[$i]['value'] || !$qn_sector_arr[$i]['value'] || !$qn_year_arr[$i]['value']){
						$error = true;
						$errors['div-qn'][] = "Please enter educational qualification details"; 
						break;
					}
					 $qn_sub_arr = array(); 
					 
					 //cv_upload
					 if($files['cv_upload']['name'][$i]){
						 $cv_file_arr =  array ('cv_upload' => array('name' => $files['cv_upload']['name'][$i],
																			'type' =>$files['cv_upload']['type'][$i],
																			'tmp_name' =>$files['cv_upload']['tmp_name'][$i],
																			'error' =>$files['cv_upload']['error'][$i],
																			'size' => $files['cv_upload']['size'][$i]));
						
						$config = array();
						$config['upload_path'] 	 = './assets/uploads/nes/consultant_agency/';
						
						$config['allowed_types'] = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						$config['file_name'] = 'cv_'.$i.time();
						//$config['max_size']         = '5000';							 
						$cv_res  = $this->master_model->upload_file('cv_upload', $cv_file_arr, $config);
						
						if (isset($cv_res[0]) && !empty($cv_res[0])) {
							$cv_doc = $cv_res[0][0];  					
						} else {
							$error = true;
							$errors['div-qn'][] = $cv_res[1]; 
							break;
						} 	  
					 }else{
						//if($record_id>0 && $record['qualification'][$i]){
						if(isset($qn_cv_arr[$i]) && $qn_cv_arr[$i]['doc']){
							$cv_doc = $qn_cv_arr[$i]['doc'];
						}else{
							$error = true;
							$errors['div-qn'][] = "Please upload the cv document of ".$qn_name_arr[$i]['value'];
							break;
						} 
					 }
					 //degree_upload
					 if($files['degree_upload']['name'][$i]){
						 $degree_arr =  array ('degree_upload' => array('name' => $files['degree_upload']['name'][$i],
																			'type' =>$files['degree_upload']['type'][$i],
																			'tmp_name' =>$files['degree_upload']['tmp_name'][$i],
																			'error' =>$files['degree_upload']['error'][$i],
																			'size' => $files['degree_upload']['size'][$i]));
						
						$config = array();
						$config['upload_path'] 	 = './assets/uploads/nes/consultant_agency/';
						
						$config['allowed_types'] = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx'; 
						$config['file_name'] = 'degree_'.$i.time();
						//$config['max_size']         = '5000';							 
						$degree_upload_res  = $this->master_model->upload_file('degree_upload', $degree_arr, $config);
						
						if (isset($degree_upload_res[0]) && !empty($degree_upload_res[0])) {
							$degree_doc = $degree_upload_res[0][0];   				
						} else {
							$error = true;
							$errors['div-qn'][] = $degree_upload_res[1]; 
							break;
						} 	  
					 }else{
						//if($record_id>0 && $record['qualification'][$i]){
						if(isset($qn_degree_doc_arr[$i]) && $qn_degree_doc_arr[$i]['doc']){
							$degree_doc = $qn_degree_doc_arr[$i]['doc'];
						}
				// 		else{
				// 			$error = true;
				// 			$errors['div-qn'][] = "Please upload the degree document of ". $qn_name_arr[$i]['value'];
				// 			break;
				// 		} 
					 }
					  //exp_cert_upload
					 if($files['exp_cert_upload']['name'][$i]){
						 $exp_cert_file_arr =  array ('exp_cert_upload' => array('name' => $files['exp_cert_upload']['name'][$i],
																			'type' =>$files['exp_cert_upload']['type'][$i],
																			'tmp_name' =>$files['exp_cert_upload']['tmp_name'][$i],
																			'error' =>$files['exp_cert_upload']['error'][$i],
																			'size' => $files['exp_cert_upload']['size'][$i]));
						
						$config = array();
						$config['upload_path'] 	 = './assets/uploads/nes/consultant_agency/';
						
						$config['allowed_types'] = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						$config['file_name'] = 'exp_cert_'.$i.time();
						//$config['max_size']         = '5000';							 
						$exp_cert_res  = $this->master_model->upload_file('exp_cert_upload', $exp_cert_file_arr, $config);
						
						if (isset($exp_cert_res[0]) && !empty($exp_cert_res[0])) {
							$exp_doc = $exp_cert_res[0][0];    				
						} else {
							$error = true;
							$errors['div-qn'][] = $exp_cert_res[1]; 
							break;
						} 	  
					 }else{
						//if($record_id>0 && $record['qualification'][$i]){
						if(isset($qn_exp_doc_arr[$i]) && $qn_exp_doc_arr[$i]['doc']){
							$exp_doc = $qn_exp_doc_arr[$i]['doc'];
						}
				// 		else{
				// 			$error = true;
				// 			$errors['div-qn'][] = "Please upload the experience document of ".$qn_name_arr[$i]['value'];
				// 			break;
				// 		} 
					 }

					//if($cv_doc && $degree_doc && $exp_doc){							
							$qn_sub_arr['name']  = $qn_name_arr[$i]['value']; 
							$qn_sub_arr['age']  = $qn_age_arr[$i]['value']; 
							$qn_sub_arr['degree']  = $qn_degree_arr[$i]['value']; 
							$qn_sub_arr['institute']  = $qn_institute_arr[$i]['value']; 
							$qn_sub_arr['sector']  = $qn_sector_arr[$i]['value']; 
							$qn_sub_arr['year']  = $qn_year_arr[$i]['value']; 
							$qn_sub_arr['cv']  = $cv_doc;
							//$qn_sub_arr['degree_doc']  = (isset($qn_degree_doc_arr[$i]) && $qn_degree_doc_arr[$i]['doc']) ? $degree_doc : ''; 
							//$qn_sub_arr['exp_doc']  =(isset($qn_exp_doc_arr[$i]) && $qn_exp_doc_arr[$i]['doc']) ? $exp_doc :'';
							$qn_sub_arr['degree_doc']  = $degree_doc; 
							$qn_sub_arr['exp_doc']  =$exp_doc;
							$qn_sub_arr['added_date'] = date('Y-m-d H:i:s');
							$qn_sub_arr['added_by_id'] = $this->session->nes_login_id;
							$qn_sub_arr['is_active'] = 1;  
							array_push($qn_insert_arr,$qn_sub_arr);
					//	}
				}
			//}
			
			$datanew['record'] = $this->master_model->getRecord("nes_basic_details", array('nes_login_id'=>$this->session->nes_login_id,'is_deleted'=>0)); 
			if(!$error){
			    $total_manpower = !empty($_POST['total_manpower'])?$_POST['total_manpower']:array();
                $basic_details_id = $datanew['record']['id'];
        
                if(!empty($total_manpower))
                {
                   
                    for($i=0;$i<count($_POST['total_manpower']);$i++){
                      
                        $inserted_multiple = array(
                            'basic_details_id'   => $basic_details_id,
                            'total_manpower' =>  $this->input->post('total_manpower['.$i.']'),
                            'specialist_manpower'     => $this->input->post('specialist_manpower['.$i.']'),
                            'presence'    => $this->input->post('presence['.$i.']'),
                            'added_date' => date('Y-m-d H:i:s'),
        					'added_by_id' => $this->session->nes_login_id
                        );
                        $this->master_model->insertRecord("nabcons_nes_bd_manpower_details",$inserted_multiple);
        
                    }
                }
			}
			
			
			if(!$error){
			    $assignment_name = !empty($_POST['assignment_name'])?$_POST['assignment_name']:array();
                $basic_details_id = $datanew['record']['id'];
        
                if(!empty($assignment_name) && $post['prev_work'] == "yes")
                {
                   
                    for($i=0;$i<count($_POST['assignment_name']);$i++){
                        
                        $empanelled_desc='';
            			if($this->input->post('empanelled['.$i.']')=='yes'){	
            				$empanelled_desc = $this->input->post('empanelled_desc['.$i.']');
            			}
                        if(!empty($this->input->post('assignment_name['.$i.']'))){
                            $inserted_multiple = array(
                                'basic_details_id'   => $basic_details_id,
                                'assignment_name' =>  $this->input->post('assignment_name['.$i.']'),
                                'consultancy_fees'     => $this->input->post('consultancy_fees['.$i.']'),
                                'survey_sample'    => $this->input->post('survey_sample['.$i.']'),
                                'assignment_year'    => $this->input->post('assignment_year['.$i.']'),
                                'survey_location'    => $this->input->post('survey_location['.$i.']'),
                                'empanelled'    => $this->input->post('empanelled['.$i.']'),
                                'empanelled_desc'    => $empanelled_desc,
                                'added_date' => date('Y-m-d H:i:s'),
            					'added_by_id' => $this->session->nes_login_id
                            );
                            $this->master_model->insertRecord("nabcons_nes_bd_name_of_assignment_details",$inserted_multiple);
                        }
        
                    }
                }
                else if($post['prev_work'] == "no")
                {
                    $res = $this->master_model->deleteRecord('nabcons_nes_bd_name_of_assignment_details','added_by_id',$this->session->nes_login_id);
                }
			}
			 
			
			if($this->session->userdata('nes_record_id')){
				$record_id = $this->session->userdata('nes_record_id');		
			}else{
				$nes_login_id = $this->session->nes_login_id;
				$record = $this->master_model->getRecordByFieldValue('nes_basic_details','nes_login_id',$nes_login_id);
				if($record && $record['id']>0){
					$record_id = $record['id'];
				}else{
					$error == true;
				}
			} 
			
			$empanelled_desc='';
			if($post['empanelled_1']=='yes'){	
					if(!isset($post['empanelled_desc_1']) or $post['empanelled_desc_1']=='')
					{
						$error = true;
						$errors['div-empanelled_desc'] = "Please enter description"; 
					}
					else
					{
					    $empanelled_desc = $post['empanelled_desc_1'];
					}
				}
			 		
			if($error == false && $record_id>0 && $action != "validate"){
				$this->db->trans_begin(); 
				$update_array = array(  
							'total_manpower' => '',//$post['total_manpower'],
							'specialist_manpower' =>'', //$post['specialist_manpower'],
							'presence' => '',//$post['presence'],
							'preferred_region' => $post['preferred_region'],
							'empanelled'=> $post['empanelled_1'], 
							'empanelled_desc'=> $empanelled_desc, 
							'employment_from' => date('Y-m-d',strtotime($post['employment_from'])),
							'employment_to' => date('Y-m-d',strtotime($post['employment_to'])),
							'position' => $post['position'],
							'organization' => $post['organization'],
							'previous_work_doc' => ($post['prev_work'] == "yes")?$previous_work_doc:NULL,
							//'assignment_name' => ($post['prev_work'] == "yes")?$post['assignment_name']:NULL,
							//'Consultancy_fees' => ($post['prev_work'] == "yes")?$post['consultancy_fees']:NULL,
							//'survey_sample' => ($post['prev_work'] == "yes")?$post['survey_sample']:NULL,
							//'assignment_year' => ($post['prev_work'] == "yes")?$post['assignment_year']:NULL,
							//'survey_location' => ($post['prev_work'] == "yes")?$post['survey_location']:NULL,
							'updated_date' => date('Y-m-d H:i:s'),
							'updated_by_id' => $this->session->nes_login_id
							);
					//print_r($update_array);exit;

					if($action == "" or $action == NULL) $update_array['final_submit'] = '1';	
					 
					$update = $this->master_model->updateRecord('nes_basic_details',$update_array,array('id' => $record_id));
					if($update){
						if(!empty($assign_insert_arr)){
							//find if any record already exist for this record_id
							$assn_ids = $this->master_model->getRecords("nes_bd_assignments", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('id')); 
							// soft delete all existing records for this id
							if($assn_ids){ 
								$assn_id = implode(',',array_column($assn_ids,'id')); 
								$this->master_model->updateRecord('nes_bd_assignments',array('is_deleted'=>1,'deleted_date'=>date('Y-m-d H:i:s'),'deleted_by_id'=>$this->session->nes_login_id),'id in ('.$assn_id.')');							 
							}
							// insert all submitted
							foreach($assign_insert_arr as $k => $v){
								$assign_insert_arr[$k]['basic_details_id'] = $record_id;
							}
							$this->master_model->insertBatch('nes_bd_assignments', $assign_insert_arr); 
						}
						if(!empty($qn_insert_arr)){
							//find if any record already exist for this record_id
							$qn_ids = $this->master_model->getRecords("nes_bd_qualification", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('id')); 
							// soft delete all existing records for this id
							if($qn_ids){ 
								$qn_id = implode(',',array_column($qn_ids,'id')); 
								$this->master_model->updateRecord('nes_bd_qualification',array('is_deleted'=>1,'deleted_date'=>date('Y-m-d H:i:s'),'deleted_by_id'=>$this->session->nes_login_id),'id in ('.$qn_id.')');							 
							}
							// insert all submitted

							foreach($qn_insert_arr as $k => $v){
								$qn_insert_arr[$k]['basic_details_id'] = $record_id;
							}
							$this->master_model->insertBatch('nes_bd_qualification', $qn_insert_arr); 
						}
						
						if(!empty($award_insert_arr)){
							//find if any record already exist for this record_id
							$awd_ids = $this->master_model->getRecords("nes_bd_awards", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('id')); 
							// soft delete all existing records for this id
							if($awd_ids){ 
								$awd_id = implode(',',array_column($awd_ids,'id')); 
								$this->master_model->updateRecord('nes_bd_awards',array('is_deleted'=>1,'deleted_date'=>date('Y-m-d H:i:s'),'deleted_by_id'=>$this->session->nes_login_id),'id in ('.$awd_id.')');							 
							}
							// insert all submitted
							foreach($award_insert_arr as $k => $v){
								$award_insert_arr[$k]['basic_details_id'] = $record_id;
							}
							$this->master_model->insertBatch('nes_bd_awards', $award_insert_arr); 
						}
						//send email
						if($action == "" or $action == NULL) 
						$this->send_email_on_submit();
					}
					 
				if ($this->db->trans_status() === FALSE || $error){
					$this->db->trans_rollback();
					$error = true;
				 }else{
						$this->db->trans_commit();
						$status = "success";
						//send mail
						if(isset($record) && $record['total_manpower'] == NULL){
							$first_submit = 1;
						}
						if(isset($first_submit) && $first_submit == 1){ 
							//send_registration_mail($record_id, 1);
						}
						
				}
			} 
		}else{	
			$error = "true"; 
			$message = "Please enter correct details!"; 
			
// 			$errors['div-project'][] =  form_error('assignment_name');
// 			$errors['div-project'][] =  form_error('consultancy_fees');
// 			$errors['div-project'][] =  form_error('survey_sample');
// 			$errors['div-project'][] =  form_error('assignment_year');
// 			$errors['div-project'][] =  form_error('survey_location');
			$errors['div-from'][] =  form_error('employment_from');
			$errors['div-to'][] =  form_error('employment_to');
			$errors['div-pos'][] =  form_error('position');
			$errors['div-org'][] =  form_error('organization');
			$errors['div-region'][] =  form_error('preferred_region');
// 			$errors['div-manpower'][] =  form_error('total_manpower');
// 			$errors['div-manpower'][] =  form_error('specialist_manpower');
// 			$errors['div-manpower'][] =  form_error('presence');
			$errors['div-prev-work'][] =  form_error('prev_work');
			$errors['div-prev-doc'][] =  form_error('prev_work_doc');
			
			if(isset($_POST['total_manpower']))
			{
    		/*for($i=0;$i<count($_POST['total_manpower']);$i++){
    		    $errors['div-manpower'][] = "Enter all manpower details.";
    		    //$errors['div-manpower'][] = "Enter specialist manpower";
    		    //$errors['div-manpower'][] = "Enter presence manpower";
       
    		}*/
    		for($i=0;$i<count($_POST['total_manpower']);$i++){
    		    
    		    if($this->input->post('total_manpower['.$i.']')=='' or $this->input->post('specialist_manpower['.$i.']')=='' or $this->input->post('presence['.$i.']')=='')
    		    {
    		        $errors['div-manpower'][] = "Enter all manpower details.";
    		        break;
    		    }
    		    //$errors['div-manpower'][] =  form_error('total_manpower['.$i.']');
    		    //$errors['div-manpower'][] =  form_error('specialist_manpower['.$i.']');
    		    //$errors['div-manpower'][] =  form_error('presence['.$i.']');
    		}
			}
    		if(isset($_POST['assignment_name']))
			{
    		for($i=0;$i<count($_POST['assignment_name']);$i++){
                //$errors['div-project'][] = "Enter all project details";
                //$errors['div-project'][] = "Enter consultancy fees";
                //$errors['div-project'][] = "Enter survey sample";
                //$errors['div-project'][] = "Enter assignment year";
                //$errors['div-project'][] = "Enter survey location";
                if($this->input->post('assignment_name['.$i.']')=='' or $this->input->post('consultancy_fees['.$i.']')=='' or $this->input->post('survey_sample['.$i.']')==''
                or $this->input->post('assignment_year['.$i.']')=='' or $this->input->post('survey_location['.$i.']')=='')
    		    {
    		        $errors['div-project'][] = "Enter all project details.";
    		        break;
    		    }
                

    		}
			}
			$errors['div-empanelled'][] =  form_error('empanelled_1');//"Select empanelled";
			$errors['div-empanelled_desc'][] =  form_error('empanelled_desc_1');//"Select empanelled descrption";
			
			
			
		}
		
		if($error){			 
			$message = (!$message)?"Please enter correct details!":$message; 
			$status = "error";			 
		}else{
			$status = "success";
			$pdflikn = '<a class="btn btn-info btn-sm" target="_blank" download href="'.base_url().'nes_empanelment_type/consultant_agency_generate_pdf/'.$record_id.'" >Download PDF</a>';
			$message = "Manpower Details Submitted Successfully!  <br><br>".$pdflikn."<br><br>";
			if($action && $action == 'validate'){
				$message = "Validation successful!";
			}
			if($action && $action == 'draft'){
				$message = "Manpower Details Save & Draft Successfully!";
			}
		}
		
		$json = array(
                'status' => $status,
                'message' => $message,
				'errors' => $errors
            );
		$this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($json));
	}
	
	public function consultant_individual()
	{	 
		if(has_form_access(2) === false){
			redirect('nes_empanelment/profile');
		} 
		
		$this->vertical_validation();
		
		$data['record'] = array();
		$data['record'] = $this->master_model->getRecord("nes_basic_details", array('nes_login_id'=>$this->session->nes_login_id,'is_deleted'=>0)); 
		if($data['record']&& $data['record']['id']){
			//$data['record']['language'] = $this->master_model->getRecords("nes_bd_language", array('basic_details_id'=>$data['record']['id'],'is_deleted'=>0),array('title')); 
			$data['record']['user_info'] = array(); 
			$data['record']['lang_data'] = $this->master_model->getRecords("nabcons_nes_user_fluency_languages",array('userid'=>$this->session->nes_login_id)); 
			//$data['record']['education'] = $this->master_model->getRecords("nes_bd_education", array('basic_details_id'=>$data['record']['id'],'is_deleted'=>0),array('title')); 
			$data['record']['educ_data'] = $this->master_model->getRecords("nabcons_nes_user_educational_details",array('userid'=>$this->session->nes_login_id)); 
			$data['record']['computer_proficiency'] = $this->master_model->getRecords("nes_bd_computer_proficiency", array('basic_details_id'=>$data['record']['id'],'is_deleted'=>0),array('title','doc')); 
			$data['record']['awards'] = $this->master_model->getRecords("nes_bd_awards", array('basic_details_id'=>$data['record']['id'],'is_deleted'=>0),array('title','doc')); 
			$data['record']['past_experience'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$data['record']['id'],'is_deleted'=>0),array('title','doc','from_date','to_date','designation'));
			$data['record']['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$data['record']['id'],'is_deleted'=>0),array('title','doc')); 
			
			if($data['record']['sector']!=NULL){
				$data['record']['sector'] = explode(',',$data['record']['sector']);
			}
		}else{
			
			$login_data = $this->master_model->getRecord("nes_register", array('id'=>$this->session->nes_login_id,'is_deleted'=>0),array('name','email')); 
			$data['record']['name'] = $login_data['name'];
			$data['record']['email'] = $login_data['email'];
			$data['record']['lang_data'] = $this->master_model->getRecords("nabcons_nes_user_fluency_languages",array('userid'=>$this->session->nes_login_id));
			$data['record']['educ_data'] = $this->master_model->getRecords("nabcons_nes_user_educational_details",array('userid'=>$this->session->nes_login_id)); 
			 
		}
		 
		$data['sectors'] = $this->master_model->getRecords("nes_sector_master",array('is_deleted'=>0,'is_active'=>1));
		$data['state'] = $this->master_model->getRecords("states",array('country_id'=>'101'));
		$data['area_expertise'] = $this->master_model->getRecords("nes_area_expertise_master",array('is_deleted'=>0,'is_active'=>1));
		$data['middle_content'] = 'empanelment_type/consultant_individual';
		$this->load->view('front/common_view',$data);	
	}
	
	//check gst no
	function gst_valid($gst)
	{
	    //$gst="11ABCD2222E1EF";
	    if($gst=='')
        {
            $this->form_validation->set_message('gst_valid', 'Please enter GST number.');
	   		return false;
        }
        if (!preg_match("/^([0-9]){2}([A-Za-z]){5}([0-9]){4}([A-Za-z]){1}([0-9]{1})([A-Za-z]){2}?$/", $gst)) { //GSTN validation
            
            $this->form_validation->set_message('gst_valid', 'Please enter valid GST number.');
    	   	return false;
        }
	}
	
	// Check date format, if input date is valid return TRUE else returned FALSE.
        function checkDateFormat($date) 
        {
            if($date=='')
            {
                $this->form_validation->set_message('checkDateFormat', 'Please select date.');
    	   		return false;
            }
            $date = date('Y-m-d',strtotime($date));
            if ($date >= date('Y-m-d'))
            {
                $this->form_validation->set_message('checkDateFormat', 'Please select valid date.');
    	   		return false;
        
            } 
        }

	
		public function save_consultant_individual($action = NULL)
	{

		$error = false; 
		$errors = array();
	 	$message = "";
		$first_submit = 0;
		
		$this->vertical_validation();
		
		$post = $this->input->post();   
		$this->form_validation->set_rules('name', 'Name', 'trim|required');
		$this->form_validation->set_rules('dob', 'Date of birth', 'callback_checkDateFormat');
		$this->form_validation->set_rules('gender', 'Gender', 'required');
		$this->form_validation->set_rules('email', 'Email id', 'trim|required|valid_email');
		$this->form_validation->set_rules('contact', 'Contact details', 'trim|required|regex_match[/^[1-9]{1}[0-9]+/]');
		$this->form_validation->set_rules('state', 'State', 'required');
		$this->form_validation->set_rules('category', 'category', 'required');
		$this->form_validation->set_rules('pincode', 'Pincode', 'trim|required|numeric|min_length[6]|max_length[6]');
		$this->form_validation->set_rules('experience', 'Total Number of Experience', 'trim|required|numeric');
		$this->form_validation->set_rules('have_membership', 'Do you have membership in any Institution', 'required');
		if($post && isset($post['have_membership']) && $post['have_membership'] == "yes")
		{
		    $this->form_validation->set_rules('membership_details', 'Membership Details', 'required');
		}
		$this->form_validation->set_rules('have_past_exp_research', 'Do you have past experience in research', 'required');
		if($post && isset($post['have_past_exp_research']) && $post['have_past_exp_research'] == "yes")
		{
		    $this->form_validation->set_rules('past_research_exp_detail', 'Experience in Research Detail', 'required');
		}
		$this->form_validation->set_rules('have_past_exp_consultancy', 'Do you have past experience in consultant', 'required');
		if($post && isset($post['have_past_exp_consultancy']) && $post['have_past_exp_consultancy'] == "yes")
		{
		    $this->form_validation->set_rules('pastexp_in_consultancy_detail', 'Experience in Consultancy Detail', 'required');
		}
		$this->form_validation->set_rules('address', 'Address', 'required');
		$this->form_validation->set_rules('pan_card_no', 'Pan card number', 'callback_is_pancard_valid|required'); 
		
		//$this->form_validation->set_rules('aadhar_card_no', 'Aadhar card number', 'callback_is_aadhar_valid|required');
		$this->form_validation->set_rules('gst', 'GST', 'required');
		if($post && isset($post['gst']) && $post['gst'] == "yes"){
			//$this->form_validation->set_rules('gst_no', 'GST number', 'required');
			$this->form_validation->set_rules('gst_no', 'GST number', 'callback_gst_valid');
			$this->form_validation->set_rules('hsn_sac', 'HSN/SAC', 'required');
		}
		$this->form_validation->set_rules('msme', 'MSME', 'required');
		if($post && isset($post['msme']) && $post['msme'] == "yes"){
			$this->form_validation->set_rules('msme_no', 'MSME number', 'required');
		}
		$this->form_validation->set_rules('dipa', 'DIPA', 'required');
		if($post && isset($post['dipa']) && $post['dipa'] == "yes"){
			$this->form_validation->set_rules('dipa_no', 'DIPA', 'required');
		}
		$this->form_validation->set_rules('bank_account', 'Bank account', 'required');
		if($post && isset($post['bank_account']) && $post['bank_account'] == "yes"){
			$this->form_validation->set_rules('bank_account_no', 'Bank account number', 'required');
			$this->form_validation->set_rules('ifsc_code', 'IFSC code', 'required');
		}
		$this->form_validation->set_rules('coresector', 'Core Sector', 'required');
		$this->form_validation->set_rules('sector[]', 'Sector', 'required');
		$this->form_validation->set_rules('expert_area[]', 'Area of expertise', 'required');
		$this->form_validation->set_rules('reference', 'Reference', 'required');
		
		
		if($this->form_validation->run()){ 
		// check if record already exists for this login 
			$record_id = 0;
			$nes_login_id = $this->session->nes_login_id;
			$record = $this->master_model->getRecordByFieldValue('nes_basic_details','nes_login_id',$nes_login_id);
			if($record && $record['id']>0){ 
				$record_id = $record['id']; 		 
				  
				//$record['computer_proficiency'] = $this->master_model->getRecords("nes_bd_computer_proficiency", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('title','doc')); 
				//$record['awards'] = $this->master_model->getRecords("nes_bd_awards", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('title','doc')); 
				//$record['past_experience'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('title','doc'));
				//$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('title','doc')); 			
			 
			}  
			
			$files = $_FILES;
			
			//PAN card
			//if(!$error){
				$pan_card_doc = NULL; 	
				if ($files && $files['pan_card_upload']['name']) {// if file exists 				 
					$config['file_name']     = 'pan_' . time();
					$config['upload_path']      = './assets/uploads/nes/consultant_individual/';
					$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
					//$config['max_size']         = '5000';							 
					$pan_upload_res  = $this->master_model->upload_file('pan_card_upload', $files, $config);
						 
					if (isset($pan_upload_res[0]) && !empty($pan_upload_res[0])) {
						$pan_card_doc = $pan_upload_res[0][0];  
					} else {
						$error = true;
						$errors['div-pan-card-upload'] = $pan_upload_res[1]; 
					} 
				}else{
					if($record_id>0){
						$pan_card_doc = $record['pan_card_doc'];
					}else{
						$error = true;
						$errors['div-pan-card-upload'] = "Please upload the document"; 
					}
					
				}
			//}
			
			//Aadhar Card
			//if(!$error){
				$aadhar_card_doc = NULL; 	
				if ($files && $files['aadhar_card_upload']['name']) {// if file exists 				 
					$config['file_name']     = 'aadhar_' . time();
					$config['upload_path']      = './assets/uploads/nes/consultant_individual/';
					$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
					//$config['max_size']         = '5000';							 
					$aadhar_upload_res  = $this->master_model->upload_file('aadhar_card_upload', $files, $config);
						 
					if (isset($aadhar_upload_res[0]) && !empty($aadhar_upload_res[0])) {
						$aadhar_card_doc = $aadhar_upload_res[0][0];  
					} else {
						$error = true;
						$errors['div-aadhar-card-upload'] = $aadhar_upload_res[1]; 
					} 
				}else{
					if($record_id>0){
						$aadhar_card_doc = $record['aadhar_card_doc'];
					}else{
						$error = true;
						$errors['div-aadhar-card-upload'] = "Please upload the document"; 
					}
					
				}
			//}
			
			//GST
			//if(!$error){
				$gst_doc = NULL; 	
				if($post['gst'] == "yes"){
					if ($files && $files['gst_upload']['name']) {// if file exists 				 
						$config['file_name']     = 'gst_' . time();
						$config['upload_path']      = './assets/uploads/nes/consultant_individual/';
						$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						//$config['max_size']         = '5000';							 
						$gst_upload_res  = $this->master_model->upload_file('gst_upload', $files, $config);
							 
						if (isset($gst_upload_res[0]) && !empty($gst_upload_res[0])) {
							$gst_doc = $gst_upload_res[0][0];  
						} else {
							$error = true;
							$errors['div-gst-upload'] = $gst_upload_res[1]; 
						} 
					}else{
						if($record_id>0 && $record['gst_doc'] != NULL){
							$gst_doc = $record['gst_doc'];
						}else{
							$error = true;
							$errors['div-gst-upload'] = "Please upload the document"; 
						}					
					}
				}
			//}
			
			//MSME
			//if(!$error){
				$msme_doc = NULL; 	
				if($post['msme'] == "yes"){
					if ($files && $files['msme_upload']['name']) {// if file exists 				 
						$config['file_name']     = 'msme_' . time();
						$config['upload_path']      = './assets/uploads/nes/consultant_individual/';
						$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						//$config['max_size']         = '5000';							 
						$msme_upload_res  = $this->master_model->upload_file('msme_upload', $files, $config);
							 
						if (isset($msme_upload_res[0]) && !empty($msme_upload_res[0])) {
							$msme_doc = $msme_upload_res[0][0];  
						} else {
							$error = true;
							$errors['div-msme-upload'] = $msme_upload_res[1]; 
						} 
					}else{
						if($record_id>0 && $record['msme_doc'] != NULL){
							$msme_doc = $record['msme_doc'];
						}else{
							$error = true;
							$errors['div-msme-upload'] = "Please upload the document"; 
						}
					}
				}
			//}
			
			//DIPA
			//if(!$error){
				$dipa_doc = NULL; 	
				if($post['dipa'] == "yes"){
					if ($files && $files['dipa_upload']['name']) {// if file exists 				 
						$config['file_name']     = 'dipa_' . time();
						$config['upload_path']      = './assets/uploads/nes/consultant_individual/';
						$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						//$config['max_size']         = '5000';							 
						$dipa_upload_res  = $this->master_model->upload_file('dipa_upload', $files, $config);
							 
						if (isset($dipa_upload_res[0]) && !empty($dipa_upload_res[0])) {
							$dipa_doc = $dipa_upload_res[0][0];  
						} else {
							$error = true;
							$errors['div-dipa-upload'] = $dipa_upload_res[1]; 
						} 
					}else{
						if($record_id>0 && $record['dipa_doc'] != NULL){
							$dipa_doc = $record['dipa_doc'];
						}else{
							$error = true;
							$errors['div-dipa-upload'] = "Please upload the document";  
						}
						
					}
				}
			//}
			
			//Bank Account
			//if(!$error){
				$bank_doc = NULL; 	
				if($post['bank_account'] == "yes"){
					if ($files && $files['bank_upload']['name']) {// if file exists 				 
						$config['file_name']     = 'bank_' . time();
						$config['upload_path']      = './assets/uploads/nes/consultant_individual/';
						$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						//$config['max_size']         = '5000';							 
						$bank_upload_res  = $this->master_model->upload_file('bank_upload', $files, $config);
							 
						if (isset($bank_upload_res[0]) && !empty($bank_upload_res[0])) {
							$bank_doc = $bank_upload_res[0][0];  
						} else {
							$error = true;
							$errors['div-bank-upload'] = $bank_upload_res[1]; 
						} 
					}else{					
						if($record_id>0 && $record['bank_doc'] != NULL){
							$bank_doc = $record['bank_doc'];
						}else{
							$error = true;
							$errors['div-bank-upload'] = "Please upload the document";
						} 
					}
				}
			//}
			
			//CV
			//if(!$error){
				$cv = NULL; 	
				if ($files && $files['cv']['name']) {// if file exists 				 
					$config['file_name']     = 'cv_' . time();
					$config['upload_path']      = './assets/uploads/nes/consultant_individual/';
					$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
					//$config['max_size']         = '5000';							 
					$cv_upload_res  = $this->master_model->upload_file('cv', $files, $config);
						 
					if (isset($cv_upload_res[0]) && !empty($cv_upload_res[0])) {
						$cv = $cv_upload_res[0][0];  
					} else {
						$error = true;
						$errors['div-cv'] = $cv_upload_res[1]; 
					} 
				}else{ 
					if($record_id>0){
						$cv = $record['cv'];
					}else{
						$error = true;
						$errors['div-cv'] = "Please upload the document"; 
					} 
				}
			//}
			
			
			// Computer Proficiency
			//if(!$error){
				$com_pro_title_arr = $this->input->post('com_pro_title'); 
				$com_pro_hidden_arr = $this->input->post('com_pro_hidden');
				
				$com_pro_insert_arr = array();
				for($i = 0; $i < count($com_pro_title_arr); $i++){
					if(!$com_pro_title_arr[$i]['title']){
						$error = true;
						$errors['dynamic_com_pro'] = "Please enter the details"; 
						break;
					}
					 $com_pro_sub_arr = array(); 
					 if($files['com_pro_upload']['name'][$i]){
						 $com_pro_file_arr =  array ('com_pro_upload' => array('name' => $files['com_pro_upload']['name'][$i],
																			'type' =>$files['com_pro_upload']['type'][$i],
																			'tmp_name' =>$files['com_pro_upload']['tmp_name'][$i],
																			'error' =>$files['com_pro_upload']['error'][$i],
																			'size' => $files['com_pro_upload']['size'][$i]));
						
						$config = array();
						$config['upload_path'] 	 = './assets/uploads/nes/consultant_individual/';
						
						$config['allowed_types'] = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						
						$config['file_name'] = 'cp_'.$i.time();
						//$config['max_size']         = '5000';							 
						$com_pro_upload_res  = $this->master_model->upload_file('com_pro_upload', $com_pro_file_arr, $config);
						if (isset($com_pro_upload_res[0]) && !empty($com_pro_upload_res[0])) {
							$com_pro_doc = $com_pro_upload_res[0][0]; 						
						} else {
							$error = true;
							$errors['dynamic_com_pro'] = $com_pro_upload_res[1]; 
							break;
						} 	  
					 }else{
						//if($record_id>0 && $record['computer_proficiency'][$i]){
						if(isset($com_pro_hidden_arr[$i]) && $com_pro_hidden_arr[$i]['doc']){
							$com_pro_doc = $com_pro_hidden_arr[$i]['doc'];
						}else{
							$error = true;
							$errors['dynamic_com_pro'] = 	"Please upload the document of ".$com_pro_title_arr[$i]['title'];
							break;
						} 
					 }
					$com_pro_sub_arr['doc']  = $com_pro_doc; 
					$com_pro_sub_arr['title']  = $com_pro_title_arr[$i]['title']; 
					$com_pro_sub_arr['added_date'] = date('Y-m-d H:i:s');
					$com_pro_sub_arr['added_by_id'] = $this->session->nes_login_id;
					$com_pro_sub_arr['is_active'] = 1;  
					array_push($com_pro_insert_arr,$com_pro_sub_arr);
				}
			//}
			 
				
			// Awards & publication
			//if(!$error){
				$award_title_arr = $this->input->post('award_title');
				$award_hidden_arr = $this->input->post('award_hidden');
				
				$award_insert_arr = array();
				for($i = 0; $i < count($award_title_arr); $i++){
					if(!$award_title_arr[$i]['title']){
						//$error = true;
						//$errors['dynamic_award'] = "Please enter the details"; 
						//break;
					}
					 $award_sub_arr = array(); 
					 if($files['award_upload']['name'][$i]){
						 $award_file_arr =  array ('award_upload' => array('name' => $files['award_upload']['name'][$i],
																			'type' =>$files['award_upload']['type'][$i],
																			'tmp_name' =>$files['award_upload']['tmp_name'][$i],
																			'error' =>$files['award_upload']['error'][$i],
																			'size' => $files['award_upload']['size'][$i]));
						
						$config = array();
						$config['upload_path'] 	 = './assets/uploads/nes/consultant_individual/';
						
						$config['allowed_types'] = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						
						$config['file_name'] = 'award_'.$i.time();
						//$config['max_size']         = '5000';							 
						$award_upload_res  = $this->master_model->upload_file('award_upload', $award_file_arr, $config);
						if (isset($award_upload_res[0]) && !empty($award_upload_res[0])) {
							$award_doc = $award_upload_res[0][0]; 						
						} else {
							$error = true;
							$errors['dynamic_award'] = $award_upload_res[1]; 
							break;
						} 	  
					 }else{
						//if($record_id>0 && $record['awards'][$i]){
						if(isset($award_hidden_arr[$i]) && $award_hidden_arr[$i]['doc']){
							$award_doc = $award_hidden_arr[$i]['doc'];
						}else{
							if($award_title_arr[$i]['title']!=''){
							$error = true;
							$errors['dynamic_award'] = 	"Please upload the document of ".$award_title_arr[$i]['title'];
							break;
							}
						} 
					 }
					$award_sub_arr['doc']  = $award_doc; 
					$award_sub_arr['title']  = $award_title_arr[$i]['title']; 
					$award_sub_arr['added_date'] = date('Y-m-d H:i:s');
					$award_sub_arr['added_by_id'] = $this->session->nes_login_id;
					$award_sub_arr['is_active'] = 1; 
					if($award_title_arr[$i]['title']!='') 
					array_push($award_insert_arr,$award_sub_arr);
				}
			//}
			 			
			//Past experience  
			/*if(!$error){
				$exp_title_arr = $this->input->post('experience_title');
				$exp_hidden_arr = $this->input->post('experience_hidden');			 
				$exp_insert_arr = array();
				for($i = 0; $i < count($exp_title_arr); $i++){
					if(!$exp_title_arr[$i]['title']){
						$error = true;
						$errors['dynamic_exp'] = "Please enter the details"; 
						break;
					}
					 $exp_sub_arr = array(); 
					 if($files['experience_upload']['name'][$i]){
						 $exp_file_arr =  array ('experience_upload' => array('name' => $files['experience_upload']['name'][$i],
																		'type' =>$files['experience_upload']['type'][$i],
																		'tmp_name' =>$files['experience_upload']['tmp_name'][$i],
																		'error' =>$files['experience_upload']['error'][$i],
																		'size' => $files['experience_upload']['size'][$i]));
					
						$config = array();
						$config['upload_path'] 	 = './assets/uploads/nes/consultant_individual/';
						//$config['allowed_types'] = 'jpeg|jpg|png|JPG|JPEG|PNG';
						$config['allowed_types'] = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						
						$config['file_name'] = 'exp_'.$i.time();
						//$config['max_size']         = '5000';							 
						$exp_upload_res  = $this->master_model->upload_file('experience_upload', $exp_file_arr, $config);
						if (isset($exp_upload_res[0]) && !empty($exp_upload_res[0])) {
							$exp_doc = $exp_upload_res[0][0]; 						
						} else {
							$error = true;
							$errors['dynamic_exp'] = $exp_upload_res[1]; 
							break;
						} 	  
					 }else{
						if(isset($exp_hidden_arr[$i]) && $exp_hidden_arr[$i]['doc']){
						//if($record_id>0 && $record['past_experience'][$i]){
							$exp_doc = $exp_hidden_arr[$i]['doc'];
						}else{
							$error = true;
							$errors['dynamic_exp'] = "Please upload the document of ".$exp_title_arr[$i]['title'];
							break;
						} 
					 }
					$exp_sub_arr['doc']  = $exp_doc; 
					$exp_sub_arr['title']  = $exp_title_arr[$i]['title']; 
					$exp_sub_arr['added_date'] = date('Y-m-d H:i:s');
					$exp_sub_arr['added_by_id'] = $this->session->nes_login_id;
					$exp_sub_arr['is_active'] = 1;  
					array_push($exp_insert_arr,$exp_sub_arr);
				}
			}*/
			//Past experience 
			//if(!$error){
				$exp_title_arr = $this->input->post('experience_title');

				$designation_arr = $this->input->post('designation');
				$from_date_arr = $this->input->post('from_date');
				$to_date_arr = $this->input->post('to_date');

				$exp_hidden_arr = $this->input->post('experience_hidden');			 
				$exp_insert_arr = array();
				for($i = 0; $i < count($exp_title_arr); $i++){
					if(!$exp_title_arr[$i]['title']){
						$error = true;
						$errors['dynamic_exp'] = "Please enter the details"; 
						break;
					}
					if(!$designation_arr[$i]['title']){
						$error = true;
						$errors['dynamic_exp'] = "Please enter the details"; 
						break;
					}
					if(!$from_date_arr[$i]['title']){
						$error = true;
						$errors['dynamic_exp'] = "Please enter the details"; 
						break;
					}
					if(!$to_date_arr[$i]['title']){
						$error = true;
						$errors['dynamic_exp'] = "Please enter the details"; 
						break;
					}
					 $exp_sub_arr = array(); 
					 if($files['experience_upload']['name'][$i]){
						 $exp_file_arr =  array ('experience_upload' => array('name' => $files['experience_upload']['name'][$i],
								'type' =>$files['experience_upload']['type'][$i],
								'tmp_name' =>$files['experience_upload']['tmp_name'][$i],
								'error' =>$files['experience_upload']['error'][$i],
								'size' => $files['experience_upload']['size'][$i]));
					
						$config = array();
						$config['upload_path'] 	 = './assets/uploads/nes/consultant_individual/';
						
						$config['allowed_types'] = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						
						$config['file_name'] = 'exp_'.$i.time();
						//$config['max_size']         = '5000';							 
						$exp_upload_res  = $this->master_model->upload_file('experience_upload', $exp_file_arr, $config);
						if (isset($exp_upload_res[0]) && !empty($exp_upload_res[0])) {
							$exp_doc = $exp_upload_res[0][0]; 						
						} else {
							$error = true;
							$errors['dynamic_exp'] = $exp_upload_res[1]; 
							break;
						} 	  
					 }else{
						//if($record_id>0 && $record['past_experience'][$i]){
						if(isset($exp_hidden_arr[$i]) && $exp_hidden_arr[$i]['doc']){
							$exp_doc = $exp_hidden_arr[$i]['doc'];
						}else{
							$error = true;
							$errors['dynamic_exp'] = "Please upload the document of ".$exp_title_arr[$i]['title'];
							break;
						} 
					 }
					$exp_sub_arr['doc']  = $exp_doc; 
					$exp_sub_arr['title']  = $exp_title_arr[$i]['title']; 

					$exp_sub_arr['designation']  = $designation_arr[$i]['title']; 
					$exp_sub_arr['from_date']  = $from_date_arr[$i]['title']; 
					$exp_sub_arr['to_date']  = $to_date_arr[$i]['title']; 

					$exp_sub_arr['added_date'] = date('Y-m-d H:i:s');
					$exp_sub_arr['added_by_id'] = $this->session->nes_login_id;
					$exp_sub_arr['is_active'] = 1;  
					array_push($exp_insert_arr,$exp_sub_arr);
				}
			//}			
			
			//HSN/SAC
			//if(!$error){
			if($post['gst'] == "yes" && $post['hsn_sac'] == "yes"){
				$hs_title_arr = $this->input->post('hsn_sac_title'); 
				$hs_hidden_arr = $this->input->post('hsn_sac_hidden'); 
				
				$hs_insert_arr = array();
				for($i = 0; $i < count($hs_title_arr); $i++){
					if(!$hs_title_arr[$i]['title']){
						$error = true;
						$errors['dynamic_hsn_sac'] = "Please enter the details"; 
						break;
					}
					 $hs_sub_arr = array();  
					 if($files['hsn_sac_upload']['name'][$i]){						 
						$hs_file_arr =  array ('hsn_sac_upload' => array('name' => $files['hsn_sac_upload']['name'][$i],
																			'type' =>$files['hsn_sac_upload']['type'][$i],
																			'tmp_name' =>$files['hsn_sac_upload']['tmp_name'][$i],
																			'error' =>$files['hsn_sac_upload']['error'][$i],
																			'size' => $files['hsn_sac_upload']['size'][$i]));
						
						$config = array();
						$config['upload_path'] 	 = './assets/uploads/nes/consultant_individual/';
						
						$config['allowed_types'] = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						
						$config['file_name'] = 'hs_'.$i.time();
						//$config['max_size']         = '5000';							 
						$hs_upload_res  = $this->master_model->upload_file('hsn_sac_upload', $hs_file_arr, $config);
						if (isset($hs_upload_res[0]) && !empty($hs_upload_res[0])) {
							$hsn_sac_doc = $hs_upload_res[0][0]; 						
						} else {
							$error = true;
							$errors['dynamic_hsn_sac'] = $hs_upload_res[1]; 
							break;
						} 	  
					 }else{
						//if($record_id>0 && $record['hsn_sac'][$i]){
						if(isset($hs_hidden_arr[$i]) && $hs_hidden_arr[$i]['doc']){
							 $hsn_sac_doc = $hs_hidden_arr[$i]['doc'];
						}else{
							$error = true;
							$errors['dynamic_hsn_sac'] = 	"Please upload the document of ".$hs_title_arr[$i]['title'];
							break;
						} 
					 }
					$hs_sub_arr['doc']  = $hsn_sac_doc; 
					$hs_sub_arr['title']  = $hs_title_arr[$i]['title']; 
					$hs_sub_arr['added_date'] = date('Y-m-d H:i:s');
					$hs_sub_arr['added_by_id'] = $this->session->nes_login_id;
					$hs_sub_arr['is_active'] = 1;  
					array_push($hs_insert_arr,$hs_sub_arr);
				}
			}
		//}
			////////////////////////////////////////////////////////////////////////////////////////////////
			
			  $reg_user_id=$userid=$this->session->nes_login_id;
                                    //Code for User Educational Details
                            
                  
                    
                    $coursedetailsArr           = !empty($_POST['coursedetails'])?$_POST['coursedetails']:array();
                    $passingyearArr             = !empty($_POST['passingyear'])?$_POST['passingyear']:array();
                    $university_or_instituteArr = !empty($_POST['university_or_institute'])?$_POST['university_or_institute']:array();
                    $durationArr                = !empty($_POST['duration'])?$_POST['duration']:array();
                    $percentage_or_gradeArr     = !empty($_POST['percentage_or_grade'])?$_POST['percentage_or_grade']:array();
                    $userid                     = $reg_user_id;//$this->session->userdata('aaiclass_cuser_id');
                    
                    if(!empty($coursedetailsArr))
                    {
                        
                        for($i=0;$i<count($_POST['coursedetails']);$i++){
                            if(!$coursedetailsArr[$i]){
    						    $error = true;
    						    $errors['dynamic_field'] = "Please enter the details"; 
    						    break;
        					}
        					if(!$passingyearArr[$i]){
    						    $error = true;
    						    $errors['dynamic_field'] = "Please enter the details"; 
    						    break;
        					}
        					if(!$university_or_instituteArr[$i]){
    						    $error = true;
    						    $errors['dynamic_field'] = "Please enter the details"; 
    						    break;
        					}
        					if(!$durationArr[$i]){
    						    $error = true;
    						    $errors['dynamic_field'] = "Please enter the details"; 
    						    break;
        					}
        					if(!$percentage_or_gradeArr[$i]){
    						    $error = true;
    						    $errors['dynamic_field'] = "Please enter the details"; 
    						    break;
        					}
        					if(!$files['educ_document']['name'][$i]){
        					    $error = true;
    						    $errors['dynamic_field'] = "Please enter the details"; 
    						    break;
        					}
                        }
                        
                        
                        if(!$error){
                        $countfiles = count($_POST['coursedetails']);

                        //$this->master_model->deleteRecord('nabcons_nes_user_educational_details','userid',$this->session->nes_login_id);


                         for($i = 0; $i < $countfiles; $i++)
                         {
                             $filename='edu_'.$i.time();
                             if($files['educ_document']['name'][$i])
                            {
                                $dname = explode(".", $files['educ_document']['name'][$i]);
                                $ext = end($dname);
                                $filenamenew='edu_'.$i.time().'.'.$ext;
                            }
                            else
                            {
                                $filenamenew='';
                            }
                              $inserted_multiple_data = array(
                                    'userid'                  => $userid,
                                    'coursedetails'           => $coursedetailsArr[$i],
                                    'passingyear'             => $passingyearArr[$i],
                                    'university_or_institute' => $university_or_instituteArr[$i],
                                    'duration'                => $durationArr[$i],
                                    'percentage_or_grade'     => $percentage_or_gradeArr[$i],
                                    'document'                => $filenamenew,
                                   
                                );
                                $this->master_model->insertRecord("nabcons_nes_user_educational_details",$inserted_multiple_data);
                            if($files['educ_document']['name'][$i])
                            {						 
        						$eduarray =  array ('educ_document' => array('name' => $files['educ_document']['name'][$i],
        																			'type' =>$files['educ_document']['type'][$i],
        																			'tmp_name' =>$files['educ_document']['tmp_name'][$i],
        																			'error' =>$files['educ_document']['error'][$i],
        																			'size' => $files['educ_document']['size'][$i]));
        						
        						$config = array();
        						$config['upload_path'] 	 = './assets/uploads/nes/consultant_individual/';
        						
        						$config['allowed_types'] = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
        						
        						$config['file_name'] = $filename;
        						//$config['max_size']         = '5000';							 
        						$hs_upload_res  = $this->master_model->upload_file('educ_document', $eduarray, $config);
        						if (isset($hs_upload_res[0]) && !empty($hs_upload_res[0])) {
        							$hsn_sac_doc = $hs_upload_res[0][0]; 						
        						} else {
        							$error = true;
        							$errors['dynamic_hsn_sac'] = $hs_upload_res[1]; 
        							break;
        						} 	  
        					 }

                         } 
                        }

                            //   foreach ($coursedetailsArr as $key => $value) 
                            //   {
 
                            //      $inserted_multiple_data = array(
                            //         'userid'                  => $userid,
                            //         'coursedetails'           => $coursedetailsArr[$key],
                            //         'passingyear'             => $passingyearArr[$key],
                            //         'university_or_institute' => $university_or_instituteArr[$key],
                            //         'duration'                => $durationArr[$key],
                            //         'percentage_or_grade'     => $percentage_or_gradeArr[$key],
                            //         'document'                => $aFile[$key]['file_name']
                                   
                            //     );
                            //     $this->master_model->insertRecord("nabcons_nes_user_educational_details",$inserted_multiple_data);
                            // }
                    }

                     
                   // print_r($_POST['language']);
                   //echo count($_POST['language']); exit();
                    
                    $languageArr = !empty($_POST['language'])?$_POST['language']:array();
                    $readArr =  !empty($_POST['read'])?$_POST['read']:array();
                    $writeArr = !empty($_POST['write'])?$_POST['write']:array(); //'';//$_POST['write']);
                    $speakArr = !empty($_POST['speak'])?$_POST['speak']:array();//array_filter($_POST['speak']);
                    $userid =  $reg_user_id; // $this->session->userdata('aaiclass_cuser_id');
                 //  print_r($_POST); die();
                    if(!empty($languageArr))
                    {
                        for($i=0;$i<count($_POST['language']);$i++){
                            if(!$languageArr[$i]){
    						    $error = true;
    						    $errors['dynamic_field_language'] = "Please enter the details"; 
    						    break;
        					}
                        }
                        
                        
                       if(!$error){ 
                       $this->master_model->deleteRecord("nabcons_nes_user_fluency_languages",'userid',$userid);
                        for($i=0;$i<count($_POST['language']);$i++){
                          
                            $inserted_multiple_language_data = array(
                                 
                                'userid'   => $userid,
                                'language' =>  $this->input->post('language['.$i.']'),
                                //'read'     => $this->input->post('read_original['.$i.']'),//!empty($readArr[$key])?$readArr[$key]:'',
                                //'write'    => $this->input->post('write_original['.$i.']'),//!empty($writeArr[$key])?$writeArr[$key]:'',
                                //'speak'    => $this->input->post('speak_original['.$i.']'),//!empty($speakArr[$key])?$speakArr[$key]:''
                                
                                'read'     => !empty($readArr[$i])?$readArr[$i]:'no',
                                'write'    => !empty($writeArr[$i])?$writeArr[$i]:'no',
                                'speak'    =>!empty($speakArr[$i])?$speakArr[$i]:'no',
                            );
                            $this->master_model->insertRecord("nabcons_nes_user_fluency_languages",$inserted_multiple_language_data);

                        }
                       }
                       // die();
                    }
               
               
               
			 
			// Languages known
// 			$language_arr =  $this->input->post('language');
// 			$lang_insert_arr = array();
// 			if($language_arr[0]['title']){
// 				foreach($language_arr as $language){
// 					$lang_sub_arr = array('title' => $language['title'],
// 										'added_date' =>	date('Y-m-d H:i:s'),
// 										'added_by_id' => $this->session->nes_login_id,
// 										'is_active' => 1
// 										);  
// 					array_push($lang_insert_arr,$lang_sub_arr);
// 					//$this->master_model->insertRecord('nes_bd_language',$language);
// 				}
// 			}else{ 
// 				$error = true;
// 				$errors['dynamic_lang'] = "Please enter the languages known"; 
// 			}
			
			// Computer education
// 			$edu_arr =  $this->input->post('education');
// 			$edu_insert_arr = array();
// 			if($edu_arr[0]['title']){
// 				foreach($edu_arr as $education){
// 					$edu_sub_arr = array('title' => $education['title'],
// 										'added_date' =>	date('Y-m-d H:i:s'),
// 										'added_by_id' => $this->session->nes_login_id,
// 										'is_active' => 1
// 										);  
// 					array_push($edu_insert_arr,$edu_sub_arr); 
// 				}
// 			}else{ 
// 				$error = true;
// 				$errors['dynamic_edu'] = "Please enter the education details"; 
// 			}
			
			if($error == false && $action != "validate"){
				$this->db->trans_begin();					
					$sector = implode(',',$post['sector']);
					$expert_area = implode(',',$post['expert_area']);
					
					if($post['have_membership'] == 'yes')
					{
					    $meb_details = $post['membership_details'];
					}
					else
					{
					    $meb_details = '';
					}
					
					
					if($post['have_past_exp_research'] == 'yes')
					{
					    $res_details = $post['past_research_exp_detail'];
					}
					else
					{
					    $res_details = '';
					}
					
					if($post['have_past_exp_consultancy'] == 'yes')
					{
					    $cons_details = $post['pastexp_in_consultancy_detail'];
					}
					else
					{
					    $cons_details = '';
					}
					
					$login_data = $this->master_model->getRecord("nes_register", array('id'=>$this->session->nes_login_id,'is_deleted'=>0),array('name','email')); 
        			$post['name'] = $login_data['name'];
        			$post['email'] = $login_data['email'];
					
					$data_array = array(
							'name' => $post['name'],
							'dob' => date('Y-m-d',strtotime($post['dob'])),
							'gender' => $post['gender'],
							'category' => $post['category'],
							'email' => $post['email'],
							'state' => $post['state'],
							'pincode' => $post['pincode'],
							'address' => $post['address'],
							'phone' => $post['contact'],
							'coresector' => $post['coresector'],
							'sector' => $sector,
							'area_of_expertise' => $expert_area, 
							'pan_card_no' => $post['pan_card_no'],
							'pan_card_doc' => $pan_card_doc,
							'aadhar_card_no' => $post['aadhar_card_no'],
							'aadhar_card_doc' => $aadhar_card_doc,							
							'gst_no' => ($post['gst'] == "yes")?$post['gst_no']:NULL,
							'gst_doc' => ($post['gst'] == "yes")?$gst_doc:NULL,
							'msme_no' => ($post['msme'] == "yes")?$post['msme_no']:NULL,
							'msme_doc' => ($post['msme'] == "yes")?$msme_doc:NULL,
							'dipa_no' => ($post['dipa'] == "yes")?$post['dipa_no']:NULL,
							'dipa_doc' => ($post['dipa'] == "yes")?$dipa_doc:NULL,
							'bank_account_no' => ($post['bank_account'] == "yes")?$post['bank_account_no']:NULL,							 
							'ifsc_code' => ($post['bank_account'] == "yes")?$post['ifsc_code']:NULL,
							'bank_doc' => ($post['bank_account'] == "yes")?$bank_doc:NULL,
							'reference' => $post['reference'],
							'experience' => $post['experience'],
							'have_membership' => $post['have_membership'],
							'membership_details' => $meb_details,
							'have_pastexp_in_research' => $post['have_past_exp_research'],
							'pastexp_in_research_details' => $res_details,
							'have_pastexp_in_consultancy' => $post['have_past_exp_consultancy'],
							'pastexp_in_consultancy_details' => $cons_details,
							'cv' => $cv,
							);
			
					if($action == "" or $action == NULL) $data_array['final_submit'] = '1';	
					if($record_id>0){// already exists
						$data_array['updated_date'] = date('Y-m-d H:i:s');
						$data_array['updated_by_id'] = $this->session->nes_login_id;
						$update = $this->master_model->updateRecord('nes_basic_details',$data_array,array('id' => $record_id));
					}else{
						// insert data
						$first_submit = 1;
						
						$data_array['added_date'] = date('Y-m-d H:i:s');
						$data_array['added_by_id'] = $this->session->nes_login_id;
						$data_array['is_active'] = 1;
						$data_array['nes_login_id'] = $this->session->nes_login_id; 
						 
						$record_id = $this->master_model->insertRecord('nes_basic_details',$data_array,true); 
					}
					
				
				
				    // // $languageArr = $_POST['language'];
        //             $readArr =  !empty($_POST['read'])?$_POST['read']:array();
        //             $writeArr = !empty($_POST['write'])?$_POST['write']:array(); //'';//$_POST['write']);
        //             $speakArr = !empty($_POST['speak'])?$_POST['speak']:array();//array_filter($_POST['speak']);
        //             $userid =  $this->session->nes_login_id;
        //             if(!empty($languageArr))
        //             {
                       
        //                 for($i=0;$i<count($_POST['language']);$i++){
                          
        //                     $inserted_multiple_language_data = array(
                                 
        //                         'userid'   => $this->session->nes_login_id,
        //                         'language' =>  $this->input->post('language['.$i.']'),
        //                         'read'     => $this->input->post('read['.$i.']'),//!empty($readArr[$key])?$readArr[$key]:'',
        //                         'write'    => $this->input->post('write['.$i.']'),//!empty($writeArr[$key])?$writeArr[$key]:'',
        //                         'speak'    => $this->input->post('speak['.$i.']'),//!empty($speakArr[$key])?$speakArr[$key]:''
        //                     );
        //                     $this->master_model->insertRecord("nabcons_nes_user_fluency_languages",$inserted_multiple_language_data);

        //                 }
        //             }
                    
                    
                    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
                

                    
                    
                    ///////////////////////////////////////////////////////////////////////////////////////////////////////
                    
                    
					
			
					
					//print_r('lang'); exit();
					if(!empty($com_pro_insert_arr)){
						//find if any record already exist for this record_id
						$com_pro_ids = $this->master_model->getRecords("nes_bd_computer_proficiency", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('id')); 
						// soft delete all existing records for this id
						if($com_pro_ids){ 
							$com_pro_id = implode(',',array_column($com_pro_ids,'id')); 
							$this->master_model->updateRecord('nes_bd_computer_proficiency',array('is_deleted'=>1,'deleted_date'=>date('Y-m-d H:i:s'),'deleted_by_id'=>$this->session->nes_login_id),'id in ('.$com_pro_id.')');
							//echo $this->db->last_query();exit;
						}
						// insert all submitted
						foreach($com_pro_insert_arr as $k => $v){
							$com_pro_insert_arr[$k]['basic_details_id'] = $record_id;
						}
						$this->master_model->insertBatch('nes_bd_computer_proficiency', $com_pro_insert_arr); 
					}
					
					if(!empty($award_insert_arr)){
						//find if any record already exist for this record_id
						$award_ids = $this->master_model->getRecords("nes_bd_awards", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('id')); 
						// soft delete all existing records for this id
						if($award_ids){ 
							$award_id = implode(',',array_column($award_ids,'id')); 
							$this->master_model->updateRecord('nes_bd_awards',array('is_deleted'=>1,'deleted_date'=>date('Y-m-d H:i:s'),'deleted_by_id'=>$this->session->nes_login_id),'id in ('.$award_id.')');
							//echo $this->db->last_query();exit;
						}
						// insert all submitted
						foreach($award_insert_arr as $k => $v){
							$award_insert_arr[$k]['basic_details_id'] = $record_id;
						}
						$this->master_model->insertBatch('nes_bd_awards', $award_insert_arr); 
					}
					
					if(!empty($exp_insert_arr)){
						//find if any record already exist for this record_id
						$exp_ids = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('id')); 
						// soft delete all existing records for this id
						if($exp_ids){ 
							$exp_id = implode(',',array_column($exp_ids,'id')); 
							$this->master_model->updateRecord('nes_bd_experience',array('is_deleted'=>1,'deleted_date'=>date('Y-m-d H:i:s'),'deleted_by_id'=>$this->session->nes_login_id),'id in ('.$exp_id.')');
							//echo $this->db->last_query();exit;
						}
						// insert all submitted
						foreach($exp_insert_arr as $k => $v){
							$exp_insert_arr[$k]['basic_details_id'] = $record_id;
						}
						$this->master_model->insertBatch('nes_bd_experience', $exp_insert_arr); 
					}
					
					if($post['gst'] == "no" || $post['hsn_sac'] == "no"){
						//find if any record already exist for this record_id
						$hsn_sac_ids = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('id')); 
						// soft delete all existing records for this id
						if($hsn_sac_ids){ 
							$hsn_sac_id = implode(',',array_column($hsn_sac_ids,'id')); 
							$this->master_model->updateRecord('nes_bd_hsn_sac',array('is_deleted'=>1,'deleted_date'=>date('Y-m-d H:i:s'),'deleted_by_id'=>$this->session->nes_login_id),'id in ('.$hsn_sac_id.')');
							//echo $this->db->last_query();exit;
						}
					}
					
					if($post['gst'] == "yes" && $post['hsn_sac'] == "yes" && !empty($hs_insert_arr)){
						//find if any record already exist for this record_id
						$hsn_sac_ids = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('id')); 
						// soft delete all existing records for this id
						if($hsn_sac_ids){ 
							$hsn_sac_id = implode(',',array_column($hsn_sac_ids,'id')); 
							$this->master_model->updateRecord('nes_bd_hsn_sac',array('is_deleted'=>1,'deleted_date'=>date('Y-m-d H:i:s'),'deleted_by_id'=>$this->session->nes_login_id),'id in ('.$hsn_sac_id.')');
							//echo $this->db->last_query();exit;
						}
						// insert all submitted
						foreach($hs_insert_arr as $k => $v){
							$hs_insert_arr[$k]['basic_details_id'] = $record_id;
						}
						$this->master_model->insertBatch('nes_bd_hsn_sac', $hs_insert_arr); 
					}
					//send email
					if($action == "" or $action == NULL) 
					$this->send_email_on_submit();

				if ($this->db->trans_status() === FALSE || $error){
						$this->db->trans_rollback();
						$error = true; 
				 }else{
						$this->db->trans_commit();
						$status = "success"; 
						//send mail
						if(isset($first_submit) && $first_submit == 1){ 
							//send_registration_mail($record_id, 2);
						}
				}
			}
		}else{	
			$error = "true";  
			
			$errors['div-name'] =  form_error('name'); 
			$errors['div-dob'] =  form_error('dob'); 
			$errors['div-gender'] =  form_error('gender'); 
			$errors['div-state'] =  form_error('state');
			$errors['div-pincode'] =  form_error('pincode');
			$errors['div-have_membership'] =  form_error('have_membership');
			$errors['div-membership_details'] =  form_error('membership_details');
			$errors['div-have_past_exp_research'] =  form_error('have_past_exp_research');
			$errors['div-past_research_exp_detail'] =  form_error('past_research_exp_detail');
			$errors['div-have_past_exp_consultancy'] =  form_error('have_past_exp_consultancy');
			$errors['div-pastexp_in_consultancy_detail'] =  form_error('pastexp_in_consultancy_detail');
			$errors['div-address'] =  form_error('address');
			$errors['div-email'] =  form_error('email');
			$errors['div-contact'] =  form_error('contact');
			$errors['div-pan-card-no'] =  form_error('pan_card_no');			 
			$errors['div-aadhar-card-no'] =  form_error('aadhar_card_no');			 
			$errors['div-gst'] =  form_error('gst');
			$errors['div-gst-no'] =  form_error('gst_no');			 
			$errors['div-msme'] =  form_error('msme');
			$errors['div-msme-no'] =  form_error('msme_no');			 
			$errors['div-dipa'] =  form_error('dipa');
			$errors['div-dipa-no'] =  form_error('dipa_no');			 
			$errors['div-bank'] =  form_error('bank_account');			
			$errors['div-acc-no'] =  form_error('bank_account_no');
			$errors['div-ifsc'] =  form_error('ifsc_code');
			$errors['div-coresector'] =  form_error('coresector');
			$errors['div-sector'] =  form_error('sector[]');
			$errors['div-expert-area'] =  form_error('expert_area[]');
			$errors['div-reference'] =  form_error('reference');
			$errors['div-hsn-sac'] =  form_error('hsn_sac'); 			
			$errors['div-experience'] =  form_error('experience'); 			
		}
		
		if($error){			 
			$message = (!$message)?"Please enter correct details!".validation_errors():$message; 
			$status = "error";			 
		}else{
			$status = "success";
			$pdflikn = '<a class="btn btn-info btn-sm" target="_blank" download href="'.base_url().'nes_empanelment_type/consultant_individual_generate_pdf/'.$record_id.'" >Download PDF</a>';
			$message = "Consultant Individual Details Submitted Successfully!  <br><br>".$pdflikn."<br><br>";
			if($action && $action == 'validate'){
				$message = "Validation successful!";
			}
		}
		
		$json = array(
                'status' => $status,
                'message' => $message,
				'errors' => $errors
            );
		$this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($json));
	}
	
	public function vendor_agency()
	{  
		if(has_form_access(3) === false){
			redirect('nes_empanelment/profile');
		} 
		
		$this->vertical_validation();
		
		$data['sectors'] = $this->master_model->getRecords("nes_sector_master",array('is_deleted'=>0,'is_active'=>1)); 
		$data['states'] = $this->master_model->getRecords("states",array('country_id'=>'101'));
		$data['record'] = array();
		$data['record'] = $this->master_model->getRecord("nes_basic_details", array('nes_login_id'=>$this->session->nes_login_id,'is_deleted'=>0)); 
		if($data['record']&& $data['record']['id']){
			
			$data['record']['past_experience'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$data['record']['id'],'is_deleted'=>0),array('title','doc','designation','from_date','to_date'));
			$data['record']['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$data['record']['id'],'is_deleted'=>0),array('title','doc'));	

			$data['record']['financials'] = $this->master_model->getRecords("nabcons_nes_bd_financial_details", array('basic_details_id'=>$data['record']['id'],'is_deleted'=>0)); 	

			if($data['record']['sector']!=NULL){
				$data['record']['sector'] = explode(',',$data['record']['sector']);
			}	
			
		}else{
			
			$login_data = $this->master_model->getRecord("nes_register", array('id'=>$this->session->nes_login_id,'is_deleted'=>0),array('name','email')); 
			$data['record']['name'] = $login_data['name'];
			$data['record']['email'] = $login_data['email'];
			 
		}
		$current_year = date('Y');
		$data['year_list'] = range($current_year, $current_year-5);
		$data['middle_content'] = 'empanelment_type/vendor_agency';
		$this->load->view('front/common_view',$data);	
	}
	
	public function save_vendor_agency($action = NULL)
	{   
		$error = false; 
		$errors = array();
		$message = "";
		$first_submit = 0;
		
		$this->vertical_validation();
		
		$post = $this->input->post();   
		$this->form_validation->set_rules('name', 'Name', 'trim|required'); 
		$this->form_validation->set_rules('nature', 'Nature of the organisation', 'trim|required');
		$this->form_validation->set_rules('email', 'Email id', 'trim|required|valid_email');
		$this->form_validation->set_rules('contact', 'Mobile Number', 'trim|required|regex_match[/^[1-9]{1}[0-9]+/]');
		
		$this->form_validation->set_rules('pricontactname', 'Name', 'required');
		$this->form_validation->set_rules('pricontactemail', 'Email', 'trim|required|valid_email');
		$this->form_validation->set_rules('pridesination', 'Designation', 'required');
		$this->form_validation->set_rules('pricontactno', 'Mobile', 'trim|required|regex_match[/^[1-9]{1}[0-9]+/]');
		$this->form_validation->set_rules('seccontactname', 'Name', 'required');
		$this->form_validation->set_rules('seccontactemail', 'Email', 'trim|required|valid_email');
		$this->form_validation->set_rules('secdesignation', 'Designation', 'required');
		$this->form_validation->set_rules('seccontact', 'Mobile', 'trim|required|regex_match[/^[1-9]{1}[0-9]+/]');
		
		
		$this->form_validation->set_rules('address', 'Address', 'required');
		$this->form_validation->set_rules('pan_card_no', 'Pan card number', 'callback_is_pancard_valid|required');
		//$this->form_validation->set_rules('aadhar_card_no', 'Aadhar card number', 'callback_is_aadhar_valid|required');
		$this->form_validation->set_rules('gst', 'GST', 'required');
		if($post && isset($post['gst']) && $post['gst'] == "yes"){
			$this->form_validation->set_rules('gst_no', 'GST number', 'callback_gst_valid');
			$this->form_validation->set_rules('hsn_sac', 'HSN/SAC', 'required');
		}
		$this->form_validation->set_rules('msme', 'MSME', 'required');
		if($post && isset($post['msme']) && $post['msme'] == "yes"){
			$this->form_validation->set_rules('msme_no', 'MSME number', 'required');
		}
		$this->form_validation->set_rules('dipa', 'DIPA', 'required');
		if($post && isset($post['dipa']) && $post['dipa'] == "yes"){
			$this->form_validation->set_rules('dipa_no', 'DIPA', 'required');
		}
		$this->form_validation->set_rules('bank_account', 'Bank account', 'required');
		if($post && isset($post['bank_account']) && $post['bank_account'] == "yes"){
			$this->form_validation->set_rules('bank_account_no', 'Bank account number', 'required');
			$this->form_validation->set_rules('ifsc_code', 'IFSC code', 'required');
		} 
        $this->form_validation->set_rules('coresector', 'Core Sector', 'required');
		$this->form_validation->set_rules('sector[]', 'Sector', 'required');

		$this->form_validation->set_rules('state', 'State', 'trim|required');
		$this->form_validation->set_rules('pincode', 'Pincode', 'trim|required');
		$this->form_validation->set_rules('corraddress', 'Correspondence Address', 'trim|required'); 
		$this->form_validation->set_rules('corr_state', 'Correspondence State', 'trim|required');
		$this->form_validation->set_rules('corr_pincode', 'Correspondence  Pincode', 'trim|required');
		$this->form_validation->set_rules('empanelled', 'Empanelled', 'trim|required');
		
		if($post && isset($post['empanelled']) && $post['empanelled'] == "yes")
		{
		    $this->form_validation->set_rules('empanelled_desc', 'empanelled desc', 'trim|required');
		}

		/*if(isset($_POST['financial_year']))
		{
			for($i=0;$i<count($_POST['financial_year']);$i++){
	    		$this->form_validation->set_rules('financial_year['.$i.']', 'Year', 'required');
	    		$this->form_validation->set_rules('turn_over['.$i.']', 'Turn over', 'required');
	    		$this->form_validation->set_rules('net_worth['.$i.']', 'Net worth', 'required');
	    		$this->form_validation->set_rules('profit['.$i.']', 'Profit', 'required');
			}
		}*/
		
		
		if($this->form_validation->run()){ 
		    
		    
			$financial_year_arr = $this->input->post('financial_year');
			$turn_over_arr = $this->input->post('turn_over');
			$net_worth_arr = $this->input->post('net_worth');
			$profit_arr = $this->input->post('profit');
						 
			if(isset($financial_year_arr))
			{
				for($i = 0; $i < count($financial_year_arr); $i++){
					if(!$financial_year_arr[$i]){
						$error = true;
						$errors['dynamic_lang_field'] = "Please enter the details"; 
						break;
					}
					if(!$turn_over_arr[$i]){
						$error = true;
						$errors['dynamic_lang_field'] = "Please enter the details"; 
						break;
					}
					if(!$net_worth_arr[$i]){
						$error = true;
						$errors['dynamic_lang_field'] = "Please enter the details"; 
						break;
					}
					if(!$profit_arr[$i]){
						$error = true;
						$errors['dynamic_lang_field'] = "Please enter the details"; 
						break;
					}
				}
			}
		    
		    
			// check if record already exists for this login 
			$record_id = 0;
			$nes_login_id = $this->session->nes_login_id;
			$record = $this->master_model->getRecordByFieldValue('nes_basic_details','nes_login_id',$nes_login_id);
			if($record && $record['id']>0){ 
				$record_id = $record['id']; 
				
				//$record['past_experience'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('title','doc'));
				//$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('title','doc')); 			
			 
			}	
		
		
			$files = $_FILES;
			
			// Nature 
			//if(!$error){
				$registration_doc = NULL; 	
				if ($files && $files['nature_upload']['name']) {// if file exists 				 
					$config['file_name']     = 'nat_' . time();
					$config['upload_path']      = './assets/uploads/nes/vendor_agency/';
					$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
					//$config['max_size']         = '5000';							 
					$nat_upload_res  = $this->master_model->upload_file('nature_upload', $files, $config);
						 
					if (isset($nat_upload_res[0]) && !empty($nat_upload_res[0])) {
						$registration_doc = $nat_upload_res[0][0];  
					} else {
						$error = true;
						$errors['div-nature-upload'] = $nat_upload_res[1]; 
					} 
				}else{
					if($record_id>0){
						$registration_doc = $record['registration_doc'];
					}else{
						$error = true;
						$errors['div-nature-upload'] = "Please upload the document"; 
					}
					
				}
			//}
			
			//PAN card
			//if(!$error){
				$pan_card_doc = NULL; 	
				if ($files && $files['pan_card_upload']['name']) {// if file exists 				 
					$config['file_name']     = 'pan_' . time();
					$config['upload_path']      = './assets/uploads/nes/vendor_agency/';
					$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
					//$config['max_size']         = '5000';							 
					$pan_upload_res  = $this->master_model->upload_file('pan_card_upload', $files, $config);
						 
					if (isset($pan_upload_res[0]) && !empty($pan_upload_res[0])) {
						$pan_card_doc = $pan_upload_res[0][0];  
					} else {
						$error = true;
						$errors['div-pan-card-upload'] = $pan_upload_res[1]; 
					} 
				}else{
					if($record_id>0){
						$pan_card_doc = $record['pan_card_doc'];
					}else{
						$error = true;
						$errors['div-pan-card-upload'] = "Please upload the document"; 
					}
					
				}
			//}
			
			//Aadhar Card
			/*if(!$error){
				$aadhar_card_doc = NULL; 	
				if ($files && $files['aadhar_card_upload']['name']) {// if file exists 				 
					$config['file_name']     = 'aadhar_' . time();
					$config['upload_path']      = './assets/uploads/nes/vendor_agency/';
					$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
					//$config['max_size']         = '5000';							 
					$aadhar_upload_res  = $this->master_model->upload_file('aadhar_card_upload', $files, $config);
						 
					if (isset($aadhar_upload_res[0]) && !empty($aadhar_upload_res[0])) {
						$aadhar_card_doc = $aadhar_upload_res[0][0];  
					} else {
						$error = true;
						$errors['div-aadhar-card-upload'] = $aadhar_upload_res[1]; 
					} 
				}else{
					if($record_id>0){
						$aadhar_card_doc = $record['aadhar_card_doc'];
					}else{
						$error = true;
						$errors['div-aadhar-card-upload'] = "Please upload the document"; 
					}
					
				}
			}*/
			
			//GST
			//if(!$error){
				$gst_doc = NULL; 	
				if($post['gst'] == "yes"){
					if ($files && $files['gst_upload']['name']) {// if file exists 				 
						$config['file_name']     = 'gst_' . time();
						$config['upload_path']      = './assets/uploads/nes/vendor_agency/';
						$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						//$config['max_size']         = '5000';							 
						$gst_upload_res  = $this->master_model->upload_file('gst_upload', $files, $config);
							 
						if (isset($gst_upload_res[0]) && !empty($gst_upload_res[0])) {
							$gst_doc = $gst_upload_res[0][0];  
						} else {
							$error = true;
							$errors['div-gst-upload'] = $gst_upload_res[1]; 
						} 
					}else{
						if($record_id>0 && $record['gst_doc'] != NULL){
							$gst_doc = $record['gst_doc'];
						}else{
							$error = true;
							$errors['div-gst-upload'] = "Please upload the document"; 
						}
						
					}
				}
			//}
			
			//MSME
			//if(!$error){
				$msme_doc = NULL; 	
				if($post['msme'] == "yes"){
					if ($files && $files['msme_upload']['name']) {// if file exists 				 
						$config['file_name']     = 'msme_' . time();
						$config['upload_path']      = './assets/uploads/nes/vendor_agency/';
						$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						//$config['max_size']         = '5000';							 
						$msme_upload_res  = $this->master_model->upload_file('msme_upload', $files, $config);
							 
						if (isset($msme_upload_res[0]) && !empty($msme_upload_res[0])) {
							$msme_doc = $msme_upload_res[0][0];  
						} else {
							$error = true;
							$errors['div-msme-upload'] = $msme_upload_res[1]; 
						} 
					}else{
						if($record_id>0 && $record['msme_doc'] != NULL){
							$msme_doc = $record['msme_doc'];
						}else{
							$error = true;
							$errors['div-msme-upload'] = "Please upload the document"; 
						}
						
					}
				}
			//}
			
			//DIPA
			//if(!$error){
				$dipa_doc = NULL; 	
				if($post['dipa'] == "yes"){
					if ($files && $files['dipa_upload']['name']) {// if file exists 				 
						$config['file_name']     = 'dipa_' . time();
						$config['upload_path']      = './assets/uploads/nes/vendor_agency/';
						$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						//$config['max_size']         = '5000';							 
						$dipa_upload_res  = $this->master_model->upload_file('dipa_upload', $files, $config);
							 
						if (isset($dipa_upload_res[0]) && !empty($dipa_upload_res[0])) {
							$dipa_doc = $dipa_upload_res[0][0];  
						} else {
							$error = true;
							$errors['div-dipa-upload'] = $dipa_upload_res[1]; 
						} 
					}else{
						if($record_id>0 && $record['dipa_doc'] != NULL){
							$dipa_doc = $record['dipa_doc'];
						}else{
							$error = true;
							$errors['div-dipa-upload'] = "Please upload the document"; 
						}
						
					}
				}
			//}
			
			//Bank Account
			//if(!$error){
				$bank_doc = NULL; 	
				if($post['bank_account'] == "yes"){
					if ($files && $files['bank_upload']['name']) {// if file exists 				 
						$config['file_name']     = 'bank_' . time();
						$config['upload_path']      = './assets/uploads/nes/vendor_agency/';
						$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						//$config['max_size']         = '5000';							 
						$bank_upload_res  = $this->master_model->upload_file('bank_upload', $files, $config);
							 
						if (isset($bank_upload_res[0]) && !empty($bank_upload_res[0])) {
							$bank_doc = $bank_upload_res[0][0];  
						} else {
							$error = true;
							$errors['div-bank-upload'] = $bank_upload_res[1]; 
						} 
					}else{
						if($record_id>0 && $record['bank_doc'] != NULL){
							$bank_doc = $record['bank_doc'];
						}else{
							$error = true;
							$errors['div-bank-upload'] = "Please upload the document"; 
						}
						
					}
				} 
			//}
			
			 
			//Past experience  
			//if(!$error){
				$exp_title_arr = $this->input->post('experience_title');

				$designation_arr = $this->input->post('designation');
				$from_date_arr = $this->input->post('from_date');
				$to_date_arr = $this->input->post('to_date');

				$exp_hidden_arr = $this->input->post('experience_hidden');
							 
				$exp_insert_arr = array();
				for($i = 0; $i < count($exp_title_arr); $i++){
					if(!$exp_title_arr[$i]['title']){
						$error = true;
						$errors['dynamic_exp'] = "Please enter the details"; 
						break;
					}
					if(!$designation_arr[$i]['title']){
						$error = true;
						$errors['dynamic_exp'] = "Please enter the details"; 
						break;
					}
					if(!$from_date_arr[$i]['title']){
						$error = true;
						$errors['dynamic_exp'] = "Please enter the details"; 
						break;
					}
					if(!$to_date_arr[$i]['title']){
						$error = true;
						$errors['dynamic_exp'] = "Please enter the details"; 
						break;
					}
					 $exp_sub_arr = array(); 
					 if($files['experience_upload']['name'][$i]){
						 $exp_file_arr =  array ('experience_upload' => array('name' => $files['experience_upload']['name'][$i],
							'type' =>$files['experience_upload']['type'][$i],
							'tmp_name' =>$files['experience_upload']['tmp_name'][$i],
							'error' =>$files['experience_upload']['error'][$i],
							'size' => $files['experience_upload']['size'][$i]));
					
						$config = array();
						$config['upload_path'] 	 = './assets/uploads/nes/vendor_agency/';
						
						$config['allowed_types'] = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						
						$config['file_name'] = 'exp_'.$i.time();
						//$config['max_size']         = '5000';							 
						$exp_upload_res  = $this->master_model->upload_file('experience_upload', $exp_file_arr, $config);
						if (isset($exp_upload_res[0]) && !empty($exp_upload_res[0])) {
							$exp_doc = $exp_upload_res[0][0]; 						
						} else {
							$error = true;
							$errors['dynamic_exp'] = $exp_upload_res[1]; 
							break;
						} 	  
					 }else{
						if(isset($exp_hidden_arr[$i]) && $exp_hidden_arr[$i]['doc']){
						//if($record_id>0 && $record['past_experience'][$i]){
							$exp_doc = $exp_hidden_arr[$i]['doc'];
						}else{
							$error = true;
							$errors['dynamic_exp'] = "Please upload the document of ".$exp_title_arr[$i]['title'];
							break;
						} 
					 }
					$exp_sub_arr['doc']  = $exp_doc; 
					$exp_sub_arr['title']  = $exp_title_arr[$i]['title'];

					$exp_sub_arr['designation']  = $designation_arr[$i]['title']; 
					$exp_sub_arr['from_date']  = $from_date_arr[$i]['title']; 
					$exp_sub_arr['to_date']  = $to_date_arr[$i]['title']; 

					$exp_sub_arr['added_date'] = date('Y-m-d H:i:s');
					$exp_sub_arr['added_by_id'] = $this->session->nes_login_id;
					$exp_sub_arr['is_active'] = 1;  
					array_push($exp_insert_arr,$exp_sub_arr);
				}
			//}  	 
					 
			//HSN/SAC
			//if(!$error){
			if( $post['gst'] == "yes" && $post['hsn_sac'] == "yes"){
				$hs_title_arr = $this->input->post('hsn_sac_title'); 
				$hs_hidden_arr = $this->input->post('hsn_sac_hidden'); 
				
				$hs_insert_arr = array();
				for($i = 0; $i < count($hs_title_arr); $i++){
					if(!$hs_title_arr[$i]['title']){
						$error = true;
						$errors['dynamic_hsn_sac'] = "Please enter the details"; 
						break;
					}
					 $hs_sub_arr = array();  
					 if($files['hsn_sac_upload']['name'][$i]){						 
						$hs_file_arr =  array ('hsn_sac_upload' => array('name' => $files['hsn_sac_upload']['name'][$i],
						'type' =>$files['hsn_sac_upload']['type'][$i],
						'tmp_name' =>$files['hsn_sac_upload']['tmp_name'][$i],
						'error' =>$files['hsn_sac_upload']['error'][$i],
						'size' => $files['hsn_sac_upload']['size'][$i]));
						
						$config = array();
						$config['upload_path'] 	 = './assets/uploads/nes/vendor_agency/';
						
						$config['allowed_types'] = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						
						$config['file_name'] = 'hs_'.$i.time();
						//$config['max_size']         = '5000';							 
						$hs_upload_res  = $this->master_model->upload_file('hsn_sac_upload', $hs_file_arr, $config);
						if (isset($hs_upload_res[0]) && !empty($hs_upload_res[0])) {
							$hsn_sac_doc = $hs_upload_res[0][0]; 						
						} else {
							$error = true;
							$errors['dynamic_hsn_sac'] = $hs_upload_res[1]; 
							break;
						} 	  
					 }else{
						//if($record_id>0 && $record['hsn_sac'][$i]){
						if(isset($hs_hidden_arr[$i]) && $hs_hidden_arr[$i]['doc']){
							$hsn_sac_doc = $hs_hidden_arr[$i]['doc'];
						}else{
							$error = true;
							$errors['dynamic_hsn_sac'] = 	"Please upload the document of".$hs_title_arr[$i]['title'];
							break;
						} 
					 }
					$hs_sub_arr['doc']  = $hsn_sac_doc; 
					$hs_sub_arr['title']  = $hs_title_arr[$i]['title']; 
					$hs_sub_arr['added_date'] = date('Y-m-d H:i:s');
					$hs_sub_arr['added_by_id'] = $this->session->nes_login_id;
					$hs_sub_arr['is_active'] = 1;  
					array_push($hs_insert_arr,$hs_sub_arr);
				}
			} 
		//}

			$empanelled_desc='';
			if($post['empanelled']=='yes'){	
					if(!isset($post['empanelled_desc']) or $post['empanelled_desc']=='')
					{
						$error = true;
						$errors['div-empanelled_desc'] = "Please enter description"; 
					}
					else
					{
					    $empanelled_desc = $post['empanelled_desc'];
					}
				}	
			 
			
			if($error == false && $action != "validate"){
				$this->db->trans_begin();
				$sector = implode(',',$post['sector']); 
				$login_data = $this->master_model->getRecord("nes_register", array('id'=>$this->session->nes_login_id,'is_deleted'=>0),array('name','email')); 
                $post['name'] = $login_data['name'];
                $post['email'] = $login_data['email'];
				
				
					 $data_array = array(
							'name' => $post['name'], 
							'nature_of_organization' => $post['nature'],
							'registration_doc' => $registration_doc,
							'email' => $post['email'],
							'address' => $post['address'],
							'phone' => $post['contact'], 
							
							'pricontactname' => $post['pricontactname'], 
							'pricontactemail' => $post['pricontactemail'], 
							'pridesination' => $post['pridesination'], 
							'pricontactno' => $post['pricontactno'], 
							'seccontactname' => $post['seccontactname'], 
							'seccontactemail' => $post['seccontactemail'], 
							'secdesignation' => $post['secdesignation'], 
							'seccontact' => $post['seccontact'], 
							
							
							'pan_card_no' => $post['pan_card_no'],
							'pan_card_doc' => $pan_card_doc,
							//'aadhar_card_no' => $post['aadhar_card_no'],
							//'aadhar_card_doc' => $aadhar_card_doc,							
							'gst_no' => ($post['gst'] == "yes")?$post['gst_no']:NULL,
							'gst_doc' => ($post['gst'] == "yes")?$gst_doc:NULL,
							'msme_no' => ($post['msme'] == "yes")?$post['msme_no']:NULL,
							'msme_doc' => ($post['msme'] == "yes")?$msme_doc:NULL,
							'dipa_no' => ($post['dipa'] == "yes")?$post['dipa_no']:NULL,
							'dipa_doc' => ($post['dipa'] == "yes")?$dipa_doc:NULL,
							'bank_account_no' => ($post['bank_account'] == "yes")?$post['bank_account_no']:NULL,							 
							'ifsc_code' => ($post['bank_account'] == "yes")?$post['ifsc_code']:NULL,
							'bank_doc' => ($post['bank_account'] == "yes")?$bank_doc:NULL,

							'state'=> $post['state'], 
							'pincode'=> $post['pincode'], 
							'corraddress'=> $post['corraddress'], 
							'corr_state'=> $post['corr_state'], 
							'corr_pincode'=> $post['corr_pincode'], 
							'empanelled'=> $post['empanelled'], 
							'empanelled_desc'=> $empanelled_desc, 
							'sector' => $sector,
							'coresector'=>$post['coresector']
							);
			
					// check if record already exists for this login 
					$nes_login_id = $this->session->nes_login_id;
					$record = $this->master_model->getRecordByFieldValue('nes_basic_details','nes_login_id',$nes_login_id);
					if($record && $record['id']>0){ 
						$record_id = $record['id']; 
					} 
					if($action == "" or $action == NULL) $data_array['final_submit'] = '1';	 
					if($record_id>0){// already exists
						$data_array['updated_date'] = date('Y-m-d H:i:s');
						$data_array['updated_by_id'] = $this->session->nes_login_id;
						$update = $this->master_model->updateRecord('nes_basic_details',$data_array,array('id' => $record_id));
					}else{
						// insert data
						$first_submit = 1;
						$data_array['added_date'] = date('Y-m-d H:i:s');
						$data_array['added_by_id'] = $this->session->nes_login_id;
						$data_array['is_active'] = 1;
						$data_array['nes_login_id'] = $this->session->nes_login_id; 
						 
						$record_id = $this->master_model->insertRecord('nes_basic_details',$data_array,true); 
					}
					 
						
					 
					if(!empty($exp_insert_arr)){
						//find if any record already exist for this record_id
						$exp_ids = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('id')); 
						// soft delete all existing records for this id
						if($exp_ids){ 
							$exp_id = implode(',',array_column($exp_ids,'id')); 
							$this->master_model->updateRecord('nes_bd_experience',array('is_deleted'=>1,'deleted_date'=>date('Y-m-d H:i:s'),'deleted_by_id'=>$this->session->nes_login_id),'id in ('.$exp_id.')');
							//echo $this->db->last_query();exit;
						}
						// insert all submitted
						foreach($exp_insert_arr as $k => $v){
							$exp_insert_arr[$k]['basic_details_id'] = $record_id;
						}
						$this->master_model->insertBatch('nes_bd_experience', $exp_insert_arr); 
					}
					
					if($post['gst'] == "no" || $post['hsn_sac'] == "no"){
						 //find if any record already exist for this record_id
						$hsn_sac_ids = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('id')); 
						// soft delete all existing records for this id
						if($hsn_sac_ids){ 
							$hsn_sac_id = implode(',',array_column($hsn_sac_ids,'id')); 
							$this->master_model->updateRecord('nes_bd_hsn_sac',array('is_deleted'=>1,'deleted_date'=>date('Y-m-d H:i:s'),'deleted_by_id'=>$this->session->nes_login_id),'id in ('.$hsn_sac_id.')');
							//echo $this->db->last_query();exit;
						}
					}
					
					if($post['gst'] == "yes" && $post['hsn_sac'] == "yes" && !empty($hs_insert_arr)){
						//find if any record already exist for this record_id
						$hsn_sac_ids = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('id')); 
						// soft delete all existing records for this id
						if($hsn_sac_ids){ 
							$hsn_sac_id = implode(',',array_column($hsn_sac_ids,'id')); 
							$this->master_model->updateRecord('nes_bd_hsn_sac',array('is_deleted'=>1,'deleted_date'=>date('Y-m-d H:i:s'),'deleted_by_id'=>$this->session->nes_login_id),'id in ('.$hsn_sac_id.')');
							//echo $this->db->last_query();exit;
						}
						// insert all submitted
						foreach($hs_insert_arr as $k => $v){
							$hs_insert_arr[$k]['basic_details_id'] = $record_id;
						}
						$this->master_model->insertBatch('nes_bd_hsn_sac', $hs_insert_arr); 
					}

					//fifnacial details
		    	    $financial_year = !empty($_POST['financial_year'])?$_POST['financial_year']:array();
		            $basic_details_id = $record_id;
		    
		            if(!empty($financial_year))
		            {
		            	//$res = $this->master_model->deleteRecord('nes_bd_financial_details','basic_details_id',$basic_details_id);

		                for($i=0;$i<count($_POST['financial_year']);$i++){
		                  
		                    $inserted_multiple = array(
		                        'basic_details_id'   => $basic_details_id,
		                        'financial_year' =>  $this->input->post('financial_year['.$i.']'),
		                        'turn_over'     => $this->input->post('turn_over['.$i.']'),
		                        'net_worth'    => $this->input->post('net_worth['.$i.']'),
		                        'profit'    => $this->input->post('profit['.$i.']'),
		                        'added_date' => date('Y-m-d H:i:s'),
		    					'added_by_id' => $this->session->nes_login_id
		                    );
		                    $this->master_model->insertRecord("nes_bd_financial_details",$inserted_multiple);
		    
		                }
		            }
					//fianancial details end
					//send email
					if($action == "" or $action == NULL) 
					$this->send_email_on_submit();
					
				if ($this->db->trans_status() === FALSE || $error){
						$this->db->trans_rollback();
						$error = true; 
				 }else{
						$this->db->trans_commit();
						$status = "success"; 
						//send mail
						if(isset($first_submit) && $first_submit == 1){ 
							//send_registration_mail($record_id, 3);
						}
				}
			}
		}else{	
			$error = "true"; 
			$message = "Please enter correct details!"; 
			
			$errors['div-name'] =  form_error('name');
			$errors['div-nature'] =  form_error('nature'); 
			$errors['div-address'] =  form_error('address');
			$errors['div-email'] =  form_error('email');
			$errors['div-contact'] =  form_error('contact');
			
			$errors['div-pricontactname'] =  form_error('pricontactname');
			$errors['div-pricontactemail'] =  form_error('pricontactemail');
			$errors['div-pridesination'] =  form_error('pridesination');
			$errors['div-pricontactno'] =  form_error('pricontactno');
			$errors['div-seccontactname'] =  form_error('seccontactname');
			$errors['div-seccontactemail'] =  form_error('seccontactemail');
			$errors['div-secdesignation'] =  form_error('secdesignation');
			$errors['div-seccontact'] =  form_error('seccontact');
			
			$errors['div-pan-card-no'] =  form_error('pan_card_no');			 
			//$errors['div-aadhar-card-no'] =  form_error('aadhar_card_no');			 
			$errors['div-gst'] =  form_error('gst');
			$errors['div-gst-no'] =  form_error('gst_no');			 
			$errors['div-msme'] =  form_error('msme');
			$errors['div-msme-no'] =  form_error('msme_no');			 
			$errors['div-dipa'] =  form_error('dipa');
			$errors['div-dipa-no'] =  form_error('dipa_no');			 
			$errors['div-bank'] =  form_error('bank_account');			
			$errors['div-acc-no'] =  form_error('bank_account_no');
			$errors['div-ifsc'] =  form_error('ifsc_code');
			$errors['div-hsn-sac'] =  form_error('hsn_sac');  
			$errors['div-coresector'] =  form_error('coresector');
			$errors['div-sector'] =  form_error('sector[]');
			
			$errors['div-state'] =  form_error('state');
			$errors['div-pincode'] =  form_error('pincode');
			$errors['div-corraddress'] =  form_error('corraddress');
			$errors['div-corr_state'] =  form_error('corr_state');
			$errors['div-corr_pincode'] =  form_error('corr_pincode');
			$errors['div-empanelled'] =  form_error('empanelled');
			$errors['div-empanelled_desc'] =  form_error('empanelled_desc');

			$errors['div-year'] =  form_error('financial_year[]');
 			$errors['div-turn-over'] =  form_error('turn_over[]');
 			$errors['div-net-worth'] =  form_error('net_worth[]');
 			$errors['div-profit'] =  form_error('profit[]');


		}
		
		if($error){			 
			$message = (!$message)?"Please enter correct details!":$message; 
			$status = "error";			 
		}else{
			$status = "success";
			$pdflikn = '<a class="btn btn-info btn-sm" target="_blank" download href="'.base_url().'nes_empanelment_type/vendor_agency_generate_pdf/'.$record_id.'" >Download PDF</a>';
			$message = "Vendor Agency Details Submitted Successfully!  <br><br>".$pdflikn."<br><br>";
			if($action && $action == 'validate'){
				$message = "Validation successful!";
			}
		}
		
		$json = array(
                'status' => $status,
                'message' => $message,
				'errors' => $errors
            );
		$this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($json));
	} 

	
	public function vendor_individual()
	{
		if(has_form_access(4) === false){
			redirect('nes_empanelment/profile');
		} 
		$this->vertical_validation();
		
		$data['record'] = array();
		$data['sectors'] = $this->master_model->getRecords("nes_sector_master",array('is_deleted'=>0,'is_active'=>1)); 
		$data['states'] = $this->master_model->getRecords("states",array('country_id'=>'101'));
		$data['record'] = $this->master_model->getRecord("nes_basic_details", array('nes_login_id'=>$this->session->nes_login_id,'is_deleted'=>0));  
		if($data['record']&& $data['record']['id']){			  
			$data['record']['past_experience'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$data['record']['id'],'is_deleted'=>0),array('title','doc','designation','from_date','to_date'));
			$data['record']['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$data['record']['id'],'is_deleted'=>0),array('title','doc'));

			if($data['record']['sector']!=NULL){
				$data['record']['sector'] = explode(',',$data['record']['sector']);
			}		
			 
		}else{
			
			$login_data = $this->master_model->getRecord("nes_register", array('id'=>$this->session->nes_login_id,'is_deleted'=>0),array('name','email')); 
			$data['record']['name'] = $login_data['name'];
			$data['record']['email'] = $login_data['email'];
			 
		}	
		$data['middle_content'] = 'empanelment_type/vendor_individual';
		$this->load->view('front/common_view',$data);	
	}
	
	public function save_vendor_individual($action = NULL)
	{   
		$error = false; 
		$errors = array();
		$message = "";
		$first_submit = 0; 
		
		$this->vertical_validation();
		
		$post = $this->input->post();   
		$this->form_validation->set_rules('name', 'Name', 'trim|required'); 
		$this->form_validation->set_rules('org_name', 'Name of Organization', 'trim|required');
		$this->form_validation->set_rules('email', 'Email id', 'trim|required|valid_email');
		$this->form_validation->set_rules('contact', 'Mobile Number', 'trim|required|regex_match[/^[1-9]{1}[0-9]+/]');
		$this->form_validation->set_rules('address', 'Address', 'required');
		$this->form_validation->set_rules('coresector', 'Core Sector', 'required');
		$this->form_validation->set_rules('sector[]', 'Sector', 'required');

		$this->form_validation->set_rules('state', 'State', 'trim|required');
		$this->form_validation->set_rules('pincode', 'Pincode', 'trim|required');
		$this->form_validation->set_rules('corraddress', 'Correspondence Address', 'trim|required'); 
		$this->form_validation->set_rules('corr_state', 'Correspondence State', 'trim|required');
		$this->form_validation->set_rules('corr_pincode', 'Correspondence  Pincode', 'trim|required');
		$this->form_validation->set_rules('empanelled', 'Empanelled', 'trim|required');
		
		if($post && isset($post['empanelled']) && $post['empanelled'] == "yes")
		{
		    $this->form_validation->set_rules('empanelled_desc', 'empanelled desc', 'trim|required');
		}

		$this->form_validation->set_rules('pan_card_no', 'Pan card number', 'callback_is_pancard_valid|required');
		$this->form_validation->set_rules('aadhar_card_no', 'Aadhar card number', 'callback_is_aadhar_valid|required');
		$this->form_validation->set_rules('gst', 'GST', 'required');
		if($post && isset($post['gst']) && $post['gst'] == "yes"){
			$this->form_validation->set_rules('gst_no', 'GST number', 'callback_gst_valid');
			$this->form_validation->set_rules('hsn_sac', 'HSN/SAC', 'required');
		}
		$this->form_validation->set_rules('msme', 'MSME', 'required');
		if($post && isset($post['msme']) && $post['msme'] == "yes"){
			$this->form_validation->set_rules('msme_no', 'MSME number', 'required');
		}
		$this->form_validation->set_rules('dipa', 'DIPA', 'required');
		if($post && isset($post['dipa']) && $post['dipa'] == "yes"){
			$this->form_validation->set_rules('dipa_no', 'DIPA', 'required');
		}
		$this->form_validation->set_rules('bank_account', 'Bank account', 'required');
		if($post && isset($post['bank_account']) && $post['bank_account'] == "yes"){
			$this->form_validation->set_rules('bank_account_no', 'Bank account number', 'required');
			$this->form_validation->set_rules('ifsc_code', 'IFSC code', 'required');
		} 
		
		
		if($this->form_validation->run()){ 

			

			// check if record already exists for this login 
			$record_id = 0;
			$nes_login_id = $this->session->nes_login_id;
			$record = $this->master_model->getRecordByFieldValue('nes_basic_details','nes_login_id',$nes_login_id);
			if($record && $record['id']>0){ 
				$record_id = $record['id'];  
				//$record['past_experience'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('title','doc'));
				//$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('title','doc')); 			
			 
			}  
		
			$files = $_FILES;
			
			//PAN card
			//if(!$error){
				$pan_card_doc = NULL; 	
				if ($files && $files['pan_card_upload']['name']) {// if file exists 				 
					$config['file_name']     = 'pan_' . time();
					$config['upload_path']      = './assets/uploads/nes/vendor_individual/';
					$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
					//$config['max_size']         = '5000';							 
					$pan_upload_res  = $this->master_model->upload_file('pan_card_upload', $files, $config);
						 
					if (isset($pan_upload_res[0]) && !empty($pan_upload_res[0])) {
						$pan_card_doc = $pan_upload_res[0][0];  
					} else {
						$error = true;
						$errors['div-pan-card-upload'] = $pan_upload_res[1]; 
					} 
				}else{
					if($record_id>0){
						$pan_card_doc = $record['pan_card_doc'];
					}else{
						$error = true;
						$errors['div-pan-card-upload'] = "Please upload the document";
					}
					 
				}
			//}
			
			//Aadhar Card
			//if(!$error){
				$aadhar_card_doc = NULL; 	
				if ($files && $files['aadhar_card_upload']['name']) {// if file exists 				 
					$config['file_name']     = 'aadhar_' . time();
					$config['upload_path']      = './assets/uploads/nes/vendor_individual/';
					$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
					//$config['max_size']         = '5000';							 
					$aadhar_upload_res  = $this->master_model->upload_file('aadhar_card_upload', $files, $config);
						 
					if (isset($aadhar_upload_res[0]) && !empty($aadhar_upload_res[0])) {
						$aadhar_card_doc = $aadhar_upload_res[0][0];  
					} else {
						$error = true;
						$errors['div-aadhar-card-upload'] = $aadhar_upload_res[1]; 
					} 
				}else{
					if($record_id>0){
						$aadhar_card_doc = $record['aadhar_card_doc'];
					}else{
						$error = true;
						$errors['div-aadhar-card-upload'] = "Please upload the document"; 
					}
					
				}
			//}
			
			//GST
			$gst_doc = NULL; 
			//if(!$error){	
				if($post['gst'] == "yes"){
					if ($files && $files['gst_upload']['name']) {// if file exists 				 
						$config['file_name']     = 'gst_' . time();
						$config['upload_path']      = './assets/uploads/nes/vendor_individual/';
						$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						//$config['max_size']         = '5000';							 
						$gst_upload_res  = $this->master_model->upload_file('gst_upload', $files, $config);
							 
						if (isset($gst_upload_res[0]) && !empty($gst_upload_res[0])) {
							$gst_doc = $gst_upload_res[0][0];  
						} else {
							$error = true;
							$errors['div-gst-upload'] = $gst_upload_res[1]; 
						} 
					}else{
						if($record_id>0 && $record['gst_doc'] != NULL){
							$gst_doc = $record['gst_doc'];
						}else{
							$error = true;
							$errors['div-gst-upload'] = "Please upload the document"; 
						}	
						
					}
				}
			//}
			
			//MSME
			//if(!$error){
				$msme_doc = NULL; 	
				if($post['msme'] == "yes"){
					if ($files && $files['msme_upload']['name']) {// if file exists 				 
						$config['file_name']     = 'msme_' . time();
						$config['upload_path']      = './assets/uploads/nes/vendor_individual/';
						$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						//$config['max_size']         = '5000';							 
						$msme_upload_res  = $this->master_model->upload_file('msme_upload', $files, $config);
							 
						if (isset($msme_upload_res[0]) && !empty($msme_upload_res[0])) {
							$msme_doc = $msme_upload_res[0][0];  
						} else {
							$error = true;
							$errors['div-msme-upload'] = $msme_upload_res[1]; 
						} 
					}else{
						if($record_id>0 && $record['msme_doc'] != NULL){
							$msme_doc = $record['msme_doc'];
						}else{
							$error = true;
							$errors['div-msme-upload'] = "Please upload the document"; 
						}
						
					}
				}
			//}
			
			//DIPA
			//if(!$error){
				$dipa_doc = NULL; 	
				if($post['dipa'] == "yes"){
					if ($files && $files['dipa_upload']['name']) {// if file exists 				 
						$config['file_name']     = 'dipa_' . time();
						$config['upload_path']      = './assets/uploads/nes/vendor_individual/';
						$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						//$config['max_size']         = '5000';							 
						$dipa_upload_res  = $this->master_model->upload_file('dipa_upload', $files, $config);
							 
						if (isset($dipa_upload_res[0]) && !empty($dipa_upload_res[0])) {
							$dipa_doc = $dipa_upload_res[0][0];  
						} else {
							$error = true;
							$errors['div-dipa-upload'] = $dipa_upload_res[1]; 
						} 
					}else{
						if($record_id>0 && $record['dipa_doc'] != NULL){
							$dipa_doc = $record['dipa_doc'];
						}else{
							$error = true;
							$errors['div-dipa-upload'] = "Please upload the document";   
						}
						
					}
				}
			//}
			
			//Bank Account
			//if(!$error){
				$bank_doc = NULL; 	
				if($post['bank_account'] == "yes"){
					if ($files && $files['bank_upload']['name']) {// if file exists 				 
						$config['file_name']     = 'bank_' . time();
						$config['upload_path']      = './assets/uploads/nes/vendor_individual/';
						$config['allowed_types']    = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						//$config['max_size']         = '5000';							 
						$bank_upload_res  = $this->master_model->upload_file('bank_upload', $files, $config);
							 
						if (isset($bank_upload_res[0]) && !empty($bank_upload_res[0])) {
							$bank_doc = $bank_upload_res[0][0];  
						} else {
							$error = true;
							$errors['div-bank-upload'] = $bank_upload_res[1]; 
						} 
					}else{
						if($record_id>0 && $record['bank_doc'] != NULL){
							$bank_doc = $record['bank_doc'];
						}else{
							$error = true;
							$errors['div-bank-upload'] = "Please upload the document"; 
						} 
						
					}
				} 
			//}
			
			//Past experience 
			//if(!$error){
				$exp_title_arr = $this->input->post('experience_title');

				$designation_arr = $this->input->post('designation');
				$from_date_arr = $this->input->post('from_date');
				$to_date_arr = $this->input->post('to_date');

				$exp_hidden_arr = $this->input->post('experience_hidden');			 
				$exp_insert_arr = array();
				for($i = 0; $i < count($exp_title_arr); $i++){
					if(!$exp_title_arr[$i]['title']){
						$error = true;
						$errors['dynamic_exp'] = "Please enter the details"; 
						break;
					}
					if(!$designation_arr[$i]['title']){
						$error = true;
						$errors['dynamic_exp'] = "Please enter the details"; 
						break;
					}
					if(!$from_date_arr[$i]['title']){
						$error = true;
						$errors['dynamic_exp'] = "Please enter the details"; 
						break;
					}
					if(!$to_date_arr[$i]['title']){
						$error = true;
						$errors['dynamic_exp'] = "Please enter the details"; 
						break;
					}
					 $exp_sub_arr = array(); 
					 if($files['experience_upload']['name'][$i]){
						 $exp_file_arr =  array ('experience_upload' => array('name' => $files['experience_upload']['name'][$i],
								'type' =>$files['experience_upload']['type'][$i],
								'tmp_name' =>$files['experience_upload']['tmp_name'][$i],
								'error' =>$files['experience_upload']['error'][$i],
								'size' => $files['experience_upload']['size'][$i]));
					
						$config = array();
						$config['upload_path'] 	 = './assets/uploads/nes/vendor_individual/';
						
						$config['allowed_types'] = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						
						$config['file_name'] = 'exp_'.$i.time();
						//$config['max_size']         = '5000';							 
						$exp_upload_res  = $this->master_model->upload_file('experience_upload', $exp_file_arr, $config);
						if (isset($exp_upload_res[0]) && !empty($exp_upload_res[0])) {
							$exp_doc = $exp_upload_res[0][0]; 						
						} else {
							$error = true;
							$errors['dynamic_exp'] = $exp_upload_res[1]; 
							break;
						} 	  
					 }else{
						//if($record_id>0 && $record['past_experience'][$i]){
						if(isset($exp_hidden_arr[$i]) && $exp_hidden_arr[$i]['doc']){
							$exp_doc = $exp_hidden_arr[$i]['doc'];
						}else{
							$error = true;
							$errors['dynamic_exp'] = "Please upload the document of".$exp_title_arr[$i]['title'];
							break;
						} 
					 }
					$exp_sub_arr['doc']  = $exp_doc; 
					$exp_sub_arr['title']  = $exp_title_arr[$i]['title']; 

					$exp_sub_arr['designation']  = $designation_arr[$i]['title']; 
					$exp_sub_arr['from_date']  = $from_date_arr[$i]['title']; 
					$exp_sub_arr['to_date']  = $to_date_arr[$i]['title']; 

					$exp_sub_arr['added_date'] = date('Y-m-d H:i:s');
					$exp_sub_arr['added_by_id'] = $this->session->nes_login_id;
					$exp_sub_arr['is_active'] = 1;  
					array_push($exp_insert_arr,$exp_sub_arr);
				}
			//}			
			
			//HSN/SAC 
			//if(!$error){
			if($post['gst'] == "yes" && $post['hsn_sac'] == "yes"){
				$hs_title_arr = $this->input->post('hsn_sac_title'); 
				$hs_hidden_arr = $this->input->post('hsn_sac_hidden'); 
				
				$hs_insert_arr = array();
				for($i = 0; $i < count($hs_title_arr); $i++){
					if(!$hs_title_arr[$i]['title']){
						$error = true;
						$errors['dynamic_hsn_sac'] = "Please enter the details"; 
						break;
					}
					 $hs_sub_arr = array();  
					 if($files['hsn_sac_upload']['name'][$i]){						 
						$hs_file_arr =  array ('hsn_sac_upload' => array('name' => $files['hsn_sac_upload']['name'][$i],
							'type' =>$files['hsn_sac_upload']['type'][$i],
							'tmp_name' =>$files['hsn_sac_upload']['tmp_name'][$i],
							'error' =>$files['hsn_sac_upload']['error'][$i],
							'size' => $files['hsn_sac_upload']['size'][$i]));
						
						$config = array();
						$config['upload_path'] 	 = './assets/uploads/nes/vendor_individual/';
						
						$config['allowed_types'] = 'jpeg|jpg|png|JPG|JPEG|PNG|pdf|PDF|doc|docx|xls|xlsx';
						
						$config['file_name'] = 'hs_'.$i.time();
						//$config['max_size']         = '5000';							 
						$hs_upload_res  = $this->master_model->upload_file('hsn_sac_upload', $hs_file_arr, $config);
						if (isset($hs_upload_res[0]) && !empty($hs_upload_res[0])) {
							$hsn_sac_doc = $hs_upload_res[0][0]; 						
						} else {
							$error = true;
							$errors['dynamic_hsn_sac'] = $hs_upload_res[1]; 
							break;
						} 	  
					 }else{
						//if($record_id>0 && $record['hsn_sac'][$i]){
						if(isset($hs_hidden_arr[$i]) && $hs_hidden_arr[$i]['doc']){
							$hsn_sac_doc = $hs_hidden_arr[$i]['doc'];
						}else{
							$error = true;
							$errors['dynamic_hsn_sac'] = 	"Please upload the document of ".$hs_title_arr[$i]['title'];
							break;
						} 
					 }
					$hs_sub_arr['doc']  = $hsn_sac_doc; 
					$hs_sub_arr['title']  = $hs_title_arr[$i]['title']; 
					$hs_sub_arr['added_date'] = date('Y-m-d H:i:s');
					$hs_sub_arr['added_by_id'] = $this->session->nes_login_id;
					$hs_sub_arr['is_active'] = 1;  
					array_push($hs_insert_arr,$hs_sub_arr);
				}
			} 
		//}
            $empanelled_desc='';
			if($post['empanelled']=='yes'){	
					if(!isset($post['empanelled_desc']) or $post['empanelled_desc']=='')
					{
						$error = true;
						$errors['div-empanelled_desc'] = "Please enter description"; 
					}
					else
					{
					    $empanelled_desc = $post['empanelled_desc'];
					}
				}
			
			if($error == false && $action != "validate"){
				$this->db->trans_begin();
				$sector = implode(',',$post['sector']);
				
				$login_data = $this->master_model->getRecord("nes_register", array('id'=>$this->session->nes_login_id,'is_deleted'=>0),array('name','email')); 
                $post['name'] = $login_data['name'];
                $post['email'] = $login_data['email'];
				
					$data_array = array(
							'name' => $post['name'], 

							'org_name'=> $post['org_name'], 
							'state'=> $post['state'], 
							'pincode'=> $post['pincode'], 
							'corraddress'=> $post['corraddress'], 
							'corr_state'=> $post['corr_state'], 
							'corr_pincode'=> $post['corr_pincode'], 
							'empanelled'=> $post['empanelled'], 
							'empanelled_desc'=> $empanelled_desc, 
							'coresector' => $post['coresector'],
							'sector' => $sector,
							'email' => $post['email'],
							'address' => $post['address'],
							'phone' => $post['contact'], 
							'pan_card_no' => $post['pan_card_no'],
							'pan_card_doc' => $pan_card_doc,
							'aadhar_card_no' => $post['aadhar_card_no'],
							'aadhar_card_doc' => $aadhar_card_doc,							
							'gst_no' => ($post['gst'] == "yes")?$post['gst_no']:NULL,
							'gst_doc' => ($post['gst'] == "yes")?$gst_doc:NULL,
							'msme_no' => ($post['msme'] == "yes")?$post['msme_no']:NULL,
							'msme_doc' => ($post['msme'] == "yes")?$msme_doc:NULL,
							'dipa_no' => ($post['dipa'] == "yes")?$post['dipa_no']:NULL,
							'dipa_doc' => ($post['dipa'] == "yes")?$dipa_doc:NULL,
							'bank_account_no' => ($post['bank_account'] == "yes")?$post['bank_account_no']:NULL,							 
							'ifsc_code' => ($post['bank_account'] == "yes")?$post['ifsc_code']:NULL,
							'bank_doc' => ($post['bank_account'] == "yes")?$bank_doc:NULL 
							);
			
					// check if record already exists for this login 
					$nes_login_id = $this->session->nes_login_id;
					$record = $this->master_model->getRecordByFieldValue('nes_basic_details','nes_login_id',$nes_login_id);
					if($record && $record['id']>0){ 
						$record_id = $record['id']; 
					} 

					if($action == "" or $action == NULL) $data_array['final_submit'] = '1';	

					if($record_id>0){// already exists
						$data_array['updated_date'] = date('Y-m-d H:i:s');
						$data_array['updated_by_id'] = $this->session->nes_login_id;
						$update = $this->master_model->updateRecord('nes_basic_details',$data_array,array('id' => $record_id));
					}else{
						// insert data
						$first_submit = 1;
						$data_array['added_date'] = date('Y-m-d H:i:s');
						$data_array['added_by_id'] = $this->session->nes_login_id;
						$data_array['is_active'] = 1;
						$data_array['nes_login_id'] = $this->session->nes_login_id; 
						 
						$record_id = $this->master_model->insertRecord('nes_basic_details',$data_array,true); 
					}
					  
					 
					if(!empty($exp_insert_arr)){
						//find if any record already exist for this record_id
						$exp_ids = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('id')); 
						// soft delete all existing records for this id
						if($exp_ids){ 
							$exp_id = implode(',',array_column($exp_ids,'id')); 
							$this->master_model->updateRecord('nes_bd_experience',array('is_deleted'=>1,'deleted_date'=>date('Y-m-d H:i:s'),'deleted_by_id'=>$this->session->nes_login_id),'id in ('.$exp_id.')');
							//echo $this->db->last_query();exit;
						}
						// insert all submitted
						foreach($exp_insert_arr as $k => $v){
							$exp_insert_arr[$k]['basic_details_id'] = $record_id;
						}
						$this->master_model->insertBatch('nes_bd_experience', $exp_insert_arr); 
					}
					
					if($post['gst'] == "no" || $post['hsn_sac'] == "no"){
						  //find if any record already exist for this record_id
						$hsn_sac_ids = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('id')); 
						// soft delete all existing records for this id
						if($hsn_sac_ids){ 
							$hsn_sac_id = implode(',',array_column($hsn_sac_ids,'id')); 
							$this->master_model->updateRecord('nes_bd_hsn_sac',array('is_deleted'=>1,'deleted_date'=>date('Y-m-d H:i:s'),'deleted_by_id'=>$this->session->nes_login_id),'id in ('.$hsn_sac_id.')');
							//echo $this->db->last_query();exit;
						}
					}
					
					if($post['gst'] == "yes" && $post['hsn_sac'] == "yes" && !empty($hs_insert_arr)){
						//find if any record already exist for this record_id
						$hsn_sac_ids = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$record_id,'is_deleted'=>0),array('id')); 
						// soft delete all existing records for this id
						if($hsn_sac_ids){ 
							$hsn_sac_id = implode(',',array_column($hsn_sac_ids,'id')); 
							$this->master_model->updateRecord('nes_bd_hsn_sac',array('is_deleted'=>1,'deleted_date'=>date('Y-m-d H:i:s'),'deleted_by_id'=>$this->session->nes_login_id),'id in ('.$hsn_sac_id.')');
							//echo $this->db->last_query();exit;
						}
						// insert all submitted
						foreach($hs_insert_arr as $k => $v){
							$hs_insert_arr[$k]['basic_details_id'] = $record_id;
						}
						$this->master_model->insertBatch('nes_bd_hsn_sac', $hs_insert_arr); 
					}
					//send email
					if($action == "" or $action == NULL) 
					$this->send_email_on_submit();

				if ($this->db->trans_status() === FALSE || $error){
						$this->db->trans_rollback();
						$error = true;
						//$this->session->set_flashdata('nes_va_error','Something went wrong! Please try again.');
						 
				 }else{
						$this->db->trans_commit();
						$status = "success";
						//send mail
						if(isset($first_submit) && $first_submit == 1){
							//send_registration_mail($record_id, 4);
						}
						//$this->session->set_flashdata('nes_va_success','Registration successful!'); 
				}
			}
		}else{	
			$error = "true"; 
			$message = "Please enter correct details!"; 
			
			$errors['div-name'] =  form_error('name'); 
			$errors['div-org_name'] =  form_error('org_name'); 
			$errors['div-address'] =  form_error('address');
			$errors['div-coresector'] =  form_error('coresector');
			$errors['div-sector'] =  form_error('sector[]');
			
			$errors['div-state'] =  form_error('state');
			$errors['div-pincode'] =  form_error('pincode');
			$errors['div-corraddress'] =  form_error('corraddress');
			$errors['div-corr_state'] =  form_error('corr_state');
			$errors['div-corr_pincode'] =  form_error('corr_pincode');
			$errors['div-empanelled'] =  form_error('empanelled');
			$errors['div-empanelled_desc'] =  form_error('empanelled_desc');

			$errors['div-email'] =  form_error('email');
			$errors['div-contact'] =  form_error('contact');
			$errors['div-pan-card-no'] =  form_error('pan_card_no');			 
			$errors['div-aadhar-card-no'] =  form_error('aadhar_card_no');			 
			$errors['div-gst'] =  form_error('gst');
			$errors['div-gst-no'] =  form_error('gst_no');			 
			$errors['div-msme'] =  form_error('msme');
			$errors['div-msme-no'] =  form_error('msme_no');			 
			$errors['div-dipa'] =  form_error('dipa');
			$errors['div-dipa-no'] =  form_error('dipa_no');			 
			$errors['div-bank'] =  form_error('bank_account');			
			$errors['div-acc-no'] =  form_error('bank_account_no');
			$errors['div-ifsc'] =  form_error('ifsc_code');
			$errors['div-hsn-sac'] =  form_error('hsn_sac'); 
			
			
		}
		
		if($error){			 
			$message = (!$message)?"Please enter correct details!":$message; 
			$status = "error";			 
		}else{
			$status = "success";
			$pdflikn = '<a class="btn btn-info btn-sm" target="_blank" download href="'.base_url().'nes_empanelment_type/vendor_individual_generate_pdf/'.$record_id.'" >Download PDF</a>';
			$message = "Vendor Individual Details Submitted Successfully!  <br><br>".$pdflikn."<br><br>";
			if($action && $action == 'validate'){
				$message = "Validation successful!";
			}
		}
		
		$json = array(
                'status' => $status,
                'message' => $message,
				'errors' => $errors
            );
		$this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($json));
	} 
	
	    public function remove_educ()
    {
        
        $arr_data = array();
        $id=$this->input->post('button_id');
     
        $this->db->where('eduid',$id);
        $this->db->where('userid',$this->session->nes_login_id);
        $arr_data  = $this->master_model->getRecords('nabcons_nes_user_educational_details'); 

        $str = '';

        if(sizeof($arr_data)>0)
        {
            $res = $this->master_model->deleteRecord('nabcons_nes_user_educational_details','eduid',$id);

            if($res)
            {
                $str = "success";
            }
             
        }
        else
        {
            $str = "error";
        }
        echo $str;
             
        
        
    }

     public function remove_lang()
    {
        
        $arr_data = array();
        $id=$this->input->post('button_id');
     
        $this->db->where('langid',$id);
        $this->db->where('userid',$this->session->nes_login_id);
        $arr_data  = $this->master_model->getRecords('nabcons_nes_user_fluency_languages'); 

        $str = '';

        if(sizeof($arr_data)>0)
        {
            $res = $this->master_model->deleteRecord('nabcons_nes_user_fluency_languages','langid',$id);

            if($res)
            {
                $str = "success";
            }
             
        }
        else
        {
            $str = "error";
        }
        echo $str;
             
        
        
    }
    
    
    public function remove_financials()
    {
        
        $arr_data = array();
        $id=$this->input->post('button_id');
     
        $this->db->where('id',$id);
        //$this->db->where('basic_details_id',$this->session->nes_login_id);
        
        $this->db->where('added_by_id',$this->session->nes_login_id);
        $arr_data  = $this->master_model->getRecords('nes_bd_financial_details'); 

        $str = '';

        if(sizeof($arr_data)>0)
        {
            $res = $this->master_model->deleteRecord('nes_bd_financial_details','id',$id);

            if($res)
            {
                $str = "success";
            }
             
        }
        else
        {
            $str = "error";
        }
        echo $str;
             
        
        
    }
    
    public function remove_manpower()
    {
        
        $arr_data = array();
        $id=$this->input->post('button_id');
     
        $this->db->where('id',$id);
        //$this->db->where('basic_details_id',$this->session->nes_login_id);
        $this->db->where('added_by_id',$this->session->nes_login_id);
        $arr_data  = $this->master_model->getRecords('nabcons_nes_bd_manpower_details'); 

        $str = '';

        if(sizeof($arr_data)>0)
        {
            $res = $this->master_model->deleteRecord('nabcons_nes_bd_manpower_details','id',$id);

            if($res)
            {
                $str = "success";
            }
             
        }
        else
        {
            $str = "error";
        }
        echo $str;
             
        
        
    }
    
    
    public function remove_name_of_assignment()
    {
        
        $arr_data = array();
        $id=$this->input->post('button_id');
     
        $this->db->where('id',$id);
        //$this->db->where('basic_details_id',$this->session->nes_login_id);
        $this->db->where('added_by_id',$this->session->nes_login_id);
        $arr_data  = $this->master_model->getRecords('nabcons_nes_bd_name_of_assignment_details'); 

        $str = '';

        if(sizeof($arr_data)>0)
        {
            $res = $this->master_model->deleteRecord('nabcons_nes_bd_name_of_assignment_details','id',$id);

            if($res)
            {
                $str = "success";
            }
             
        }
        else
        {
            $str = "error";
        }
        echo $str;
             
        
        
    }
    
    
	 public function is_aadhar_valid($number)
	{
	    $valid = is_aadhar_valid($number);  
		if ($valid == 1) {
			return true;
		}    
	   $this->form_validation->set_message('is_aadhar_valid', 'The aadhar card number is not valid');
	   return false;
	}
	
	public function is_pancard_valid($number)
	{
	    if($number=='')
	    {
	        $this->form_validation->set_message('is_pancard_valid', 'Pan number is required.');
	   		return false;
	    }
	    else
	    {
    	  	$valid = false; 
    		$pattern = '/^([a-zA-Z]){5}([0-9]){4}([a-zA-Z]){1}?$/';
    		$result = preg_match($pattern, $number);
    		if ($result) {
    			$findme = ucfirst(substr($number, 3, 1));
    			$mystring = 'CPHFATBLJG';
    			$pos = strpos($mystring, $findme);
    			if ($pos === false) {
    				$valid = false;
    			} else {
    				$valid = true;
    			}
    		} 
		
    		if($valid == true){
    			return true;
    		}else{
    			$this->form_validation->set_message('is_pancard_valid', 'The pan card number is not valid');
    	   		return false;
    		}
	    }
	   
	}
	public function getCSRFToken()
	{
	    $this->vertical_validation();
	    echo $this->security->get_csrf_hash().'***1';
	}
	
	public function getSectors()
	{
		if(!empty($this->input->post("val"))) 
		{
		    $html='<select name="sector[]" id="sector" class="form-control requireds validate" multiple="multiple">';
		    $this->db->where('id!='.$this->input->post("val"));
			$sub_elements = $this->master_model->getRecords("nes_sector_master",array('is_deleted'=>0,'is_active'=>1)); 
			foreach($sub_elements as $sub_element)
			{
			    $html.='<option value="'.$sub_element['id'].'">'.$sub_element['title'].'</option>';
			}
			$html.='</select>';
			echo $html;
		}
		else
		{
		    $html='<select name="sector[]" id="sector" class="form-control requireds validate" multiple="multiple">';
			$sub_elements = $this->master_model->getRecords("nes_sector_master",array('is_deleted'=>0,'is_active'=>1)); 
			foreach($sub_elements as $sub_element)
			{
			    $html.='<option value="'.$sub_element['id'].'">'.$sub_element['title'].'</option>';
			}
			$html.='</select>';
			echo $html; 
		}
	}
	
	public function send_email_on_submit()
	{
        $result = $this->master_model->getRecord('nabcons_nes_basic_details',array('nes_login_id' => $this->session->nes_login_id));
        if($result['send_email']==0)
        {
            $result_e = $this->master_model->getRecord('nes_register',array('id'=>$this->session->nes_login_id,'is_active' => 1,'is_deleted' => 0));
            if($result_e)
            {
                //send email
    		    $msg = "Dear ".$result_e['name'].", <br> 
							 
							Welcome to <b>NABCONS Empanelment System</b>!<br><br>
							Your request for empanelment is successfully sent to NABCONS Team. <br><br>							
						
							Thanks and Regards,<br>
							NABCONS";
    			   
    			$info_arr = array('from'=>$this->config->item('from_email'),
              				'to'=>$result_e['email'],
              				'subject'=> 'NABCONS - Welcome to NABCONS Empanelment System',
              				'message'=>$msg); 
                $this->emailsending->sendmail($info_arr);
              		
              	$update = $this->master_model->updateRecord('nabcons_nes_basic_details',array('send_email'=>1),array('nes_login_id' => $this->session->nes_login_id));
    
            }
        }
	    
	}
	
	public function vertical_validation()
	{
	    $result = $this->master_model->getRecord('nabcons_nes_basic_details',array('nes_login_id' => $this->session->nes_login_id));
        if(isset($result) && $result['vertical_status']!="" && $result['vertical_status']!='Pending')
        {
            $this->session->sess_destroy();
            redirect(base_url().'nes_empanelment');
            exit;
        }
	}
	
	//=============pdf generation
	
	public function consultant_individual_generate_pdf()
	{
	    $this->load->library('pdf');
		$idx = $this->uri->segment(3);
		$id = $this->uri->segment(3);
		if($id=='')
		{
			$result = $this->master_model->getRecord('nabcons_nes_basic_details',array('nes_login_id' => $this->session->nes_login_id));
			$id = $result['id'];
		}
		$record = array(); 
		$fields = "nes_basic_details.*,nes_area_expertise_master.title as area_of_expertise";
		$this->db->join("nes_area_expertise_master", 'nes_area_expertise_master.id = nes_basic_details.area_of_expertise','left'); 	 
		$record =  $this->master_model->getRecord("nes_basic_details",array("nes_basic_details.id"=>$id),$fields);
		
		$record['coresectors'] =''; 
		if($id && $id>0){
		    if($record['coresector']!=NULL && is_numeric($record['coresector'])){
				$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$record['coresector'].")", "nes_sector_master.title" ); 				 
				$record['coresectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
			} 
		    
			if($record['sector']!=NULL){
				$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$record['sector'].")", "nes_sector_master.title" ); 				 
				$record['sectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
			} 
		
			$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['experience_arr'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['language'] = $this->master_model->getRecords("nabcons_nes_user_fluency_languages", array('userid'=>$record['nes_login_id']));
			$record['education'] = $this->master_model->getRecords("nes_bd_education", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['computer_proficiency'] = $this->master_model->getRecords("nes_bd_computer_proficiency", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['awards'] = $this->master_model->getRecords("nes_bd_awards", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['educational_details'] = $this->master_model->getRecords("nabcons_nes_user_educational_details", array('userid'=>$record['nes_login_id']));
		}

		//echo "<pre>";
		// print_r($record);die;

		$this->arr_view_data['records'] = $record;

		$html = $this->load->view('front/empanelment_type/pdf/consultant_individual_pdf_view',$this->arr_view_data, true);
		
		 

		

		if($idx=='')
		{
			echo $html; 
		}

		if($idx>0)
		{
			$name = 'Consultant_Individual';
			$this->pdf->createPDF($html, $name, TRUE);
	        echo '1';
		}
		
		//redirect(base_url().'nes_empanelment/profile');
        //echo '1'; 

	    // $this->pdf->set_paper('A4', 'portrait');
	    // $this->pdf->loadHtml($html);

	    // $this->pdf->render();
	    //$this->pdf->stream($name.".pdf",array('Attachment'=>true));
	    // $output =  $this->pdf->output();

	    // $this->pdf->stream($name,array('Attachment'=>1));
	}

	public function consultant_agency_generate_pdf()
	{
	    $this->load->library('pdf');
		$idx = $this->uri->segment(3);
		$id = $this->uri->segment(3);
		if($id=='')
		{
			$result = $this->master_model->getRecord('nabcons_nes_basic_details',array('nes_login_id' => $this->session->nes_login_id));
			$id = $result['id'];
		}
		$record = array(); 		 
		$record =  $this->master_model->getRecord("nes_basic_details",array("id"=>$id));
		 
		if($id && $id>0){ 
			if($record['sector']!=NULL){
				$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$record['sector'].")", "nes_sector_master.title" ); 				 
				$record['sectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
			} 
		
			$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$id,'is_deleted'=>0)); 
			$record['awards'] = $this->master_model->getRecords("nes_bd_awards", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['assignments'] = $this->master_model->getRecords("nes_bd_assignments", array('basic_details_id'=>$id,'is_deleted'=>0)); 
			$record['qualification'] = $this->master_model->getRecords("nes_bd_qualification", array('basic_details_id'=>$id,'is_deleted'=>0)); 
			
			$record['financial_details'] = $this->master_model->getRecords("nabcons_nes_bd_financial_details", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['assignment_details'] = $this->master_model->getRecords("nabcons_nes_bd_name_of_assignment_details", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['manpower_details'] = $this->master_model->getRecords("nabcons_nes_bd_manpower_details", array('basic_details_id'=>$id,'is_deleted'=>0));
		}

		// echo "<pre>";
		// print_r($record);die;

		$this->arr_view_data['records'] = $record;

		$html = $this->load->view('front/empanelment_type/pdf/consultant_agency_pdf_view',$this->arr_view_data, true);

		 

        if($idx=='')
		{
			echo $html; 
		}

		if($idx>0)
		{
			$name = 'Consultant_Agency';
			$this->pdf->createPDF($html,$name,TRUE);
	        echo '1';
		}

	    // $this->pdf->set_paper('A4', 'portrait');
	    // $this->pdf->loadHtml($html);

	    // $this->pdf->render();
	    //$this->pdf->stream($name.".pdf",array('Attachment'=>true));
	    // $output =  $this->pdf->output();

	    // $this->pdf->stream($name,array('Attachment'=>1));
	}

	public function vendor_agency_generate_pdf()
	{
	    $this->load->library('pdf');
		$idx = $this->uri->segment(3);
		$id = $this->uri->segment(3);
		if($id=='')
		{
			$result = $this->master_model->getRecord('nabcons_nes_basic_details',array('nes_login_id' => $this->session->nes_login_id));
			$id = $result['id'];
		}
		$record = array();  	 
		$record =  $this->master_model->getRecord("nes_basic_details",array("id"=>$id));
		if($id && $id>0){
			$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['experience'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['financials'] = $this->master_model->getRecords("nabcons_nes_bd_financial_details", array('basic_details_id'=>$id,'is_deleted'=>0));
			
		}
		$record['coresectors'] =''; 
		if($record['coresector']!=NULL){
				$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$record['coresector'].")", "nes_sector_master.title" ); 				 
				$record['coresectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
		}

		$this->db->where('id in ('.$record['sector'].')');
		$sector_master =$this->master_model->getRecords("nes_sector_master",'', 'title');
		
        $this->arr_view_data['sector_master']       = $sector_master;

		// echo "<pre>";
		// print_r($record);die;

		$this->arr_view_data['records'] = $record;

		$html = $this->load->view('front/empanelment_type/pdf/vendor_agency_pdf_view',$this->arr_view_data, true);

		

        if($idx=='')
		{
			echo $html; 
		}

		if($idx>0)
		{
			$name = 'Vendor_Agency';
			$this->pdf->createPDF($html, $name, TRUE);
	        echo '1'; 
		}

	    // $this->pdf->set_paper('A4', 'portrait');
	    // $this->pdf->loadHtml($html);

	    // $this->pdf->render();
	    //$this->pdf->stream($name.".pdf",array('Attachment'=>true));
	    // $output =  $this->pdf->output();

	    // $this->pdf->stream($name,array('Attachment'=>1));
	}

	public function vendor_individual_generate_pdf()
	{
	    $this->load->library('pdf');
	    $idx = $this->uri->segment(3);
		$id = $this->uri->segment(3);
		if($id=='')
		{
			$result = $this->master_model->getRecord('nabcons_nes_basic_details',array('nes_login_id' => $this->session->nes_login_id));
			$id = $result['id'];
		}
		$record = array();  	 
		$record =  $this->master_model->getRecord("nes_basic_details",array("id"=>$id));
		if($id && $id>0){
			$record['hsn_sac'] = $this->master_model->getRecords("nes_bd_hsn_sac", array('basic_details_id'=>$id,'is_deleted'=>0));
			$record['experience'] = $this->master_model->getRecords("nes_bd_experience", array('basic_details_id'=>$id,'is_deleted'=>0));
		}
		$record['coresectors'] =''; 
		if($record['coresector']!=NULL){
				$sectors = $this->master_model->getRecordsByString("nes_sector_master","id in (".$record['coresector'].")", "nes_sector_master.title" ); 				 
				$record['coresectors'] =  ($sectors)?implode(",",array_column($sectors,'title')):"";
		} 

		// echo "<pre>";
		// print_r($record);die;

		$this->arr_view_data['records'] = $record;

		$html = $this->load->view('front/empanelment_type/pdf/vendor_individual_pdf_view',$this->arr_view_data, true);

		if($idx=='')
		{
			echo $html; 
		}

		if($idx>0)
		{
			$name = 'Vendor_Individual';
			$this->pdf->createPDF($html, $name, TRUE);
			echo '1'; 
		}
        
 
	}
	
	  
}