<?php 
//   Controller for: home page
// Author: priyanka dalvi
// last updated : 19-10-2020 

// Satish Aurange
// last updated: 08-12-2020
defined('BASEPATH') OR exit('No direct script access allowed');

class Publication extends CI_Controller {
	 
	function __construct() {

        parent::__construct();

        $this->arr_view_data = [];
	 }
	
	public function index()
	{
		$search  = '';
		// $active_tab = "latest";
        if(  $this->input->post('search')!='')
		{

			$search = $this->input->post('search');
			$this->db->where('name_english like "%'.trim($this->input->post('search')).'%"');
		}
 	 
        $this->db->order_by('id','desc');
        $this->db->where('is_delete','no');
        $this->db->where('is_active','yes');
        $this->db->where('is_approve','Approve');
        $this->db->where('career_end_date >=',date('Y-m-d'));
        $this->db->where('career_start_date <=',date('Y-m-d'));

        
        $arr_data  = $this->master_model->getRecords('nabcons_career');
		
		// $this->arr_view_data['active_tab']       = $active_tab;
		$this->arr_view_data['menu']	         = '';
		$this->arr_view_data['search']	         = $search;
		$this->arr_view_data['arr_data']         = $arr_data;
		$this->arr_view_data['middle_content']   = 'career';
		$this->load->view('front/common_view',$this->arr_view_data);	
	}
	
	
	
	public function pbcs()
	{
	    $search  = '';
	    // $active_tab = "latest";
        if($this->input->post('search')!='')
		{
			$search = $this->input->post('search');
			$this->db->where('name_english like "%'.trim($this->input->post('search')).'%"');
		}
		// if($this->input->get('selected_tab') != '')
		// {
		// 	$active_tab = 	$this->input->get('selected_tab');
		// }
		
        $this->db->order_by('id','desc');
        $this->db->where('is_delete','no');
        $this->db->where('is_active','yes');
        $this->db->where('is_approve','Approve');
        $this->db->where('employeetypes','Project Based Consulting Staff (PBCS)');
         $this->db->where('career_end_date >',date('Y-m-d'));
        $this->db->where('career_start_date <=',date('Y-m-d'));
       
        $arr_data  = $this->master_model->getRecords('nabcons_career');

        if($this->input->post('search')!='')
		{
			$search = $this->input->post('search');
			$this->db->where('name_english like "%'.trim($this->input->post('search')).'%"');
		}
		// if($this->input->get('selected_tab') != '')
		// {
		// 	$active_tab = 	$this->input->get('selected_tab');
		// }
		
        $this->db->order_by('id','desc');
        $this->db->where('is_delete','no');
        $this->db->where('is_active','yes');
        $this->db->where('is_approve','Approve');
        $this->db->where('employeetypes','Project Based Consulting Staff (PBCS)');
        $this->db->where('career_end_date <=',date('Y-m-d'));
        // $this->db->where('career_start_date <=',date('Y-m-d'));
       
        $arr_data_archive  = $this->master_model->getRecords('nabcons_career');

        // $this->arr_view_data['active_tab']       = $active_tab;
		$this->arr_view_data['menu']	         = 'pbcs';
		$this->arr_view_data['search']	         = $search;
		$this->arr_view_data['arr_data']         = $arr_data;
		$this->arr_view_data['arr_data_archive'] = $arr_data_archive;
		$this->arr_view_data['middle_content']   = 'career';
		$this->load->view('front/common_view',$this->arr_view_data);	
	}
	
	
	
	public function ccs()
	{
	    $search  = '';
	    // $active_tab = "latest";
        if($this->input->post('search')!='')
		{

			$search = $this->input->post('search');
			$this->db->where('name_english like "%'.trim($this->input->post('search')).'%"');
		}

		// if($this->input->get('selected_tab') != '')
		// {
		// 	$active_tab = 	$this->input->get('selected_tab');
		// }
		
        $this->db->order_by('id','desc');
        $this->db->where('is_delete','no');
        $this->db->where('is_active','yes');
        $this->db->where('is_approve','Approve');
         $this->db->where('career_end_date >',date('Y-m-d'));
        $this->db->where('career_start_date <=',date('Y-m-d'));
        $this->db->where('employeetypes','Core Contractual Staff (CCS)');
        $arr_data  = $this->master_model->getRecords('nabcons_career');


        if(  $this->input->post('search')!='')
		{
			$search = $this->input->post('search');
			$this->db->where('name_english like "%'.trim($this->input->post('search')).'%"');
		}
		// if($this->input->get('selected_tab') != '')
		// {
		// 	$active_tab = 	$this->input->get('selected_tab');
		// }
		
        $this->db->order_by('id','desc');
        $this->db->where('is_delete','no');
        $this->db->where('is_active','yes');
        $this->db->where('is_approve','Approve');
        $this->db->where('career_end_date <=',date('Y-m-d'));
        // $this->db->where('career_start_date >=',date('Y-m-d'));
        $this->db->where('employeetypes','Core Contractual Staff (CCS)');
        $arr_data_archive  = $this->master_model->getRecords('nabcons_career');


        // $this->arr_view_data['active_tab']       = $active_tab;
		$this->arr_view_data['menu']	         = 'ccs';
		$this->arr_view_data['search']	         = $search;
		$this->arr_view_data['arr_data']         = $arr_data;
		$this->arr_view_data['arr_data_archive'] = $arr_data_archive;
		$this->arr_view_data['middle_content']   = 'career';
		$this->load->view('front/common_view',$this->arr_view_data);	
	}

}