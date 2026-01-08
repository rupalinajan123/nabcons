<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Zonaloffice extends CI_Controller {
	 
	function __construct() {

        parent::__construct();

        $this->arr_view_data = [];
	 }
	 

 	public function index()
	{ 
	    $selectarray=[
	        "url_word"=>"zonaloffices",
	        ];
        $this->db->order_by('pageid','asc');
        $this->db->where('status','Active');
        $zonaloffices  = $this->master_model->getRecords('nabcons_page_master',$selectarray);
        $selectarraynew=[
	        "url_word"=>"regionaloffices"
	        ];
        $this->db->order_by('pageid','asc');
        $this->db->where('status','Active');
        $regionaloffices  = $this->master_model->getRecords('nabcons_page_master',$selectarraynew);
		$this->arr_view_data['zonaloffices']      = $zonaloffices;

		 $selectarraynodal=[
	        "url_word"=>"nodal_officers"
	        ];
		$nodaloffices  = $this->master_model->getRecords('nabcons_page_master',$selectarraynodal);
		$this->arr_view_data['nodaloffices']      = $nodaloffices;


		$this->arr_view_data['regionaloffices']    = $regionaloffices;
		
		$this->arr_view_data['middle_content']    = 'zonalregionaloffices';
		$this->load->view('front/common_view',$this->arr_view_data);	
	}




}