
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
						else{
						    $(this).css('border','1px solid #ddd');
						}
					});
				}
			}
			 
			/*if(fileArr.length > 0){ 
				for(var i = 0; i<fileArr.length; i++){
					$("."+fileArr[i]).each(function(){						 
						if(this.files.length<1){
							$(this).css('border','1px solid red');
							valid = 0;
						} 
					});
				}
			}*/
			
			if(valid == 1){
				return true;
			}else{
				return false;
			}			
		} 
		
		// validate field has value
		function validate_form_field(textArr,form){  
			var valid = 1;
			if(textArr.length > 0){ 
				for(var i = 0; i<textArr.length; i++){
					$('#'+form+' :input.'+textArr[i]).each(function(){
						if($(this).val() == ""){
							$(this).css('border','1px solid red');
							valid = 0;
						} 
					});
				}
			}
			 
			/*if(fileArr.length > 0){ 
				for(var i = 0; i<fileArr.length; i++){
					$('#'+form+' :input.'+fileArr[i]).each(function(){  						 
						if(this.files.length<1){
							$(this).css('border','1px solid red');
							valid = 0;
						} 
					});
				}
			}*/
			
			if(valid == 1){
				return true;
			}else{
				return false;
			}			
		} 
		
		// clear fields with specific class
		// argument : array of class name
		function clear_field(className){ 				 
			$("."+className).each(function(){
				$(this).val("");
				$(this).attr('disabled',true);
			});
				 
		}
		
		function enable_field(className){ 				 
			$("."+className).each(function(){  
				$(this).attr('disabled',false);
			});
				 
		}
		
		// Remove dynamic added item
		function remove_item(id){ 
			$('#'+id).remove(); 
		}
		
		 
		//Dynamic languages Known fields
		
		$('#add_lang').click(function(){  
			var is_valid = true; 
			var classArr = ["lang-list"];
			is_valid = validate_field(classArr);
			var lang = parseInt($('#dynamic_lang button:last').attr('value'));// increment variable for language 
			 
			if(is_valid){
				lang++; 
				$('#dynamic_lang').append('<div class="form-row float-left dynamic-added" id="lang-div-'+lang+'"><div class="col-md-8 mt-3"><div class="input-group" ><input type="text" name="language[][title]" placeholder="" class="form-control validate lang-list" required /></div></div><div class="col-md-4 mt-3"><div class="input-group"><button type="button" name="remove" id="'+lang+'" class="btn btn-danger btn_lang_remove" value="'+lang+'">X</button></div></div></div>'); 
			}
		}); 
		 
		$(document).on('click', '.btn_lang_remove', function(){  	
			var btn_lang_id = $(this).attr("id");	
			$('#lang-div-'+btn_lang_id+'').remove(); 
		});  
		
		
		// Remove error border
		$(document).on("blur", ".validate, .validate-file" , function() { 
			if($(this).val() != ""){
				$(this).css('border','1px solid #f1f1f1');
			}
		});
		 		
		//Dynamic education Known fields
		
		$('#add_edu').click(function(){  
			var is_valid = true; 
			var classArr = ["edu-list"];
			is_valid = validate_field(classArr);
			var edu = parseInt($('#dynamic_edu button:last').attr('value')); // increment variable for education  
			if(is_valid){
				edu++; 
				$('#dynamic_edu').append('<div class="form-row float-left dynamic-added" id="edu-div-'+edu+'"><div class="col-md-8 mt-3"><div class="input-group" ><input type="text" name="education[][title]" id="education'+edu+'" placeholder="" class="form-control validate edu-list" required /></div></div><div class="col-md-4 mt-3"><div class="input-group"><button type="button" name="remove" id="'+edu+'" class="btn btn-danger btn_edu_remove" value="'+edu+'">X</button></div></div></div>'); 
			}
		}); 
		$(document).on('click', '.btn_edu_remove', function(){  	
			var btn_edu_id = $(this).attr("id");	
			$('#edu-div-'+btn_edu_id+'').remove(); 
		});    
		
		//Dynamic Computer proficiency fields
		 
		$('#add_com_pro').click(function(){  
			var is_valid = true; 
			var classArr = ["com-pro-title-list","com-pro-list"];			
			is_valid = validate_field(classArr);
			var com = parseInt($('#dynamic_com_pro button:last').attr('value')); // increment variable for language 
			
			if(is_valid){
				com++; 
				$('#dynamic_com_pro').append('<div class="form-row float-left dynamic-added" id="com-pro-div-'+com+'"><div class="col-md-4 mt-3"><div class="input-group" ><input type="text" name="com_pro_title[][title]" placeholder="" class="form-control validate com-pro-title-list" required /></div></div><div class="col-md-6 mt-3"><div class="input-group" ><input class="form-control validate com-pro-list checkSize100KB uploadDoc" name="com_pro_upload[]" type="file" required><small class="text-danger"></small></div></div><div class="col-md-2 mt-3"><div class="input-group"><button type="button" name="remove" id="'+com+'" class="btn btn-danger btn_com_pro_remove" value="'+com+'">X</button></div></div></div>'); 
			}
			
			$(function (){
                    $(".monthAndYear").datepicker({ 
                             format: "yyyy",
                             viewMode: "months", 
                             minViewMode: "months"
                     });

                    $('.checkSize100KB').bind('change', function() {
                     //this.files[0].size gets the size of your file.
                      var file_size = this.files[0].size;
                      if(file_size>2097152 ) {

                         $(this).next(".text-danger").html("File size should be less than 2MB").show();
                        $(this).val('');
                        return false;
                      } 
                       $(this).next(".text-danger").html("").show();
                      return true;
                    
                });

                $('.uploadDoc').change(function () {
                    var ext = this.value.match(/\.(.+)$/)[1];
                    switch (ext) {
                        case 'jpg':
                        case 'jpeg':
                        case 'png':
                        case 'pdf':
                        case 'doc':
                            $(this).attr('disabled', false);
                            break;
                        default:
                            
                            $(this).next(".text-danger").html("Please upload jpg/jpeg/png/pdf/doc").show();
                            this.value = '';
                    }
                });
             });
			
			
			
			
		}); 
		$(document).on('click', '.btn_com_pro_remove', function(){  	
			var btn_com_pro_id = $(this).attr("id");	
			$('#com-pro-div-'+btn_com_pro_id+'').remove(); 
		});  
		
		//Dynamic Awards & publication fields
		
		$('#add_award').click(function(){ 
			var is_valid = true; 
			var classArr = ["award-title-list","award-list"]; 
			is_valid = validate_field(classArr);
			var award = parseInt($('#dynamic_award button:last').attr('value'));  // increment variable for language  
			
			if(is_valid){ 
				award++; 
				$('#dynamic_award').append('<div class="form-row float-left dynamic-added" id="award-div-'+award+'"><div class="col-md-4 mt-3"><div class="input-group" ><input type="text" name="award_title[][title]" placeholder="" class="form-control validate award-title-list" required /></div></div><div class="col-md-6 mt-3"><div class="input-group" ><input class="form-control validate award-list checkSize100KB uploadDoc" name="award_upload[]" type="file" required><small class="text-danger"></small></div></div><div class="col-md-2 mt-3"><div class="input-group"><button type="button" name="remove" id="'+award+'" class="btn btn-danger btn_award_remove" value="'+award+'">X</button></div></div></div>');
				
				 $(function (){
                    $(".monthAndYear").datepicker({ 
                             format: "yyyy",
                             viewMode: "months", 
                             minViewMode: "months"
                     });

                    $('.checkSize100KB').bind('change', function() {
                     //this.files[0].size gets the size of your file.
                      var file_size = this.files[0].size;
                      if(file_size>2097152 ) {

                         $(this).next(".text-danger").html("File size should be less than 2MB").show();
                        $(this).val('');
                        return false;
                      } 
                       $(this).next(".text-danger").html("").show();
                      return true;
                    
                });

                $('.uploadDoc').change(function () {
                    var ext = this.value.match(/\.(.+)$/)[1];
                    switch (ext) {
                        case 'jpg':
                        case 'jpeg':
                        case 'png':
                        case 'pdf':
                        case 'doc':
                            $(this).attr('disabled', false);
                            break;
                        default:
                            
                            $(this).next(".text-danger").html("Please upload jpg/jpeg/png/pdf/doc").show();
                            this.value = '';
                    }
                });
             });
				
				
			}
		}); 
		$(document).on('click', '.btn_award_remove', function(){  	
			var btn_award_id = $(this).attr("id");	
			$('#award-div-'+btn_award_id+'').remove(); 
		});  
		
		//Dynamic past experience
		
		$('#add_exp').click(function(){ 
			var is_valid = true; 
			var classArr = ["experience-title-list","experience-list"];
			 
			is_valid = validate_field(classArr);
			var expe = parseInt($('#dynamic_exp button:last').attr('value'));  // increment variable for experience  
			
			if(is_valid){  
				expe++; 
				$('#dynamic_exp').append('<div class="form-row float-left dynamic-added" id="exp-div-'+expe+'"><div class="col-md-4 mt-3"><div class="input-group" ><input type="text" name="experience_title[][title]" placeholder="" class="form-control validate experience-title-list" required /></div></div><div class="col-md-6 mt-3"><div class="input-group" ><input class="form-control validate experience-list" name="experience_upload[]" type="file" required></div></div><div class="col-md-2 mt-3"><div class="input-group"><button type="button" name="remove" id="'+expe+'" class="btn btn-danger btn_exp_remove" value="'+expe+'">X</button></div></div></div>'); 
			}
		}); 
		$(document).on('click', '.btn_exp_remove', function(){  	
			var btn_exp_id = $(this).attr("id");	
			$('#exp-div-'+btn_exp_id+'').remove(); 
		});
		
		//Dynamic hsn/sac fields
		
		$('#add_hsn_sac').click(function(){  
			var is_valid = true; 
			var classArr = ["hsn_sac-title-list","hsn_sac-list"];
			is_valid = validate_field(classArr);
			var hs = parseInt($('#dynamic_hsn_sac button:last').attr('value'));  // increment variable for hsn  
			
			if(is_valid){ 
				hs++; 
				$('#dynamic_hsn_sac').append('<div class="form-row float-left dynamic-added" id="hs-div-'+hs+'"><div class="col-md-4 mt-3"><div class="input-group" ><input type="text" name="hsn_sac_title[][title]" placeholder="HSN/SAC Number" class="form-control validate hsn_sac-title-list clear-hsn" required /></div></div><div class="col-md-6 mt-3"><div class="input-group" ><input class="form-control validate hsn_sac-list clear-hsn checkSize100KB uploadDoc" name="hsn_sac_upload[]" type="file" required><small class="text-danger"></small></div></div><div class="col-md-2 mt-3"><div class="input-group"><button type="button" name="remove" id="'+hs+'" class="btn btn-danger btn_hs_remove" value="'+hs+'">X</button></div></div></div>'); 
				$('#hsnsac_err').html("").show();
				
				
				$(function (){
                    $(".monthAndYear").datepicker({ 
                             format: "yyyy",
                             viewMode: "months", 
                             minViewMode: "months"
                     });

                    $('.checkSize100KB').bind('change', function() {
                     //this.files[0].size gets the size of your file.
                      var file_size = this.files[0].size;
                      if(file_size>2097152 ) {

                         $(this).next(".text-danger").html("File size should be less than 2MB").show();
                        $(this).val('');
                        return false;
                      } 
                       $(this).next(".text-danger").html("").show();
                      return true;
                    
                });

                $('.uploadDoc').change(function () {
                    var ext = this.value.match(/\.(.+)$/)[1];
                    switch (ext) {
                        case 'jpg':
                        case 'jpeg':
                        case 'png':
                        case 'pdf':
                        case 'doc':
                            $(this).attr('disabled', false);
                            break;
                        default:
                            
                            $(this).next(".text-danger").html("Please upload jpg/jpeg/png/pdf/doc").show();
                            this.value = '';
                    }
                });
             });
				
				
				
				
			}
			else
			{
			    $('#hsnsac_err').html("Please enter all details").show();
			}
		}); 
		$(document).on('click', '.btn_hs_remove', function(){  	
			var btn_hs_id = $(this).attr("id");	
			$('#hs-div-'+btn_hs_id+'').remove(); 
		});    
 
	
	//Dynamic assignments
		  
		$('#add-assignment').click(function(){
			var is_valid = true;  
			var rowcount = $('#tbody-assign tr').length;			
			
			var classArr = ["assign_year-list","assign_project-list","assign_year-list","assign_location-list","assign_client-list","assign_position-list","assign_activity-list","assign_weightage-list","work_order-list","comp_certificate-list"];
			 
			is_valid = validate_field(classArr);
			var assign = parseInt($('#tbody-assign button:last').attr('value'));  // increment variable for assignment
			 
			if(isNaN(assign) || isNaN(assign) == true){
				assign = 1;				
			}
			 
			if(rowcount == 10){
				is_valid = false;
				$('#div-assignment .text-danger').remove();// remove error				 
				$("#div-assignment").append("<small class='text-danger' style='font-size:13px;'>Maximum 5 records allowed</small>");	
			}
			
			if(is_valid){
				$('#div-assignment .text-danger').remove();// remove error					 
				assign++;  
				$('#tbody-assign').append('<tr id="assign-text-'+assign+'"><td><input type="text" name="assign_year[][value]" placeholder="" class="form-control validate assign_year-list" /></td><td><input type="text" name="assign_project[][value]" placeholder="" class="form-control validate assign_project-list" /></td><td><input type="text" name="assign_duration[][value]" placeholder="" class="form-control validate assign_year-list" /></td><td><input type="text" name="assign_location[][value]" placeholder="" class="form-control validate assign_location-list" /></td><td><input type="text" name="assign_client[][value]" placeholder="" class="form-control validate assign_client-list" /></td><td><input type="text" name="assign_position[][value]" placeholder="" class="form-control validate assign_position-list" /></td><td><input type="text" name="assign_activity[][value]" placeholder="" class="form-control validate assign_activity-list" /></td><td><input type="text" name="assign_weightage[][value]" placeholder="" class="form-control validate assign_weightage-list" /></td><td rowspan="2"><button type="button" name="remove" id="'+assign+'" value="'+assign+'" class="btn btn-danger btn_assign_remove">X</button></td></tr><tr id="assign-upload-'+assign+'"><td colspan="4"><input class="form-control validate work_order-list checkSize100KB uploadDoc" name="work_order_upload[]" type="file"><small class="text-danger"></small></td><td colspan="4"><input class="form-control validate comp_certificate-list checkSize100KB uploadDoc" name="comp_certificate_upload[]" type="file"><small class="text-danger"></small></td></tr>'); 
				 
			}
			
			
			
			$(function (){
                    $(".monthAndYear").datepicker({ 
                             format: "yyyy",
                             viewMode: "months", 
                             minViewMode: "months"
                     });

                    $('.checkSize100KB').bind('change', function() {
                     //this.files[0].size gets the size of your file.
                      var file_size = this.files[0].size;
                      if(file_size>2097152 ) {

                         $(this).next(".text-danger").html("File size should be less than 2MB").show();
                        $(this).val('');
                        return false;
                      } 
                       $(this).next(".text-danger").html("").show();
                      return true;
                    
                });

                $('.uploadDoc').change(function () {
                    var ext = this.value.match(/\.(.+)$/)[1];
                    switch (ext) {
                        case 'jpg':
                        case 'jpeg':
                        case 'png':
                        case 'pdf':
                        case 'doc':
                            $(this).attr('disabled', false);
                            break;
                        default:
                            
                            $(this).next(".text-danger").html("Please upload jpg/jpeg/png/pdf/doc").show();
                            this.value = '';
                    }
                });
             });
			
			
			
			
			
			
			
		}); 
		$(document).on('click', '.btn_assign_remove', function(){  	
			var btn_assign_id = $(this).attr("id");	
			$('#assign-text-'+btn_assign_id+'').remove(); 
			$('#assign-upload-'+btn_assign_id+'').remove(); 
		});
		
		//Dynamic qualification
		
		$('#add-qualification').click(function(){ 
			var is_valid = true; 
			var classArr = ["qn_name-list","qn_age-list","qn_degree-list","qn_institute-list","qn_sector-list","qn_year-list","cv_upload-list","degree_upload-list","exp_cert-list"];
			is_valid = validate_field(classArr);
			var qn = parseInt($('#tbody-qualification button:last').attr('value'));  // increment variable for assignment  
			 
			if(isNaN(qn) || isNaN(qn) == true){
				qn = 1;				
			}
			 
			
			if(is_valid){			  
				qn++; 
				$('#tbody-qualification').append('<tr id="qn-text-'+qn+'"><td><input type="text" name="qn_name[][value]" placeholder="" class="form-control validate qn_name-list" /></td><td><input type="text" name="qn_age[][value]" placeholder="" class="form-control validate qn_age-list" /></td><td><input type="text" name="qn_degree[][value]" placeholder="" class="form-control validate qn_degree-list" /></td><td><input type="text" name="qn_institute[][value]" placeholder="" class="form-control validate qn_institute-list" /></td><td><input type="text" name="qn_sector[][value]" placeholder="" class="form-control validate qn_sector-list" /></td><td><input type="text" name="qn_year[][value]" placeholder="" class="form-control validate qn_year-list" /></td><td rowspan="2"><button type="button" name="remove" id="'+qn+'" value="'+qn+'" class="btn btn-danger btn_qn_remove">X</button></td></tr><tr id="qn-upload-'+qn+'"><td colspan="2"><input class="form-control validate cv_upload-list checkSize100KB uploadDoc" name="cv_upload[]" type="file"><small class="text-danger"></small></td><td colspan="2"><input class="form-control validate degree_upload-list checkSize100KB uploadDoc" name="degree_upload[]" type="file"><small class="text-danger"></small></td><td colspan="2"><input class="form-control validate exp_cert-list checkSize100KB uploadDoc" name="exp_cert_upload[]" type="file"><small class="text-danger"></small></td></tr>'); 
			}
			
			
			
			
			$(function (){
                    $(".monthAndYear").datepicker({ 
                             format: "yyyy",
                             viewMode: "months", 
                             minViewMode: "months"
                     });

                    $('.checkSize100KB').bind('change', function() {
                     //this.files[0].size gets the size of your file.
                      var file_size = this.files[0].size;
                      if(file_size>2097152 ) {

                         $(this).next(".text-danger").html("File size should be less than 2MB").show();
                        $(this).val('');
                        return false;
                      } 
                       $(this).next(".text-danger").html("").show();
                      return true;
                    
                });

                $('.uploadDoc').change(function () {
                    var ext = this.value.match(/\.(.+)$/)[1];
                    switch (ext) {
                        case 'jpg':
                        case 'jpeg':
                        case 'png':
                        case 'pdf':
                        case 'doc':
                            $(this).attr('disabled', false);
                            break;
                        default:
                            
                            $(this).next(".text-danger").html("Please upload jpg/jpeg/png/pdf/doc").show();
                            this.value = '';
                    }
                });
             });
			
			
			
			
			
			
		}); 
		$(document).on('click', '.btn_qn_remove', function(){  	
			var btn_qn_id = $(this).attr("id");	
			$('#qn-text-'+btn_qn_id+'').remove(); 
			$('#qn-upload-'+btn_qn_id+'').remove(); 
		});
	
	
	// NES :
	// we cannot identify which button is clicked with form submit. So check separately
	//validate button click
	var append_url = "";
	var next_button = 0;
	
	 $('.form-validate').click(function() {
          append_url = "/validate";
		  next_button = 0;
    }); 
	$('.form-submit').click(function() {
          append_url = "";
		  next_button = 0; 
    }); 
    $('.form-submit-draft').click(function() {
          append_url = "/draft";
		  next_button = 0; 
    }); 
    $('.form-preview').click(function() {
          append_url = "/preview";
		  next_button = 0;
    });
    
	// save and next button click
	
	$('.next-step-submit').click(function() {
          next_button = 1;
    });
	
	// copied from custom.js
	function nextTab(elem) {
        $(elem).next().find('a[data-toggle="tab"]').click();
        elem.addClass('disabled');
        elem.removeClass('active');
        elem.next().removeClass('disabled');
        elem.next().addClass('active');
    }
    function previous_step(id)
    {
        if(id==1)
        {
            $('#st1').find('a[data-toggle="tab"]').click();
            $('#st1').removeClass('disabled');
            $('#st1').addClass('active');
            $('#st1').next().addClass('disabled');
            $('#st1').next().removeClass('active');
            
            $('#general-details').show();
            $('#financial-details').hide();
            $('#manpower-details').hide();
            
            $('html, body').animate({
								scrollTop: $('#content-div').offset().top
							}, 'fast'); 
        }
        else if(id==2)
        {
            $('#st2').find('a[data-toggle="tab"]').click();
            $('#st2').removeClass('disabled');
            $('#st2').addClass('active');
            $('#st2').next().addClass('disabled');
            $('#st2').next().removeClass('active');
            
            $('#general-details').hide();
            $('#financial-details').show();
            $('#manpower-details').hide();
            
            $('html, body').animate({
								scrollTop: $('#content-div').offset().top
							}, 'fast'); 
        }
        
    }
    
	//Case1 - step1 Form Submission
	//$("#save-next-step1").click(function (e) { 
	$("#general-details-form").submit(function (e) { 
        getCSRFToken();
		e.preventDefault();
		$('#general-details-form .text-danger').hide();// remove error
		$("#alert-message .alert").hide(); 
		 
		// validate fields
		/*var is_valid = true; 
		var classArr = ["validate","validate-file"]; 
		is_valid = validate_form_field(classArr,'general-details-form');
		if(is_valid){*/
				$.ajax({
					type: "POST",
					//url: "<?php echo site_url('nes_empanelment_type/save_general_details');?>", 
					 url: ""+site_path+"nes_empanelment_type/save_general_details"+append_url,
					//data: $("#consultant-agency-form").serialize(), 
					data:new FormData(this),
                    processData:false,
                    contentType:false,
                    cache:false,
                    async:false,
					beforeSend: function(){
                       $('#preloader-loader').css("display", "block");
                    },
					success: function(response){
					    
                    	//alert(response);
                    	//console.log(response);return false;
                    	if(response.status == 'success') { 
							/*$("#alert-message").append('<div class="alert alert-success alert-dismissable"><button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>'+response.message+'</div>'); */
							swal("Success!", response.message, "success");
							// go to next step
							if(next_button == 1){
								var active = $('.wizard .nav-tabs li.active');
            					active.next().removeClass('disabled');
            					nextTab(active);
            					
            					$('#general-details').hide();
                                  $(".step1").removeClass("active");
                                  $('#financial-details').show();
                                  $(".step2").addClass("active");
                                  $('#manpower-details').hide();
                                  $(".step3").removeClass("active");
                                  $(".step1").removeAttr("href");
                                  $(".step1").removeAttr("class");
							}
							
                                
						}else if(response.status == 'error'){
							$.each(response.errors, function(key, value) {  
							    $('#'+key+' .text-danger').remove();// remove error
								$("#"+key+"").append("<small class='text-danger' style='font-size:13px;'>" + value + "</small>");
								//$("#"+key+"").css("border","1px solid red");
							});
							//$("#alert-message").append('<div class="alert alert-danger alert-dismissable"><button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>'+response.message+'</div>');
							//swal("Error!", response.message, "error");
							
						}
						else
						{
						    location.reload();
						}
						// scroll to top
							$('html, body').animate({
								scrollTop: $('#content-div').offset().top
							}, 'fast'); 
                	}, 
					complete: function(){
                       $('#preloader-loader').css("display", "none");
                    }
				});
				 
				 
			/*}else{
				$("#alert-message").append('<div class="alert alert-danger alert-dismissable"><button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>Please enter correct details!</div>');
				// scroll to top
				$('html, body').animate({
					scrollTop: $('#content-div').offset().top
				}, 'fast'); 
			}		*/		
		});
	//Case 1 - Step2	


		$("#financial-details-form").submit(function (e) {
		    getCSRFToken();
    		e.preventDefault();
    		var establish_date = $('#establish_date').val();
    		var end = new Date();
    		// var tdate = new Date();
		   	var dd = end.getDate(); //yields day
		   	var MM = end.getMonth(); //yields month
		   	var yyyy = end.getFullYear(); //yields year
		   	var todaysDate = dd + "-" +( MM+1) + "-" + yyyy;
		   	var days = daysdifference(establish_date, todaysDate);
		   	var years = (days / 365);

    		function daysdifference(secondDate, firstDate){
			    var startDay = new Date(firstDate);
			    var endDay = new Date(secondDate);
			   
			    var millisBetween = startDay.getTime() - endDay.getTime();
			    var days = millisBetween / (1000 * 3600 * 24);
			   
			    return Math.round(Math.abs(days));
			}
    		

    		var row_count = $('#dynamic_financial_details tr').length;
    		var row_count_1 = $('#years_establishment').val();
    		if(row_count_1<3) row_count_1=1;
    		if(row_count_1>=3) row_count_1=3;
    		if(row_count >= row_count_1) //3
    		{
	    		$('#financial-details-form .text-danger').hide();// remove error
	    		$("#alert-message .alert").hide(); 
	    		$("#alert-message").html('');

	    				$.ajax({
	    					type: "POST",
	    					//url: "<?php echo site_url('nes_empanelment_type/save_financial_details');?>", 
	    					url: ""+site_path+"nes_empanelment_type/save_financial_details"+append_url,
	    					//data: $("#consultant-agency-form").serialize(), 
	    					data:new FormData(this),
	                        processData:false,
	                        contentType:false,
	                        cache:false,
	                        async:false,
	    					beforeSend: function(){
	                          $('#preloader-loader').css("display", "block");
	                        },
	    					success: function(response){
	                        	
	                        	if(response.status == 'success') { 
	    							/*$("#alert-message").append('<div class="alert alert-success alert-dismissable"><button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>'+response.message+'</div>');*/
	    							swal("Success!", response.message, "success");
	    							if(next_button == 1){
	    								var active = $('.wizard .nav-tabs li.active');
	                					active.next().removeClass('disabled');
	                					nextTab(active);
	                					
	                					$('#general-details').hide();
	                                      $(".step1").removeClass("active");
	                                      $('#financial-details').hide();
	                                      $(".step2").removeClass("active");
	                                      $('#manpower-details').show();
	                                      $(".step3").addClass("active");
	                					
	    							}
	    							
	    									
	    						  //$('#general-details').hide();
	            //                   $(".step1").removeClass("active");
	            //                   $('#financial-details').show();
	            //                   $(".step2").addClass("active");
	            //                   $('#manpower-details').hide();
	            //                   $(".step3").removeClass("active");
	                              
	                              
	                              
	                              
	    						}else if(response.status == 'error'){
	    							$.each(response.errors, function(key, value) { 
	    							    $('#'+key+' .text-danger').remove();// remove error
	    								$("#"+key+"").append("<small class='text-danger' style='font-size:13px;'>" + value + "</small>");
	    							});
	    							$("#alert-message").append('<div class="alert alert-danger alert-dismissable"><button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>'+response.message+'</div>');
	    							//$("#message_alert").html('dasdas');
	    						}
	    						else
	    						{
	    						    location.reload();
	    						}
	    						// scroll to top
	    							$('html, body').animate({
	    								scrollTop: $('#content-div').offset().top
	    							}, 'fast'); 
	                    	},
	    					complete: function(){
	                          $('#preloader-loader').css("display", "none");
	                        } 
	    				});
	    	}
	    	else {
	    		swal("Warning!", "Please enter Financial Details for at least 3 years", "warning");
	    	}
      		
	});
	//Case 1 : Step3
	$("#manpower-details-form").submit(function (e) {
	    getCSRFToken();
		e.preventDefault();
		$('#manpower-details-form .text-danger').hide();// remove error
		$("#alert-message .alert").hide(); 
		// validate fields
		/*var is_valid = true; 
		var classArr = ["validate"];
		
		is_valid = validate_form_field(classArr,'manpower-details-form');
		if(is_valid){*/
				$.ajax({
					type: "POST",
					//url: "<?php echo site_url('nes_empanelment_type/save_manpower_details');?>", 
					url: ""+site_path+"nes_empanelment_type/save_manpower_details"+append_url,
					//data: $("#consultant-agency-form").serialize(), 
					data:new FormData(this),
                    processData:false,
                    contentType:false,
                    cache:false,
                    async:false,
					beforeSend: function(){
                       $('#preloader-loader').css("display", "block");
                    },
					success: function(response){  
					    
                    	if(response.status == 'success') { 

                    		if(append_url=='/preview')
							{
								$.ajax({
						              url: site_path+'nes_empanelment_type/consultant_agency_generate_pdf',
						              type: 'POST',
						              dataType: "text",
						              async:false,
						              data: {  },
						              success: function (response) {
				     							$('#layoutPreview').html(response);
								          }
								    });

								$('#modal-new').modal('show');
							}
                    	 	else{

							 setTimeout(function() {
								swal({
									title: "Success!",
									text: response.message,
									html: true ,
									type: "success"
								}, function() {
									if(append_url == ""){
										window.location = site_path+"nes_empanelment/profile";
									}
								});
							}, 100); 
						  }
						}else if(response.status == 'error'){
							$.each(response.errors, function(k, v) {
								$.each(v, function(key, value) {
								    $('#'+key+' .text-danger').remove();// remove error
									$("#"+k+"").append("<small class='text-danger' style='font-size:13px;'>" + value + "</small>");
									//$("#"+k+"").css("border","1px solid red");
								});
							});
							//$("#alert-message").append('<div class="alert alert-danger alert-dismissable"><button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>'+response.message+'</div>');
							
						}
						else
						{
						    location.reload();
						}
						// scroll to top
							$('html, body').animate({
								scrollTop: $('#content-div').offset().top
							}, 'fast'); 
                	},
					complete: function(){
                       $('#preloader-loader').css("display", "none");
                    }
				});
			/*}else{
			$("#alert-message").append('<div class="alert alert-danger alert-dismissable"><button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>Please enter correct details!</div>');
			// scroll to top
			$('html, body').animate({
				scrollTop: $('#content-div').offset().top
			}, 'fast'); 
		}*/
				
		});
			
	//Case2   
	$("#consultant-individual-form").submit(function (e) {
	    getCSRFToken();
		e.preventDefault();
		$('#consultant-individual-form .text-danger').hide();// remove error
		$("#alert-message .alert").hide(); 
		/*var is_valid = true; 
		var classArr = ["validate"];
		
		is_valid = validate_form_field(classArr,'consultant-individual-form');
		if(is_valid){*/
			$.ajax({
					type: "POST",
					//url: "<?php echo site_url('nes_empanelment_type/save_consultant_individual');?>", 
					url: ""+site_path+"nes_empanelment_type/save_consultant_individual"+append_url,
					data:new FormData(this),
                    processData:false,
                    contentType:false,
                    cache:false,
                    async:false,
					beforeSend: function(){
                       $('#preloader-loader').css("display", "block");
                    },
					success: function(response){
                    	
                    	if(response.status == 'success') { 
                    	    
                    	  //  const el = document.createElement('div')
                        //    el.innerHTML = "Here's a <a href='http://google.com'>link</a>"
                    	    if(append_url=='/preview')
							{
								$.ajax({
						              url: site_path+'nes_empanelment_type/consultant_individual_generate_pdf',
						              type: 'POST',
						              dataType: "text",
						              async:false,
						              data: {  },
						              success: function (response) {
				     							$('#layoutPreview').html(response);
								          }
								    });

								$('#modal-new').modal('show');
							}
                    	 	else{
                    	    
							setTimeout(function() {
								swal({
									title: "Success!",
									text: response.message,
									html: true ,
									type: "success"
								}, function() {
									if(append_url == ""){
										window.location = site_path+"nes_empanelment/profile";
									}
								});
							}, 100);
						  }
						}else if(response.status == 'error'){
							$.each(response.errors, function(key, value) { 
							    $('#'+key+' .text-danger').remove();// remove error
								$("#"+key+"").append("<small class='text-danger' style='font-size:13px;'>" + value + "</small>");
							});
							//$("#alert-message").append('<div class="alert alert-danger alert-dismissable"><button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>'+response.message+'</div>');
							
						}
						else
						{
						    location.reload();
						}
						// scroll to top
							$('html, body').animate({
								scrollTop: $('#content-div').offset().top
							}, 'fast'); 
                	},
					complete: function(){
                       $('#preloader-loader').css("display", "none");
                    }
			});	
		/*}else{
			$("#alert-message").append('<div class="alert alert-danger alert-dismissable"><button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>Please enter correct details!</div>');
			// scroll to top
			$('html, body').animate({
				scrollTop: $('#content-div').offset().top
			}, 'fast'); 
		}*/
	});
	
	//Case3   
	$("#vendor-agency-form").submit(function (e) {
	    getCSRFToken();
		e.preventDefault();
		var row_count = $('#dynamic_financial_details tr').length;
		if(row_count >= 3)
		{
			$('#vendor-agency-form .text-danger').hide();// remove error
			$("#alert-message .alert").hide(); 
			/*var is_valid = true; 
			var classArr = ["validate"];
			
			is_valid = validate_form_field(classArr,'vendor-agency-form'); 
			if(is_valid){*/
				$.ajax({
						type: "POST",
						//url: "<?php echo site_url('nes_empanelment_type/save_vendor_agency');?>", 
						url: ""+site_path+"nes_empanelment_type/save_vendor_agency"+append_url,
						data:new FormData(this),
	                    processData:false,
	                    contentType:false,
	                    cache:false,
	                    async:false,
						beforeSend: function(){
	                       $('#preloader-loader').css("display", "block");
	                    },
						success: function(response){
	                    	
	                    	if(response.status == 'success') { 

	                    	if(append_url=='/preview')
							{
								$.ajax({
						              url: site_path+'nes_empanelment_type/vendor_agency_generate_pdf',
						              type: 'POST',
						              dataType: "text",
						              async:false,
						              data: {  },
						              success: function (response) {
				     							$('#layoutPreview').html(response);
								          }
								    });

								$('#modal-new').modal('show');
							}
                    	 	else{


								setTimeout(function() {
									swal({
										title: "Success!",
										text: response.message,
										html: true ,
										type: "success"
									}, function() {
										if(append_url == ""){
											window.location = site_path+"nes_empanelment/profile";
										}
									});
								}, 100);
							  }
							}else if(response.status == 'error'){
								$.each(response.errors, function(key, value) { 
								    $('#'+key+' .text-danger').remove();// remove error
									$("#"+key+"").append("<small class='text-danger' style='font-size:13px;'>" + value + "</small>");
								});
								//$("#alert-message").append('<div class="alert alert-danger alert-dismissable"><button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>'+response.message+'</div>');
								
							}
							else
							{
							    location.reload();
							}
							// scroll to top
								$('html, body').animate({
									scrollTop: $('#content-div').offset().top
								}, 'fast'); 
	                	},
						complete: function(){
	                       $('#preloader-loader').css("display", "none");
	                    }
				});
		}
		else {
			swal("Warning!", "Please enter Financial Details for at least 3 years", "warning");
		}
		/*}else{
			$("#alert-message").append('<div class="alert alert-danger alert-dismissable"><button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>Please enter correct details!</div>');
			// scroll to top
			$('html, body').animate({
				scrollTop: $('#content-div').offset().top
			}, 'fast'); 
		}*/
	});		
	//Case4 
	 
	$("#vendor-individual-form").submit(function (e) {
	    getCSRFToken();
		e.preventDefault();
		$('#vendor-individual-form .text-danger').hide();// remove error
		$("#alert-message .alert").hide();
		/*var is_valid = true; 
		var classArr = ["validate"];
		
		is_valid = validate_form_field(classArr,'vendor-individual-form');
		if(is_valid){*/
			$.ajax({
					type: "POST",
					//url: "<?php echo site_url('nes_empanelment_type/save_vendor_individual');?>",
					url: ""+site_path+"nes_empanelment_type/save_vendor_individual"+append_url,   
					data:new FormData(this),
                    processData:false,
                    contentType:false,
                    cache:false,
                    async:false,
					beforeSend: function(){
                       $('#preloader-loader').css("display", "block");
                    },
					success: function(response){
                    	 
                    	if(response.status == 'success') {

                    		if(append_url=='/preview')
							{
								$.ajax({
						              url: site_path+'nes_empanelment_type/vendor_individual_generate_pdf',
						              type: 'POST',
						              dataType: "text",
						              async:false,
						              data: {  },
						              success: function (response) {
				     							$('#layoutPreview').html(response);
								          }
								    });

								$('#modal-new').modal('show');
							}
                    	 	else{
							setTimeout(function() {
								swal({
									title: "Success!",
									text: response.message,
									html: true ,
									type: "success"
								}, function() {
									//alert(append_url);
									if(append_url == ""){
										window.location = site_path+"nes_empanelment/profile";
									}
									
								});
							}, 100);
						  }
						}else if(response.status == 'error'){
							$.each(response.errors, function(key, value) {   
							    $('#'+key+' .text-danger').remove();// remove error
								$("#"+key+"").append("<small class='text-danger' style='font-size:13px;'>" + value + "</small>");
							});
							//$("#alert-message").append('<div class="alert alert-danger alert-dismissable"><button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>'+response.message+'</div>');
							
						}
						else
						{
						    location.reload();
						}
						// scroll to top
							$('html, body').animate({
								scrollTop: $('#content-div').offset().top
							}, 'fast'); 
                	},
					complete: function(){
                       $('#preloader-loader').css("display", "none");
                    }
			});	
		/*}else{
			$("#alert-message").append('<div class="alert alert-danger alert-dismissable"><button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>Please enter correct details!</div>');
			// scroll to top
			$('html, body').animate({
				scrollTop: $('#content-div').offset().top
			}, 'fast'); 
		}*/
	});
 
   //Reset form
	/*$(".form_reset").click(function(e) {
		e.preventDefault();
		$("#alert-message .alert").remove();
		var form_id = $(this.form).attr('id');
		 $('#'+form_id)[0].reset();
		$("#alert-message").append('<div class="alert alert-success alert-dismissable"><button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>Success!</div>');
		// scroll to top
		$('html, body').animate({
			scrollTop: $('#content-div').offset().top
		}, 'fast'); 
   });*/
    
    function clearForm(oForm){ 
		var frm_elements = oForm.elements; 
		for(i=0; i<frm_elements.length; i++)
		{
			if(frm_elements[i].name != "name" && frm_elements[i].name != "email" && frm_elements[i].name != "csrf_test_name"){
				if(frm_elements[i].type == 'select-multiple'){				
					$('#sector option:selected').each(function() {
						$(this).prop('selected', false);
						$('#sector').multiselect('refresh');
   	 				});
					 
				}
				frm_elements[i].value = "";
			}
		}
		/*$("#alert-message").append('<div class="alert alert-success alert-dismissable"><button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>Success!</div>');
		// scroll to top
		$('html, body').animate({
			scrollTop: $('#content-div').offset().top
		}, 'fast'); */
		
		//swal("Done!", "Fields reset successfully!", "success");
	}
	
	$( document ).ready(function() {
		$('#sector').multiselect({
			  nonSelectedText: 'Select',
			  enableFiltering: true,
			  enableCaseInsensitiveFiltering: true,
			  buttonWidth:'400px'
			 });
		
		 $('.datepicker').datepicker( { 
		 	autoclose: true,
      		todayHighLight: true,
		 	format: 'dd-mm-yyyy'
		 //}).datepicker('update',new Date());
		});
		 
		 if($("#gst").val() == "no" || $("#gst").val() == ""){ 
			$('#gst_no').val("");
			$('#gst_upload').val("");
			$('#hsn_sac').val("no"); 
			clear_field('clear-hsn');
			
			$("#gst_no").attr('disabled',true);
			$("#gst_upload").attr('disabled',true);
			$('#hsn_sac').attr('disabled',true);			
		}
		
		if($("#msme").val() == "no" || $("#msme").val() == ""){
			$('#msme_no').val("");
			$('#msme_upload').val("");
			
			$("#msme_no").attr('disabled',true);
			$("#msme_upload").attr('disabled',true);
		}
		
		if($("#dipa").val() == "no" || $("#dipa").val() == ""){
			$('#dipa_no').val("");
			$('#dipa_upload').val("");
			
			$("#dipa_no").attr('disabled',true);
			$("#dipa_upload").attr('disabled',true);
		}
		
		if($("#bank_account").val() == "no" || $("#bank_account").val() == ""){
			$('#bank_upload').val("");
			$('#bank_account_no').val("");
			$('#ifsc_code').val("");
			
			$("#bank_upload").attr('disabled',true);
			$("#bank_account_no").attr('disabled',true);
			$("#ifsc_code").attr('disabled',true);
		}
		
		if($("#hsn_sac").val() == "no" || $("#hsn_sac").val() == ""){ 
			clear_field('clear-hsn');			
		}
		
	});
	
	$( "#gst" ).change(function() {
		if($(this).val() == "no" || $(this).val() == ""){ 
			$('#gst_no').val("");
			$('#gst_upload').val("");
			$('#hsn_sac').val("no"); 
			clear_field('clear-hsn');
			
			$("#gst_no").attr('disabled',true);
			$("#gst_upload").attr('disabled',true);
			$('#hsn_sac').attr('disabled',true);
			
		}else if($(this).val() == "yes"){
			$('#hsn_sac').val(""); 
			$("#gst_no").attr('disabled',false);
			$("#gst_upload").attr('disabled',false);
			$('#hsn_sac').attr('disabled',false);
			enable_field('clear-hsn');
		}
	});
	
	$( "#msme" ).change(function() {
		if($(this).val() == "no" || $(this).val() == ""){
			$('#msme_no').val("");
			$('#msme_upload').val("");
			
			$("#msme_no").attr('disabled',true);
			$("#msme_upload").attr('disabled',true);
		}else if($(this).val() == "yes"){
			$("#msme_no").attr('disabled',false);
			$("#msme_upload").attr('disabled',false);
		}
	});
	
	$( "#dipa" ).change(function() {
		if($(this).val() == "no" || $(this).val() == ""){
			$('#dipa_no').val("");
			$('#dipa_upload').val("");
			
			$("#dipa_no").attr('disabled',true);
			$("#dipa_upload").attr('disabled',true);
		}else if($(this).val() == "yes"){ 
			$("#dipa_no").attr('disabled',false);
			$("#dipa_upload").attr('disabled',false);
		}
	});
	
	$( "#bank_account" ).change(function() {
		if($(this).val() == "no" || $(this).val() == ""){
			$('#bank_upload').val("");
			$('#bank_account_no').val("");
			$('#ifsc_code').val("");
			
			$("#bank_upload").attr('disabled',true);
			$("#bank_account_no").attr('disabled',true);
			$("#ifsc_code").attr('disabled',true);
		}else if($(this).val() == "yes"){
			$("#bank_upload").attr('disabled',false);
			$("#bank_account_no").attr('disabled',false);
			$("#ifsc_code").attr('disabled',false);
		}
	});
	
	 
	$( "#hsn_sac" ).change(function() {
		if($(this).val() == "no" || $(this).val() == ""){ 
			clear_field('clear-hsn');			
		}else if($(this).val() == "yes"){ 
			enable_field('clear-hsn');
		}
	});
	
	
	
	
