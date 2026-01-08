<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');



class Internaluserlead extends CI_Controller 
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
		$this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/internaluserlead";
		$this->module_title       = "Internal Leads";
		$this->module_url_slug    = "internaluserlead";
		$this->module_view_folder = "internaluserlead/";     

	}

	public function index()
	{ 
			 
			$page_info =$this->master_model->getRecords("internaluserlead");
			$this->arr_view_data['page_title']      = $this->module_title." List";
			$this->arr_view_data['module_title']    = $this->module_title;
			$this->arr_view_data['module_url_path'] = $this->module_url_path;
			$this->arr_view_data['page_info']       = $page_info;
			$this->arr_view_data['middle_content']  = $this->module_view_folder."lead_list";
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
		$this->arr_view_data['middle_content']  = $this->module_view_folder."add_page";
		$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
 
	}

	

	public function edit()

	{		

			$db_bread="";

			$id = $this->uri->segment(4);

			$page_info = $data['department_info'] = 

			$this->master_model->getRecords("internaluserlead",array("leadid"=>$id));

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

										

					if($this->master_model->updateRecord("internaluserlead",$update_data,array('leadid'=>$id)))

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

	

	//status change

	public function changeStatus()

	{

		$lead_id = $this->uri->segment(4);

		$lead_status = $this->uri->segment(5);

		

		if($lead_status=='Active'){$newstatus = 'Inactive'; }

		else if($lead_status=='Inactive'){$newstatus = 'Active';}

	

		if($this->master_model->updateRecord("internaluserlead",array('status'=>$newstatus),array('leadid'=>$lead_id)))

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

		$page_info = $this->master_model->getRecords("internaluserlead",array("leadid"=>$id));
        
			
		$this->master_model->deleteRecord("internaluserlead",'leadid',$id);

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

		
		$page_info =  $this->master_model->getRecords("internaluserlead",array("leadid"=>$id));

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