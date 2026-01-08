<?php 
//   Controller for: vertical page
// Author: Samadhan Bachhav
// last updated : 16/03/2021 
defined('BASEPATH') OR exit('No direct script access allowed');

class Vertical_head extends CI_Controller {

	function __construct() {

        parent::__construct();
        if($this->session->userdata('nabcons_id')=="") 
        { 
            redirect(base_url().'webmanager/login'); 
        }
		
		// Check User Permission
		//hasModuleAccess(18);//set same module id as in module_master table


        $this->load->helper('nlms_helper');
        $this->arr_view_data      = [];
        $this->user_id            =  $this->session->userdata('nabcons_id');
		$this->emp_id             =  $this->session->userdata('nabcons_emp_id');
        $this->name               =  $this->session->userdata('nabcons_username');
        $this->ip                 =  $this->input->ip_address();
        $this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/";
        $this->module_title       = "Vertical Head";
        $this->module_url_slug    = "vertical_head";
        $this->module_view_folder = "vertical_head/";    
    }

	public function index()
	{
	    $corpo_dept_data  = $this->master_model->getRecords('nabcons_dept_master'); 
	    
	    if(isset($_POST['submit']))
        {
            foreach($corpo_dept_data as $data)
            {
                $assign_vertical_head = $this->input->post('assign_vertical_head'.$data['id']);
                if(empty($assign_vertical_head))
                {
                    $this->session->set_flashdata('error_message','Please Assign to All Verticals.');
                    redirect($this->module_url_path.'vertical_head');
                    exit;
                }
            }
            
            foreach($corpo_dept_data as $data)
            {
                  $department = $this->input->post('department'.$data['id']);
          
                  $assign_vertical_head = $this->input->post('assign_vertical_head'.$data['id']);
                  $assign_vertical_maker = $this->input->post('assign_vertical_maker'.$data['id']);
                  if(!empty($assign_vertical_head))
                  {
                        $assign_arr = array('vertical_head' => $assign_vertical_head,
                                        'vertical_maker' => $assign_vertical_maker
                        );
                        $result = $this->master_model->updateRecord("nabcons_dept_master",$assign_arr,array('id'=>$department));
                  }
            }
            
            if($result == 1)
            {
              $this->session->set_flashdata('success_message','Employee Assign Successfully');
              redirect($this->module_url_path.'vertical_head');
            }
    
       }
		
		$this->arr_view_data['corpo_dept_data']  = $corpo_dept_data; 

		$this->arr_view_data['page_title']         = "Vertical Head";
		$this->arr_view_data['module_title']       = $this->module_title;
		$this->arr_view_data['module_url_path']    = $this->module_url_path;
		
		$this->arr_view_data['middle_content']     = $this->module_view_folder."index";
		$this->load->view('admin/layout/admin_combo',$this->arr_view_data);
 	
	}
	
	public function get_employee()
	{
		$arr_data = array();
		$id=$this->input->post('emp_id');
// 		$this->db->where('id',$id);
		//$arr_data  = $this->master_model->getRecords('employee'); 
		$this->db->where('emp_id',$id);
		$arr_data  = $this->master_model->getRecords('employee_master'); 
		$str = '';

		if(!empty($arr_data))
		{
			$str = $arr_data[0]['full_name'];
		}
		else
		{
			$str = "error";
		}
		echo $str;
	}
	public function get_employee_multiple()
	{
		$arr_data = array();
		$id=$this->input->post('emp_id');
		$id = explode(',',$id);
		$id = implode('","',$id);
// 		$this->db->where('id',$id);
		//$arr_data  = $this->master_model->getRecords('employee'); 
		$this->db->where('emp_id in ("'.$id.'") ');
		$arr_data  = $this->master_model->getRecords('employee_master'); 
		//echo $this->db->last_query();exit;
		$str = '';
		$sttrid='';

		if(!empty($arr_data))
		{
		    $k=0;
		    foreach($arr_data as $str_arr)
		    {
		        if($k==0)
		        {
		            $sttrid.=$str_arr['emp_id'];
		            $str.= $str_arr['full_name'];
		        }
		        else
		        {
		            $sttrid.=','.$str_arr['emp_id'];
			        $str.= ', '.$str_arr['full_name'];
		        }
		        $k++;
		    }
		}
		else
		{
			$str = "error";
		}
		
		if($sttrid!='')
		echo $str.'***'.$sttrid;
		else
		echo $str;
	}

  
  public function getCSRFToken()
	{
	    echo $this->security->get_csrf_hash();
	}

}

