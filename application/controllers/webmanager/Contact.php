<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Contact extends CI_Controller {
  
	public function __construct() 
	{
		parent::__construct();
	    $this->arr_view_data            = [];

        if($this->session->userdata('nabcons_id')=="") 
        { 
            redirect(base_url().'webmanager/login'); 
        }
		
		// Check User Permission
		hasModuleAccess(10);//set same module id as in module_master table
	   
        $this->user_id            =  $this->session->userdata('nabcons_id');
        $this->name               =  $this->session->userdata('nabcons_username');
        $this->ip                 =  $this->input->ip_address();
        $this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/contact";
        $this->module_title       = "Contact Enquiry";
        $this->module_url_slug    = "contact";
        $this->module_view_folder = "contact_us/";    
        $this->load->library('upload');
	}
	
  	/***********************for Banner****************************/
	public function index()
	{ 
		
        $this->db->order_by('id','desc');
        $this->db->where('is_delete','no');
        $arr_data = $this->master_model->getRecords('contactus');
        $this->arr_view_data['listing_page']    = 'yes';
		$this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['page_title']      = $this->module_title." List";
		$this->arr_view_data['module_title']    = $this->module_title;
		$this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."index";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
	}

	

	public function detail($id)
	{ 
		 
		if(is_numeric($id))
		{

	        $this->db->order_by('id','desc');
	        $this->db->where('id',$id);
	        $this->db->where('is_delete','no');
	        $arr_data = $this->master_model->getRecords('contactus');
	        $this->arr_view_data['listing_page']    = 'yes';
			$this->arr_view_data['arr_data']        = $arr_data;
	        $this->arr_view_data['page_title']      = $this->module_title." List";
			$this->arr_view_data['module_title']    = $this->module_title;
			$this->arr_view_data['module_url_path'] = $this->module_url_path;
	        $this->arr_view_data['middle_content']  = $this->module_view_folder."page_details";
	        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
		}
		else
		{
			redirect($this->module_url_path);
		}
	}

	
     public function delete($id)
    {
        
        if(is_numeric($id))
        {   
            $this->db->where('id',$id);
            $arr_data = $this->master_model->getRecords('contactus');

            if(empty($arr_data))
            {
               
                $this->session->set_flashdata('error_message','Invalid Selection Of Record');
                redirect($this->module_url_path);
            }
            $arr_update = array('is_delete' => 'yes');
            
             $arr_where     = array(
                                        "id" => $id
                                       );
                 
            if($this->master_model->updateRecord('contactus',$arr_update,$arr_where))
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
?>