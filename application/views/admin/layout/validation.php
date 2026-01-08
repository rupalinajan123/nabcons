<script>
  $(function() {

    var csfrData = {};
    csfrData['<?php echo $this->security->get_csrf_token_name(); ?>'] = '<?php echo $this->security->get_csrf_hash(); ?>';

    $("#example1").DataTable({
      "responsive": true,
      "autoWidth": false,
    });
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
<!-- ./wrapper -->

<script type="text/javascript" src="<?php echo base_url(); ?>assets/admin/ckeditor/ckeditor.js"></script>
<!-- <script src="<?php echo base_url(); ?>assets/admin/js/jquery-ui.min.js"></script>
 
<script type="text/javascript" src="<?php echo base_url(); ?>assets/admin/ckeditor/ckeditor.js"></script>
 
<script src="<?php echo base_url(); ?>assets/admin/bootstrap/js/bootstrap.min.js"></script>

<script src="<?php echo base_url(); ?>assets/admin/js/plugins/datatables/jquery.dataTables.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/admin/js/plugins/datatables/dataTables.bootstrap.js" type="text/javascript"></script>

<script src="<?php echo base_url(); ?>assets/admin/js/app.min.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->
<script src="<?php echo base_url(); ?>assets/admin/js/plugins/datepicker/bootstrap-datepicker.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/admin/js/bootstrap-datetimepicker.js" charset="UTF-8"></script>
<script>
  var base_path = "<?php echo base_url(); ?>";
  // $.widget.bridge('uibutton', $.ui.button);
  $(document).ready(function() {
    $('.mydate').datepicker({
      format: "dd-mm-yyyy",
    }).on('changeDate', function(ev) {

      $(this).datepicker('hide');

    });
    $(".mydate").keypress(function(event) {
      event.preventDefault();
    });
    $(".mydate").datepicker().datepicker("setDate", new Date());


    $('.mydate1').datepicker({
      format: "dd-mm-yyyy",
    }).on('changeDate', function(ev) {

      $(this).datepicker('hide');

    });
    $(".mydate1").keypress(function(event) {
      event.preventDefault();
    });


    function set_date() {

      var fromdate = $('#start_date').val();
      var todate = $('#end_date').val();

      if (fromdate != '') {
        $('#end_date').attr('min', fromdate);
      }

      if (fromdate != '' && todate != '') {
        if (fromdate > todate) {
          $('#end_dt_error').text('Please Select End Date greater than Start Date');
          return false;
        } else {
          $('#end_dt_error').text('');
        }

      }

    }


    $(function() {
      //$('#end_date').datepicker( { format: 'yyyy-mm-dd'});
      //$("#start_date").datepicker({format: "yyyy-mm-dd"});
      $("#blog_date").datepicker({
        format: "yyyy-mm-dd"
      });
      $("#career_date").datepicker({
        format: "yyyy-mm-dd"
      });
    });




    //  $( ".con_delete" ).click(function() 
    // {  
    //   var chk;
    //   var chk=confirm("Do you want to delete this record permanantly?");
    //   if(chk== true)
    //   {return true;}
    //   else 
    //   {return false;}
    // });



  });




  $('.form_datetime').datetimepicker({
    weekStart: 1,
    todayBtn: 1,
    autoclose: 1,
    todayHighlight: 1,
    startView: 2,
    forceParse: 0,
    showMeridian: 1
  });
  // $('#generate_new_po').click(function(){
  //   var po_no = $('#po_no').val();
  //   var po_date = $('#po_date').val();
  //   var q_ref_no = $('#q_ref_no').val();
  //   var category = $('#category').val();
  //   var vendor_id = $('#vendor_id').val();
  //   var po_assign_to = $('#po_assign_to').val();
  //   var req_from_name = $('#req_from_name').val();
  //   var req_from_email = $('#req_from_email').val();
  //   var req_from_contact = $('#req_from_contact').val();

  //   if(po_no=="" )
  //    {
  //     $('#po_no_error').html('PO No should be valid.');
  //     $( "#po_no" ).focus();
  //     return false;
  //   }

  // });



  $('#submit').click(function() {
    if ($('#email').val() == '') {

      $('#email').css('border', '1px solid red');
      $('#err_email').html('Email is required.');
      return false;
    } else if (!isEmail($('#email').val())) {

      $('#email').css('border', '1px solid red');
      $('#err_email').html('Email should be valid.');
      return false;
    }
    var email = $('#email').val();
    if (email) {
      var sp = email.split('@');
      var domain = sp[1].split('.');
      var DomainInitial = domain[0].toLowerCase();

      var notAllowed = ["gmail", "yahoo", "hotmail", "rediffmail", "ymail"].includes(DomainInitial);

      if (notAllowed) {

        $('#err_email').html('Enter valid business email address.');
        return false;
      }
    }


    if (!isEmail($('#email').val()) && $('#email').val().length) {

      $('#err_email').html('Enter valid email address.');
      return false;
    }

  });

  function alphanumericdash(text) {
    var regex = /^[a-z\d\-_\s]+$/i;
    alert(regex.test(text))
    //return regex.test(text);
  };


  function isEmail(email) {
    var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
    return regex.test(email);
  };

  $('.user_forms').click(function() {


    if (!validatePhone($('#phone').val())) {
      isValidated = false;
      $('#err_phone_min').html('Enter valid phone number.');
      return false;
    }

    if (($('#phone').val()).length < 7 && $('#phone').val().length > 0) {
      isValidated = false;
      $('#phone').css('border', '1px solid red');
      $('#err_phone_min').html('Phone length should be minimum 7 digits.');
      return false;
    }
    if (($('#phone').val()).length > 15 && $('#phone').val().length > 0) {
      isValidated = false;
      $('#phone').css('border', '1px solid red');
      $('#err_phone_min').html('Phone length should not be greater 15 digits.');
      return false;
    }
    if (!validatePhone($('#phone').val())) {

      $('#phone').css('border', '1px solid red');
      $('#err_company_website').html('Enter valid phone number.');
      return false;
    }



  });






  function validatePhone(phone) {
    var filter = /^[0-9-+ ]+$/;
    var filter2 = /^(?!0*$).*$/;
    var filter3 = /[1-9]/;
    if (filter2.test(phone) && filter3.test(phone)) {
      return filter.test(phone)
    }

    // var filter = /^[0-9-+]+$/;
    // return filter.test(phone);
  }
</script>
<script>
  var site_path = '<?php echo base_url(); ?>';
</script>
<script type="text/javascript">
  function confirm_action(ref, evt, msg) {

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

        if (isConfirm == true)

        {

          window.location = $(ref).attr('href');

        }

      });

  }
