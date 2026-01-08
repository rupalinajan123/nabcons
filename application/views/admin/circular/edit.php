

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
                                    Ref No <font color="red">*</font>
                            </label>
                            <input type="text" placeholder="Ref No" name="ref_no" class="form-control" id="ref_no"  value="<?php echo $circular_info[0]['ref_no']; ?>" >
                            <span class="text-danger" id="ref_no_error" style="display:none"></span>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                    Circular No <font color="red">*</font>
                            </label>
                            <input type="text" placeholder="Circular No" name="circular_no" class="form-control" id="circular_no"  value="<?php echo $circular_info[0]['circular_no']; ?>" >
                            <span class="text-danger" id="circular_no_error" style="display:none"></span>

                          </div>
                        </div>
                        
                      </div>
                     
                    <div class="row">
                        <div class="col-md-6">
 			                  <div class="form-group">
                            <label for="exampleInputEmail1">
                                    Circular Date <font color="red">*</font>
                            </label>
                            <input type="text" name="circular_date" id="circular_date" class="form-control mydate1" placeholder="Select Date" value="<?php echo date('d-m-Y',strtotime($circular_info[0]['circular_date'])); ?>" autocomplete="off">
                            <span class="text-danger" id="circular_date_error" style="display:none"></span>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                            <label for="exampleInputEmail1">
                                    Circular Title <font color="red">*</font>
                            </label>
                            <input type="text" name="circular_title" id="circular_title" class="form-control" placeholder="Title" value="<?php echo $circular_info[0]['circular_title']; ?>" autocomplete="off">
                            <span class="text-danger" id="circular_title_error" style="display:none"></span>
                        </div>
                      </div>
                      </div>

                      <div class="row">
                      <div class="col-md-6">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                    Description <font color="red">*</font>
                            </label>
                            <textarea placeholder="Description" name="description" class="form-control" id="description"  ><?php echo $circular_info[0]['description']; ?></textarea>
                            <span class="text-danger" id="description_error" style="display:none"></span>
                          </div>
                        </div>

                      <div class="col-md-6">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                    Department <font color="red">*</font>
                            </label>
                            <select name="department" id="department" class="form-control" >
                                    <option value="">-Select Department-</option>
                                    <?php foreach($circular_dept as $dept){?>
                                    <option value="<?php echo $dept['id']; ?>" <?php if($circular_info[0]['department']==$dept['id']) echo 'selected'; ?>><?php echo $dept['title']; ?></option>
                                    <?php }?>
                              </select>
                            <span class="text-danger" id="department_error" style="display:none"></span>
                          </div>
                        </div>  
                     </div>


                      <div class="row">
                        
                      <div class="col-md-6">
                        <div class="form-group">
                              <label for="document">
                                Hindi Document <font color="red"></font>
                              </label>
                              <br/>
                              <input type="hidden" name="old_hindi_document_name" id="old_hindi_document_name" value="<?php echo $circular_info[0]['hindi_document']; ?>">
                              <input type="file" name="hindi_document" id="hindi_document" class="form-control checkSize uploadDoc">
                               <span class="text-danger"></span>
                              <span class="text-danger" id="hindi_document_error" style="display:none"></span>
                               <small style="color:red">Note: Please upload pdf/doc/txt/xls/xlsx with max file size 2MB</small><br/>
                              
                              <?php
                                if($circular_info[0]['hindi_document']!=''){
                                $docname = explode('_',$circular_info[0]['hindi_document']);
                              ?>
                              
                              <a target="_blank" href="<?php echo base_url(); ?>uploads/circular/<?php echo $circular_info[0]['hindi_document']; ?>" title="Download the Document" ><span class="fa fa-download"></span>&nbsp; <?php echo $docname[1]; ?> </a>
                            <?php }?>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                              <label for="document">
                                English Document <font color="red"></font>
                              </label>
                              <br/>
                              <input type="hidden" name="old_english_document_name" id="old_english_document_name" value="<?php echo $circular_info[0]['english_document']; ?>">
                              <input type="file" name="english_document" id="english_document" class="form-control checkSize uploadDoc">
                               <span class="text-danger"></span>
                              <span class="text-danger" id="english_document_error" style="display:none"></span>
                               <small style="color:red">Note: Please upload pdf/doc/txt/xls/xlsx with max file size 2MB</small><br/>

                              <?php
                                if($circular_info[0]['english_document']!=''){
                                $docname = explode('_',$circular_info[0]['english_document']);
                              ?>
                              
                              <a target="_blank" href="<?php echo base_url(); ?>uploads/circular/<?php echo $circular_info[0]['english_document']; ?>" title="Download the Document" ><span class="fa fa-download"></span>&nbsp; <?php echo $docname[1]; ?> </a>
                            <?php }?>
                        </div>
                      </div>
                    </div>
                </div>
                    
                    <div class="box-footer">
                      <button type="submit" class="btn btn-primary sub_but" name="submit" id="add_tender" value="submit">Submit</button>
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
    
    $("#ref_no_error").hide();
    $("#circular_no_error").hide();
    $("#circular_date_error").hide();
    $("#circular_title_error").hide();
    $("#description_error").hide();
    $("#department_error").hide();
    $("#hindi_document_error").hide();
    $("#english_document_error").hide();
    
  var ref_no = $('#ref_no').val();
  if (ref_no == '' || ref_no ==null) 
  {
    $('#ref_no_error').text('Please Enter Ref No.');
    $( "#ref_no" ).focus();
    $('#ref_no_error').show();
    return false;
  }
  
  
  
  var circular_no = $('#circular_no').val();
  if (circular_no == '' || circular_no ==null) 
  {
    $('#circular_no_error').text('Please Enter Circular No.');
    $( "#circular_no" ).focus();
    $('#circular_no_error').show();
    return false;
  }
  
  
  
  var circular_date = $('#circular_date').val();
  if (circular_date == '' || circular_date ==null) 
  {
    $('#circular_date_error').text('Please Select Date.');
    $( "#circular_date" ).focus();
    $('#circular_date_error').show();
    return false;
  }
  
  
  var circular_title = $('#circular_title').val();
  if (circular_title == '' || circular_title ==null) 
  {
    $('#circular_title_error').text('Please Enter Circular Title');
    $( "#circular_title" ).focus();
    $('#circular_title_error').show();
    return false;
  }

  var description = $('#description').val();
  if (description == '' || description ==null) 
  {
    $('#description_error').text('Please Enter Description');
    $( "#description" ).focus();
    $('#description_error').show();
    return false;
  }

  var department = $('#department').val();
  if (department == '' || department ==null) 
  {
    $('#department_error').text('Please Select Department');
    $( "#department" ).focus();
    $('#department_error').show();
    return false;
  }
  

}
</script>