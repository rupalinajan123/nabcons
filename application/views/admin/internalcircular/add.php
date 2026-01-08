<!--Developed by Satish Aurange-->

<div class="content-wrapper" style="min-height: 946px;">


    <!-- Content Header (Page header) -->
    <section class="content-header p-3">
      <h1>
       <?php echo $page_title; ?>
       <div style="float:right; padding:2px;">
        <a  href="<?php echo $module_url_path; ?>"><button class="btn bg-info margin">Back</a>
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
                <form role="form" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">

           <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>"> 

                  
                    <div class="box-body">
                      <div class="row">
                        <div class="col-md-6">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                    Circular Name <font color="red">*</font>
                            </label>
                            <input type="text" placeholder="Circular Name" name="circular_name" class="form-control" id="circular_name"  value="<?php echo set_value('circular_name'); ?>" >
                            <span class="text-danger" id="circular_name_error" style="display:none"></span>
                          </div>
                        </div>

                        <div class="col-md-6">
                          <div class="form-group">
                            <label for="exampleInputPassword1">
                                   Section Name <font color="red">*</font>
                            </label>
                              <select name="section_name" id="section_name" class="form-control" >
                                    <option value="">Select Section Name</option>
                                    <option value="HR">HR</option>
                              </select>
                                <span class="text-danger" id="section_name_error" style="display:none"></span>
                          </div>
                        </div>
                      </div>
                     
                    <div class="row">
                        <div class="col-md-6">
 			                  <div class="form-group">
                            <label for="exampleInputEmail1">
                                    Date <font color="red">*</font>
                            </label>
                            <input type="text" name="date" id="date" class="form-control mydate1" placeholder="Select Date" value="<?php echo set_value('date'); ?>" autocomplete="off">
                            <span class="text-danger" id="date_error" style="display:none"></span>
                        </div>
                      </div>
                      
                      <div class="col-md-6">
                        <div class="form-group">
                              <label for="document">
                                Document <font color="red">*</font>
                              </label>
                              <br/>
                              <input type="file" name="document" id="document" class="form-control">
                              <span class="text-danger" id="document_error" style="display:none"></span>
                        </div>
                      </div>
                    </div>
                </div>
                    
                    <div class="box-footer">
                      <button type="submit" class="btn btn-primary sub_but" name="submit" id="add_tender">Submit</button>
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
    
    $("#circular_name_error").hide();
    $("#section_name_error").hide();
    $("#date_error").hide();
    $("#document_error").hide();
    
    
  var circular_name = $('#circular_name').val();
  if (circular_name == '' || circular_name ==null) 
  {
    $('#circular_name_error').text('Please Enter Circular Name.');
    $( "#circular_name" ).focus();
    $('#circular_name_error').show();
    return false;
  }
  
  
  
  var section_name = $('#section_name').val();
  if (section_name == '' || section_name ==null) 
  {
    $('#section_name_error').text('Please Select Section Name.');
    $( "#section_name" ).focus();
    $('#section_name_error').show();
    return false;
  }
  
  
  
  var date = $('#date').val();
  if (date == '' || date ==null) 
  {
    $('#date_error').text('Please Select Date.');
    $( "#date" ).focus();
    $('#date_error').show();
    return false;
  }
  
  
  var document = $('#document').val();
  if (document == '' || document ==null) 
  {
    $('#document_error').text('Please Select Document.');
    $( "#document" ).focus();
    $('#document_error').show();
    return false;
  }
  

}
</script>