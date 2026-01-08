
<script>
  
// function checkTimeout($timeout = 600) {
//   if ($timeout !== 0 && isset($_SESSION['last_time']) && time() - $_SESSION['last_time'] > $timeout)  {
//     // Log user out.
//   }
  
//   $_SESSION['last_time'] = time();
// }
    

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


  <!-- /.content-wrapper -->

 <footer class="main-footer">
    <div class="float-right d-none d-sm-block">
      <b>Version</b> 3.0.5
    </div>
    <strong>Design and Developed by  <a href="//www.esds.co.in/" target="_blank">ESDS Software Solution Ltd.</a></strong>  
  </footer>
  
  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

 <script type="text/javascript">
   base_path = '<?php echo base_url(); ?>'
 </script>
<script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>
 
<script src="<?php echo base_url(); ?>assets/admin/js/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables -->
<script src="<?php echo base_url(); ?>assets/admin/js/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url(); ?>assets/admin/css/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo base_url(); ?>assets/admin/css/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo base_url(); ?>assets/admin/css/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo base_url(); ?>assets/admin/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<!-- <script src="<?php echo base_url(); ?>assets/admin/js/demo.js"></script> -->
<script src="<?php echo base_url(); ?>assets/admin/sweetalert/sweetalert.min.js"></script>
<!-- page script -->

<!--Client Side Validation-->
<script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.validate.min.js"></script>


<script src="<?php echo base_url(); ?>assets/admin/js/owl.carousel.min.js"></script>


<!-- File upload library -->
<script type="text/javascript" src="//ajax.googleapis.com/ajax/libs/jqueryui/1.10.2/jquery-ui.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/admin/plupload-2.3.6/js/plupload.full.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/admin/plupload-2.3.6/js/jquery.ui.plupload/jquery.ui.plupload.js"></script> 

<!-- date-range-picker -->
<script src="<?php echo base_url(); ?>assets/admin/daterangepicker/daterangepicker.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/admin/js/bootstrap-datetimepicker.js" charset="UTF-8"></script>
<!--NEFS script file-->
<script type="text/javascript" src="<?php echo base_url(); ?>assets/admin/js/nefs.js"></script>

<script>

   $(".news-slider").owlCarousel({
      loop: false,
      autoplay: false,
      autoplayHoverPause: true,
      nav: true,
      margin: 20,
      dots: false,
      mouseDrag: true,
      touchDrag: true,
      smartSpeed: 900,
      navText: ["<i class='fa fa-angle-left'></i>", "<i class='fa fa-angle-right'></i>"],
      items: 3,
      responsive: {
         0: {
            items: 1
         },
         600: {
            items: 1
         },
         1000: {
            animateOut: 'fadeOut',
         }
      }

   });
// datatable without pagination bar

$(document).ready(function() { 
   $('#datatable-nopaginate').dataTable({
     "bPaginate": false, //hide pagination
    //"bFilter": false, //hide Search bar
    "bInfo": false, // hide showing entries
	});
});
// User directory accordion
$(document).on("click", ".btn-link" , function() { 
	$('#user-accordion').find("button.btn-link i").removeClass('fa-minus-circle').removeClass('fa-plus-circle').addClass("fa-minus-circle");
	$('#user-accordion').find("button.collapsed i").removeClass('fa-minus-circle').addClass("fa-plus-circle");
});
</script>

<?php $this->load->view("admin/layout/validation"); ?>

<?php //$this->load->view("admin/layout/upload"); ?>

<?php $this->load->view("admin/layout/client_validation"); ?>


<script>

 var site_url_new = '<?php echo  base_url(); ?>';
  
   <?php 
   $ctr =  $this->router->fetch_class();
    ?>
  CKEDITOR.replace('desc_english', {
        filebrowserUploadUrl: site_url_new+'ckeditor/ckupload.php',
        filebrowserUploadMethod: 'form'
    });

  CKEDITOR.replace('desc_hindi', {
        filebrowserUploadUrl: site_url_new+'ckeditor/ckupload.php',
        filebrowserUploadMethod: 'form'
    });

  <?php // } ?>

<?php 
   $ctr =  $this->router->fetch_class();
    if($ctr == 'blog'  ){  ?>
    CKEDITOR.replace('description_english', {
        filebrowserUploadUrl: site_url_new+'ckeditor/ckupload.php',
        filebrowserUploadMethod: 'form'
    });

  CKEDITOR.replace('description_hindi', {
        filebrowserUploadUrl: site_url_new+'ckeditor/ckupload.php',
        filebrowserUploadMethod: 'form'
    });
 <?php } ?>

 <?php 
   $ctr =  $this->router->fetch_class();
    if($ctr == 'nlms'  ){  ?>
    CKEDITOR.replace('lead_description', {
        filebrowserUploadUrl: site_url_new+'ckeditor/ckupload.php',
        filebrowserUploadMethod: 'form'
    });
 
 <?php } ?>



</script>

</body>
</html>