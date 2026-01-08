
<style type="text/css">
  form .error {
    color: red;
  }
</style>

<script type="text/javascript">
$(document).ready(function(){
       $('.checkSize').bind('change', function() {
        $(this).next(".text-danger").html("").show();
     //this.files[0].size gets the size of your file.
      var file_size = this.files[0].size;
      
      if($file_size > 20480) {
       console.log(file_size);
      console.log($(this).next(".text-danger").html("File size is greater than 20MB<br/>").show());
         $(this).next(".text-danger").html("File size is greater than 20MB<br/>").show();
        $(this).val('');
        return false;
      } 
       
      return true;
    
});


       $('.uploadImage').change(function () {
                    var ext = this.value.match(/\.(.+)$/)[1];
                    switch (ext) {
                        case 'jpg':
                        case 'jpeg':
                        case 'png':
                     
                            $(this).attr('disabled', false);
                            break;
                        default:
                            
                            $(this).next(".text-danger").html("Please upload jpg/png/jpeg").show();
                            this.value = '';
                    }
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
});


$('.imageUpload').change(function () {
    var ext = this.value.match(/\.(.+)$/)[1];
    switch (ext) {
        case 'jpg':
        case 'png':
        case 'jpeg':
        
            $(this).attr('disabled', false);
            break;
        default:
            
            $(this).next(".text-danger").html("Please upload jpg/png/jpeg").show();
            this.value = '';
    }
});

$(document).ready(function () {
  //called when key is pressed in textbox
  $(".numberOnlyValidation").keypress(function (e) {
     //if the letter is not digit then display error and don't type anything
     if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
        //display error message
        $(this).next(".error-red").html("Digits Only").show().fadeOut("slow");
               return false;
    }
   });

  $(".notAllowedZero").change(function (e) {
     //if the letter is not digit then display error and don't type anything
      var zeros = $(this).val();

      var phoneRGEX = /^(?!0+$)\d{8,}$/;
      
     
      if(phoneRGEX.test(zeros) == false)
      {
        $(this).next(".error-red").html("Invalid mobile no").show().fadeOut("slow");
        $(this).val('');
        return false;
      }


   });


        $('.spaceNotAllowed').on('keypress', function(e) {
            if (e.which == 32){
                $(this).val();
                $(this).next(".error-red").html("Space not allwed").show().fadeOut("slow");
                return false;
            }
        });
 
});
$("body").on('click', '.toggle-password', function() {
  $(this).toggleClass("fa-eye fa-eye-slash");
  var input = $("#password");
  if (input.attr("type") === "password") {
    input.attr("type", "text");
  } else {
    input.attr("type", "password");
  }

});
  <?php if($this->router->fetch_class() == 'videoGallery') { ?>
    jQuery.validator.addMethod("link", function(value, element) {
      // allow any non-whitespace characters as the host part
      return this.optional( element ) || /^(https?\:\/\/)?((www\.)?youtube\.com|youtu\.?be)\/.+$/.test( value );
    }, 'Please enter a valid  You Tube URL.');
    
  <?php } if($this->router->fetch_class() == 'career') { ?>
    jQuery.validator.addMethod("url", function(value, element) {
      // allow any non-whitespace characters as the host part
      return this.optional( element ) || /^(http[s]?:\/\/){0,1}(www\.){0,1}[a-zA-Z0-9\.\-]+\.[a-zA-Z]{2,5}[\.]{0,1}/.test( value );
    }, 'Please enter a valid URL.');
  <?php } ?>

  $(function() {

    <?php if($this->router->fetch_class() == 'testimonials') { ?>

    $("form[name='tstmonial_form']").validate({
      
      rules: {
        title: "required",
        title_hindi: "required",
        description: "required",
        description_hindi: "required",
        person_name: "required",
        pname_hindi: "required",
        designation: "required",
        designation_hindi: "required",
        company_addr: "required",
        company_addr_hindi: "required",
        files: "required"
      },
      // Specify validation error messages
      messages: {
        title: "Please enter Title in English",
        title_hindi: "Please enter Title in Hindi",
        description: "Please enter Description in English",
        description_hindi: "Please enter Description in Hindi",
        person_name: "Please enter Person's Name in English",
        pname_hindi: "Please enter Person's Name in Hindi",
        designation: "Please enter Designation in English",
        designation_hindi: "Please enter Designation in Hindi",
        company_addr: "Please enter company Address in English",
        company_addr_hindi: "Please enter company Address in Hindi",
        files: "Please Select File"
      },
      submitHandler: function(form) {
        form.submit();
      }
    });

  <?php } if($this->router->fetch_class() == 'events') { ?>

    // $("form[name='event_form']").validate({
      
    //   rules: {
    //     title_english: "required",
    //     title_hindi: "required",
    //     des_english: "required",
    //     description_hindi: "required",
    //     start_date: "required",
    //     end_date: "required",

    //   },

    //   // Specify validation error messages
    //   messages: {
    //     title_english: "Please enter Title in English",
    //     title_hindi: "Please enter Title in Hindi",
    //     des_english: "Please enter English Description",
    //     description_hindi: "Please enter Hindi Description",
    //     start_date: "Please enter Start Date",
    //     end_date: "Please enter End Date",
    //   },
    //   submitHandler: function(form) {
    //     form.submit();
    //   }
    // });

  <?php } if($this->router->fetch_class() == 'videoGallery') { ?>

    $("form[name='video_form']").validate({
    
      rules: {
        title: "required",
        <?php if($action == 'add') {?>
        files: "required",
        <? } ?>
        link: {required:true, link:true},
      },
      // Specify validation error messages
      messages: {
        title: "Please enter Title",
        <?php if($action == 'add') {?>
          files: "Please Select File",
        <?php } ?>
        //link: "Please enter Link",
      },
      submitHandler: function(form) {
        form.submit();
      }
    });

  <?php } if($this->router->fetch_class() == 'imgGallery') { ?>

    $("form[name='image_form']").validate({
    
      rules: {
        title: "required"
      },
      // Specify validation error messages
      messages: {
        title: "Please enter Title",
      },
      submitHandler: function(form) {
        form.submit();
      }
    });

  <?php } if($this->router->fetch_class() == 'tender') { ?>

    $("form[name='tender_form']").validate({
    
      rules: {
        name_english: "required",
        name_hindi: "required",
        start_date: "required",
        end_date: "required",
        <?php if($action == 'add') {?>
        document: "required",
        <? } ?>
      },
      // Specify validation error messages
      messages: {
        name_english: "Please enter Title in Englsh",
        name_hindi: "Please enter Title in Hindi",
        start_date: "Please enter Start Date",
        end_date: "Please enter End Date",
        <?php if($action == 'add') {?>
          document: "Please Select File",
        <?php } ?>
        //link: "Please enter Link",
      },
      submitHandler: function(form) {
        form.submit();
      }
    });

  <?php } if($this->router->fetch_class() == 'career') { ?>

    $("form[name='career_form']").validate({
    
      rules: {
        name_english: "required",
        name_hindi: "required",
        document_name_english: "required",
        career_date: "required",
        url: {url:true},
        // url_title_english: "required",
        // url_title_hindi: "required",
        <?php if($action == 'add') {?>
        document: "required",
        <? } ?>
      },
      // Specify validation error messages
      messages: {
        name_english: "Please enter Title in Englsh",
        name_hindi: "Please enter Title in Hindi",
        document_name_english: "Please enter Document",
        career_date: "Please enter Career Date",
        //url: "Please enter URL",
        url_title_english: "Please enter URL Title in English",
        url_title_hindi: "Please enter URL Title in Hindi",
        <?php if($action == 'add') {?>
          document: "Please Select File",
        <?php } ?>
        //link: "Please enter Link",
      },
      submitHandler: function(form) {
        form.submit();
      }
    });

  <?php } if($this->router->fetch_class() == 'nefs' && $this->router->fetch_method() == 'activity_chart') { ?>

    $("form[name='activity_form']").validate({
    
      rules: {
        total_staff: "required"
        //finaltotal: "required"
      },
      // Specify validation error messages
      messages: {
        total_staff: "Please enter Total staff",
        //total_staff: "Please enter Total staff"
      },
      submitHandler: function(form) {
        form.submit();
      }
    });

  <?php } if($this->router->fetch_class() == 'nefs' && $this->router->fetch_method() == 'renumeration_cost') { ?>
      $("form[name='renumeration_form']").validate({
    
        rules: {
          rem_rate: "required"
          //finaltotal: "required"
        },
        // Specify validation error messages
        messages: {
          rem_rate: "Please enter Renumeration Rate",
          //total_staff: "Please enter Total staff"
        },
        submitHandler: function(form) {
          form.submit();
        }
      });
  <?php  } if($this->router->fetch_class() == 'nefs' && $this->router->fetch_method() == 'miscellaneous_cost') { ?>
      $("form[name='miscellaneous_form']").validate({
    
        rules: {
          total_cost: "required"
          //finaltotal: "required"
        },
        // Specify validation error messages
        messages: {
          total_cost: "Please enter Total",
          //total_staff: "Please enter Total staff"
        },
        submitHandler: function(form) {
          form.submit();
        }
      });
  <?php  } ?>
  });

<?php if($this->router->fetch_class() == 'videoGallery' || $this->router->fetch_class() == 'testimonials') { ?>
    
  var fl = document.getElementById('files');

  fl.onchange = function(e){ 
    var ext = this.value.match(/\.(.+)$/)[1];
    switch(ext)
    {
        case 'jpg':
        case 'bmp':
        case 'png':
        case 'tif':
          $('#file_error').text('');
          break;
        default:
          $('#file_error').text('Please select only image files');
          this.value='';
    }
  };  
<?php } if($this->router->fetch_class() == 'tender' || $this->router->fetch_class() == 'career') { ?>

  var fl = document.getElementById('document');

  fl.onchange = function(e){ 
    var ext = this.value.match(/\.(.+)$/)[1];
    switch(ext)
    {
      case 'pdf':
        $('#file_error').text('');
        break;
      default:
        $('#file_error').text('Please select only PDF file');
        this.value='';
    }
  };  
<?php } ?>
</script>

<script type="text/javascript">
  function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    return true;
  }

  // validate field has value
  function validate_field(textArr){  
    var valid = 1;
    if(textArr.length > 0){ 
      for(var i = 0; i<textArr.length; i++){         
        $("."+textArr[i]).each(function(){
          if($(this).val() == ""){
            $(this).css('border','1px solid red');
            valid = 0;
          } 
        });
      }
    }
    
    if(valid == 1){
      return true;
    }else{
      return false;
    } 
  }
