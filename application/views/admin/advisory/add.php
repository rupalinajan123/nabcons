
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
                                    Title <font color="red">*</font>
                            </label>
                            <input type="text" placeholder="Title" name="title" class="form-control" id="title"  value="<?php echo set_value('title'); ?>" >
                            <span class="text-danger" id="title_error" style="display:none"></span>
                          </div>
                        </div>

                        <div class="col-md-6">
                          <div class="form-group">
                            <label for="exampleInputPassword1">
                                Resource Type <font color="red">*</font>
                            </label>
                              <select name="type" id="type" class="form-control" >
                                    <option value="">-Select Type-</option>
                                    <option value="Advisories" <?php if(set_value('type')=='Advisories') echo 'selected'; ?>>Advisories</option>
                                    <option value="Policies" <?php if(set_value('type')=='Policies') echo 'selected'; ?>>Policies</option>
                                    <option value="Guidelines" <?php if(set_value('type')=='Guidelines') echo 'selected'; ?>>Guidelines</option>
                                    <option value="Publications" <?php if(set_value('type')=='Publications') echo 'selected'; ?>>Publications</option>
                                    <option value="Other Resources" <?php if(set_value('type')=='Other Resources') echo 'selected'; ?>>Other Resources</option>
                              </select>
                                <span class="text-danger" id="type_error" style="display:none"></span>
                          </div>
                        </div>
                      </div>

                      <div class="row">
                      <div class="col-md-6">
                          <div class="form-group">
                            <label for="exampleInputEmail1">
                                    Description <font color="red">*</font>
                            </label>
                            <textarea placeholder="Description" name="description" class="form-control" id="description"  ><?php echo set_value('description'); ?></textarea>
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
                                    <?php foreach($advisory_dept as $dept){?>
                                    <option value="<?php echo $dept['id']; ?>" <?php if(set_value('department')==$dept['id']) echo 'selected'; ?>><?php echo $dept['title']; ?></option>
                                    <?php }?>
                              </select>
                            <span class="text-danger" id="department_error" style="display:none"></span>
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

                    </div>

                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group ">
                          <label for="exampleInputEmail1">
                              Documents <font color="red">*</font> &nbsp;
                          </label>

                          <div class="row rm-0 doc_add"> 
                          <div class="col-md-11">
                            <input type="file" name="document[]" id="document" class="imagecls form-control checkSize uploadDoc" /> 
                            <span class="text-danger"></span> 
                          
                          </div>
                          <div class="col-md-1">
                          <a href="javascript:void(0);" class="btn btn-success appenddoc"><span class="fa fa-plus"></span> </a> 
                        </div>
                          <div class="clearfix"></div>
                          <span class="file_error_image"></span>
                          <span class="text-danger" id="document_error" style="display:none"></span>
                        </div>

                            <small class="text-danger">Note: Please upload pdf/doc/txt/xls/xlsx with file size upto 2MB</small>
                          
                          </div>

                          <div class="form-group addtr1"></div>

                        </div>

                      </div>
                      </div>
                      



                
                    
                    <div class="box-footer">
                      <button type="submit" class="btn btn-primary sub_but" name="submit" id="add_tender">Submit</button>
                    </div>
                    </div>

                    </form>
                </div>
         	 </div>
         </div>
       </div>
      </div>
     </section>
   </div>
   
   <script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>
   <script>
function validateForm() 
{
    
    $("#title_error").hide();
    $("#type_error").hide();
    $("#description_error").hide();
    $("#department_error").hide();
    $("#date_error").hide();
    $("#document_error").hide();
    
    
  var title = $('#title').val();
  if (title == '' || title ==null) 
  {
    $('#title_error').text('Please Enter Title.');
    $( "#title" ).focus();
    $('#title_error').show();
    return false;
  }
  
  
  
  var type = $('#type').val();
  if (type == '' || type ==null) 
  {
    $('#type_error').text('Please Select Type.');
    $( "#type" ).focus();
    $('#type_error').show();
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
    $('#department_error').text('Please Select Department.');
    $( "#department" ).focus();
    $('#department_error').show();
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
   
  if(!$('.imagecls').length)
  {
    $('#document_error').text('Please Select Document.');
    $( "#document" ).focus();
    $('#document_error').show();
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



$(document).ready(function()
  {
      var countLeads = 1;   
      $(".appenddoc").click(function(){
        $(".addtr1").before('<div class="form-group"><div class="row doc_add rm-' + countLeads + '"> <div class="col-md-11"><input type="file" name="document[]" class="imagecls form-control checkSize uploadDoc" required/>  <span class="text-danger"></span> </div><div class="col-md-1"><a href="javascript:void(0);" class="btn btn-danger removedoc" data-id="' + countLeads + '"><span class="fa fa-minus"></span></a></div><span class="document_error"></span></div></div>');
        $('.checkSize').bind('change', function() {
            $(this).next(".text-danger").html("").show();
         //this.files[0].size gets the size of your file.
          var file_size = this.files[0].size;
          
          if(file_size>2097152) {
           console.log(file_size);
          console.log($(this).next(".text-danger").html("File size is greater than 2MB<br/>").show());
             $(this).next(".text-danger").html("File size is greater than 2MB<br/>").show();
            $(this).val('');
            return false;
          } 
           
          return true;
    });
    $('.uploadDoc').change(function () {
                        var ext = this.value.match(/\.(.+)$/)[1];
                        switch (ext) {
                            case 'pdf':
                            case 'doc':
                            case 'docx':
                            case 'txt':
                            case 'xls':
                            case 'xlsx':
                         
                                $(this).attr('disabled', false);
                                break;
                            default:
                                
                                $(this).next(".text-danger").html("Please upload pdf/doc/docx/txt/xls/xlsx").show();
                                this.value = '';
                        }
     });
        remove1();
        
        countLeads++;
      })

      function remove1(){
        $(".removedoc").click(function(){
          var id = $(this).data('id');
          $(".rm-" + id).remove();
        })
      }
});



</script>