<?php 
// Author: Suraj Malpure
// last updated : 22-12-2020 
defined('BASEPATH') OR exit('No direct script access allowed');

class Right_to_information extends CI_Controller {
	 
	function __construct() {

        parent::__construct();

        $this->arr_view_data = [];
	 }
	
	public function index()
	{
		$this->data['middle_content']   = 'right_to_information';
		$this->load->view('front/common_view',$this->data);	
	}

}