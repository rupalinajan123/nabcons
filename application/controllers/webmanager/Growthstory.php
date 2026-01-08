<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Growthstory extends CI_Controller{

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
        $this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/growthstory";
        $this->module_title       = "Growth Story";
        $this->module_url_slug    = "growthstory";
        $this->module_view_folder = "growthstory/";    
        $this->load->library('upload');
	}

	public function index()
	{
        $this->db->order_by('id','desc');
        $this->db->where('is_delete','no');
        $arr_data = $this->master_model->getRecords('nabcons_growthstory');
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
            $this->form_validation->set_rules('title_english', 'Title English', 'trim|required');
            $this->form_validation->set_rules('title_hindi', 'Title Hindi', 'trim|required');
            $this->form_validation->set_rules('year', 'year', 'trim|required');
            $this->form_validation->set_rules('image', 'Image','callback_handle_upload');
            
            if($this->form_validation->run() == TRUE)
            {
                $post_year = trim($this->input->post('year'));
                $this->db->where('is_delete','no');
                $this->db->where('year',$post_year);
                $year_data = $this->master_model->getRecords('nabcons_growthstory');
                if(!empty($year_data))
                {
                    $this->session->set_flashdata('error_message','Record with Entered Year is Already Exist.');
                    redirect($this->module_url_path.'/add'); 
                }
                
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

                    $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

                $config['upload_path']   = './uploads/growthstory/';
                $config['allowed_types'] = 'png|jpg|JPEG|PNG|JPG|jpeg';
                $config['max_size']      = '*';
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
               
                  $title_english = trim($this->input->post('title_english'));
                  $title_hindi = trim($this->input->post('title_hindi'));
                  $year = trim($this->input->post('year'));

                $arr_insert = array(
                       'image'              => $filename,
                       'title_english'           => $title_english,
                       'title_hindi'           => $title_hindi,
                       'year'           => $year,
                       'updated_by'   => $this->name
                );
                $this->master_model->insertRecord('nabcons_growthstory',$arr_insert);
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

    function handle_upload($type)
    { 
        if (isset($_FILES['image']) && !empty($_FILES['image']['name']))
        {
            $except = array('png','PNG','jpg','JPG','jpeg','JPEG');

            if (!preg_match('/\.('.implode('|', $except).')$/', $_FILES['image']['name']))
            {
            $this->form_validation->set_message('handle_upload','Please Upload Valid Image Type.');
             return false;  
            }
            
            
        }
     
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
            $arr_data = $this->master_model->getRecords('nabcons_growthstory');
            if($this->input->post('submit'))
            {   
                $this->form_validation->set_rules('title_english', 'Title English', 'trim|required');
                $this->form_validation->set_rules('title_hindi', 'Title Hindi', 'trim|required');
                $this->form_validation->set_rules('year', 'year', 'trim|required');
             
                if($this->form_validation->run() == TRUE)
                {
                    $post_year = trim($this->input->post('year'));
                    $this->db->where('is_delete','no');
                    $this->db->where('id !=',$id);
                    $this->db->where('year',$post_year);
                    $year_data = $this->master_model->getRecords('nabcons_growthstory');
                    if(!empty($year_data))
                    {
                        $this->session->set_flashdata('error_message','Record with Entered Year is Already Exist.');
                        redirect($this->module_url_path.'/edit/'.$id); 
                    }
                
                	 $old_img_name = $this->input->post('old_image');
                    if(!empty($_FILES['image']) && $_FILES['image']['name'] !='')
                    {
                    $file_name     = $_FILES['image']['name'];
                 
                     $arr_extension = array('png','PNG','jpg','JPG','jpeg','JPEG');

                    $file_name = $_FILES['image'];

                    if($file_name['name']!="")
                    {
                        $ext = explode('.',$_FILES['image']['name']); 
                        $config['file_name'] = rand(1000,90000);

                        if(!in_array($ext[1],$arr_extension))
                        {
                           $this->session->set_flashdata('error_message','Please Upload PNG File.');
                            redirect($this->module_url_path.'/edit/'.$id);
                        }

                        $file_name_to_dispaly =  $this->config->item('project_name').round(microtime(true)).str_replace(' ','_',$file_name['name']);
                    
                   
                        $config['upload_path']   = './uploads/growthstory/';
                        $config['allowed_types'] = 'png|PNG|jpg|JPG|jpeg|JPEG'; //|docx|DOC|DOCX|doc'; 
                        $config['max_size']      = '10000';
                        $config['file_name']     = $file_name_to_dispaly;
                        $config['overwrite']     = TRUE;
                        $this->load->library('upload',$config);
                        $this->upload->initialize($config); // Important
                        
                        if(!$this->upload->do_upload('image'))
                        {  
                            $data['error'] = $this->upload->display_errors();
                            $this->session->set_flashdata('error_message',$this->upload->display_errors());
                            redirect($this->module_url_path); 
                        }
                    }   

                    
                    if($file_name['name']!="")
                    {   
                        $file_name = $this->upload->data();
                        $filename = $file_name_to_dispaly;
                    }

                    else
                    {
                        $filename = $this->input->post('image',TRUE);
                    }
                }
                else
                {
                    $filename = $old_img_name;
                }
                
                  $title_english = trim($this->input->post('title_english'));
                  $title_hindi = trim($this->input->post('title_hindi'));
                  $year = trim($this->input->post('year'));
                  
                $arr_update = array(
                       'image'              => $filename,
                       'title_english'           => $title_english,
                       'title_hindi'           => $title_hindi,
                       'year'           => $year,
                       'updated_by'   => $this->name
                );
                
                
                    $arr_where     = array(
                                        "id" => $id
                                       );
                                       
                   $this->master_model->updateRecord('nabcons_growthstory',$arr_update,$arr_where);
                     
                    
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
        $this->arr_view_data['middle_content']  = $this->module_view_folder."edit";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    }
    
    
    

     public function delete($id)
    {
        
        if(is_numeric($id))
        {   
            $this->db->where('id',$id);
            $arr_data = $this->master_model->getRecords('nabcons_growthstory');

            if(empty($arr_data))
            {
               
                $this->session->set_flashdata('error_message','Invalid Selection Of Record');
                redirect($this->module_url_path);
            }
            $arr_update = array('is_delete' => 'yes');
            
             $arr_where     = array(
                                        "id" => $id
                                       );
                 
            if($this->master_model->updateRecord('nabcons_growthstory',$arr_update,$arr_where))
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
    
    
    
    
    
    public function getyear()
	{
	    $arr_data = array();
		$yearid=$this->input->post('year');
		$this->db->where('year',$yearid);
		$arr_data  = $this->master_model->getRecords('nabcons_growthstory'); 

		$str = '';

		if(sizeof($arr_data)>0)
		{
			$str = 'Matched';
		}
		else
		{
			$str = "Not Found";
		}
		echo $str;
		
		
	}
 
}