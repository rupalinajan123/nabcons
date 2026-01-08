<?php 
//   Controller for: home page
// Author: priyanka dalvi
// last updated : 19-10-2020 
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog extends CI_Controller {
	 
	function __construct() {

        parent::__construct();

        $this->arr_view_data = [];
	 }
	
	 

	public function details($enc_id)
	{ 

		if(  $enc_id!='')
		{
			$id = $enc_id;
			if(is_numeric($id))
			{
				$this->db->where('id',$id);
		        $this->db->where('is_delete','no');
		        $this->db->where('is_active','yes');
		        $arr_data  = $this->master_model->getRecords('nabcons_blogs');


		        if(empty($arr_data))
		        {
		        	redirect(base_url());
		        }

		        $this->db->where('id!=',$id);
		        $this->db->where('is_delete','no');
		        $this->db->where('is_active','yes');
		        $this->db->order_by('id','desc');
		        $this->db->limit('5');
		        $arr_data_recent  = $this->master_model->getRecords('nabcons_blogs');


				$this->arr_view_data['arr_data']        = $arr_data;
				$this->arr_view_data['arr_data_recent'] = $arr_data_recent;
				$this->arr_view_data['middle_content']   = 'blog_detail';
				$this->load->view('front/common_view',$this->arr_view_data);	
			}
	       
		}
		else
		{
			redirect(base_url());
		}
      
	}

	public function show_internal_blogs()
	{
		
		$this->db->where('is_delete','no');
		$this->db->where('is_active','yes');
		$this->db->where('type','internal');
		$this->db->or_where('type','both');
		$arr_data  = $this->master_model->getRecords('nabcons_blogs');
		 
		$this->arr_view_data['arr_data']        = $arr_data;
		$this->arr_view_data['middle_content']   = 'show_internal_blogs';
		$this->load->view('front/common_view',$this->arr_view_data);
	}

 


}