<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Nefs extends CI_Controller {
	 
	function __construct() {

        parent::__construct(); 
 		
 		if($this->session->userdata('nabcons_id')=="") 
		{ 
			redirect(base_url().'webmanager/login'); 
		}

  		$this->arr_view_data      = [];
		$this->user_id            =  $this->session->userdata('nabcons_id');
		$this->user_name          =  $this->session->userdata('nabcons_username');
		$this->ip                 =  $this->input->ip_address();
		$this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/nefs";
		$this->module_title       = "nefs";
		$this->module_url_slug    = "nefs";
		$this->module_view_folder = "NEFS/";     
		$this->filePath = '';
		//$this->projectId = $this->uri->segment('4');

		$this->load->library('form_validation'); 
		
		//if($this->uri->segment('4')=='') redirect(base_url().'webmanager/NEFS_Project');
		
		
		
	 }

	public function index($project_id)
	{ 
		//$this->data['page_title']      = "Activity Chart";
		$this->data['page_title']      = "Process";
		$this->data['project_id']	   = $project_id; 
		//$this->data['sub_module_title']= "Categorization of Project (Any one)";
		$this->data['menu']	   = 'activity'; 
		$this->data['middle_content']  = $this->module_view_folder."process";
		$this->data['pg_title']    = "Activity Chart";
		$this->data['view_content']  = $this->module_view_folder."activity_chart";
		redirect(base_url()."webmanager/nefs/activity_chart/".$project_id);
		//$this->load->view('admin/layout/admin_combo',$this->data);
	}// End of index
	
	public function gantt_chart($project_id = NULL) {
		if($project_id == NULL || !$project_id){
			redirect(base_url().'webmanager/NEFS_Project'); 
		}
		$this->vertical_validation($project_id);
		$record = array();
		//$this->db->order_by('main_objective asc');
		$this->db->join("nabcons_nefs_main_objective", 'nabcons_nefs_activity_chart.main_objective=nabcons_nefs_main_objective.id');
		$record = $this->master_model->getRecords("nabcons_nefs_activity_chart",array('project_id'=>$project_id, 'is_deleted'=>0),array('nabcons_nefs_activity_chart.*', 'nabcons_nefs_main_objective.name as mainname'));
        
        $arr_data = $this->master_model->getRecords('nabcons_projects',array('id'=>$project_id));
        $this->data['arr_data']       = $arr_data;

        $this->data['record']   			 = $record;      
		$this->data['page_title']      	     = "Gantt Chart";
		$this->data['project_id']	         = $project_id; 
		$this->data['menu']	   			     = 'gantt'; 
		$this->data['view_content']          = $this->module_view_folder."gantt_chart";
		$this->data['middle_content']        = $this->module_view_folder."process";
		$this->session->set_flashdata('');
		$this->load->view('admin/layout/admin_combo',$this->data);
 	}
	
	public function activity_chart($project_id = NULL) {
		if($project_id == NULL || !$project_id){
			redirect(base_url().'webmanager/NEFS_Project'); 
		}	
		$this->vertical_validation($project_id);
		$record = array();
		//$this->db->order_by('main_objective asc');
		$this->db->join("nabcons_nefs_main_objective", 'nabcons_nefs_activity_chart.main_objective=nabcons_nefs_main_objective.id');
		$record = $this->master_model->getRecords("nabcons_nefs_activity_chart",array('project_id'=>$project_id, 'is_deleted'=>0),array('nabcons_nefs_activity_chart.*', 'nabcons_nefs_main_objective.name as mainname'));
		//$main_obj_rec = array(1 => "Desk Review & Survey Tools", 2 => "Field Survey", 3 => "Data Analysis", 4 => "Report Writing");
        
        $arr_data = $this->master_model->getRecords('nabcons_projects',array('id'=>$project_id));
        $this->data['arr_data']       = $arr_data;

        $this->data['record']   			 = $record;  
		//$this->data['main_obj_rec']   		 = $main_obj_rec;        
		$this->data['page_title']      	     = "Activity Chart";
		$this->data['project_id']	         = $project_id; 
		$this->data['menu']	   			     = 'activity'; 
		$this->data['view_content']          = $this->module_view_folder."activity_chart";
		$this->data['middle_content']        = $this->module_view_folder."process";
		$this->session->set_flashdata('');
		$this->load->view('admin/layout/admin_combo',$this->data);
 	}
	
	public function save_activity_chart(){
		$error = false; 
		$errors = array();
		$message = "";
		
		
		$project_id = $this->input->post('project_id');
		
		$record = $this->master_model->getRecords("nabcons_nefs_activity_chart",array('project_id'=>$project_id, 'is_deleted'=>0));
		$exist_ids = array();
		if(!empty($record)){
			$exist_ids = array_column($record, 'id'); 
		}

		
		$hidden_ids = $this->input->post('hidden_id');
		$submitted_ids = array_column($hidden_ids, 'value'); 
		
		$removed_ids = array_diff($exist_ids, $submitted_ids);  
		
		$main_objective = array_filter($this->input->post('main_objective'));
		$sub_objective = array_filter($this->input->post('sub_objective'));
		$unit = array_filter($this->input->post('unit'));
		$total = array_filter($this->input->post('total'));
		$start_date = array_filter($this->input->post('start_date'));
		$end_date = array_filter($this->input->post('end_date'));
		
		$this->db->trans_begin(); 
		//$post = $this->input->post();  
		//print_r($post);

		
		for($i = 0; $i < count($main_objective); $i++){
			//if(!$main_objective[$i]['value']){
				//$error = true; 
				//$errors['div-activity'][] = "Please enter main objective";  
			//}
			if(!$sub_objective[$i]['value']){
				$error = true; 
				$errors['div-activity'][] = "Please enter sub objective";  
			}
			if(!$unit[$i]['value']){
				$error = true; 
				$errors['div-activity'][] = "Please enter unit";  
			}
			if(!$start_date[$i]['value']){
				$error = true; 
				$errors['div-activity'][] = "Please enter start date";  
			}
			if(!$end_date[$i]['value']){
				$error = true; 
				$errors['div-activity'][] = "Please enter end date";  
			}
			if(!$total[$i]['value']){
				$error = true; 
				$errors['div-activity'][] = "Please enter total";  
			}
			
			if($error == false){



				if($main_objective[$i]['value']!='')
				{
				 	$main_obj = $main_objective[$i]['value'];	
				 	$record_main = $this->master_model->getRecords("nabcons_nefs_main_objective",array('name'=>$main_obj));
				 	if(count($record_main)>0)
				 	{
				 		$main_obj = $record_main[0]['id'];
				 	}
				 	else
				 	{
				 		$main_arr = array('name'=>$main_obj);
				 		$this->master_model->insertRecord("nabcons_nefs_main_objective",$main_arr);
				 		$main_obj = $this->db->insert_id();
				 	}

				}


				$activity_arr = array('main_objective' => $main_obj,
									  'sub_objective' => $sub_objective[$i]['value'],
									  'unit' => $unit[$i]['value'],
									  'total' => $total[$i]['value'],
									  'start_date' => $start_date[$i]['value'],
									  'end_date' => $end_date[$i]['value']
									);
				if(isset($hidden_ids[$i]) && $hidden_ids[$i]['value'] > 0){// record exists : update
					$log_type = "Update";
					$activity_arr['updated_date'] = date('Y-m-d H:i:s');
					$activity_arr['updated_by_id'] = $this->user_id; 
					$update = $this->master_model->updateRecord('nefs_activity_chart',$activity_arr,array('id' => $hidden_ids[$i]['value']));
					
				}else{// insert
					$log_type = "Add";
					$activity_arr['project_id'] = $project_id;
					$activity_arr['added_date'] = date('Y-m-d H:i:s');
					$activity_arr['added_by_id'] = $this->user_id; 
					$inserted_id = $this->master_model->insertRecord("nefs_activity_chart",$activity_arr);

				}

				//echo '>>'.$this->db->last_query();exit;
				
				$logs_data = array(
						'logs_title' => $log_type.' '.$this->module_title,
						'logs_description' => serialize($activity_arr),
						'logs_emp_id' =>$this->user_id,  
						'ip_address' => $this->ip,
						'log_type' => $log_type,
						'log_created_on' => date('Y-m-d H:i:s')
					);

					$this->master_model->insertRecord("logs_master",$logs_data);
									
			}  
		}
		
		if($error == false && !empty($removed_ids)){ 
			$removed_id = implode(',',$removed_ids); 
			//delete 
			//$delete = $this->master_model->updateRecord('nefs_activity_chart',array("is_deleted" => 1),'id in ('.$removed_id.')');
			//echo $this->db->last_query();exit;

			//===
			$this->db->where(' id in ('.$removed_id.') ');
			$this->master_model->deleteRecord('nefs_activity_chart','project_id',$project_id);


			$activity_chart = $this->master_model->getRecords("nefs_activity_chart",array('project_id'=>$project_id,'is_deleted'=>0),'distinct(main_objective) as main_objective');
			$exist_ids = array_column($activity_chart, 'main_objective'); 
			if(!empty($exist_ids))
			{
				$exist_id = implode(',',$exist_ids);

				$this->db->where(' main_objective not in ('.$exist_id.') ');
				$this->master_model->deleteRecord('project_staff_loading_chart_details','project_id',$project_id);

						 
				$this->db->where(' main_objective not in ('.$exist_id.') ');
				$this->master_model->deleteRecord('nefs_renumeration_dtl','project_id',$project_id); 
			}
			
		} 
		
		if ($this->db->trans_status() === FALSE || $error){
			$this->db->trans_rollback();
			if($error){
				$message = "Please enter correct details!";
			}else{
				$message = "Something went wrong!";
			}
			$status = "error";	 
		}else{
			$this->db->trans_commit();
			$status = "success";
			$message = "Activity chart details submitted successfully.";
			$this->session->set_flashdata('success_message',$message);
		}

		 
		$json = array(
                'status' => $status,
                'message' => $message,
				'errors' => $errors
            );
		$this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($json));
			
		
	}
	

	public function activity_chart_old($project_id) {

		if(isset($_POST['submit']))
		{
			$this->form_validation->set_rules('total_staff', 'Total Staff', 'required');		
			$this->form_validation->set_rules('finaltotal', 'Total', 'required');	

			if ($this->form_validation->run() == TRUE )
			{
				$activity_chart_info = $this->master_model->getRecords("nabcons_nefs_activityChart",array('project_id'=>$project_id));
		        if(empty($activity_chart_info))
		        {
					$insert_data = array(
						'project_id' => trim($this->input->post('project_id')),
						'total_staff' => trim($this->input->post('total_staff')),
						'total' => trim($this->input->post('finaltotal')),
						'remark' => trim($this->input->post('remark')),
						'status' => 1,
						'created_by' => $this->user_name,
						'created_dt' => date('Y-m-d H:i:s'),
					);

					$inserted_id = $this->master_model->insertRecord("nabcons_nefs_activityChart",$insert_data);
				
					$last_id =  $this->db->insert_id();

					$main_objectiveArr = array_filter($_POST['main_objective']);
					$sub_objectiveArr = array_filter($_POST['sub_objective']);
					$from_dateArr = array_filter($_POST['from_date']);
					$to_dateArr = array_filter($_POST['to_date']);

					foreach ($main_objectiveArr as $key => $value) {

						$insertdtl_data = array(
							'activity_id' => $last_id,
							'main_objective' => $main_objectiveArr[$key],
							'sub_objective' => $sub_objectiveArr[$key],
							'from_date' => $from_dateArr[$key],
							'to_date' => $to_dateArr[$key],
							'created_by' => $this->user_name,
							'created_dt' => date('Y-m-d H:i:s')
						);

						$inserted_id = $this->master_model->insertRecord("nabcons_nefs_activityChart_dtl",$insertdtl_data);
					}
				
					$logs_data = array(
						'logs_title' => 'Add'.$this->module_title,
						'logs_description' => serialize($insert_data),
						'logs_emp_id' =>$this->user_id,  
						'ip_address' => $this->ip,
						'log_type' => "Add",
						'log_created_on' => date('Y-m-d H:i:s')
					);

					$this->master_model->insertRecord("logs_master",$logs_data);

					$this->session->set_flashdata('success_message','Activity Details Added Successfully');
				}
				else
				{
					$update_data = array(
						'total_staff' => trim($this->input->post('total_staff')),
						'total' => trim($this->input->post('finaltotal')),
						'remark' => trim($this->input->post('remark')),
						'status' => 1,
						'created_by' => $this->user_name,
						'created_dt' => date('Y-m-d H:i:s'),
					);

					if($this->master_model->updateRecord("nabcons_nefs_activityChart",$update_data,array('activity_id'=>$this->input->post('activity_id'))))
					{
						//$this->session->set_flashdata('success_message','Activity Details Updated Successfully');
						$dtl_idArr = array_filter($_POST['dtl_id']);
						$main_objectiveArr = array_filter($_POST['main_objective']);
						$sub_objectiveArr = array_filter($_POST['sub_objective']);
						$from_dateArr = array_filter($_POST['from_date']);
						$to_dateArr = array_filter($_POST['to_date']);

						foreach ($main_objectiveArr as $key => $value) {

							$updatedtl_data = array(
								'main_objective' => $main_objectiveArr[$key],
								'sub_objective' => $sub_objectiveArr[$key],
								'from_date' => $from_dateArr[$key],
								'to_date' => $to_dateArr[$key],
								'created_by' => $this->user_name,
								'created_dt' => date('Y-m-d H:i:s')
							);

						
							$this->master_model->updateRecord("nabcons_nefs_activityChart_dtl", $updatedtl_data, array('dtl_id'=>$dtl_idArr[$key]));
						}	
					}

					$logs_data = array(
						'logs_title' => 'Add'.$this->module_title,
						'logs_description' => serialize($update_data),
						'logs_emp_id' =>$this->user_id,  
						'ip_address' => $this->ip,
						'log_type' => "Add",
						'log_created_on' => date('Y-m-d H:i:s')
					);

					$this->master_model->insertRecord("logs_master",$logs_data);

					$this->session->set_flashdata('success_message','Activity Details Updated Successfully');
				}
			}	
		}

		$activity_chart_info = $this->master_model->getRecords("nabcons_nefs_activityChart", array('project_id'=>$project_id));

        if(!empty($activity_chart_info))
        {
        	$activity_chart_detail = $this->master_model->getRecords("nabcons_nefs_activityChart_dtl",array('activity_id'=>$activity_chart_info[0]['activity_id']));
        }
        else {
        	$activity_chart_detail = '';
        }

        $this->data['activity_chart_info']   = $activity_chart_info;
        $this->data['activity_chart_detail'] = $activity_chart_detail;
		$this->data['page_title']      	     = "Activity Chart";
		$this->data['project_id']	         = $project_id; 
		$this->data['menu']	   			     = 'activity'; 
		$this->data['view_content']          = $this->module_view_folder."activity_chart";
		$this->data['middle_content']        = $this->module_view_folder."process";
		$this->session->set_flashdata('');
		$this->load->view('admin/layout/admin_combo',$this->data);
 	}

	public function project_staff_loading_chart($project_id=NULL)
    {
        if($project_id == NULL || !$project_id){
			redirect(base_url().'webmanager/NEFS_Project'); 
		}
        $this->vertical_validation($project_id);
        if(isset($_POST['submit']))
        { 
            //$this->form_validation->set_rules('total_days_home', 'Total Days Home', 'required');
            //$this->form_validation->set_rules('total_days_field', 'Total Days Field', 'required');
            //$this->form_validation->set_rules('renumeration', 'Renumeration', 'required');
         
            //if($this->form_validation->run() == TRUE)
            //{
                // echo "<pre>";
                // print_r($_POST);die;
               $project_id = $this->input->post('project_id');
               //$total_days_home = $this->input->post('total_days_home');
               //$total_days_field = $this->input->post('total_days_field');
               //$renumeration = $this->input->post('renumeration');
               //$remarks = $this->input->post('remarks');

               $total_days_home = '';
               $total_days_field = '';
               $renumeration = '';
               $remarks = '';
            if($project_id>0)
            {   

               $this->master_model->deleteRecord('nabcons_project_staff_loading_chart','project_id',$project_id);
               //$this->master_model->deleteRecord('nabcons_project_staff_loading_chart_details','project_id',$project_id);

            	$record = $this->master_model->getRecords("nabcons_project_staff_loading_chart_details",array('project_id'=>$project_id));
				$exist_ids = array();
				if(!empty($record)){
					$exist_ids = array_column($record, 'id'); 
				}
				$hidden_ids = $this->input->post('hidden_id');
				$submitted_ids = array_column($hidden_ids, 'value'); 
				
				$removed_ids = array_diff($exist_ids, $submitted_ids);  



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
                	$mainobjArr = array_filter($_POST['main_objective']);
                    $typeArr = array_filter($_POST['type']);
                    $nameArr = $_POST['name'];
                    $positionArr = array_filter($_POST['position']);
                    $workTypeArr = array_filter($_POST['work_type']);
                    //$fromDateArr = array_filter($_POST['from_date']);
                    //$toDateArr = array_filter($_POST['to_date']);
                    //$daysHomeArr = $_POST['days_home'];
                    //$daysFieldArr = $_POST['days_field'];

                    $unitArr = $_POST['unit'];
                    $totalArr = $_POST['total'];
                    $remarkArr = $_POST['remark'];
                    



                    if(!empty($typeArr))
                    {
                        foreach ($typeArr as $key => $value) {
                            $inserted_multiple_data = array(
                            	'project_id'=>$project_id,
                                'project_staff_loading_chart_id' => $inserted_id,
                                'main_objective'=>$mainobjArr[$key],
                                'type' => $typeArr[$key],
                                'name' => $nameArr[$key],
                                'position' => $positionArr[$key],
                                'work_type' => $workTypeArr[$key],
                               // 'from_date' => $fromDateArr[$key],
                               // 'to_date' => $toDateArr[$key],
                               // 'days_home' => $daysHomeArr[$key],
                               // 'days_field' => $daysFieldArr[$key],
                                'unit' => $unitArr[$key],
                                'total' => $totalArr[$key],
                                'remark' => $remarkArr[$key],
                            );

                            if(isset($hidden_ids[$key]) && $hidden_ids[$key]['value'] > 0)
							{
								//update
								$logtype='Update';
								$update = $this->master_model->updateRecord('nabcons_project_staff_loading_chart_details',$inserted_multiple_data,array('id' => $hidden_ids[$key]['value']));
							}
							else
							{
								//insert
								$logtype='Add';
								$staff_loading_chart_details_id = $this->master_model->insertRecord("nabcons_project_staff_loading_chart_details",$inserted_multiple_data);
							}
                            //$staff_loading_chart_details_id = $this->master_model->insertRecord("nabcons_project_staff_loading_chart_details",$inserted_multiple_data);
                        }
                    }

                    $logs_data = array(
                        'logs_title' => $logtype.' '.$this->module_title,
                        'logs_description' => serialize($arr_insert),
                        'logs_emp_id' =>$this->user_id,  
                        'ip_address' => $this->ip,
                        'log_type' => "Add",
                        'log_created_on' => date('Y-m-d H:i:s')
                    );

                    $this->master_model->insertRecord("logs_master",$logs_data);

                    if(!empty($removed_ids)){ 
						$removed_id = implode(',',$removed_ids); 
						//delete 
						//$delete = $this->master_model->updateRecord('nabcons_project_staff_loading_chart_details',array("is_deleted" => 1),'id in ('.$removed_id.')');
						//$this->db->query('delete from nabcons_project_staff_loading_chart_details where id in ('.$removed_id.')');
						//echo $this->db->last_query();exit;

						 $this->db->where(' id in ('.$removed_id.') ');
						 $this->master_model->deleteRecord('nabcons_project_staff_loading_chart_details','project_id',$project_id);

						 
						 $this->db->where(' staff_loading_id in ('.$removed_id.') ');
						 $this->master_model->deleteRecord('nabcons_nefs_renumeration_dtl','project_id',$project_id);

					} 


                    $this->session->set_flashdata('success_message','Project staff loading chart details submitted successfully.');

                    redirect('webmanager/nefs/project_staff_loading_chart/'.$project_id);
                }

               }
           // }   
        }

        $staff_loading_chart_info = $this->master_model->getRecords("nabcons_project_staff_loading_chart",array('project_id'=>$project_id));
        if(!empty($staff_loading_chart_info))
        {
            $this->db->order_by('main_objective asc');
        	$staff_loading_chart_details = $this->master_model->getRecords("nabcons_project_staff_loading_chart_details",array('project_staff_loading_chart_id'=>$staff_loading_chart_info[0]['id']));

        	
			/*$this->db->order_by('nabcons_nefs_activity_chart.main_objective asc');
            //$this->db->group_by('nabcons_nefs_activity_chart.main_objective');
            $this->db->where('nabcons_nefs_activity_chart.is_deleted',0);
            $this->db->join("nabcons_nefs_activity_chart", 'nabcons_project_staff_loading_chart_details.main_objective=nabcons_nefs_activity_chart.main_objective','left');
        	$staff_loading_chart_details = $this->master_model->getRecords("nabcons_project_staff_loading_chart_details",array('project_staff_loading_chart_id'=>$staff_loading_chart_info[0]['id']));*/
        	//echo $this->db->last_query();exit;
        	



        }
        else {
        	$staff_loading_chart_details = array();
        }
        // echo "<pre>";
        // print_r($staff_loading_chart_details);die;
        //$this->db->group_by('main_objective');
        $activity_chart = $this->master_model->getRecords("nabcons_nefs_activity_chart",array('project_id'=>$project_id,'is_deleted'=>0),'distinct(main_objective) as main_objective');
        $this->data['activity_chart']   			 = $activity_chart;  
        $main_objective_array = $this->master_model->getRecords("nabcons_nefs_main_objective");
        
        $arr_data = $this->master_model->getRecords('nabcons_projects',array('id'=>$project_id));
        $this->data['arr_data']       = $arr_data;
        
        $this->data['main_objective_array'] = $main_objective_array;
        $this->data['staff_loading_chart_info'] = $staff_loading_chart_info;
        $this->data['staff_loading_chart_details'] = $staff_loading_chart_details;
  		$this->session->set_flashdata('');
        $this->data['project_id']      = $project_id;
        $this->data['module_title']    = $this->module_title;
        $this->data['module_url_path'] = $this->module_url_path;
        $this->data['middle_content']  = $this->module_view_folder."process";
        $this->data['menu']	   		  = 'staff'; 
        $this->data['view_content']   = $this->module_view_folder."project_staff_loading_chart";
        $this->data['page_title']      = "Project Staff Loading Chart";

        $this->load->view('admin/layout/admin_combo',$this->data);
        
    }

	public function renumeration_cost($project_id=NULL)
	{
	    if($project_id == NULL || !$project_id){
			redirect(base_url().'webmanager/NEFS_Project'); 
		}
	    $this->vertical_validation($project_id);
		$this->db->where("project_id = ".$project_id);
		$renumeration_info = $this->master_model->getRecords("nabcons_project_staff_loading_chart");
		if(sizeof($renumeration_info)>0){
			$this->data['total_days_home']  =  $renumeration_info[0]['total_days_home'];
			$this->data['total_days_field']  =  $renumeration_info[0]['total_days_field'];
		}
		else{
			$this->data['total_days_home']  =  '';
			$this->data['total_days_field'] =  '';
		}
		

		if(isset($_POST['submit']))
		{
			/*echo $project_id;
			die;*/
			//$this->form_validation->set_rules('image', 'File', 'required');		
			$this->form_validation->set_rules('total_days_home', 'Total Days (Home)', 'required');	
			$this->form_validation->set_rules('total_days_field', 'Total Days (Field)', 'required');		
			$this->form_validation->set_rules('rem_rate', 'Renumeration Rate', 'required');	
			//$this->form_validation->set_rules('total', 'Total', 'required');	

			//if ($this->form_validation->run() == TRUE )
			//{
				
				/*if(!empty($_FILES['files']['name'])){

		          $_FILES['file']['name'] = $_FILES['files']['name'];
		          $_FILES['file']['type'] = $_FILES['files']['type'];
		          $_FILES['file']['tmp_name'] = $_FILES['files']['tmp_name'];
		          $_FILES['file']['error'] = $_FILES['files']['error'];
		          $_FILES['file']['size'] = $_FILES['files']['size'];

		          $config['upload_path'] = 'uploads/RemunerationCost/';
		          if(!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE); 
		          $config['allowed_types'] = 'jpg|jpeg|png|gif';
		          $config['max_size'] = '5000'; // max_size in kb
		          $config['file_name'] = $_FILES['files']['name'];

		          $config['upload_path'].$config['file_name'];
		 
		          $this->load->library('upload',$config); 
		 
		          if($this->upload->do_upload('file')){
		            $uploadData = $this->upload->data();
		            $filename = $uploadData['file_name'];

		            $data['totalFiles'][] = $filename;
		          }
		        }*/

		       $this->master_model->deleteRecord('nabcons_nefs_renumerationcost','project_id',$project_id);
               $this->master_model->deleteRecord('nabcons_nefs_renumeration_dtl','project_id',$project_id);

				$insert_data = array(
					'project_id' => trim($this->input->post('project_id')),
					//'image' => $config['upload_path'].$config['file_name'],
					//'total_days_home'  => trim($this->input->post('total_days_home')),
					//'total_days_field' => trim($this->input->post('total_days_field')),
					//'rem_rate' => trim($this->input->post('rem_rate')),
					//'total' => trim($this->input->post('total')),
					'status' => 1,
					'created_by' => $this->user_name,
					'created_dt' => date('Y-m-d H:i:s'),
				);

				$inserted_id = $this->master_model->insertRecord("nabcons_nefs_renumerationcost",$insert_data);

				$last_id =  $this->db->insert_id();

				$typeArr = array_filter($_POST['type']);
				$nameArr = $_POST['name'];
				$positionArr = array_filter($_POST['position']);
				//$type1Arr = array_filter($_POST['type1']);

				$main_objectiveArr = array_filter($_POST['main_objective']);
				$qtyArr = $_POST['qty'];
				$rateArr = $_POST['rate'];
				$totalArr = $_POST['total'];
				$staff_loading_idArr = array_filter($_POST['staff_loading_id']);
				$annual_increamentArr = $_POST['annual_increament'];
				
				
				
			if(!empty($typeArr)){	

				foreach ($typeArr as $key => $value) {
					//echo '<pre>';
					//echo $main_objectiveArr[0];
					//die;

					$insertdtl_data = array(
						'staff_loading_id'=>$staff_loading_idArr[$key],
						'project_id'=>$project_id,
						'main_objective'=>$main_objectiveArr[$key],
						'qty'=>$qtyArr[$key],
						'rate'=>$rateArr[$key],
						'total'=>$totalArr[$key],
						'annual_increament'=>$annual_increamentArr[$key],
						'renumeration_id' => $last_id,
						'type' => $typeArr[$key],
						'name' => $nameArr[$key],
						'position' => $positionArr[$key],
						//'type1' => $type1Arr[$key],
						'created_by' => $this->user_name,
						'created_dt' => date('Y-m-d H:i:s')
					);

					$inserted_id = $this->master_model->insertRecord("nabcons_nefs_renumeration_dtl",$insertdtl_data);

				}
			}
				

				$logs_data = array(
					'logs_title' => 'Add'.$this->module_title,
					'logs_description' => serialize($insert_data),
					'logs_emp_id' =>$this->user_id,  
					'ip_address' => $this->ip,
					'log_type' => "Add",
					'log_created_on' => date('Y-m-d H:i:s')
				);

				$this->master_model->insertRecord("logs_master",$logs_data);

				$this->session->set_flashdata('success_message','Remuneration details submitted successfully.');

				redirect('webmanager/nefs/renumeration_cost/'.$project_id);
				//redirect($this->module_url_path);
				// /redirect('webmanager/Nefs/index/'.$project_id);
				//$this->load->view('admin/layout/admin_combo',$this->data);
			//}
		}

		$renumeration_cost_info = $this->master_model->getRecords("nabcons_nefs_renumerationcost",array('project_id'=>$project_id));
        if(!empty($renumeration_cost_info))
        {
        	$renumeration_cost_details = $this->master_model->getRecords("nabcons_nefs_renumeration_dtl",array('renumeration_id'=>$renumeration_cost_info[0]['rem_id']));
        }
        else {
        	$renumeration_cost_details = '';
        }
        // echo "<pre>";
        // print_r($renumeration_cost_details);die;

        //================
        $staff_loading_chart_info = $this->master_model->getRecords("nabcons_project_staff_loading_chart",array('project_id'=>$project_id));
        if(!empty($staff_loading_chart_info))
        {
            $this->db->order_by('main_objective asc');
            $this->db->join("nabcons_nefs_renumeration_dtl", 'nabcons_project_staff_loading_chart_details.id=nabcons_nefs_renumeration_dtl.staff_loading_id','left');
        	$staff_loading_chart_details = $this->master_model->getRecords("nabcons_project_staff_loading_chart_details",array('project_staff_loading_chart_id'=>$staff_loading_chart_info[0]['id']),array('nabcons_project_staff_loading_chart_details.*', 'nabcons_nefs_renumeration_dtl.rate','nabcons_nefs_renumeration_dtl.annual_increament','nabcons_nefs_renumeration_dtl.total as tot'));
        		//echo $this->db->last_query();exit;
        }
        else {
        	$staff_loading_chart_details = array();
        }

        // echo "<pre>";
        // print_r($staff_loading_chart_details);die;
        //$this->db->group_by('main_objective');

        $activity_chart = $this->master_model->getRecords("nabcons_nefs_activity_chart",array('project_id'=>$project_id,'is_deleted'=>0),'distinct(main_objective) as main_objective');
        $this->data['activity_chart']   			 = $activity_chart;  
        $main_objective_array = $this->master_model->getRecords("nabcons_nefs_main_objective");
        
        $arr_data = $this->master_model->getRecords('nabcons_projects',array('id'=>$project_id));
        $this->data['arr_data']       = $arr_data;
        
        $this->data['main_objective_array'] = $main_objective_array;
        $this->data['staff_loading_chart_info'] = $staff_loading_chart_info;
        $this->data['staff_loading_chart_details'] = $staff_loading_chart_details;
  		$this->session->set_flashdata('');
        $this->data['project_id']      = $project_id;
        $this->data['module_title']    = $this->module_title;
        $this->data['module_url_path'] = $this->module_url_path;

        //============

        $this->data['renumeration_cost_info'] = $renumeration_cost_info;
        $this->data['renumeration_cost_details'] = $renumeration_cost_details;
		$this->data['page_title']      = "Remuneration Cost";
		$this->data['project_id']	   = $project_id; 
		$this->data['menu']	   = 'renum'; 
		$this->data['view_content']  = $this->module_view_folder."renumeration_cost";
		$this->data['middle_content']  = $this->module_view_folder."process";
		$this->session->set_flashdata('');
		$this->load->view('admin/layout/admin_combo',$this->data);

	}

	/*public function reimbursable_cost($project_id) 
	{
		if(isset($_POST['submit']))
        {
            //  $this->form_validation->set_rules('reimbursable_cost', 'Reimbursable Cost', 'required');
            //  $this->form_validation->set_rules('sub_elements', 'Sub Element', 'required');
            //  $this->form_validation->set_rules('keys', 'Keys', 'required');
            //  $this->form_validation->set_rules('units', 'Units', 'required');
             $this->form_validation->set_rules('total_cost', 'Total Cost', 'required');
            //  $this->form_validation->set_rules('unit_cost', 'Unit Cost', 'required');
            //  $this->form_validation->set_rules('quantity', 'Quantity', 'required');
             
         
            if($this->form_validation->run() == TRUE)
            {
               $project_id = $this->input->post('project_id');
               $total_cost = $this->input->post('total_cost');
               $remarks = $this->input->post('remarks');

                $arr_insert = array(
                    'total_cost' => $total_cost,
                    'remarks' => $remarks,
                    'project_id' => $project_id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'created_by' => $this->user_id,
                );

                $staff_loading_chart_id = $this->master_model->insertRecord('nabcons_reimbursable_cost',$arr_insert);
                // $inserted_id = mysqli_insert_id($this->db->conn_id);
                $inserted_id =  $this->db->insert_id();
                
                if($inserted_id > 0)
                {
                    $reimbursable_costArr = array_filter($_POST['reimbursable_cost']);
                    $sub_elementsArr = array_filter($_POST['sub_elements']);
                    $keysArr = array_filter($_POST['keys']);
                    $unitsArr = array_filter($_POST['units']);
                    $unit_costArr = array_filter($_POST['unit_cost']);
                    $quantityArr = array_filter($_POST['quantity']);
                    $inrArr = array_filter($_POST['inr']);
                    

                    if(!empty($reimbursable_costArr))
                    {
                        foreach ($reimbursable_costArr as $key => $value) {
                            $inserted_multiple_data = array(
                                'reimbursable_cost_id' => $inserted_id,
                                'reimbursable_cost' => $reimbursable_costArr[$key],
                                'sub_elements' => $sub_elementsArr[$key],
                                'keys' => $keysArr[$key],
                                'units' => $unitsArr[$key],
                                'units_cost' => $unit_costArr[$key],
                                'quantity' => $quantityArr[$key],
                                'inr' => $inrArr[$key],
                            );
                            $staff_loading_chart_details_id = $this->master_model->insertRecord("nabcons_reimbursable_cost_details",$inserted_multiple_data);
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

                    $this->session->set_flashdata('success_message','Reimbursable Details Added Successfully');

                    //redirect('webmanager/NEFS/');
                }

               
            }   
        }

        $reimbursable_cost_info = $this->master_model->getRecords("nabcons_reimbursable_cost",array('project_id'=>$project_id));
        if(!empty($reimbursable_cost_info))
        {
        	$reimbursable_cost_info_details = $this->master_model->getRecords("nabcons_reimbursable_cost_details",array('reimbursable_cost_id'=>$reimbursable_cost_info[0]['id']));
        }
        else {
        	$reimbursable_cost_info_details = '';
        }
        $main_element = $this->master_model->getRecords("nabcons_costing_schedule_main_element",array('costing_schedule_type'=>'reimbursible_cost'));
        $sub_element = $this->master_model->getRecords("nabcons_costing_schedule_sub_elements");
        $sub_element=array();
        
        // echo "<pre>";
        // print_r($reimbursable_cost_info);die;
        $this->data['main_element'] = $main_element;
        $this->data['sub_element'] = $sub_element;
        $this->data['reimbursable_cost_info'] = $reimbursable_cost_info;
        $this->data['reimbursable_cost_info_details'] = $reimbursable_cost_info_details;
        $this->session->set_flashdata('');
		$this->data['page_title']      = "Reimbursable Cost";
		$this->data['project_id']	   = $project_id; 
		$this->data['view_content']  = $this->module_view_folder."reimbursable_cost";
		$this->data['middle_content']  = $this->module_view_folder."process";
		$this->data['menu']	   = 'reimb';
		$this->load->view('admin/layout/admin_combo',$this->data);
	}*/

	//=============reimbursible

	public function reimbursable_cost($project_id = NULL) 
	{
	    if($project_id == NULL || !$project_id){
			redirect(base_url().'webmanager/NEFS_Project'); 
		}
		
	    $this->vertical_validation($project_id);
	    $main_element = $this->master_model->getRecords("nabcons_costing_schedule_main_element",array('costing_schedule_type'=>'reimbursible_cost'));
        $sub_element = $this->master_model->getRecords("nabcons_costing_schedule_sub_elements");
        $sub_element=array();
        $sub_elementNew = $this->master_model->getRecords("nabcons_costing_schedule_sub_elements");
        
			 
		$record = array();
		//$this->db->order_by('main_element_id asc');
		$this->db->join("nabcons_reimbursable_cost", 'nabcons_reimbursable_cost_details.reimbursable_cost_id=nabcons_reimbursable_cost.id');
		//$this->db->join("nabcons_costing_schedule_main_element", 'nabcons_reimbursable_cost_details.main_element_id=nabcons_costing_schedule_main_element.main_id');
		$record = $this->master_model->getRecords("nabcons_reimbursable_cost_details",array('nabcons_reimbursable_cost.project_id'=>$project_id),array('nabcons_reimbursable_cost_details.*'));
// 		print_r($record);
// 		exit;
		//$main_obj_rec = array(1 => "Desk Review & Survey Tools", 2 => "Field Survey", 3 => "Data Analysis", 4 => "Report Writing");
		
		$arr_data = $this->master_model->getRecords('nabcons_projects',array('id'=>$project_id));
        $this->data['arr_data']       = $arr_data;
        
		$this->data['sub_elementNew'] = $sub_elementNew;
        $this->data['record']   			 = $record;  
		//$this->data['main_obj_rec']   		 = $main_obj_rec;        
		$this->data['main_element']      	     = $main_element;
		$this->data['sub_element']      	     = $sub_element;

		$this->data['page_title']      	     = "Reimbursable Cost";
		$this->data['project_id']	         = $project_id; 
		$this->data['menu']	   = 'reimb';
		$this->data['view_content']          = $this->module_view_folder."reimbursable_cost";
		$this->data['middle_content']        = $this->module_view_folder."process";
		$this->session->set_flashdata('');
		$this->load->view('admin/layout/admin_combo',$this->data);
 	}
 	
 	public function save_reimbursable_cost(){
		$error = false; 
		$errors = array();
		$message = "";
		
		
		$project_id = $this->input->post('project_id');
		
		$record = $this->master_model->getRecords("nabcons_reimbursable_cost",array('project_id'=>$project_id, 'is_deleted'=>0));
		$exist_ids = array();
		if(!empty($record)){
			$exist_ids = array_column($record, 'id'); 
		}

		
// 		$hidden_ids = $this->input->post('hidden_id');
// 		$submitted_ids = array_column($hidden_ids, 'value'); 
		
		//$removed_ids = array_diff($exist_ids, $submitted_ids);  
		
		$main_element_id = $this->input->post('main_element_id');
		$sub_elements = $this->input->post('sub_elements');
		$units = $this->input->post('units');
		$units_cost = $this->input->post('units_cost');
		$quantity = $this->input->post('quantity');
		$inr = $this->input->post('inr');
		$remark = $this->input->post('remark');
		
		$this->db->trans_begin(); 
// 		$post = $this->input->post();  
// 		print_r($post);
//     exit;
		$this->master_model->deleteRecord('nabcons_reimbursable_cost','project_id',$project_id);
               $this->master_model->deleteRecord('nabcons_reimbursable_cost_details','project_id',$project_id);
		
		for($i = 0; $i < count($main_element_id); $i++){
			//if(!$main_element_id[$i]['value']){
				//$error = true; 
				//$errors['div-activity'][] = "Please enter main objective";  
			//}
			if(!$sub_elements[$i]['value']){
				$error = true; 
				$errors['div-activity'][] = "Please enter sub objective";  
			}
			if(!$units[$i]['value'] and $units[$i]['value']!=0){
				$error = true; 
				$errors['div-activity'][] = "Please enter unit";  
			}
			if(!$quantity[$i]['value'] and $quantity[$i]['value']!=0){
				$error = true; 
				$errors['div-activity'][] = "Please enter quantity";  
			}
			if(!$inr[$i]['value'] and $inr[$i]['value']!=0){
				$error = true; 
				$errors['div-activity'][] = "Please enter total cost";  
			}
			if(!$units_cost[$i]['value'] and $units_cost[$i]['value']!=0){
				$error = true; 
				$errors['div-activity'][] = "Please unit cost";  
			}
			
			if($error == false)
			{

				



				if($main_element_id[$i]['value']!='')
				{
				 	//$main_obj = $main_element_id[$i]['value'];	
				 	$record_main = $this->master_model->getRecords("nabcons_reimbursable_cost",array('project_id'=>$project_id));
				 	if(count($record_main)>0)
				 	{
				 		$main_obj = $record_main[0]['id'];
				 	}
				 	else
				 	{
				 		$main_arr = array('project_id'=>$project_id);
				 		$this->master_model->insertRecord("nabcons_reimbursable_cost",$main_arr);
				 		$main_obj = $this->db->insert_id();
				 	}

				}
				

					$main_element_idNew=$main_element_id[$i]['value'];
						$sub_elementsNew=$sub_elements[$i]['value'];				
					$record_mainNewOne = $this->master_model->getRecords("nabcons_reimbursable_cost_details",array('reimbursable_cost_id' => $main_obj,
									  'main_element_id' => $main_element_idNew,
									  'sub_elements' => $sub_elementsNew));
				 	/*if(count($record_mainNewOne)>0)
				 	{
				 	    $activity_arrUpdate = array(
									  'quantity' => $quantity[$i]['value'],
									  'units_cost' => $units_cost[$i]['value'],
									  'units' => $units[$i]['value'],
									  'inr' => $inr[$i]['value']
									);
									
						$wherearray=array('reimbursable_cost_id' => $main_obj,
									  'main_element_id' =>$main_element_idNew ,
									  'sub_elements' =>$sub_elementsNew );	
				 	    $log_type = "Update";
    					$activity_arr['updated_date'] = date('Y-m-d H:i:s');
    					$activity_arr['updated_by_id'] = $this->user_id; 
    				// 	 $this->db->where($wherearray);
        //                 $this->db->update('nabcons_reimbursable_cost_details',$activity_arrUpdate);
    					$update = $this->master_model->updateRecord('nabcons_reimbursable_cost_details',$activity_arrUpdate,$wherearray);
				 	}
				 	else
				 	{*/
				 		if($main_element_id[$i]['value']!='') $mainid=$main_element_id[$i]['value'];

				 	    $activity_arr = array('reimbursable_cost_id' => $main_obj,
									  'main_element_id' => $mainid,
									  'sub_elements' => $sub_elements[$i]['value'],
									  'quantity' => $quantity[$i]['value'],
									  'units_cost' => $units_cost[$i]['value'],
									  'units' => $units[$i]['value'],
									  'inr' => $inr[$i]['value'],
									  'remark' => $remark[$i]['value'],
									  'project_id' => $project_id
									);
									
				 		$log_type = "Add";
    					//$activity_arr['project_id'] = $project_id;
    					$activity_arr['added_date'] = date('Y-m-d H:i:s');
    					$activity_arr['added_by_id'] = $this->user_id; 
    					$inserted_id = $this->master_model->insertRecord("nabcons_reimbursable_cost_details",$activity_arr);

				 	//}

                
				
									
				
				// if(isset($hidden_ids[$i]) && $hidden_ids[$i]['value'] > 0){// record exists : update
				// // 	$log_type = "Update";
				// // 	$activity_arr['updated_date'] = date('Y-m-d H:i:s');
				// // 	$activity_arr['updated_by_id'] = $this->user_id; 
				// // 	$update = $this->master_model->updateRecord('nabcons_reimbursable_cost_details',$activity_arr,array('id' => $hidden_ids[$i]['value']));
					
				// }else{// insert
				// 	$log_type = "Add";
				// 	//$activity_arr['project_id'] = $project_id;
				// 	$activity_arr['added_date'] = date('Y-m-d H:i:s');
				// 	$activity_arr['added_by_id'] = $this->user_id; 
				// 	$inserted_id = $this->master_model->insertRecord("nabcons_reimbursable_cost_details",$activity_arr);

				// }

				//echo '>>'.$this->db->last_query();exit;
				
				$logs_data = array(
						'logs_title' => $log_type.' '.$this->module_title,
						'logs_description' => serialize($activity_arr),
						'logs_emp_id' =>$this->user_id,  
						'ip_address' => $this->ip,
						'log_type' => $log_type,
						'log_created_on' => date('Y-m-d H:i:s')
					);

					$this->master_model->insertRecord("logs_master",$logs_data);
									
			}  
		}
		
// 		if($error == false && !empty($removed_ids)){ 
// 			$removed_id = implode(',',$removed_ids); 
// 			//delete 
// 			$delete = $this->master_model->updateRecord('nabcons_reimbursable_cost_details',array("is_deleted" => 1),'id in ('.$removed_id.')');
// 			//echo $this->db->last_query();exit;
// 		} 
		
		if ($this->db->trans_status() === FALSE || $error){
			$this->db->trans_rollback();
			if($error){
				$message = "Please enter correct details!";
			}else{
				$message = "Something went wrong!";
			}
			$status = "error";	 
		}else{
			$this->db->trans_commit();
			$status = "success";
			$message = "Reimbursable cost details submitted successfully.";
			$this->session->set_flashdata('success_message',$message);
		}

		 
		$json = array(
                'status' => $status,
                'message' => $message,
				'errors' => $errors
            );
		$this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($json));
			
		
	}

	/*public function miscellaneous_cost($project_id){


		if(isset($_POST['submit']))
		{
			
			$this->form_validation->set_rules('total_cost', 'Total', 'required');		
			//$this->form_validation->set_rules('remark', 'Remark', 'required');	

			if ($this->form_validation->run() == TRUE )
			{
				$insert_data = array(
					'project_id' => trim($this->input->post('project_id')),
					'total_cost' => trim($this->input->post('total_cost')),
					'remark' => trim($this->input->post('remark')),
					'status' => 1,
					'created_by' => $this->user_name,
					'created_dt' => date('Y-m-d H:i:s'),
				);

				$inserted_id = $this->master_model->insertRecord("nabcons_nefs_miscellaneouscost",$insert_data);
				

				$last_id =  $this->db->insert_id();

				$miscellaneous_costArr = array_filter($_POST['miscellaneous_cost']);
				$sub_elementsArr = array_filter($_POST['sub_elements']);
				$unitArr = array_filter($_POST['unit']);
				$noArr = array_filter($_POST['no']);
				$unit_costArr = array_filter($_POST['unit_cost']);
				$quantityArr = array_filter($_POST['quantity']);
				$INRArr = array_filter($_POST['INR']);

				// echo '<pre>';
				// print_r($miscellaneous_costArr);
				// die;

				foreach ($miscellaneous_costArr as $key => $value) {
					//echo '<pre>';
					//echo $main_objectiveArr[0];
					//die;

					$insertdtl_data = array(
						'misc_id' => $last_id,
						'miscellaneous_cost' => $miscellaneous_costArr[$key],
						'sub_elements' => $sub_elementsArr[$key],
						'unit' => $unitArr[$key],
						'no' => $noArr[$key],
						'unit_cost' => $unit_costArr[$key],
						'quantity' => $quantityArr[$key],
						'INR' => $INRArr[$key],
						'created_by' => $this->user_name,
						'created_dt' => date('Y-m-d H:i:s')
					);

					$inserted_id = $this->master_model->insertRecord("nabcons_nefs_miscellaneous_dtl",$insertdtl_data);

				}
				

				$logs_data = array(
					'logs_title' => 'Add'.$this->module_title,
					'logs_description' => serialize($insert_data),
					'logs_emp_id' =>$this->user_id,  
					'ip_address' => $this->ip,
					'log_type' => "Add",
					'log_created_on' => date('Y-m-d H:i:s')
				);

				$this->master_model->insertRecord("logs_master",$logs_data);

				$this->session->set_flashdata('success_message','Miscellaneous Details Added Successfully');

				//redirect($this->module_url_path);
				// /redirect('webmanager/Nefs/index/'.$project_id);
				//$this->load->view('admin/layout/admin_combo',$this->data);
			}
		}

		$miscellaneous_cost_info = $this->master_model->getRecords("nabcons_nefs_miscellaneouscost",array('project_id'=>$project_id));
        if(!empty($miscellaneous_cost_info))
        {
        	$miscellaneous_cost_details = $this->master_model->getRecords("nabcons_nefs_miscellaneous_dtl",array('misc_id'=>$miscellaneous_cost_info[0]['misc_id']));
        }
        else {
        	$miscellaneous_cost_details = '';
        }
        
        $main_element = $this->master_model->getRecords("nabcons_costing_schedule_main_element",array('costing_schedule_type'=>'miscellaneous'));
        $sub_element = $this->master_model->getRecords("nabcons_costing_schedule_sub_elements");
        $sub_element=array();
        
        $this->data['main_element'] = $main_element;
        $this->data['sub_element'] = $sub_element;
        // echo "<pre>";
        // print_r($miscellaneous_cost_details);die;
        $this->data['miscellaneous_cost_info'] = $miscellaneous_cost_info;
        $this->data['miscellaneous_cost_details'] = $miscellaneous_cost_details;
		$this->data['page_title']      = "Miscellaneous Cost";
		$this->data['project_id']	   = $project_id; 
		$this->data['menu']	   = 'misc'; 
		$this->data['view_content']  = $this->module_view_folder."miscellaneous_cost";
		$this->data['middle_content']  = $this->module_view_folder."process";
		$this->session->set_flashdata('');
		$this->load->view('admin/layout/admin_combo',$this->data);
	}*/

	//===========miscellaneous_cost

	public function miscellaneous_cost($project_id = NULL)
	{
	    if($project_id == NULL || !$project_id){
			redirect(base_url().'webmanager/NEFS_Project'); 
		}
		$this->vertical_validation($project_id);
		
		$main_element = $this->master_model->getRecords("nabcons_costing_schedule_main_element",array('costing_schedule_type'=>'miscellaneous'));
        $sub_element = $this->master_model->getRecords("nabcons_costing_schedule_sub_elements");
        $sub_element=array();
        $sub_elementNew = $this->master_model->getRecords("nabcons_costing_schedule_sub_elements");

		
		$record = array();
		//$this->db->order_by('main_element_id asc');
		$this->db->join("nabcons_nefs_miscellaneouscost", 'nabcons_nefs_miscellaneous_dtl.misc_id=nabcons_nefs_miscellaneouscost.misc_id');
		//$this->db->join("nabcons_costing_schedule_main_element", 'nabcons_reimbursable_cost_details.main_element_id=nabcons_costing_schedule_main_element.main_id');
		$record = $this->master_model->getRecords("nabcons_nefs_miscellaneous_dtl",array('nabcons_nefs_miscellaneouscost.project_id'=>$project_id),array('nabcons_nefs_miscellaneous_dtl.*'));
// 		print_r($record);
// 		exit;
		//$main_obj_rec = array(1 => "Desk Review & Survey Tools", 2 => "Field Survey", 3 => "Data Analysis", 4 => "Report Writing");
		
		$arr_data = $this->master_model->getRecords('nabcons_projects',array('id'=>$project_id));
        $this->data['arr_data']       = $arr_data;
        
		$this->data['sub_elementNew'] = $sub_elementNew;
        $this->data['record']   			 = $record;  
		//$this->data['main_obj_rec']   		 = $main_obj_rec;        
		$this->data['main_element']      	     = $main_element;
		$this->data['sub_element']      	     = $sub_element;

		$this->data['page_title']      	     = "Miscellaneous Cost";
		$this->data['project_id']	         = $project_id; 
		$this->data['menu']	   = 'misc';
		$this->data['view_content']          = $this->module_view_folder."miscellaneous_cost";
		$this->data['middle_content']        = $this->module_view_folder."process";
		$this->session->set_flashdata('');
		$this->load->view('admin/layout/admin_combo',$this->data);
	}

	public function save_miscellaneous_cost(){
		$error = false; 
		$errors = array();
		$message = "";
		
		
		$project_id = $this->input->post('project_id');
		
		$record = $this->master_model->getRecords("nabcons_nefs_miscellaneouscost",array('project_id'=>$project_id, 'is_deleted'=>0));
		$exist_ids = array();
		if(!empty($record)){
			$exist_ids = array_column($record, 'id'); 
		}

		
// 		$hidden_ids = $this->input->post('hidden_id');
// 		$submitted_ids = array_column($hidden_ids, 'value'); 
		
		//$removed_ids = array_diff($exist_ids, $submitted_ids);  
		
		$main_element_id = $this->input->post('main_element_id');
		$sub_elements = $this->input->post('sub_elements');
		$units = $this->input->post('units');
		$units_cost = $this->input->post('units_cost');
		$quantity = $this->input->post('quantity');
		$inr = $this->input->post('inr');
		$remark = $this->input->post('remark');
		
		$this->db->trans_begin(); 
// 		$post = $this->input->post();  
// 		print_r($post);
//     exit;
		$this->master_model->deleteRecord('nabcons_nefs_miscellaneouscost','project_id',$project_id);
        $this->master_model->deleteRecord('nabcons_nefs_miscellaneous_dtl','project_id',$project_id);
		
		for($i = 0; $i < count($main_element_id); $i++){
			//if(!$main_element_id[$i]['value']){
				//$error = true; 
				//$errors['div-activity'][] = "Please enter main objective";  
			//}
			

			//===
			if(!$sub_elements[$i]['value']){
				$error = true; 
				$errors['div-activity'][] = "Please enter sub objective";  
			}
			if(!$units[$i]['value'] and $units[$i]['value']!=0){
				$error = true; 
				$errors['div-activity'][] = "Please enter unit";  
			}
			if(!$quantity[$i]['value'] and $quantity[$i]['value']!=0){
				$error = true; 
				$errors['div-activity'][] = "Please enter quantity";  
			}
			if(!$inr[$i]['value'] and $inr[$i]['value']!=0){
				$error = true; 
				$errors['div-activity'][] = "Please enter total cost";  
			}
			if(!$units_cost[$i]['value'] and $units_cost[$i]['value']!=0){
				$error = true; 
				$errors['div-activity'][] = "Please unit cost";  
			}
			
			if($error == false)
			{

				



				if($main_element_id[$i]['value']!='')
				{
				 	//$main_obj = $main_element_id[$i]['value'];	
				 	$record_main = $this->master_model->getRecords("nabcons_nefs_miscellaneouscost",array('project_id'=>$project_id));
				 	if(count($record_main)>0)
				 	{
				 		$main_obj = $record_main[0]['misc_id'];
				 	}
				 	else
				 	{
				 		$main_arr = array('project_id'=>$project_id);
				 		$this->master_model->insertRecord("nabcons_nefs_miscellaneouscost",$main_arr);
				 		$main_obj = $this->db->insert_id();
				 	}

				}
				

					$main_element_idNew=$main_element_id[$i]['value'];
						$sub_elementsNew=$sub_elements[$i]['value'];				
					$record_mainNewOne = $this->master_model->getRecords("nabcons_nefs_miscellaneous_dtl",array(
									  'main_element_id' => $main_element_idNew,
									  'sub_elements' => $sub_elementsNew));
				 	/*if(count($record_mainNewOne)>0)
				 	{
				 	    $activity_arrUpdate = array(
									  'quantity' => $quantity[$i]['value'],
									  'units_cost' => $units_cost[$i]['value'],
									  'units' => $units[$i]['value'],
									  'inr' => $inr[$i]['value']
									);
									
						$wherearray=array('reimbursable_cost_id' => $main_obj,
									  'main_element_id' =>$main_element_idNew ,
									  'sub_elements' =>$sub_elementsNew );	
				 	    $log_type = "Update";
    					$activity_arr['updated_date'] = date('Y-m-d H:i:s');
    					$activity_arr['updated_by_id'] = $this->user_id; 
    				// 	 $this->db->where($wherearray);
        //                 $this->db->update('nabcons_reimbursable_cost_details',$activity_arrUpdate);
    					$update = $this->master_model->updateRecord('nabcons_reimbursable_cost_details',$activity_arrUpdate,$wherearray);
				 	}
				 	else
				 	{*/
				 		if($main_element_id[$i]['value']!='') $mainid=$main_element_id[$i]['value'];

				 	    $activity_arr = array('misc_id' => $main_obj,
									  'main_element_id' => $mainid,
									  'sub_elements' => $sub_elements[$i]['value'],
									  'quantity' => $quantity[$i]['value'],
									  'units_cost' => $units_cost[$i]['value'],
									  'units' => $units[$i]['value'],
									  'inr' => $inr[$i]['value'],
									  'remark' => $remark[$i]['value'],
									  'project_id' => $project_id
									);
									
				 		$log_type = "Add";
    					//$activity_arr['project_id'] = $project_id;
    					$activity_arr['	created_dt'] = date('Y-m-d H:i:s');
    					$activity_arr['created_by'] = $this->user_id; 
    					$inserted_id = $this->master_model->insertRecord("nabcons_nefs_miscellaneous_dtl",$activity_arr);

				 	//}

                
				
									
				
				// if(isset($hidden_ids[$i]) && $hidden_ids[$i]['value'] > 0){// record exists : update
				// // 	$log_type = "Update";
				// // 	$activity_arr['updated_date'] = date('Y-m-d H:i:s');
				// // 	$activity_arr['updated_by_id'] = $this->user_id; 
				// // 	$update = $this->master_model->updateRecord('nabcons_reimbursable_cost_details',$activity_arr,array('id' => $hidden_ids[$i]['value']));
					
				// }else{// insert
				// 	$log_type = "Add";
				// 	//$activity_arr['project_id'] = $project_id;
				// 	$activity_arr['added_date'] = date('Y-m-d H:i:s');
				// 	$activity_arr['added_by_id'] = $this->user_id; 
				// 	$inserted_id = $this->master_model->insertRecord("nabcons_reimbursable_cost_details",$activity_arr);

				// }

				//echo '>>'.$this->db->last_query();exit;
				
				$logs_data = array(
						'logs_title' => $log_type.' '.$this->module_title,
						'logs_description' => serialize($activity_arr),
						'logs_emp_id' =>$this->user_id,  
						'ip_address' => $this->ip,
						'log_type' => $log_type,
						'log_created_on' => date('Y-m-d H:i:s')
					);

					$this->master_model->insertRecord("logs_master",$logs_data);
									
			}  
		}
		
// 		if($error == false && !empty($removed_ids)){ 
// 			$removed_id = implode(',',$removed_ids); 
// 			//delete 
// 			$delete = $this->master_model->updateRecord('nabcons_reimbursable_cost_details',array("is_deleted" => 1),'id in ('.$removed_id.')');
// 			//echo $this->db->last_query();exit;
// 		} 
		
		if ($this->db->trans_status() === FALSE || $error){
			$this->db->trans_rollback();
			if($error){
				$message = "Please enter correct details!";
			}else{
				$message = "Something went wrong!";
			}
			$status = "error";	 
		}else{
			$this->db->trans_commit();
			$status = "success";
			$message = "Miscellaneous cost details submitted successfully.";
			$this->session->set_flashdata('success_message',$message);
		}

		 
		$json = array(
                'status' => $status,
                'message' => $message,
				'errors' => $errors
            );
		$this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($json));
			
		
	}



	public function project_summary($project_id=NULL)
	{
        if($project_id == NULL || !$project_id){
			redirect(base_url().'webmanager/NEFS_Project'); 
		}	    
	    $this->vertical_validation($project_id);
	    
	    $arr_data = $this->master_model->getRecords('nabcons_projects',array('id'=>$project_id));
	    
	    if(isset($_POST['submit']) || isset($_POST['save_as_draft']))
	    {
	    
		$this->form_validation->set_rules('contingency_percent', 'Contingency %', 'required');	
		$this->form_validation->set_rules('institutional_percent', 'Institutional %', 'required');
		$this->form_validation->set_rules('grand_total_gst', 'Total Amount GST %', 'required');	
		$this->form_validation->set_rules('grand_weightage_gst', 'Weightage GST %', 'required');
		if($this->form_validation->run() == TRUE)
		{
			$project_rec = $this->master_model->getRecord("nabcons_nefs_projectsumm",array('project_id'=>$project_id,'is_deleted'=>0));
			
			//$this->form_validation->set_rules('total_staff', 'Total Staff', 'required');		
			//$this->form_validation->set_rules('finaltotal', 'Total', 'required');	

			
			//if ($this->form_validation->run() == TRUE )
			//{
				$data_arr = array(
					'project_id'    => trim($this->input->post('project_id')),
					'renumeration'  => trim($this->input->post('renum_total_amt')).'|'.trim($this->input->post('renum_weightage')),
					'reimbursable'  => trim($this->input->post('reimb_total_amt')).'|'.trim($this->input->post('reimb_weightage')),
					'miscellaneous' => trim($this->input->post('misc_total_amt')).'|'.trim($this->input->post('misc_weightage')),
					'contingency'   => trim($this->input->post('cont_total_amt')).'|'.trim($this->input->post('cont_weightage')),
					'institutional' => trim($this->input->post('inst_total_amt')).'|'.trim($this->input->post('inst_weightage')),
					'total_amount'  => trim($this->input->post('total_amt')).'|'.trim($this->input->post('total_weightage')),
					'weightage'     => trim($this->input->post('weightage_amt')).'|'.trim($this->input->post('weightage')),
					'grand_total'   => trim($this->input->post('grand_total')).'|'.trim($this->input->post('grand_weightage')),
					'grand_total_gst'   => trim($this->input->post('grand_total_gst')),
					'grand_weightage_gst'   => trim($this->input->post('grand_weightage_gst')),
					'remark'        => trim($this->input->post('remark')),
					'contingency_percent' => trim($this->input->post('contingency_percent')),
					'institutional_percent' => trim($this->input->post('institutional_percent'))
				);
				
				if($project_rec && $project_rec['summ_id'] > 0){
					$data_arr['updated_by'] = $this->user_name;
					$data_arr['updated_dt'] = date('Y-m-d H:i:s');
					$this->master_model->updateRecord("nabcons_nefs_projectsumm",$data_arr,array('summ_id'=>$project_rec['summ_id']));	
				}else{
					$data_arr['created_by'] = $this->user_name;
					$data_arr['created_dt'] = date('Y-m-d H:i:s');
					$inserted_id = $this->master_model->insertRecord("nabcons_nefs_projectsumm",$data_arr);
				}

				
			

				$logs_data = array(
					'logs_title' => 'Add'.$this->module_title,
					'logs_description' => serialize($data_arr),
					'logs_emp_id' =>$this->user_id,  
					'ip_address' => $this->ip,
					'log_type' => "Add",
					'log_created_on' => date('Y-m-d H:i:s')
				);

				$this->master_model->insertRecord("logs_master",$logs_data);
				
				if($this->input->post('save_as_draft')!='')
                {
                  $assign_flag = array(
                    'final_submit' => 0
                  );

                  $this->master_model->updateRecord("nabcons_projects",$assign_flag,array('id'=>$project_id));
                }
                if($this->input->post('submit')!='')
                {
                   $assign_flag = array(
                    'final_submit' => 1,
                    'vertical_status'=>'Pending',
                    'created_at'=>date('Y-m-d H:i:s')
                  );
                  $this->master_model->updateRecord("nabcons_projects",$assign_flag,array('id'=>$project_id));    
                    
                  if($arr_data[0]['send_email']==0)
                  {
                        //send email to user
                        $dept_info = $this->master_model->getRecords("nabcons_employee_master",array('id'=>$this->session->userdata('nabcons_id')));
    	                $current_dept = $dept_info[0]['department'];
    	                
    	                if($current_dept!='' and $current_dept!=null)
    	                {
        	                $this->db->where('title ="'.$current_dept.'" ');
                            $corpo_dept_data  = $this->master_model->getRecords('nabcons_dept_master');
                            $vertical_head = $corpo_dept_data[0]['vertical_head'];
                            
                            
                            $result_e = $this->master_model->getRecord('nabcons_employee_master',array('id'=>$arr_data[0]['created_by']));
                            $result_vertical_head = $this->master_model->getRecord('nabcons_employee_master',array('emp_id'=>$vertical_head));
                            
                            if($result_e and $vertical_head!='')
                            {
                                $msg = "Dear ".$result_vertical_head['full_name'].", <br> 
            							 
            							You have new request for NEFS project approval. <br><br>
            							<table>
            							<tr>
            							<td>Project Name:</td><td>".$arr_data[0]['name']."</td></tr>
            							<tr><td>Requested by:</td><td>".$result_e['full_name']."</td></tr>
            							</table><br>
            						
            							Thanks and Regards,<br>
            							NABCONS";
                			   
                    			$info_arr = array('from'=>$this->config->item('from_email'),
                              				'to'=>$result_vertical_head['email'],
                              				'subject'=> 'NABCONS - Request for NEFS Approval',
                              				'message'=>$msg); 
                                $this->emailsending->sendmail($info_arr);
                                
                                $assign_flagz = array(
                                    'send_email'=> 1
                                );
                                $this->master_model->updateRecord("nabcons_projects",$assign_flagz,array('id'=>$project_id));
                                
                            }
    	                }
                        //send email end                      
                  }
                  
                }
				
				

				$this->session->set_flashdata('success_message','Project summary details submitted successfully.');

			//}
		}
	}
	
    	$arr_data = $this->master_model->getRecords('nabcons_projects',array('id'=>$project_id));
        $this->data['arr_data']       = $arr_data;
		
		$this->data['page_title']      = "Project Summary";
		$this->data['project_id']	   = $project_id; 
		$this->data['menu']	   = 'prj_summ'; 
		$this->data['view_content']  = $this->module_view_folder."project_summary";
		$this->data['active']	   = 'yes';
		$this->session->set_flashdata('');
		$this->data['middle_content']  = $this->module_view_folder."process";

		$project_summ_info = $this->master_model->getRecords("nabcons_nefs_projectsumm",array('project_id'=>$project_id,'is_deleted'=>0));
 
		if(!empty($project_summ_info)){
			$contingency = $project_summ_info[0]['contingency'];
			if($contingency){
				 $contingency_split = explode('|',$contingency);
                 $project_summ_info[0]['contingency_total'] =  $contingency_split[0];
                 $project_summ_info[0]['contingency_weightage'] =  $contingency_split[1];
			} 
			$institutional = $project_summ_info[0]['institutional'];
			if($institutional){
				 $institutional_split = explode('|',$institutional);
                 $project_summ_info[0]['institutional_total'] =  $institutional_split[0];
                 $project_summ_info[0]['institutional_weightage'] =  $institutional_split[1];
			} 
			$this->data['project_summ_info'] = $project_summ_info;
			
			//===
			$renum = $this->master_model->getRecords("nabcons_nefs_renumeration_dtl",array('project_id'=>$project_id),array('sum(total) as total'));
			$reimb = $this->master_model->getRecords("nabcons_reimbursable_cost_details",array('project_id'=>$project_id),array('sum(inr) as total_cost'));
			$misc = $this->master_model->getRecords("nabcons_nefs_miscellaneous_dtl",array('project_id'=>$project_id),array('sum(inr) as total_cost'));
			$this->data['renum']  = $renum;
			$this->data['reimb']  = $reimb;
			$this->data['misc']  = $misc;

			
		}
		else{

			/*$renum = $this->master_model->getRecords("nabcons_nefs_renumerationcost",array('project_id'=>$project_id));
			$reimb = $this->master_model->getRecords("nabcons_reimbursable_cost",array('project_id'=>$project_id));
			$misc = $this->master_model->getRecords("nabcons_nefs_miscellaneouscost",array('project_id'=>$project_id));
			$this->data['renum']  = $renum;
			$this->data['reimb']  = $reimb;
			$this->data['misc']  = $misc;   */

			$renum = $this->master_model->getRecords("nabcons_nefs_renumeration_dtl",array('project_id'=>$project_id),array('sum(total) as total'));
			$reimb = $this->master_model->getRecords("nabcons_reimbursable_cost_details",array('project_id'=>$project_id),array('sum(inr) as total_cost'));
			$misc = $this->master_model->getRecords("nabcons_nefs_miscellaneous_dtl",array('project_id'=>$project_id),array('sum(inr) as total_cost'));
			$this->data['renum']  = $renum;
			$this->data['reimb']  = $reimb;
			$this->data['misc']  = $misc;


		}
       
        $this->load->view('admin/layout/admin_combo',$this->data);
	}
	
	public function copy_project_old($project_id = NULL){
		if(!$project_id || $project_id>0){
			redirect(base_url().'webmanager/NEFS_Project'); 
		}
		 if($project_id > 0) {
			 //Related tables
			/*$project = $this->master_model->insertRecord('nabcons_projects',$arr_insert);
			$staff_loading_chart_id = $this->master_model->insertRecord('nabcons_project_staff_loading_chart',$arr_insert);
			$staff_loading_chart_details_id = $this->master_model->insertRecord("nabcons_project_staff_loading_chart_details",$inserted_multiple_data); // multiple
			
			$inserted_id = $this->master_model->insertRecord("nabcons_nefs_activityChart",$insert_data);
			$inserted_id = $this->master_model->insertRecord("nabcons_nefs_activityChart_dtl",$insertdtl_data);
			
			$staff_loading_chart_id = $this->master_model->insertRecord('nabcons_project_staff_loading_chart',$arr_insert);
			$staff_loading_chart_details_id = $this->master_model->insertRecord("nabcons_project_staff_loading_chart_details",$inserted_multiple_data);
			
			$inserted_id = $this->master_model->insertRecord("nabcons_nefs_renumerationcost",$insert_data);
			$inserted_id = $this->master_model->insertRecord("nabcons_nefs_renumeration_dtl",$insertdtl_data);
			
			$staff_loading_chart_id = $this->master_model->insertRecord('nabcons_reimbursable_cost',$arr_insert);
			$staff_loading_chart_details_id = $this->master_model->insertRecord("nabcons_reimbursable_cost_details",$inserted_multiple_data);
			
			$inserted_id = $this->master_model->insertRecord("nabcons_nefs_miscellaneouscost",$insert_data);
			$inserted_id = $this->master_model->insertRecord("nabcons_nefs_miscellaneous_dtl",$insertdtl_data);
			
			$inserted_id = $this->master_model->insertRecord("nabcons_nefs_projectsumm",$data_arr);*/
 
    		$p_id = $this->master_model->DuplicateRecord('projects', 'id', $project_id); 
			
			if($p_id){
				redirect(base_url().'webmanager/nefs/activity_chart/'.$p_id); 
			}
		 }else{
			 redirect(base_url().'webmanager/NEFS_Project'); 
		 }
	}
	
	public function copy_project($project_id = NULL){
		if(!$project_id ){
		    
			redirect(base_url().'webmanager/NEFS_Project'); 
		}
		$this->vertical_validation($project_id);
		 if($project_id > 0) {

		 	$dept_info = $this->master_model->getRecords("nabcons_employee_master",array('id'=>$this->session->userdata('nabcons_id')));
    		$current_dept = $dept_info[0]['department'];
			 
			$project_data = $this->master_model->getRecord("nabcons_projects",array('id'=>$project_id));
    		
            $this->db->query("INSERT INTO nabcons_projects (`name`, `type`, `duration_details`, `other_duration_details`, `status`, `created_at`, `created_by`,department)
            SELECT 'Copy_".$project_data['name']."', `type`, `duration_details`, `other_duration_details`, `status`, '".date('Y-m-d H:i:s')."', '".$this->session->userdata('nabcons_id')."','".$current_dept."' FROM nabcons_projects where id='".$project_id."'");
    		$p_id = $this->db->insert_id();
    		
    		//nabcons_nefs_activity_chart
    		$this->db->query("INSERT INTO nabcons_nefs_activity_chart (`project_id`, `main_objective`, `sub_objective`, `unit`, `quantity`, `remark`, `total`, `start_date`, `end_date`, `is_active`, `added_date`, `added_by_id`, `updated_date`, `updated_by_id`, `is_deleted`, `deleted_date`, `deleted_by_id`)
            SELECT '".$p_id."', `main_objective`, `sub_objective`, `unit`, `quantity`, `remark`, `total`, `start_date`, `end_date`, `is_active`, `added_date`, `added_by_id`, `updated_date`, `updated_by_id`, `is_deleted`, `deleted_date`, `deleted_by_id` FROM nabcons_nefs_activity_chart where project_id='".$project_id."'");
    		
    		//nabcons_project_staff_loading_chart
    		$this->db->query("INSERT INTO nabcons_project_staff_loading_chart (`total_days_home`, `total_days_field`, `renumeration`, `remarks`, `project_id`, `created_at`, `created_by`)
            SELECT `total_days_home`, `total_days_field`, `renumeration`, `remarks`, '".$p_id."', '".date('Y-m-d H:i:s')."', '".$this->session->userdata('nabcons_id')."' FROM nabcons_project_staff_loading_chart where project_id='".$project_id."'");
    		$loading_chart_id = $this->db->insert_id();
    		
    		
    		//nabcons_project_staff_loading_chart_details
    		$this->db->query("INSERT INTO nabcons_project_staff_loading_chart_details (`project_staff_loading_chart_id`, `project_id`, `main_objective`, `type`, `name`, `position`, `work_type`, `from_date`, `to_date`, `days_home`, `days_field`, `unit`, `total`, `remark`)
            SELECT '".$loading_chart_id."', '".$p_id."', `main_objective`, `type`, `name`, `position`, `work_type`, `from_date`, `to_date`, `days_home`, `days_field`, `unit`, `total`, `remark` FROM nabcons_project_staff_loading_chart_details where project_id='".$project_id."'");
    		
    		
    		//nabcons_reimbursable_cost
    		$this->db->query("INSERT INTO nabcons_reimbursable_cost (`total_cost`, `remarks`, `project_id`, `is_deleted`, `created_at`, `created_by`)
            SELECT `total_cost`, `remarks`, '".$p_id."', `is_deleted`, '".date('Y-m-d H:i:s')."', '".$this->session->userdata('nabcons_id')."' FROM nabcons_reimbursable_cost where project_id='".$project_id."'");
            $reimbursable_cost_id = $this->db->insert_id();
    		
    		//nabcons_reimbursable_cost_details
    		$this->db->query("INSERT INTO nabcons_reimbursable_cost_details (`project_id`, `reimbursable_cost_id`, `main_element_id`, `sub_elements`, `keys`, `units`, `units_cost`, `quantity`, `inr`, `remark`, `added_by_id`, `updated_by_id`, `is_deleted`, `added_date`, `updated_date`)
            SELECT '".$p_id."', '".$reimbursable_cost_id."', `main_element_id`, `sub_elements`, `keys`, `units`, `units_cost`, `quantity`, `inr`, `remark`, `added_by_id`, `updated_by_id`, `is_deleted`, `added_date`, `updated_date` FROM nabcons_reimbursable_cost_details where project_id='".$project_id."'");
    		
    		
    		//nabcons_nefs_miscellaneouscost
    		$this->db->query("INSERT INTO nabcons_nefs_miscellaneouscost (`project_id`, `total_cost`, `remark`, `status`, `created_by`, `created_dt`, `is_deleted`)
            SELECT '".$p_id."', `total_cost`, `remark`, `status`, '".$this->session->userdata('nabcons_id')."', '".date('Y-m-d H:i:s')."', `is_deleted` FROM nabcons_nefs_miscellaneouscost where project_id='".$project_id."'");
    		$m_id = $this->db->insert_id();
    		
    		//nabcons_nefs_miscellaneous_dtl
    		$this->db->query("INSERT INTO nabcons_nefs_miscellaneous_dtl (`misc_id`, `project_id`, `main_element_id`, `sub_elements`, `units`, `no`, `units_cost`, `quantity`, `inr`, `remark`, `created_by`, `created_dt`)
            SELECT '".$m_id."', '".$p_id."', `main_element_id`, `sub_elements`, `units`, `no`, `units_cost`, `quantity`, `inr`, `remark`, '".$this->session->userdata('nabcons_id')."', '".date('Y-m-d H:i:s')."' FROM nabcons_nefs_miscellaneous_dtl where project_id='".$project_id."'");
    		
    		
    		//nabcons_nefs_projectsumm
    		$this->db->query("INSERT INTO nabcons_nefs_projectsumm (`project_id`, `renumeration`, `reimbursable`, `miscellaneous`, `contingency`, `institutional`, `total_amount`, `weightage`, `grand_total`, `grand_total_gst`, `grand_weightage_gst`, `remark`, `contingency_percent`, `institutional_percent`, `is_deleted`, `created_by`, `created_dt`, `updated_by`, `updated_dt`, `deleted_by`, `deleted_dt`)
            SELECT '".$p_id."', `renumeration`, `reimbursable`, `miscellaneous`, `contingency`, `institutional`, `total_amount`, `weightage`, `grand_total`, `grand_total_gst`, `grand_weightage_gst`, `remark`, `contingency_percent`, `institutional_percent`, `is_deleted`, '".$this->session->userdata('nabcons_id')."', '".date('Y-m-d H:i:s')."', `updated_by`, `updated_dt`, `deleted_by`, `deleted_dt` FROM nabcons_nefs_projectsumm where project_id='".$project_id."'");
    		
    		
    		//nabcons_nefs_renumerationcost
    		$this->db->query("INSERT INTO nabcons_nefs_renumerationcost (`project_id`, `image`, `total_days_home`, `total_days_field`, `rem_rate`, `total`, `status`, `created_by`, `created_dt`)
            SELECT '".$p_id."', `image`, `total_days_home`, `total_days_field`, `rem_rate`, `total`, `status`, '".$this->session->userdata('nabcons_id')."', '".date('Y-m-d H:i:s')."' FROM nabcons_nefs_renumerationcost where project_id='".$project_id."'");
    		$renumeration_id =  $this->db->insert_id();
    		
    		//nabcons_nefs_renumeration_dtl
    		$this->db->query("INSERT INTO nabcons_nefs_renumeration_dtl (`renumeration_id`, `staff_loading_id`, `project_id`, `main_objective`, `qty`, `rate`, `total`, `type`, `name`, `position`, `type1`, `created_by`, `created_dt`)
            SELECT '".$renumeration_id."',  `staff_loading_id`, '".$p_id."', `main_objective`, `qty`, `rate`, `total`, `type`, `name`, `position`, `type1`, '".$this->session->userdata('nabcons_id')."', '".date('Y-m-d H:i:s')."' FROM nabcons_nefs_renumeration_dtl where project_id='".$project_id."'");
    		
    		
    		//nabcons_nefs_renumeration_dtl
    		$project_staff_data = $this->master_model->getRecords("nabcons_project_staff_loading_chart_details",array('project_id'=>$p_id));
    		$exist_ids = array_column($project_staff_data, 'id'); 
    		
    		$renumeration_datax = $this->master_model->getRecords("nabcons_nefs_renumeration_dtl",array('project_id'=>$p_id));
    		$i=0;
    		foreach($renumeration_datax as $renumeration_data)
    		{
    		    $this->master_model->updateRecord("nabcons_nefs_renumeration_dtl",array('staff_loading_id'=>$exist_ids[$i]),array('id'=>$renumeration_data['id']));
    		    $i++;
    		}
			
			if($p_id){
				redirect(base_url().'webmanager/NEFS_Project/edit/'.$p_id); 
			}
		 }else{
		     
			 redirect(base_url().'webmanager/NEFS_Project'); 
		 }
	}

	

	/*public function annual_increament_salary()
	{
		$totPayment=0;
		if(!empty($this->input->post("qty"))) 
		{
			if($this->input->post("unit")=='month')
			{
				$val = $this->input->post("qty").' month';
				$end_data =  date('Y-m-d',strtotime(' + '.$val.''));	
			}
			elseif($this->input->post("unit")=='year')
			{
				$val = $this->input->post("qty").' year';
				$end_data = date('Y-m-d',strtotime(' + '.$val.''));
			}
			elseif($this->input->post("unit")=='week')
			{
				$val = $this->input->post("qty").' week';
				$end_data = date('Y-m-d',strtotime(' + '.$val.''));
			}
			else
			{
				$end_data = date('Y-m-d',strtotime(' + '.$this->input->post("qty").' days'));
			}

			$unit = $this->input->post("unit");
			$qty = $this->input->post("qty");
			$rate = $this->input->post("rate");
			$annual_increament = $this->input->post("annual_increament");


			$date1 = date_create(date('Y-m-d'));
			$date2 = date_create($end_data);

			//difference between two dates
			$diff = date_diff($date1,$date2);

			//count days
			$no_of_days = $diff->format("%a");

			if($no_of_days>0)
			{
				//$multi = floor($no_of_days/365);
				$multi = number_format(($no_of_days/365),2);
			}
			
			$salaryinc = $rate/100*$annual_increament;
			$bonus = $salaryinc*$multi;
			$totPayment = $rate+$bonus;
			

		}
		echo $totPayment;
	}*/

	public function annual_increament_salary()
	{
		$totPayment=0;
		if(!empty($this->input->post("qty"))) 
		{
			if($this->input->post("unit")=='month')
			{
				$val = $this->input->post("qty").' month';
				$end_data =  date('Y-m-d',strtotime(' + '.$val.''));	
			}
			elseif($this->input->post("unit")=='year')
			{
				$val = $this->input->post("qty").' year';
				$end_data = date('Y-m-d',strtotime(' + '.$val.''));
			}
			elseif($this->input->post("unit")=='week')
			{
				$val = $this->input->post("qty").' week';
				$end_data = date('Y-m-d',strtotime(' + '.$val.''));
			}
			else
			{
				$end_data = date('Y-m-d',strtotime(' + '.$this->input->post("qty").' days'));
			}

			$unit = $this->input->post("unit");
			$qty = $this->input->post("qty");
			$rate = $this->input->post("rate");
			$annual_increament = $this->input->post("annual_increament");


			$ts1 = strtotime(date('Y-m-d'));
			$ts2 = strtotime($end_data);

			$year1 = date('Y', $ts1);
			$year2 = date('Y', $ts2);

			$month1 = date('m', $ts1);
			$month2 = date('m', $ts2);

			$months = (($year2 - $year1) * 12) + ($month2 - $month1);

			//echo '>>'.$months;exit;
			$monthsalaryinc=0;
			for($i=0;$i<$months;$i++)
			{
				if ($i % 12 == 0 && $i!=0) 
				{
				  $salaryinc = $rate/100*$annual_increament;
				  $monthsalaryinc = $salaryinc/12;
				}
				$totPayment = $monthsalaryinc+$totPayment;
			}
		}
		$totPayment = $totPayment+$rate;
		echo round($totPayment); //, 0, '.', ''
	}

	public function getEndDate()
	{
		if(!empty($this->input->post("start_date")) && !empty($this->input->post("val"))) 
		{
			if($this->input->post("unit")=='month')
			{
				$val = $this->input->post("val").' month';
				echo date('Y-m-d',strtotime($this->input->post("start_date"). ' + '.$val.''));	
			}
			elseif($this->input->post("unit")=='year')
			{
				$val = $this->input->post("val").' year';
				echo date('Y-m-d',strtotime($this->input->post("start_date"). ' + '.$val.''));
			}
			else
			{
				echo date('Y-m-d',strtotime($this->input->post("start_date"). ' + '.$this->input->post("val").' days'));
			}
		}
	}


	public function getMainCategory()
	{
		$resp='';
		if(!empty($this->input->post("keyword"))) 
		{
			$this->db->where('name LIKE "%'.$this->input->post("keyword").'%" ');
			$result = $this->master_model->getRecords("nabcons_nefs_main_objective");
			if(!empty($result)) 
			{
				$resp.='<ul id="country-list">';
		
				foreach($result as $res) 
				{
					$resp.='<li onClick="selectCountry(&apos;'.$res["name"].'&apos;,'.$this->input->post("id").');">'.$res["name"].'</li>';
				} 
				$resp.='</ul>';
			} 
		} 
		echo $resp;
	}


	
	public function getSubElement()
	{
		if(!empty($this->input->post("val"))) 
		{
		    $html='<option value="">-Select-</option>';
		    $html='';
		    $main_elements = $this->master_model->getRecord("nabcons_costing_schedule_main_element",array('main_element'=>$this->input->post("val")));
			$sub_elements = $this->master_model->getRecords("nabcons_costing_schedule_sub_elements",array('costing_element_id'=>$this->input->post("val"),'is_deleted'=>'0'));
			foreach($sub_elements as $sub_element)
			{
			    $html.='<option value="'.$sub_element['sub_elements_id'].'">'.$sub_element['sub_elements'].'</option>';
			}
			echo $html.'***'.count($sub_elements);
		}
	}
	
	public function getSubElementUnit()
	{
	    if(!empty($this->input->post("val"))) 
		{
			$sub_elements = $this->master_model->getRecords("nabcons_costing_schedule_sub_elements",array('sub_elements_id'=>$this->input->post("val")));
			foreach($sub_elements as $sub_element)
			{
			    $html=$sub_element['unit'];
			}
			echo $html;
		}
	    
	}
	
	public function vertical_validation($project_id='')
	{
	    if($project_id=='') redirect(base_url().'webmanager/NEFS_Project');
	    
	    //==========conditions
		$this->db->where('nabcons_projects.id',$project_id);
        $this->db->join("nabcons_employee_master", 'nabcons_projects.created_by=nabcons_employee_master.id');
        $arr_data_new = $this->master_model->getRecords('nabcons_projects','',array('nabcons_projects.*', 'nabcons_projects.department as dept'));
        
        if(count($arr_data_new)==0) redirect(base_url().'webmanager/NEFS_Project');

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

    	$created_at_after3months = date('Y-m-d',strtotime('+3 months '.$arr_data_new[0]['created_at']));
		
		if($arr_data_new[0]['created_by']==$this->session->userdata('nabcons_id') //or $this->session->userdata('nabcons_user_role')=='Admin'
        or (in_array($arr_data_new[0]['dept'],$assign_idepartments) and $arr_data_new[0]['final_submit']=="1") or 
        ($arr_data_new[0]['dept']==$current_dept and $arr_data_new[0]['vertical_status']=="Approve" and $created_at_after3months<=date('Y-m-d')) )
        {
        }
        else
        {
            $this->session->set_flashdata('error_message','Invalid Selection Of Record');
            redirect(base_url().'webmanager/NEFS_Project');
        }
		//=======conditions end
	}
	
	//=======generate excel
	
	function generate_excel($project_id='')
	{
	    if($project_id=='') redirect(base_url().'webmanager/NEFS_Project');
	    
	    $proj_data = $this->master_model->getRecords('nabcons_projects',array('id'=>$project_id));
	    $short_duration_array = array("CN" => "Concept Note", "DPR" => "DPR", "S" => "Surveys", "OTM" => "One Time Monitoring/ Evaluation Studies", "FS" => "Feasibility Study", "CB" => "Capacity Building /exposure visits/ Training Program", "O" => "Others");
        $long_duration_array = array("PMC" => "PMC", "PMA" => "PMA", "PMU" => "PMU", "CM" => "Concurrent Monitoring", "E" => "Evaluation", "T" => "TSA /CTSA/RSA", "U" => "Unit based projects /Verification", "MH" => "Manpower Hiring", "OTH" => "Others");
        $other_details = '';
        if($proj_data[0]['type']=='short')
        {
          if(array_key_exists($proj_data[0]['duration_details'],$short_duration_array))
          {
            $other_details = $short_duration_array[$proj_data[0]['duration_details']];
          }
        }
        if($proj_data[0]['type']=='long')
        {
          if(array_key_exists($proj_data[0]['duration_details'],$long_duration_array))
          {
            $other_details = $long_duration_array[$proj_data[0]['duration_details']];
          }
        }
	    
	    if($other_details == 'Others')
        {
          $other_details = $proj_data[0]['other_duration_details'];
        }
	    
        ini_set('memory_limit', '256M');
		$this->load->library("PHPExcel");
		$object = new PHPExcel();

		$object->setActiveSheetIndex(0);

		$table_columns = array("Main Objective","Sub Objective", "Start Date", "End Date", "Total","Unit");

		$column = 0;

		foreach($table_columns as $field)
		{
			$object->getActiveSheet()->setCellValueByColumnAndRow($column, 4, $field);
			$column++;
		}
        
        
        $this->db->join("nabcons_nefs_main_objective", 'nabcons_nefs_activity_chart.main_objective=nabcons_nefs_main_objective.id');
		$record = $this->master_model->getRecords("nabcons_nefs_activity_chart",array('project_id'=>$project_id, 'is_deleted'=>0),array('nabcons_nefs_activity_chart.*', 'nabcons_nefs_main_objective.name as mainname'));
		//$main_obj_rec = array(1 => "Desk Review & Survey Tools", 2 => "Field Survey", 3 => "Data Analysis", 4 => "Report Writing");
        
		$logs_data = $this->master_model->getRecords('nabcons_nefs_activity_chart',array('project_id'=>$project_id));
        
		$excel_row = 5;
        
		foreach($logs_data as $row)
		{
		    $this->db->where('id',$row['main_objective']);
		    $employ_data = $this->master_model->getRecords('nabcons_nefs_main_objective');
		    if(!empty($employ_data[0]['name']))
		    {
		        $main_name = $employ_data[0]['name'];
		    }
		    else
		    {
		        $main_name = '';
		    }
			$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $main_name);
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $row['sub_objective']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, date('d-m-Y',strtotime($row['start_date'])));
			$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, date('d-m-Y',strtotime($row['end_date'])));
			$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $row['total']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $row['unit']);
			
			$excel_row++;
		}
		//$object->getActiveSheet()->setCellValue('A1', 'Project Name: '.$proj_data[0]['name']);
		//$object->getActiveSheet()->mergeCells('A1:F1');
		
		$object->getActiveSheet()->setCellValue('A1', 'Project Name');
		$object->getActiveSheet()->setCellValue('A2', $proj_data[0]['name']);
		$object->getActiveSheet()->setCellValue('B1', 'Project Type');
		$object->getActiveSheet()->setCellValue('B2', ucfirst($proj_data[0]['type']));
		$object->getActiveSheet()->setCellValue('C1', 'Nature of Project');
		$object->getActiveSheet()->setCellValue('C2', $other_details);
		$object->getActiveSheet()->setCellValue('D1', 'Date');
		$object->getActiveSheet()->setCellValue('D2', date('d-m-Y',strtotime($proj_data[0]['created_at'])));
		
		
		/*$style = array(
            'alignment' => array(
                'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
            )
        );
        $object->getActiveSheet()->getStyle("A1:F1")->applyFromArray($style);*/
		
		$object->getActiveSheet()->getStyle('A1:D1')->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                 'rgb' => 'f5dfdf'
            )
        ));
        /*$object->getActiveSheet()->getStyle('A2:D2')->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                 'rgb' => 'f5dfdf'
            )
        ));*/
    
        $object->getActiveSheet()->getStyle('A4:F4')->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                 'rgb' => 'f5dfdf'
            )
        ));
		
		// Rename sheet
        $object->getActiveSheet()->setTitle('Activity Chart');
        
        ///start sheet 2
        // Create a new worksheet, after the default sheet
        $object->createSheet();
        
        // Add some data to the second sheet, resembling some different data types
        $object->setActiveSheetIndex(1);
        $table_columns = array("Main Objective","Type of Professional", "Name", "Position", "Work Type","Unit", "Quantity","Remark");

		$column = 0;

		foreach($table_columns as $field)
		{
			$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
			$column++;
		}
        
        
        $this->db->order_by('main_objective asc');
		$logs_data = $this->master_model->getRecords('nabcons_project_staff_loading_chart_details',array('project_id'=>$project_id));
        
		$excel_row = 2;
        
		foreach($logs_data as $row)
		{
		    $this->db->where('id',$row['main_objective']);
		    $employ_data = $this->master_model->getRecords('nabcons_nefs_main_objective');
		    if(!empty($employ_data[0]['name']))
		    {
		        $main_name = $employ_data[0]['name'];
		    }
		    else
		    {
		        $main_name = '';
		    }
		    if($row['work_type']=='home') $row['work_type']='Desk';
		    elseif($row['work_type']=='field') $row['work_type']='Field';
		    else $row['work_type']='';
		    
		    if($row['type']=='key_official') $row['type']='Key Official';
		    elseif($row['type']=='non_key_official') $row['type']='Non-Key Official';
		    else $row['type']='Agency';
		    
			$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $main_name);
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $row['type']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $row['name']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $row['position']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $row['work_type']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $row['unit']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $row['total']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $row['remark']);
			
			$excel_row++;
		}
        
        // Rename 2nd sheet
        $object->getActiveSheet()->setTitle('Project Staff Loading Chart');
        
        $object->getActiveSheet()->getStyle('A1:H1')->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                 'rgb' => 'f5dfdf'
            )
        ));
        
        
        $object->createSheet();
        
        ///sheet 3
        // Add some data to the second sheet, resembling some different data types
        $object->setActiveSheetIndex(2);
        $table_columns = array("Type of Professional","Position", "Unit", "Quantity", "Rate","Total");

		$column = 0;

		foreach($table_columns as $field)
		{
			$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
			$column++;
		}
        
		$logs_data = $this->master_model->getRecords('nabcons_nefs_renumeration_dtl',array('project_id'=>$project_id));
        
		$excel_row = 2;
		$rowtotal=0;
        
		foreach($logs_data as $row)
		{
		    $this->db->where('id',$row['staff_loading_id']);
		    $employ_data = $this->master_model->getRecords('nabcons_project_staff_loading_chart_details');
		    if(!empty($employ_data[0]['unit']))
		    {
		        $unit_name = $employ_data[0]['unit'];
		    }
		    else
		    {
		        $unit_name = '';
		    }
		    
		    if($row['type']=='key_official') $row['type']='Key Official';
		    elseif($row['type']=='non_key_official') $row['type']='Non-Key Official';
		    else $row['type']='Agency';
		    
		    $rowtotal = $rowtotal+$row['total'];
		    
			$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row['type']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $row['position']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $unit_name);
			$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $row['qty']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $row['rate']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $row['total']);
			
			$excel_row++;
		}
		$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, 'Total');
		$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $rowtotal);
        
        // Rename 2nd sheet
        $object->getActiveSheet()->setTitle('Remuneration Cost');
        
        $object->getActiveSheet()->getStyle('A1:F1')->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                 'rgb' => 'f5dfdf'
            )
        ));
        
        $object->getActiveSheet()->getStyle('A'.$excel_row.':F'.$excel_row.'')->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                 'rgb' => 'f5dfdf'
            )
        ));
        
        
        $object->createSheet();
        
        ///sheet 4
        // Add some data to the second sheet, resembling some different data types
        $object->setActiveSheetIndex(3);
        $table_columns = array("Main Elemen","Sub Element", "Unit", "Unit Cost", "Quantity","INR","Remark");

		$column = 0;

		foreach($table_columns as $field)
		{
			$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
			$column++;
		}
        
		$logs_data = $this->master_model->getRecords('nabcons_reimbursable_cost_details',array('project_id'=>$project_id));
        
		$excel_row = 2;
		$rowtotal=0;
        
		foreach($logs_data as $row)
		{
		    $this->db->where('id',$row['main_element_id']);
		    $employ_data = $this->master_model->getRecords('nabcons_costing_schedule_main_element');
		    if(!empty($employ_data[0]['main_element']))
		    {
		        $mainelement_name = $employ_data[0]['main_element'];
		    }
		    else
		    {
		        $mainelement_name = '';
		    }
		    $this->db->where('sub_elements_id',$row['sub_elements']);
		    $employ_data = $this->master_model->getRecords('nabcons_costing_schedule_sub_elements');
		    if(!empty($employ_data[0]['sub_elements']))
		    {
		        $subelement_name = $employ_data[0]['sub_elements'];
		    }
		    else
		    {
		        $subelement_name = '';
		    }
		    $rowtotal = $rowtotal + $row['inr'];
		    
			$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $mainelement_name);
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $subelement_name);
			$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $row['units']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $row['units_cost']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $row['quantity']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $row['inr']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $row['remark']);
			
			$excel_row++;
		}
		$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, 'Total');
		$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $rowtotal);
        
        // Rename 2nd sheet
        $object->getActiveSheet()->setTitle('Reimbursable Cost');
        
        $object->getActiveSheet()->getStyle('A1:G1')->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                 'rgb' => 'f5dfdf'
            )
        ));
        
        $object->getActiveSheet()->getStyle('A'.$excel_row.':G'.$excel_row.'')->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                 'rgb' => 'f5dfdf'
            )
        ));
        
        
        $object->createSheet();
        
        ///sheet 5
        // Add some data to the second sheet, resembling some different data types
        $object->setActiveSheetIndex(4);
        $table_columns = array("Main Elemen","Sub Element", "Unit", "Unit Cost", "Quantity","INR","Remark");

		$column = 0;

		foreach($table_columns as $field)
		{
			$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
			$column++;
		}
        
		$logs_data = $this->master_model->getRecords('nabcons_nefs_miscellaneous_dtl',array('project_id'=>$project_id));
        
		$excel_row = 2;
		$rowtotal=0;
        
		foreach($logs_data as $row)
		{
		    $this->db->where('id',$row['main_element_id']);
		    $employ_data = $this->master_model->getRecords('nabcons_costing_schedule_main_element');
		    if(!empty($employ_data[0]['main_element']))
		    {
		        $mainelement_name = $employ_data[0]['main_element'];
		    }
		    else
		    {
		        $mainelement_name = '';
		    }
		    $this->db->where('sub_elements_id',$row['sub_elements']);
		    $employ_data = $this->master_model->getRecords('nabcons_costing_schedule_sub_elements');
		    if(!empty($employ_data[0]['sub_elements']))
		    {
		        $subelement_name = $employ_data[0]['sub_elements'];
		    }
		    else
		    {
		        $subelement_name = '';
		    }
		    $rowtotal = $rowtotal+$row['inr']; 
		    
			$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $mainelement_name);
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $subelement_name);
			$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $row['units']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $row['units_cost']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $row['quantity']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $row['inr']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $row['remark']);
			
			$excel_row++;
		}
		$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, 'Total');
		$object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $rowtotal);
        
        // Rename 2nd sheet
        $object->getActiveSheet()->setTitle('Miscellaneous Cost');
        
        $object->getActiveSheet()->getStyle('A1:G1')->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                 'rgb' => 'f5dfdf'
            )
        ));
        
        $object->getActiveSheet()->getStyle('A'.$excel_row.':G'.$excel_row.'')->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                 'rgb' => 'f5dfdf'
            )
        ));
        
        //=====
        $object->createSheet();
        
        ///sheet 5
        // Add some data to the second sheet, resembling some different data types
        $object->setActiveSheetIndex(5);
        $table_columns = array("Remuneration Cost","Reimbursable Cost", "Miscellaneous Cost","Basic Total", "Contingency", "Institutional", "Grand Total","GST %","Grand Total With GST","Remarks");

		$column = 0;
		$rod=2;
		$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, 'Particular');
		$object->getActiveSheet()->setCellValueByColumnAndRow(1, 1, 'Total Amount');
		$object->getActiveSheet()->setCellValueByColumnAndRow(2, 1, 'Weightage');

		foreach($table_columns as $field)
		{
			$object->getActiveSheet()->setCellValueByColumnAndRow($column, $rod, $field);
			//$column++;
			$rod++;
		}
        
		$logs_data = $this->master_model->getRecords('nabcons_nefs_projectsumm',array('project_id'=>$project_id));
        
		$excel_row = 2;
        
		foreach($logs_data as $row)
		{
		    $renumeration = explode('|',$row['renumeration']);
		    $reimbursable = explode('|',$row['reimbursable']);
		    $miscellaneous = explode('|',$row['miscellaneous']);
		    $basic_total = $renumeration[0]+$reimbursable[0]+$miscellaneous[0];
		    
		    $contingency = explode('|',$row['contingency']);
		    $institutional = explode('|',$row['institutional']);
		    
		    $grand_total = explode('|',$row['grand_total']);
		    
		    $grand_total_final = $grand_total[0]/100*$row['grand_total_gst'];
		    
		    $grand_total_final = $grand_total[0]+$grand_total_final;
		    $grand_total_final = number_format($grand_total_final, 2, '.', '');
		    
		    
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $renumeration[0]);
			//$excel_row++;
			$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $renumeration[1]);
			$excel_row++;
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $reimbursable[0]);
			//$excel_row++;
			$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $reimbursable[1]);
			$excel_row++;
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $miscellaneous[0]);
			//$excel_row++;
			$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $miscellaneous[1]);
			$excel_row++;
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $basic_total);
			//$excel_row++;
			$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, "Contingency: ".$row['contingency_percent']."%\n Institutional: ".$row['institutional_percent']."%");
			$excel_row++;
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $contingency[0]);
			//$excel_row++;
			$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $contingency[1]);
			$excel_row++;
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $institutional[0]);
			//$excel_row++;
			$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $institutional[1]);
			$excel_row++;
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $grand_total[0]);
			//$excel_row++;
			$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $grand_total[1]);
			$excel_row++;
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $row['grand_total_gst']);
			$excel_row++;
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $grand_total_final);
			$excel_row++;
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $row['remark']);
			$excel_row++;
			
		}
		
        $object->getActiveSheet()->getStyle('C5:C'.$object->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true); 
        $object->getActiveSheet()->getColumnDimension('A')->setWidth(20); 
        $object->getActiveSheet()->getColumnDimension('B')->setWidth(20); 
        $object->getActiveSheet()->getColumnDimension('C')->setWidth(20); 
		
		$object->getActiveSheet()->getStyle('A1:C1')->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                 'rgb' => 'f5dfdf'
            )
        ));
        $object->getActiveSheet()->mergeCells('B11:C11');
        //$object->getActiveSheet()->getStyle('B11:B'.$object->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true); 
        
        // Rename 2nd sheet
        $object->getActiveSheet()->setTitle('Project Summary');
        
        /*$object->createSheet();
        
        $object->setActiveSheetIndex(6);

		$table_columns = array("Main Objective","Sub Objective", "Start Date", "End Date");

		$column = 0;

		foreach($table_columns as $field)
		{
			$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
			$column++;
		}
        
        
        $this->db->join("nabcons_nefs_main_objective", 'nabcons_nefs_activity_chart.main_objective=nabcons_nefs_main_objective.id');
		$record = $this->master_model->getRecords("nabcons_nefs_activity_chart",array('project_id'=>$project_id, 'is_deleted'=>0),array('nabcons_nefs_activity_chart.*', 'nabcons_nefs_main_objective.name as mainname'));
		//$main_obj_rec = array(1 => "Desk Review & Survey Tools", 2 => "Field Survey", 3 => "Data Analysis", 4 => "Report Writing");
        
		$logs_data = $this->master_model->getRecords('nabcons_nefs_activity_chart',array('project_id'=>$project_id));
        
		$excel_row = 2;
        
		foreach($logs_data as $row)
		{
		    $this->db->where('id',$row['main_objective']);
		    $employ_data = $this->master_model->getRecords('nabcons_nefs_main_objective');
		    if(!empty($employ_data[0]['name']))
		    {
		        $main_name = $employ_data[0]['name'];
		    }
		    else
		    {
		        $main_name = '';
		    }
			$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $main_name);
			$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $row['sub_objective']);
			$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, date('d-m-Y',strtotime($row['start_date'])));
			$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, date('d-m-Y',strtotime($row['end_date'])));
			
			$excel_row++;
		}
		
		
		// Rename sheet
        $object->getActiveSheet()->setTitle('Gantt Chart');
        $object->getActiveSheet()->getStyle('A1:D1')->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                 'rgb' => 'f5dfdf'
            )
        ));*/
        
        
		// right-to-left worksheet
        $object->getActiveSheet()->setRightToLeft(false);
        $object->setActiveSheetIndex(0);
		
        $projectname = $proj_data[0]['name'];
        
		$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="Project-'.time().'.xls"');
		$object_writer->save('php://output');
	}
	//generate_pdf
	function generate_pdf($project_id='')
	{
	    if($project_id=='') redirect(base_url().'webmanager/NEFS_Project');
	    
	    $this->load->library('pdf');
	    $pro_html='';
        $activity_html='';
        $staff_loading_html='';
        $remuneration_html='';
        $reimbursable_html='';
        $miscellaneous_html='';
        $summary_html='';
	    
	    $proj_data = $this->master_model->getRecords('nabcons_projects',array('id'=>$project_id));
	    $short_duration_array = array("CN" => "Concept Note", "DPR" => "DPR", "S" => "Surveys", "OTM" => "One Time Monitoring/ Evaluation Studies", "FS" => "Feasibility Study", "CB" => "Capacity Building /exposure visits/ Training Program", "O" => "Others");
        $long_duration_array = array("PMC" => "PMC", "PMA" => "PMA", "PMU" => "PMU", "CM" => "Concurrent Monitoring", "E" => "Evaluation", "T" => "TSA /CTSA/RSA", "U" => "Unit based projects /Verification", "MH" => "Manpower Hiring", "OTH" => "Others");
        $other_details = '';
        if($proj_data[0]['type']=='short')
        {
          if(array_key_exists($proj_data[0]['duration_details'],$short_duration_array))
          {
            $other_details = $short_duration_array[$proj_data[0]['duration_details']];
          }
        }
        if($proj_data[0]['type']=='long')
        {
          if(array_key_exists($proj_data[0]['duration_details'],$long_duration_array))
          {
            $other_details = $long_duration_array[$proj_data[0]['duration_details']];
          }
        }
        if($other_details == 'Others')
        {
          $other_details = $proj_data[0]['other_duration_details'];
        }
	    
	    $pro_html.= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <table border="0" width="100%" style="background-color:#f6f6f6; border: 1px solid black;border-collapse: collapse;padding: 3px;">
                            <tr>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Project Name</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Project Type</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Nature of Project</b> </td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Date</b></td>
                                </tr>';
                                
                                $pro_html.= '<tr>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$proj_data[0]['name'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.ucfirst($proj_data[0]['type']).'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$other_details.'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.date('d-m-Y',strtotime($proj_data[0]['created_at'])).'</td>
                                </tr>'; 
                                
                                
        $pro_html.= '</table></p>';                        
		
		//activity
		$activity_html.= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <table border="0" width="100%" style="background-color:#f6f6f6; border: 1px solid black;border-collapse: collapse;padding: 3px;">
                            <tr>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Main Objective</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Sub Objective</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Start Date</b> </td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>End Date</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Total</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Unit</b></td>
                                </tr>';
        
        $this->db->join("nabcons_nefs_main_objective", 'nabcons_nefs_activity_chart.main_objective=nabcons_nefs_main_objective.id');
		$record = $this->master_model->getRecords("nabcons_nefs_activity_chart",array('project_id'=>$project_id, 'is_deleted'=>0),array('nabcons_nefs_activity_chart.*', 'nabcons_nefs_main_objective.name as mainname'));
        
		$logs_data = $this->master_model->getRecords('nabcons_nefs_activity_chart',array('project_id'=>$project_id));
        
        
		foreach($logs_data as $row)
		{
		    $this->db->where('id',$row['main_objective']);
		    $employ_data = $this->master_model->getRecords('nabcons_nefs_main_objective');
		    if(!empty($employ_data[0]['name']))
		    {
		        $main_name = $employ_data[0]['name'];
		    }
		    else
		    {
		        $main_name = '';
		    }
			$activity_html.= '<tr>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$main_name.'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['sub_objective'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.date('d-m-Y',strtotime($row['start_date'])).'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.date('d-m-Y',strtotime($row['end_date'])).'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['total'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['unit'].'</td>
                                </tr>'; 
		}
		
        $activity_html.= '</table></p>';
        
        //staff_loading
        $staff_loading_html.= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <table border="0" width="100%" style="background-color:#f6f6f6;border: 1px solid black;border-collapse: collapse;padding: 3px;">
                            <tr>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Main Objective</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Type of Professional</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Name</b> </td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Position</b> </td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Work Type</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Unit</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Quantity</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Remark</b></td>
                                </tr>';
        
        
        $this->db->order_by('main_objective asc');
		$logs_data = $this->master_model->getRecords('nabcons_project_staff_loading_chart_details',array('project_id'=>$project_id));
        
        
		foreach($logs_data as $row)
		{
		    $this->db->where('id',$row['main_objective']);
		    $employ_data = $this->master_model->getRecords('nabcons_nefs_main_objective');
		    if(!empty($employ_data[0]['name']))
		    {
		        $main_name = $employ_data[0]['name'];
		    }
		    else
		    {
		        $main_name = '';
		    }
		    if($row['work_type']=='home') $row['work_type']='Desk';
		    elseif($row['work_type']=='field') $row['work_type']='Field';
		    else $row['work_type']='';
		    
		    if($row['type']=='key_official') $row['type']='Key Official';
		    elseif($row['type']=='non_key_official') $row['type']='Non-Key Official';
		    else $row['type']='Agency';
			
			$staff_loading_html.= '<tr>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$main_name.'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['type'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['name'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['position'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['work_type'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['unit'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['total'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['remark'].'</td>
                                </tr>'; 
		}
		
		$staff_loading_html.= '</table></p>';
        
        
        
        
        //remuneration
        $remuneration_html.= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <table border="0" width="100%" style="background-color:#f6f6f6;border: 1px solid black;border-collapse: collapse;padding: 3px;">
                            <tr>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Type of Professional</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Position</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Unit</b> </td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Quantity</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Rate</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Total</b></td>
                                </tr>';
        
		$logs_data = $this->master_model->getRecords('nabcons_nefs_renumeration_dtl',array('project_id'=>$project_id));
        
	
		$rowtotal=0;
        
		foreach($logs_data as $row)
		{
		    $this->db->where('id',$row['staff_loading_id']);
		    $employ_data = $this->master_model->getRecords('nabcons_project_staff_loading_chart_details');
		    if(!empty($employ_data[0]['unit']))
		    {
		        $unit_name = $employ_data[0]['unit'];
		    }
		    else
		    {
		        $unit_name = '';
		    }
		    
		    if($row['type']=='key_official') $row['type']='Key Official';
		    elseif($row['type']=='non_key_official') $row['type']='Non-Key Official';
		    else $row['type']='Agency';
		    
		    $rowtotal = $rowtotal+$row['total'];
			
			$remuneration_html.= '<tr>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['type'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['position'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$unit_name.'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['qty'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['rate'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['total'].'</td>
                                </tr>'; 
			
			
		}
		
		$remuneration_html.= '<tr>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Total</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$rowtotal.'</td>
                                </tr>';
        
        $remuneration_html.= '</table></p>';
        
    

        
        
        //reimbursable
        $reimbursable_html.= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <table border="0" width="100%" style="background-color:#f6f6f6;border: 1px solid black;border-collapse: collapse;padding: 3px;">
                            <tr>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Main Elemen</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Sub Element</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Unit</b> </td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Unit Cost</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Quantity</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>INR</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Remark</b></td>
                                </tr>';

        
		$logs_data = $this->master_model->getRecords('nabcons_reimbursable_cost_details',array('project_id'=>$project_id));
        
		$rowtotal=0;
        
		foreach($logs_data as $row)
		{
		    $this->db->where('id',$row['main_element_id']);
		    $employ_data = $this->master_model->getRecords('nabcons_costing_schedule_main_element');
		    if(!empty($employ_data[0]['main_element']))
		    {
		        $mainelement_name = $employ_data[0]['main_element'];
		    }
		    else
		    {
		        $mainelement_name = '';
		    }
		    $this->db->where('sub_elements_id',$row['sub_elements']);
		    $employ_data = $this->master_model->getRecords('nabcons_costing_schedule_sub_elements');
		    if(!empty($employ_data[0]['sub_elements']))
		    {
		        $subelement_name = $employ_data[0]['sub_elements'];
		    }
		    else
		    {
		        $subelement_name = '';
		    }
		    $rowtotal = $rowtotal + $row['inr'];
		    
			
			$reimbursable_html.= '<tr>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$mainelement_name.'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$subelement_name.'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['units'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['units_cost'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['quantity'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['inr'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['remark'].'</td>
                                </tr>'; 
			
		}
		
		$reimbursable_html.= '<tr>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Total</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$rowtotal.'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"></td>
                                </tr>';
        
        $reimbursable_html.= '</table></p>';
        
        
        //miscellaneous
        $miscellaneous_html.= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <table border="0" width="100%" style="background-color:#f6f6f6;border: 1px solid black;border-collapse: collapse;padding: 3px;">
                            <tr>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Main Elemen</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Sub Element</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Unit</b> </td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Unit Cost</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Quantity</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>INR</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Remark</b></td>
                                </tr>';

		
		$logs_data = $this->master_model->getRecords('nabcons_nefs_miscellaneous_dtl',array('project_id'=>$project_id));
        
		
		$rowtotal=0;
        
		foreach($logs_data as $row)
		{
		    $this->db->where('id',$row['main_element_id']);
		    $employ_data = $this->master_model->getRecords('nabcons_costing_schedule_main_element');
		    if(!empty($employ_data[0]['main_element']))
		    {
		        $mainelement_name = $employ_data[0]['main_element'];
		    }
		    else
		    {
		        $mainelement_name = '';
		    }
		    $this->db->where('sub_elements_id',$row['sub_elements']);
		    $employ_data = $this->master_model->getRecords('nabcons_costing_schedule_sub_elements');
		    if(!empty($employ_data[0]['sub_elements']))
		    {
		        $subelement_name = $employ_data[0]['sub_elements'];
		    }
		    else
		    {
		        $subelement_name = '';
		    }
		    $rowtotal = $rowtotal+$row['inr']; 
			
			$miscellaneous_html.= '<tr>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$mainelement_name.'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$subelement_name.'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['units'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['units_cost'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['quantity'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['inr'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['remark'].'</td>
                                </tr>'; 
			
		}
		
		
		$miscellaneous_html.= '<tr>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Total</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$rowtotal.'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"></td>
                                </tr>';
        
        $miscellaneous_html.= '</table></p>';
        
        
        

		//summary
		$summary_html.='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <table border="0" width="100%" style="background-color:#f6f6f6;border: 1px solid black;border-collapse: collapse;padding: 3px;">';

		
        
		$logs_data = $this->master_model->getRecords('nabcons_nefs_projectsumm',array('project_id'=>$project_id));
        
		foreach($logs_data as $row)
		{
		    $renumeration = explode('|',$row['renumeration']);
		    $reimbursable = explode('|',$row['reimbursable']);
		    $miscellaneous = explode('|',$row['miscellaneous']);
		    $basic_total = $renumeration[0]+$reimbursable[0]+$miscellaneous[0];
		    
		    $contingency = explode('|',$row['contingency']);
		    $institutional = explode('|',$row['institutional']);
		    
		    $grand_total = explode('|',$row['grand_total']);
		    
		    $grand_total_final = $grand_total[0]/100*$row['grand_total_gst'];
		    
		    $grand_total_final = $grand_total[0]+$grand_total_final;
		    $grand_total_final = number_format($grand_total_final, 2, '.', '');
			
			$summary_html.= '
			                    <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Particular</b></td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Total Amount</b></td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Weightage</b></td>
                                </tr>
			                    <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">Remuneration Cost</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$renumeration[0].'</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$renumeration[1].'</td>
                                </tr>
                                <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">Reimbursable Cost</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$reimbursable[0].'</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$reimbursable[1].'</td>
                                </tr>
                                <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">Miscellaneous Cost</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$miscellaneous[0].'</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$miscellaneous[1].'</td>
                                </tr>
                                <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">Basic Total</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$basic_total.'</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">Contingency: '.$row['contingency_percent'].'%<br>Institutional: '.$row['institutional_percent'].'%</td>
                                </tr>
                                <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">Contingency</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$contingency[0].'</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$contingency[1].'</td>
                                </tr>
                                <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">Institutional</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$institutional[0].'</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$institutional[1].'</td>
                                </tr>
                                <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">Grand Total</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$grand_total[0].'</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$grand_total[1].'</td>
                                </tr>
                                <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">GST %</td>
                                    <td colspan="2" width="60%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['grand_total_gst'].'</td>
                                </tr>
                                <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">Grand Total With GST</td>
                                    <td colspan="2" width="60%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$grand_total_final.'</td>
                                </tr>
                                <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">Remarks</td>
                                    <td colspan="2" width="60%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['remark'].'</td>
                                </tr>
                                '; 
			
		}
		
		$summary_html.= '</table></p>';
        
        
        $layout = '<div class="row" id="layoutPDF">
        <span id="filpath"></span>
      <table border="0" cellpadding="0" cellspacing="0" class="body" style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%; ">
      <tr>
        <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;">&nbsp;</td>
        <td class="container" style="font-family: sans-serif; font-size: 14px; vertical-align: top; display: block; Margin: 0 auto;  padding: 10px; ">
          <div class="content" style="box-sizing: border-box; display: block; Margin: 0 auto; max-width: 1000px; padding: 10px;">
            <table border="0" class="main" style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%; background: #ffffff; border-radius: 3px;">
              <tr>
              <td width="50%"><img src="'.base_url().'assets/admin/images/logo.png" alt="Logo" width="300px" height="70px" /></td>
              <td width="50%" style="text-align:center;">
                <b style="color: #293a4a; font-size: 16px;">Project - '.$proj_data[0]['name'].'</b>
            </td> 
              </tr>
              <tr>
                <td colspan="2" style="color: #293a4a;text-align: right;"><hr style="border-bottom:solid #293a4a;"></td>
              </tr>
              <tr>
                <td colspan="2">
                  <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <b>Project Details</b>
                          </p>
                        '.$pro_html.'
                </td>
              </tr>
              <tr>
                <td colspan="2">
                <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">&nbsp;
                            
                          </p>
                  <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <b>Activity Chart</b>
                          </p>
                        '.$activity_html.'
                </td>
              </tr>
              <tr>
                <td colspan="2">
                  
                        <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">&nbsp;
                            
                          </p>
                          <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <b>Project Staff Loading Chart</b>
                          </p>
                        '.$staff_loading_html.'
                </td>
              </tr>
              <tr>
                <td colspan="2">
                  
                          <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">&nbsp;
                            
                          </p>
                          <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <b>Remuneration Cost</b>
                          </p>
                        '.$remuneration_html.'
                </td>
              </tr>
              <tr>
                <td colspan="2" class="wrapper" style="font-family: sans-serif; font-size: 14px; vertical-align: top; box-sizing: border-box; ">
                  <table border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;">
                    <tr>
                      <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;">
                        <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">&nbsp;
                            
                          </p>
                        <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <b>Reimbursable Cost</b>
                          </p>
                        '.$reimbursable_html.'
                        
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
              <tr>
                <td colspan="2" class="wrapper" style="font-family: sans-serif; font-size: 14px; vertical-align: top; box-sizing: border-box; ">
                  <table border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;">
                    <tr>
                      <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;">
                      <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">&nbsp;
                            
                          </p>
                        <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <b>Miscellaneous Cost</b>
                          </p>
                        '.$miscellaneous_html.'
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
              <tr>
                <td colspan="2" class="wrapper" style="font-family: sans-serif; font-size: 14px; vertical-align: top; box-sizing: border-box; ">
                  <table border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;">
                    <tr>
                      <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;">
                      <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">&nbsp;
                            
                          </p>
                        <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <b>Project Summary</b>
                          </p>
                        '.$summary_html.'
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
          </div>
        </td>
        <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;">&nbsp;</td>
      </tr>
    </table>
    </div>';
        
    
		
        $projectname = $proj_data[0]['name'];
        
        $name = $pdfname = 'Project-'.time();
        
        $upload_path   = '';
        
        $this->pdf->createPDF($layout, $upload_path.$name, TRUE);
        echo '1';
	}
	
	
}