</script>


<script type="text/javascript">

  $(document).on('change','#start_date',function(){
    
      var start = $('#start_date').val();
      var end = $('#end_date').val();

      if(start != ''){
         $('#end_date').attr('min', start);
      }
    
  });

    $('#WhatsNewForm').validate({
    rules: {
        name_english: {
            required: true,
            minlength:10,
        },
        name_hindi: {
            required: true,
            minlength:10,
        },
        link_english: {
          url: true,
        },
        start_date: {
          required: true,
        },
        end_date: {
          required: true,
        },
        // doc_to_upload: {
        //   required: true,
        // }
    },
    messages: {
        name_english: {
            required: "Please Enter English Title",
        },
        name_hindi: {
            required: "Please Enter Hindi Title",
        },
        start_date: {
          required: "Please Select Start Date",
        },
        end_date: {
          required: "Please Select End Date",
        },
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });

  $(document).on('click','.whats_new_sub_btn', function (){

     $('.linkError').html("").show();
     $('.commonError').html("").show();
     $('.documentError').html("").show();
    var documentValue = $('#document_english').val();
    var linkValue = $('#link_english').val();
    var oldEnglishDoc = $('#old_document_english').val();
    // alert(oldEnglishDoc)
    var radioValue = $("input[name='doc_to_upload']:checked").val();

    if(typeof radioValue !== 'undefined' && typeof radioValue != '')
    {
      // alert(radioValue)
      // if(documentValue == '' && linkValue == '' && oldEnglishDoc == '')
      // {
          $('.commonError').html("");

        if( radioValue == 'document'  &&  ( documentValue == '' && oldEnglishDoc == ''))
        {
            $('.documentError').html("Please Select Document").show();
             return false;
        }
        else if(radioValue == 'link'  && linkValue == '')
        {
              $('.linkError').html("Please Enter Link ").show();
               return false;
        }    
      // }
    }
    else {
      $('.commonError').html("Please Select Either Link or Document").show();
      return false;
    }

      // if( radioValue == 'document'  &&  ( documentValue == '' && oldEnglishDoc == ''))
      // {
      //     $('.documentError').html("Please Select Document").show();
      //      return false;
      // }
      // else if(radioValue == 'link'  && linkValue == '')
      // {
      //       $('.linkError').html("Please Enter Either Link ").show();
      //        return false;
      // }

     

   /* if(documentValue != '' && linkValue != '')
    {
      $('.linkError').html("Please Enter Either Link or Document").show();
      $('.documentError').html("Please Enter Either Link or Document").show();
      // $(this).val('');
      return false;
    }*/
   
  });

</script>
<script>
    

function getDropdouwn()
{
    var dropdownofficecorporateoffice=$(".dropdownofficecorporateoffice").val();
    if(dropdownofficecorporateoffice=='Office')
    {
        $(".corpofficedropdownid").hide();
        $(".officedropdownid").show();
    }
    else
    {
        $(".officedropdownid").hide();
        $(".corpofficedropdownid").show();
    }
}

function getValueofoffice(val)
{
    var finalurl='<?php echo base_url().$this->config->item('admin_panel_slug');?>'+"/employee_master/user_directory/"+val;
    $("#myform").attr('action', finalurl);
    $("#myform").submit();
}
function getValueofCorpoffice(valuenew)
{
     var finalurlnew='<?php echo base_url().$this->config->item('admin_panel_slug');?>'+"/employee_master/corporate_office/"+valuenew;
    $("#myform").attr('action', finalurlnew);
    $("#myform").submit();
   
}

</script>





<script>
function fetchOficeVeticalData()
{
    
 var officeselected=$("#officeselected").val();
 var varticalselected=$("#varticalselected").val();
  
   $.ajax({
    url:'<?php echo base_url().$this->config->item('admin_panel_slug');?>'+"/employee_master/getofficeanverticaldata/",
    method:"post",
    data:{
        'officeselected':officeselected,
        'varticalselected':varticalselected
    },
  
    success:function(data)
    {
        
       
       $(".loader").show();
       $("#tempdata").empty();
       $("#tempdata").append(data);
       $(".loader").hide();
       
    }
   });
  
}
</script>

<form id="myform" action="" method="post"></form>


<!--Location modal Popup Box-->

<?php $office_list = $this->master_model->getRecords('office_master',array('is_deleted' => 0)); ?>
<?php $corpooffice_list = $this->master_model->getRecords('dept_master',array('is_deleted' => 0)); ?>

  <div class="modal fade" id="modal-loc-search">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Location List</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
         
         <div class="row">
                <div class="col-sm-12 mb-2 ">
                <select class="form-control dropdownofficecorporateoffice"  onchange="getDropdouwn()">
                    <option value="" selected>Select Type</option>
                    <option value="Office">Offices</option>
                    <option value="Corporate Office">Corporate Office</option>
                </select>
            </div>
            
         
                <div class="col-sm-12 officedropdownid dropdownoffice mb-2" id="" style="display:none" >
                    
                    <?php  if(count($office_list) > 0 ) 
              { ?>
                    <select  class="form-control" onchange="getValueofoffice(this.value);">
                        <option value="" selected>Select Office</option>
                        <?php foreach($office_list as $rec){
                             if($rec['title']!='Corporate Office'){ 
                            ?>
                        <option value="<?php echo $rec['id']; ?>"><?php echo $rec['title']; ?></option>
                        <?php 
                        }}
                        ?>
                    </select>
              <?php
              }
              ?>
              
            </div>
            

                <div class="col-sm-12 corpofficedropdownid"  style ="display:none" id="">
                    <?php  if(count($corpooffice_list) > 0 ) 
              {
              ?>
                     <select  class="form-control" onchange="getValueofCorpoffice(this.value);">
                         <option value="" selected>Select Verticals</option>
                        <?php foreach($corpooffice_list as $corprec){
                            
                            ?>
                        <option value="<?php echo $corprec['id']; ?>"><?php echo $corprec['title']; ?></option>
                        <?php 
                        
              }
                        ?>
                    </select>
              <?php
              }
              ?>
            </div>
            
       
        
        
             
          </div>
        
         
        
          </div>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
  <!-- /.modal -->