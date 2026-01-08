<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Blog extends CI_Controller{

	public function __construct()
	{
		parent::__construct();
	    $this->arr_view_data            = [];
        if($this->session->userdata('nabcons_id')=="") 
        { 
                redirect(base_url().'webmanager/login'); 
        }
		hasemployeepanelaccess();
		// Check User Permission
		//hasModuleAccess(6);//set same module id as in module_master table

	   
        $this->user_id            =  $this->session->userdata('nabcons_id');
        $this->name               =  $this->session->userdata('nabcons_username');
        $this->ip                 =  $this->input->ip_address();
        $this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/blog";
        $this->module_title       = "Blogs";
        $this->module_url_slug    = "blog";
        $this->module_view_folder = "blog/";    
        $this->load->library('upload');
	}

	public function index()
	{   
        //print_r($this->session->userdata());die;
        $user_role = $this->session->userdata('nabcons_user_role');
        $front_id = $this->session->userdata('nabcons_emp_id');

       // print_r($user_role);die;
        
		
    
        $this->db->order_by('id','desc');
        
        

        if($user_role == 'Admin')
        {
            $this->db->where('is_delete','no');
        }
        else
        {
           
            $this->db->where('is_delete','no');
            $this->db->where('is_active','yes');
            $this->db->where('is_admin_approve','yes');
            $this->db->where('type!=','external');
            //$this->db->where('type','internal');
              
        }
        $arr_data = $this->master_model->getRecords('blogs');
     // echo $this->db->last_query(); 


        $this->arr_view_data['user_role']       = $user_role;
        $this->arr_view_data['front_id']        = $front_id;
        $this->arr_view_data['listing_page']    = 'yes';
        $this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['page_title']      = $this->module_title." List";
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."index";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
       
	}
        
    public function handle_upload($type,$secondval)
    {
              
            if($secondval=="add")
            {
                if (isset($_FILES['image_name']) && !empty($_FILES['image_name']['name']))
                {
                 
                     $except = array('jpg','jpeg','png','JPEG','JPG','PNG');

                     $file = $_FILES["image_name"]['tmp_name'];
                    $image_info = getimagesize($file);

                    $width = $image_info[0];
                    $height = $image_info[1];



                    if (!preg_match('/\.('.implode('|', $except).')$/', $_FILES['image_name']['name']))
                    {
                    $this->form_validation->set_message('handle_upload','Please Upload JPG/PNG/JPEG File.');
                     return false;  
                    }
                    else if($width != "1000" && $height != "450") 
                    {
                    $this->form_validation->set_message('handle_upload','Image size should be 1000 X 450.');
                    return false;  
                    }

                    
                    
                }
                else
                {
                    $this->form_validation->set_message('handle_upload', $this->module_title." Image  Is Required. ");
                    return false;
                 }

 
            }
            else
            {  
                if (isset($_FILES['image_name']) && !empty($_FILES['image_name']['name']))
                {
                    
                       
                     $except = array('jpg','jpeg','png','JPEG','JPG','PNG');


                        if (!preg_match('/\.('.implode('|', $except).')$/', $_FILES['image_name']['name']))
                        {
                            $this->form_validation->set_message('handle_upload','Please Upload  JPG/PNG/JPEG File.');
                         return false;  
                        }
                        
                    
                } 
                 
            }
      }


    public function add()
    {   

        $nabcons_emp_id = $this->session->userdata('nabcons_emp_id');
        $user_role = $this->session->userdata('nabcons_user_role');
        /*print_r($this->session->userdata()); echo "<br>";
        print_r($nabcons_emp_id);die;*/

        if($this->input->post('submit'))
        {  
            //if($user_role == 'Admin')
            //{
            //    $this->form_validation->set_rules('type', 'Type', 'required');
            //}

            $language                = $this->input->post('language'); 

            $this->form_validation->set_rules('language', 'Language', 'required');

            if($language=='both' or $language=='english')
            {
                $this->form_validation->set_rules('name_english', 'English Title','trim|required|max_length[255]');
                $this->form_validation->set_rules('description_english', 'English Description', 'trim|required');
            }
            if($language=='both' or $language=='hindi')
            {
                $this->form_validation->set_rules('name_hindi', 'Hindi Title', 'trim|required|max_length[255]');
                $this->form_validation->set_rules('description_hindi', 'Hindi description', 'trim|required');
            }
            $this->form_validation->set_rules('blog_date', 'Blog Date', 'trim|required');
            //$this->form_validation->set_rules('blog_type', 'Blog Type', 'trim|required');

            $this->form_validation->set_rules('image_name','Image Name','callback_handle_upload[add]');
           
            if($this->form_validation->run() == TRUE)
            {
                $file_name     = $_FILES['image_name']['name'];
                $arr_extension = array('jpg','jpeg','png','JPEG','JPG','PNG');

                if($file_name!="")
                {               
                    $ext = explode('.',$_FILES['image_name']['name']); 
                    $config['file_name']   = $this->input->post('txtEmp_id').'.'.$ext[1];

                    if(!in_array($ext[1],$arr_extension))
                    {
                     
                        $this->session->set_flashdata('error_message','Please Upload PNG/JPG/JPEG File.');
                        return false;
                        // redirect($this->module_url_path.'/add');  
                    }
                }
                $file_name_to_dispaly =  $this->config->item('project_name').''.round(microtime(true)).str_replace(' ','_',$file_name);

                $config['upload_path']   = './uploads/blog/';
                $config['allowed_types'] = 'jpg|jpeg|png|PNG|JPG|JPEG'; 
                $config['max_size']      = '10000';
                $config['file_name']     =  $file_name_to_dispaly;
                $config['overwrite']     =  TRUE;

                $this->load->library('upload',$config);
                $this->upload->initialize($config); // Important

                if(!$this->upload->do_upload('image_name'))
                {  
                    $data['error'] = $this->upload->display_errors();
                    $this->session->set_flashdata('error_message',$this->upload->display_errors());
                    return false;
                    // redirect($this->module_url_path.'/add');  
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


                $imgId = trim($this->input->post('img_id'));
                
                $filesStr = $this->input->post('filesStr');
               // $filePath = $targetDir = "uploads" . '/' . "blog".'/'."Image_Gallery" . '/' . $imgId . '/';

                 $filePath = $targetDir = "uploads/blog/Image_Gallery/". $imgId .'/';
              
               $language                = $this->input->post('language'); 
               $name_hindi          = trim($this->input->post('name_hindi'));
               $name_english        = trim($this->input->post('name_english'));
               $description_english = trim($this->input->post('description_english'));
               $description_hindi   = trim($this->input->post('description_hindi'));
               //$blog_type           = trim($this->input->post('blog_type'));
               $blog_date           = trim($this->input->post('blog_date'));
               $type           = trim($this->input->post('type'));
               
                $arr_insert = array(
                    'type'   => $type,
                    'language'   =>   $language,
                    'file_name' => $filesStr,
                    'file_path' => $filePath,
                    'image_name'          => $filename,
                    'name_hindi'          => $name_hindi,
                    'name_english'        => $name_english,
                    'blog_date'           => $blog_date,
                    'description_hindi'   => $description_hindi,
                    'description_english' => $description_english,
                    'is_active'           => 'no',
                    'added_by'            =>$nabcons_emp_id
                );
               
                //if($user_role == 'Admin')
                //{
                //    $arr_insert['type'] =  $type;                   
                //}

               //print_r($arr_insert);die;
                $inserted_id = $this->master_model->insertRecord('blogs',$arr_insert,true);
                //print_r($data);die;
                //$inserted_id = mysqli_insert_id($this->db->conn_id);
                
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
                   $this->session->set_flashdata('success_message',"Blog Added Successfully.");
                    redirect($this->module_url_path.'/myblog');
                }

                else
                {
                    $this->session->set_flashdata('error_message'," Something Went Wrong While Adding The ".ucfirst($this->module_title).".");
                }
                redirect($this->module_url_path.'/myblog');
            }   
        }

        $img_id = $this->master_model->next_id("id", "nabcons_blogs");
        $this->arr_view_data['img']          = $img_id;

        $this->arr_view_data['action']          = 'add';
        $this->arr_view_data['user_role']       = $user_role; 
        $this->arr_view_data['page_title']      = " Add ".$this->module_title;
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."add";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    }



    public function edit($id)
    {   
        $user_role = $this->session->userdata('nabcons_user_role');

 		if ($id=='') 
        {
            redirect($this->module_url_path); 
        }   

        if(is_numeric($id))
        {   
            $this->db->where('id',$id);
            $arr_data = $this->master_model->getRecords('blogs');
            if($this->input->post('submit'))
            {   
                //if($user_role == 'Admin')
                //{
                //    $this->form_validation->set_rules('type', 'Type', 'required');
                //}

                $language                = $this->input->post('language'); 

                $this->form_validation->set_rules('language', 'Language', 'required');

                if($language=='both' or $language=='english')
                {
                $this->form_validation->set_rules('name_english', 'English Title','trim|required|max_length[255]');
                $this->form_validation->set_rules('description_english', 'English Description', 'trim|required');
                }
                if($language=='both' or $language=='hindi')
                {
                $this->form_validation->set_rules('name_hindi', 'Hindi Title', 'trim|required|max_length[255]');
                $this->form_validation->set_rules('description_hindi', 'Hindi description', 'trim|required');
                }


                $this->form_validation->set_rules('blog_date', 'Blog Date', 'trim|required');
                $this->form_validation->set_rules('type', 'Type', 'trim|required');
                //$this->form_validation->set_rules('blog_type', 'Blog Type', 'trim|required');
              //  $this->form_validation->set_rules('image_name','Image Name','callback_handle_upload[edit]');         

             
                if($this->form_validation->run() == TRUE)
                {

                	 $old_img_name = $this->input->post('old_image_name');
                    if(!empty($_FILES['image_name']) && $_FILES['image_name']['name'] !='')
                    {
                    $file_name     = $_FILES['image_name']['name'];
                    $arr_extension = array('jpg','jpeg','png','JPEG','JPG','PNG');

                   
                   // print_r($_FILES['new_img_name']);die;
                    $file_name = $_FILES['image_name'];
                    $arr_extension = array('jpg','jpeg','png','JPEG','JPG','PNG');

                    if($file_name['name']!="")
                    {
                        $ext = explode('.',$_FILES['image_name']['name']); 
                        $config['file_name'] = rand(1000,90000);

                        if(!in_array($ext[1],$arr_extension))
                        {
                            $this->session->set_flashdata('error_message','Please Upload PNG/JPG/JPEG File.');

                            redirect($this->module_url_path.'/edit/'.$id);
                        }
                    }   

                    $file_name_to_dispaly =  $this->config->item('project_name').round(microtime(true)).str_replace(' ','_',$file_name['name']);
                    
                    //print_r($file_name_to_dispaly);
                    //print_r($file_name);die;
                   
                    $config['upload_path']   = './uploads/blog/';
                    $config['allowed_types'] = 'jpg|jpeg|png|JPEG|JPG|PNG';  
                    $config['max_size']      = '10000';
                    $config['file_name']     = $file_name_to_dispaly;
                    $config['overwrite']     = TRUE;
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config); // Important
                    
                    if(!$this->upload->do_upload('image_name'))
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
                        $filename = $this->input->post('image_name',TRUE);
                    }
                }
                else
                {
                    $filename = $old_img_name;
                }

               $type                = $this->input->post('type');
               $language                = $this->input->post('language');    
               $name_hindi          = trim($this->input->post('name_hindi'));
               $name_english        = trim($this->input->post('name_english'));
               $description_english = trim($this->input->post('description_english'));
               $description_hindi   = trim($this->input->post('description_hindi'));
               //$blog_type           = trim($this->input->post('blog_type'));
               $blog_date           = trim($this->input->post('blog_date'));

               $filesStr = $this->input->post('filesStr');
               $this->db->where("id = ".$id);
               $image_info = $this->master_model->getRecords("nabcons_blogs");
               $files = $image_info[0]['file_name'].'|'.$filesStr;
               $filePath = $targetDir = "uploads/blog/Image_Gallery/". $id .'/';

                 
                    $arr_update = array(
                        'type'              => $type,
                        'language'    =>$language,
                        'image_name'        => $filename,
                        'name_hindi'        => $name_hindi,
                        'name_english'      => $name_english,
                        'file_name' => $files,
                        'file_path' => $filePath,
                        'blog_date'         => $blog_date,
                        'description_hindi' => $description_hindi,
                        'description_english' => $description_english,
                        //'blog_type'         => $blog_type,
                        
                    );
                    $arr_where     = array(
                                        "id" => $id
                                       );
                   $this->master_model->updateRecord('blogs',$arr_update,$arr_where);
                     
                    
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
                      $this->session->set_flashdata('success_message',"Blog Updated Successfully.");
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


        $this->arr_view_data['img']          = $id;
        $this->arr_view_data['action']          = 'edit'; 
        $this->arr_view_data['user_role']       = $user_role;  
        $this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['page_title']      = " Edit ".$this->module_title;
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
            $arr_data = $this->master_model->getRecords('blogs');

            if(empty($arr_data))
            {
                $this->session->set_flashdata('error_message','Invalid Selection Of Record');
                redirect($this->module_url_path);
            }
            $arr_update = array('is_delete' => 'yes');
            
             $arr_where     = array(
                                        "id" => $id
                                       );





                 

            if($this->master_model->updateRecord('blogs',$arr_update,$arr_where))
            {
                /*Activity Log*/
            //echo $this->db->last_query();die;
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

               $this->session->set_flashdata('success_message','Blog Deleted Successfully.');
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
            $arr_data = $this->master_model->getRecords('blogs');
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
            
            if($this->master_model->updateRecord('blogs',$arr_update,array('id' => $id)))
            {
                $this->session->set_flashdata('success_message','Blog Status Updated Successfully.');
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

    
    public function approve($id='')
    {
        $type = $this->input->post('type'); 
        $id = $this->input->post('id'); 
        if(is_numeric($id))
        {   
            $this->db->where('id',$id);
            $arr_data = $this->master_model->getRecords('blogs');
            if(empty($arr_data))
            {
             $this->session->set_flashdata('error_message','Invalid Selection Of Record');
                redirect($this->module_url_path);
            }   

            $arr_update =  array();

            if($type=='rejected')
            {
                $arr_update['is_admin_approve'] = "rejected";
            }
            else
            {
                $arr_update['is_admin_approve'] = "yes";
                $arr_update['is_active'] = "yes";
                $arr_update['type'] = $type ;
            }   
            
            if($this->master_model->updateRecord('blogs',$arr_update,array('id' => $id)))
            {
                 $this->session->set_flashdata('success_message','Blog Status Updated Successfully.');
            }
            else
            {
                
                $this->session->set_flashdata('error_message'," Something Went Wrong While Updating The ".ucfirst($this->module_title).".");
            }
        }
        else
        {
            $this->session->set_flashdata('error_message','Invalid selection of record');
        }
        //redirect($this->module_url_path); 
        echo 1;  
    }


    public function blog_details($id)
    {
        $this->db->where('id',$id);
        $arr_data = $this->master_model->getRecords('blogs');
        $emp_data = $this->master_model->getRecords('employee_master',array('emp_id' => $arr_data[0]['added_by']));
        $this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['emp_data']        = $emp_data;
        $this->arr_view_data['page_title']      = "Detail ".$this->module_title;
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."page_details";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    }

    public function myblog()
    {
        
        $user_role = $this->session->userdata('nabcons_user_role');
        //$front_id = $this->session->userdata('nabcons_emp_id');
        $front_id = $this->session->userdata('nabcons_emp_id');
       
        $this->db->order_by('id','desc');
        $this->db->where('is_delete','no');
        $this->db->where('added_by',$front_id);
        $arr_data = $this->master_model->getRecords('blogs');

        $this->arr_view_data['user_role']       = $user_role;
        $this->arr_view_data['front_id']        = $front_id;
        $this->arr_view_data['listing_page']    = 'yes';
        $this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['page_title']      = $this->module_title." List";
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."myblog";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    }


    //============
    public function upload($id){

        // 5 minutes execution time
        @set_time_limit(5 * 60);

        $targetDir = "uploads/blog/Image_Gallery";
        if (!file_exists($targetDir)) {
            @mkdir($targetDir);
            chmod($targetDir, 644);
        }

        // Settings
        $targetDir = "uploads/blog/Image_Gallery/" . $id . '/'; 
        //$targetDir = 'uploads';
        $cleanupTargetDir = true; // Remove old files
        $maxFileAge = 5 * 3600; // Temp file age in seconds

        // Create target dir
        if (!file_exists($targetDir)) {
            @mkdir($targetDir);
            chmod($targetDir, 644);
        }

        // Get a file name
        if (isset($_REQUEST["name"])) {
            $fileName = $_REQUEST["name"];
        } elseif (!empty($_FILES)) {
            $fileName = $_FILES["file"]["name"];
        } else {
            $fileName = uniqid("file_");
        }

        $filePath = $targetDir . '/' . $fileName;

        $this->session->userdata('filename', $fileName);
        $this->session->userdata('filpath', $filePath);

        // Chunking might be enabled
        $chunk = isset($_REQUEST["chunk"]) ? intval($_REQUEST["chunk"]) : 0;
        $chunks = isset($_REQUEST["chunks"]) ? intval($_REQUEST["chunks"]) : 0;

        // Remove old temp files    
        if ($cleanupTargetDir) {
            if (!is_dir($targetDir) || !$dir = opendir($targetDir)) {
                die('{"jsonrpc" : "2.0", "error" : {"code": 100, "message": "Failed to open temp directory."}, "id" : "id"}');
            }

            while (($file = readdir($dir)) !== false) {
                $tmpfilePath = $targetDir . '/' . $file;

                // If temp file is current file proceed to the next
                if ($tmpfilePath == "{$filePath}.part") {
                    continue;
                }

                // Remove temp file if it is older than the max age and is not the current file
                if (preg_match('/\.part$/', $file) && (filemtime($tmpfilePath) < time() - $maxFileAge)) {
                    @unlink($tmpfilePath);
                }
            }
            closedir($dir);
        }   

        // Open temp file
        if (!$out = @fopen("{$filePath}.part", $chunks ? "ab" : "wb")) {
            die('{"jsonrpc" : "2.0", "error" : {"code": 102, "message": "Failed to open output stream."}, "id" : "id"}');
        }

        if (!empty($_FILES)) {
            if ($_FILES["file"]["error"] || !is_uploaded_file($_FILES["file"]["tmp_name"])) {
                die('{"jsonrpc" : "2.0", "error" : {"code": 103, "message": "Failed to move uploaded file."}, "id" : "id"}');
            }

            // Read binary input stream and append it to temp file
            if (!$in = @fopen($_FILES["file"]["tmp_name"], "rb")) {
                die('{"jsonrpc" : "2.0", "error" : {"code": 101, "message": "Failed to open input stream."}, "id" : "id"}');
            }
        } else {    
            if (!$in = @fopen("php://input", "rb")) {
                die('{"jsonrpc" : "2.0", "error" : {"code": 101, "message": "Failed to open input stream."}, "id" : "id"}');
            }
        }

        while ($buff = fread($in, 4096)) {
            fwrite($out, $buff);
        }

        @fclose($out);
        @fclose($in);

        // Check if file has been uploaded
        if (!$chunks || $chunk == $chunks - 1) {
            // Strip the temp .part suffix off 
            rename("{$filePath}.part", $filePath);
        }

        // Return Success JSON-RPC response
        die('{"jsonrpc" : "2.0", "result" : null, "id" : "id"}');

    }

    public function removeImg($imgId){
        //$where = "img_id = ".$img_id;
        $this->db->where("id = ".$imgId);
        $image_info = $this->master_model->getRecords("nabcons_blogs");

        $filePathArr = explode('/', $_REQUEST['file_path']);

        $last_element = end($filePathArr);

        $data = str_replace($last_element,"",$image_info[0]['file_name']);
        
        $data = str_replace("||", "|", $data);

        if (!empty($_REQUEST['file_path'])) {
            if (unlink($_REQUEST['file_path'])) { 
                echo "1"; 
                
                $update_data = array(
                    'file_name' => $data
                );
                $this->master_model->updateRecord("nabcons_blogs",$update_data,array('id'=>$imgId)); 
            } else {
                echo "0";
            }
        } else {
          echo "2";
        }
    }
}