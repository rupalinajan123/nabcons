<?php  //if($this->session->userdata('user_id')=="") { redirect(base_url().'webmanager/admin'); } 	?>
  <?php //$this->load->view('admin/layout/admin_sidebar');?>
   <!-- Content Wrapper. Contains page content -->
   
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header p-3">
    <h1>

     <?php echo 'Lead Count Report'; ?>
     <div style="float:right; padding:2px;">
      
      <a href="<?php echo base_url()?>webmanager/nlms/generate_pdf_report" title="Download the Document"><button class="btn bg-info margin"><span class="fa fa-download"></span> Download Report</button> </a>
      <a  href="<?php echo base_url(); ?>webmanager/nlms/leads"><button class="btn bg-info margin">&nbsp;Back</button></a>
    </div>  


  </h1>
</section>
    
    <style>
    .modal-content{
    position: relative;
    display: flex;
    flex-direction: column;
    margin-top: 50%;
}
</style>


<style type="text/css">
  .blog_main p.blog_data { height: 115px;}
  .box.box-primary { background: #fff;}
</style>




<section class="content">
  <div class="container-fluid">

    <div class="row">
    <div class="col-md-6">
                <section class="content pb-3">
                  <div class="h-100">
                  <div class="card card-row card-primary">
                            <div class="card-header ">
                              <h3 class="card-title">
                                Lead Management
                              </h3>
                              <div class="box-tools pull-right ">
                                    <a href="javascript:void(0)" class="showhide fa fa-minus" data-toggle="collapse" data-target="#collapseExample1" aria-expanded="false" aria-controls="collapseExample" ></a>
                                  </div>
                            </div>
                            <div class="collapse show" id="collapseExample1">
                            <div class="card-body">
                           
                        <div > 
                          
                            <div class="card-header">
                              <h5 class="card-title">
                              	<?php
                              	$lead_generated =$this->master_model->getRecordCount("nabcons_leads");
                              	?>
                                <p>
                                  Lead Generated: <?php echo $lead_generated;?>
                                  </p>
                                </h5>
                            </div>

                            <div class="card-header">
                              <h5 class="card-title">
                              	<?php
                              	$this->db->where('lead_assigned_by="" or lead_assigned_by is null ');
                              	$lead_allocation =$this->master_model->getRecordCount("nabcons_leads");
                              	//echo $this->db->last_query();
                              	?>
                                <p>
                                  Leads Pending At BDU Allocation Stage: <?php echo $lead_allocation;?>
                                  </p>
                                </h5>
                            </div>

                            <div class="card-header">
                              <h5 class="card-title">
                              	<?php
                              	
                              	$this->db->where('lead_assigned_by!="" ');
                              	//$this->db->where('verification_by="" ');
                              	$this->db->where('(vertical_submission_by="" or vertical_submission_by is null) ');
                              	$lead_assessment =$this->master_model->getRecordCount("nabcons_leads");
                              	?>
                                <p>
                                  Leads Under BDU Assessment State: <?php echo $lead_assessment;?>
                                  </p>
                                </h5>
                            </div>

                            <div class="card-header">
                              <h5 class="card-title">
                              	<?php
                              	$this->db->where('lead_assigned_by!="" ');
                              	//$this->db->where('verification_by="" ');
                              	$this->db->where('(vertical_submission_by="" or vertical_submission_by is null) ');
                              	$lead_verticla =$this->master_model->getRecordCount("nabcons_leads");
                              	?>
                                <p>
                                  Leads pending for vertical allotment: <?php echo $lead_verticla;?>
                                  </p>
                                </h5>
                            </div>

                            <div class="card-header">
                              <h5 class="card-title">
                              	<?php
                              	$this->db->where('vertical_submission_by!="" ');
                              	$this->db->where('(costing_by="" or costing_by is null) ');
                              	$lead_verticla_s =$this->master_model->getRecordCount("nabcons_leads");
                              	
                              	?>

                                <p>
                                  Leads Pending at Vertical Spock Allotment: <?php echo $lead_verticla_s;?>
                                  </p>
                                </h5>
                            </div>

                            <div class="card-header">
                              <h5 class="card-title">
                              	<?php
                              	$this->db->where('costing_by!="" ');
                              	$this->db->where('(closing_lead_by="" or closing_lead_by is null) ');
                           
                              	$lead_costing =$this->master_model->getRecordCount("nabcons_leads");
                              	?>
                                <p>
                                  Leads Pending at Vertical Costing Submission: <?php echo $lead_costing;?>
                                  </p>
                                </h5>
                            </div>

                            <div class="card-header">
                              <h5 class="card-title">
                              	<?php
                              	$this->db->where('costing_by!="" ');
                              	$this->db->where('closing_lead_by!="" ');
                              	$this->db->where('(lead_final_status="" or lead_final_status is null) ');
                              	
                              	$lead_Submission =$this->master_model->getRecordCount("nabcons_leads");
                              	?>
                                <p>
                                  Leads Pending for Final Submission: <?php echo $lead_Submission;?>
                                  </p>
                                </h5>
                            </div>

                            <div class="card-header">
                              <h5 class="card-title">
                              	<?php
                              	$this->db->where('costing_by!="" ');
                              	$this->db->where('closing_lead_by!="" ');
                              	$this->db->where('lead_final_status!="" ');
                                $this->db->where('lead_final_status!="Put On Hold" ');
                              	
                              	$lead_Submited =$this->master_model->getRecordCount("nabcons_leads");
                              	?>
                                <p>
                                  Leads Submitted: <?php echo $lead_Submited;?>
                                  </p>
                                </h5>
                            </div>
                            <div class="card-header">
                              <h5 class="card-title">
                                <?php
                                $this->db->where('costing_by!="" ');
                                $this->db->where('closing_lead_by!="" ');
                                $this->db->where('lead_final_status!="" ');
                                $this->db->where('lead_final_status="Put On Hold" ');
                                
                                $lead_Submited =$this->master_model->getRecordCount("nabcons_leads");
                                ?>
                                <p>
                                  Leads Submitted On Hold: <?php echo $lead_Submited;?>
                                  </p>
                                </h5>
                            </div>
                              
                        </div>
                      </div>
                      </div>
                      </div>

                  </div>
                </section>
              </div>

              <div class="col-md-6">
                <section class="content pb-3">
                  <div class="h-100">
                  <div class="card card-row card-primary">
                            <div class="card-header ">
                              <h3 class="card-title">
                                Lead Classification
                              </h3>
                              <div class="box-tools pull-right ">
                                    <a href="javascript:void(0)" class="showhide fa fa-minus" data-toggle="collapse" data-target="#collapseExample5" aria-expanded="false" aria-controls="collapseExample" ></a>
                                  </div>
                            </div>
                            <div class="collapse show" id="collapseExample5">
                            <div class="card-body">
                           
                        <div>
                            <div class="card-header">
                              <h5 class="card-title">
                              	<?php
                              	$lead_quote_submited =$this->master_model->getRecordCount("nabcons_leads",array('type_of_lead'=>'QUOTE'));
                              	?>
                                <p>
                                  Quote Submitted: <?php echo $lead_quote_submited;?>
                                  </a>
                                </h5>
                            </div>

                            <div class="card-header">
                              <h5 class="card-title">
                              	<?php
                              	$lead_eoi_submited =$this->master_model->getRecordCount("nabcons_leads",array('type_of_lead'=>'EOI'));
                              	?>
                                <p>
                                  EOI Submitted: <?php echo $lead_eoi_submited;?>
                                  </a>
                                </h5>
                            </div>

                            <div class="card-header">
                              <h5 class="card-title">
                              	<?php
                              	$lead_bid_submited =$this->master_model->getRecordCount("nabcons_leads",array('type_of_lead'=>'BID'));
                              	?>
                                <p>
                                  Bids Submitted: <?php echo $lead_bid_submited;?>
                                  </a>
                                </h5>
                            </div>
                              
                        </div>
                      </div>
                      </div>
                      </div>

                  </div>
                </section>
              </div>

             

 </div>
 </div>
</div>


  <!-- /.content-wrapper -->

  
<script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>

<script type="text/javascript">
   var base_path = '<?php echo base_url(); ?>';
   
$(document).ready(function(){       
  $('.showhide').click(function() {
      $(this).toggleClass('fa fa-minus');
      $(this).toggleClass('fa fa-plus');
  });
});
</script>




<script>
  $(document).ready(function() {
  $('#profile-modal').modal('show'); //display something
//...

// if you don't want to lose the reference to previous backdrop
$('#profile-modal').modal('hide'); 
$('#profile-modal').data('bs.modal',null); // this clears the BS modal data
//...

// now works as you would expect
$('#profile-modal').modal({backdrop:'static', keyboard:false});
});


// var userdest=$("#userdest").val();
// if(userdest===''|| userdest===null || userdest===NULL)
// {
//     $(".hidemenu").hide();
// }


</script>

<script type="text/javascript">

   function confirm_action_new(ref,evt,msg,id,val)
  {

   var msg = msg || false;



   evt.preventDefault();  

   swal({

    title: "Are you sure ?",

    text: msg,

    type: "warning",

    showCancelButton: true,

    confirmButtonColor: "#0aa89e",

    confirmButtonText: "Yes",

    cancelButtonText: "No",

    closeOnConfirm: false,

    closeOnCancel: true

  },

  function(isConfirm)

  {

    if(isConfirm==true)

    {
                        //alert('sdfdsf');
                        ajax_status(id,val);
                        // window.location = $(ref).attr('href');

                      }
                      else
                      {
                        $('#status').val('no');
                      }

                    });

 } 


  function ajax_status(id,val)
  {
    if(val!='' && val!='no' && id!='')
    {
      $.ajax({
        url: ""+base_path+"webmanager/blog/approve",
        type: 'POST',
        dataType: 'json',
        async:true,
        data: { 'id':id,'type':val },
        success: function (response) {
          window.location.reload();
        }
      });
    }

  }

 
</script>