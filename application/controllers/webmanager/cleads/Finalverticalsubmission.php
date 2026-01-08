<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');



class Finalverticalsubmission extends CI_Controller 
{

	public function __construct()

  	{

   		parent::__construct();

		if($this->session->userdata('nabcons_id')=="") 
		{ 
				redirect(base_url().'webmanager/admin'); 
		}

  		 
		$this->arr_view_data      = [];
		$this->user_id            =  $this->session->userdata('nabcons_id');
		$this->name               =  $this->session->userdata('nabcons_username');
		$this->ip                 =  $this->input->ip_address();
		$this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/finalverticalsubmission";
		$this->module_title       = "Final Vertical Submission";
		$this->module_url_slug    = "finalverticalsubmission";
		$this->module_view_folder = "leads/finalverticalsubmission/";     

	}

	public function index()
	{ 
			 
			$page_info =$this->master_model->getRecords("externaluserlead");
			$this->arr_view_data['page_title']      = $this->module_title." List";
			//$this->arr_view_data['page_title']      = $this->module_title." Add";
			$this->arr_view_data['module_title']    = $this->module_title;
			$this->arr_view_data['module_url_path'] = $this->module_url_path;
			$this->arr_view_data['page_info']       = $page_info;
			$this->arr_view_data['middle_content']  = $this->module_view_folder."lead_list";
			//$this->arr_view_data['middle_content']  = $this->module_view_folder."add";
			$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
		  
	}

	

	public function add()
 	{
 	    //print_r('add'); exit();
 	    $db_bread="";

		if(isset($_POST['submit']))

		{

				$this->form_validation->set_rules('title_english', 'Title in English',

				 'required|alpha_numeric_spaces|min_length[3]');		

				$this->form_validation->set_rules('title_marathi', 'Title in Marathi',

				 'required');	

				$this->form_validation->set_rules('url_word', 'URL Title',

				 'required|min_length[2]|is_unique[nabcons_page_master.url_word ]');	

				$this->form_validation->set_rules('desc_english', 'Description in English',

				 'required|min_length[5]');

				$this->form_validation->set_rules('desc_marathi', 'Description in Marathi',

				 'required|min_length[5]');

				$this->form_validation->set_rules('page_type', 'Page Type', 'required|alpha_numeric_spaces');	

				$this->form_validation->set_rules('status', 'Status', 'required');	

				

				if ($this->form_validation->run() == TRUE )

				{

						$title_english = trim($this->input->post('title_english'));
						
						$title_marathi =  trim($this->input->post('title_marathi'));
						
						$url_word      = trim($this->input->post('url_word'));
						
						$desc_english  = trim($this->input->post('desc_english'));
						
						$desc_marathi  = trim($this->input->post('desc_marathi'));
						
						$page_type     = trim($this->input->post('page_type'));
						
						$status        = trim($this->input->post('status'));
						
						$last_modified = date('Y-m-d H:i:s')	;
						
						
						
						$breadcrums1   = trim($this->input->post('breadcrums1'));
						
						$breadcrums2   = trim($this->input->post('breadcrums2'));
						
						$breadcrums3   = trim($this->input->post('breadcrums3'));

						

							if($breadcrums1!="")

							{$db_bread = $breadcrums1;}

							if($breadcrums2!="")

							{$db_bread.= '-'.$breadcrums2;}

							if($breadcrums3!="")

							{$db_bread.= '-'.$breadcrums3;}

							

						$insert_data = array(

												'name' => $name,

												'emailid' => $emailid,

												'mobile' => $mobile,

												'type_of_lead' => $type_of_lead,

												'source_of_lead' => $source_of_lead,

												'page_type' => $page_type,

												'status' => $status,

												'last_modified' =>$last_modified,

												'breadcrums' => $db_bread 

												);

									

							$inserted_id=$this->master_model->insertRecord("page_master",$insert_data);

							$inserted_id = mysqli_insert_id($this->db->conn_id);

							 

								$logs_data = array(

											'logs_title' => 'Add'.$this->module_title,

											'logs_description' => serialize($insert_data),

											'logs_previous_data' => NULL,

											'logs_emp_id' =>$this->user_id,  

											'ip_address' => $this->ip,

											'log_type' => "Add",

											'log_created_on' => $last_modified

									);

									$this->master_model->insertRecord("logs_master",$logs_data);

									

							$this->session->set_flashdata('success_message','Page added successfully,  Please add Meta Keywords and Description');

							redirect($this->module_url_path."/edit/".$inserted_id);

				}

		}

		$firstbread = $this->master_model->getRecords("breadcrums",array("index"=>1));
 
 		$secondbread = $this->master_model->getRecords("breadcrums",array("index"=>2));
 
 		$thirdbread = $this->master_model->getRecords("breadcrums",array("index"=>3));

		//print_r($secondbread); exit;

		$this->arr_view_data['page_title']      = " Add ".$this->module_title;
		$this->arr_view_data['module_title']    = $this->module_title;
		$this->arr_view_data['module_url_path'] = $this->module_url_path;
		$this->arr_view_data['secondbread']     = $secondbread;
		$this->arr_view_data['thirdbread']      = $thirdbread;
		$this->arr_view_data['firstbread']      = $firstbread;
// 		$this->arr_view_data['middle_content']  = $this->module_view_folder."add_page";
		$this->arr_view_data['middle_content']  = $this->module_view_folder."add";
		$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
 
	}

	

