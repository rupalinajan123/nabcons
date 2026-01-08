<?php 

  $short_duration_array = array("CN" => "Concept Note", "DPR" => "DPR", "S" => "Surveys", "OTM" => "One Time Monitoring/ Evaluation Studies", "FS" => "Feasibility Study", "CB" => "Capacity Building /exposure visits/ Training Program", "O" => "Others");

  $long_duration_array = array("PMC" => "PMC", "PMA" => "PMA", "PMU" => "PMU", "CM" => "Concurrent Monitoring", "E" => "Evaluation", "T" => "TSA /CTSA/RSA", "U" => "Unit based projects /Verification", "MH" => "Manpower Hiring", "OTH" => "Others");

?>

<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
     <?php echo $page_title; ?>
   
     <div style="float:right; padding:2px;">
   <a  href="<?php echo $module_url_path; ?>"><button class="btn bg-info margin">Back</button></a>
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
          <?php $this->load->view('admin/layout/admin_alert'); ?>
          <div class="card card-primary card-outline">
            <div class="card-body  table-responsive">
              <form role="form" id="myForm" method="post">
                 
               <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

                <div class="box-body">
                  <input type="hidden" name="other_value" id="other_value" value="<?php echo !empty($arr_data)&&$arr_data[0]['other_duration_details']!=''?$arr_data[0]['other_duration_details']:set_value('other_duration_details'); ?>">
                  <div class="form-group">
                    <label for="exampleInputEmail1">
                      Project Name <font color="red">*</font>
                    </label>
                    <input type="text" placeholder="Enter Project Name"  value="<?php echo !empty($arr_data)&&$arr_data[0]['name']!=''?$arr_data[0]['name']:set_value('name'); ?>"  name="name" class="form-control" id="name">
                    
                    <span id="nm_error" class="error-red">
                      <?php echo form_error('name'); ?>
                    </span>
                  </div>

                  <div class="form-group">
                    <label for="exampleInputEmail1">
                     Project Type <font color="red">*</font>
                    </label>
                    <select name="type" class="form-control" placeholder="Project Type" id="project_type">
                      <option value="">-- Please Select --</option>
                      <?php if(!empty($arr_data)&&$arr_data[0]['type']!='') { ?>
                        <?php if($arr_data[0]['type'] == 'short') { ?>
                          <option value="short" selected>Short Term Project</option>
                          <option value="long">Long Term Project</option>
                        <?php } ?>
                        <?php if($arr_data[0]['type'] == 'long') { ?>
                          <option value="short">Short Term Project</option>
                          <option value="long" selected>Long Term Project</option>
                        <?php } ?>
                      <?php } else { ?>
                          <option value="short">Short Term Project</option>
                          <option value="long">Long Term Project</option>
                      <?php } ?>

                     <!--  <option value="long">Long Term Project</option> -->
                    </select>
                     <span id="project_type_err" class="error-red">
                      <?php echo form_error('type'); ?></span>
                  </div>

                  <div class="shortTermDurationDiv d-none">
                      <div class="form-group">
                        <label for="short_duration">Nature of Project <font color="red">*</font></label>
                        <select class="form-control shortDuration" id="short_duration" name="short_duration">
                          <option value="">Select</option>
                          <?php if(!empty($arr_data)&&$arr_data[0]['duration_details']!='') { ?>
                            <?php foreach ($short_duration_array as $key => $value) { ?>
                                <?php if($arr_data[0]['duration_details'] == $key) { ?>
                                  <option value="<?php echo $key; ?>" selected><?php echo $value; ?></option>
                                <?php } else { ?>
                                  <option value="<?php echo $key; ?>"><?php echo $value; ?></option>
                                <?php } ?> 
                            <?php } ?>
                          <?php } else { ?>
                            <?php foreach ($short_duration_array as $key => $value) { ?>
                              <option value="<?php echo $key; ?>"><?php echo $value; ?></option>
                            <?php } ?>
                          <?php } ?>
                        </select>
                        <span id="short_duration_err" class="error-red">
                              <?php echo form_error('short_duration'); ?>
                            </span>
                        
                      </div>
                      <div class="form-group" id="show1">
                        <input type="text" name="other_short_duration" class="form-control" value="" placeholder="Enter Other Duration Details" id="short_other" value="">
                        <span id="other_short_duration_err" class="error-red">
                              <?php echo form_error('other_short_duration'); ?>
                            </span>
                      </div>
                  </div>

                  <div class="longTermDurationDiv d-none">
                      <div class="form-group">
                        <label for="long_duration">Nature of Project <font color="red">*</font></label>
                        <select class="form-control" id="long_duration" name="long_duration">
                          <option value="">Select</option>
                        <?php if(!empty($arr_data)&&$arr_data[0]['duration_details']!='') { ?>
                          <?php foreach ($long_duration_array as $key => $value) { ?>
                                <?php if($arr_data[0]['duration_details'] == $key) { ?>
                                  <option value="<?php echo $key; ?>" selected><?php echo $value; ?></option>
                                <?php } else { ?>
                                  <option value="<?php echo $key; ?>"><?php echo $value; ?></option>
                                <?php } ?> 
                            <?php } ?>
                        <?php } else { ?>
                          <?php foreach ($long_duration_array as $key => $value) { ?>
                            <option value="<?php echo $key; ?>"><?php echo $value; ?></option>
                          <?php } ?>
                        <?php } ?>

                        
                        </select>
                        
                        <span id="long_duration_err" class="error-red">
                              <?php echo form_error('long_duration'); ?>
                            </span>
                      </div>
                      <div class="form-group" id="show2">
                        <input type="text" name="other_long_duration" class="form-control" value="" placeholder="Enter Other Duration Details" id="long_other" value="">
                        <span id="other_long_duration_err" class="error-red">
                              <?php echo form_error('other_long_duration'); ?>
                            </span>
                      </div>
                  </div>
                  <?php if(!empty($arr_data)&&$arr_data[0]['vertical_remark']!='' and ($arr_data[0]['created_by']==$this->session->userdata('nabcons_id') or $this->session->userdata('nabcons_user_role')=='Admin' or 
                  (in_array($arr_data[0]['dept'],$assign_idepartments) and $arr_data[0]['final_submit']=="1"))){?>
                  <div class="form-group">
                    <label for="exampleInputEmail1">
                      Project Status:
                    </label>
                    <?php 

if(!empty($arr_data) && $arr_data[0]['vertical_status'])
{ 
    if($arr_data[0]['vertical_status']=="Approve")
    {
       echo 'Approved';
    } 
     if($arr_data[0]['vertical_status']=="Reject")
    {
       echo 'Rejected';
    } 
    else
    {
      $arr_data[0]['vertical_status'];
    }  
}
                    ?>
                  </div>
                  
                  <div class="form-group">
                    <label for="exampleInputEmail1">
                      Vertical Head Remark:
                    </label>
                    <?php echo !empty($arr_data)&&$arr_data[0]['vertical_remark']!=''?$arr_data[0]['vertical_remark']:''; ?>
                  </div>
                 <?php }?> 

                </div>

                <div class="box-footer">
                    <?php if(empty($arr_data) or $arr_data[0]['vertical_status']!='Approve'){?>
                  <button style="display:none;" type="submit" class="btn btn-primary sub_but" name="submit" id="btnsubmit" value="submit" >Submit</button>
                  <button id="sendbutton" class="btn btn-primary sub_but" onclick="return valfun();">Submit</button>
                  <?php }?>
                </div>
              </form>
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

