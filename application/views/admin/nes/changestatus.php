
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
     <?php echo $page_title; ?>
     
     <div style="float:right; padding:2px;">
     <a  href="#" onclick="history.go(-1);"><button class="btn bg-info margin">Back </button></a>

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
              <form role="form" method="post" onsubmit="return validateForm()">
                 
               <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

                <div class="box-body">

                  <div class="form-group row">
                    <div class="col-md-12">
                           
                                <label>Status<span class="text-danger">*</span> </label>
                             
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="status" value="Approved" <?php if(isset($arr_data) && $arr_data[0]['vertical_status']=='Approved') echo 'checked'; ?>>
                                    <label class="form-check-label" for="status">Approve</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="status" value="Rejected" <?php if(isset($arr_data) && $arr_data[0]['vertical_status']=='Rejected') echo 'checked'; ?>>
                                    <label class="form-check-label" for="status">Reject</label>
                                </div>
                           
                            
                            <div class="text-danger"><?php echo form_error('status');?></div>
                            <span class="text-danger" id="status_error" style="display:none"></span>
                    </div>

                    <div class="col-md-6">
                      <label for="remark">Remark<font color="red"></font> </label>
                      <textarea placeholder="Enter Remark" name="remark" class="form-control" id="remark"  rows="3" ><?php if(isset($arr_data) && isset($arr_data[0]['vertical_remark'])) echo $arr_data[0]['vertical_remark']; ?></textarea>
                      <span class="text-danger" id="remark_error" style="display:none"></span>
                            <div class="text-danger"><?php echo form_error('remark');?></div>
                    </div>
                  </div>

              </div>

              <div class="box-footer">
                <button type="submit" class="btn btn-primary sub_but" name="submit"  value="submit" >Submit</button>
              </div></div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</div>


<script>
function validateForm() 
{

  $("#status_error").hide();
  $("#remark_error").hide();

  
    if($('input[type=radio][name=status]:checked').length == 0)
      {
          $('#status_error').text('Please Select Status.');
         $( "#status" ).focus();
        $('#status_error').show();
        return false;
      }

       var radioValue = $("input[type=radio][name=status]:checked").val();
       //alert(radioValue);
      var remark = $('#remark').val();
      if ((remark == '' || remark ==null) && radioValue=='Rejected') 
      {
        $('#remark_error').text('Please Enter Remark.');
        $( "#remark" ).focus();
        $('#remark_error').show();
        return false;
      }
  
  
}
</script>