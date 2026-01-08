
<!--
    Javascript Files
    ==================================================
    -->
    <!-- initialize jQuery Library-->
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/front/js/jquery.js"></script>
    <!-- Popper-->
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/front/js/popper.min.js"></script>
    <!-- Bootstrap jQuery-->
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/front/js/bootstrap.min.js"></script>
    <!-- Slick Carousel-->
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/front/js/slick.js"></script>
    <!-- Owl Carousel-->
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/front/js/owl.carousel.min.js"></script>
    <!-- fancybox-->
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/front/js/jquery.fancybox.min.js"></script>
    <!-- Counter-->
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/front/js/jquery.counterup.min.js"></script>
    <!-- Waypoints-->
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/front/js/waypoints.min.js"></script>
    <!-- Color box-->
    <!-- <script type="text/javascript" src="<?php echo base_url(); ?>assets/front/js/jquery.colorbox.js"></script> -->
    <!-- Smoothscroll-->
    <!-- <script type="text/javascript" src="<?php echo base_url(); ?>assets/front/js/smoothscroll.js"></script> -->
    
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/front/js/jquery.modern-ticker.min.js"></script>
    
    <!-- Template custom-->
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/front/js/custom.js"></script>

    <script>var site_path = '<?php echo base_url(); ?>'; </script>
    
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/front/js/validatefront.js"></script>
	<!--google Recaptcha-->
    <script src='https://www.google.com/recaptcha/api.js'></script>
    <!--Date Picker-->
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/front/js/plugins/datepicker/bootstrap-datepicker.js"></script> 
    <?php /*?><script type="text/javascript" src="<?php echo base_url(); ?>assets/front/js/plugins/datepicker/datepicker3.js"></script> <?php */?>
    <!--Sweet alert-->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.min.js"></script>
    <!--Multi select dropdown-->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.16/js/bootstrap-multiselect.min.js"></script>
	<!--NES Module-->
    
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/front/js/nes.js?45"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/front/js/nesone.js"></script>

   <?php 
   $ctr =  $this->router->fetch_class();
    if($ctr == 'tender'){ 
    
   if(isset($active_tab) && $active_tab!='') { ?>
    <script type="text/javascript">
      $(document).ready(function(){

          var tab = '<?php echo $active_tab; ?>';
          $('.'+tab+'-a').trigger( "click" );


            $('.nav-link').on('click', function()
          {
            $('#selected_tab').val($(this).attr('data-val'));
            
          });        
      });
    </script>
    <?php } } ?>
    <script>
      $(document).ready(function(){
      $('.refreshCaptcha').on('click', function(){
       
            $.get('<?php echo base_url().'auth/refresh'; ?>', function(data){
                $('#captImg').html(data);
            });
        });
      });
      setTimeout(function(){ $('.alert-dismissible').hide(); }, 3000);
    </script>
     
     
<!--Body Inner end-->

<script>

  

   // Whats New Slider

    $(".whatsnew-slider").slick({
        dots: false,
        vertical: true,
        infinite: true,
        autoplay: true,
        slidesToShow: 1,
        slidesToScroll: 1,
        appendArrows: $('.title'),
        arrows: true,
        autoplaySpeed: 5000,
        responsive: [
        {
          breakpoint: 768,
          settings: {
            centerMode: false,
            slidesToShow: 1,
            vertical: false,
          }
        }
      ]
    });

    
    /* ----------------------------------------------------------- */
    /*  Main slideshow
    /* ----------------------------------------------------------- */

    $('#main-slide').carousel({
        pause: true,
        interval: 9000,
    });

    $(".about-slider").owlCarousel({
      loop: true,
      autoplay: true,
      autoplayHoverPause: false,
      nav: true,
      margin: 0,
      dots: false,
      mouseDrag: true,
      touchDrag: true,
      smartSpeed: 900,
      navText: ["<i class='icon icon-left-arrow2'></i>", "<i class='icon icon-right-arrow2'></i>"],
      items: 1,
      responsive: {
         0: {
            items: 1,
            nav: false,
         },
         600: {
            items: 1,
            nav: false,
         },
         1000: {
            animateOut: 'fadeOut',
         }
      }

   });

   $(".news-slider").owlCarousel({
      loop: false,
      autoplay: false,
      autoplayHoverPause: true,
      nav: true,
      margin: 0,
      dots: false,
      mouseDrag: true,
      touchDrag: true,
      smartSpeed: 900,
      navText: ["<i class='icon icon-left-arrow2'></i>", "<i class='icon icon-right-arrow2'></i>"],
      items: 3,
      responsive: {
         0: {
            items: 1,
            nav: false,
         },
         600: {
            items: 1,
            nav: false,
         },
         1000: {
            animateOut: 'fadeOut',
         }
      }

   });

    $(".featured-cases-slide").owlCarousel({
      loop: true,
      autoplay: false,
      autoplayHoverPause: true,
      nav: true,
      margin: 0,
      dots: false,
      mouseDrag: true,
      touchDrag: true,
      smartSpeed: 900,
      navText: ["<i class='icon icon-left-arrow2'></i>", "<i class='icon icon-right-arrow2'></i>"],
      items: 1,
      responsive: {
         0: {
            items: 1,
            nav: false,
         },
         600: {
            items: 1,
            nav: false,
         },
         1000: {
            animateOut: 'fadeOut',
         }
      }

   });

   $(".testimonial-slide").owlCarousel({

      loop: true,
      autoplay: false,
      autoplayHoverPause: true,
      nav: true,
      margin: 0,
      dots: false,
      mouseDrag: true,
      touchDrag: true,
      smartSpeed: 900,
      navText: ["<i class='icon icon-left-arrow2'></i>", "<i class='icon icon-right-arrow2'></i>"],
      items: 1,
      responsive: {
         0: {
            items: 1,
            nav: false,
         },
         600: {
            items: 1,
            nav: false,
         },
         1000: {
            nav: true,
         }
      }

   });

   $("#tender-slider").owlCarousel({
      loop: false,
      autoplay: false,
      nav: true,
      margin: 40,
      dots: false,
      mouseDrag: true,
      touchDrag: true,
      navText: ["<i class='icon icon-left-arrow2'></i>", "<i class='icon icon-right-arrow2'></i>"],
      items: 3,
      responsive: {
         0: {
            items: 1,
            nav: true,
         },
         600: {
            items: 1,
            nav: true,
         },
         1000: {
            items: 3,
            nav: true
         }
      }
   });

   $("#circular-slider").owlCarousel({
      loop: false,
      autoplay: false,
      nav: true,
      margin: 40,
      dots: false,
      mouseDrag: true,
      touchDrag: true,
      navText: ["<i class='icon icon-left-arrow2'></i>", "<i class='icon icon-right-arrow2'></i>"],
      items: 3,
      responsive: {
         0: {
            items: 1,
            nav: true,
         },
         600: {
            items: 1,
            nav: true,
         },
         1000: {
            items: 3,
            nav: true
         }
      }

   });

   $("#partners-carousel").owlCarousel({
      loop: true,
      autoplay: true,
      nav: false,
      margin: 40,
      dots: false,
      mouseDrag: true,
      touchDrag: true,
      autoplayTimeout:10000,
      navText: ["<i class='icon icon-left-arrow2'></i>", "<i class='icon icon-right-arrow2'></i>"],
      items: 4,
      responsive: {
         0: {
            items: 2,
            nav: true,
         },
         600: {
            items: 2,
            slideBy: 2,
            nav: true,
             margin: 20,
         },
         1000: {
            items: 6,
            slideBy: 6
         }
      }

   });