</script>
<div id="dtBox"></div>
<script type="text/javascript">
  $(document).ready(function() {

    var count = 1;

    $(".append").click(function() {


      $(".addtr").before(' <div class="form-group rm-' + count + '"> <div class="row"><div class="col-md-3"><input type="text" name="english_title[]"  class="form-control" id="english_title" required placeholder="English Title"> </div> <div class="col-md-3"><input type="text" name="hindi_title[]"  class="form-control" id="hindi_title" required placeholder="Hindi Title"></div> <div class="col-md-4"> <div class="custom-file"><input type="file" name="image[]" class="custom-file-input imagecls checkSize" required/><span class="text-danger"></span><label class="custom-file-label" for="exampleInputFile">Choose file</label> <small class="text-danger">Please upload PDF/DOC/text files with max file size 2MB</small></div></div><span class="file_error_image"></span<div class="col-md-2"><a href="javascript:void(0);" class="btn btn-danger remove" data-id="' + count + '"><span class="fa fa-minus"></span></a></div></div></div></div>');

      $('.checkSize').bind('change', function() {
        $(this).next(".text-danger").html("").show();
        //this.files[0].size gets the size of your file.
        var file_size = this.files[0].size;

        if (file_size > 20480) {
          console.log(file_size);
          console.log($(this).next(".text-danger").html("File size is greater than 20MB<br/>").show());
          $(this).next(".text-danger").html("File size is greater than 20MB<br/>").show();
          $(this).val('');
          return false;
        }

        return true;

      });
      remove();

      count++;
    })

    function remove() {
      $(".remove").click(function() {
        var id = $(this).data('id');
        $(".rm-" + id).remove();
      })
    }



  });



  <?php if ($this->router->fetch_class() == 'users')
  { ?>
    var select_all = document.getElementById("is_view_all"); //select all checkbox
    var checkboxes = document.getElementsByClassName("checkboxView"); //checkbox items

    //select all checkboxes
    select_all.addEventListener("change", function(e) {
      for (i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = select_all.checked;
      }
    });


    for (var i = 0; i < checkboxes.length; i++) {
      checkboxes[i].addEventListener('change', function(e) { //".checkbox" change 
        //uncheck "select all", if one of the listed checkbox item is unchecked
        if (this.checked == false) {
          select_all.checked = false;
        }
        //check "select all" if all checkbox items are checked
        if (document.querySelectorAll('.checkboxView:checked').length == checkboxes.length) {
          select_all.checked = true;
        }
      });
    }


    var select_all123 = document.getElementById("is_publish_all"); //select all checkbox
    var checkboxes123 = document.getElementsByClassName("checkboxPublish"); //checkbox items

    //select all checkboxes
    select_all123.addEventListener("change", function(e) {
      for (i = 0; i < checkboxes123.length; i++) {
        checkboxes123[i].checked = select_all123.checked;
      }
    });


    for (var i = 0; i < checkboxes123.length; i++) {
      checkboxes123[i].addEventListener('change', function(e) { //".checkbox" change 
        //uncheck "select all", if one of the listed checkbox item is unchecked
        if (this.checked == false) {
          select_all123.checked = false;
        }
        //check "select all" if all checkbox items are checked
        if (document.querySelectorAll('.checkboxPublish:checked').length == checkboxes123.length) {
          select_all123.checked = true;
        }
      });
    }


  <?php } ?>

  /*
  var select_all = document.getElementById("check_all"); //select all checkbox
  var checkboxes = document.getElementsByClassName("checkbox"); //checkbox items

  //select all checkboxes
  select_all.addEventListener("change", function(e){
    for (i = 0; i < checkboxes.length; i++) { 
      checkboxes[i].checked = select_all.checked;
    }
  });


  for (var i = 0; i < checkboxes.length; i++) {
    checkboxes[i].addEventListener('change', function(e){ //".checkbox" change 
      //uncheck "select all", if one of the listed checkbox item is unchecked
      if(this.checked == false){
        select_all.checked = false;
      }
      //check "select all" if all checkbox items are checked
      if(document.querySelectorAll('.checkbox:checked').length == checkboxes.length){
        select_all.checked = true;
      }
    });
  }
   */
  $('.form_datetime').datetimepicker({
    //language:  'fr',
    weekStart: 1,
    todayBtn: 1,
    autoclose: 1,
    todayHighlight: 1,
    startView: 2,
    forceParse: 0,
    showMeridian: 1
  });

  $("#assign_employee").change(function() {
    var emp_id = $(this).val();
    getCSRFToken();

    if (emp_id != '') {
      $.ajax({
        url: "" + site_path + "webmanager/nlms/get_employee",
        method: 'POST',

        data: {
          emp_id: emp_id,
          '<?php echo $this->security->get_csrf_token_name(); ?>': $('#<?php echo $this->security->get_csrf_token_name(); ?>').val()
        },
        beforeSend: function() {
          $('#preloader-loader').css("display", "block");
        },
        success: function(response) {

          if (response != '' && response != 'error') {
            //$('.assign_employee_name').text(response);
            $('.assign_employee_name').val(response);
          } else {
            $("#assign_employee").val("");
            $('.assign_employee_name').val('No data found ');
          }

        },
        complete: function() {
          $('#preloader-loader').css("display", "none");
        },
      })
    }
    getCSRFToken();
  });




  $(document).ready(function() {
    var countLeads = 0;
    $(".appendleads").click(function() {
      $(".addtr").after('<div class="form-group rm-' + countLeads + '"> <div class="custom-file"><input type="file" name="image[]" class="imagecls custom-file-label" required/>  <label  for="exampleInputFile">Choose file</label></div><a href="javascript:void(0);" class="btn btn-danger removeleads" data-id="' + countLeads + '"><span class="fa fa-minus"></span></a><span class="file_error_image"></span></div>');
      remove();

      countLeads++;
    })

    function remove() {
      $(".removeleads").click(function() {
        var id = $(this).data('id');
        $(".rm-" + id).remove();
      })
    }




    $(".removePrevious").click(function() {
      var id = $(this).attr('data-id');
      getCSRFToken();
      if (id != '') {
        $.ajax({
          url: "" + site_path + "webmanager/cleads/assessmentcommercial/removeDocument",
          method: 'POST',

          data: {
            id: id,
            '<?php echo $this->security->get_csrf_token_name(); ?>': $('#<?php echo $this->security->get_csrf_token_name(); ?>').val()
          },
          beforeSend: function() {
            $('#preloader-loader').css("display", "block");
          },
          success: function(response) {

            if (response != '' && response != 'error') {
              $('#extraDoc' + id).remove();
            }


          },
          complete: function() {
            $('#preloader-loader').css("display", "none");
          },
        })
      }
      getCSRFToken();
    });

  });



  $(document).on('click', '.doc_to_upload', function() {
    var doc_link = $(this).val();

    if (doc_link == 'document') {
      $('.upload-document').show();
      $('.link').hide();
    }
    if (doc_link == 'link') {
      $('.upload-document').hide();
      $('.link').show();
    }
  });

  function getCSRFToken() {

    $.ajax({
      url: "" + site_path + "webmanager/nlms/getCSRFToken",

      type: 'GET',
      dataType: 'text',
      async: false,
      success: function(response) {

        $('#<?php echo $this->security->get_csrf_token_name(); ?>').val(response);
      }

    });

  }
</script>