	public function edit()

	{

			$db_bread="";

			$id = $this->uri->segment(4);

			$page_info = $data['department_info'] = 

			$this->master_model->getRecords("externaluserlead",array("leadid"=>$id));

			if(isset($_POST['submit']))

			{

 				$this->form_validation->set_rules('title_english', 'Title in English', 'required|alpha_numeric_spaces|min_length[3]');		

				$this->form_validation->set_rules('title_marathi', 'Title in Marathi', 'required');

				$this->form_validation->set_rules('desc_english', 'Description in English', 'required|min_length[5]');

				$this->form_validation->set_rules('url_word', 'URL Title', 'required|min_length[2]');	

				$this->form_validation->set_rules('meta_keyword', 'Meta Keywords', 'required|min_length[3]|alpha_numeric_special|alpha_numeric_spaces'); 	

				$this->form_validation->set_rules('meta_desc', 'Meta Description', 'required|min_length[3]|alpha_numeric_special|alpha_numeric_spaces');	

				$this->form_validation->set_rules('desc_english', 'Page Description in English', 'required|min_length[5]');

				$this->form_validation->set_rules('desc_marathi', 'Page Description in Marathi', 'required|min_length[5]');

				$this->form_validation->set_rules('page_type', 'Page Type', 'required|alpha_numeric_spaces');	

				$this->form_validation->set_rules('status', 'Status', 'required');	

				

 					if ($this->form_validation->run() == TRUE )

					{

							$title_english = trim($this->input->post('title_english'));

							$title_marathi =  trim($this->input->post('title_marathi'));

							$url_word = trim($this->input->post('url_word'));

							$desc_english = trim($this->input->post('desc_english'));

							$desc_marathi = trim($this->input->post('desc_marathi'));

							$meta_keyword = trim($this->input->post('meta_keyword'));

							$meta_desc = trim($this->input->post('meta_desc'));

							$page_type = trim($this->input->post('page_type'));

							$status = trim($this->input->post('status'));

						

							 $breadcrums1 = trim($this->input->post('breadcrums1'));

							$breadcrums2 = trim($this->input->post('breadcrums2'));

							$breadcrums3 = trim($this->input->post('breadcrums3'));

							

							$last_modified = date('Y-m-d H:i:s')	;

							if($breadcrums1!="")

							{$db_bread = $breadcrums1;}

							if($breadcrums2!="")

							{$db_bread.= '-'.$breadcrums2;}

							if($breadcrums3!="")

							{$db_bread.= '-'.$breadcrums3;} 

							$last_modified = date('Y-m-d H:i:S');

							$update_data = array(

													'title_english' => $title_english,

													'title_marathi' => $title_marathi,

													'url_word' => $url_word,

													'desc_english' => $desc_english,

													'desc_marathi' => $desc_marathi,

													'page_type' => $page_type,

													'status' => $status,

													'meta_keyword'=>$meta_keyword,

													'meta_desc'=>$meta_desc,

													'last_modified' =>$last_modified ,

													'breadcrums' => $db_bread 

													);

									
									$logs_data = array(

											'logs_title' => 'Update'.$this->module_title,

											'logs_description' => serialize($update_data),

											'logs_previous_data' => serialize($page_info),

											'logs_emp_id' =>$this->user_id,  

											'ip_address' => $this->ip,

											'log_type' => "Update",

											'log_created_on' => $last_modified

									);

									 
										$this->master_model->insertRecord("logs_master",$logs_data);

										

					if($this->master_model->updateRecord("externaluserlead",$update_data,array('leadid'=>$id)))

					{

						$this->session->set_flashdata('success_message','Page updated successfully');

						redirect($this->module_url_path.'/edit/'.$id);	

					}

					}

			}

			

			$firstbread = $this->master_model->getRecords("breadcrums",array("index"=>1));

			$secondbread = $this->master_model->getRecords("breadcrums",array("index"=>2));

			$thirdbread = $this->master_model->getRecords("breadcrums",array("index"=>3));
 
			$this->arr_view_data['page_title']         = " Update".$this->module_title;
			$this->arr_view_data['module_title']       = $this->module_title;
			$this->arr_view_data['module_url_path']    = $this->module_url_path;
			$this->arr_view_data['secondbread']        = $secondbread;
			$this->arr_view_data['thirdbread']         = $thirdbread;
			$this->arr_view_data['firstbread']         = $firstbread;
			$this->arr_view_data['page_info']          = $page_info;
			$this->arr_view_data['show_last_modified'] = date("d-m-Y",strtotime($page_info[0]['last_modified']));
			$this->arr_view_data['middle_content']  = $this->module_view_folder."edit_page";
			$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
			 

	}

	
	
