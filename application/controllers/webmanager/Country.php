<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Country extends CI_Controller{

	public function __construct()
	{
		parent::__construct();
        $this->arr_view_data            = [];
        if($this->session->userdata('nabcons_id')=="") 
        { 
                redirect(base_url().'webmanager/login'); 
        }
		
		// Check User Permission
		hasModuleAccess(15);//set same module id as in module_master table


        $this->user_id            =  $this->session->userdata('nabcons_id');
        $this->name               =  $this->session->userdata('nabcons_username');
        $this->ip                 =  $this->input->ip_address();
        $this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/country";
        $this->module_title = "Country";
        $this->module_view_folder = "country/";
	}

	public function index()
    {       
        $country_info = $this->master_model->getRecords("nabcons_countries");
        $this->arr_view_data['page_title']      = $this->module_title." List";
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['country_info']       = $country_info;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."index";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);     
    }
 
    public function add()
    {   

        if($this->input->post('submit'))
        { 
            $this->form_validation->set_rules('sortname', 'Sort Name', 'required|max_length[2]');
            $this->form_validation->set_rules('name', 'Name', 'trim|required');
            $this->form_validation->set_rules('phonecode','Phone Code','required|max_length[6]');
         
            if($this->form_validation->run() == TRUE)
            {

               $sortname = $this->input->post('sortname');
               $name = $this->input->post('name');
               $phonecode = $this->input->post('phonecode');  

                $arr_insert = array(
                    'sortname'    => $sortname,
                    'name' => $name,
                    'phonecode' => $phonecode,
                );

                $country = $this->master_model->insertRecord('nabcons_countries',$arr_insert);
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
            $this->db->where('id',$id);
            $arr_data = $this->master_model->getRecords('nabcons_countries');
            if($this->input->post('submit'))
            {  
                $this->form_validation->set_rules('sortname', 'Sort Name', 'required|max_length[2]');
                $this->form_validation->set_rules('name', 'Name', 'trim|required');
                $this->form_validation->set_rules('phonecode','Phone Code','required|max_length[6]');
             
                if($this->form_validation->run() == TRUE)
                {
                   $sortname = trim($this->input->post('sortname'));
                   $name = trim($this->input->post('name'));
                   $phonecode = trim($this->input->post('phonecode')); 
                   
                    $arr_update = array(
                        'sortname'    => $sortname,
                        'name' => $name,
                        'phonecode' => $phonecode,
                    );

                    $arr_where     = array(
                                        "id" => $id
                                       );
                   $this->master_model->updateRecord('nabcons_countries',$arr_update,$arr_where);
                     
                    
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
         
        $this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['page_title']      = "Edit ".$this->module_title;
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."add";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    } 

}