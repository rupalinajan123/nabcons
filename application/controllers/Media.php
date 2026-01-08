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
		//$where = "flag = 1";
		$this->db->order_by('img_id','desc');
        $imgGallery_data  = $this->master_model->getRecords('nabcons_image_master',array('flag'=>1));

        $this->arr_view_data['imgGallery_data']     = $imgGallery_data;
		$this->arr_view_data['page_title']     = "Image Gallery";
		$this->arr_view_data['middle_content'] = 'image_gallery'; //view
		$this->load->view('front/common_view',$this->arr_view_data);
	}

	public function events_old()
	{ 
		//$where = "flag = 1 and status = 1 ";
        $event_data  = $this->master_model->getRecords('nabcons_event_master',array('flag'=>1, 'status' =>1));
		$this->arr_view_data['event_data']     = $event_data;
		$this->arr_view_data['page_title']     = "Events";
		$this->arr_view_data['middle_content'] = 'events'; //view
		$this->load->view('front/common_view',$this->arr_view_data);

		//$this->load->view('front/events',$this->arr_view_data);
	}

	/* added by pdmashri*/
	public function events()
	{ 
		//$where = "flag = 1 and status = 1 ";
		$this->db->where('end_date >=',date('Y-m-d'));
        $this->db->where('start_date <=',date('Y-m-d'));
        $event_data  = $this->master_model->getRecords('nabcons_event_master',array('flag'=>1, 'status' =>1));


        $year = $month = '';
		$active_tab = "latest";
		 
		if($this->input->get('selected_tab') != '')
		{
			$active_tab = 	$this->input->get('selected_tab');
		}


		$this->db->order_by('event_id','desc');
        $this->db->where('flag',1);
        $this->db->where('status',1);
        $this->db->where('is_approve','Approve');
        $this->db->where('end_date >=',date('Y-m-d'));
         $this->db->where('start_date <=',date('Y-m-d'));
        $arr_data  = $this->master_model->getRecords('nabcons_event_master');
    //    echo $this->db->last_query();

         
        $this->db->order_by('event_id','desc');
        $this->db->where('flag',1);
        $this->db->where('status',1);
        $this->db->where('is_approve','Approve');
        $this->db->where('end_date <=',date('Y-m-d'));
        $this->db->where('start_date <=',date('Y-m-d'));
        $arr_data_archive  = $this->master_model->getRecords('nabcons_event_master');
		// echo $this->db->last_query();
		// echo "<pre>";
        // print_r($arr_data_archive);die;


      
		$this->arr_view_data['active_tab']       = $active_tab;
 		$this->arr_view_data['arr_data_archive'] = $arr_data_archive;
		$this->arr_view_data['arr_data']         = $arr_data;
		$this->arr_view_data['event_data']     = $event_data;
		$this->arr_view_data['page_title']     = "Events";
		$this->arr_view_data['middle_content'] = 'events_new'; //view
		$this->load->view('front/common_view',$this->arr_view_data);

	 
	}

	public function event_details($enc_id,$type='')
	{
		if(  $enc_id!='')
		{
			$id = $enc_id;
			if(is_numeric($id))
			{
				$this->db->where('event_id',$id);
		        $this->db->where('flag',1);
       		    $this->db->where('status',1);
		        $arr_data  = $this->master_model->getRecords('nabcons_event_master');

 

		        if($type!='' && $type == 'upcoming')
		        {
		        	 $this->db->where('end_date >',date('Y-m-d'));
        			 $this->db->where('start_date <=',date('Y-m-d'));
		        }
		        else if($type!='' && $type == 'archive')
		        {
		        	  $this->db->where('end_date <',date('Y-m-d'));
     				  $this->db->where('start_date <=',date('Y-m-d'));

		        }


		        $this->db->where('event_id!=',$id);
		        $this->db->where('flag',1);
        		$this->db->where('status',1);
		        $this->db->order_by('event_id','desc');
		        $this->db->limit('5');
		        $arr_data_recent  = $this->master_model->getRecords('nabcons_event_master');


				$this->arr_view_data['type']            = $type;
				$this->arr_view_data['arr_data']        = $arr_data;
				$this->arr_view_data['arr_data_recent'] = $arr_data_recent;
				$this->arr_view_data['page_title']      = "Events";
				$this->arr_view_data['middle_content']  = 'event_detail';
				$this->load->view('front/common_view',$this->arr_view_data);	
			}
	       
		}
		else
		{	
			redirect(base_url('/media/events'));
		}
	}

	public function video_gallery()
	{ 
		//$where = "flag = 1 and status = 1 ";
		$this->db->order_by('video_id','desc');
        $video_data  = $this->master_model->getRecords('nabcons_video_master',array('flag'=>1, 'status' =>1));

		$this->arr_view_data['video_data'] = $video_data;
		$this->arr_view_data['page_title']     = "Video Gallery";
		$this->arr_view_data['middle_content'] = 'video_gallery_front'; //view
		$this->load->view('front/common_view',$this->arr_view_data);
	}
	public function news()
	{
	    $this->db->order_by('id','desc');
        $career_data  = $this->master_model->getRecords('nabcons_career',array('is_approve'=>'Approve','is_delete'=>'no','is_active'=>'yes','add_in_whats_new'=>'yes'),'name_english,name_hindi,document as career_doc, date(career_start_date) as start_date');
       
        $this->db->order_by('id','desc');
        $this->db->where('end_date >',date('Y-m-d'));
        $tender_data  = $this->master_model->getRecords('nabcons_tenders',array('is_approve'=>'Approve','is_delete'=>'no','is_active'=>'yes','add_in_whats_new'=>'yes'),'name_english,name_hindi,start_date,end_date,document as tender_doc');

        $this->db->order_by('event_id','desc');
        $event_data  = $this->master_model->getRecords('nabcons_event_master',array('is_approve'=>'Approve','status'=>1,'add_in_whats_new'=>'yes','flag'=>1),'title_english as name_english,title_hindi as name_hindi,start_date,end_date,event_id');
       
	    
	    
    	$this->db->where('is_delete','no');
        $this->db->where('is_active','yes');
        $whtsnew  = $this->master_model->getRecords('nabcons_whats_new');
        $merge_array = array_merge($whtsnew,$career_data,$tender_data,$event_data);
    	usort($merge_array, array("Home",'date_compare'));
        $whtsnew = array_reverse($merge_array);
        $this->arr_view_data['whtsnew'] = $whtsnew;
    	$this->arr_view_data['page_title']     = "What's New";
    	$this->arr_view_data['middle_content'] = 'news'; //view
    	$this->load->view('front/common_view',$this->arr_view_data);
	}

	public function publication()
	{ 
		$search  = '';
		// $active_tab = "latest";
        if(  $this->input->post('search')!='')
		{
          
			$search = $this->input->post('search');
			$this->db->where('name_english like "%'.trim($this->input->post('search')).'%"');
		}
 	    
        //$where = "flag = 1 and status = 1 ";
		$this->db->where('end_date >=',date('Y-m-d'));
        $this->db->where('start_date <=',date('Y-m-d'));
        $publication_data  = $this->master_model->getRecords('nabcons_publication',array('flag'=>1, 'status' =>1));


        $year = $month = '';
		$active_tab = "latest";
		 
		if($this->input->get('selected_tab') != '')
		{
			$active_tab = 	$this->input->get('selected_tab');
		}


		$this->db->order_by('id','desc');
        $this->db->where('flag',1);
        $this->db->where('status',1);
        $this->db->where('end_date >=',date('Y-m-d'));
         $this->db->where('start_date <=',date('Y-m-d'));
        $arr_data  = $this->master_model->getRecords('nabcons_publication');
    //    echo $this->db->last_query();
	  
         
        $this->db->order_by('id','desc');
        $this->db->where('flag',1);
        $this->db->where('status',1);
        $this->db->where('end_date <=',date('Y-m-d'));
        $this->db->where('start_date <=',date('Y-m-d'));
        $arr_data_archive  = $this->master_model->getRecords('nabcons_publication');
        // echo "<pre>";
        // print_r($arr_data_archive);die;


      
		$this->arr_view_data['active_tab']       = $active_tab;
 		$this->arr_view_data['arr_data_archive'] = $arr_data_archive;
		$this->arr_view_data['arr_data']         = $arr_data;
		$this->arr_view_data['publication_data']     = $publication_data;
		$this->arr_view_data['page_title']     = "Publication";
		$this->arr_view_data['middle_content']   = 'publication';
		$this->load->view('front/common_view',$this->arr_view_data);
	}

}