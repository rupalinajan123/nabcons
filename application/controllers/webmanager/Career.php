<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Career extends CI_Controller{

	public function __construct()
	{
		parent::__construct();
	    $this->arr_view_data            = [];
        if($this->session->userdata('nabcons_id')=="") 
        { 
                redirect(base_url().'webmanager/login'); 
        }

	   
      
        $this->user_id            =  $this->session->userdata('nabcons_id');
        $this->name               =  $this->session->userdata('nabcons_username');
        $this->ip                 =  $this->input->ip_address();
        $this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/career";
        $this->module_title       = "Career";
        $this->module_url_slug    = "career";
        $this->module_view_folder = "career/";    
        $this->load->library('upload');
	}

	public function index()
	{   
		
    
        $this->db->order_by('id','desc');
        $this->db->where('is_delete','no');
        $arr_data = $this->master_model->getRecords('nabcons_career');

        $this->arr_view_data['listing_page']    = 'yes';
		$this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['page_title']      = $this->module_title." List";
		$this->arr_view_data['module_title']    = $this->module_title;
		$this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."index";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
       
	}


    /*function handle_upload($type,$secondval)
    {
              
            if($secondval=="add")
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
      }*/
 
 
    public function add()
    {   

        if($this->input->post('submit'))
        {  
            $this->form_validation->set_rules('name_english', 'English Title', 'trim|required');
            $this->form_validation->set_rules('name_hindi', 'Hindi Title', 'trim|required');
            $this->form_validation->set_rules('document_name_english', 'Document Name English', 'trim|required');
            $this->form_validation->set_rules('document_name_hindi', 'Document Name Hindi', 'trim|required');
            $this->form_validation->set_rules('career_start_date', 'Career Start Date', 'trim|required');
            $this->form_validation->set_rules('career_end_date', 'Career End Date', 'trim|required');
            $this->form_validation->set_rules('employeetypes', 'Employee Types', 'trim|required');
            //$this->form_validation->set_rules('document','Document','callback_handle_upload[add]');
            // $this->form_validation->set_rules('type', 'type', 'required');
            // $this->form_validation->set_rules('url_title`', 'URL', 'trim|required');
           
         
            if($this->form_validation->run() == TRUE)
            {
                $file_name     = $_FILES['document']['name'];
                //$arr_extension = array('pdf','PDF','docx','DOC','DOCX','doc');
                $arr_extension = array('pdf','PDF');

                if($file_name!="")
                {               
                    $ext = explode('.',$_FILES['document']['name']); 
                    $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];

                    // if(!in_array($ext[1],$arr_extension))
                    // {
                    //       $this->session->set_flashdata('error_message','Please Upload PDF File.');
                    //     redirect($this->module_url_path.'/add');  
                    // }
                }
                $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

                $config['upload_path']   = './uploads/career/';
                if(!is_dir($config['upload_path'])) mkdir($config['upload_path'], 644, TRUE);
                $config['allowed_types'] = 'pdf|PDF'; //|docx|DOC|DOCX|doc'; 
                $config['max_size']      = '10000';
                $config['file_name']     =  $file_name_to_dispaly;
                $config['overwrite']     =  TRUE;

                $this->load->library('upload',$config);
                $this->upload->initialize($config); // Important

                if(!$this->upload->do_upload('document'))
                {  
                    $data['error'] = $this->upload->display_errors();
                    $this->session->set_flashdata('error_message',$this->upload->display_errors());
                    redirect($this->module_url_path.'/add');  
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
               
                  $name_hindi            = trim($this->input->post('name_hindi'));
                  $name_english          = trim($this->input->post('name_english'));
                  $document_name_english = trim($this->input->post('document_name_english'));
                  $document_name_hindi   = trim($this->input->post('document_name_hindi'));
                  $url                   = trim($this->input->post('url'));
                  $url_title_hindi       = trim($this->input->post('url_title_hindi'));
                  $url_title_english     = trim($this->input->post('url_title_english'));
                  $career_start_date     = trim($this->input->post('career_start_date'));
                  $career_end_date       = trim($this->input->post('career_end_date'));
                  $employeetypes             = trim($this->input->post('employeetypes'));
                  // $type             = trim($this->input->post('type'));
                


                $arr_insert = array(
                       'document'              => $filename,
                       'name_hindi'            => $name_hindi,
                       'name_english'          => $name_english,
                       'document_name_english' => $document_name_english,
                       'document_name_hindi'   => $document_name_hindi,
                       'url'                   => $url,
                       'url_title_hindi'       => $url_title_hindi,
                       'url_title_english'     => $url_title_english,
                       'career_start_date'     => $career_start_date,
                       'career_end_date'       => $career_end_date,
                       'employeetypes'           => $employeetypes
                       // 'type' => $type
                    
                );
               
                $banner = $this->master_model->insertRecord('career',$arr_insert);
                $inserted_id = mysqli_insert_id($this->db->conn_id);
                
                if($inserted_id > 0)
                {              
                    $logs_data = array(

                                            'logs_title'         => 'Add'.$this->module_title,
                                            
                                            'logs_description'   => serialize($arr_insert),
                                            
                                            'logs_previous_data' => NULL,
                                            
                                            'logs_emp_id'        =>$this->user_id,  
                                            
                                            'ip_address'         => $this->ip,
                                            
                                            'log_type'           => "Add",
                                            
                                            'log_created_on'     =>  date('Y-m-d H:i:s') 

                                    );

                                    $this->master_model->insertRecord("logs_master",$logs_data);
                   /*Activity Log*/
                    $this->session->set_flashdata('success_message',$this->module_title." Added Successfully.");
                }

                else
                {
                      $this->session->set_flashdata('error_message'," Something Went Wrong While adding The ".ucfirst($this->module_title).".");
                }
                redirect($this->module_url_path);
            }   
        }


         
        $this->arr_view_data['page_title']      = " Add ".$this->module_title;
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."add";
        $this->arr_view_data['action']          = 'add';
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
            $this->db->where('id',$id);
            $arr_data = $this->master_model->getRecords('nabcons_career');
            if($this->input->post('submit'))
            {   
                $this->form_validation->set_rules('name_english', 'English Title', 'trim|required');
                $this->form_validation->set_rules('name_hindi', 'Hindi Title', 'trim|required');
                $this->form_validation->set_rules('document_name_english', 'Document Name English', 'trim|required');
                $this->form_validation->set_rules('document_name_hindi', 'Document Name Hindi', 'trim|required'); 
                 $this->form_validation->set_rules('career_start_date', 'Career Start Date', 'trim|required');
            $this->form_validation->set_rules('career_end_date', 'Career End Date', 'trim|required');
                  //$this->form_validation->set_rules('document','Document', 'callback_handle_upload[edit]');
                  $this->form_validation->set_rules('employeetypes', 'Employee Types', 'trim|required');
                

             
                if($this->form_validation->run() == TRUE)
                {

                	 $old_img_name = $this->input->post('old_document');
                    if(!empty($_FILES['document']) && $_FILES['document']['name'] !='')
                    {
                    $file_name     = $_FILES['document']['name'];
                 // $arr_extension = array('pdf','PDF','docx','DOC','DOCX','doc');
                     $arr_extension = array('pdf','PDF');

                   
                   // print_r($_FILES['new_img_name']);die;
                    $file_name = $_FILES['document'];
                      //$arr_extension = array('pdf','PDF','docx','DOC','DOCX','doc');
                      $arr_extension = array('pdf','PDF');

                    if($file_name['name']!="")
                    {
                        $ext = explode('.',$_FILES['document']['name']); 
                        $config['file_name'] = rand(1000,90000);

                        if(!in_array($ext[1],$arr_extension))
                        {
                           $this->session->set_flashdata('error_message','Please Upload PDF File.');
                            redirect($this->module_url_path.'/edit/'.$id);
                        }
                    }   

                    $file_name_to_dispaly =  $this->config->item('project_name').round(microtime(true)).str_replace(' ','_',$file_name['name']);
                    
                    //print_r($file_name_to_dispaly);
                    //print_r($file_name);die;
                   
                    $config['upload_path']   = './uploads/career/';
                    $config['allowed_types'] = 'pdf|PDF'; //|docx|DOC|DOCX|doc'; 
                    $config['max_size']      = '10000';
                    $config['file_name']     = $file_name_to_dispaly;
                    $config['overwrite']     = TRUE;
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
                    
                    if(!$this->upload->do_upload('document'))
                    {  
                        $data['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',$this->upload->display_errors());
                        redirect($this->module_url_path); 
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
                    $filename = $old_img_name;
                }
                
                $name_hindi            = trim($this->input->post('name_hindi'));
                $name_english          = trim($this->input->post('name_english'));
                $document_name_english = trim($this->input->post('document_name_english'));
                $document_name_hindi   = trim($this->input->post('document_name_hindi'));
                $url                   = trim($this->input->post('url'));
                $url_title_hindi       = trim($this->input->post('url_title_hindi'));
                $url_title_english     = trim($this->input->post('url_title_english'));
               $career_start_date     = trim($this->input->post('career_start_date'));
                  $career_end_date       = trim($this->input->post('career_end_date'));
                $employeetypes             = trim($this->input->post('employeetypes'));
                   
               
 
                $arr_update = array(
                    'document'              => $filename,
                    'name_hindi'            => $name_hindi,
                    'name_english'          => $name_english,
                    'document_name_english' => $document_name_english,
                    'document_name_hindi'   => $document_name_hindi,
                    'url_title_hindi'       => $url_title_hindi,
                    'url_title_english'     => $url_title_english,
                    'url'                   => $url,
                     'career_start_date'     => $career_start_date,
                       'career_end_date'       => $career_end_date,
                    'add_in_whats_new' => !empty($this->input->post('add_in_whats_new')) ? 'yes' : 'no',
                    'employeetypes'           => $employeetypes
                );
                    $arr_where     = array(
                                        "id" => $id
                                       );
                   $this->master_model->updateRecord('career',$arr_update,$arr_where);
                     
                    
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
                          $this->session->set_flashdata('error_message','Oops,Something Went Wrong While Updating Record.');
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
         
        $this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['page_title']      = " Edit ".$this->module_title;
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."add";
        $this->arr_view_data['action']          = 'edit';
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    }


     public function delete($id)
    {
        
        if(is_numeric($id))
        {   
            $this->db->where('id',$id);
            $arr_data = $this->master_model->getRecords('nabcons_career');

            if(empty($arr_data))
            {
               
                $this->session->set_flashdata('error_message','Invalid Selection Of Record');
                redirect($this->module_url_path);
            }
            $arr_update = array('is_delete' => 'yes');
            
             $arr_where     = array(
                                        "id" => $id
                                       );
                 
            if($this->master_model->updateRecord('career',$arr_update,$arr_where))
            {
                /*Activity Log*/

                $logs_data = array(

                                                'logs_title' => 'Update '.$this->module_title,

                                                'logs_description' => serialize($id),

                                                'logs_previous_data' => serialize($arr_data),

                                                'logs_emp_id' =>$this->user_id,  

                                                'ip_address' => $this->ip,

                                                'log_type' => "Delete ",

                                                'log_created_on' =>  date('Y-m-d H:i:s') 

                                        );

                                        $this->master_model->insertRecord("logs_master",$logs_data);


                
                /*Activity Log*/

                  $this->session->set_flashdata('success_message',$this->module_title.' Deleted Successfully.');
            }
            else
            {
                 $this->session->set_flashdata('error_message','Oops,Something Went Wrong While Deleting Record.');
            }
        }
        else
        {
            $this->session->set_flashdata('error_message','Invalid Selection Of Record');
        }
        redirect($this->module_url_path);   
    }

    public function active_inactive($id,$type)
    {
        
        if(is_numeric($id) && ($type == "yes" || $type == "no") )
        {   
            $this->db->where('id',$id);
            $arr_data = $this->master_model->getRecords('nabcons_career');
            if(empty($arr_data))
            {
                
                $this->session->set_flashdata('error_message','Invalid Selection Of Record');
                redirect($this->module_url_path);
            }   

            $arr_update =  array();

            if($type == 'yes')
            {
                $arr_update['is_active'] = "no";
                $logs_title        = "In-active";
                $logs_description  = $this->module_title.' deactivated by '.$this->name;
                $log_type          = "INACTIVE";
            }
            else
            {
                $arr_update['is_active'] = "yes";
                $logs_title        = "Active";
                $logs_description  = $this->module_title.' activated by '.$this->name;
                $log_type          = "ACTIVE";
            }
            
            if($this->master_model->updateRecord('career',$arr_update,array('id' => $id)))
            {
                 $this->session->set_flashdata('success_message',$this->module_title.' Status Updated Successfully.');
            }
            else
            {
                 $this->session->set_flashdata('error_message','Oops,Something Went Wrong While Deleting Record.');
            }
        }
        else
        {
              $this->session->set_flashdata('error_message','Invalid Selection Of Record');
        }
        redirect($this->module_url_path);   
    }


    public function details($id)
    {   
        
    
         
        $this->db->where('id',$id);
        $this->db->where('is_delete','no');
        $arr_data = $this->master_model->getRecords('nabcons_career');

   
        $this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['page_title']      = $this->module_title." List";
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."page_details";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
       
    }

    public function update_approval($career_id, $approval)
    {
        $this->db->where('id',$career_id);
        $arr_data = $this->master_model->getRecords('nabcons_career');
        // echo "<pre>";
        // print_r($arr_data);die;
        if(empty($arr_data))
        {
            $this->session->set_flashdata('error_message','Invalid selection of record');
            redirect($this->module_url_path);
        }   

        $arr_update =  array();

        if($approval == 'Pending')
        {
            $arr_update['is_approve'] = "Approve";
        }
            
        if($this->master_model->updateRecord('nabcons_career',$arr_update,array('id' => $career_id)))
        {
            $this->session->set_flashdata('success_message',$this->module_title.' Approved Successfully.');
            redirect($this->module_url_path);
        }
    }
 
}