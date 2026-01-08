<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Tender extends CI_Controller{

	public function __construct()
	{
		parent::__construct();
	    $this->arr_view_data            = [];
        if($this->session->userdata('nabcons_id')=="") 
        { 
                redirect(base_url().'webmanager/login'); 
        }
		
		// Check User Permission
		hasModuleAccess(5);//set same module id as in module_master table

	   
        $this->user_id            =  $this->session->userdata('nabcons_id');
        $this->name               =  $this->session->userdata('nabcons_username');
        $this->ip                 =  $this->input->ip_address();
        $this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/tender";
        $this->module_title       = "Tender";
        $this->module_url_slug    = "tender";
        $this->module_view_folder = "tender/";    
        $this->load->library('upload');
	}

	public function index()
	{   
		
    
        $this->db->order_by('id','desc');
        $this->db->where('is_delete','no');
        $arr_data = $this->master_model->getRecords('tenders');
        $this->arr_view_data['listing_page']    = 'yes';
		$this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['page_title']      = $this->module_title." List";
		$this->arr_view_data['module_title']    = $this->module_title;
		$this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."index";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
       
	}
 
    public function compareDate()
    {

          $startDate = strtotime($_POST['start_date']);
          $endDate = strtotime($_POST['end_date']);

          if ($endDate >= $startDate)
            return True;
          else {
            $this->form_validation->set_message('compareDate', 'End Date Should Be greater than  Start Date.');
            return False;
          } 
    }
    public function add()
    {   

        if($this->input->post('submit'))
        {  
            $this->form_validation->set_rules('name_english', 'English Title', 'trim|required|max_length[255]');
            $this->form_validation->set_rules('name_hindi', 'Hindi Title', 'trim|required|max_length[255]');
            $this->form_validation->set_rules('start_date', 'Start Date', 'trim|required');
            $this->form_validation->set_rules('end_date', 'End Date', 'trim|required');
            //$this->form_validation->set_rules('document','Document','callback_handle_upload[add]');         
             
         
            if($this->form_validation->run() == TRUE)
            {
                // echo "<pre>";
                // print_r($_POST);die;
                $file_name     = $_FILES['document']['name'];
                $arr_extension = array('pdf','PDF');

                if($file_name!="")
                {               
                    $ext = explode('.',$_FILES['document']['name']); 
                    $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];

                    if(!in_array($ext[1],$arr_extension))
                    {
                      $this->session->set_flashdata('error_message','Please Upload PDF File.');
                        redirect($this->module_url_path.'/add');  
                    }
                }
                $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

                $config['upload_path']   = './uploads/tender/';
                if(!is_dir($config['upload_path'])) mkdir($config['upload_path'], 644, TRUE);
                $config['allowed_types'] = 'pdf|PDF'; 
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
               
               $name_hindi   = trim($this->input->post('name_hindi'));
               $name_english = trim($this->input->post('name_english'));
               $start_date   = trim($this->input->post('start_date'));
               $end_date     = trim($this->input->post('end_date'));
               
               
                if($start_date <=  $end_date)
                {

                }
                else
                {
                    $this->session->set_flashdata('error_message','Tender Start Date Must Be Less Than End Date.');
                    redirect($this->module_url_path.'/add');
                }


                $arr_insert = array(
                    'document'     => $filename,
                    'name_hindi'   => $name_hindi,
                    'name_english' => $name_english,
                    'start_date'   => $start_date,
                    'add_in_whats_new' => !empty($this->input->post('add_in_whats_new')) ? 'yes' : 'no',
                    'end_date'	   => $end_date
                );
                $banner = $this->master_model->insertRecord('tenders',$arr_insert);
                $inserted_id = mysqli_insert_id($this->db->conn_id);
                
                if($inserted_id > 0)
                {              
                    $logs_data = array(

                                            'logs_title' => 'Add'.$this->module_title,

                                            'logs_description' => serialize($arr_insert),

                                            'logs_previous_data' => NULL,

                                            'logs_emp_id' =>$this->user_id,  

                                            'ip_address' => $this->ip,

                                            'log_type' => "Add",

                                            'log_created_on' =>  date('Y-m-d H:i:s') 

                                    );

                                    $this->master_model->insertRecord("logs_master",$logs_data);
                   /*Activity Log*/
                    $this->session->set_flashdata('success_message',$this->module_title." Added Successfully.");
                }

                else
                {
                    $this->session->set_flashdata('error_message'," Something Went Wrong While Adding The ".ucfirst($this->module_title).".");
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
            $arr_data = $this->master_model->getRecords('tenders');
            if($this->input->post('submit'))
            {   
            $this->form_validation->set_rules('name_english', 'English Title', 'trim|required|max_length[255]');
            $this->form_validation->set_rules('name_hindi', 'Hindi Title', 'trim|required|max_length[255]');
            $this->form_validation->set_rules('start_date', 'Start Date', 'trim|required');
            $this->form_validation->set_rules('end_date', 'End Date', 'trim|required');
            //$this->form_validation->set_rules('document','Document','callback_handle_upload[edit]');         
             
                if($this->form_validation->run() == TRUE)
                {

                	 $old_img_name = $this->input->post('old_document');
                    if(!empty($_FILES['document']) && $_FILES['document']['name'] !='')
                    {
                    $file_name     = $_FILES['document']['name'];
                    $arr_extension = array('pdf','PDF');

                   
                   // print_r($_FILES['new_img_name']);die;
                    $file_name = $_FILES['document'];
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
                   
                    $config['upload_path']   = './uploads/tender/';
                    $config['allowed_types'] = 'pdf|PDF';  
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
                
                $name_hindi   = trim($this->input->post('name_hindi'));
                $name_english = trim($this->input->post('name_english'));
                $start_date   = trim($this->input->post('start_date'));
                $end_date     = trim($this->input->post('end_date'));
               

                 if($start_date <=  $end_date)
                {

                }
                else
                {
                    $this->session->set_flashdata('error_message','Tender Start Date Must Be Less Than End Date.');
                    redirect($this->module_url_path.'/edit/'.$id);
                }
                $arr_update = array(
                    'document'     => $filename,
                    'name_hindi'   => $name_hindi,
                    'name_english' => $name_english,
                    'start_date'   => $start_date,
                    'add_in_whats_new' => !empty($this->input->post('add_in_whats_new')) ? 'yes' : 'no',
                    'end_date'	   => $end_date 
                );
                    $arr_where     = array(
                                        "id" => $id
                                       );
                   $this->master_model->updateRecord('tenders',$arr_update,$arr_where);
                     
                    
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
            $arr_data = $this->master_model->getRecords('tenders');

            if(empty($arr_data))
            {
                $this->session->set_flashdata('error_message','Invalid Selection Of Record');
                redirect($this->module_url_path);
            }
            $arr_update = array('is_delete' => 'yes');
            
             $arr_where     = array(
                                        "id" => $id
                                       );
                 
            if($this->master_model->updateRecord('tenders',$arr_update,$arr_where))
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
            $arr_data = $this->master_model->getRecords('tenders');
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
            
            if($this->master_model->updateRecord('tenders',$arr_update,array('id' => $id)))
            {
                $this->session->set_flashdata('success_message',$this->module_title.' status updated successfully.');
            }
            else
            {
                $this->session->set_flashdata('error_message'," Something Went Wrong While Updating The ".ucfirst($this->module_title).".");
            }
        }
        else
        {
           
             $this->session->set_flashdata('error_message','Invalid Selection Of Record');
        }
        redirect($this->module_url_path);   
    }

    public function update_approval($tender_id, $approval)
    {
        $this->db->where('id',$tender_id);
        $arr_data = $this->master_model->getRecords('nabcons_tenders');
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
            
        if($this->master_model->updateRecord('nabcons_tenders',$arr_update,array('id' => $tender_id)))
        {
            $this->session->set_flashdata('success_message',$this->module_title.' Approved Successfully.');
            redirect($this->module_url_path);
        }
    }
}