$(function() {
    $(".ticker1").modernTicker({
        effect: "scroll",
        scrollType: "continuous",
        scrollStart: "inside",
        scrollInterval: 20,
        transitionTime: 500,
        autoplay: true
    });
  })

 $('#country').on('change',function(){
    var country = $(this).val();
    if(country != ''){
        $.ajax({
            url: ""+site_path+"home/get_state",
            method: 'POST',

            data :  {country:country,'<?php echo $this->security->get_csrf_token_name(); ?>':'<?php echo $this->security->get_csrf_hash(); ?>'},
            beforeSend: function(){
                       $('#preloader-loader').css("display", "block");
                     },
            success: function(response){
                $("#state").html('');
                for(var i = 0; i < eval(response).length; i++){
                    if(i == 0){
                        $("#state").append("<option value=\"\">" + eval(response)[i] + "</option>");
                    }else{
                        $("#state").append("<option value='" + eval(response)[i] + "'>" + eval(response)[i] + "</option>");
                    }
                }
            },
            complete: function(){
                              $('#preloader-loader').css("display", "none");
                      },
        })
    }
 
 });

  function printfile(p) {
            var opts = 'width=700,height=500,toolbar=0,menubar=0,location=1,status=1,scrollbars=1,resizable=1,left=0,top=0';
            var newWindow = window.open(p, 'name', opts);
            newWindow.print();
        }
  </script>
  
    <script type="text/javascript">
var addthis_config = {
     ui_offset_top: 16
};


$(document).on('keypress','.numberOnlyValidation', function(e) { 
     console.log('in num'+$(this).val());
     //if the letter is not digit then display error and don't type anything
     if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
        //display error message
        $(this).next(".text-danger").html("Digits Only").show().fadeOut("slow");
               return false;
    }
}); 

// ======================== Font Resize Javascript Starts ========================
             $(document).ready(function () {
         
                  $('#incfont').click(function () {
                    curSize = parseInt($('body').css('font-size')) + 2;
                    if (curSize <= 16)
                        $('body').css('font-size', curSize);
                });
                $('#decfont').click(function () {
                    curSize = parseInt($('body').css('font-size')) - 2;
                    if (curSize >= 12)
                        $('body').css('font-size', curSize);
                });
                $('#orgfont').click(function () {
                    curSize = parseInt($('body').css('font-size'));
                    if (curSize = 14)
                        $('body').css('font-size', curSize);
                });
        
        
            });
// ======================== Font Resize Javascript Ends ========================
    
function change_language(lan)
{
   // alert('Language change function called.');
         if(lan!="")
        {
            var datastring = {lan: lan,'<?php echo $this->security->get_csrf_token_name(); ?>':'<?php echo $this->security->get_csrf_hash(); ?>'};
            // alert(datastring);
            $.ajax({
            type: "POST",
            data:datastring,
            // url: ""+site_path+"home/ch_lang",
            url: "https://phpappsupport.esdsdev.com/nabcons_uat/home/ch_lang",
            success: function(msg)
                {
                  location.reload();
                }
            });
        }
 }

// function change_language(lan) {
//     console.log('Language change function called.'); // Debugging
//     if (lan != "") {
//         var datastring = {
//             lan: lan,
//             '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
//         };
//         console.log(datastring); // Debugging

//         $.ajax({
//             type: "POST",
//             data: datastring,
//             url: "" + site_path + "home/ch_lang",
//             success: function(msg) {
//                 console.log('AJAX request successful.'); // Debugging
//                 location.reload();
//             },
//             error: function(xhr, status, error) {
//                 console.error('AJAX request failed:', error); // Debugging
//             }
//         });
//     }
// }

      // function change_lang() {
      //    alert('Language change function called.');
      //    // Add your language change logic here
      // }
   



    </script>

<!-- Home page pop-up -->
<script>
    $(document).ready(function(){
        $("#front_loan").modal('show');
    });
</script>


  