<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller {

 	  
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
        $this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/users";
        $this->module_title       = "Users";
        $this->module_url_slug    = "users";
        $this->module_view_folder = "users/";    
        $this->load->library('upload');
	}
	
  	/***********************for Banner****************************/
	public function index()
	{ 
		
        $this->db->order_by('id','desc');
        $this->db->where('is_delete','no');
        $arr_data = $this->master_model->getRecords('user');
        $this->arr_view_data['listing_page']    = 'yes';
		$this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['page_title']      = $this->module_title." List";
		$this->arr_view_data['module_title']    = $this->module_title;
		$this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."index";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
	}


	public function add()
	{  
		$aData = array();
		

		if(isset($_POST['submit']))
		{
			$this->form_validation->set_rules('full_name','Full Name','required' );
			$this->form_validation->set_rules('username','Username','required|is_unique[user.username]', array(
	                'required'      => 'You have not provided %s.',
	                'is_unique'     => 'This %s already exists.'));
			$this->form_validation->set_rules('email','Email','required|valid_email|is_unique[user.email]', array(
	                'required'      => 'You have not provided %s.',
	                'is_unique'     => 'This %s already exists.'));
			$this->form_validation->set_rules('password','Password','required|trim|min_length[6]');
			  $this->form_validation->set_message('min_length', '%s should be 6 characters in length.');
			
			$this->form_validation->set_rules('user_role','User Role','required'); 
			$this->form_validation->set_rules('phone','Phone','required|numeric|min_length[7]|max_length[14]');
			 
			if ($this->form_validation->run() == TRUE)
            { 
				

				$full_name = $this->input->post('full_name');
				$username  = $this->input->post('username');
				$password  = $this->input->post('password');
				$email     = $this->input->post('email');
				$phone     = $this->input->post('phone');
				$user_role = $this->input->post('user_role');
				$permission_mst['is_view']      = !empty($this->input->post('is_view')) ? implode(',', $this->input->post('is_view')) : null;

               $permission_mst['is_publish']       = !empty($this->input->post('is_publish')) ? implode(',', $this->input->post('is_publish')) : null;

				
				$insert_array = array(
							'full_name' =>$full_name,
							'username'  =>$username,
							//'password'  =>sha1($password),
							'password'  =>password_hash($password, PASSWORD_BCRYPT),
							'email'     =>$email,
							'phone'     =>$phone,
							'user_role' =>$user_role,
							'added_by'	=> $this->user_id   
						);
				 
				$arr_regionArea = array();
				if($inserted_id = $this->master_model->insertRecord('user',$insert_array))
				{
					

					 

                        $permission_mst['added_by']   = $this->user_id;

                        $permission_mst['user_id']    = $inserted_id;

                        $result                       = 
                        $this->master_model->insertRecord('permission_mst', $permission_mst);



					$this->session->set_flashdata('success_message', 'User Details Added Successfully.');
					redirect($this->module_url_path);
				}
				else
				{
					 $this->session->set_flashdata('error_message'," Something Went Wrong While Adding The ".ucfirst($this->module_title).".");
					redirect($this->module_url_path);
				}
			}
		}
	 							$this->db->where('is_active','yes');
	 			$module_list = $this->master_model->getRecords('nabcons_module_master');
 	  	  
 		
 		 
 		$this->arr_view_data['module_list']      = $module_list;
 		$this->arr_view_data['page_title']      = " Add ".$this->module_title;
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."add";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
		
	}
	
	
	
	
	public function edit($id)
	{  
		if(isset($_POST['submit']))
		{
			$this->form_validation->set_rules('full_name','Full Name','required' );
			
			$this->form_validation->set_rules('email', 'Email id', 'required|valid_email|trim');

            $this->form_validation->set_message('valid_email', 'Please provide valid %s');
			$this->form_validation->set_rules('password','Password','trim|min_length[6]');
			  $this->form_validation->set_message('min_length', '%s should be 6 characters in length.');
			
			$this->form_validation->set_rules('user_role','User Role','required'); 
			$this->form_validation->set_rules('phone','Phone','required|numeric|min_length[7]|max_length[14]');
			 
			
			if ($this->form_validation->run() == TRUE)
            { 
				$full_name = $this->input->post('full_name');
				//$username  = $this->input->post('username');
				$password  = $this->input->post('password');
				$email     = $this->input->post('email');
				$phone     = $this->input->post('phone');
			 
				$permission_mst['is_view']      = !empty($this->input->post('is_view')) ? implode(',', $this->input->post('is_view')) : null;

                $permission_mst['is_publish']       = !empty($this->input->post('is_publish')) ? implode(',', $this->input->post('is_publish')) : null;	 
				if($password)
				{
					$update_array = array('full_name'=>$full_name,
					//'username'=>$username,
					//'password'=>sha1($password),
					'password'=>password_hash($password, PASSWORD_BCRYPT),
					'email'=>$email,
					'phone'=>$phone);
				}
				else
				{
					$update_array = array('full_name'=>$full_name,
					//'username'=>$username,
					'email'=>$email,
					'phone'=>$phone);
				}
				
				if($this->master_model->updateRecord('user',$update_array,array('id'=>$id)))
				{


                        $permission_mst['updated_by']   = $this->user_id;


                        $this->master_model->updateRecord('permission_mst',$permission_mst,array('user_id' => $id));

					
					 $this->session->set_flashdata('success_message',$this->module_title." Updated Successfully.");
				}
				else
				{
					 $this->session->set_flashdata('error_message'," Something Went Wrong While Updating The ".ucfirst($this->module_title).".");
				}
				  redirect($this->module_url_path);
			}
		}
		$user_info = $this->master_model->getRecords('user',array('id'=>$id));
		$this->db->where('user_id',$id);
		$user_permission = $this->master_model->getRecords('permission_mst');
		
		$this->db->where('is_active','yes');
		
	 	$module_list = $this->master_model->getRecords('nabcons_module_master');
 	  	  
 		
 		 
 		$this->arr_view_data['user_permission']  = $user_permission;
 		$this->arr_view_data['module_list']      = $module_list;
		$this->arr_view_data['user_info']       = $user_info;
		$this->arr_view_data['user_info']       = $user_info;
		$this->arr_view_data['module_list']     = $module_list;
 		$this->arr_view_data['page_title']      = " Edit  ".$this->module_title;
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."add";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
		
	}
	
	
    public function active_inactive($id,$type)
    {
        
        if(is_numeric($id) && ($type == "Active" || $type == "Block") )
        {   
            $this->db->where('id',$id);
            $arr_data = $this->master_model->getRecords('user');
            if(empty($arr_data))
            {
                $this->session->set_flashdata('error_message','Invalid Selection Of Record');
                redirect($this->module_url_path);
            }   

            $arr_update =  array();

            if($type == 'yes')
            {
                $arr_update['user_status'] = "Block";
                $logs_title        = "In-active";
                $logs_description  = $this->module_title.' deactivated by '.$this->name;
                $log_type          = "INACTIVE";
            }
            else
            {
                $arr_update['user_status'] = "Active";
                $logs_title        = "Active";
                $logs_description  = $this->module_title.' activated by '.$this->name;
                $log_type          = "ACTIVE";
            }
            
            if($this->master_model->updateRecord('user',$arr_update,array('id' => $id)))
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