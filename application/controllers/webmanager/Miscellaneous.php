<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Miscellaneous extends CI_Controller {
	 
	function __construct() {

        parent::__construct(); 
 		
 		if($this->session->userdata('nabcons_id')=="") 
		{ 
			redirect(base_url().'webmanager/login'); 
		}
		
		// Check User Permission
		//hasModuleAccess(19);//set same module id as in module_master table


  		$this->arr_view_data      = [];
		$this->user_id            =  $this->session->userdata('nabcons_id');
		$this->user_name          =  $this->session->userdata('nabcons_username');
		$this->ip                 =  $this->input->ip_address();
		$this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/miscellaneous";
		$this->module_title       = "Miscellaneous Cost";
		$this->module_url_slug    = "miscellaneouscost";
		$this->module_view_folder = "costing_schedule/miscellaneous/";     
		$this->filePath = '';

		$this->load->library('form_validation'); 
	 }

	public function index()
	{ 
        $all_cost = $this->master_model->getRecords("nabcons_costing_schedule_main_element",array('costing_schedule_type'=>'miscellaneous'));
		$this->data['record']      =$all_cost;
		$this->data['page_title']      = $this->module_title." Elements";
		$this->data['module_title']      = $this->module_title;
		$this->data['menu']	   = 'activity'; 
		$this->data['middle_content']  = $this->module_view_folder."index";
		$this->data['module_url_path']  = $this->module_url_path;
		$this->data['pg_title']    = $this->module_title." Elements";
		$this->load->view('admin/layout/admin_combo',$this->data);
	}
	

	
	public function add_main_sub_elements() {
		$this->data['page_title']      	     = $this->module_title;
		$this->data['menu']	   			     = 'activity'; 
		$this->data['module_title']      = $this->module_title;
		$this->data['module_url_path']  =    $this->module_url_path;
		$this->data['middle_content']        = $this->module_view_folder."add_main_sub_elements";
		$this->session->set_flashdata('');
		$this->load->view('admin/layout/admin_combo',$this->data);
 	}
	
	public function save_main_sub_elements()
	{
		$error = false; 
		$errors = array();
		$message = "";

        $main_element = $this->input->post('main_element');
		$subelements = $this->input->post('subelements');
		$unit = $this->input->post('unit');
		
		$rec = $this->master_model->getRecords("nabcons_costing_schedule_main_element",array('main_element'=>$main_element,'costing_schedule_type'=>'miscellaneous'));
		if(!empty($rec))
		{
		    $this->session->set_flashdata('error_message','Miscellaneous cost elements already added.');
		    redirect($this->module_url_path.'/add_main_sub_elements/');
		    exit;
		}
		
        $add_main_sub_element_array = array(
                       'main_element' => $main_element,
                       'costing_schedule_type' => 'miscellaneous',
					);
		$add_main_sub_element_array['added_date'] = date('Y-m-d H:i:s');
					$activity_arr['added_by_id'] = $this->user_id; 
					
	    $inserted_id = $this->master_model->insertRecord("nabcons_costing_schedule_main_element",$add_main_sub_element_array);
        $main_element_inserted_id=$this->db->insert_id();

        if(!$main_element){
            $error = true; 
            $errors['div-activity'][] = "Please enter ".$this->module_title." elements";  
        }

		for($i = 0; $i < count($subelements); $i++){

			if(!$subelements[$i]['value'] and $subelements[$i]['value']!=0){
				$error = true; 
				$errors['div-activity'][] = "Please enter sub elements";  
			}
			if(!$unit[$i]['value'] and $unit[$i]['value']!=0){
				$error = true; 
				$errors['div-activity'][] = "Please enter unit";  
			}
		
			 
			if($error == false){ 
            $activity_arr = array(
                        'costing_element_id' => $main_element_inserted_id,
                        'sub_elements' => $subelements[$i]['value'],
                        'unit' => $unit[$i]['value'],
            				);
            $activity_arr['added_date'] = date('Y-m-d H:i:s');
            $activity_arr['added_by_id'] = $this->user_id; 
            $inserted_id = $this->master_model->insertRecord("nabcons_costing_schedule_sub_elements",$activity_arr);
				
			}  
		}
		$this->session->set_flashdata('success_message','Miscellaneous cost elements added successfully.');
		redirect($this->module_url_path);
	}
	
	
	public function view_subelements()
	{ 
	    $sub_elements_id=$this->uri->segment('4');
        $this->db->join('nabcons_costing_schedule_sub_elements','nabcons_costing_schedule_main_element.id=nabcons_costing_schedule_sub_elements.costing_element_id');
        $all_cost = $this->master_model->getRecords("nabcons_costing_schedule_main_element",array('nabcons_costing_schedule_sub_elements.costing_element_id' =>$sub_elements_id,'nabcons_costing_schedule_sub_elements.is_deleted'=>'0'));
		$this->data['record']      =$all_cost;
		$this->data['page_title']      = $this->module_url_path;
		$this->data['module_title']      = $this->module_title;
		$this->data['menu']	   = 'activity'; 
		$this->data['middle_content']  = $this->module_view_folder."view_sub_element";
		$this->data['module_url_path']  = $this->module_url_path;
		$this->data['pg_title']    = $this->module_url_path;
		$this->load->view('admin/layout/admin_combo',$this->data);
	}
	
	public function edit_subelements()
	{ 
	    $sub_elements_id=$this->uri->segment('4');
        $all_cost = $this->master_model->getRecords("nabcons_costing_schedule_sub_elements",array('sub_elements_id'=>$sub_elements_id));
		$this->data['record']      =$all_cost;
		$this->data['page_title']      = "Edit ".$this->module_title;
		$this->data['module_title']      = $this->module_title;
		$this->data['menu']	   = 'activity'; 
		$this->data['middle_content']  = $this->module_view_folder."edit_subelements";
		$this->data['module_url_path']  = $this->module_url_path;
		$this->data['pg_title']    = "Edit ".$this->module_title;
		$this->load->view('admin/layout/admin_combo',$this->data);
	}
	
	public function update_subelements()
	{
	    $subelements = $this->input->post('subelements');
		$unit = $this->input->post('unit');
		$update_id = $this->input->post('update_id');
		
        $update_arr = array(
               'sub_elements' => $subelements,
        	   'unit' => $unit,
        	 
        	);
        $activity_arr['added_date'] = date('Y-m-d H:i:s');
        $activity_arr['added_by_id'] = $this->user_id; 

        $update = $this->master_model->updateRecord('nabcons_costing_schedule_sub_elements',$update_arr,array('sub_elements_id' =>$update_id));
		if($update){
			$this->session->set_flashdata('success','Record Updated successfully!'); 
			redirect($this->module_url_path);
		}
	}
	
	
	public function add_subelements()
	{ 
	    $id=$this->uri->segment('4');
		$this->data['main_element_id']      =$id;
		$this->data['page_title']      = "Add ".$this->module_title." Sub Elements ";
		$this->data['module_title']      =$this->module_title;
		$this->data['menu']	   = 'activity'; 
		$this->data['middle_content']  = $this->module_view_folder."add_subelements";
		$this->data['module_url_path']  = $this->module_url_path;
		$this->data['pg_title']    = $this->module_title;
		$this->load->view('admin/layout/admin_combo',$this->data);
	}
	
	
	
	
	public function save_single_element()
	{
	    $subelements = $this->input->post('subelements');
		$unit = $this->input->post('unit');
		$main_element_id = $this->input->post('main_element_id');
		
        $add_arr = array(
               'costing_element_id' => $main_element_id,
               'sub_elements' => $subelements,
        	   'unit' => $unit,
        	 
        	);
        $add_arr['added_date'] = date('Y-m-d H:i:s');
        $add_arr['added_by_id'] = $this->user_id; 

        $update = $this->master_model->insertRecord("nabcons_costing_schedule_sub_elements",$add_arr);
		if($update){
			$this->session->set_flashdata('success','Record Added successfully!'); 
			redirect($this->module_url_path);
		}
	}
	
	public function edit_main_elements()
	{
	    $edit_id=$this->uri->segment('4');
        $all_cost = $this->master_model->getRecords("nabcons_costing_schedule_main_element",array('nabcons_costing_schedule_main_element.id'=>$edit_id));
        $sub_record = $this->master_model->getRecords("nabcons_costing_schedule_sub_elements",array('costing_element_id'=>$edit_id,'is_deleted'=>'0'));
		$this->data['record']      =$all_cost;
		$this->data['sub_record']      =$sub_record;
		$this->data['page_title']      = "Edit ".$this->module_title;
		$this->data['module_title']      = $this->module_title;
		$this->data['menu']	   = 'activity'; 
		$this->data['middle_content']  = $this->module_view_folder."edit_main_elements";
		$this->data['module_url_path']  = $this->module_url_path;
		$this->data['pg_title']    = "Edit ".$this->module_title;
		$this->load->view('admin/layout/admin_combo',$this->data);
	}
	
	public function update_main_elements()
	{
		$error = false; 
		$errors = array();
		$message = "";

	    $main_element = $this->input->post('main_element');
		$update_id = $this->input->post('update_id');
		
		$this->db->where('id!='.$update_id);
		$rec = $this->master_model->getRecords("nabcons_costing_schedule_main_element",array('main_element'=>$main_element,'costing_schedule_type'=>'miscellaneous'));
		if(!empty($rec))
		{
		    $this->session->set_flashdata('error_message','Miscellaneous cost element already added.');
		    redirect($this->module_url_path.'/edit_main_elements/'.$update_id);
		    exit;
		}
		
        $update_arr = array(
                       'main_element' => $main_element,
					);
		$update_arr['added_date'] = date('Y-m-d H:i:s');
		$update_arr['added_by_id'] = $this->user_id; 
					
	    $update = $this->master_model->updateRecord("nabcons_costing_schedule_main_element",$update_arr,array('id' =>$update_id));

	    //=====
	    $record = $this->master_model->getRecords("nabcons_costing_schedule_sub_elements",array('costing_element_id'=>$update_id,'is_deleted'=>'0'));
		$exist_ids = array();
		if(!empty($record)){
			$exist_ids = array_column($record, 'sub_elements_id'); 
		}

		$hidden_ids = $this->input->post('hidden_id');
		$submitted_ids = array_column($hidden_ids, 'value'); 
		
		$removed_ids = array_diff($exist_ids, $submitted_ids);
		
		//print_r($removed_ids);exit;

		$subelements = array_filter($this->input->post('subelements'));
		$unit = array_filter($this->input->post('unit'));

		for($i = 0; $i < count($subelements); $i++){ 

			if(!$subelements[$i]['value'] and $subelements[$i]['value']!=0){
				$error = true; 
				$errors['div-activity'][] = "Please enter sub elements";  
			}
			if(!$unit[$i]['value'] and $unit[$i]['value']!=0){
				$error = true; 
				$errors['div-activity'][] = "Please enter unit";  
			}
		
			 
			if($error == false){ 

			$activity_arr = array(
									'costing_element_id'=>$update_id,
									'sub_elements' => $subelements[$i]['value'],
									 'unit' => $unit[$i]['value'],
									 'added_by_id'=>$this->user_id,
									 'added_date'=>date('Y-m-d H:i:s')
								);

		if(isset($hidden_ids[$i]) && $hidden_ids[$i]['value'] > 0){// record exists : update
					
					$update = $this->master_model->updateRecord('nabcons_costing_schedule_sub_elements',$activity_arr,array('sub_elements_id' => $hidden_ids[$i]['value']));
					
				}else{// insert
					
					$inserted_id = $this->master_model->insertRecord("nabcons_costing_schedule_sub_elements",$activity_arr);

				}
			}
		}
		//===
		if(!empty($removed_ids)){ 
			$removed_id = implode(',',$removed_ids); 
			$delete = $this->master_model->updateRecord('nabcons_costing_schedule_sub_elements',array("is_deleted" => 1),'sub_elements_id in ('.$removed_id.')');
	    }
		
	    //======
		if($update){
		    $this->session->set_flashdata('success_message','Miscellaneous cost element updated successfully.');
			//$this->session->set_flashdata('success','Record Updated successfully!'); 
			redirect($this->module_url_path);
		}
	}
	
	
}