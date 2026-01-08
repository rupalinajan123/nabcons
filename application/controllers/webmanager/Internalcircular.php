<?php 
//   Controller for: internalcircular
// Author: Satish Aurange
// last updated : 23-11-2020 
defined('BASEPATH') OR exit('No direct script access allowed');

class Internalcircular extends CI_Controller {

	function __construct() {

        parent::__construct();
        if($this->session->userdata('nabcons_id')=="") 
        { 
            redirect(base_url().'webmanager/login'); 
        }
        $this->load->helper('nlms_helper');
        $this->arr_view_data      = [];
        $this->user_id            =  $this->session->userdata('nabcons_id');
        $this->name               =  $this->session->userdata('nabcons_username');
        $this->ip                 =  $this->input->ip_address();
        $this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/internalcircular";
        $this->module_title       = "Internal Circular";
        $this->module_url_slug    = "internalcircular";
        $this->module_view_folder = "internalcircular/";    
    }


	
	public function add()
 	{
 	    $db_bread="";

		if(isset($_POST['submit']))

		{
				$this->form_validation->set_rules('circular_name', 'Circular Name','required');		
				$this->form_validation->set_rules('section_name', 'Section Name','required');		
				$this->form_validation->set_rules('date', 'Date','required');
				
				
				if ($this->form_validation->run() == TRUE )
				{
				        // Document Insert Code
				$file_name     = $_FILES['document']['name'];
                
                $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

                $config['upload_path']   = './uploads/internalcircular/';
                $config['allowed_types'] = '*';
                $config['max_size']      = '100000';
                $config['file_name']     =  $file_name_to_dispaly;
                $config['overwrite']     =  TRUE;

                $this->load->library('upload',$config);
                $this->upload->initialize($config); // Important

                if(!$this->upload->do_upload('document'))
                {  
                    $data['error'] = $this->upload->display_errors();
                    $this->session->set_flashdata('error_message',$this->upload->display_errors());
                    redirect($this->module_url_path.'/add_leads');  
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
						
						$circular_name              = trim($this->input->post('circular_name'));
						
						$section_name           =  trim($this->input->post('section_name'));
						
						$date            = trim($this->input->post('date'));

						$insert_data = array(

												'circular_name' => $circular_name,

												'section_name' => $section_name,

												'date' => $date,
												
												'document' => $filename,

												);

									

							$inserted_id=$this->master_model->insertRecord("nabcons_internalcircular",$insert_data);

							$inserted_id = mysqli_insert_id($this->db->conn_id);
							 
                            $last_modified     = date('Y-m-d H:i:s');
                            
								$logs_data = array(

											'logs_title'         => 'Add'.$this->module_title,
											
											'logs_description'   => serialize($insert_data),
											
											'logs_previous_data' => NULL,
											
											'logs_emp_id'        =>$this->user_id,  
											
											'ip_address'         => $this->ip,
											
											'log_type'           => "Add",
											
											'log_created_on'     => $last_modified

									);

									$this->master_model->insertRecord("logs_master",$logs_data);
									

							$this->session->set_flashdata('success_message','Internal Circular added successfully');
							
							redirect($this->module_url_path);

				}

		}

		
		$this->arr_view_data['page_title']      = " Add Internal Circular";
		$this->arr_view_data['module_title']    = $this->module_title;
		$this->arr_view_data['module_url_path'] = $this->module_url_path;
		$this->arr_view_data['middle_content']  = $this->module_view_folder."add";
		$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
 
	}
	
	
	
	
    public function index()
	{ 	
			$internalcircular_info =$this->master_model->getRecords("nabcons_internalcircular",'','',array('internalcircularid'=>'desc'));
			$this->arr_view_data['page_title']      = $this->module_title." List";
			$this->arr_view_data['module_title']    = $this->module_title;
			$this->arr_view_data['module_url_path'] = $this->module_url_path;
			$this->arr_view_data['internalcircular_info']       = $internalcircular_info;
			$this->arr_view_data['middle_content']  = $this->module_view_folder."internalcircular_list";
			$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
	}
	
	
	
	
	public function edit($id)
    {   
    
 		if ($id=='') 
        {
            redirect($this->module_url_path); 
        }   

        if(is_numeric($id))
        {   
            
            $this->db->where('internalcircularid',$id);
            $arr_data = $this->master_model->getRecords('nabcons_internalcircular');
            
            if($this->input->post('submit'))
            { 
                $this->form_validation->set_rules('circular_name', 'Circular Name','required');		
				$this->form_validation->set_rules('section_name', 'Section Name','required');		
				$this->form_validation->set_rules('date', 'Date','required');
                
                //$this->form_validation->set_rules('document','Document', 'callback_handle_upload[edit]');
             
                if($this->form_validation->run() == TRUE)
                {

                	 $old_document_name = $this->input->post('old_document_name');
                    if(!empty($_FILES['document']) && $_FILES['document']['name'] !='')
                    {
                    $file_name     = $_FILES['document']['name'];
                    $arr_extension = array('png','jpg','JPEG','PNG','pdf','doc','jpeg');

                   
                   // print_r($_FILES['new_img_name']);die;
                    $file_name = $_FILES['document'];
                    $arr_extension = array('png','jpg','pdf','doc','jpeg','JPEG','PNG');

                    if($file_name['name']!="")
                    {
                        $ext = explode('.',$_FILES['document']['name']); 
                        $config['file_name'] = rand(1000,90000);

                        if(!in_array($ext[1],$arr_extension))
                        {
                            $this->session->set_flashdata('error_message','Please Upload png/jpg Files.');
                            redirect($this->module_url_path.'/edit/'.$id);
                        }
                    }   

                    $file_name_to_dispaly =  $this->config->item('project_name').round(microtime(true)).str_replace(' ','_',$file_name['name']);
                    
                   
                    $config['upload_path']   = './uploads/internalcircular/';
                    $config['allowed_types'] = 'JPEG|PNG|png|jpg|pdf|doc';  
                    $config['max_size']      = '10000';
                    $config['file_name']     = $file_name_to_dispaly;
                    $config['overwrite']     = TRUE;
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
                    
                    if(!$this->upload->do_upload('document'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                         redirect($this->module_url_path.'/edit/'.$id);
                    }
                    if($file_name['name']!="")
                    {   
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }

                    else
                    {
                        $filename = $this->input->post('document',TRUE);
                    }
                }
                else
                {
                    $filename = $old_document_name;
                }
                
                   $circular_name              = trim($this->input->post('circular_name'));
				   $section_name           =  trim($this->input->post('section_name'));
				   $date            = trim($this->input->post('date'));
                   

                    $arr_update = array(
                        'document'    => $filename,
                        'circular_name' => $circular_name,
                        'section_name' => $section_name,
                        'date'          => $date,
                        
                    );
                    $arr_where     = array(
                                        "internalcircularid" => $id
                                       );
                   $this->master_model->updateRecord('nabcons_internalcircular',$arr_update,$arr_where);
                     
                    
                    if($id > 0)
                    {              
                        $logs_data = array(

                                                'logs_title' => 'Update '.$this->module_title,

                                                'logs_description' => serialize($arr_update),

                                                'logs_previous_data' => serialize($arr_data),

                                                'logs_emp_id' =>$this->user_id,  

                                                'ip_address' => $this->ip,

                                                'log_type' => "Update ",

                                                'log_created_on' =>  date('Y-m-d H:i:s') 

                                        );

                                        $this->master_model->insertRecord("logs_master",$logs_data);
                       /*Activity Log*/
                        $this->session->set_flashdata('success_message',$this->module_title." Updated Successfully.");
                    }

                    else
                    {
                        $this->session->set_flashdata('error_message'," Something Went Wrong While Updating The ".ucfirst($this->module_title).".");
                    }
                    redirect($this->module_url_path);
                }   
                
            }
            
        }
        else
        {
            $this->session->set_flashdata('error_message','Invalid Selection Of Record');
            redirect($this->module_url_path);
        }
         
        $this->arr_view_data['internalcircular_info']        = $arr_data;
        $this->arr_view_data['page_title']      = "Edit ".$this->module_title;
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."edit";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    }
	
}