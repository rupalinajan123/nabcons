<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Banner extends CI_Controller{

	public function __construct()
	{
		parent::__construct();
	    $this->arr_view_data            = [];
        if($this->session->userdata('nabcons_id')=="") 
        { 
                redirect(base_url().'webmanager/login'); 
        }
		
		// Check User Permission
		hasModuleAccess(4);//set same module id as in module_master table

	   
        $this->user_id            =  $this->session->userdata('nabcons_id');
        $this->name               =  $this->session->userdata('nabcons_username');
        $this->ip                 =  $this->input->ip_address();
        $this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/banner";
        $this->module_title       = "Banner";
        $this->module_url_slug    = "banner";
        $this->module_view_folder = "banner/";    
        $this->load->library('upload');
	}


    public function index()
    {   
        
    
        $this->db->order_by('id','desc');
        $this->db->where('is_delete','no');
        $arr_data = $this->master_model->getRecords('nabcons_banners');
        $this->arr_view_data['listing_page']    = 'yes';
        $this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['page_title']      = $this->module_title." List";
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."index";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
       
    }

    function handle_upload($str, $secondval)
    {
            $media_type = $this->input->post('media_type');
            
            if($media_type == 'image'){
                $except = array("png","jpg","jpeg","PNG","JPG","JPEG");
            } else if($media_type == 'video'){
                $except = array("mp4","webm","MP4","WEBM");
            } else {
                $this->form_validation->set_message('handle_upload', 'Invalid media type selected.');
                return false;
            }
              
            if($secondval=="add")
            {
                if (isset($_FILES['image_name']) && !empty($_FILES['image_name']['name']))
                {
                    $file_ext = pathinfo($_FILES['image_name']['name'], PATHINFO_EXTENSION);
                    if (!in_array(strtolower($file_ext), $except))
                    {
                      $this->form_validation->set_message('handle_upload','Please upload a valid file format for the selected media type.');
                     return false;  
                    }
                }
                else
                {
                    $this->form_validation->set_message('handle_upload', $this->module_title." Media Is Required.");
                    return false;
                 }
            }
            else
            {  
                if (isset($_FILES['image_name']) && !empty($_FILES['image_name']['name']))
                {
                    $file_ext = pathinfo($_FILES['image_name']['name'], PATHINFO_EXTENSION);
                    if (!in_array(strtolower($file_ext), $except))
                    {
                      $this->form_validation->set_message('handle_upload','Please upload a valid file format for the selected media type.');
                     return false;  
                    }
                } 
            }
      }
 
public function add()
    {   

        if($this->input->post('submit'))
        {  
            $this->form_validation->set_rules('title_english', 'English Title', 'trim|required');
            $this->form_validation->set_rules('title_marathi', 'Hindi Title', 'trim|required');
            $this->form_validation->set_rules('link', 'Link', 'trim|required|max_length[255]');
            $this->form_validation->set_rules('sort', 'sort', 'trim|required|numeric');
            $this->form_validation->set_rules('media_type', 'Media Type', 'trim|required');
            $this->form_validation->set_rules('image_name','Banner Media', 'callback_handle_upload[add]');
            

         
            if($this->form_validation->run() == TRUE)
            {
                $media_type = trim($this->input->post('media_type'));
                
                $file_name     = $_FILES['image_name']['name'];
                
                if($media_type == 'image'){
                    $arr_extension = array('png','jpg','JPEG','PNG');
                    $allowed_types = 'jpg|png';
                } else {
                    $arr_extension = array('mp4','webm','MP4','WEBM');
                    $allowed_types = 'mp4|webm';
                }

                if($file_name!="")
                {               
                    $ext = explode('.',$_FILES['image_name']['name']); 
                    $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];

                    if(!in_array($ext[1],$arr_extension))
                    {
                        $this->session->set_flashdata('error_message','Please Upload valid file format.');
                        redirect($this->module_url_path.'/add');  
                    }
                }
                $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

                $config['upload_path']   = './uploads/banner/';
                $config['allowed_types'] = $allowed_types; 
                $config['max_size']      = '20000';
                $config['file_name']     =  $file_name_to_dispaly;
                $config['overwrite']     =  TRUE;

                $this->load->library('upload',$config);
                $this->upload->initialize($config); // Important

                if(!$this->upload->do_upload('image_name'))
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
                    $filename = $this->input->post('image_name',TRUE);
                }
               
               $title_marathi = trim($this->input->post('title_marathi'));
               $title_english = trim($this->input->post('title_english'));
               $link          = trim($this->input->post('link'));
               $sort          = trim($this->input->post('sort'));
               

                $arr_insert = array(
                    'image_name'    => $filename,
                    'media_type'    => $media_type,
                    'title_marathi' => $title_marathi,
                    'title_english' => $title_english,
                    'link'          => $link,
                    'sort'          => $sort,
                );
                $banner = $this->master_model->insertRecord('banners',$arr_insert);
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
            $arr_data = $this->master_model->getRecords('banners');
            if($this->input->post('submit'))
            {  
                $this->form_validation->set_rules('title_english', 'English Title', 'trim|required');
                $this->form_validation->set_rules('title_marathi', 'Marathi Title', 'trim|required');
                $this->form_validation->set_rules('link', 'Link', 'trim|required|max_length[255]');
                $this->form_validation->set_rules('sort', 'Sort', 'trim|required|numeric');
                
                $this->form_validation->set_rules('image_name','Banner Image', 'callback_handle_upload[edit]');
             
                if($this->form_validation->run() == TRUE)
                {

                	 $old_img_name = $this->input->post('old_img_name');
                    if(!empty($_FILES['image_name']) && $_FILES['image_name']['name'] !='')
                    {
                    $file_name     = $_FILES['image_name']['name'];
                    $arr_extension = array('png','jpg','JPEG','PNG');

                   
                   // print_r($_FILES['new_img_name']);die;
                    $file_name = $_FILES['image_name'];
                    $arr_extension = array('png','jpg');

                    if($file_name['name']!="")
                    {
                        $ext = explode('.',$_FILES['image_name']['name']); 
                        // $config['file_name'] = rand(1000,90000);

                        if(!in_array($ext[1],$arr_extension))
                        {
                            $this->session->set_flashdata('error_message','Please Upload png/jpg Files.');
                            redirect($this->module_url_path.'/edit/'.$id);
                        }
                    }   

                    $file_name_to_dispaly =  $this->config->item('project_name').round(microtime(true)).str_replace(' ','_',$file_name['name']);
                    
                    //print_r($file_name_to_dispaly);
                    //print_r($file_name);die;
                   
                    $config['upload_path']   = './uploads/banner/';
                    $config['allowed_types'] = 'JPEG|PNG|png|jpg';  
                    $config['max_size']      = '10000';
                    $config['file_name']     = $file_name_to_dispaly;
                    $config['overwrite']     = TRUE;
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
                    
                    if(!$this->upload->do_upload('image_name'))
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
                        $filename = $this->input->post('image_name',TRUE);
                    }
                }
                else
                {
                    $filename = $old_img_name;
                }
                
                   $title_marathi = trim($this->input->post('title_marathi'));
                   $title_english = trim($this->input->post('title_english'));
                   $link          = trim($this->input->post('link'));
                   $sort          = trim($this->input->post('sort'));
                   

                    $arr_update = array(
                        'image_name'    => $filename,
                        'title_marathi' => $title_marathi,
                        'title_english' => $title_english,
                        'link'          => $link,
                        'sort'          => $sort,
                    );
                    $arr_where     = array(
                                        "id" => $id
                                       );
                   $this->master_model->updateRecord('banners',$arr_update,$arr_where);
                     
                    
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
        $this->arr_view_data['page_title']      = "Edit ".$this->module_title;
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."add";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    }

     public function delete($id)
    {
        
        if(is_numeric($id))
        {   
            $this->db->where('id',$id);
            $arr_data = $this->master_model->getRecords('banners');

            if(empty($arr_data))
            {
                $this->session->set_flashdata('error_message','Invalid Selection Of Record');
                redirect($this->module_url_path);
            }
            $arr_update = array('is_delete' => 'yes');
            
             $arr_where     = array(
                                        "id" => $id
                                       );
                 
            if($this->master_model->updateRecord('banners',$arr_update,$arr_where))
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
            $arr_data = $this->master_model->getRecords('banners');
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
            
            if($this->master_model->updateRecord('banners',$arr_update,array('id' => $id)))
            {
                $this->session->set_flashdata('success_message',$this->module_title.' Status Updated Successfully.');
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
}