	// Developed by Satish Aurange
	// Last Updated  03/11/2020
	
	public function addcommercial()

	{
        
			$db_bread="";

			$id = $this->uri->segment(4);

			$page_info = $data['department_info'] = 

			$this->master_model->getRecords("externaluserlead",array("leadid"=>$id));

			if(isset($_POST['submit']))

			{
 			// 	$this->form_validation->set_rules('name', 'Name','required');
	   // $this->form_validation->set_rules('emailid', 'Email','required');
	   // $this->form_validation->set_rules('mobile', 'Mobile Number','required');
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
 					if ($this->form_validation->run() == TRUE )
					{
							$name = trim($this->input->post('name'));
							$emailid =  trim($this->input->post('emailid'));
							$mobile = trim($this->input->post('mobile'));
							$type_of_lead = trim($this->input->post('type_of_lead'));
							$area_of_operation = trim($this->input->post('area_of_operation'));
							$type_of_service = trim($this->input->post('type_of_service'));
							$lead_description = trim($this->input->post('lead_description'));
							$link = trim($this->input->post('link'));
							$eligibility_criteria = trim($this->input->post('eligibility_criteria'));
							$turn_over_criteria = trim($this->input->post('turn_over_criteria'));
							$document = 'doc';
							$other1 = trim($this->input->post('other1'));
							$other2 = trim($this->input->post('other2'));
							$other3 = trim($this->input->post('other3'));
							$total_years_operation = trim($this->input->post('total_years_operation'));
							$specialization = trim($this->input->post('specialization'));
							$years_of_experience = trim($this->input->post('years_of_experience'));
							$total_number_of_projects = trim($this->input->post('total_number_of_projects'));
							$other_details = trim($this->input->post('other_details'));
							$total_staff = trim($this->input->post('total_staff'));
							$remark = trim($this->input->post('remark'));
							$expected_date_submission = trim($this->input->post('expected_date_submission'));
							$action = trim($this->input->post('action'));
							$assign_employee = trim($this->input->post('assign_employee'));
						

				// 			 $breadcrums1 = trim($this->input->post('breadcrums1'));

				// 			$breadcrums2 = trim($this->input->post('breadcrums2'));

				// 			$breadcrums3 = trim($this->input->post('breadcrums3'));

							

				// 			$last_modified = date('Y-m-d H:i:s')	;

				// 			if($breadcrums1!="")

				// 			{$db_bread = $breadcrums1;}

				// 			if($breadcrums2!="")

				// 			{$db_bread.= '-'.$breadcrums2;}

				// 			if($breadcrums3!="")

				// 			{$db_bread.= '-'.$breadcrums3;} 

							$last_modified = date('Y-m-d H:i:S');

							$update_data = array(

													'name' => $name,

													'emailid' => $emailid,

													'mobile' => $mobile,

													'type_of_lead' => $type_of_lead,

													'area_of_operation' => $area_of_operation,

													'type_of_service' => $type_of_service,

													'lead_description' => $lead_description,

													'document'=>$document,

													'turn_over_criteria'=>$turn_over_criteria,
													
													'eligibility_criteria'=>$eligibility_criteria,
													
													'other1'=>$other1,
													
													'other2'=>$other2,
													
													'other3'=>$other3,
													
													'total_years_operation'=>$total_years_operation,
													'specialization'=>$specialization,
													'years_of_experience'=>$years_of_experience,
													'total_number_of_projects'=>$total_number_of_projects,
													'total_staff'=>$total_staff,
													'other_details'=>$other_details,
													'remark'=>$remark,
													'action'=>$action,
													'assign_employee'=>$assign_employee,
													'expected_date_submission'=>$expected_date_submission,
													'link'=>$link,

													'last_modified' =>$last_modified
													);

									
									$logs_data = array(

											'logs_title' => 'Update'.$this->module_title,

											'logs_description' => serialize($update_data),

											'logs_previous_data' => serialize($page_info),

											'logs_emp_id' =>$this->user_id,  

											'ip_address' => $this->ip,

											'log_type' => "Update",

											'log_created_on' => $last_modified

									);

									 
										$this->master_model->insertRecord("logs_master",$logs_data);

										$this->master_model->insertRecord("nabcons_assessment_deriving_commercial",$update_data);
										$this->session->set_flashdata('success_message','Assessment Added successfully');

						redirect($this->module_url_path);

				// 	if($this->master_model->updateRecord("externaluserlead",$update_data,array('leadid'=>$id)))

				// 	{

				// 		$this->session->set_flashdata('success_message','Page updated successfully');

				// 		redirect($this->module_url_path.'/edit/'.$id);	

				// 	}

					}

			}

			

			$firstbread = $this->master_model->getRecords("breadcrums",array("index"=>1));

			$secondbread = $this->master_model->getRecords("breadcrums",array("index"=>2));

			$thirdbread = $this->master_model->getRecords("breadcrums",array("index"=>3));
 
			$this->arr_view_data['page_title']         = " Update".$this->module_title;
			$this->arr_view_data['module_title']       = $this->module_title;
			$this->arr_view_data['module_url_path']    = $this->module_url_path;
			$this->arr_view_data['secondbread']        = $secondbread;
			$this->arr_view_data['thirdbread']         = $thirdbread;
			$this->arr_view_data['firstbread']         = $firstbread;
			$this->arr_view_data['page_info']          = $page_info;
			$this->arr_view_data['show_last_modified'] = date("d-m-Y",strtotime($page_info[0]['last_modified']));
			$this->arr_view_data['middle_content']  = $this->module_view_folder."addcommercial";
			$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
	}
	