/////////////////////////////////////////////////////////////////////	
	
	
    //   $(document).ready(function(){     
    //   var j=100;  

    //     var k_array = 0;
    //   $('#financial_details_class').click(function(){  
    //       j++; 
          
    //         var element = !!document.getElementById("financial_year"+k_array); 
    //         if (element) 
    //         { 
                
    //             var finacial_detail=$("#financial_year"+k_array).val();
    //             var turn_over=$("#turn_over"+k_array).val();
    //             var net_worth=$("#net_worth"+k_array).val();
    //             var profit=$("#profit"+k_array).val();
    
    //           	if(finacial_detail=='' || turn_over=='' || net_worth==''  || profit=='' || finacial_detail==null || turn_over==null || net_worth==null  || profit==null  )
    //       		{  
    //       			$('#financial_year_error'+k_array).next(".text-danger").html("Please select fianancial details").show();
    //       			$('#turn_over_error'+k_array).next(".text-danger").html("Please enter all fields related to turn over details").show();
    //       			$('#net_worth_error'+k_array).next(".text-danger").html("Please enter net worth details").show();
    //       			$('#profit_error'+k_array).next(".text-danger").html("Please enter profit details").show();
    //       		}
    //       		else
    //       		{
          		  
    //           		k_array++; 
    //           	    //$('#dynamic_financial_details').append('<tr  id="rowFianancial'+j+'" data-id="'+k_array+'" class="tbl-row"><td></td><td><input maxlength="20"  type="text" name="language[]" required id="language_'+k_array+'" class="form-control mytlang" placeholder="Language" /><span class="text-danger" id="language_error" ></span><div class="text-danger"><?php echo form_error('language[]');?></div></td><td><input type="checkbox" name="read[]"  id="read_'+k_array+'" class="read" placeholder="Read"  value="yes"  /><input type="checkbox" name="read_original[]"  id="read_second" checked class="read_original hideData" value="no"><span class="text-danger" id="read_error" ></span><div class="text-danger"><?php echo form_error('read[]');?></div></td><td><input type="checkbox" name="write[]"  id="write_'+k_array+'" class="write" placeholder="Write" value="yes"   /><input type="checkbox" name="write_original[]" checked class="write_original hideData" value="no" ><span class="text-danger" id="write_error" ></span><div class="text-danger"><?php echo form_error('write[]');?></div></td><td> <input type="checkbox" name="speak[]"  id="speak_'+k_array+'" class="speak" placeholder="Speak"  value="yes" /><input type="checkbox" checked name="speak_original[]" class="speak_original hideData" value="no" ><span class="text-danger" id="speak_error" ></span><div class="text-danger"><?php echo form_error('speak[]');?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_financial_remove_class">-</button> </td></tr>');
    //           	     $('#dynamic_financial_details').append('<tr  id="rowFianancial'+j+'" data-id="'+k_array+'" class="tbl-row"><td><select class="form-control requireds  validate" name="financial_year[]" id="financial_year'+k_array+'"><option value="">-- <?php echo lang('nes_select'); ?> --</option><?php foreach($year_list as $year): ?><option value="<?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1?>" ><?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1?></option><?php endforeach; ?></select><span class="text-danger" id="financial_year_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('financial_year[]');?></div></td><td><input class="form-control  validate" type="text" name="turn_over[]" id="turn_over'+k_array+'" placeholder="" value=""><span class="text-danger" id="turn_over_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('turn_over[]');?></div></td><td><input class="form-control  validate" type="text" name="net_worth[]" id="net_worth'+k_array+'" placeholder="" value=""><span class="text-danger" id="net_worth_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('net_worth[]');?></div></td><td><input class="form-control  validate" type="text" name="profit[]" id="profit'+k_array+'" placeholder="" value=""><span class="text-danger" id="profit_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('profit[]');?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_financial_remove_class">-</button></td></tr>');
    
    //           }
         
    //         } 
    //         else 
    //         { 
    //           	k_array++; 
    //             $('#dynamic_financial_details').append('<tr  id="rowFianancial'+j+'" data-id="'+k_array+'" class="tbl-row"><td><select class="form-control requireds  validate" name="financial_year[]" id="financial_year'+k_array+'"><option value="">-- <?php echo lang('nes_select'); ?> --</option><?php foreach($year_list as $year): ?><option value="<?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1?>" ><?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1?></option><?php endforeach; ?></select><span class="text-danger" id="financial_year_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('financial_year[]');?></div></td><td><input class="form-control  validate" type="text" name="turn_over[]" id="turn_over'+k_array+'" placeholder="" value=""><span class="text-danger" id="turn_over_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('turn_over[]');?></div></td><td><input class="form-control  validate" type="text" name="net_worth[]" id="net_worth'+k_array+'" placeholder="" value=""><span class="text-danger" id="net_worth_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('net_worth[]');?></div></td><td><input class="form-control  validate" type="text" name="profit[]" id="profit'+k_array+'" placeholder="" value=""><span class="text-danger" id="profit_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('profit[]');?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_financial_remove_class">-</button></td></tr>');
            
    //         } 
            
        
            
    //  });
     
    //  $(document).on('click', '.btn_financial_remove_class', function(){  
    //      var button_id_lang = $(this).attr("id");
    //     swal({

    //               title: "Are you sure ?",
    //               text: "Do you realy want to remove this record?",
    //               type: "warning",
    //               showCancelButton: true,
    //               confirmButtonColor: "#0aa89e",
    //               confirmButtonText: "Yes",
    //               cancelButtonText: "No",
    //               closeOnConfirm: true,
    //               closeOnCancel: true
    //             },
    //             function(isConfirm)
    //             {
    //                 if(isConfirm==true)
    //                 {
    //                     $('#rowFianancial'+button_id_lang+'').remove();  
    //                     $('#'+button_id_lang+'').remove();  
    //                 }
    //           });
    //      });


    //      /*Alreday existing delete */
    //   $(document).on('click', '.remove_financial_details', function(){  
    //       var button_id = $(this).attr("data-id"); 
    //       swal({

    //               title: "Are you sure ?",
    //               text: "Do you realy want to delete this record?",
    //               type: "warning",
    //               showCancelButton: true,
    //               confirmButtonColor: "#0aa89e",
    //               confirmButtonText: "Yes",
    //               cancelButtonText: "No",
    //               closeOnConfirm: true,
    //               closeOnCancel: true
    //             },
    //             function(isConfirm)
    //             {
    //                 if(isConfirm==true)
    //                 {
    //                         $.ajax({
    //                             url:"<?php echo base_url(); ?>nes_empanelment_type/remove_financials",
    //                             method:"POST",
    //                             data:{button_id:button_id},
    //                             success:function(data)
    //                             {

    //                                 if(data == 'success')
    //                                 {

    //                                     $('.row_lang_'+button_id+'').remove();  
    //                                 }
    //                                 else
    //                                 {
    //                                     swal('Oops,something went wrong,please try again later');
    //                                 }
    //                             }
    //                       });  
    //                 }
    //           });
           
         
    //   });  
  
    // });
    
  
  
  
  
    //   $(document).ready(function(){     
    //   var j=100;  

    //     var k_array = 0;
    //   $('#addmanpower').click(function(){  
    //       j++; 
          
    //         var element = !!document.getElementById("total_manpower"+k_array); 
    //         if (element) 
    //         { 
                
    //             var total_manpower=$("#total_manpower"+k_array).val();
    //             var specialist_manpower=$("#specialist_manpower"+k_array).val();
    //             var presence=$("#presence"+k_array).val();
               
    //           	if(total_manpower=='' || specialist_manpower=='' || presence=='' || total_manpower==null || specialist_manpower==null || presence==null )
    //       		{  
    //       			$('#total_manpower_error'+k_array).next(".text-danger").html("Please enter total manpower details").show();
    //       			$('#specialist_manpower_error'+k_array).next(".text-danger").html("Please enter specialist manpower details").show();
    //       			$('#presence_error'+k_array).next(".text-danger").html("Please enter presence details").show();
          		
    //       		}
    //       		else
    //       		{
          		  
    //           		k_array++; 
    //           	    //$('#dynamic_field_language').append('<tr  id="rowmanpower'+j+'" data-id="'+k_array+'" class="tbl-row"><td><input maxlength="20"  type="text" name="language[]" required id="language_'+k_array+'" class="form-control mytlang" placeholder="Language" /><span class="text-danger" id="language_error" ></span><div class="text-danger"><?php echo form_error('language[]');?></div></td><td><input type="checkbox" name="read[]"  id="read_'+k_array+'" class="read" placeholder="Read"  value="yes"  /><input type="checkbox" name="read_original[]"  id="read_second" checked class="read_original hideData" value="no"><span class="text-danger" id="read_error" ></span><div class="text-danger"><?php echo form_error('read[]');?></div></td><td><input type="checkbox" name="write[]"  id="write_'+k_array+'" class="write" placeholder="Write" value="yes"   /><input type="checkbox" name="write_original[]" checked class="write_original hideData" value="no" ><span class="text-danger" id="write_error" ></span><div class="text-danger"><?php echo form_error('write[]');?></div></td><td> <input type="checkbox" name="speak[]"  id="speak_'+k_array+'" class="speak" placeholder="Speak"  value="yes" /><input type="checkbox" checked name="speak_original[]" class="speak_original hideData" value="no" ><span class="text-danger" id="speak_error" ></span><div class="text-danger"><?php echo form_error('speak[]');?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_financial_remove_class">-</button> </td></tr>');
    //           	    $('#dynamic_field_manpower').append('<tr  id="rowmanpower'+j+'" data-id="'+k_array+'" class="tbl-row"><td><input class="form-control  validate" type="text" name="total_manpower[]" id="total_manpower'+k_array+'" placeholder="" value=""><span class="text-danger" id="total_manpower_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('total_manpower[]');?></div></td><td><input class="form-control  validate" type="text" name="specialist_manpower[]" id="specialist_manpower'+k_array+'" placeholder="" value=""><span class="text-danger" id="specialist_manpower_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('specialist_manpower[]');?></div></td><td><input class="form-control  validate" type="text" name="presence[]" id="presence'+k_array+'" placeholder="" value=""><span class="text-danger" id="presence_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('presence[]');?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_remove_manpower">-</button> </td></tr>');
    //           }
         
    //         } 
    //         else 
    //         { 
    //           	k_array++; 
    //             $('#dynamic_field_manpower').append('<tr  id="rowmanpower'+j+'" data-id="'+k_array+'" class="tbl-row"><td><input class="form-control  validate" type="text" name="total_manpower[]" id="total_manpower'+k_array+'" placeholder="" value=""><span class="text-danger" id="total_manpower_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('total_manpower[]');?></div></td><td><input class="form-control  validate" type="text" name="specialist_manpower[]" id="specialist_manpower'+k_array+'" placeholder="" value=""><span class="text-danger" id="specialist_manpower_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('specialist_manpower[]');?></div></td><td><input class="form-control  validate" type="text" name="presence[]" id="presence'+k_array+'" placeholder="" value=""><span class="text-danger" id="presence_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('presence[]');?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_remove_manpower">-</button> </td></tr>');
    //         } 
            
        
            
    //  });
     
    //  $(document).on('click', '.btn_remove_manpower', function(){  
    //      var button_id_lang = $(this).attr("id");
    //     swal({

    //               title: "Are you sure ?",
    //               text: "Do you realy want to remove this record?",
    //               type: "warning",
    //               showCancelButton: true,
    //               confirmButtonColor: "#0aa89e",
    //               confirmButtonText: "Yes",
    //               cancelButtonText: "No",
    //               closeOnConfirm: true,
    //               closeOnCancel: true
    //             },
    //             function(isConfirm)
    //             {
    //                 if(isConfirm==true)
    //                 {
    //                     $('#rowmanpower'+button_id_lang+'').remove();  
    //                     $('#'+button_id_lang+'').remove();  
    //                 }
    //           });
    //      });


    //      /*Alreday existing delete */
    //   $(document).on('click', '.mnapower_details', function(){  
    //       var button_id = $(this).attr("data-id"); 
    //       swal({

    //               title: "Are you sure ?",
    //               text: "Do you realy want to delete this record?",
    //               type: "warning",
    //               showCancelButton: true,
    //               confirmButtonColor: "#0aa89e",
    //               confirmButtonText: "Yes",
    //               cancelButtonText: "No",
    //               closeOnConfirm: true,
    //               closeOnCancel: true
    //             },
    //             function(isConfirm)
    //             {
    //                 if(isConfirm==true)
    //                 {
    //                         $.ajax({
    //                             url:"<?php echo base_url(); ?>nes_empanelment_type/remove_manpower",
    //                             method:"POST",
    //                             data:{button_id:button_id},
    //                             success:function(data)
    //                             {

    //                                 if(data == 'success')
    //                                 {

    //                                     $('.row_lang_'+button_id+'').remove();  
    //                                 }
    //                                 else
    //                                 {
    //                                     swal('Oops,something went wrong,please try again later');
    //                                 }
    //                             }
    //                       });  
    //                 }
    //           });
           
         
    //   });  
  
    // });
    
  
  
  
    
    //   $(document).ready(function(){     
    //   var j=100;  

    //     var k_array = 0;
    //   $('#addassignment').click(function(){  
    //       j++; 
          
    //         var element = !!document.getElementById("assignment_name"+k_array); 
    //         if (element) 
    //         { 
                
    //             var assignment_name=$("#assignment_name"+k_array).val();
    //             var consultancy_fees=$("#consultancy_fees"+k_array).val();
    //             var survey_sample=$("#survey_sample"+k_array).val();
    //             var assignment_year=$("#assignment_year"+k_array).val();
    //             var survey_location=$("#survey_location"+k_array).val();
               
    //           	if(assignment_name=='' || consultancy_fees=='' || survey_sample=='' || assignment_name==null || consultancy_fees==null || survey_sample==null 
    //           	|| assignment_year==null || assignment_year=='' || survey_location==null || survey_location=='')
    //       		{  
    //       			$('#assignment_name_error'+k_array).next(".text-danger").html("Please enter assignment name details").show();
    //       			$('#consultancy_fees_error'+k_array).next(".text-danger").html("Please enter consultancy fees details").show();
    //       			$('#survey_sample_error'+k_array).next(".text-danger").html("Please enter survey sample details").show();
    //       			$('#assignment_year_error'+k_array).next(".text-danger").html("Please enter start end date details").show();
    //       			$('#survey_location_error'+k_array).next(".text-danger").html("Please enter survey location details").show();
          		
    //       		}
    //       		else
    //       		{
          		  
    //           		k_array++; 
    //           	   $('#dynamic_field_assignment').append('<tr  id="rowassignment'+j+'" data-id="'+k_array+'" class="tbl-row"><td><input class="form-control  validate" type="text" name="assignment_name[]" id="assignment_name'+k_array+'" placeholder="" value=""><span class="text-danger" id="assignment_name_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('assignment_name[]');?></div></td><td><input class="form-control  validate" type="text" name="consultancy_fees[]" id="consultancy_fees'+k_array+'" placeholder="" value=""><span class="text-danger" id="consultancy_fees_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('consultancy_fees[]');?></div></td><td><input class="form-control  validate" type="text" name="survey_sample[]" id="survey_sample'+k_array+'" placeholder="" value=""><span class="text-danger" id="presence_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('survey_sample[]');?></div></td><td><input class="form-control  validate" type="text" name="assignment_year[]" id="assignment_year'+k_array+'" placeholder="" value=""><span class="text-danger" id="assignment_year_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('assignment_year[]');?></div></td><td><input class="form-control  validate" type="text" name="survey_location[]" id="survey_location'+k_array+'" placeholder="" value=""><span class="text-danger" id="survey_location_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('survey_location[]');?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_remove_assignment">-</button> </td></tr>');
          		    
    //       		}
         
    //         } 
    //         else 
    //         { 
    //           	k_array++; 
    //             $('#dynamic_field_assignment').append('<tr  id="rowassignment'+j+'" data-id="'+k_array+'" class="tbl-row"><td><input class="form-control  validate" type="text" name="assignment_name[]" id="assignment_name'+k_array+'" placeholder="" value=""><span class="text-danger" id="assignment_name_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('assignment_name[]');?></div></td><td><input class="form-control  validate" type="text" name="consultancy_fees[]" id="consultancy_fees'+k_array+'" placeholder="" value=""><span class="text-danger" id="consultancy_fees_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('consultancy_fees[]');?></div></td><td><input class="form-control  validate" type="text" name="survey_sample[]" id="survey_sample'+k_array+'" placeholder="" value=""><span class="text-danger" id="presence_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('survey_sample[]');?></div></td><td><input class="form-control  validate" type="text" name="assignment_year[]" id="assignment_year'+k_array+'" placeholder="" value=""><span class="text-danger" id="assignment_year_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('assignment_year[]');?></div></td><td><input class="form-control  validate" type="text" name="survey_location[]" id="survey_location'+k_array+'" placeholder="" value=""><span class="text-danger" id="survey_location_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('survey_location[]');?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_remove_assignment">-</button> </td></tr>');
          		    
    //         } 
            
        
            
    //  });
     
    //  $(document).on('click', '.btn_remove_assignment', function(){  
    //      var button_id_lang = $(this).attr("id");
    //     swal({

    //               title: "Are you sure ?",
    //               text: "Do you realy want to remove this record?",
    //               type: "warning",
    //               showCancelButton: true,
    //               confirmButtonColor: "#0aa89e",
    //               confirmButtonText: "Yes",
    //               cancelButtonText: "No",
    //               closeOnConfirm: true,
    //               closeOnCancel: true
    //             },
    //             function(isConfirm)
    //             {
    //                 if(isConfirm==true)
    //                 {
    //                     $('#rowassignment'+button_id_lang+'').remove();  
    //                     $('#'+button_id_lang+'').remove();  
    //                 }
    //           });
    //      });


    //      /*Alreday existing delete */
    //   $(document).on('click', '.assignment_details', function(){  
    //       var button_id = $(this).attr("data-id"); 
    //       swal({

    //               title: "Are you sure ?",
    //               text: "Do you realy want to delete this record?",
    //               type: "warning",
    //               showCancelButton: true,
    //               confirmButtonColor: "#0aa89e",
    //               confirmButtonText: "Yes",
    //               cancelButtonText: "No",
    //               closeOnConfirm: true,
    //               closeOnCancel: true
    //             },
    //             function(isConfirm)
    //             {
    //                 if(isConfirm==true)
    //                 {
    //                         $.ajax({
    //                             url:"<?php echo base_url(); ?>nes_empanelment_type/remove_name_of_assignment",
    //                             method:"POST",
    //                             data:{button_id:button_id},
    //                             success:function(data)
    //                             {

    //                                 if(data == 'success')
    //                                 {

    //                                     $('.row_lang_'+button_id+'').remove();  
    //                                 }
    //                                 else
    //                                 {
    //                                     swal('Oops,something went wrong,please try again later');
    //                                 }
    //                             }
    //                       });  
    //                 }
    //           });
           
         
    //   });  
  
  
    // });
    
    
    
    
    //  $(document).ready(function(){
    //     $('input[type="checkbox"]').click(function(){
    //         if($(this).prop("checked") == true){
    //             var address=$("#address").val();
    //             $("#corraddress").val(address);
                
    //              var state=$("#state").val();
    //             $("#corr_state").val(state);
                
    //              var pincode=$("#pincode").val();
    //             $("#corr_pincode").val(pincode);
                
    //         }
    //         else if($(this).prop("checked") == false){
                
    //             $("#corraddress").val('');
    //             $("#corr_state").val('');
    //             $("#corr_pincode").val('');
    //         }
    //     });
    // });
    
  
  
	
	
	
	
	
	