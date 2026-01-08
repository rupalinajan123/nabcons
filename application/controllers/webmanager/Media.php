<?php 
//   Controller for: home page
// Author: priyanka dalvi
// last updated : 19-10-2020 
defined('BASEPATH') OR exit('No direct script access allowed');

class Media extends CI_Controller {
	 
	function __construct() {

        parent::__construct();

        $this->arr_view_data = [];
	 }
	
	public function index()
	{ 
		$where = "flag = 1";
        $imgGallery_data  = $this->master_model->getRecords('nabcons_image_master',$where);

        $this->arr_view_data['imgGallery_data']     = $imgGallery_data;
		$this->arr_view_data['page_title']     = "Image Gallery";
		$this->arr_view_data['middle_content'] = 'image_gallery'; //view
		$this->load->view('front/common_view',$this->arr_view_data);
	}

	public function events()
	{ 
		$where = "flag = 1";
        $event_data  = $this->master_model->getRecords('nabcons_event_master',$where);
		$this->arr_view_data['event_data']     = $event_data;
		$this->arr_view_data['page_title']     = "Events";
		$this->arr_view_data['middle_content'] = 'events'; //view
		$this->load->view('front/common_view',$this->arr_view_data);

		//$this->load->view('front/events',$this->arr_view_data);
	}

	public function video_gallery()
	{ 
		$where = "flag = 1";
        $videoGallery_data  = $this->master_model->getRecords('nabcons_event_master',$where);

		$this->arr_view_data['videoGallery_data'] = $videoGallery_data;
		$this->arr_view_data['page_title']     = "Video Gallery";
		$this->arr_view_data['middle_content'] = 'video_gallery'; //view
		$this->load->view('front/common_view',$this->arr_view_data);
	}

}