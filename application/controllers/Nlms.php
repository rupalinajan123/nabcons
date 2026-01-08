<?php 
//   Controller for: nlms page
// Author: Satish Aurange
// last updated : 29-10-2020 
defined('BASEPATH') OR exit('No direct script access allowed');

class Nlms extends CI_Controller {
	 
	function __construct() {

        parent::__construct();
        $this->load->helper('captcha');
	 }
	
	public function index()
	{ 
		$data = array('middle_content' =>'index');
		$this->load->view('front/common_view',$data);	
	}
	
	public function ch_lang()
	{
			$currunt=$this->input->post('lan');

			if($currunt=="EN")
			{
				$this->session->set_userdata('nabcons_site_language', 'EN');
			}
			else
			{
				$this->session->set_userdata('nabcons_site_language', 'HI');
			}
			echo $this->session->userdata('nabcons_site_language');		exit;
	}
	
 
	// Last Updated 23-10-2020
	public function internaluserlead()
	{
	   //$this->load->view('front/internallead');
		$aData['msg'] = '';
		if(isset($_POST['submit']))
		{

            $this->form_validation->set_rules('name', 'Name','required');
    	    $this->form_validation->set_rules('emailid', 'Email','required');
    	    $this->form_validation->set_rules('mobile', 'Mobile Number','required');
    	    $this->form_validation->set_rules('source_of_lead', 'Source of Lead','required');
    	    $this->form_validation->set_rules('lead_description', 'Lead Description','required');
    	    $this->form_validation->set_rules('type_of_lead', 'Type of Lead','required');
    	    $this->form_validation->set_rules('area_of_operation', 'Area of Operation','required');
	  
			
			if($this->form_validation->run() == FALSE)
			{
			    $this->internaluserlead();
			}
			else
			{
			 	$inputCaptcha = $this->input->post('captcha');
                $sessCaptcha = $this->session->userdata('captchaCode');    
 				
				if($inputCaptcha == $sessCaptcha)
				{
				    $file_name     = $_FILES['document']['name'];
                    $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');
    
                    if($file_name!="")
                    {               
                        $ext = explode('.',$_FILES['document']['name']); 
                        $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];
    
                        if(!in_array($ext[1],$arr_extension))
                        {
                            $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                            redirect(base_url().'nlms/internaluserlead');
                            //redirect($this->module_url_path);  
                        }
                    }
                    $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);
    
                    $config['upload_path']   = './uploads/leads/internal/';
                    $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
                    $config['max_size']      = '10000';
                    $config['file_name']     =  $file_name_to_dispaly;
                    $config['overwrite']     =  TRUE;
    
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
    
                    if(!$this->upload->do_upload('document'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        //redirect($this->module_url_path);  
						redirect('nlms/internaluserlead');
                    }
    
                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }
    
                    else
                    {
                        $filename = $this->input->post('document',TRUE);
                    }
                    
                    
                    $arr_insert = array('name'   => trim($this->input->post('name')),
    						  'emailid'   => trim($this->input->post('emailid')),
    						  'mobile'   => trim($this->input->post('mobile')),
							  'leadtype' => 1,
    						  'type_of_lead'   => trim($this->input->post('type_of_lead')),
    						  'source_of_lead'   => trim($this->input->post('source_of_lead')),
    						  'sectors_or_area_of_operation'   => trim($this->input->post('area_of_operation')),
    						  'source_of_lead'   => trim($this->input->post('source_of_lead')),
    						  //'type_of_service'   => trim($this->input->post('type_of_service')),
    						  'lead_description'   => trim($this->input->post('lead_description')),
    						  'document'   => $filename,
    	  					  'link'   => trim($this->input->post('link')));
                               //$banner = $this->master_model->insertRecord('nabcons_internaluserlead',$arr_insert);
       			 			$banner = $this->master_model->insertRecord('nabcons_leads',$arr_insert);
       			            $this->session->set_flashdata('success_message',"Lead added successfully.");
       			            redirect(base_url().'nlms/internaluserlead');
				}
				else
				{ 
                	$aData['msg'] = 'Please Add Valid Captcha';
                }
            }
		}
		 
		 $config = array(
            'img_path'      => 'captcha_images/',
            'img_url'       => base_url().'captcha_images/',
            'img_width'     => '170',
            'img_height'    => 30,
            'word_length'   => 4,
            'font_size'     => 18,
            'colors' => array(
			    'background' => array(186, 212, 237),
			    'border' => array(162, 171, 186),
			    'text' => array(5, 32, 77),
			    'grid' => array(151, 173, 196)
			  )
		);
		$captcha = create_captcha($config);
		
        // Unset previous captcha and store new captcha word
        $this->session->unset_userdata('captchaCode');
        $this->session->set_userdata('captchaCode',$captcha['word']);
       // echo $this->session->userdata('captchaCode');
        // Send captcha image to view
		$_SESSION['captcha']= $captcha['word'];
		$aData['captchaImg'] = $captcha['image'];
		$this->load->view('front/nlms/internallead',$aData);
		//$this->load->view('admin/login',$aData);
	}
	
	
	
	
	public function refresh(){
        // Captcha configuration
        $config = array(
            'img_path'      => './captcha_images/',
            'img_url'       => base_url().'captcha_images/',
            'img_width'     => '170',
            'img_height'    => 30,
            'word_length'   => 4,
            'font_size'     => 17,
            'colors' => array(
			    'background' => array(186, 212, 237),
			    'border' => array(162, 171, 186),
			    'text' => array(5, 32, 77),
			    'grid' => array(151, 173, 196)
			  )
        );
        $captcha = create_captcha($config);
        
        // Unset previous captcha and store new captcha word
        $this->session->unset_userdata('captchaCode');
        $this->session->set_userdata('captchaCode',$captcha['word']);
        
        // Display captcha image
        echo $captcha['image'];
    }	
	
	
	// Developed: Satish Aurange
	// Last Updated 23-10-2020
	public function externaluserlead()
	{
		$aData['msg'] = '';
		if(isset($_POST['submit']))
		{
		    
			$aData['error'] = '';
		    $this->form_validation->set_rules('name', 'Name','required');
    	    $this->form_validation->set_rules('emailid', 'Email','required');
    	    $this->form_validation->set_rules('mobile', 'Mobile Number','required');
    	    $this->form_validation->set_rules('core_sector_business', 'Sector of Business','required');
    	    $this->form_validation->set_rules('type_of_service', 'Type of Service','required');
    	    $this->form_validation->set_rules('lead_description', 'Lead Description','required');
    	    
	  
			if($this->form_validation->run() == TRUE)
			{
			 	$inputCaptcha = $this->input->post('captcha');
                $sessCaptcha = $this->session->userdata('captchaCode');    
 				
				if($inputCaptcha == $sessCaptcha)
				{
	    $arr_insert = array('name'   => trim($this->input->post('name')),
						  'leadtype'=>'1',
						  'emailid'   => trim($this->input->post('emailid')),
						  'mobile'   => trim($this->input->post('mobile')),
						  'core_sector_business'   => trim($this->input->post('core_sector_business')),
						  'type_of_service'   => trim($this->input->post('type_of_service')),
						  'lead_description'   => trim($this->input->post('lead_description')),
						  
						  'last_modified'=>date('Y-m-d H:i:s'),
	  					  'link'   => trim($this->input->post('link')));
                        $this->master_model->insertRecord('leads',$arr_insert);
            
            
            
            
            ///////////// leads extra document code
							
							$assessment_id =  $this->db->insert_id();
					if(!empty($_FILES['image']['name']))
					{
					$countfiles = count($_FILES['image']['name']);
						if($countfiles>0)
						{
							 if (isset($_FILES['image']) && !empty($_FILES['image']['name']))
							 {
							 	$aPost = $this->input->post();
							$countfiles = count($_FILES['image']['name']);
							$aFile = array();
							$bFile = array();
							$files = $_FILES;
							for($i = 0; $i < $countfiles; $i++)
							{ 

							    //as same number of files are present, no need of separate for loop for image and thumbnail image

								$file_name     = $_FILES['image']['name'][$i];
								$_FILES['image']['name'] = $files['image']['name'][$i];
								$_FILES['image']['type'] = $files['image']['type'][$i];
								$_FILES['image']['tmp_name'] = $files['image']['tmp_name'][$i];
								$_FILES['image']['error'] = $files['image']['error'][$i];
								$_FILES['image']['size'] = $files['image']['size'][$i];    
								$file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);
								$config['upload_path']   = './uploads/leads/document/';
								$config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip|PNG|JPG|JPEG';
								$config['overwrite'] = TRUE;
								$config['file_name'] = $file_name_to_dispaly;
								//$config['image_document_about'] =$_POST['image_document_about'][$i];
								$this->load->library('upload',$config);
								$this->upload->initialize($config);

								if(!$this->upload->do_upload('image'))
								{
									$aData['error'] = $this->upload->display_errors();
									$this->session->set_flashdata('error_message',"Please select valid file formate ");
									redirect($this->module_url_path.'/add_leads/');

								}else{
									$aFile[] = $this->upload->data();
								}


							}

							if($aData['error'] == '')
							{  
							    
               
								for($i = 0; $i < count($aFile); $i++){
									$insert_data = array(
										'ldid'     => $assessment_id,
										'submitted_from'     => 'lead',
										'document_about	'     =>$_POST['image_document_about'][$i],
										'document'      => $aFile[$i]['file_name']
									);

									$res =    $this->master_model->insertRecord("nabcons_extra_documents",$insert_data);

								}
							}
							 }
						}
				}
						
						// Leads extra document code end
						
						
						
            $this->session->set_flashdata('success_message',"Lead added successfully.");
   			redirect(base_url().'nlms/externaluserlead');
		}
				else
				{ 
                	$aData['msg'] = 'Please Add Valid Captcha';
                }
            }
		}
		 
		 $config = array(
            'img_path'      => 'captcha_images/',
            'img_url'       => base_url().'captcha_images/',
            'img_width'     => '170',
            'img_height'    => 30,
            'word_length'   => 4,
            'font_size'     => 18,
            'colors' => array(
			    'background' => array(186, 212, 237),
			    'border' => array(162, 171, 186),
			    'text' => array(5, 32, 77),
			    'grid' => array(151, 173, 196)
			  )
		);
		$captcha = create_captcha($config);
		
        // Unset previous captcha and store new captcha word
        $this->session->unset_userdata('captchaCode');
        $this->session->set_userdata('captchaCode',$captcha['word']);
      
        // Send captcha image to view
		$_SESSION['captcha']= $captcha['word'];
		$aData['captchaImg'] = $captcha['image'];
		$this->load->view('front/nlms/externallead',$aData);
	
	}
	
	// Developed: Satish Aurange
	// Last Updated 23-10-2020
	public function assessmentcommercial()
	{
		//$this->load->view('front/assessment_deriving_commercial');
		
		
		$aData['msg'] = '';
		if(isset($_POST['submit']))
		{
		    $this->form_validation->set_rules('name', 'Name','required');
	    $this->form_validation->set_rules('emailid', 'Email','required');
	    $this->form_validation->set_rules('mobile', 'Mobile Number','required');
	    $this->form_validation->set_rules('type_of_lead', 'Type of Lead','required');
	    $this->form_validation->set_rules('area_of_operation', 'Area of Operation','required');
	    $this->form_validation->set_rules('type_of_service', 'Type of Service','required');
	    $this->form_validation->set_rules('lead_description', 'Lead Description','required');
	    $this->form_validation->set_rules('turn_over_criteria', 'Turn Over Criteria','required');
	    $this->form_validation->set_rules('eligibility_criteria', 'Eligibility Criteria','required');
	    $this->form_validation->set_rules('other1', 'Other 1','required');
	    $this->form_validation->set_rules('other2', 'Other 2','required');
	    $this->form_validation->set_rules('other3', 'Other 3','required');
	    $this->form_validation->set_rules('total_years_operation', 'Total Years Operation','required');
	    $this->form_validation->set_rules('specialization', 'Specialization','required');
	    $this->form_validation->set_rules('years_of_experience', 'Years of Experience','required');
	    $this->form_validation->set_rules('total_number_of_projects', 'Total Number of Projects','required');
	    $this->form_validation->set_rules('total_staff', 'Total Staff','required');
	    $this->form_validation->set_rules('remark', 'Remark','required');
	    $this->form_validation->set_rules('expected_date_submission', 'Expected Date Submission','required');
	    $this->form_validation->set_rules('action', 'Action','required');
	    $this->form_validation->set_rules('assign_employee', 'Assign Employee','required');
	  
			
			if($this->form_validation->run() == FALSE)
			{
			    $this->assessmentcommercial();
			}
			else
			{
			 	$inputCaptcha = $this->input->post('captcha');
                $sessCaptcha = $this->session->userdata('captchaCode');    
 				
				if($inputCaptcha == $sessCaptcha)
				{
	            $file_name     = $_FILES['document']['name'];
                    $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');
    
                    if($file_name!="")
                    {               
                        $ext = explode('.',$_FILES['document']['name']); 
                        $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];
    
                        if(!in_array($ext[1],$arr_extension))
                        {
                            $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                            redirect(base_url().'nlms/assessmentcommercial');
                            //redirect($this->module_url_path);  
                        }
                    }
                    $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);
    
                    $config['upload_path']   = './uploads/leads/assessmentcommercial/';
                    $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
                    $config['max_size']      = '10000';
                    $config['file_name']     =  $file_name_to_dispaly;
                    $config['overwrite']     =  TRUE;
    
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
    
                    if(!$this->upload->do_upload('document'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }
    
                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }
    
                    else
                    {
                        $filename = $this->input->post('document',TRUE);
                    }
                    
                    
                    
    	    $arr_insert = array('name'   => trim($this->input->post('name')),
						  'emailid'   => trim($this->input->post('emailid')),
						  'mobile'   => trim($this->input->post('mobile')),
						  'type_of_lead'   => trim($this->input->post('type_of_lead')),
						  'area_of_operation'   => trim($this->input->post('area_of_operation')),
						  'type_of_service'   => trim($this->input->post('type_of_service')),
						  'lead_description'   => trim($this->input->post('lead_description')),
						  'document'   => $filename,
						  'turn_over_criteria'   => trim($this->input->post('turn_over_criteria')),
						  'eligibility_criteria'   => trim($this->input->post('eligibility_criteria')),
						  'other1'   => trim($this->input->post('other1')),
						  'other2'   => trim($this->input->post('other2')),
						  'other3'   => trim($this->input->post('other3')),
						  'total_years_operation'   => trim($this->input->post('total_years_operation')),
						  'specialization'   => trim($this->input->post('specialization')),
						  'years_of_experience'   => trim($this->input->post('years_of_experience')),
						  'total_number_of_projects'   => trim($this->input->post('total_number_of_projects')),
						  'total_staff'   => trim($this->input->post('total_staff')),
						  'other_details'   => trim($this->input->post('other_details')),
						  'remark'   => trim($this->input->post('remark')),
						  'expected_date_submission'   => trim($this->input->post('expected_date_submission')),
						  'action'   => trim($this->input->post('action')),
						  'assign_employee'   => trim($this->input->post('assign_employee')),
	  					  'link'   => trim($this->input->post('link')));
                                $banner = $this->master_model->insertRecord('nabcons_assessment_deriving_commercial',$arr_insert);
       			$this->session->set_flashdata('success_message',"Assessment added successfully.");
       			redirect(base_url().'nlms/assessmentcommercial');
		}
				else
				{ 
                	$aData['msg'] = 'Please Add Valid Captcha';
                }
            }
		}
		 
		 $config = array(
            'img_path'      => 'captcha_images/',
            'img_url'       => base_url().'captcha_images/',
            'img_width'     => '170',
            'img_height'    => 30,
            'word_length'   => 4,
            'font_size'     => 18,
            'colors' => array(
			    'background' => array(186, 212, 237),
			    'border' => array(162, 171, 186),
			    'text' => array(5, 32, 77),
			    'grid' => array(151, 173, 196)
			  )
		);
		$captcha = create_captcha($config);
		
        // Unset previous captcha and store new captcha word
        $this->session->unset_userdata('captchaCode');
        $this->session->set_userdata('captchaCode',$captcha['word']);
       // echo $this->session->userdata('captchaCode');
        // Send captcha image to view
		$_SESSION['captcha']= $captcha['word'];
		$aData['captchaImg'] = $captcha['image'];
		$this->load->view('front/assessment_deriving_commercial',$aData);
		//$this->load->view('admin/login',$aData);
	}
	
	// Developed: Satish Aurange
	// Last Updated 23-10-2020
	public function assessmentstage()
	{
		//$this->load->view('front/assessmentstage');
		
		
		$aData['msg'] = '';
		if(isset($_POST['submit']))
		{
		    $this->form_validation->set_rules('name', 'Name','required');
	    $this->form_validation->set_rules('emailid', 'Email','required');
	    $this->form_validation->set_rules('mobile', 'Mobile Number','required');
	    $this->form_validation->set_rules('core_sector_business', 'Core Sector of Business','required');
	    $this->form_validation->set_rules('type_of_service', 'Type of Service','required');
	    $this->form_validation->set_rules('lead_description', 'Lead Description','required');
	    $this->form_validation->set_rules('turn_over_criteria', 'Turn Over Criteria','required');
	    $this->form_validation->set_rules('eligibility_criteria', 'Eligibility Criteria','required');
	    $this->form_validation->set_rules('other1', 'Other 1','required');
	    $this->form_validation->set_rules('other2', 'Other 2','required');
	    $this->form_validation->set_rules('other3', 'Other 3','required');
	    $this->form_validation->set_rules('total_years_operation', 'Total Years Operation','required');
	    $this->form_validation->set_rules('specialization', 'Specialization','required');
	    $this->form_validation->set_rules('years_of_experience', 'Years of Experience','required');
	    $this->form_validation->set_rules('total_number_of_projects', 'Total Number of Projects','required');
	    $this->form_validation->set_rules('total_staff', 'Total Staff','required');
	    $this->form_validation->set_rules('remark', 'Remark','required');
	    $this->form_validation->set_rules('expected_date_submission', 'Expected Date Submission','required');
	    $this->form_validation->set_rules('action', 'Action','required');
	    $this->form_validation->set_rules('assign_employee', 'Assign Employee','required');
	  
			
			if($this->form_validation->run() == FALSE)
			{
			    $this->assessmentstage();
			}
			else
			{
			 	$inputCaptcha = $this->input->post('captcha');
                $sessCaptcha = $this->session->userdata('captchaCode');    
 				
				if($inputCaptcha == $sessCaptcha)
				{
	            $file_name     = $_FILES['document']['name'];
                    $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');
    
                    if($file_name!="")
                    {               
                        $ext = explode('.',$_FILES['document']['name']); 
                        $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];
    
                        if(!in_array($ext[1],$arr_extension))
                        {
                            $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                            redirect(base_url().'nlms/assessmentstage');
                            //redirect($this->module_url_path);  
                        }
                    }
                    $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);
    
                    $config['upload_path']   = './uploads/leads/assessmentstage/';
                    $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
                    $config['max_size']      = '10000';
                    $config['file_name']     =  $file_name_to_dispaly;
                    $config['overwrite']     =  TRUE;
    
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
    
                    if(!$this->upload->do_upload('document'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }
    
                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }
    
                    else
                    {
                        $filename = $this->input->post('document',TRUE);
                    }
                    
                    
                    
    	    $arr_insert = array('name'   => trim($this->input->post('name')),
						  'emailid'   => trim($this->input->post('emailid')),
						  'mobile'   => trim($this->input->post('mobile')),
						  'core_sector_business'   => trim($this->input->post('core_sector_business')),
						  'type_of_service'   => trim($this->input->post('type_of_service')),
						  'lead_description'   => trim($this->input->post('lead_description')),
						  'document'   => $filename,
						  'turn_over_criteria'   => trim($this->input->post('turn_over_criteria')),
						  'eligibility_criteria'   => trim($this->input->post('eligibility_criteria')),
						  'other1'   => trim($this->input->post('other1')),
						  'other2'   => trim($this->input->post('other2')),
						  'other3'   => trim($this->input->post('other3')),
						  'total_years_operation'   => trim($this->input->post('total_years_operation')),
						  'specialization'   => trim($this->input->post('specialization')),
						  'years_of_experience'   => trim($this->input->post('years_of_experience')),
						  'total_number_of_projects'   => trim($this->input->post('total_number_of_projects')),
						  'total_staff'   => trim($this->input->post('total_staff')),
						  'other_details'   => trim($this->input->post('other_details')),
						  'remark'   => trim($this->input->post('remark')),
						  'expected_date_submission'   => trim($this->input->post('expected_date_submission')),
						  'action'   => trim($this->input->post('action')),
						  'assign_employee'   => trim($this->input->post('assign_employee')),
	  					  'link'   => trim($this->input->post('link')));
                        $this->master_model->insertRecord('nabcons_assessment_stage',$arr_insert);
       			
       			$this->session->set_flashdata('success_message',"Assessment Stage added successfully.");
       			redirect(base_url().'nlms/assessmentstage');
		}
				else
				{ 
                	$aData['msg'] = 'Please Add Valid Captcha';
                }
            }
		}
		 
		 $config = array(
            'img_path'      => 'captcha_images/',
            'img_url'       => base_url().'captcha_images/',
            'img_width'     => '170',
            'img_height'    => 30,
            'word_length'   => 4,
            'font_size'     => 18,
            'colors' => array(
			    'background' => array(186, 212, 237),
			    'border' => array(162, 171, 186),
			    'text' => array(5, 32, 77),
			    'grid' => array(151, 173, 196)
			  )
		);
		$captcha = create_captcha($config);
		
        // Unset previous captcha and store new captcha word
        $this->session->unset_userdata('captchaCode');
        $this->session->set_userdata('captchaCode',$captcha['word']);
       // echo $this->session->userdata('captchaCode');
        // Send captcha image to view
		$_SESSION['captcha']= $captcha['word'];
		$aData['captchaImg'] = $captcha['image'];
		$this->load->view('front/assessmentstage',$aData);
		//$this->load->view('admin/login',$aData);
	}
	
	// Developed: Satish Aurange
	// Last Updated 28-10-2020
	public function verticalsubmission()
	{
		//$this->load->view('front/verticalsubmission');	
		
		$aData['msg'] = '';
		if(isset($_POST['submit']))
		{
		    $this->form_validation->set_rules('pqempid', 'Employee Id','required');
	    $this->form_validation->set_rules('pqempname', 'Employee Name','required');
	    $this->form_validation->set_rules('pqfinalsubmissiondate', 'Date of Final Submission','required');
	    $this->form_validation->set_rules('pmempid', 'Employee Id','required');
	    $this->form_validation->set_rules('pmempname', 'Employee Name','required');
	    $this->form_validation->set_rules('pmfinalsubmissiondate', 'Date of Final Submission','required');
	    $this->form_validation->set_rules('costempid', 'Employee Id','required');
	    $this->form_validation->set_rules('costempname', 'Employee Name','required');
	    $this->form_validation->set_rules('costfinalsubmissiondate', 'Date of Final Submission','required');
	    $this->form_validation->set_rules('leadlastsubmissiondate', 'Last date of Submission','required');
	    $this->form_validation->set_rules('action', 'Action Taken','required');
	    $this->form_validation->set_rules('remark', 'Remark','required');
	  
			
			if($this->form_validation->run() == FALSE)
			{
			    $this->verticalsubmission();
			}
			else
			{
			 	$inputCaptcha = $this->input->post('captcha');
                $sessCaptcha = $this->session->userdata('captchaCode');    
 				
				if($inputCaptcha == $sessCaptcha)
				{
	                $arr_insert = array('pqempid'   => trim($this->input->post('pqempid')),
    						  'pqempname'   => trim($this->input->post('pqempname')),
    						  'pqfinalsubmissiondate'   => trim($this->input->post('pqfinalsubmissiondate')),
    						  'pmempid'   => trim($this->input->post('pmempid')),
    						  'pmempname'   => trim($this->input->post('pmempname')),
    						  'pmfinalsubmissiondate'   => trim($this->input->post('pmfinalsubmissiondate')),
    						  'costempid'   => trim($this->input->post('costempid')),
    						  'costempname'   => trim($this->input->post('costempname')),
    						  'costfinalsubmissiondate'   => trim($this->input->post('costfinalsubmissiondate')),
    						  'leadlastsubmissiondate'   => trim($this->input->post('leadlastsubmissiondate')),
    						  'action'   => trim($this->input->post('action')),
    	  					  'remark'   => trim($this->input->post('remark')));
                               $this->master_model->insertRecord('nabcons_verticalsubmission',$arr_insert);
       			
       			$this->session->set_flashdata('success_message',"Vertical Submission added successfully.");
       			redirect(base_url().'nlms/verticalsubmission');
		        }
				else
				{ 
                	$aData['msg'] = 'Please Add Valid Captcha';
                }
            }
		}
		 
		 $config = array(
            'img_path'      => 'captcha_images/',
            'img_url'       => base_url().'captcha_images/',
            'img_width'     => '170',
            'img_height'    => 30,
            'word_length'   => 4,
            'font_size'     => 18,
            'colors' => array(
			    'background' => array(186, 212, 237),
			    'border' => array(162, 171, 186),
			    'text' => array(5, 32, 77),
			    'grid' => array(151, 173, 196)
			  )
		);
		$captcha = create_captcha($config);
		
        // Unset previous captcha and store new captcha word
        $this->session->unset_userdata('captchaCode');
        $this->session->set_userdata('captchaCode',$captcha['word']);
       // echo $this->session->userdata('captchaCode');
        // Send captcha image to view
		$_SESSION['captcha']= $captcha['word'];
		$aData['captchaImg'] = $captcha['image'];
		$this->load->view('front/verticalsubmission',$aData);
		//$this->load->view('admin/login',$aData);
	}
	
	// Developed: Satish Aurange
	// Last Updated 28-10-2020
	public function employeedashboardprebidquery()
	{
		//$this->load->view('front/employee_dashboard_prebid_query');
		
		$aData['msg'] = '';
		if(isset($_POST['submit']))
		{
            $this->form_validation->set_rules('uploaded_by_employee', 'Uploaded by Employee','required');
	    $this->form_validation->set_rules('uploaded_date', 'Uploaded Date','required');
	    $this->form_validation->set_rules('remark', 'Remark','required');
	    $this->form_validation->set_rules('assign_for_review', 'Assign for Review','required');
	  
			
			if($this->form_validation->run() == FALSE)
			{
			    $this->employeedashboardprebidquery();
			}
			else
			{
			 	$inputCaptcha = $this->input->post('captcha');
                $sessCaptcha = $this->session->userdata('captchaCode');    
 				
				if($inputCaptcha == $sessCaptcha)
				{
				    $file_name     = $_FILES['copy_prebid_query']['name'];
                    $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');
    
                    if($file_name!="")
                    {               
                        $ext = explode('.',$_FILES['copy_prebid_query']['name']); 
                        $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];
    
                        if(!in_array($ext[1],$arr_extension))
                        {
                            $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                            redirect(base_url().'nlms/employeedashboardprebidquery');
                            //redirect($this->module_url_path);  
                        }
                    }
                    $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);
    
                    $config['upload_path']   = './uploads/leads/employeedashboardprebidquery/';
                    $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
                    $config['max_size']      = '10000';
                    $config['file_name']     =  $file_name_to_dispaly;
                    $config['overwrite']     =  TRUE;
    
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
    
                    if(!$this->upload->do_upload('copy_prebid_query'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }
    
                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }
    
                    else
                    {
                        $filename = $this->input->post('copy_prebid_query',TRUE);
                    }
                    
                   
    	                $arr_insert = array('uploaded_by_employee'   => trim($this->input->post('uploaded_by_employee')),
    						  'uploaded_date'   => trim($this->input->post('uploaded_date')),
    						  'assign_for_review'   => trim($this->input->post('assign_for_review')),
    						  'copy_prebid_query'   => $filename,
    	  					  'remark'   => trim($this->input->post('remark')));
                            $this->master_model->insertRecord('nabcons_employee_dashboard_prebid_query',$arr_insert);
       			
       			$this->session->set_flashdata('success_message',"Employee Dashboard Prebid Query added successfully.");
       			redirect(base_url().'nlms/employeedashboardprebidquery');
				}
				else
				{ 
                	$aData['msg'] = 'Please Add Valid Captcha';
                }
            }
		}
		 
		 $config = array(
            'img_path'      => 'captcha_images/',
            'img_url'       => base_url().'captcha_images/',
            'img_width'     => '170',
            'img_height'    => 30,
            'word_length'   => 4,
            'font_size'     => 18,
            'colors' => array(
			    'background' => array(186, 212, 237),
			    'border' => array(162, 171, 186),
			    'text' => array(5, 32, 77),
			    'grid' => array(151, 173, 196)
			  )
		);
		$captcha = create_captcha($config);
		
        // Unset previous captcha and store new captcha word
        $this->session->unset_userdata('captchaCode');
        $this->session->set_userdata('captchaCode',$captcha['word']);
       // echo $this->session->userdata('captchaCode');
        // Send captcha image to view
		$_SESSION['captcha']= $captcha['word'];
		$aData['captchaImg'] = $captcha['image'];
		$this->load->view('front/employee_dashboard_prebid_query',$aData);
	}
	
	
	// Developed: Satish Aurange
	// Last Updated 28-10-2020
	public function employeedashboardprebidmeeting()
	{
		//$this->load->view('front/employee_dashboard_prebid_meeting');	
		
		$aData['msg'] = '';
		if(isset($_POST['submit']))
		{
            $this->form_validation->set_rules('uploaded_by_employee', 'Uploaded by Employee','required');
	    $this->form_validation->set_rules('uploaded_date', 'Uploaded Date','required');
	    $this->form_validation->set_rules('remark', 'Remark','required');
	    $this->form_validation->set_rules('assign_for_review', 'Assign for Review','required');
	  
			
			if($this->form_validation->run() == FALSE)
			{
			    $this->employeedashboardprebidmeeting();
			}
			else
			{
			 	$inputCaptcha = $this->input->post('captcha');
                $sessCaptcha = $this->session->userdata('captchaCode');    
 				
				if($inputCaptcha == $sessCaptcha)
				{
				    $file_name     = $_FILES['copy_prebid_meeting']['name'];
                    $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');
    
                    if($file_name!="")
                    {               
                        $ext = explode('.',$_FILES['copy_prebid_meeting']['name']); 
                        $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];
    
                        if(!in_array($ext[1],$arr_extension))
                        {
                            $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                            redirect(base_url().'nlms/employeedashboardprebidmeeting');
                            //redirect($this->module_url_path);  
                        }
                    }
                    $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);
    
                    $config['upload_path']   = './uploads/leads/employeedashboardprebidmeeting/';
                    $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
                    $config['max_size']      = '10000';
                    $config['file_name']     =  $file_name_to_dispaly;
                    $config['overwrite']     =  TRUE;
    
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
    
                    if(!$this->upload->do_upload('copy_prebid_meeting'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }
    
                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }
    
                    else
                    {
                        $filename = $this->input->post('copy_prebid_meeting',TRUE);
                    }
                    
                   
    	                $arr_insert = array('uploaded_by_employee'   => trim($this->input->post('uploaded_by_employee')),
    						  'uploaded_date'   => trim($this->input->post('uploaded_date')),
    						  'assign_for_review'   => trim($this->input->post('assign_for_review')),
    						  'copy_prebid_meeting'   => $filename,
    	  					  'remark'   => trim($this->input->post('remark')));
                            $this->master_model->insertRecord('nabcons_employee_dashboard_prebid_meeting',$arr_insert);
       			
       			$this->session->set_flashdata('success_message',"Employee Dashboard Prebid Meeting added successfully.");
       			redirect(base_url().'nlms/employeedashboardprebidmeeting');
				}
				else
				{ 
                	$aData['msg'] = 'Please Add Valid Captcha';
                }
            }
		}
		 
		 $config = array(
            'img_path'      => 'captcha_images/',
            'img_url'       => base_url().'captcha_images/',
            'img_width'     => '170',
            'img_height'    => 30,
            'word_length'   => 4,
            'font_size'     => 18,
            'colors' => array(
			    'background' => array(186, 212, 237),
			    'border' => array(162, 171, 186),
			    'text' => array(5, 32, 77),
			    'grid' => array(151, 173, 196)
			  )
		);
		$captcha = create_captcha($config);
		
        // Unset previous captcha and store new captcha word
        $this->session->unset_userdata('captchaCode');
        $this->session->set_userdata('captchaCode',$captcha['word']);
       // echo $this->session->userdata('captchaCode');
        // Send captcha image to view
		$_SESSION['captcha']= $captcha['word'];
		$aData['captchaImg'] = $captcha['image'];
		$this->load->view('front/employee_dashboard_prebid_meeting',$aData);
	}
	
	// Developed: Satish Aurange
	// Last Updated 28-10-2020
	public function employeedashboardcosting()
	{
		//$this->load->view('front/employee_dashboard_costing');	
		
		$aData['msg'] = '';
		if(isset($_POST['submit']))
		{
            $this->form_validation->set_rules('uploaded_by_employee', 'Uploaded by Employee','required');
	    $this->form_validation->set_rules('uploaded_date', 'Uploaded Date','required');
	    $this->form_validation->set_rules('remark', 'Remark','required');
	    $this->form_validation->set_rules('assign_for_review', 'Assign for Review','required');
	  
			
			if($this->form_validation->run() == FALSE)
			{
			    $this->employeedashboardcosting();
			}
			else
			{
			 	$inputCaptcha = $this->input->post('captcha');
                $sessCaptcha = $this->session->userdata('captchaCode');    
 				
				if($inputCaptcha == $sessCaptcha)
				{
				            $file_name     = $_FILES['copy_of_costing']['name'];
                    $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');
    
                    if($file_name!="")
                    {               
                        $ext = explode('.',$_FILES['copy_of_costing']['name']); 
                        $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];
    
                        if(!in_array($ext[1],$arr_extension))
                        {
                            $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                            redirect(base_url().'nlms/employeedashboardcosting');
                            //redirect($this->module_url_path);  
                        }
                    }
                    $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);
    
                    $config['upload_path']   = './uploads/leads/employeedashboardcosting/';
                    $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
                    $config['max_size']      = '10000';
                    $config['file_name']     =  $file_name_to_dispaly;
                    $config['overwrite']     =  TRUE;
    
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
    
                    if(!$this->upload->do_upload('copy_of_costing'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }
    
                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }
    
                    else
                    {
                        $filename = $this->input->post('copy_of_costing',TRUE);
                    }
                    
                   
    	                $arr_insert = array('uploaded_by_employee'   => trim($this->input->post('uploaded_by_employee')),
    						  'uploaded_date'   => trim($this->input->post('uploaded_date')),
    						  'assign_for_review'   => trim($this->input->post('assign_for_review')),
    						  'copy_of_costing'   => $filename,
    	  					  'remark'   => trim($this->input->post('remark')));
                            $this->master_model->insertRecord('nabcons_employee_dashboard_prebid_costing',$arr_insert);
       			
       			$this->session->set_flashdata('success_message',"Employee Dashboard for Costing added successfully.");
       			redirect(base_url().'nlms/employeedashboardcosting');
				}
				else
				{ 
                	$aData['msg'] = 'Please Add Valid Captcha';
                }
            }
		}
		 
		 $config = array(
            'img_path'      => 'captcha_images/',
            'img_url'       => base_url().'captcha_images/',
            'img_width'     => '170',
            'img_height'    => 30,
            'word_length'   => 4,
            'font_size'     => 18,
            'colors' => array(
			    'background' => array(186, 212, 237),
			    'border' => array(162, 171, 186),
			    'text' => array(5, 32, 77),
			    'grid' => array(151, 173, 196)
			  )
		);
		$captcha = create_captcha($config);
		
        // Unset previous captcha and store new captcha word
        $this->session->unset_userdata('captchaCode');
        $this->session->set_userdata('captchaCode',$captcha['word']);
       // echo $this->session->userdata('captchaCode');
        // Send captcha image to view
		$_SESSION['captcha']= $captcha['word'];
		$aData['captchaImg'] = $captcha['image'];
		$this->load->view('front/employee_dashboard_costing',$aData);
	}
	
	// Developed: Satish Aurange
	// Last Updated 28-10-2020
	public function finalverticalsubmission()
	{
		//$this->load->view('front/final_vertical_submission');	
		
		$aData['msg'] = '';
		if(isset($_POST['submit']))
		{
            $this->form_validation->set_rules('uploaded_by_employee', 'Uploaded by Employee','required');
	    $this->form_validation->set_rules('remark', 'Remark','required');
	    $this->form_validation->set_rules('assign_for_review', 'Assign Cordinator for Review','required');
	  
			
			if($this->form_validation->run() == FALSE)
			{
			    $this->finalverticalsubmission();
			}
			else
			{
			 	$inputCaptcha = $this->input->post('captcha');
                $sessCaptcha = $this->session->userdata('captchaCode');    
 				
				if($inputCaptcha == $sessCaptcha)
				{
				    $file_name     = $_FILES['copy_of_final_quote']['name'];
                    $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');
    
                    if($file_name!="")
                    {               
                        $ext = explode('.',$_FILES['copy_of_final_quote']['name']); 
                        $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];
    
                        if(!in_array($ext[1],$arr_extension))
                        {
                            $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                            redirect(base_url().'nlms/finalverticalsubmission');
                           
                        }
                    }
                    $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);
    
                    $config['upload_path']   = './uploads/leads/finalverticalsubmission/';
                    $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
                    $config['max_size']      = '10000';
                    $config['file_name']     =  $file_name_to_dispaly;
                    $config['overwrite']     =  TRUE;
    
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
    
                    if(!$this->upload->do_upload('copy_of_final_quote'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }
    
                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }
    
                    else
                    {
                        $filename = $this->input->post('copy_of_final_quote',TRUE);
                    }
                    
                   
    	                $arr_insert = array('uploaded_by_employee'   => trim($this->input->post('uploaded_by_employee')),
    						  'assign_for_review'   => trim($this->input->post('assign_for_review')),
    						  'copy_of_final_quote'   => $filename,
    	  					  'remark'   => trim($this->input->post('remark')));
                            $this->master_model->insertRecord('nabcons_final_vertical_submission',$arr_insert);
       			
       			$this->session->set_flashdata('success_message',"Final Vertical Submission added successfully.");
       			redirect(base_url().'nlms/finalverticalsubmission');
				}
				else
				{ 
                	$aData['msg'] = 'Please Add Valid Captcha';
                }
            }
		}
		 
		 $config = array(
            'img_path'      => 'captcha_images/',
            'img_url'       => base_url().'captcha_images/',
            'img_width'     => '170',
            'img_height'    => 30,
            'word_length'   => 4,
            'font_size'     => 18,
            'colors' => array(
			    'background' => array(186, 212, 237),
			    'border' => array(162, 171, 186),
			    'text' => array(5, 32, 77),
			    'grid' => array(151, 173, 196)
			  )
		);
		$captcha = create_captcha($config);
		
        // Unset previous captcha and store new captcha word
        $this->session->unset_userdata('captchaCode');
        $this->session->set_userdata('captchaCode',$captcha['word']);
       // echo $this->session->userdata('captchaCode');
        // Send captcha image to view
		$_SESSION['captcha']= $captcha['word'];
		$aData['captchaImg'] = $captcha['image'];
		$this->load->view('front/final_vertical_submission',$aData);
	}
	
	
	// Developed: Satish Aurange
	// Last Updated 28-10-2020
	public function closinglead()
	{
		//$this->load->view('front/closing_lead');	
		
		$aData['msg'] = '';
		if(isset($_POST['submit']))
		{
            $this->form_validation->set_rules('cordinatorname', 'Cordinator Name','required');
	    $this->form_validation->set_rules('closingremark', 'Closing Remarks','required');
	    $this->form_validation->set_rules('status', 'Status','required');
	    $this->form_validation->set_rules('date', 'Date','required');
	  
			
			if($this->form_validation->run() == FALSE)
			{
			    $this->closinglead();
			}
			else
			{
			 	$inputCaptcha = $this->input->post('captcha');
                $sessCaptcha = $this->session->userdata('captchaCode');    
 				
				if($inputCaptcha == $sessCaptcha)
				{
				    $arr_insert = array('cordinatorname'   => trim($this->input->post('cordinatorname')),
    						  'closingremark'   => trim($this->input->post('closingremark')),
    						  'status'   => trim($this->input->post('status')),
    	  					  'date'   => trim($this->input->post('date')));
                               $this->master_model->insertRecord('nabcons_closing_lead',$arr_insert);
       			
       			$this->session->set_flashdata('success_message',"Closing the Lead added successfully.");
       			redirect(base_url().'nlms/closinglead');
				}
				else
				{ 
                	$aData['msg'] = 'Please Add Valid Captcha';
                }
            }
		}
		 
		 $config = array(
            'img_path'      => 'captcha_images/',
            'img_url'       => base_url().'captcha_images/',
            'img_width'     => '170',
            'img_height'    => 30,
            'word_length'   => 4,
            'font_size'     => 18,
            'colors' => array(
			    'background' => array(186, 212, 237),
			    'border' => array(162, 171, 186),
			    'text' => array(5, 32, 77),
			    'grid' => array(151, 173, 196)
			  )
		);
		$captcha = create_captcha($config);
		
        // Unset previous captcha and store new captcha word
        $this->session->unset_userdata('captchaCode');
        $this->session->set_userdata('captchaCode',$captcha['word']);
       // echo $this->session->userdata('captchaCode');
        // Send captcha image to view
		$_SESSION['captcha']= $captcha['word'];
		$aData['captchaImg'] = $captcha['image'];
		$this->load->view('front/closing_lead',$aData);
	}
	
	// Developed: Satish Aurange
	// Last Updated 28-10-2020
		public function switchlanguage() 
	{
    	$lang_val= $this->session->userdata('site_lang');
    	if($lang_val == 'EN')
    		$language = 'MA';
    	else
    		$language = 'EN';
        $this->session->set_userdata('site_lang', $language);
        //redirect(base_url().'home');
        // $this->load->view('front/switchlanguage');
        redirect(base_url().'nlms/switchlanguageview');
    }
    
    public function switchlanguageview()
	{
		$this->load->view('front/switchlanguage');	
	}
	
	
	// Developed: Satish Aurange
	// Last Updated 24-10-2020
	public function internalleadadd()
	{
	    $this->form_validation->set_rules('name', 'Name','required');
	    $this->form_validation->set_rules('emailid', 'Email','required');
	    $this->form_validation->set_rules('mobile', 'Mobile Number','required');
	    $this->form_validation->set_rules('source_of_lead', 'Source of Lead','required');
	    $this->form_validation->set_rules('lead_description', 'Lead Description','required');
	    //$this->form_validation->set_rules('link', 'Link','required');
	    $this->form_validation->set_rules('type_of_lead', 'Type of Lead','required');
	    $this->form_validation->set_rules('area_of_operation', 'Area of Operation','required');
	   // $this->form_validation->set_rules('type_of_service', 'Type of Service','required');
	    //$this->form_validation->set_rules('document', 'Document','required');
				 
		if($this->form_validation->run() == FALSE)
			{
			    $this->internaluserlead();
			}
			else
			{
			 
    	            $file_name     = $_FILES['document']['name'];
                    $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');
    
                    if($file_name!="")
                    {               
                        $ext = explode('.',$_FILES['document']['name']); 
                        $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];
    
                        if(!in_array($ext[1],$arr_extension))
                        {
                            $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                            redirect(base_url().'nlms/internaluserlead');
                            //redirect($this->module_url_path);  
                        }
                    }
                    $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);
    
                    $config['upload_path']   = './uploads/leads/internal/';
                    $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
                    $config['max_size']      = '10000';
                    $config['file_name']     =  $file_name_to_dispaly;
                    $config['overwrite']     =  TRUE;
    
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
    
                    if(!$this->upload->do_upload('document'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }
    
                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }
    
                    else
                    {
                        $filename = $this->input->post('document',TRUE);
                    }
                    
                    
                    
    	    $arr_insert = array('name'   => trim($this->input->post('name')),
    						  'emailid'   => trim($this->input->post('emailid')),
    						  'mobile'   => trim($this->input->post('mobile')),
    						  'type_of_lead'   => trim($this->input->post('type_of_lead')),
    						  'source_of_lead'   => trim($this->input->post('source_of_lead')),
    						  'area_of_operation'   => trim($this->input->post('area_of_operation')),
    						  'source_of_lead'   => trim($this->input->post('source_of_lead')),
    						  //'type_of_service'   => trim($this->input->post('type_of_service')),
    						  'lead_description'   => trim($this->input->post('lead_description')),
    						  'document'   => $filename,
    	  					  'link'   => trim($this->input->post('link')));
                                $banner = $this->master_model->insertRecord('nabcons_internaluserlead',$arr_insert);
       			
       			$this->session->set_flashdata('success_message',"Lead added successfully.");
       			redirect(base_url().'nlms/internaluserlead');

		}
	}
	
	
	// Developed: Satish Aurange
	// Last Updated 26-10-2020
	public function externalleadadd()
	{
	    $this->form_validation->set_rules('name', 'Name','required');
	    $this->form_validation->set_rules('emailid', 'Email','required');
	    $this->form_validation->set_rules('mobile', 'Mobile Number','required');
	    $this->form_validation->set_rules('core_sector_business', 'Sector of Business','required');
	    $this->form_validation->set_rules('lead_description', 'Lead Description','required');
	    //$this->form_validation->set_rules('link', 'Link','required');
	    $this->form_validation->set_rules('type_of_service', 'Type of Service','required');
	    //$this->form_validation->set_rules('document', 'Document','required');
				 
		if($this->form_validation->run() == FALSE)
			{
			    $this->externaluserlead();
			}
			else
			{
	            $file_name     = $_FILES['document']['name'];
                $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');

                if($file_name!="")
                {               
                    $ext = explode('.',$_FILES['document']['name']); 
                    $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];

                    if(!in_array($ext[1],$arr_extension))
                    {
                        $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                        redirect($this->module_url_path);  
                    }
                }
                $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

                $config['upload_path']   = './uploads/leads/external/';
                $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
                $config['max_size']      = '10000';
                $config['file_name']     =  $file_name_to_dispaly;
                $config['overwrite']     =  TRUE;

                $this->load->library('upload',$config);
                $this->upload->initialize($config); // Important

                if(!$this->upload->do_upload('document'))
                {  
                    $data['error'] = $this->upload->display_errors();
                    $this->session->set_flashdata('error_message',$this->upload->display_errors());
                    redirect($this->module_url_path);  
                }

                if($file_name!="")
                {
                    $file_name = $this->upload->data();
                    $filename = $file_name_to_dispaly;
                }

                else
                {
                    $filename = $this->input->post('document',TRUE);
                }
            
	    $arr_insert = array('name'   => trim($this->input->post('name')),
						  
						  'emailid'   => trim($this->input->post('emailid')),
						  'mobile'   => trim($this->input->post('mobile')),
						  'core_sector_business'   => trim($this->input->post('core_sector_business')),
						  'type_of_service'   => trim($this->input->post('type_of_service')),
						  'lead_description'   => trim($this->input->post('lead_description')),
						  'document'   => $filename,
	  					  'link'   => trim($this->input->post('link')));
            $this->master_model->insertRecord('nabcons_externaluserlead',$arr_insert);
            $this->session->set_flashdata('success_message',"Lead added successfully.");
   			redirect(base_url().'nlms/externaluserlead');
		}
		    
	}
	
	
	
	
	
	
	
	
	// Developed: Satish Aurange
	// Last Updated 27-10-2020
	public function assessmentcommercialadd()
	{
	    $this->form_validation->set_rules('name', 'Name','required');
	    $this->form_validation->set_rules('emailid', 'Email','required');
	    $this->form_validation->set_rules('mobile', 'Mobile Number','required');
	    $this->form_validation->set_rules('type_of_lead', 'Type of Lead','required');
	    $this->form_validation->set_rules('area_of_operation', 'Area of Operation','required');
	    $this->form_validation->set_rules('type_of_service', 'Type of Service','required');
	    $this->form_validation->set_rules('lead_description', 'Lead Description','required');
	    $this->form_validation->set_rules('turn_over_criteria', 'Turn Over Criteria','required');
	    $this->form_validation->set_rules('eligibility_criteria', 'Eligibility Criteria','required');
	    $this->form_validation->set_rules('other1', 'Other 1','required');
	    $this->form_validation->set_rules('other2', 'Other 2','required');
	    $this->form_validation->set_rules('other3', 'Other 3','required');
	    $this->form_validation->set_rules('total_years_operation', 'Total Years Operation','required');
	    $this->form_validation->set_rules('specialization', 'Specialization','required');
	    $this->form_validation->set_rules('years_of_experience', 'Years of Experience','required');
	    $this->form_validation->set_rules('total_number_of_projects', 'Total Number of Projects','required');
	    $this->form_validation->set_rules('total_staff', 'Total Staff','required');
	    $this->form_validation->set_rules('remark', 'Remark','required');
	    $this->form_validation->set_rules('expected_date_submission', 'Expected Date Submission','required');
	    $this->form_validation->set_rules('action', 'Action','required');
	    $this->form_validation->set_rules('assign_employee', 'Assign Employee','required');
	    
				 
		if($this->form_validation->run() == FALSE)
			{
			    $this->assessmentcommercial();
			}
			else
			{
			 
    	            $file_name     = $_FILES['document']['name'];
                    $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');
    
                    if($file_name!="")
                    {               
                        $ext = explode('.',$_FILES['document']['name']); 
                        $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];
    
                        if(!in_array($ext[1],$arr_extension))
                        {
                            $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                            redirect(base_url().'nlms/assessmentcommercial');
                            //redirect($this->module_url_path);  
                        }
                    }
                    $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);
    
                    $config['upload_path']   = './uploads/leads/assessmentcommercial/';
                    $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
                    $config['max_size']      = '10000';
                    $config['file_name']     =  $file_name_to_dispaly;
                    $config['overwrite']     =  TRUE;
    
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
    
                    if(!$this->upload->do_upload('document'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }
    
                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }
    
                    else
                    {
                        $filename = $this->input->post('document',TRUE);
                    }
                    
                    
                    
    	    $arr_insert = array('name'   => trim($this->input->post('name')),
						  'emailid'   => trim($this->input->post('emailid')),
						  'mobile'   => trim($this->input->post('mobile')),
						  'type_of_lead'   => trim($this->input->post('type_of_lead')),
						  'area_of_operation'   => trim($this->input->post('area_of_operation')),
						  'type_of_service'   => trim($this->input->post('type_of_service')),
						  'lead_description'   => trim($this->input->post('lead_description')),
						  'document'   => $filename,
						  'turn_over_criteria'   => trim($this->input->post('turn_over_criteria')),
						  'eligibility_criteria'   => trim($this->input->post('eligibility_criteria')),
						  'other1'   => trim($this->input->post('other1')),
						  'other2'   => trim($this->input->post('other2')),
						  'other3'   => trim($this->input->post('other3')),
						  'total_years_operation'   => trim($this->input->post('total_years_operation')),
						  'specialization'   => trim($this->input->post('specialization')),
						  'years_of_experience'   => trim($this->input->post('years_of_experience')),
						  'total_number_of_projects'   => trim($this->input->post('total_number_of_projects')),
						  'total_staff'   => trim($this->input->post('total_staff')),
						  'other_details'   => trim($this->input->post('other_details')),
						  'remark'   => trim($this->input->post('remark')),
						  'expected_date_submission'   => trim($this->input->post('expected_date_submission')),
						  'action'   => trim($this->input->post('action')),
						  'assign_employee'   => trim($this->input->post('assign_employee')),
	  					  'link'   => trim($this->input->post('link')));
                                $banner = $this->master_model->insertRecord('nabcons_assessment_deriving_commercial',$arr_insert);
       			$this->session->set_flashdata('success_message',"Assessment added successfully.");
       			redirect(base_url().'nlms/assessmentcommercial');

		}
	}
	
	
	
	
	
	
	// Developed: Satish Aurange
	// Last Updated 28-10-2020
	public function assessmentstageadd()
	{
	    $this->form_validation->set_rules('name', 'Name','required');
	    $this->form_validation->set_rules('emailid', 'Email','required');
	    $this->form_validation->set_rules('mobile', 'Mobile Number','required');
	    $this->form_validation->set_rules('core_sector_business', 'Core Sector of Business','required');
	    $this->form_validation->set_rules('type_of_service', 'Type of Service','required');
	    $this->form_validation->set_rules('lead_description', 'Lead Description','required');
	    $this->form_validation->set_rules('turn_over_criteria', 'Turn Over Criteria','required');
	    $this->form_validation->set_rules('eligibility_criteria', 'Eligibility Criteria','required');
	    $this->form_validation->set_rules('other1', 'Other 1','required');
	    $this->form_validation->set_rules('other2', 'Other 2','required');
	    $this->form_validation->set_rules('other3', 'Other 3','required');
	    $this->form_validation->set_rules('total_years_operation', 'Total Years Operation','required');
	    $this->form_validation->set_rules('specialization', 'Specialization','required');
	    $this->form_validation->set_rules('years_of_experience', 'Years of Experience','required');
	    $this->form_validation->set_rules('total_number_of_projects', 'Total Number of Projects','required');
	    $this->form_validation->set_rules('total_staff', 'Total Staff','required');
	    $this->form_validation->set_rules('remark', 'Remark','required');
	    $this->form_validation->set_rules('expected_date_submission', 'Expected Date Submission','required');
	    $this->form_validation->set_rules('action', 'Action','required');
	    $this->form_validation->set_rules('assign_employee', 'Assign Employee','required');
	    
				 
		if($this->form_validation->run() == FALSE)
			{
			    $this->assessmentstage();
			}
			else
			{
			 
    	            $file_name     = $_FILES['document']['name'];
                    $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');
    
                    if($file_name!="")
                    {               
                        $ext = explode('.',$_FILES['document']['name']); 
                        $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];
    
                        if(!in_array($ext[1],$arr_extension))
                        {
                            $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                            redirect(base_url().'nlms/assessmentstage');
                            //redirect($this->module_url_path);  
                        }
                    }
                    $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);
    
                    $config['upload_path']   = './uploads/leads/assessmentstage/';
                    $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
                    $config['max_size']      = '10000';
                    $config['file_name']     =  $file_name_to_dispaly;
                    $config['overwrite']     =  TRUE;
    
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
    
                    if(!$this->upload->do_upload('document'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }
    
                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }
    
                    else
                    {
                        $filename = $this->input->post('document',TRUE);
                    }
                    
                    
                    
    	    $arr_insert = array('name'   => trim($this->input->post('name')),
						  'emailid'   => trim($this->input->post('emailid')),
						  'mobile'   => trim($this->input->post('mobile')),
						  'core_sector_business'   => trim($this->input->post('core_sector_business')),
						  'type_of_service'   => trim($this->input->post('type_of_service')),
						  'lead_description'   => trim($this->input->post('lead_description')),
						  'document'   => $filename,
						  'turn_over_criteria'   => trim($this->input->post('turn_over_criteria')),
						  'eligibility_criteria'   => trim($this->input->post('eligibility_criteria')),
						  'other1'   => trim($this->input->post('other1')),
						  'other2'   => trim($this->input->post('other2')),
						  'other3'   => trim($this->input->post('other3')),
						  'total_years_operation'   => trim($this->input->post('total_years_operation')),
						  'specialization'   => trim($this->input->post('specialization')),
						  'years_of_experience'   => trim($this->input->post('years_of_experience')),
						  'total_number_of_projects'   => trim($this->input->post('total_number_of_projects')),
						  'total_staff'   => trim($this->input->post('total_staff')),
						  'other_details'   => trim($this->input->post('other_details')),
						  'remark'   => trim($this->input->post('remark')),
						  'expected_date_submission'   => trim($this->input->post('expected_date_submission')),
						  'action'   => trim($this->input->post('action')),
						  'assign_employee'   => trim($this->input->post('assign_employee')),
	  					  'link'   => trim($this->input->post('link')));
                                $banner = $this->master_model->insertRecord('nabcons_assessment_stage',$arr_insert);
       			
       			$this->session->set_flashdata('success_message',"Assessment Stage added successfully.");
       			redirect(base_url().'nlms/assessmentstage');

		}
	}
	
	
	
	
	
	// Developed: Satish Aurange
	// Last Updated 29-10-2020
	public function verticalsubmissionadd()
	{
	    $this->form_validation->set_rules('pqempid', 'Employee Id','required');
	    $this->form_validation->set_rules('pqempname', 'Employee Name','required');
	    $this->form_validation->set_rules('pqfinalsubmissiondate', 'Date of Final Submission','required');
	    $this->form_validation->set_rules('pmempid', 'Employee Id','required');
	    $this->form_validation->set_rules('pmempname', 'Employee Name','required');
	    $this->form_validation->set_rules('pmfinalsubmissiondate', 'Date of Final Submission','required');
	    $this->form_validation->set_rules('costempid', 'Employee Id','required');
	    $this->form_validation->set_rules('costempname', 'Employee Name','required');
	    $this->form_validation->set_rules('costfinalsubmissiondate', 'Date of Final Submission','required');
	    $this->form_validation->set_rules('leadlastsubmissiondate', 'Last date of Submission','required');
	    $this->form_validation->set_rules('action', 'Action Taken','required');
	    $this->form_validation->set_rules('remark', 'Remark','required');
	    
				 
		if($this->form_validation->run() == FALSE)
			{
			    $this->verticalsubmission();
			}
			else
			{
    	            $arr_insert = array('pqempid'   => trim($this->input->post('pqempid')),
    						  'pqempname'   => trim($this->input->post('pqempname')),
    						  'pqfinalsubmissiondate'   => trim($this->input->post('pqfinalsubmissiondate')),
    						  'pmempid'   => trim($this->input->post('pmempid')),
    						  'pmempname'   => trim($this->input->post('pmempname')),
    						  'pmfinalsubmissiondate'   => trim($this->input->post('pmfinalsubmissiondate')),
    						  'costempid'   => trim($this->input->post('costempid')),
    						  'costempname'   => trim($this->input->post('costempname')),
    						  'costfinalsubmissiondate'   => trim($this->input->post('costfinalsubmissiondate')),
    						  'leadlastsubmissiondate'   => trim($this->input->post('leadlastsubmissiondate')),
    						  'action'   => trim($this->input->post('action')),
    	  					  'remark'   => trim($this->input->post('remark')));
                               $this->master_model->insertRecord('nabcons_verticalsubmission',$arr_insert);
       			
       			$this->session->set_flashdata('success_message',"Vertical Submission added successfully.");
       			redirect(base_url().'nlms/verticalsubmission');

		}
	}
	
	
	




    // Developed: Satish Aurange
	// Last Updated 29-10-2020
	public function employeedashboardprebidqueryadd()
	{
	    $this->form_validation->set_rules('uploaded_by_employee', 'Uploaded by Employee','required');
	    $this->form_validation->set_rules('uploaded_date', 'Uploaded Date','required');
	    $this->form_validation->set_rules('remark', 'Remark','required');
	    $this->form_validation->set_rules('assign_for_review', 'Assign for Review','required');
	    
		if($this->form_validation->run() == FALSE)
			{
			    $this->employeedashboardprebidquery();
			}
			else
			{
    	            $file_name     = $_FILES['copy_prebid_query']['name'];
                    $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');
    
                    if($file_name!="")
                    {               
                        $ext = explode('.',$_FILES['copy_prebid_query']['name']); 
                        $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];
    
                        if(!in_array($ext[1],$arr_extension))
                        {
                            $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                            redirect(base_url().'nlms/employeedashboardprebidquery');
                            //redirect($this->module_url_path);  
                        }
                    }
                    $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);
    
                    $config['upload_path']   = './uploads/leads/employeedashboardprebidquery/';
                    $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
                    $config['max_size']      = '10000';
                    $config['file_name']     =  $file_name_to_dispaly;
                    $config['overwrite']     =  TRUE;
    
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
    
                    if(!$this->upload->do_upload('copy_prebid_query'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }
    
                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }
    
                    else
                    {
                        $filename = $this->input->post('copy_prebid_query',TRUE);
                    }
                    
                   
    	                $arr_insert = array('uploaded_by_employee'   => trim($this->input->post('uploaded_by_employee')),
    						  'uploaded_date'   => trim($this->input->post('uploaded_date')),
    						  'assign_for_review'   => trim($this->input->post('assign_for_review')),
    						  'copy_prebid_query'   => $filename,
    	  					  'remark'   => trim($this->input->post('remark')));
                            $this->master_model->insertRecord('nabcons_employee_dashboard_prebid_query',$arr_insert);
       			
       			$this->session->set_flashdata('success_message',"Employee Dashboard Prebid Query added successfully.");
       			redirect(base_url().'nlms/employeedashboardprebidquery');

		}
	}
	
	
	
	
	
	
	
	
	// Developed: Satish Aurange
	// Last Updated 29-10-2020
	public function employeedashboardprebidmeetingadd()
	{
	    $this->form_validation->set_rules('uploaded_by_employee', 'Uploaded by Employee','required');
	    $this->form_validation->set_rules('uploaded_date', 'Uploaded Date','required');
	    $this->form_validation->set_rules('remark', 'Remark','required');
	    $this->form_validation->set_rules('assign_for_review', 'Assign for Review','required');
	    
		if($this->form_validation->run() == FALSE)
			{
			    $this->employeedashboardprebidmeeting();
			}
			else
			{
    	            $file_name     = $_FILES['copy_prebid_meeting']['name'];
                    $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');
    
                    if($file_name!="")
                    {               
                        $ext = explode('.',$_FILES['copy_prebid_meeting']['name']); 
                        $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];
    
                        if(!in_array($ext[1],$arr_extension))
                        {
                            $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                            redirect(base_url().'nlms/employeedashboardprebidmeeting');
                            //redirect($this->module_url_path);  
                        }
                    }
                    $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);
    
                    $config['upload_path']   = './uploads/leads/employeedashboardprebidmeeting/';
                    $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
                    $config['max_size']      = '10000';
                    $config['file_name']     =  $file_name_to_dispaly;
                    $config['overwrite']     =  TRUE;
    
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
    
                    if(!$this->upload->do_upload('copy_prebid_meeting'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }
    
                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }
    
                    else
                    {
                        $filename = $this->input->post('copy_prebid_meeting',TRUE);
                    }
                    
                   
    	                $arr_insert = array('uploaded_by_employee'   => trim($this->input->post('uploaded_by_employee')),
    						  'uploaded_date'   => trim($this->input->post('uploaded_date')),
    						  'assign_for_review'   => trim($this->input->post('assign_for_review')),
    						  'copy_prebid_meeting'   => $filename,
    	  					  'remark'   => trim($this->input->post('remark')));
                            $this->master_model->insertRecord('nabcons_employee_dashboard_prebid_meeting',$arr_insert);
       			
       			$this->session->set_flashdata('success_message',"Employee Dashboard Prebid Meeting added successfully.");
       			redirect(base_url().'nlms/employeedashboardprebidmeeting');
		}
	}
	
	
	
	
	
	// Developed: Satish Aurange
	// Last Updated 29-10-2020
	public function employeedashboardcostingadd()
	{
	    $this->form_validation->set_rules('uploaded_by_employee', 'Uploaded by Employee','required');
	    $this->form_validation->set_rules('uploaded_date', 'Uploaded Date','required');
	    $this->form_validation->set_rules('remark', 'Remark','required');
	    $this->form_validation->set_rules('assign_for_review', 'Assign for Review','required');
	    
		if($this->form_validation->run() == FALSE)
			{
			    $this->employeedashboardcosting();
			}
			else
			{
    	            $file_name     = $_FILES['copy_of_costing']['name'];
                    $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');
    
                    if($file_name!="")
                    {               
                        $ext = explode('.',$_FILES['copy_of_costing']['name']); 
                        $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];
    
                        if(!in_array($ext[1],$arr_extension))
                        {
                            $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                            redirect(base_url().'nlms/employeedashboardcosting');
                            //redirect($this->module_url_path);  
                        }
                    }
                    $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);
    
                    $config['upload_path']   = './uploads/leads/employeedashboardcosting/';
                    $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
                    $config['max_size']      = '10000';
                    $config['file_name']     =  $file_name_to_dispaly;
                    $config['overwrite']     =  TRUE;
    
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
    
                    if(!$this->upload->do_upload('copy_of_costing'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }
    
                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }
    
                    else
                    {
                        $filename = $this->input->post('copy_of_costing',TRUE);
                    }
                    
                   
    	                $arr_insert = array('uploaded_by_employee'   => trim($this->input->post('uploaded_by_employee')),
    						  'uploaded_date'   => trim($this->input->post('uploaded_date')),
    						  'assign_for_review'   => trim($this->input->post('assign_for_review')),
    						  'copy_of_costing'   => $filename,
    	  					  'remark'   => trim($this->input->post('remark')));
                            $this->master_model->insertRecord('nabcons_employee_dashboard_prebid_costing',$arr_insert);
       			
       			$this->session->set_flashdata('success_message',"Employee Dashboard for Costing added successfully.");
       			redirect(base_url().'nlms/employeedashboardcosting');
		}
	}


    
    // Developed: Satish Aurange
	// Last Updated 29-10-2020
	public function finalverticalsubmissionadd()
	{
	    $this->form_validation->set_rules('uploaded_by_employee', 'Uploaded by Employee','required');
	    $this->form_validation->set_rules('remark', 'Remark','required');
	    $this->form_validation->set_rules('assign_for_review', 'Assign Cordinator for Review','required');
	    
		if($this->form_validation->run() == FALSE)
			{
			    $this->finalverticalsubmission();
			}
			else
			{
    	            $file_name     = $_FILES['copy_of_final_quote']['name'];
                    $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');
    
                    if($file_name!="")
                    {               
                        $ext = explode('.',$_FILES['copy_of_final_quote']['name']); 
                        $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];
    
                        if(!in_array($ext[1],$arr_extension))
                        {
                            $this->session->set_flashdata('error_message','Please upload png/jpg files.');
                            redirect(base_url().'nlms/finalverticalsubmission');
                           
                        }
                    }
                    $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);
    
                    $config['upload_path']   = './uploads/leads/finalverticalsubmission/';
                    $config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip'; 
                    $config['max_size']      = '10000';
                    $config['file_name']     =  $file_name_to_dispaly;
                    $config['overwrite']     =  TRUE;
    
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
    
                    if(!$this->upload->do_upload('copy_of_final_quote'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path);  
                    }
    
                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }
    
                    else
                    {
                        $filename = $this->input->post('copy_of_final_quote',TRUE);
                    }
                    
                   
    	                $arr_insert = array('uploaded_by_employee'   => trim($this->input->post('uploaded_by_employee')),
    						  'assign_for_review'   => trim($this->input->post('assign_for_review')),
    						  'copy_of_final_quote'   => $filename,
    	  					  'remark'   => trim($this->input->post('remark')));
                            $this->master_model->insertRecord('nabcons_final_vertical_submission',$arr_insert);
       			
       			$this->session->set_flashdata('success_message',"Final Vertical Submission added successfully.");
       			redirect(base_url().'nlms/finalverticalsubmission');
		}
	}
	
	
	
	
	
	
	
	
	// Developed: Satish Aurange
	// Last Updated 29-10-2020
	public function closingleadadd()
	{
	    $this->form_validation->set_rules('cordinatorname', 'Cordinator Name','required');
	    $this->form_validation->set_rules('closingremark', 'Closing Remarks','required');
	    $this->form_validation->set_rules('status', 'Status','required');
	    $this->form_validation->set_rules('date', 'Date','required');
	    
		if($this->form_validation->run() == FALSE)
			{
			    $this->closinglead();
			}
			else
			{
    	            $arr_insert = array('cordinatorname'   => trim($this->input->post('cordinatorname')),
    						  'closingremark'   => trim($this->input->post('closingremark')),
    						  'status'   => trim($this->input->post('status')),
    	  					  'date'   => trim($this->input->post('date')));
                               $this->master_model->insertRecord('nabcons_closing_lead',$arr_insert);
       			
       			$this->session->set_flashdata('success_message',"Closing the Lead added successfully.");
       			redirect(base_url().'nlms/closinglead');

		}
	}

}