<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class NEFS_Project extends CI_Controller {
	 
	function __construct() {

        parent::__construct(); 
 		
 		if($this->session->userdata('nabcons_id')=="") 
		{ 
			redirect(base_url().'webmanager/login'); 
		}
		
		// Check User Permission
		hasModuleAccess(19);//set same module id as in module_master table


  		$this->arr_view_data      = [];
		$this->user_id            =  $this->session->userdata('nabcons_id');
		$this->name               =  $this->session->userdata('nabcons_username');
		$this->ip                 =  $this->input->ip_address();
		$this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/NEFS_Project";
		$this->module_title       = "Project";
		$this->module_url_slug    = "NEFS_Project";
		$this->module_view_folder = "NEFS_Project/";     
		$this->filePath = '';

		$this->load->library('form_validation'); 
	}

	public function index()
	{
        /*$this->db->order_By('id','DESC');
		$project_info = $this->master_model->getRecords("nabcons_projects");
        $this->arr_view_data['page_title']      = $this->module_title." List";
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['project_info']       = $project_info;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."index";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);*/
        
        $this->db->where('vertical_head ="'.$this->session->userdata('nabcons_emp_id').'" 
        or (vertical_maker LIKE "%'.$this->session->userdata('nabcons_emp_id').',%" 
        or vertical_maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').',%" 
        or vertical_maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').'%" 
        or vertical_maker="'.$this->session->userdata('nabcons_emp_id').'") ');
        
        $corpo_dept_data  = $this->master_model->getRecords('nabcons_dept_master'); 
        
        //echo '>>'.$this->db->last_query();exit;
        
        $assign_idepartments = array();
		if(!empty($corpo_dept_data)){
			$assign_idepartments = array_column($corpo_dept_data, 'title'); 
		}
		
		//print_r($assign_idepartments);exit;
		
		
    	$dept_info = $this->master_model->getRecords("nabcons_employee_master",array('id'=>$this->session->userdata('nabcons_id')));
    	$current_dept = $dept_info[0]['department'];
    	
    	//echo $current_dept;exit;
        
        if($this->session->userdata('nabcons_user_role')=='Admin')
        {
            $this->db->order_by('nabcons_projects.id','desc');
            $this->db->join("nabcons_employee_master", 'nabcons_projects.created_by=nabcons_employee_master.id');
            $project_info = $this->master_model->getRecords('nabcons_projects','',array('nabcons_projects.*', 'nabcons_projects.department as dept'));
            
            //$this->db->order_By('id','DESC');
    		//$project_info = $this->master_model->getRecords("nabcons_projects");
            $this->arr_view_data['page_title']      = $this->module_title." List";
            $this->arr_view_data['module_title']    = $this->module_title;
            $this->arr_view_data['module_url_path'] = $this->module_url_path;
            $this->arr_view_data['project_info']       = $project_info;
            $this->arr_view_data['assign_idepartments']       = $assign_idepartments;
            $this->arr_view_data['current_dept']       = $current_dept;
            $this->arr_view_data['middle_content']  = $this->module_view_folder."index";
            $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
        }
        else
        {
            $this->db->order_by('nabcons_projects.id','desc');
            $this->db->join("nabcons_employee_master", 'nabcons_projects.created_by=nabcons_employee_master.id');
            $project_info = $this->master_model->getRecords('nabcons_projects','',array('nabcons_projects.*', 'nabcons_projects.department as dept'));
            
            //$this->db->order_By('id','DESC');
    		//$project_info = $this->master_model->getRecords("nabcons_projects");
            $this->arr_view_data['page_title']      = $this->module_title." List";
            $this->arr_view_data['module_title']    = $this->module_title;
            $this->arr_view_data['module_url_path'] = $this->module_url_path;
            $this->arr_view_data['project_info']       = $project_info;
            $this->arr_view_data['assign_idepartments']       = $assign_idepartments;
            $this->arr_view_data['current_dept']       = $current_dept;
            $this->arr_view_data['middle_content']  = $this->module_view_folder."index";
            $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
        }
       
	}

	public function add()
    {
        if($this->input->post('submit'))
        { 
            $this->form_validation->set_rules('name', 'Project Name', 'required');
            $this->form_validation->set_rules('type', 'Project Type', 'required');
            /*if($this->input->post() && $this->input->post('type')=='short')
            {
                $this->form_validation->set_rules('short_duration', 'Nature of Project', 'required');
            }
            if($this->input->post() && $this->input->post('type')=='long')
            {
                $this->form_validation->set_rules('long_duration', 'Nature of Project', 'required');
            }
            
            if($this->input->post() && $this->input->post('short_duration')=='O')
            {
                $this->form_validation->set_rules('other_short_duration', 'Other Short Duration', 'required');
            }
            if($this->input->post() &&  $this->input->post('long_duration')=='OTH')
            {
                $this->form_validation->set_rules('other_long_duration', 'Other Long Duration', 'required');
            }*/
            
            
         
            if($this->form_validation->run() == TRUE)
            {
               $name = $this->input->post('name');
               $type = $this->input->post('type');
               $short_duration = $this->input->post('short_duration');
               $long_duration = $this->input->post('long_duration');
               $other_short_duration = $this->input->post('other_short_duration');
               $other_long_duration = $this->input->post('other_long_duration');

               $duration_details = $other_duration_details = '';
               if($type == 'short')
               {
               		$duration_details = $short_duration;
               }
               if($type == 'long')
               {
               		$duration_details = $long_duration;
               }
               if(!empty($other_short_duration))
               {
               		$other_duration_details = $other_short_duration;
               }
               if(!empty($other_long_duration))
               {
               		$other_duration_details = $other_long_duration;
               }
               
               $dept_info = $this->master_model->getRecords("nabcons_employee_master",array('id'=>$this->session->userdata('nabcons_id')));
    	        $current_dept = $dept_info[0]['department'];

                $arr_insert = array(
                    'name'    => $name,
                    'type' => $type,
                    'duration_details' => $duration_details,
                    'other_duration_details' => $other_duration_details,
                    'department'=>$current_dept,
                    'status' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'created_by' => $this->user_id,
                );

                $project = $this->master_model->insertRecord('nabcons_projects',$arr_insert);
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
            $this->db->where('nabcons_projects.id',$id);
            $this->db->join("nabcons_employee_master", 'nabcons_projects.created_by=nabcons_employee_master.id');
            $arr_data = $this->master_model->getRecords('nabcons_projects','',array('nabcons_projects.*', 'nabcons_projects.department as dept'));
            //$arr_data = $this->master_model->getRecords('nabcons_projects');
            
            if(count($arr_data)==0) redirect($this->module_url_path); 
            
            $this->db->where('vertical_head ="'.$this->session->userdata('nabcons_emp_id').'" 
            or (vertical_maker LIKE "%'.$this->session->userdata('nabcons_emp_id').',%" 
            or vertical_maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').',%" 
            or vertical_maker LIKE "%,'.$this->session->userdata('nabcons_emp_id').'%" 
            or vertical_maker="'.$this->session->userdata('nabcons_emp_id').'") ');
            
            $corpo_dept_data  = $this->master_model->getRecords('nabcons_dept_master'); 
            
            //echo '>>'.$this->db->last_query();exit;
            
            $assign_idepartments = array();
    		if(!empty($corpo_dept_data)){
    			$assign_idepartments = array_column($corpo_dept_data, 'title'); 
    		}
    		
    		$dept_info = $this->master_model->getRecords("nabcons_employee_master",array('id'=>$this->session->userdata('nabcons_id')));
        	$current_dept = $dept_info[0]['department'];
    		
    		if($arr_data[0]['created_by']==$this->session->userdata('nabcons_id') //or $this->session->userdata('nabcons_user_role')=='Admin'
            or (in_array($arr_data[0]['dept'],$assign_idepartments) and $arr_data[0]['final_submit']=="1") or 
            ($arr_data[0]['dept']==$current_dept and $arr_data[0]['vertical_status']=="Approve") )
            {
            }
            else
            {
                $this->session->set_flashdata('error_message','Invalid Selection Of Record');
                redirect($this->module_url_path);
            }
            
            
            
            if($this->input->post('submit'))
            {  
                $this->form_validation->set_rules('name', 'Project Name', 'required');
            	$this->form_validation->set_rules('type', 'Project Tyoe', 'required');
             
                if($this->form_validation->run() == TRUE)
                {
                   $name = $this->input->post('name');
	               $type = $this->input->post('type');
	               $short_duration = $this->input->post('short_duration');
	               $long_duration = $this->input->post('long_duration');
	               $other_short_duration = $this->input->post('other_short_duration');
	               $other_long_duration = $this->input->post('other_long_duration');

	               $duration_details = $other_duration_details = '';
	               if($type == 'short')
	               {
	               		$duration_details = $short_duration;
	               }
	               if($type == 'long')
	               {
	               		$duration_details = $long_duration;
	               }
	               if(!empty($other_short_duration))
	               {
	               		$other_duration_details = $other_short_duration;
	               }
	               if(!empty($other_long_duration))
	               {
	               		$other_duration_details = $other_long_duration;
	               }

	                $arr_update = array(
	                    'name'    => $name,
	                    'type' => $type,
	                    'duration_details' => $duration_details,
	                    'other_duration_details' => $other_duration_details,
	                    'status' => 1,
	                    //'created_at' => date('Y-m-d H:i:s'),
	                    //'created_by' => $this->user_id,
	                );

                    $arr_where     = array(
                                        "id" => $id
                                       );
                   $this->master_model->updateRecord('nabcons_projects',$arr_update,$arr_where);
                     
                    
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
        

        $this->arr_view_data['assign_idepartments']       = $assign_idepartments; 
        $this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['page_title']      = "Edit ".$this->module_title;
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."add";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    }

    public function change_status($project_id, $stat)
    {
        
        if(is_numeric($project_id) && ($stat == '1' || $stat == '0') )
        {   
            $this->db->where('id',$project_id);
            $arr_data = $this->master_model->getRecords('nabcons_projects');
            if(empty($arr_data))
            {
                $this->session->set_flashdata('error_message','Invalid selection of record');
                redirect($this->module_url_path);
            }   

            $arr_update =  array();

            if($stat == '1')
            {
                $arr_update['status'] = "0";
                $logs_title        = "In-active";
                $logs_description  = $this->module_title.' deactivated by '.$this->name;
                $log_type          = "Inactive";
            }
            else
            {
                $arr_update['status'] = "1";
                $logs_title        = "Active";
                $logs_description  = $this->module_title.' activated by '.$this->name;
                $log_type          = "Active";
            }
            
            if($this->master_model->updateRecord('nabcons_projects',$arr_update,array('id' => $project_id)))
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
        redirect($this->module_url_path);   
    }

    public function add_project_staff_loading_chart($project_id)
    {
        if($this->input->post('submit'))
        { 
            $this->form_validation->set_rules('total_days_home', 'Total Days Home', 'required');
            $this->form_validation->set_rules('total_days_field', 'Total Days Field', 'required');
            $this->form_validation->set_rules('renumeration', 'Renumeration', 'required');
         
            if($this->form_validation->run() == TRUE)
            {
                // echo "<pre>";
                // print_r($_POST);die;
               $project_id = $this->input->post('project_id');
               $total_days_home = $this->input->post('total_days_home');
               $total_days_field = $this->input->post('total_days_field');
               $renumeration = $this->input->post('renumeration');
               $remarks = $this->input->post('remarks');

                $arr_insert = array(
                    'total_days_home'    => $total_days_home,
                    'total_days_field' => $total_days_field,
                    'renumeration' => $renumeration,
                    'remarks' => $remarks,
                    'project_id' => $project_id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'created_by' => $this->user_id,
                );

                $staff_loading_chart_id = $this->master_model->insertRecord('nabcons_project_staff_loading_chart',$arr_insert);
                // $inserted_id = mysqli_insert_id($this->db->conn_id);
                $inserted_id =  $this->db->insert_id();
                
                if($inserted_id > 0)
                { 
                    $typeArr = array_filter($_POST['type']);
                    $nameArr = array_filter($_POST['name']);
                    $positionArr = array_filter($_POST['position']);
                    $workTypeArr = array_filter($_POST['work_type']);
                    $fromDateArr = array_filter($_POST['from_date']);
                    $toDateArr = array_filter($_POST['to_date']);
                    $daysHomeArr = $_POST['days_home'];
                    $daysFieldArr = $_POST['days_field'];

                    if(!empty($typeArr))
                    {
                        foreach ($typeArr as $key => $value) {
                            $inserted_multiple_data = array(
                                'project_staff_loading_chart_id' => $inserted_id,
                                'type' => $typeArr[$key],
                                'name' => $nameArr[$key],
                                'position' => $positionArr[$key],
                                'work_type' => $workTypeArr[$key],
                                'from_date' => $fromDateArr[$key],
                                'to_date' => $toDateArr[$key],
                                'days_home' => $daysHomeArr[$key],
                                'days_field' => $daysFieldArr[$key],
                            );
                            $staff_loading_chart_details_id = $this->master_model->insertRecord("nabcons_project_staff_loading_chart_details",$inserted_multiple_data);
                        }
                    }

                    $logs_data = array(
                        'logs_title' => 'Add'.$this->module_title,
                        'logs_description' => serialize($arr_insert),
                        'logs_emp_id' =>$this->user_id,  
                        'ip_address' => $this->ip,
                        'log_type' => "Add",
                        'log_created_on' => date('Y-m-d H:i:s')
                    );

                    $this->master_model->insertRecord("logs_master",$logs_data);

                    $this->session->set_flashdata('success_message',' Details Added Successfully');

                    redirect('webmanager/NEFS_Project/');
                }

               
            }   
        }
  
        $this->arr_view_data['project_id']      = $project_id;
        $this->arr_view_data['page_title']      = " Add ".$this->module_title;
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."add_project_staff_loading_chart";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    }

    public function add_reimbursable_cost($project_id)
    {
        if($this->input->post('submit'))
        { 
            $this->form_validation->set_rules('total_days_home', 'Total Days Home', 'required');
            $this->form_validation->set_rules('total_days_field', 'Total Days Field', 'required');
            $this->form_validation->set_rules('renumeration', 'Renumeration', 'required');
         
            if($this->form_validation->run() == TRUE)
            {
                // echo "<pre>";
                // print_r($_POST);die;
               $project_id = $this->input->post('project_id');
               $total_days_home = $this->input->post('total_days_home');
               $total_days_field = $this->input->post('total_days_field');
               $renumeration = $this->input->post('renumeration');
               $remarks = $this->input->post('remarks');

                $arr_insert = array(
                    'total_days_home'    => $total_days_home,
                    'total_days_field' => $total_days_field,
                    'renumeration' => $renumeration,
                    'remarks' => $remarks,
                    'project_id' => $project_id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'created_by' => $this->user_id,
                );

                $staff_loading_chart_id = $this->master_model->insertRecord('nabcons_project_staff_loading_chart',$arr_insert);
                // $inserted_id = mysqli_insert_id($this->db->conn_id);
                $inserted_id =  $this->db->insert_id();
                
                if($inserted_id > 0)
                { 
                    $typeArr = array_filter($_POST['type']);
                    $nameArr = array_filter($_POST['name']);
                    $positionArr = array_filter($_POST['position']);
                    $workTypeArr = array_filter($_POST['work_type']);
                    $fromDateArr = array_filter($_POST['from_date']);
                    $toDateArr = array_filter($_POST['to_date']);
                    $daysHomeArr = array_filter($_POST['days_home']);
                    $daysFieldArr = array_filter($_POST['days_field']);

                    if(!empty($typeArr))
                    {
                        foreach ($typeArr as $key => $value) {
                            $inserted_multiple_data = array(
                                'project_staff_loading_chart_id' => $inserted_id,
                                'type' => $typeArr[$key],
                                'name' => $nameArr[$key],
                                'position' => $positionArr[$key],
                                'work_type' => $workTypeArr[$key],
                                'from_date' => $fromDateArr[$key],
                                'to_date' => $toDateArr[$key],
                                'days_home' => $daysHomeArr[$key],
                                'days_field' => $daysFieldArr[$key],
                            );
                            $staff_loading_chart_details_id = $this->master_model->insertRecord("nabcons_project_staff_loading_chart_details",$inserted_multiple_data);
                        }
                    }

                    $logs_data = array(
                        'logs_title' => 'Add'.$this->module_title,
                        'logs_description' => serialize($arr_insert),
                        'logs_emp_id' =>$this->user_id,  
                        'ip_address' => $this->ip,
                        'log_type' => "Add",
                        'log_created_on' => date('Y-m-d H:i:s')
                    );

                    $this->master_model->insertRecord("logs_master",$logs_data);

                    $this->session->set_flashdata('success_message',' Details Added Successfully');

                    redirect('webmanager/NEFS_Project/');
                }

               
            }   
        }
  
        $this->arr_view_data['project_id']      = $project_id;
        $this->arr_view_data['page_title']      = " Add ".$this->module_title;
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."add_reimbursable_cost";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    }
    
    public function changeStatus()
    {
        $id = $this->uri->segment(4);
        $status = $this->uri->segment(5);

        if($id=='' or $status=='')
        {
            redirect(base_url().'webmanager/NEFS_Project');
            exit;
        }


        if(isset($_POST['submit']))
        {
            $this->form_validation->set_rules('status', 'Status','required');
            $this->form_validation->set_rules('remark', 'Remark','required');
            
            if($this->form_validation->run() == TRUE)
            {
                $newstatus = trim($this->input->post('status'));
                $remark = trim($this->input->post('remark'));
                if($this->master_model->updateRecord("nabcons_projects",array('vertical_status'=>$newstatus,'vertical_remark'=>$remark),array('id'=>$id)))
                {
                    //send email to user
                    if($newstatus=='Approve') $newstatus='Approved';
                    if($newstatus=='Reject') $newstatus='Rejected';
                    
                    $project_e = $this->master_model->getRecord('nabcons_projects',array('id'=>$id));
                    $result_e = $this->master_model->getRecord('nabcons_employee_master',array('id'=>$project_e['created_by']));
                    if($result_e)
                    {
                        if($newstatus=='Rejected')
                        {
                            $msg = "Dear ".$result_e['full_name'].", <br> 
        							Your request for NEFS approval has been declined.<br>
                                    Please find following remark for the same. <br><br>
        							Remark: ".$remark."<br><br>
        							  
        							Thanks and Regards,<br>
        							NABCONS";
                        }
                        if($newstatus=='Approved')
                        {
                            $msg = "Dear ".$result_e['full_name'].", <br> 
        							Your request for NEFS approval has been approved.<br>
                                    Please find following remark for the same. <br><br>
        							Remark: ".$remark."<br><br>
        							  
        							Thanks and Regards,<br>
        							NABCONS";
                        }
                        
            			$info_arr = array('from'=>$this->config->item('from_email'),
                      				'to'=>$result_e['email'],
                      				'subject'=> 'NABCONS - Status of Request for NEFS',
                      				'message'=>$msg); 
                        $this->emailsending->sendmail($info_arr);
                    }
                    //send email end
                    
                    $this->session->set_flashdata('success_message','Status Changed Successfully.');   
                    redirect($this->module_url_path);   
                }
                else
                {
                    $this->session->set_flashdata('error_message','Error while updating status.');
                    redirect($this->module_url_path);   
                }
                
            }
        }

        $arr_data = $this->master_model->getRecords('nabcons_projects',array('id'=>$id));
        $this->arr_view_data['page_title']      = $this->module_title." Change Status";
        $this->arr_view_data['module_title']    = $this->module_title." Change Status";
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['arr_data']       = $arr_data;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."changestatus";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);


    }

	
}