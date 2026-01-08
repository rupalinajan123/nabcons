<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Corrigendum extends CI_Controller{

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
        $this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/corrigendum";
        $this->module_title       = "Documents";
        $this->module_url_slug    = "corrigendum";
        $this->module_view_folder = "corrigendum/";    
        $this->load->library('upload');
	}

	public function tender_corrigendum($id)
	{   





	    $this->db->order_by('id','desc');
        $this->db->where('is_delete','no');
        $this->db->where('tender_id',$id);
        $arr_data = $this->master_model->getRecords('tender_corigendum');
        $this->arr_view_data['listing_page']    = 'yes';
        $this->arr_view_data['id']              = $id;
		$this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['page_title']      = $this->module_title." List";
		$this->arr_view_data['module_title']    = $this->module_title;
		$this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."index";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
       
	}
 
    public function add($id)
    {   

      
        if($this->input->post('submit'))
        {  
         
           
            $aData = array();
            $aData['error'] = '';
         
          

                $aPost = $this->input->post();
                $english_title = $this->input->post('english_title');
                $hindi_title = $this->input->post('hindi_title');
                
                $countfiles = count($_FILES['image']['name']);
                $aFile = array();
                $bFile = array();
                $files = $_FILES;
                for($i = 0; $i < $countfiles; $i++){ //as same number of files are present, no need of separate for loop for image and thumbnail image
                     
                    $file_name     = $_FILES['image']['name'][$i];
                    $_FILES['image']['name'] = $files['image']['name'][$i];
                    $_FILES['image']['type'] = $files['image']['type'][$i];
                    $_FILES['image']['tmp_name'] = $files['image']['tmp_name'][$i];
                    $_FILES['image']['error'] = $files['image']['error'][$i];
                    $_FILES['image']['size'] = $files['image']['size'][$i];    
                    $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);
                    $config['upload_path']   = './uploads/documents/';
                    $config['allowed_types'] = 'pdf|PDF|docx|txt';
                    $config['overwrite'] = TRUE;
                    $config['file_name'] = $file_name_to_dispaly;
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config);
                    if(!$this->upload->do_upload('image')){
                        $aData['error'] = $this->upload->display_errors();
                        $this->session->set_flashdata('error_message',"Please select valid file formate ");
                         redirect($this->module_url_path.'/add/'.$id);

                    }else{
                        $aFile[] = $this->upload->data();
                    }

                   
                }
                
                $res = 1;
                if($aData['error'] == ''){  
                    for($i = 0; $i < count($aFile); $i++){
                        $insert_data = array(
                                        'tender_id'     => $id,
                                        'document'      => $aFile[$i]['file_name'],
                                        'hindi_title'   => $hindi_title[$i],
                                        'english_title' => $english_title[$i]
                                     );

                     $res =    $this->master_model->insertRecord("tender_corigendum",$insert_data);

                     if($res > 0)
                        {              
                            $logs_data = array(

                                                    'logs_title' => 'Add'.$this->module_title,

                                                    'logs_description' => serialize($insert_data),

                                                    'logs_previous_data' => NULL,

                                                    'logs_emp_id' =>$this->user_id,  

                                                    'ip_address' => $this->ip,

                                                    'log_type' => "Add",

                                                    'log_created_on' =>  date('Y-m-d H:i:s') 

                                            );

                                            $this->master_model->insertRecord("logs_master",$logs_data);
                         
                            $this->session->set_flashdata('success_message',$this->module_title." added successfully.");
                        }

                    }
                    $this->session->set_flashdata('success_message',$this->module_title." added successfully.");
                    redirect($this->module_url_path.'/tender_corrigendum/'.$id);
                }
                redirect($this->module_url_path.'/tender_corrigendum/'.$id);
            }   
        


         
        $this->arr_view_data['page_title']      = " Add ". $this->module_title;
        $this->arr_view_data['id']    = $id;
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."add";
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
            $arr_data = $this->master_model->getRecords('tender_corigendum');
            if($this->input->post('submit'))
            {   
            $this->form_validation->set_rules('category_title', 'English Title', 'trim|required|max_length[255]');
            $this->form_validation->set_rules('name_hindi', 'Hindi Title', 'trim|required|max_length[255]');
            $this->form_validation->set_rules('start_date', 'Start Date', 'trim|required');
            $this->form_validation->set_rules('end_date', 'End Date', 'trim|required');
                
                

             
                if($this->form_validation->run() == TRUE)
                {

                	 $old_img_name = $this->input->post('old_career_image');
                    if(!empty($_FILES['career_image']) && $_FILES['career_image']['name'] !='')
                    {
                    $file_name     = $_FILES['career_image']['name'];
                    $arr_extension = array('pdf','PDF');

                   
                   // print_r($_FILES['new_img_name']);die;
                    $file_name = $_FILES['career_image'];
                    $arr_extension = array('pdf','PDF');

                    if($file_name['name']!="")
                    {
                        $ext = explode('.',$_FILES['career_image']['name']); 
                        $config['file_name'] = rand(1000,90000);

                        if(!in_array($ext[1],$arr_extension))
                        {
                            $this->session->set_flashdata('error_message','Please upload pdf files.');
                            redirect($this->module_url_path.'/edit/'.$id);
                        }
                    }   

                    $file_name_to_dispaly =  $this->config->item('project_name').round(microtime(true)).str_replace(' ','_',$file_name['name']);
                    
                    //print_r($file_name_to_dispaly);
                    //print_r($file_name);die;
                   
                    $config['upload_path']   = './uploads/career/';
                    $config['allowed_types'] = 'pdf|PDF';  
                    $config['max_size']      = '10000';
                    $config['file_name']     = $file_name_to_dispaly;
                    $config['overwrite']     = TRUE;
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
                    
                    if(!$this->upload->do_upload('career_image'))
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
                        $filename = $this->input->post('career_image',TRUE);
                    }
                }
                else
                {
                    $filename = $old_img_name;
                }
                
                $name_hindi   = trim($this->input->post('name_hindi'));
                $category_title = trim($this->input->post('category_title'));
                $start_date   = trim($this->input->post('start_date'));
                $end_date     = trim($this->input->post('end_date'));
               

                 if($start_date <  $end_date)
                {

                }
                else
                {
                    $this->session->set_flashdata('error_message','Tender start date must be less than end date.');
                    redirect($this->module_url_path.'/edit/'.$id);
                }
                $arr_update = array(
                    'career_image'     => $filename,
                    'name_hindi'   => $name_hindi,
                    'category_title' => $category_title,
                    'start_date'   => $start_date,
                    'end_date'	   => $end_date 
                );
                    $arr_where     = array(
                                        "id" => $id
                                       );
                   $this->master_model->updateRecord('tender_corigendum',$arr_update,$arr_where);
                     
                    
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
                        $this->session->set_flashdata('success_message',$this->module_title." updated successfully.");
                    }

                    else
                    {
                        $this->session->set_flashdata('error_message'," Something went wrong while adding the ".strtolower($this->module_title).".");
                    }
                    redirect($this->module_url_path);
                }   
            }
        }
        else
        {
            $this->session->set_flashdata('error_message','Invalid selection of record');
            redirect($this->module_url_path);
        }
         
        $this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['page_title']      = $this->module_title." Add";
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."add";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    }

     public function delete($id,$tender_id)
    {
        
        if(is_numeric($id))
        {   
            $this->db->where('id',$id);
            $arr_data = $this->master_model->getRecords('tender_corigendum');

            if(empty($arr_data))
            {
                $this->session->set_flashdata('error_message','Invalid selection of record');
                redirect($this->module_url_path);
            }
            $arr_update = array('is_delete' => 'yes');
            
             $arr_where     = array(
                                        "id" => $id
                                       );
                 
            if($this->master_model->updateRecord('tender_corigendum',$arr_update,$arr_where))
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

                $this->session->set_flashdata('success_message',$this->module_title.' deleted successfully.');
            }
            else
            {
                $this->session->set_flashdata('error_message','Oops,something went wrong while deleting record.');
            }
        }
        else
        {
            $this->session->set_flashdata('error_message','Invalid selection of record');
        }
        redirect($this->module_url_path.'/tender_corrigendum/'.$tender_id);   
    }

    public function active_inactive($id,$type,$tender_id)
    {
        
        if(is_numeric($id) && ($type == "yes" || $type == "no") )
        {   
            $this->db->where('id',$id);
            $arr_data = $this->master_model->getRecords('tender_corigendum');
            if(empty($arr_data))
            {
                $this->session->set_flashdata('error_message','Invalid selection of record');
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
            
            if($this->master_model->updateRecord('tender_corigendum',$arr_update,array('id' => $id)))
            {
                $this->session->set_flashdata('success_message',$this->module_title.' status updated successfully.');
            }
            else
            {
                $this->session->set_flashdata('error_message','Oops,something went wrong while updating the record status.');
            }
        }
        else
        {
            $this->session->set_flashdata('error_message','Invalid selection of record');
        }
        redirect($this->module_url_path.'/tender_corrigendum/'.$tender_id);   
    }
}