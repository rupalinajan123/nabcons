<?php 
//   Controller for: home page
// Author: priyanka dalvi
// last updated : 19-10-2020 
defined('BASEPATH') OR exit('No direct script access allowed');

class Search extends CI_Controller 
{
	 
	function __construct()
	{

        parent::__construct();

        $this->arr_view_data = [];
	 }
	 

 	public function index()
	{ 
		$aData     = array();
		$keyword   = trim($this->input->post('keyword')); 

		$aKeywords = preg_split("/[\s,-]+/",trim($keyword));
		$aSearch['type'] ="";
		if($keyword!=''){
			/*page search*/
		 
			$this->db->where(" name_english like '%".$keyword."%'   OR description_english like '%".$keyword."%' ");
			$pagemaster = $this->master_model->getRecords('nabcons_blogs');
			
			foreach($pagemaster as $page)
			{
				 
				$aSearch_Blog['id']                  = $page['id'];
				$aSearch_Blog['name_english']        = $page['name_english'];
				$aSearch_Blog['name_hindi']          = $page['name_hindi'];
				$aSearch_Blog['blog_date']           = $page['blog_date'];
				$aSearch_Blog['type']                = 'blog';
				$aSearch_Blog['description_english'] = $page['description_english'];
				$aSearch_Blog['description_hindi']   = $page['description_hindi'];//base_url().'information/details/'.$page['url_word'];
				$this->arr_view_data['aSearch_Blog'][] = $aSearch_Blog;
			}
			/*page search end*/

			
			/*backlog position search*/
			$this->db->where("name_english like '%".$keyword."%'");
			$tabledata = $this->master_model->getRecords('nabcons_tenders');
			
			foreach($tabledata as $info)
			{
				 
				$aSearch_tender['id']                    = $info['id'];
				$aSearch_tender['name_english']          = $info['name_english'];
				$aSearch_tender['name_hindi']            = $info['name_hindi'];
				$aSearch_tender['start_date']            = $info['start_date'];
				$aSearch_tender['end_date']              = $info['end_date'];
				$aSearch_tender['type']                  = 'tender';
				$aSearch_tender['document']              = $info['document'];
				$this->arr_view_data['aSearch_tender'][] = $aSearch_tender;
			}
			/*backlog position search end*/


			/*career position search*/
			
		 	$this->db->where("name_english like '%".$keyword."%'");
			$tabledata = $this->master_model->getRecords('nabcons_career');
			foreach($tabledata as $info){
				
				$aSearch_career['id']                    = $info['id'];
				$aSearch_career['name_english']          = $info['name_english'];
				$aSearch_career['name_hindi']            = $info['name_hindi'];
				$aSearch_career['url']                   = $info['url'];
				$aSearch_career['url_title_english']     = $info['url_title_english'];
				$aSearch_career['url_title_hindi']       = $info['url_title_hindi'];
				$aSearch_career['document_name_hindi']   = $info['document_name_hindi'];
				$aSearch_career['document_name_english'] = $info['document_name_english'];
				$aSearch_career['type']                  = 'career';
				$aSearch_career['career_date']           = isset($info['career_date'])&&$info['career_date']!=''?$info['career_date']:''; ;
				$aSearch_career['document']              =  base_url() ."uploads/career/".$info['document'];
				$this->arr_view_data['aSearch_career'][] = $aSearch_career;
			}
			/*career position search end*/

			/*backlog position search*/
			$this->db->where("(page_type = 'innerpage') and (title_english like '%".$keyword."%' OR title_hindi like '%".$keyword."%' OR meta_keyword like '%".$keyword."%' OR meta_desc like '%".$keyword."%' OR desc_hindi like '%".$keyword."%' OR desc_english like '%".$keyword."%' OR url_word like '%".$keyword."%') ");
			$tabledata = $this->master_model->getRecords('page_master');
			foreach($tabledata as $info)
			{
				 
				$aSearch_page['id']            = $info['pageid'];
				$aSearch_page['title_hindi']   = $info['title_hindi'];
				$aSearch_page['title_english'] = $info['title_english'];
				$aSearch_page['desc_hindi']    = $info['desc_hindi'];
				$aSearch_page['desc_english']  = $info['desc_english'];
				$aSearch_page['type']          = 'page';
				$aSearch_page['url_word']      = $info['url_word'];
				$this->arr_view_data['aSearch_page'][] = $aSearch_page;
			}
			/*backlog position search end*/
			 
		}

		 
		
		 
		$this->arr_view_data['middle_content']  = 'search';
		$this->arr_view_data['keyword']  = $keyword;
		$this->load->view('front/common_view',$this->arr_view_data);	
	}
}