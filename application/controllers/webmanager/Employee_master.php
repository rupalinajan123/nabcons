<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employee_master extends CI_Controller {

 	  
	public function __construct() 
	{
		parent::__construct();
	    $this->arr_view_data            = [];
		if($this->session->userdata('nabcons_id')=="") 
		{ 
			redirect(base_url().'webmanager/admin'); 
		}
		hasemployeepanelaccess();
		// Check User Permission
		//hasModuleAccess(14);//set same module id as in module_master table

	   
        $this->user_id            =  $this->session->userdata('nabcons_id');
        $this->name               =  $this->session->userdata('nabcons_username');
        $this->ip                 =  $this->input->ip_address();
        $this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/employee_master";
        $this->module_title       = "Employee Master";
        $this->module_url_slug    = "employee_master";
        $this->module_view_folder = "employee_master/";    
        $this->load->library('upload');
        
        $emp_data =$this->master_model->getRecords("nabcons_employee_master",array('id'=>$this->user_id));
        $emp_designation = $emp_data[0]['designation'];
        // if($emp_designation == NULL)
        // {
        //     redirect(base_url().$this->config->item('admin_panel_slug').'/admin/dashboard');
        // }
        
	}
	
  	/***********************for Banner****************************/
	public function index()
	{ 
		
        $this->db->order_by('id','desc');
        $this->db->where('is_delete','no');
        $arr_data = $this->master_model->getRecords('nabcons_employee_master');
        $this->arr_view_data['listing_page']    = 'yes';
		$this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['page_title']      = $this->module_title." List";
		$this->arr_view_data['module_title']    = $this->module_title;
		$this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."index";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
	}

	public function validate_password($str)
	{

		/*Minimum eight and maximum 10 characters, at least one uppercase letter, one lowercase letter, one number and one special character:*/
		 
		if ( ! preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$#!%*?&])[A-Za-z\d@$#!%*?&]{8,}$/',$str))
  	
		{
 			$this->form_validation->set_message('validate_password', "Password must contain minimum 8 , at least one uppercase letter, one lowercase letter, one number and one special character");
 			return FALSE;
		}
		else
		{
 			return TRUE;
		}
	}

	public function add()
	{  
		$aData = array();
		

		if(isset($_POST['submit']))
		{
			$this->form_validation->set_rules('full_name','Full Name','required' );
			$this->form_validation->set_rules('username','Username','required|is_unique[employee_master.username]', array(
	                'required'      => 'You have not provided %s.',
	                'is_unique'     => 'This %s already exists.'));
			$this->form_validation->set_rules('email','Email','required|valid_email|is_unique[employee_master.email]', array(
	                'required'      => 'You have not provided %s.',
	                'is_unique'     => 'This %s already exists.'));
			$this->form_validation->set_rules('password','Password','required|trim|min_length[8]|max_length[14]|callback_validate_password[password]');
			$this->form_validation->set_rules('cpassword','Confirm Password','required|matches[password]');
			  $this->form_validation->set_message('min_length', '%s should be 8 characters in length.');
			  $this->form_validation->set_message('max_length', '%s should be 10 characters in length.');
			
			$this->form_validation->set_rules('user_role','User Role','required'); 
			$this->form_validation->set_rules('phone','Phone','required|numeric|min_length[7]|max_length[12]');
			$this->form_validation->set_rules('emp_id','Employee Id','required|is_unique[employee_master.emp_id]');
			 
			if ($this->form_validation->run() == TRUE)
            { 
				

				$full_name = $this->input->post('full_name');
				$username  = $this->input->post('username');
				$password  = $this->input->post('password');
				$email     = $this->input->post('email');
				$phone     = $this->input->post('phone');
				$user_role = $this->input->post('user_role');
				$emp_id = $this->input->post('emp_id');
				$permission_mst['is_view']      = !empty($this->input->post('is_view')) ? implode(',', $this->input->post('is_view')) : null;

               //$permission_mst['is_publish']       = !empty($this->input->post('is_publish')) ? implode(',', $this->input->post('is_publish')) : null;

				
				$insert_array = array(
							'emp_id' 	=>$emp_id,
							'full_name' =>$full_name,
							'username'  =>$username,
							//'password'  =>sha1($password),
							'password'  =>password_hash($password, PASSWORD_BCRYPT),
							'email'     =>$email,
							'phone'     =>$phone,
							'permission'=> $permission_mst['is_view'], 	
							'user_role' =>$user_role,
							'added_by'	=> $this->user_id   
						);
				 
				$arr_regionArea = array();
				if($inserted_id = $this->master_model->insertRecord('employee_master',$insert_array))
				{ 

                        $permission_mst['added_by']   = $this->user_id;

                        $permission_mst['user_id']    = $inserted_id;

                        $result                       = 
                        $this->master_model->insertRecord('permission_mst', $permission_mst);
                        $URL = base_url().'webmanager/login';
                        if($result)
                        {
                        		$message_email_type = "Hello ".$full_name.", <br><br/>";

	          			$message_email_type.= "You are added as user in  ".
	          			$this->config->item('project_name').". <br/>Please check your login details as below.";

	          			$message_email_type.= " <br/><br/><br/>";
	          			$message_email_type .= "<strong>Username</strong> : " . $username . "<br/>";
	          			$message_email_type .= "<strong>Password</strong> : " . $password. "<br/>";
	          		 
	          			$message_email_type.= "<br/><a href='". $URL."' target='_blank' >Click here </a> to login.<br/><br/><br/><br/>";

	          			$message_email_type.= " Regards, <br/>";

	          			$message_email_type.= $this->config->item('project_name')." Team";



	          			$info_arr = array('from'=>$this->config->item('from_email'),

	          				'to'=>$email,

	          				'subject'=> $this->config->item('project_name').' Added as User in Admin Panel',

	          				'message'=>$message_email_type); 

	          			$this->emailsending->sendmail($info_arr);
                        }




					$this->session->set_flashdata('success_message', 'Employee Details Added Successfully.');
					redirect($this->module_url_path);
				}
				else
				{
					 $this->session->set_flashdata('error_message'," Something Went Wrong While Adding The ".ucfirst($this->module_title).".");
					redirect($this->module_url_path);
				}
			}
		}
				$this->db->order_by('order_by','asc');
				$this->db->order_by('id','ASC');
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

			$password  = $this->input->post('password');
			$this->form_validation->set_rules('full_name','Full Name','required' );
			
			$this->form_validation->set_rules('email', 'Email id', 'required|valid_email|trim');

            $this->form_validation->set_message('valid_email', 'Please provide valid %s');


            if($password!='')
			{
				$this->form_validation->set_rules('password','Password','trim|min_length[8]|max_length[14]|callback_validate_password[password]');
				$this->form_validation->set_rules('cpassword','Confirm Password','matches[password]');
			}


			  $this->form_validation->set_message('min_length', '%s should be 8 characters in length.');
			  $this->form_validation->set_message('max_length', '%s should be 14 characters in length.');
			 
			
			$this->form_validation->set_rules('user_role','User Role','required'); 
			$this->form_validation->set_rules('phone','Phone','required|numeric|min_length[7]|max_length[14]');
			 


           		$this->db->where('emp_id',$this->input->post('emp_id'));
           		$this->db->where('id !=',$id);
           		$res123 = $this->master_model->getRecords('employee_master');
           		// echo $this->db->last_query(); die();
           		if(!empty($res123))
           		{
           			 $this->session->set_flashdata('error_message','Employee ID already exists.');
                     redirect($this->module_url_path.'/edit/'.$id);
           		}
          
 

			
			if ($this->form_validation->run() == TRUE)
            {  
				$emp_id = $this->input->post('emp_id');
				$full_name = $this->input->post('full_name');
				//$username  = $this->input->post('username');
				
				$email     = $this->input->post('email');
				$phone     = $this->input->post('phone');
			 
				$permission_mst['is_view']      = !empty($this->input->post('is_view')) ? implode(',', $this->input->post('is_view')) : null;

                //$permission_mst['is_publish']       = !empty($this->input->post('is_publish')) ? implode(',', $this->input->post('is_publish')) : null;	 
				if($password)
				{
					$update_array = array(
									'emp_id' 	=>$emp_id,
									'full_name'=>$full_name,
									'permission'=> $permission_mst['is_view'], 	
									//'username'=>$username,
									//'password'=>sha1($password),
									'password'  =>password_hash($password, PASSWORD_BCRYPT),
									'email'=>$email,
									'phone'=>$phone
									);
				}
				else
				{
					$update_array = array(
										'emp_id' 	=>$emp_id,
										'full_name'=>$full_name,
										'permission'=> $permission_mst['is_view'], 	
										//'username'=>$username,
										'email'=>$email,
										'phone'=>$phone
										);
				}
				
				if($this->master_model->updateRecord('employee_master',$update_array,array('id'=>$id)))
				{


                        $permission_mst['updated_by']   = $this->user_id;


                        $this->master_model->updateRecord('permission_mst',$permission_mst,array('user_id' => $id));

					
					 $this->session->set_flashdata('success_message',"Employee Details Updated Successfully.");
				}
				else
				{
					 $this->session->set_flashdata('error_message'," Something Went Wrong While Updating The ".ucfirst($this->module_title).".");
				}
				  redirect($this->module_url_path);
			}
		}
		$user_info = $this->master_model->getRecords('employee_master',array('id'=>$id)); 
		//$this->db->where('user_id',$id);
		//$user_permission = $this->master_model->getRecords('permission_mst');
		
		$this->db->order_by('order_by','ASC');
		$this->db->order_by('id','ASC');
		$this->db->where('is_active','yes');
	 	$module_list = $this->master_model->getRecords('nabcons_module_master');
 	  	  
 		
 		 
 		//$this->arr_view_data['user_permission']  = $user_permission;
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
            $arr_data = $this->master_model->getRecords('employee_master');
            if(empty($arr_data))
            {
                $this->session->set_flashdata('error_message','Invalid Selection Of Record');
                redirect($this->module_url_path);
            }   

            $arr_update =  array();

            if($type == 'Active')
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
            
            if($this->master_model->updateRecord('employee_master',$arr_update,array('id' => $id)))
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

	// public function user_directory($office_id)
 //    {
        
 //        $offcname = $this->master_model->getRecords('office_master',array('id'=>$office_id));
        
 //    	$fields = "employee_master.*,office_master.title as office_name";
 //    	$this->db->order_by('id','desc');
	// 	$this->db->join('office_master','office_master.id = employee_master.office','left');
	// 	$record = $this->master_model->getRecords('employee_master',array('employee_master.office'=>$office_id,'is_delete'=>'no','user_status'=>'Active'),$fields);  

	// 	$office_title = ($record)?$record[0]['office_name']:"";	
				 
 //        $this->arr_view_data['page_title']      = "Search User Directory";
 //        $this->arr_view_data['module_title']    = "User Directory";
 //        $this->arr_view_data['module_url_path'] = $this->module_url_path.'/user_directory/'.$office_id;
 //        $this->arr_view_data['record']          = $record;
	// 	$this->arr_view_data['office_title']          = $offcname[0]['title'];	
 //        $this->arr_view_data['middle_content']  = $this->module_view_folder."user_directory";
 //        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
 //    }

    public function user_directory($office_id='',$type='')
    {
        if($type == '')
        {
            //$offcname = $this->master_model->getRecords('office_master');
            //$office_title = ($offcname)?$offcname[0]['title']:"";   
            $office_title='';
            
            $fields = "employee_master.*,office_master.title as office_name";
            $this->db->order_by('id','desc');
            $this->db->join('office_master','office_master.id = employee_master.office','left');
            $record = $this->master_model->getRecords('employee_master',array('is_delete'=>'no','user_status'=>'Active'),$fields);  
    
            
        }
        else if($type == 'office')
        {
            $offcname = $this->master_model->getRecords('office_master',array('id'=>$office_id));
            
            $office_title = ($offcname)?$offcname[0]['title']:"";   
            $fields = "employee_master.*,office_master.title as office_name";
            $this->db->order_by('id','desc');
            $this->db->join('office_master','office_master.id = employee_master.office','left');
            $record = $this->master_model->getRecords('employee_master',array('employee_master.office'=>$office_id,'is_delete'=>'no','user_status'=>'Active'),$fields);  
    
            
        }
        else if($type=='corporate')
        {
            $corpooffice_list = $this->master_model->getRecords('dept_master',array('is_deleted' => 0,'id'=>$office_id));
            $office_title = ($corpooffice_list)?$corpooffice_list[0]['title']:"";   
            $fields = "employee_master.*,dept_master.title as office_name";
            $this->db->order_by('id','desc');
            $this->db->join('dept_master','dept_master.title = employee_master.department','left');
            $record = $this->master_model->getRecords('employee_master',array('employee_master.department'=>$office_title,'is_delete'=>'no','user_status'=>'Active'),$fields);  
            
        }
        $this->arr_view_data['page_title']      = "Search Employee";
        $this->arr_view_data['module_title']    = "Search Employee";
        $this->arr_view_data['module_url_path'] = $this->module_url_path.'/user_directory/'.$office_id;
        $this->arr_view_data['record']          = $record;
        $this->arr_view_data['office_title']          = $office_title;  
        $this->arr_view_data['middle_content']  = $this->module_view_folder."user_directory";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    }
    
    
    
    public function corporate_office($corpooffice_id)
    {
        $corpooffice_list = $this->master_model->getRecords('dept_master',array('is_deleted' => 0,'id'=>$corpooffice_id));
        $corpoffname = $corpooffice_list[0]['title'];
    	$fields = "employee_master.*,dept_master.title as corpoffice_name";
    	$this->db->order_by('id','desc');
		$this->db->join('office_master','office_master.id = employee_master.office','left');
		$this->db->join('dept_master','dept_master.title = employee_master.department','left');
		$record = $this->master_model->getRecords('employee_master',array('employee_master.department'=>$corpoffname,'is_delete'=>'no','user_status'=>'Active'),$fields);
		
		
		$corpooffice_title = ($record)?$record[0]['corpoffice_name']:"";	
				 
        $this->arr_view_data['page_title']      = "Search Corporate Office";
        $this->arr_view_data['module_title']    = "Corporate Office";
        $this->arr_view_data['module_url_path'] = $this->module_url_path.'/corporate_office/'.$corpooffice_id;
        $this->arr_view_data['record']          = $record;
		$this->arr_view_data['office_title']          = $corpoffname;	
        $this->arr_view_data['middle_content']  = $this->module_view_folder."corporate_office";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    }
     
    
    public function getofficeanverticaldata()
    {
        
        $officeselected = $this->input->post('officeselected');
        $varticalselected = $this->input->post('varticalselected');
        
        
        if($varticalselected!='' && $officeselected!='')
        {
            $corpooffice_list = $this->master_model->getRecords('dept_master',array('is_deleted' => 0,'id'=>$varticalselected));
        $corpoffname = $corpooffice_list[0]['title'];
            $offcname = $this->master_model->getRecords('office_master',array('id'=>$officeselected));
        	$fields = "employee_master.*,office_master.title as office_name";
        	$this->db->order_by('id','desc');
    		$this->db->join('office_master','office_master.id = employee_master.office','left');
    		$record = $this->master_model->getRecords('employee_master',array('employee_master.office'=>$officeselected,'employee_master.department'=>$corpoffname,'is_delete'=>'no','user_status'=>'Active'),$fields);  
        }
        elseif($varticalselected=='' && $officeselected!='')
        {
            $offcname = $this->master_model->getRecords('office_master',array('id'=>$officeselected));
        	$fields = "employee_master.*,office_master.title as office_name";
        	$this->db->order_by('id','desc');
    		$this->db->join('office_master','office_master.id = employee_master.office','left');
    		$record = $this->master_model->getRecords('employee_master',array('employee_master.office'=>$officeselected,'is_delete'=>'no','user_status'=>'Active'),$fields);  
            
        }
        elseif($varticalselected!='' && $officeselected=='')
        {
            $corpooffice_list = $this->master_model->getRecords('dept_master',array('is_deleted' => 0,'id'=>$varticalselected));
            $corpoffname = $corpooffice_list[0]['title'];
            //$offcname = $this->master_model->getRecords('office_master',array('id'=>$officeselected));
        	$fields = "employee_master.*,office_master.title as office_name";
        	$this->db->order_by('id','desc');
    		$this->db->join('office_master','office_master.id = employee_master.office','left');
    		$record = $this->master_model->getRecords('employee_master',array('employee_master.department'=>$corpoffname,'is_delete'=>'no','user_status'=>'Active'),$fields);  
            
        }
        elseif($varticalselected=='' && $officeselected=='')
        {
            
    		$record =array();  
            
        }
       

		$office_title = ($record)?$record[0]['office_name']:"";	
        $data['record']          = $record;
        $this->load->view('admin/employee_master/ajax_user_directory',$data);
    }
	
}