<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Clients extends CI_Controller{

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
        $this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/clients";
        $this->module_title       = "Clients";
        $this->module_url_slug    = "clients";
        $this->module_view_folder = "clients/";    
        $this->load->library('upload');
	}

	public function index()
	{
        $this->db->select('nabcons_clients.*,nabcons_cliental_categories.name_english');
        $this->db->join('nabcons_cliental_categories','nabcons_cliental_categories.id = nabcons_clients.category');
        // $this->db->join('nabcons_clients','nabcons_cliental_categories.id = nabcons_clients.category');
        $this->db->order_by('nabcons_clients.id','desc');
        $this->db->where('is_delete','no');
        $arr_data = $this->master_model->getRecords('nabcons_clients');
        // echo "<pre>";
        // print_r($arr_data);die;
		$this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['page_title']      = $this->module_title." List";
		$this->arr_view_data['module_title']    = $this->module_title;
		$this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."index";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
       
	}


 
    public function add()
    {   
        if($this->input->post('submit'))
        {             
             $this->form_validation->set_rules('image', 'Image', 'callback_checkimageresolution');

            $this->form_validation->set_rules('url', 'Client Official Website URL', 'trim|required');
            $this->form_validation->set_rules('category', 'Category', 'trim|required');
            
            if($this->form_validation->run() == TRUE)
            {
                $file_name     = $_FILES['image']['name'];
                
                $arr_extension = array('png','PNG','jpg','JPG','jpeg','JPEG');

                if($file_name!="")
                {               
                    $ext = explode('.',$_FILES['image']['name']); 
                    $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];

                    if(!in_array($ext[1],$arr_extension))
                    {
                          $this->session->set_flashdata('error_message','Please Upload PDF File.');
                        redirect($this->module_url_path.'/add');  
                    }
                }
                $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

                $config['upload_path']   = './uploads/clients/';
                if(!is_dir($config['upload_path'])) mkdir($config['upload_path'], 644, TRUE);
                $config['allowed_types'] = 'png|jpg|JPEG|PNG|JPG|jpeg';
                $config['max_size']      = '10000';
                $config['file_name']     =  $file_name_to_dispaly;
                $config['overwrite']     =  TRUE;

                $this->load->library('upload',$config);
                $this->upload->initialize($config); // Important

                if(!$this->upload->do_upload('image'))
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
                    $filename = $this->input->post('image',TRUE);
                }
               
                  $url = trim($this->input->post('url'));
                  $category = trim($this->input->post('category'));
                


                $arr_insert = array(
                       'image' => $filename,
                       'category' => $category,
                       'url'   => $url
                    
                );
              //  print_r($arr_insert); die();
                $this->master_model->insertRecord('nabcons_clients',$arr_insert);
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


         
          $this->db->order_by('id','desc');
        $this->db->where('is_active','yes');
        $arr_cat = $this->master_model->getRecords('nabcons_cliental_categories');
        $this->arr_view_data['page_title']      = " Add ".$this->module_title;
        $this->arr_view_data['arr_cat']         = $arr_cat;
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."add";
        $this->arr_view_data['action']          = 'add';
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    }

    public function checkimageresolution($image)
    {
        
        if (isset($_FILES['image']) && !empty($_FILES['image']['name']))
        { 
           

            $file = $_FILES["image"]['tmp_name'];
            $image_info = getimagesize($file);
            
            $width = $image_info[0];
            $height = $image_info[1];

             if($width != "250" && $height != "180") 
             {
                $this->form_validation->set_message('checkimageresolution','image size should be 250 X 180.');
               return false;  
            }
            else
                {return true;}


               
        }
        else
        {
            $this->form_validation->set_message('handle_upload', $this->module_title." Image Is Required. ");
            return false;
         }
        
    }

     public function delete($id)
    {
        // echo $id;die;
        if(is_numeric($id))
        {   
            $this->db->where('id',$id);
            $arr_data = $this->master_model->getRecords('nabcons_clients');

            if(empty($arr_data))
            {
                $this->session->set_flashdata('error_message','Invalid Selection Of Record');
                redirect($this->module_url_path);
            }
            $arr_update = array('is_delete' => 'yes');
            
             $arr_where     = array(
                                        "id" => $id
                                       );
                 
            if($this->master_model->updateRecord('nabcons_clients',$arr_update,$arr_where))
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

 
}