<?php 
//   Controller for: home page
// Author: priyanka dalvi
// last updated : 19-10-2020 
defined('BASEPATH') OR exit('No direct script access allowed');

class Tender extends CI_Controller {
	 
	function __construct() {

        parent::__construct();

        $this->arr_view_data = [];
	 }
	 

 	public function index()
	{ 
		$year = $month = '';
		$active_tab = "latest";
		if(  $this->input->get('year')!='')
		{
			$year = trim($this->input->get('year'));
			$this->db->where('year(start_date)',$year);
		}

		if( $this->input->get('month')!='')
		{
			$month = trim($this->input->get('month'));
			$this->db->where('month(start_date)',$month);
		}

		if($this->input->get('selected_tab') != '')
		{
			$active_tab = 	$this->input->get('selected_tab');
		}


		$this->db->order_by('id','desc');
        $this->db->where('is_delete','no');
        $this->db->where('is_active','yes');
        $this->db->where('is_approve','Approve');
        $this->db->where('end_date >=',date('Y-m-d'));
        $this->db->where('start_date <=',date('Y-m-d'));
        $arr_data  = $this->master_model->getRecords('nabcons_tenders');
       // echo $this->db->last_query();

        if(  $this->input->get('year')!='')
		{
			$this->db->where('year(start_date)',$year);
		}

		if( $this->input->get('month')!='')
		{
			$this->db->where('month(start_date)',$month);
		}

        $this->db->order_by('id','desc');
        $this->db->where('is_delete','no');
        $this->db->where('is_active','yes');
        $this->db->where('is_approve','Approve');
        $this->db->where('end_date <=',date('Y-m-d'));
        // $this->db->where('start_date <=',date('Y-m-d'));
        $arr_data_archive  = $this->master_model->getRecords('nabcons_tenders');


      
		$this->arr_view_data['active_tab']       = $active_tab;
		$this->arr_view_data['year']             = $year;
		$this->arr_view_data['month']            = $month;
		$this->arr_view_data['arr_data'] = $arr_data;
		$this->arr_view_data['arr_data_archive'] = $arr_data_archive;
		$this->arr_view_data['arr_data']         = $arr_data;
		$this->arr_view_data['middle_content']   = 'tender';
		$this->load->view('front/common_view',$this->arr_view_data);	
	}

}