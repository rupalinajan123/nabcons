<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Information extends CI_Controller {

	public function __construct()
	{
		 parent::__construct(); 
	}


	public function data()
	{

		$data=array("middle_content"=>'test_data');
		$this->load->view('front/common_view',$data);
	}
	public function details()
	{	
		if($this->uri->segment(3)=="")
		{
		 	redirect(base_url());
		}	
		$data=array();	
		$page = $this->uri->segment(3);
		$page_type="complete";
		$this->db->where('status','Active');
		$this->db->where('url_word',$page);
		$detail_data = $this->master_model->getRecords('page_master',array('url_word'=>$page));

		if($page == 'aboutus')
		{
		    $this->db->where('is_delete','no');
		    $this->db->order_by("year", "asc");
		    $growthstory_data = $this->master_model->getRecords('nabcons_growthstory');
		}
		else
		{
		    $growthstory_data = '';
		}

		if(count($detail_data) > 0 )	
		{
				$meta_key=$detail_data[0]['meta_keyword'];
				$meta_desc=$detail_data[0]['meta_desc'];
				$last_modified = $detail_data[0]['last_modified'];
			
				if($this->session->userdata('nabcons_site_language')=='EN')
				{
					$page_title=$detail_data[0]['title_english'];
					$page_desc=$detail_data[0]['desc_english'];
				}
				else
				{
					$page_title=$detail_data[0]['title_hindi'];
					$page_desc=$detail_data[0]['desc_hindi'];
				}
				$data=array("middle_content"=>'cms_detail_page',
								"page_title"=>$page_title,
								"page_desc"=>$page_desc,
								"meta_key"=>$meta_key,
								"meta_desc"=>$meta_desc,
								"breadcrums" =>$detail_data[0]['breadcrums'],
								"page_details" =>$detail_data,
								"growthstory_details" =>$growthstory_data,
								"last_modified" => $last_modified,
							);
		}
		else
		{
			//$data=array("middle_content"=>'page_not_found');
			redirect(base_url().'information/details/page-not-found');
		}
		$this->load->view('front/common_view',$data);	
	}

	public function not_found()
	{
		redirect(base_url().'information/details/page-not-found');
	}
	
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */