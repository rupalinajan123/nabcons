<?php 
//   Controller for: circular
// Author: Samadhan Bachhav
// last updated : 07-12-2020 
defined('BASEPATH') OR exit('No direct script access allowed');

class Circular extends CI_Controller {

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
        $this->circular_access    =  hasPermission(23);
        $this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/circular";
        $this->module_title       = "Circular";
        $this->module_url_slug    = "circular";
        $this->module_view_folder = "circular/";    
    }


	
	public function add()
 	{   
        hasemployeepanelaccess();
        if ($this->circular_access == false) 
        {
            redirect($this->module_url_path); 
        } 
 	    $db_bread="";

		if(isset($_POST['submit']))

		{
				$this->form_validation->set_rules('ref_no', 'Ref No','required');		
				$this->form_validation->set_rules('circular_no', 'Circular No','required');		
				$this->form_validation->set_rules('circular_date', 'Circular Date','required');
                $this->form_validation->set_rules('circular_title', 'Circular Title','required');
                $this->form_validation->set_rules('description', 'Description','required');
                $this->form_validation->set_rules('department', 'Department','required');
                $this->form_validation->set_rules('hindi_document','Hindi Document', 'callback_handle_upload_hindi[add]');
                $this->form_validation->set_rules('english_document','english Document', 'callback_handle_upload_english[add]');
                
				
				
				if ($this->form_validation->run() == TRUE )
				{
                  $hindifilename='';
                  $englishfilename='';
				  if (isset($_FILES['hindi_document']) && !empty($_FILES['hindi_document']['name']))
                  {
                    // Document Insert Code
    				$file_name     = $_FILES['hindi_document']['name'];
                    
                    $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).'_'.str_replace(' ','',$file_name);

                    $config['upload_path']   = './uploads/circular/';
                    if(!is_dir($config['upload_path'])) mkdir($config['upload_path'], 644, TRUE);
                    $config['allowed_types'] = 'pdf|doc|docx|txt|xls|xlsx';
                    $config['max_size']      = '100000';
                    $config['file_name']     =  $file_name_to_dispaly;
                    $config['overwrite']     =  TRUE;

                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important

                    if(!$this->upload->do_upload('hindi_document'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path.'/add');  
                    }

                    if($file_name!="")
                    {
                        $file_name = $this->upload->data();
                        $hindifilename = $file_name_to_dispaly;
                    }

                    else
                    {
                        $hindifilename = $this->input->post('hindi_document',TRUE);
                    }
                  }
                //====
                // Document Insert Code
                $file_name     = $_FILES['english_document']['name'];
                
                $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).'_'.str_replace(' ','',$file_name);

                $config['upload_path']   = './uploads/circular/';
                if(!is_dir($config['upload_path'])) mkdir($config['upload_path'], 644, TRUE);
                $config['allowed_types'] = 'pdf|doc|docx|txt|xls|xlsx';
                $config['max_size']      = '100000';
                $config['file_name']     =  $file_name_to_dispaly;
                $config['overwrite']     =  TRUE;

                $this->load->library('upload',$config);
                $this->upload->initialize($config); // Important

                if(!$this->upload->do_upload('english_document'))
                {  
                    $data['error'] = $this->upload->display_errors();
                    $this->session->set_flashdata('error_message',$this->upload->display_errors());
                    redirect($this->module_url_path.'/add');  
                }

                if($file_name!="")
                {
                    $file_name = $this->upload->data();
                    $englishfilename = $file_name_to_dispaly;
                }

                else
                {
                    $englishfilename = $this->input->post('english_document',TRUE);
                }

						
						$ref_no              = trim($this->input->post('ref_no'));
						$circular_no           =  trim($this->input->post('circular_no'));
						$circular_date            = trim($this->input->post('circular_date'));
                        $circular_title    =  trim($this->input->post('circular_title'));
                        $description    =  trim($this->input->post('description'));
                        $department    =  trim($this->input->post('department'));
						$insert_data = array(

												'ref_no' => $ref_no,
												'circular_no' => $circular_no,
												'circular_date' => date('Y-m-d',strtotime($circular_date)),
                                                'circular_title'=>$circular_title,
                                                'description'=>$description,
                                                'department'=>$department,
												'hindi_document' => $hindifilename,
                                                'english_document' => $englishfilename,
                                                'uploaded_by'=>$this->user_id,
                                                'uploaded_date'=>date('Y-m-d H:i:s'),

												);

									

							$inserted_id=$this->master_model->insertRecord("nabcons_circular",$insert_data);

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
									

							$this->session->set_flashdata('success_message','Circular added successfully');
							
							redirect($this->module_url_path);

				}

		}

		$circular_dept =$this->master_model->getRecords("nabcons_dept_master",'','',array('id'=>'desc'));
        $this->arr_view_data['circular_dept']      = $circular_dept;
		$this->arr_view_data['page_title']      = " Add Circular";
		$this->arr_view_data['module_title']    = $this->module_title;
		$this->arr_view_data['module_url_path'] = $this->module_url_path;
		$this->arr_view_data['middle_content']  = $this->module_view_folder."add";
		$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
 
	}
	
    public function index($var='')
	{ 	
		hasemployeepanelaccess();
        if(!empty($var))
		{
			if(is_numeric($var))
			{
				$this->db->where('id',$var);
			}
			else
			{
				$this->db->where('type',$var);
			}
		}
		$this->db->join("nabcons_dept_master", 'nabcons_circular.department=nabcons_dept_master.id');
			$circular_info =$this->master_model->getRecords("nabcons_circular",'',array('nabcons_circular.*', 'nabcons_dept_master.title as deptname'),array('id'=>'desc'));
			//echo $this->db->last_query();exit;
			$this->arr_view_data['page_title']      = $this->module_title." List";
			$this->arr_view_data['module_title']    = $this->module_title;
			$this->arr_view_data['module_url_path'] = $this->module_url_path;
			$this->arr_view_data['circular_info']       = $circular_info;
            $this->arr_view_data['circular_access']       = $this->circular_access;
			$this->arr_view_data['middle_content']  = $this->module_view_folder."circular_list";
			$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
	}
	
	
	
	
	public function edit($id)
    {   
        hasemployeepanelaccess();
 		if ($id=='' || $this->circular_access == false) 
        {
            redirect($this->module_url_path); 
        }   

        if(is_numeric($id))
        {   
            
            $this->db->where('id',$id);
            $arr_data = $this->master_model->getRecords('nabcons_circular');
            
            if($this->input->post('submit'))
            { 
                $this->form_validation->set_rules('ref_no', 'Ref No','required');       
                $this->form_validation->set_rules('circular_no', 'Circular No','required');     
                $this->form_validation->set_rules('circular_date', 'Circular Date','required');
                $this->form_validation->set_rules('circular_title', 'Circular Title','required');
                $this->form_validation->set_rules('description', 'Description','required');
                $this->form_validation->set_rules('department', 'Department','required');
                
                $this->form_validation->set_rules('hindi_document','Hindi Document', 'callback_handle_upload_hindi[edit]');
                $this->form_validation->set_rules('english_document','english Document', 'callback_handle_upload_english[edit]');
             
                if($this->form_validation->run() == TRUE)
                {

                	$old_hindi_document_name = $this->input->post('old_hindi_document_name');
                    if(!empty($_FILES['hindi_document']) && $_FILES['hindi_document']['name'] !='')
                    {
                   // print_r($_FILES['new_img_name']);die;
                    $file_name = $_FILES['hindi_document'];
                    $arr_extension = array('pdf','PDF','DOC','doc','DOCX','docx','xlsx');

                    if($file_name['name']!="")
                    {
                        $ext = explode('.',$_FILES['hindi_document']['name']); 
                        $config['file_name'] = rand(1000,90000);

                        if(!in_array($ext[1],$arr_extension))
                        {
                            $this->session->set_flashdata('error_message','Please Upload png/jpg Files.');
                            redirect($this->module_url_path.'/edit/'.$id);
                        }
                    }   

                    $file_name_to_dispaly =  $this->config->item('project_name').round(microtime(true)).'_'.str_replace(' ','',$file_name['name']);
                    
                   
                    $config['upload_path']   = './uploads/circular/';
                    if(!is_dir($config['upload_path'])) mkdir($config['upload_path'], 644, TRUE);
                    $config['allowed_types'] = 'pdf|doc|docx|txt|xls|xlsx';  
                    $config['max_size']      = '10000';
                    $config['file_name']     = $file_name_to_dispaly;
                    $config['overwrite']     = TRUE;
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
                    
                    if(!$this->upload->do_upload('hindi_document'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                         redirect($this->module_url_path.'/edit/'.$id);
                    }
                    if($file_name['name']!="")
                    {   
                        $file_name = $this->upload->data();
                        $hindifilename = $file_name_to_dispaly;
                        //unlink prevoius documents
                        if($old_hindi_document_name!='') unlink('./uploads/circular/'.$old_hindi_document_name);
                    }

                    else
                    {
                        $hindifilename = $this->input->post('hindi_document',TRUE);
                    }
                }
                else
                {
                    $hindifilename = $old_hindi_document_name;
                }
                //=====english doc
                $old_english_document_name = $this->input->post('old_english_document_name');
                    if(!empty($_FILES['english_document']) && $_FILES['english_document']['name'] !='')
                    {
                   // print_r($_FILES['new_img_name']);die;
                    $file_name = $_FILES['english_document'];
                    $arr_extension = array('pdf','PDF','DOC','doc','DOCX','docx','xlsx');

                    if($file_name['name']!="")
                    {
                        $ext = explode('.',$_FILES['english_document']['name']); 
                        $config['file_name'] = rand(1000,90000);

                        if(!in_array($ext[1],$arr_extension))
                        {
                            $this->session->set_flashdata('error_message','Please Upload png/jpg Files.');
                            redirect($this->module_url_path.'/edit/'.$id);
                        }
                    }   

                    $file_name_to_dispaly =  $this->config->item('project_name').round(microtime(true)).'_'.str_replace(' ','',$file_name['name']);
                    
                   
                    $config['upload_path']   = './uploads/circular/';
                    if(!is_dir($config['upload_path'])) mkdir($config['upload_path'], 644, TRUE);
                    $config['allowed_types'] = 'pdf|doc|docx|txt|xls|xlsx';  
                    $config['max_size']      = '10000';
                    $config['file_name']     = $file_name_to_dispaly;
                    $config['overwrite']     = TRUE;
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
                    
                    if(!$this->upload->do_upload('english_document'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                         redirect($this->module_url_path.'/edit/'.$id);
                    }
                    if($file_name['name']!="")
                    {   
                        $file_name = $this->upload->data();
                        $englishfilename = $file_name_to_dispaly;
                        //unlink prevoius documents
                        if($old_english_document_name!='') unlink('./uploads/circular/'.$old_english_document_name);
                    }

                    else
                    {
                        $englishfilename = $this->input->post('english_document',TRUE);
                    }
                }
                else
                {
                    $englishfilename = $old_english_document_name;
                }

                        $ref_no              = trim($this->input->post('ref_no'));
                        $circular_no           =  trim($this->input->post('circular_no'));
                        $circular_date            = trim($this->input->post('circular_date'));
                        $circular_title    =  trim($this->input->post('circular_title'));
                        $description    =  trim($this->input->post('description'));
                        $department    =  trim($this->input->post('department'));
                   

                        $arr_update = array(
                            'ref_no' => $ref_no,
                            'circular_no' => $circular_no,
                            'circular_date' => date('Y-m-d',strtotime($circular_date)),
                            'circular_title'=>$circular_title,
                            'description'=>$description,
                            'department'=>$department,
                            'hindi_document' => $hindifilename,
                            'english_document' => $englishfilename,
                        
                        );
                   $arr_where  = array("id" => $id);
                   $this->master_model->updateRecord('nabcons_circular',$arr_update,$arr_where);
                     
                    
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
        $circular_dept =$this->master_model->getRecords("nabcons_dept_master",'','',array('id'=>'desc'));
        $this->arr_view_data['circular_dept']      = $circular_dept;
        $this->arr_view_data['circular_info']        = $arr_data;
        $this->arr_view_data['page_title']      = "Edit ".$this->module_title;
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."edit";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    }

    public function details()
    {
        hasemployeepanelaccess();
        $id = $this->uri->segment(4);
        if($id=='')
        {
            redirect(base_url().'webmanager/circular');
        }

        $aWhere = array('nabcons_circular.id'=>$id);
        $this->db->order_by('nabcons_circular.id','desc');
        $this->db->join("nabcons_dept_master", 'nabcons_circular.department=nabcons_dept_master.id');
        $this->db->join("nabcons_employee_master", 'nabcons_circular.uploaded_by=nabcons_employee_master.id');
        $arr_data = $this->master_model->getRecords('nabcons_circular',$aWhere,array('nabcons_circular.*', 'nabcons_dept_master.title as deptname','nabcons_employee_master.full_name'));
        //echo $this->db->last_query();exit;
        if(count($arr_data)==0)
        {
            redirect(base_url().'webmanager/circular');
        }

        $this->arr_view_data['page_title']      = $this->module_title." Details";
        $this->arr_view_data['module_title']    = $this->module_title." Details";
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['arr_data']       = $arr_data;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."circular_details";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data); 
        
    }

    function handle_upload_hindi($type,$secondval)
    {   
        if($secondval=="add")
        {
            if (isset($_FILES['hindi_document']) && !empty($_FILES['hindi_document']['name']))
            {
                $except = array('pdf','PDF','DOC','doc','DOCX','docx','xlsx');

                if (!preg_match('/\.('.implode('|', $except).')$/', $_FILES['hindi_document']['name']))
                {
                $this->form_validation->set_message('handle_upload_hindi','Please Upload Valid File Type.');
                 return false;  
                }

            }
            else
            {
                //$this->form_validation->set_message('handle_upload_hindi', $this->module_title." Document Is Required. ");
                //return false;
            }
        }
        else
        {  
            if (isset($_FILES['hindi_document']) && !empty($_FILES['hindi_document']['name']))
            {
                
                    $except = array('pdf','PDF','DOC','doc','DOCX','docx','xlsx');

                    if (!preg_match('/\.('.implode('|', $except).')$/', $_FILES['hindi_document']['name']))
                    {
                        $this->form_validation->set_message('handle_upload_hindi','Please Upload Valid File Type.');
                     return false;  
                    }
            } 
                 
        }
    }
    function handle_upload_english($type,$secondval)
    {   
        if($secondval=="add")
        {
                if (isset($_FILES['english_document']) && !empty($_FILES['english_document']['name']))
                {
                    $except = array('pdf','PDF','DOC','doc','DOCX','docx','xlsx');

                    if (!preg_match('/\.('.implode('|', $except).')$/', $_FILES['english_document']['name']))
                    {
                    $this->form_validation->set_message('handle_upload_english','Please Upload Valid File Type.');
                     return false;  
                    } 
                }
                else
                {
                    $this->form_validation->set_message('handle_upload_english', $this->module_title." Document Is Required. ");
                    return false;
                }
        }
        else
        {  
                if (isset($_FILES['english_document']) && !empty($_FILES['english_document']['name']))
                {
                        $except = array('pdf','PDF','DOC','doc','DOCX','docx','xlsx');

                        if (!preg_match('/\.('.implode('|', $except).')$/', $_FILES['english_document']['name']))
                        {
                            $this->form_validation->set_message('handle_upload_english','Please Upload Valid File Type.');
                         return false;  
                        }
                } 
                 
        }
    }
	
}