	//status change

	public function changeStatus()

	{

		$lead_id = $this->uri->segment(4);

		$lead_status = $this->uri->segment(5);

		

		if($lead_status=='Active'){$newstatus = 'Inactive'; }

		else if($lead_status=='Inactive'){$newstatus = 'Active';}

	

		if($this->master_model->updateRecord("externaluserlead",array('status'=>$newstatus),array('leadid'=>$lead_id)))

		{

			$this->session->set_flashdata('success_message','Lead status changed successfully.');										         

			redirect($this->module_url_path);	

		}

		else

		{

			$this->session->set_flashdata('error_message','Error while updating Lead status.');										         

			redirect($this->module_url_path);	

		}

	}

	

	public function delete($id  = 0)

	{
		$last_modified = date('Y-m-d H:i:S');

		$page_info = $this->master_model->getRecords("externaluserlead",array("leadid"=>$id));

			
		$this->master_model->deleteRecord("externaluserlead",'leadid',$id);

			$logs_data = array(

						'logs_title' => 'Delete '.$this->module_title,

						'logs_description' => serialize($page_info),

						'logs_previous_data' => serialize($page_info),

						'logs_emp_id' =>$this->user_id,  

						'ip_address' => $this->ip,

						'log_type' => "Delete",

						'log_created_on' => $last_modified

				);

		 
		$this->master_model->insertRecord("logs_master",$logs_data);

		$this->session->set_flashdata('success_message','Lead deleted successfully');

		redirect($this->module_url_path);

	}

	 

	

	public function details()

	{

		$id = $this->uri->segment(4);

		
		$page_info =  $this->master_model->getRecords("externaluserlead",array("leadid"=>$id));

		$this->arr_view_data['page_title']         = " Detail ".$this->module_title;
		$this->arr_view_data['module_title']       = $this->module_title;
		$this->arr_view_data['module_url_path']    = $this->module_url_path;
		
		$this->arr_view_data['page_info']          = $page_info;
		$this->arr_view_data['show_last_modified'] = date("d-m-Y",strtotime($page_info[0]['last_modified']));
		$this->arr_view_data['middle_content']  = $this->module_view_folder."lead_details";
		$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
 	
	}

	public function alpha_numeric_underscore($str)

	{

		if( ! preg_match("/^([-a-z0-9_ ])+$/i", $str))

		{

			$this->form_validation->set_message('alpha_numeric_dash_space','Please enter alphanumeric only...');

			return FALSE;

		}

		else

		{

			return TRUE;

		}

	}


}