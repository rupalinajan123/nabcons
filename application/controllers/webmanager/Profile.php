<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {

 	  
	public function __construct() 
	{
		parent::__construct();
	    $this->arr_view_data = array();
	    $this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/profile";
        $this->module_title       = "Profile";
        $this->module_url_slug    = "profile";
        $this->module_view_folder = "profile/";  
		$this->user_id            =  $this->session->userdata('nabcons_id');
        $this->name               =  $this->session->userdata('nabcons_username');
        $this->ip                 =  $this->input->ip_address();
        if($this->session->userdata('nabcons_id')=="") 
		{ 
			redirect(base_url().'webmanager/login'); 
		}
		
	} 
 
	
    function handle_upload_image($type,$secondval)
    {   
            $except = array('png','jpg','jpeg','PNG','JPEG');
              //  echo "here"; die();
            if($secondval=="add")
            {
                if (isset($_FILES[$type]) && !empty($_FILES[$type]['name']))
                {
                    

                    if (!preg_match('/\.('.implode('|', $except).')$/', $_FILES[$type]['name']))
                    {
                      $this->form_validation->set_message('handle_upload','Please Upload PNG/JPG/JPEG File.');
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
                if (isset($_FILES[$type]) && !empty($_FILES[$type]['name']))
                {
                    
                     

                        if (!preg_match('/\.('.implode('|', $except).')$/', $_FILES[$type]['name']))
                        {
                          $this->form_validation->set_message('handle_upload','Please Upload PNG/JPG/JPEG File.');
                         return false;  
                        }
                        
                    
                } 
                 
            }
    }

	public function index()
	{		
		$error = false;
		$upload_errors = array();
		
		$id = $this->session->userdata('nabcons_id');
		$fields = "employee_master.*,office_master.title as office_name";
		$this->db->join('office_master','office_master.id = employee_master.office','left');
		$record = $this->master_model->getRecord('employee_master',array('employee_master.id'=>$id),$fields); 
		 
			$this->form_validation->set_rules('emp_id','Employee Id','required' ); 
			$this->form_validation->set_rules('email', 'Email id', 'required|valid_email|trim');
			$this->form_validation->set_rules('designation', 'Designation', 'required|trim');
			$this->form_validation->set_rules('phone', 'Mobile Number', 'required|trim');
			$this->form_validation->set_rules('office', 'Office', 'required|trim');
			$this->form_validation->set_rules('department', 'Department', 'required|trim');
			$this->form_validation->set_rules('section', 'Section', 'required|trim');
			$this->form_validation->set_rules('location', 'Location', 'required|trim'); 	
			if(!empty($user_info) && $user_info['photo']!='' 
                && !empty($_FILES['photo']))
            {

                $this->form_validation->set_rules('photo','photo','callback_handle_upload_image[photo,edit]');

            }
            else
            {

            /*    $this->form_validation->set_rules('photo','photo','callback_handle_upload_image[photo,add]');*/
            }		        
			 
			
			if ($this->form_validation->run() == TRUE)
            { 
				$post = $this->input->post();
				
				$files = $_FILES;
				$photo = NULL; 	
				if ($files && $files['photo']['name']) {// if file exists 				 
					$config['file_name']     = $this->name . time();
					$config['upload_path']      = './assets/uploads/admin/user_image/';
					  $config['allowed_types'] = '*'; 
				 
					//$config['max_size']         = '5000';							 
					$photo_upload_res  = $this->master_model->upload_file('photo', $files, $config);
						 
					if (isset($photo_upload_res[0]) && !empty($photo_upload_res[0])) {
						$photo = $photo_upload_res[0][0];  
					} else {
						$error = true;
						$upload_errors['photo'] = $photo_upload_res[1]; 
					} 
				}else{
					if($record && $record['photo'] != NULL){
						$photo = $record['photo'];
					}else{
					//	$error = true;
						//$upload_errors['photo']  = "Please upload the photo"; 
					}
					
				}
				 
				if($error == false){
					$data_arr = array('emp_id' 		=> $record['emp_id'],
									'email' 		=> $record['email'],
									'full_name' 	=> $post['full_name'],
									'photo' 		=> $photo,
									'designation'	=> $post['designation'],
									'email_alt'		=> $post['email_alt'],
									'telephone' 	=> $post['telephone'],
									'intercom_no' 	=> $post['intercom_no'],
									'phone' 		=> $post['phone'],
									'mobile_alt' 	=> $post['mobile_alt'],
									'office' 		=> $post['office'],
									'department' 	=> $post['department'],
									'section' 		=> $post['section'],
									'location'		=> $post['location'],
									'updated_date' 	=> date('Y-m-d H:i:s'),
									'updated_by'	=> $this->user_id
									);
								
											  
				// print_r($data_arr);
					$update = $this->master_model->updateRecord('employee_master',$data_arr,array('id'=>$id));
					if($update)
					{
						$logs_data = array('logs_title' => 'Update '.$this->module_title,
                                            'logs_description' => serialize($data_arr),
                                            'logs_previous_data' => NULL,
                                            'logs_emp_id' =>$this->user_id,
                                            'ip_address' => $this->ip,
                                            'log_type' => "Update",
                                            'log_created_on' =>  date('Y-m-d H:i:s') 
                                    );

                         $this->master_model->insertRecord("logs_master",$logs_data);
									
						 $this->session->set_flashdata('success_message',$this->module_title." Updated Successfully.");
						 $fields = "employee_master.*,office_master.title as office_name";
						 $this->db->join('office_master','office_master.id = employee_master.office','left');
						 $record = $this->master_model->getRecord('employee_master',array('employee_master.id'=>$id),$fields); 
						 $this->session->set_flashdata('success_message'," Profile Updated Successfully. ");

						 //redirect(base_url().'webmanager/admin/dashboard'); 
						redirect(base_url().'webmanager/profile'); 
					}
					else
					{
						 $this->session->set_flashdata('error_message'," Something Went Wrong While Updating The ".ucfirst($this->module_title).".");
					}
				}
				   
			} 
 			

 					   $this->db->where('title!="Corporate Office"');
		$office_list = $this->master_model->getRecords('office_master',array('is_deleted' => 0));


			   $this->db->where('title="Corporate Office"');
		$office_list_co = $this->master_model->getRecords('office_master',array('is_deleted' => 0));
		$corpo_office_data  = $this->master_model->getRecords('nabcons_dept_master'); 

		$this->db->order_by('title','desc');
		$arr_designation = $this->master_model->getRecords('designation_master');
		
		$this->db->order_by('title','desc');
        $corpooffice_list = $this->master_model->getRecords('dept_master',array('is_deleted' => 0));		 	
							 
		/*print_r($arr_designation);*/
		$this->arr_view_data['record']             = $record; 
		$this->arr_view_data['office_list_co']     = $office_list_co; 
		$this->arr_view_data['corpo_office_data']  = $corpo_office_data; 
		$this->arr_view_data['upload_errors']      = $upload_errors;  
		$this->arr_view_data['office_list']        = $office_list;  
		$this->arr_view_data['corpooffice_list']        = $corpooffice_list;  
		$this->arr_view_data['arr_designation']    = $arr_designation;  
		$this->arr_view_data['page_title']         = "Profile";
		$this->arr_view_data['module_title']       = "User Profile";
		$this->arr_view_data['module_url_path']    = $this->module_url_path;
		$this->arr_view_data['middle_content']     = $this->module_view_folder."index";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
		
	}
	
	public function getcorporateoffice()
	{
	    
	    $arr_data = array();
		$officeid=$this->input->post('office');
		
        $str='';
	
                $corpo_office_data  = $this->master_model->getRecords('nabcons_dept_master'); 


    		    $str = '';
    		    $str .= '<label for="department">Department/Verticals<font color="red"></font></label> ';
    			$str .= '<select id="department" class="form-control" name="department">';
    			$str .= '<option value="">Select Department</option>';
    			
    			foreach($corpo_office_data as $key=>$corpo_office_row)
                  {
                    $str .='<option value="'.$corpo_office_row["title"].'">'.$corpo_office_row["title"].'</option>';
                  }
              
                $str .='</select>';
        
		echo $str;
	}
	

	
	public function changepass()
	{
		$this->arr_view_data['msg'] = '';

		if(isset($_POST['submit']))
		{
			$this->form_validation->set_rules('oldusername', 'Old Username', 'required');
			$this->form_validation->set_rules('newpassword', 'New Password', 'required|callback_validate_password');
			$this->form_validation->set_rules('conpassword', 'Confirm Password', 'required|matches[newpassword]');

			if($this->form_validation->run() == TRUE){
				$aPost = $this->input->post();
				$aWhere = array('id'=>$this->session->userdata('nabcons_id'));  //,'password'=>sha1($aPost['oldusername'])
				$aUser = $this->master_model->getRecords('employee_master',$aWhere);

				if(!empty($aUser[0])){
				    $stored_password_hash = $aUser[0]['password'];
				    if(password_verify($aPost['oldusername'], $stored_password_hash)) {
				    
						$this->master_model->updateRecord('employee_master',array('password'=>password_hash($aPost['newpassword'], PASSWORD_BCRYPT)),array('id'=>$this->session->userdata('nabcons_id')));
						$this->session->set_flashdata('success_message','Password changed.');
						redirect(base_url('webmanager/profile/changepass'));
					
				}else{
					$this->arr_view_data['msg'] = 'Old Password not match.';
				}	
					
				}else{
					$this->arr_view_data['msg'] = 'User not found.';
				}
			}
		}

		$this->arr_view_data['page_title'] = "Change Password";
		$this->arr_view_data['module_title'] = "Change Password";
		$this->arr_view_data['module_url_path'] = $this->module_url_path;
		$this->arr_view_data['middle_content'] = $this->module_view_folder."changepass";
		$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
	}

	public function validate_password($str)
    {

    	 if (!preg_match("/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}$/", $str))
        {
            $this->form_validation->set_message('validate_password', "Password must contain at least one upper case, one lower case, one special character, one number, and at least 8 or more characters in lenght" );
            return FALSE;
        }
        else{
            return TRUE;
        }
	}	
}