function valfun()
{
    $('#nm_error').html('');
    $('#project_type_err').html('');
    $('#short_duration_err').html('');
    $('#other_short_duration_err').html('');
    $('#long_duration_err').html('');
    $('#other_long_duration_err').html('');
    
    var name = $('#name').val();
    if(name == '')
    {
        $('#nm_error').html('The Project Name field is required.');
        return false;
    }
    var project_type = $('#project_type').val();
    if(project_type == '')
    {
        $('#project_type_err').html('The Project Type field is required.');
        return false;
    }
    
    if(project_type=='short')
    {
        var short_duration = $('#short_duration').val();
        if(short_duration == '')
        {
            $('#short_duration_err').html('The Nature of Project field is required.');
            return false;
        }
        else if(short_duration=='O')
        {
            var other_short_duration = $('#short_other').val();
            if(other_short_duration == '')
            {
                $('#other_short_duration_err').html('The Other Short Duration field is required.');
                return false;
            }
        }
        
    }
    if(project_type=='long')
    {
        var long_duration = $('#long_duration').val();
        if(long_duration == '')
        {
            $('#long_duration_err').html('The Nature of Project field is required.');
            return false;
        }
        
        else if(long_duration=='OTH')
        {
            var other_long_duration = $('#long_other').val();
            if(other_long_duration == '')
            {
                $('#other_long_duration_err').html('The Other Long Duration field is required.');
                return false;
            }
        }
            
        
        
    }
   
    $('#sendbutton').prop('disabled', true);
    $('#btnsubmit').click();
    
    
}


  $('#show1').hide();
  $('#show2').hide();
  $('#short_duration,#long_duration').change(function() {
    if($(this).val() == 'O'){
      $('#show1').show();
      //$("#short_other").prop('required',true);
    }
    else{
      $('#show1').hide();
    }
    if($(this).val() == 'OTH'){
      $('#show2').show();
      //$("#long_other").prop('required',true);
    }
     else{
      $('#show2').hide();
    }
  });

  if($('#short_duration').val() == 'O')
  {
    $('#show1').show();
    $('#short_other').val($('#other_value').val());
  }
  if($('#long_duration').val() == 'OTH')
  {
    $('#show2').show();
    $('#long_other').val($('#other_value').val());
  }


  $(document).on('change', '#project_type', function(){
    var projectType = $('#project_type').val();
    if(projectType == 'short')
    {
      $('.shortTermDurationDiv').removeClass('d-none');
      $('.longTermDurationDiv').addClass('d-none');
      //$("#short_duration").prop('required',true);
    }
    if(projectType == 'long')
    {
      $('.longTermDurationDiv').removeClass('d-none');
      $('.shortTermDurationDiv').addClass('d-none');
      //$('#long_duration').prop('required',true);
    } 
  });

  var projectType = $('#project_type').val();
    if(projectType == 'short')
    {
      $('.shortTermDurationDiv').removeClass('d-none');
      $('.longTermDurationDiv').addClass('d-none');
      //$("#short_duration").prop('required',true);
    }
    if(projectType == 'long')
    {
      $('.longTermDurationDiv').removeClass('d-none');
      $('.shortTermDurationDiv').addClass('d-none');
      //$('#long_duration').prop('required',true);
    }

</script>