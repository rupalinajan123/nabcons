<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Assessmentcommercial extends CI_Controller 
{
	public function __construct()
	{

		parent::__construct();

		if($this->session->userdata('nabcons_id')=="") 
		{ 
			redirect(base_url().'webmanager/login'); 
		}


		$this->arr_view_data      = [];
		$this->user_id            =  $this->session->userdata('nabcons_id');
		$this->name               =  $this->session->userdata('nabcons_username');
		$this->ip                 =  $this->input->ip_address();
		$this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/cleads/assessmentcommercial";
		$this->module_title       = "Assessment Commercial";
		$this->module_url_slug    = "assessmentcommercial";
		$this->module_view_folder = "leads/assessmentcommercial/";     

	}


	public function removeDocument()
	{
		$arr_data = array();
		$id=$this->input->post('id');
		$this->db->where('id',$id);
		$arr_data  = $this->master_model->getRecords('assement_extra_document'); 
		$str = '';

		if(!empty($arr_data))
		{
			 
			$this->master_model->deleteRecord('assement_extra_document',array('id' => $id));
			$str = "done";
		}
		else
		{
			$str = "error";
		}
		echo $str;
	}

	public function get_employee()
	{
		$arr_data = array();
		$id=$this->input->post('emp_id');
		$this->db->where('id',$id);
		$arr_data  = $this->master_model->getRecords('employee'); 
		$str = '';

		if(!empty($arr_data))
		{
			$str = $arr_data[0]['full_name'];
		}
		else
		{
			$str = "error";
		}
		echo $str;
	}

	public function index()
	{ 
		$lead_info =$this->master_model->getRecords("nabcons_leads");
		$this->arr_view_data['page_title']      = $this->module_title." List";
		$this->arr_view_data['module_title']    = $this->module_title;
		$this->arr_view_data['module_url_path'] = $this->module_url_path;
		$this->arr_view_data['lead_info']       = $lead_info;
		$this->arr_view_data['middle_content']  = $this->module_view_folder."assessmentcommercial_list";
		$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
	}

	
 



	//status change

			public function changeStatus()

			{

				$lead_id = $this->uri->segment(5);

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

				$lead_info = $this->master_model->getRecords("nabcons_leads",array("leadid"=>$id));


				$this->master_model->deleteRecord("nabcons_leads",'leadid',$id);

				$logs_data = array(

					'logs_title'         => 'Delete '.$this->module_title,
					
					'logs_description'   => serialize($lead_info),
					
					'logs_previous_data' => serialize($lead_info),
					
					'logs_emp_id'        =>$this->user_id,  
					
					'ip_address'         => $this->ip,
					
					'log_type'           => "Delete",
					
					'log_created_on'     => $last_modified

				);


				$this->master_model->insertRecord("logs_master",$logs_data);

				$this->session->set_flashdata('success_message','Lead deleted successfully');

				redirect($this->module_url_path);

			}





			public function details()

			{
				$id = $this->uri->segment(5);
				$lead_info =  $this->master_model->getRecords("nabcons_leads",array("leadid"=>$id));

				$this->arr_view_data['page_title']         = " Detail ".$this->module_title;
				$this->arr_view_data['module_title']       = $this->module_title;
				$this->arr_view_data['module_url_path']    = $this->module_url_path;

				$this->arr_view_data['lead_info']          = $lead_info;
				$this->arr_view_data['show_last_modified'] = date("d-m-Y",strtotime($lead_info[0]['last_modified']));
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







	// Developed by Satish Aurange
	// Last Updated  04/11/2020

			public function addcommercial()
			{

				

				$id = $this->uri->segment(5);
				$isExists = array();
				$isExists = $this->master_model->getRecords('nabcons_assessment',array('ldid' => $id));
				$this->arr_view_data['emp_name'] = '';
				if(!empty($isExists) && count($isExists) > 0)
				{	
					$empData = getEmpoloyee($isExists[0]['assign_employee']);
					$this->arr_view_data['emp_name'] = !empty($empData)&&$empData['full_name']!=''?$empData['full_name']:'';


					$this->arr_view_data['extraDoc'] = 
					$this->master_model->getRecords('assement_extra_document',array('assessment_deriving_commercial' =>  $id));
				}

				$page_info = $data['department_info'] =   $this->master_model->getRecords("nabcons_leads",array("leadid"=>$id));

				if(isset($_POST['submit']))
				{
					$aData = array();
					$aData['error'] = '';
					$this->form_validation->set_rules('name', 'Name','required');
					$this->form_validation->set_rules('emailid', 'Email','required');
					$this->form_validation->set_rules('mobile', 'Mobile Number','required');
					$this->form_validation->set_rules('type_of_lead', 'Type of Lead','required');
					$this->form_validation->set_rules('area_of_operation', 'Area of Operation','required');
					$this->form_validation->set_rules('type_of_services', 'Type of Service','required');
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
						$leadid = trim($this->input->post('leadid'));
						$name = trim($this->input->post('name'));
						$emailid =  trim($this->input->post('emailid'));
						$mobile = trim($this->input->post('mobile'));
						$type_of_lead = trim($this->input->post('type_of_lead'));
						$area_of_operation = trim($this->input->post('area_of_operation'));
						$type_of_services = trim($this->input->post('type_of_services'));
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
						
						$last_modified = date('Y-m-d H:i:S');

						$update_data = array(

							'ldid' => $leadid,

							/*'name' => $name,

							'emailid' => $emailid,

							'mobile' => $mobile,

							'type_of_lead' => $type_of_lead,

							'area_of_operation' => $area_of_operation,

							'type_of_service' => $type_of_service,

							'lead_description' => $lead_description,

							'document'=>$document,*/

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
							//'link'=>$link,

							'last_modified' =>$last_modified
						);





						$assign_emp_data = array(

							'assessmentcommercial'=>$assign_employee,
							'type_of_services' => $type_of_services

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
						$this->master_model->updateRecord("nabcons_leads",$assign_emp_data,array('leadid'=>$leadid));
						if(!empty($isExists) && count($isExists) > 0)
						{
							$this->master_model->updateRecord("nabcons_assessment",$update_data,array('	adcid' => $isExists[0]['adcid']));
							$this->session->set_flashdata('success_message','Assessment Updated successfully');
						}
						else
						{

							$this->master_model->insertRecord("nabcons_assessment",$update_data);
							$this->session->set_flashdata('success_message','Assessment Added successfully');
						}	

						$assessment_id =  $this->db->insert_id();
						if($id>0)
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
								$config['allowed_types'] = 'png|jpg|jpeg|pdf|doc|zip';
								$config['overwrite'] = TRUE;
								$config['file_name'] = $file_name_to_dispaly;
								$this->load->library('upload',$config);
								$this->upload->initialize($config);
								if(!$this->upload->do_upload('image'))
								{
									$aData['error'] = $this->upload->display_errors();
									$this->session->set_flashdata('error_message',"Please select valid file formate ");
									redirect($this->module_url_path.'/addcommercial/'.$id);

								}else{
									$aFile[] = $this->upload->data();
								}


							}

							if($aData['error'] == '')
							{  
								for($i = 0; $i < count($aFile); $i++){
									$insert_data = array(
										'assessment_deriving_commercial	'     => $assessment_id,
										'document'      => $aFile[$i]['file_name']
									);

									$res =    $this->master_model->insertRecord("assement_extra_document",$insert_data);
								}
							}
							 }
							

						}
						  redirect(base_url().'webmanager/cleads/leads');	
					//	redirect($this->module_url_path);
					}

				}



// 			$firstbread = $this->master_model->getRecords("breadcrums",array("index"=>1));

// 			$secondbread = $this->master_model->getRecords("breadcrums",array("index"=>2));

// 			$thirdbread = $this->master_model->getRecords("breadcrums",array("index"=>3));

				
                if(!empty($isExists))
                {

				 
					$this->arr_view_data['page_title']         = "Edit " .$this->module_title;
				}
				else
				{

					$this->arr_view_data['page_title']         = "Add " .$this->module_title;
				}

				
				$this->arr_view_data['assementData']       = $isExists;
				$this->arr_view_data['page_info']          = $page_info;
				$this->arr_view_data['module_title']       = $this->module_title;
				$this->arr_view_data['module_url_path']    = $this->module_url_path;
// 			$this->arr_view_data['secondbread']        = $secondbread;
// 			$this->arr_view_data['thirdbread']         = $thirdbread;
// 			$this->arr_view_data['firstbread']         = $firstbread;
				$this->arr_view_data['show_last_modified'] = date("d-m-Y",strtotime($page_info[0]['last_modified']));
				$this->arr_view_data['middle_content']  = $this->module_view_folder."addcommercial";
				$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
			}


		}