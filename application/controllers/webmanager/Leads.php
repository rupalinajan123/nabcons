<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');



class Leads extends CI_Controller 
{

	public function __construct()

  	{

   		parent::__construct();
		
		// Check User Permission
		hasModuleAccess(18);//set same module id as in module_master table


		$this->arr_view_data      = [];
		$this->user_id            =  $this->session->userdata('nabcons_id');
		$this->emp_id             =  $this->session->userdata('nabcons_emp_id');
		$this->name               =  $this->session->userdata('nabcons_username');
		$this->ip                 =  $this->input->ip_address();
		$this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/leads";
		$this->module_title       = "Leads";
		$this->module_url_slug    = "leads";
		$this->module_view_folder = "leads/leads/";     

	}

	public function index()
	{ 
			$lead_info =$this->master_model->getRecords("nabcons_leads");
			$this->arr_view_data['page_title']      = $this->module_title." List";
			$this->arr_view_data['module_title']    = $this->module_title;
			$this->arr_view_data['module_url_path'] = $this->module_url_path;
			$this->arr_view_data['lead_info']       = $lead_info;
			$this->arr_view_data['middle_content']  = $this->module_view_folder."lead_list";
			$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
	}

	

	public function add()
 	{
 	    $db_bread="";

		if(isset($_POST['submit']))

		{
				$this->form_validation->set_rules('name', 'Name','required');		
				$this->form_validation->set_rules('emailid', 'Email','required');		
				$this->form_validation->set_rules('mobile', 'Mobile','required');
				$this->form_validation->set_rules('type_of_lead', 'Type of Lead','required');
				$this->form_validation->set_rules('source_of_lead', 'Source of Lead','required');
				$this->form_validation->set_rules('area_of_operation', 'Area of Operation','required');
				$this->form_validation->set_rules('lead_description', 'Lead Description','required');
				$this->form_validation->set_rules('document', 'Lead Documents','required|callback_handle_upload[add]');

				if ($this->form_validation->run() == TRUE )
				{
				        // Document Insert Code
				$file_name     = $_FILES['document']['name'];
                $arr_extension = array('png','jpg','jpeg','PNG','JPEG','pdf','doc','zip');

                if($file_name!="")
                {     
                    $ext = explode('.',$_FILES['document']['name']); 
                    $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];

                    if(!in_array($ext[1],$arr_extension))
                    {
                        $this->session->set_flashdata('error_message','Please upload png/jpg/pdf/doc/zip files.');
                        redirect($this->module_url_path);  
                    }
                }
                $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

                $config['upload_path']   = './uploads/leads/';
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

						$name = trim($this->input->post('name'));
						
						$emailid =  trim($this->input->post('emailid'));
						
						$mobile      = trim($this->input->post('mobile'));
						
						$type_of_lead  = trim($this->input->post('type_of_lead'));
						
						$source_of_lead  = trim($this->input->post('source_of_lead'));
						
						$area_of_operation     = trim($this->input->post('area_of_operation'));
						
						$lead_description        = trim($this->input->post('lead_description'));
						
						$link        = trim($this->input->post('link'));
						
						$last_modified = date('Y-m-d H:i:s')	;
						
						$leadtype = '0';  //0 for Internal Lead, 1 for External Lead

						$insert_data = array(

												'name' => $name,

												'emailid' => $emailid,

												'mobile' => $mobile,

												'type_of_lead' => $type_of_lead,

												'source_of_lead' => $source_of_lead,
												
												'sectors_or_area_of_operation' => $area_of_operation,
												
												'lead_description' => $lead_description,
												
												'document' => $filename,
												
												'link' => $link,
											
												'last_modified' =>$last_modified,

												'leadtype' => $leadtype 

												);

									

							$inserted_id=$this->master_model->insertRecord("nabcons_leads",$insert_data);

							$inserted_id = mysqli_insert_id($this->db->conn_id);

							 

								$logs_data = array(

											'logs_title' => 'Add '.$this->module_title,

											'logs_description' => serialize($insert_data),

											'logs_previous_data' => NULL,

											'logs_emp_id' =>$this->emp_id,  

											'ip_address' => $this->ip,

											'log_type' => "Add",

											'log_created_on' => $last_modified

									);

									$this->master_model->insertRecord("logs_master",$logs_data);

									

							$this->session->set_flashdata('success_message','Lead Added Successfully');

							//redirect($this->module_url_path."/edit/".$inserted_id);
							
							redirect($this->module_url_path);

				}

		}
		//print_r($secondbread); exit;
		$this->arr_view_data['page_title']      = " Add ".$this->module_title;
		$this->arr_view_data['module_title']    = $this->module_title;
		$this->arr_view_data['module_url_path'] = $this->module_url_path;
		$this->arr_view_data['middle_content']  = $this->module_view_folder."add_lead";
		$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
 
	}

	 function handle_upload($type,$secondval)
    {
              
            if($secondval=="add")
            {
                if (isset($_FILES['document']) && !empty($_FILES['document']['name']))
                {
                    $except = array('pdf','PDF','DOC','doc','DOCX','docx','xlsx');

                    if (!preg_match('/\.('.implode('|', $except).')$/', $_FILES['document']['name']))
                    {
                    $this->form_validation->set_message('handle_upload','Please Upload Valid File Type.');
                     return false;  
                    }
                    
                    
                }
                else
                {
                    $this->form_validation->set_message('handle_upload', $this->module_title." Document Is Required. ");
                    return false;
                 }

 
            }
            else
            {  
                if (isset($_FILES['document']) && !empty($_FILES['document']['name']))
                {
                    
                        $except = array('pdf','PDF');

                        if (!preg_match('/\.('.implode('|', $except).')$/', $_FILES['document']['name']))
                        {
                            $this->form_validation->set_message('handle_upload','Please Upload PDF File.');
                         return false;  
                        }
                        
                    
                } 
                 
            }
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

	

	 
	 

	

	public function details()

	{
		$id = $this->uri->segment(4);
		$lead_info =  $this->master_model->getRecords("nabcons_leads",array("leadid"=>$id));

		$this->arr_view_data['page_title']         = " Detail ".$this->module_title;
		$this->arr_view_data['module_title']       = $this->module_title;
		$this->arr_view_data['module_url_path']    = $this->module_url_path;
		
		$this->arr_view_data['lead_info']          = $lead_info;
		$this->arr_view_data['show_last_modified'] = date("d-m-Y",strtotime($lead_info[0]['last_modified']));
		$this->arr_view_data['middle_content']  = $this->module_view_folder."lead_details";
		$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
 	
	}

	 


}