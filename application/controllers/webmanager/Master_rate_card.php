<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Master_rate_card extends CI_Controller{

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
        $this->module_url_path    =  base_url().$this->config->item('admin_panel_slug')."/master_rate_card";
        $this->module_title       = "Master Rate Card";
        $this->module_url_slug    = "master_rate_card";
        $this->module_view_folder = "master_rate_card/";    
        $this->load->library('upload');
	}

	public function index()
	{   
        $this->db->order_by('id','desc');
        $this->db->where('is_delete','no');
        $arr_data = $this->master_model->getRecords('nabcons_master_rate_card');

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

        if($this->input->post('submit'))
        {  
            $this->form_validation->set_rules('category', 'Category', 'trim|required|max_length[100]');
            $this->form_validation->set_rules('position_name', 'Position Name', 'trim|required|max_length[255]');
            $this->form_validation->set_rules('sector', 'Sector', 'trim|required|max_length[100]');
            $this->form_validation->set_rules('specialization', 'Specialization', 'trim|required|max_length[100]');
            $this->form_validation->set_rules('min_experience', 'Minimum Experience', 'trim|required|max_length[100]');
            $this->form_validation->set_rules('min_qualification', 'Minimum Qualification', 'trim|required|max_length[100]');
            $this->form_validation->set_rules('location', 'Location', 'trim|required|max_length[100]');
            $this->form_validation->set_rules('payment_category', 'Payment Category', 'trim|required|max_length[100]');
            $this->form_validation->set_rules('amount', 'Amount', 'trim|required|max_length[50]');
         
            if($this->form_validation->run() == TRUE)
            {
                $category            = trim($this->input->post('category'));
                $position_name          = trim($this->input->post('position_name'));
                $sector = trim($this->input->post('sector'));
                $specialization   = trim($this->input->post('specialization'));
                $min_experience                   = trim($this->input->post('min_experience'));
                $min_qualification       = trim($this->input->post('min_qualification'));
                $location     = trim($this->input->post('location'));
                $payment_category     = trim($this->input->post('payment_category'));
                $amount       = trim($this->input->post('amount'));

                $arr_insert = array(
                       'category'          => $category,
                       'position_name'     => $position_name,
                       'sector' => $sector,
                       'specialization'   => $specialization,
                       'min_experience'   => $min_experience,
                       'min_qualification'  => $min_qualification,
                       'location'     => $location,
                       'payment_category' => $payment_category,
                       'amount'       => $amount
                    
                );
               
                $master_rate = $this->master_model->insertRecord('master_rate_card',$arr_insert);
                $inserted_id = mysqli_insert_id($this->db->conn_id);
                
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
                    $this->session->set_flashdata('success_message',$this->module_title." Added Successfully.");
                }

                else
                {
                      $this->session->set_flashdata('error_message'," Something Went Wrong While adding The ".ucfirst($this->module_title).".");
                }
                redirect($this->module_url_path);
            }   
        }


         
        $this->arr_view_data['page_title']      = " Add ".$this->module_title;
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."add";
        $this->arr_view_data['action']          = 'add';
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
            $arr_data = $this->master_model->getRecords('nabcons_master_rate_card');

            if($this->input->post('submit'))
            {   
                $this->form_validation->set_rules('category', 'Category', 'trim|required|max_length[100]');
                $this->form_validation->set_rules('position_name', 'Position Name', 'trim|required|max_length[255]');
                $this->form_validation->set_rules('sector', 'Sector', 'trim|required|max_length[100]');
                $this->form_validation->set_rules('specialization', 'Specialization', 'trim|required|max_length[100]');
                $this->form_validation->set_rules('min_experience', 'Minimum Experience', 'trim|required|max_length[100]');
                $this->form_validation->set_rules('min_qualification', 'Minimum Qualification', 'trim|required|max_length[100]');
                $this->form_validation->set_rules('location', 'Location', 'trim|required|max_length[100]');
                $this->form_validation->set_rules('payment_category', 'Payment Category', 'trim|required|max_length[100]');
                $this->form_validation->set_rules('amount', 'Amount', 'trim|required|max_length[50]');
             
                if($this->form_validation->run() == TRUE)
                {

                	$category            = trim($this->input->post('category'));
                    $position_name          = trim($this->input->post('position_name'));
                    $sector = trim($this->input->post('sector'));
                    $specialization   = trim($this->input->post('specialization'));
                    $min_experience                   = trim($this->input->post('min_experience'));
                    $min_qualification       = trim($this->input->post('min_qualification'));
                    $location     = trim($this->input->post('location'));
                    $payment_category     = trim($this->input->post('payment_category'));
                    $amount       = trim($this->input->post('amount'));
 
                    $arr_update = array(
                        'category'          => $category,
                        'position_name'     => $position_name,
                        'sector' => $sector,
                        'specialization'   => $specialization,
                        'min_experience'   => $min_experience,
                        'min_qualification'  => $min_qualification,
                        'location'     => $location,
                        'payment_category' => $payment_category,
                        'amount'       => $amount
                    );
                    $arr_where     = array(
                                        "id" => $id
                                       );
                   $this->master_model->updateRecord('nabcons_master_rate_card',$arr_update,$arr_where);
                     
                    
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
                          $this->session->set_flashdata('error_message','Oops,Something Went Wrong While Updating Record.');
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
        $this->arr_view_data['page_title']      = " Edit ".$this->module_title;
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."add";
        $this->arr_view_data['action']          = 'edit';
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
    }


     public function delete($id)
    {
        
        if(is_numeric($id))
        {   
            $this->db->where('id',$id);
            $arr_data = $this->master_model->getRecords('nabcons_master_rate_card');

            if(empty($arr_data))
            {
               
                $this->session->set_flashdata('error_message','Invalid Selection Of Record');
                redirect($this->module_url_path);
            }
            $arr_update = array('is_delete' => 'yes');
            
             $arr_where     = array(
                                        "id" => $id
                                       );
                 
            if($this->master_model->updateRecord('nabcons_master_rate_card',$arr_update,$arr_where))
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

    public function active_inactive($id,$type)
    {
        
        if(is_numeric($id) && ($type == "yes" || $type == "no") )
        {   
            $this->db->where('id',$id);
            $arr_data = $this->master_model->getRecords('nabcons_master_rate_card');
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
            
            if($this->master_model->updateRecord('nabcons_master_rate_card',$arr_update,array('id' => $id)))
            {
                 $this->session->set_flashdata('success_message',$this->module_title.' Status Updated Successfully.');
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


    public function view($id)
    {   
        $this->db->where('id',$id);
        $this->db->where('is_delete','no');
        $arr_data = $this->master_model->getRecords('nabcons_master_rate_card');

        $this->arr_view_data['arr_data']        = $arr_data;
        $this->arr_view_data['page_title']      = $this->module_title." List";
        $this->arr_view_data['module_title']    = $this->module_title;
        $this->arr_view_data['module_url_path'] = $this->module_url_path;
        $this->arr_view_data['middle_content']  = $this->module_view_folder."view";
        $this->load->view('admin/layout/admin_combo',$this->arr_view_data);
       
    }
 
}