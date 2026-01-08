<!--Bootstrap-->
<!-- <link rel="stylesheet" href="<?php //echo base_url(); ?>assets/admin/css/bootstrap.min.css">
<script src="<?php //echo base_url(); ?>assets/admin/js/bootstrap.min.js"></script>
 -->
<?php 

  $main_obj_array = array("Task1" => "Desk Review & Survey Tools", "Task2" => "Field Survey", "Task3" => "Data Analysis", "Task4" => "Report Writing");

  $sub_obj_array = array("Task1" => array("LR" => "Literature Review", "FM" => "Finalization of approach & Methodology", "PT" => "Pilot testing", "FQ" => "Finalization of Questionnaire"), "Task2" => array("TFE" => "Training of the field enumerators", "FS" => "Field Survey"), "Task3" => array("DCon" => "Data Consolidation", "DC" => "Data Cleaning", "ACD" => "Analysis of the survey data"), "Task4" => array("FR" => "Finalization of the report", "WD" => "Report writing Draft & Final report"));


?>
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
     <?php echo $page_title; ?>
     <div style="float:right; padding:2px;">
      <a  href="<?php echo base_url(); ?>webmanager/nefs"><button class="btn bg-info margin">Back</button></a>
    </div>  
    </h1>
  </section>
  <span class="clearfix"> </span>
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="box box-primary">
            <? $this->load->view('admin/layout/admin_alert') ?>
            <div class="card card-primary card-outline">
              <div class="card-body  table-responsive">

                <div class="card card-primary card-tabs">
                 <div class="card-header p-0 pt-1">
                  <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                    <li class="nav-item">
                      <a class="nav-link" id="active_tab" data-toggle="pill" href="<?php echo base_url(); ?>webmanager/NEFS" role="tab" aria-controls="custom-tabs-one-profile" aria-selected="false">Activity Chart</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="prjloading_tab" data-toggle="pill" href="<?php echo base_url(); ?>webmanager/NEFS/projectstaff_loading_chart" role="tab" aria-controls="custom-tabs-one-messages" aria-selected="false">Project Staff Loading Chart</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="renumeration_tab" data-toggle="pill" href="<?php echo base_url(); ?>webmanager/NEFS/renumeration_cost" role="tab" aria-controls="custom-tabs-one-settings" aria-selected="false">Remuneration Cost</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="reimbursable_tab" data-toggle="pill" href="<?php echo base_url(); ?>webmanager/NEFS/reimbursable_cost" role="tab" aria-controls="custom-tabs-one-settings" aria-selected="false">Reimbursable Cost</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="miscellaneous_tab" data-toggle="pill" href="<?php echo base_url(); ?>webmanager/NEFS/miscellaneous_cost" role="tab" aria-controls="custom-tabs-one-settings" aria-selected="false">Miscellaneous Cost</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="prjsumm_tab" data-toggle="pill" href="<?php echo base_url(); ?>webmanager/NEFS/project_summary" role="tab" aria-controls="custom-tabs-one-settings" aria-selected="false">Project Summary</a>
                    </li>
                  </ul>
                </div>
              </div>

          
                <div class="card-body">
                  <div class="tab-content" id="custom-tabs-one-tabContent">

                    <div class="tab-pane fade show active" id="active_tab" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                      <?php $this->load->view("admin/NEFS/activity_chart"); ?>
                    </div>

                  </div>
                </div>

              </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>


<script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>

<script type="text/javascript">
  var sub_obj_array = '<?php echo json_encode($sub_obj_array); ?>';

  function sub_objective(main_obj){

    var mySelect = $('#sub_obj');

    $.each(JSON.parse(sub_obj_array), function(idx, obj) {
      if(main_obj == idx){
        $.each(obj, function(val, text) {
          $("#sub_obj").append("<option value='"+val+"'>"+text+"</option>");
        });
      }
    });
  }

  // Cloning Form
  var id_count = 1;
  $('.add').on('click', function() {
    var source = $('.deliverable1:first'), clone = source.clone();
    clone.find(':input').attr('id', function(i, val) {
      return val + id_count;
    });
    clone.appendTo('.deliverable1-append');
    id_count++;
  });

  // Removing Form Field
  $('body').on('click', '.remove', function() {
    var closest = $(this).closest('.deliverable1').remove();
  });
</script>

