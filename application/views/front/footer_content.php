<?php

$CI= &get_instance();
if($_SERVER['REMOTE_ADDR'] != "115.124.115.71")
{

$ip=$_SERVER['REMOTE_ADDR'] ;

$insert_array = array
(
'ip' => $ip, 
'date_added' => date('Y-m-d H:i:s')
);
$query= $this->db
->select('*')
->from('visitor_master')
->where('ip', $ip)
->order_by('visitor_id', 'desc')
->limit(1)
->get();
if ( $query->num_rows() > 0 )
{
  $recordall = $query->row_array();
  $time1 = new DateTime($recordall['date_added']);
  $time2 = new DateTime(date('Y-m-d H:i:s'));
  $timediff = $time1->diff($time2);
if($timediff->h>=1)
{
$id = $this->master_model->insertRecord('visitor_master',$insert_array); 
}
}
else
{
$id = $this->master_model->insertRecord('visitor_master',$insert_array); 
}

}
$cnt_visitor = $this->master_model->getRecordCount('visitor_master');

//last updated
$this->db->select_max('log_created_on');
$query = $this->db->get('logs_master');
$e= $query->result_array();
?><!-- Footer start-->
<footer class="footer" id="footer">
        <div class="footer-top">
        <div class="container">
            <div class="footer-top-bg row">
                <div class="col-lg-8 footer-box">
                    <div class="footer-box-content">
                    <h2> <?php if($this->session->userdata('nabcons_site_language')=='EN'){ echo 'Get in Touch'; }else{ echo 'हमसे जुड़े'; }?></h2>
                    

                    </div>
                </div>
                
                <!-- Box 2 end-->
                <div class="col-lg-4 footer-box">
                    <div class="footer-box-content">
                    <h3> <a href="<?php echo base_url(); ?>contactus"><?php if($this->session->userdata('nabcons_site_language')=='EN'){ echo 'Contact Us'; }else{ echo 'संपर्क करें'; }?>   <i class="fa fa-angle-right"></i></a></h3>
                    </div>
                </div>
                <!-- Box 3 end-->
            </div>
            <!-- Content row end-->
        </div>
        <!-- Container end-->
        </div>
        <!-- Footer top end-->
        <div class="footer-main bg-overlay">
        <div class="container">
            <div class="row">
                <!-- Useful Links -->
                <?php $useful_links_info= $this->master_model->getRecords("page_master",array('url_word'=>"useful-links"));
                  if($this->session->userdata('nabcons_site_language')=='EN'){
                     $links = str_replace("#url#", base_url(), $useful_links_info[0]['desc_english']);
                     $links = str_replace("{url}", 'javascript:void(0)', $links);
                  }else{
                     $links = str_replace("#url#", base_url(), $useful_links_info[0]['desc_hindi']);
                     $links = str_replace("{url}", 'javascript:void(0)', $links);
                  } 
                  echo $links;
                ?>
                <!-- Contact Address -->
                <?php $contact_info= $this->master_model->getRecords("page_master",array('url_word'=>"contact-address"));
                  if($this->session->userdata('nabcons_site_language')=='EN'){
                     $contact = str_replace("#url#", base_url(), $contact_info[0]['desc_english']);
                     $contact = str_replace("{url}", 'javascript:void(0)', $contact);
                  }else{
                     $contact = str_replace("#url#", base_url(), $contact_info[0]['desc_hindi']);
                     $contact = str_replace("{url}", 'javascript:void(0)', $contact);
                  } 
                  echo $contact;
                ?>
                

                <div class="col-lg-3 col-md-12 footer-widget">
                      <h3 class="widget-title">&nbsp;</h3> 
                    
                    <div class="map">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3501.4838223592196!2d77.17516781508107!3d28.64522859025701!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d02967f9643d9%3A0x65e11a07176d5b3f!2sNABARD%20Towers!5e0!3m2!1sen!2sin!4v1600865545374!5m2!1sen!2sin" width="100%" height="200" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
                    </div>
                </div>
            </div>
            <!-- Content row end-->
        </div>
        <!-- Container end-->
        </div>
        <!-- Footer Main-->
        <div class="copyright">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-12">
                        <div class="copyright-info"><span>© <?php echo date('Y')?>. NABCONS. All rights reserved.</span></div>
                    </div>
                     <div class="col-lg-3 col-md-12">
                        <div class="copyright-info"><span><?php if($cnt_visitor <= 0)
{$cnt_visitor = 0;}
echo "Number of Visitors: ". $cnt_visitor;
?></span></div>
                    </div>
                    <div class="col-lg-5 col-md-12">
                        <div class="text-right">Powered by : ESDS Software Solution Ltd.</div>
                    </div>
                </div>
                <!-- Row end-->
            </div>
            <!-- Container end-->
        </div>
        <!-- Copyright end-->
    </footer>
    <!-- Footer end-->

    <div class="back-to-top affix" id="back-to-top" data-spy="affix" data-offset-top="10">
        <button class="btn btn-primary" title="Back to Top"><i class="fa fa-angle-double-up"></i>
        <!-- icon end-->
        </button>
        <!-- button end-->
    </div>
    <!-- End Back to Top-->

</div>
<!--Body Inner end-->

<?php $this->load->view('front/management_popup.php');?>    

    

    

