<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
      <?php echo $module_title; ?>
      <div style="float:right; padding:2px;">
       
      </div>  
    </h1>
  </section>

  <span class="clearfix"> </span>
  <?php $back = $this->uri->segment(3);?>
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
        <form method="post" action="<?php echo base_url(); ?>webmanager/audit_log/action" onsubmit="return validateForm()">
			<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">	
            <div class="form-group row">
                  <div class="col-md-5">
                    <label for="start_date">Start Date<font color="red">*</font></label>
                     <input type="date" placeholder="Start date" name="start_date" class="form-control" id="start_date">
                     <span class="text-danger" id="start_date_error" style="display:none"></span>
                  </div>

                  <div class="col-md-5">
                    <label for="end_date">End Date<font color="red">*</font></label>
                    <input type="date"  placeholder="End Date" name="end_date" class="form-control" id="end_date">
                    <span class="text-danger" id="end_date_error" style="display:none"></span>
                  </div>
                  
                  <div class="col-md-1">
                      <label>&nbsp;</label>
                    <input type="submit" name="export" class="btn-sm btn-success form-control" value="Export">
                    <span></span>
                  </div>
            </div>
        </form>
        
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="card card-primary card-outline">


            <div class="card-body table-responsive" style="overflow:hidden;">

              <?php $this->load->view('admin/layout/admin_alert'); ?>
              
         
                <table id="example" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>No.</th>
                      <th>Module Title </th>
                      <th>Ip Address </th>
                      <th>Log Type</th>
                      <th>Date</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                   
                  </tbody>
                </table>
              
            </div>
          </div>
          <!-- /.box -->

        </div>
      </div>
      <!--/.col (left) -->
      <!-- right column -->

      <!--/.col (right) -->
    </div>
    <!-- /.row -->
  </section>
  <!-- /.content -->
</div>
<script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>

<script>
$(document).ready(function(){
  var datastring = {'<?php echo $this->security->get_csrf_token_name(); ?>':'<?php echo $this->security->get_csrf_hash(); ?>'};
    $('#example').DataTable({
        // Processing indicator
        "processing": true,
        // DataTables server-side processing mode
        "serverSide": true,
        // Initial no order.
        "order": [],
        // Load data from an Ajax source
        "ajax": {
            "data":datastring,
            "url": "<?php echo base_url('webmanager/audit_log/getLists/'); ?>",
            "type": "POST"
        },
        //Set column definition initialisation properties
        "columnDefs": [{ 
            "targets": [0],
            "orderable": false
        },{ 
            "targets": [4],
            "orderable": false
        }]
    });
});
</script>





<script>
function validateForm() 
{
    
    $("#start_date_error").hide();
    $("#end_date_error").hide();
    var submiform='';
    
    
 var start_date =$('#start_date').val();
 
  if (start_date == '' || start_date ==null) 
  {
    $('#start_date_error').text('Please Enter Start Date.');
    $('#start_date_error').show();
    submiform=false;
  }
    
  var end_date = $('#end_date').val();
  
  if (end_date == '' || end_date ==null) 
  {
    $('#end_date_error').text('Please Enter End Date.');
    $('#end_date_error').show();
   submiform=false;
  }
  else
  {
      if(end_date<start_date)
      {
        $('#end_date_error').text('End Date Should be Greater than Start Date.');
        $('#end_date_error').show();
        submiform=false;
      }
  }
  
 

  if(submiform==='')
  {
      return true;
  }
  else
  {
     return false; 
  }
  
  
  
}
</script>