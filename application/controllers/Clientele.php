<?php 
//   Controller for: home page
// Author: priyanka dalvi
// last updated : 19-10-2020 
defined('BASEPATH') OR exit('No direct script access allowed');

class Clientele extends CI_Controller {
	 
	function __construct() {

        parent::__construct();

        $this->arr_view_data = [];
	 }
	 

 	public function index()
	{ 
        $this->db->order_by('id','asc');
        $this->db->where('is_active','yes');
        $arr_stateGov  = $this->master_model->getRecords('nabcons_cliental_categories');


         //$where = "flag = 1";
        $testimonials  = $this->master_model->getRecords('nabcons_testimonial_master',array('flag'=>1));
		 
		$this->arr_view_data['arr_stateGov']      = $arr_stateGov;
		$this->arr_view_data['testimonials']      = $testimonials;
		
		$this->arr_view_data['middle_content']    = 'clientele';
		$this->load->view('front/common_view',$this->arr_view_data);	
	}




}