
      /*$(document).ready(function(){     
      var j=100;  

        var k_array = 0;
      $('#financial_details_class').click(function(){  
           j++; 
          
            var element = !!document.getElementById("financial_year"+k_array); 
            if (element) 
            { 
                
                var finacial_detail=$("#financial_year"+k_array).val();
                var turn_over=$("#turn_over"+k_array).val();
                var net_worth=$("#net_worth"+k_array).val();
                var profit=$("#profit"+k_array).val();
    
              	if(finacial_detail=='' || turn_over=='' || net_worth==''  || profit=='' || finacial_detail==null || turn_over==null || net_worth==null  || profit==null  )
          		{  
          			$('#financial_year_error'+k_array).next(".text-danger").html("Please select fianancial details").show();
          			$('#turn_over_error'+k_array).next(".text-danger").html("Please enter all fields related to turn over details").show();
          			$('#net_worth_error'+k_array).next(".text-danger").html("Please enter net worth details").show();
          			$('#profit_error'+k_array).next(".text-danger").html("Please enter profit details").show();
          		}
          		else
          		{
          		  
              		k_array++; 
              	    //$('#dynamic_financial_details').append('<tr  id="rowFianancial'+j+'" data-id="'+k_array+'" class="tbl-row"><td></td><td><input maxlength="20"  type="text" name="language[]" required id="language_'+k_array+'" class="form-control mytlang" placeholder="Language" /><span class="text-danger" id="language_error" ></span><div class="text-danger"><?php echo form_error('language[]');?></div></td><td><input type="checkbox" name="read[]"  id="read_'+k_array+'" class="read" placeholder="Read"  value="yes"  /><input type="checkbox" name="read_original[]"  id="read_second" checked class="read_original hideData" value="no"><span class="text-danger" id="read_error" ></span><div class="text-danger"><?php echo form_error('read[]');?></div></td><td><input type="checkbox" name="write[]"  id="write_'+k_array+'" class="write" placeholder="Write" value="yes"   /><input type="checkbox" name="write_original[]" checked class="write_original hideData" value="no" ><span class="text-danger" id="write_error" ></span><div class="text-danger"><?php echo form_error('write[]');?></div></td><td> <input type="checkbox" name="speak[]"  id="speak_'+k_array+'" class="speak" placeholder="Speak"  value="yes" /><input type="checkbox" checked name="speak_original[]" class="speak_original hideData" value="no" ><span class="text-danger" id="speak_error" ></span><div class="text-danger"><?php echo form_error('speak[]');?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_financial_remove_class">-</button> </td></tr>');
              	     //$('#dynamic_financial_details').append('<tr  id="rowFianancial'+j+'" data-id="'+k_array+'" class="tbl-row"><td><select class="form-control requireds  validate" name="financial_year[]" id="financial_year'+k_array+'"><option value="">-- <?php echo lang('nes_select'); ?> --</option><?php foreach($year_list as $year): ?><option value="<?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1;?>" ><?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1;?></option><?php endforeach; ?></select><span class="text-danger" id="financial_year_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('financial_year[]');?></div></td><td><input class="form-control  validate" type="text" name="turn_over[]" id="turn_over'+k_array+'" placeholder="" value=""><span class="text-danger" id="turn_over_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('turn_over[]');?></div></td><td><input class="form-control  validate" type="text" name="net_worth[]" id="net_worth'+k_array+'" placeholder="" value=""><span class="text-danger" id="net_worth_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('net_worth[]');?></div></td><td><input class="form-control  validate" type="text" name="profit[]" id="profit'+k_array+'" placeholder="" value=""><span class="text-danger" id="profit_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('profit[]');?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_financial_remove_class">-</button></td></tr>');
              	     $('#dynamic_financial_details').append('<tr id="rowFianancial'+j+'" data-id="'+k_array+'" class="tbl-row"><td><select class="form-control requireds  validate" name="financial_year[]" id="financial_year'+k_array+'"><option value="">-- <?php echo lang("nes_select"); ?> --</option><?php foreach($year_list as $year): ?><option value="<?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1;?>" ><?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1;?></option><?php endforeach; ?></select><span class="text-danger" id="financial_year_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("financial_year[]");?></div></td><td><input class="form-control  validate" type="text" name="turn_over[]" id="turn_over'+k_array+'" placeholder="" value=""><span class="text-danger" id="turn_over_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("turn_over[]");?></div></td><td><input class="form-control  validate" type="text" name="net_worth[]" id="net_worth'+k_array+'" placeholder="" value=""><span class="text-danger" id="net_worth_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("net_worth[]");?></div></td><td><input class="form-control  validate" type="text" name="profit[]" id="profit'+k_array+'" placeholder="" value=""><span class="text-danger" id="profit_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("profit[]");?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_financial_remove_class">-</button></td></tr>');
              	     
    
               }
         
            } 
            else 
            { 
               	k_array++; 
                //$('#dynamic_financial_details').append('<tr  id="rowFianancial'+j+'" data-id="'+k_array+'" class="tbl-row"><td><select class="form-control requireds  validate" name="financial_year[]" id="financial_year'+k_array+'"><option value="">-- <?php echo lang('nes_select'); ?> --</option><?php foreach($year_list as $year): ?><option value="<?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1;?>" ><?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1;?></option><?php endforeach; ?></select><span class="text-danger" id="financial_year_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('financial_year[]');?></div></td><td><input class="form-control  validate" type="text" name="turn_over[]" id="turn_over'+k_array+'" placeholder="" value=""><span class="text-danger" id="turn_over_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('turn_over[]');?></div></td><td><input class="form-control  validate" type="text" name="net_worth[]" id="net_worth'+k_array+'" placeholder="" value=""><span class="text-danger" id="net_worth_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('net_worth[]');?></div></td><td><input class="form-control  validate" type="text" name="profit[]" id="profit'+k_array+'" placeholder="" value=""><span class="text-danger" id="profit_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error('profit[]');?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_financial_remove_class">-</button></td></tr>');
        	     $('#dynamic_financial_details').append('<tr id="rowFianancial'+j+'" data-id="'+k_array+'" class="tbl-row"><td><select class="form-control requireds  validate" name="financial_year[]" id="financial_year'+k_array+'"><option value="">-- <?php echo lang("nes_select"); ?> --</option><?php foreach($year_list as $year): ?><option value="<?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1;?>" ><?php echo $year; ?>-<?php $eq=$year-2000; echo $eq+1;?></option><?php endforeach; ?></select><span class="text-danger" id="financial_year_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("financial_year[]");?></div></td><td><input class="form-control  validate" type="text" name="turn_over[]" id="turn_over'+k_array+'" placeholder="" value=""><span class="text-danger" id="turn_over_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("turn_over[]");?></div></td><td><input class="form-control  validate" type="text" name="net_worth[]" id="net_worth'+k_array+'" placeholder="" value=""><span class="text-danger" id="net_worth_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("net_worth[]");?></div></td><td><input class="form-control  validate" type="text" name="profit[]" id="profit'+k_array+'" placeholder="" value=""><span class="text-danger" id="profit_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("profit[]");?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_financial_remove_class">-</button></td></tr>');
              	     
            
            } 
            
        
            
     });
     
     $(document).on('click', '.btn_financial_remove_class', function(){  
         var button_id_lang = $(this).attr("id");
        swal({

                  title: "Are you sure ?",
                  text: "Do you realy want to remove this record?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonColor: "#0aa89e",
                  confirmButtonText: "Yes",
                  cancelButtonText: "No",
                  closeOnConfirm: true,
                  closeOnCancel: true
                },
                function(isConfirm)
                {
                    if(isConfirm==true)
                    {
                        $('#rowFianancial'+button_id_lang+'').remove();  
                        $('#'+button_id_lang+'').remove();  
                    }
               });
         });


         //Alreday existing delete 
      $(document).on('click', '.remove_financial_details', function(){  
          var button_id = $(this).attr("data-id"); 
          swal({

                  title: "Are you sure ?",
                  text: "Do you realy want to delete this record?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonColor: "#0aa89e",
                  confirmButtonText: "Yes",
                  cancelButtonText: "No",
                  closeOnConfirm: true,
                  closeOnCancel: true
                },
                function(isConfirm)
                {
                    if(isConfirm==true)
                    {
                        
                            var base_url = $('#base').val();
                            var url=base_url+'nes_empanelment_type/remove_financials';
                            $.ajax({
                                url:url,
                                method:"POST",
                                data:{button_id:button_id},
                                success:function(data)
                                {

                                    if(data == 'success')
                                    {

                                        $('.row_lang_'+button_id+'').remove();  
                                    }
                                    else
                                    {
                                        swal('Oops,something went wrong,please try again later');
                                    }
                                }
                           });  
                    }
               });
           
         
      });  
  
    });*/
    
  
  
  
  
      $(document).ready(function(){     
      var j=100;  

        var k_array = 0;
      $('#addmanpower').click(function(){  
           j++; 
          
            var element = !!document.getElementById("total_manpower"+k_array); 
            if (element) 
            { 
                
                var total_manpower=$("#total_manpower"+k_array).val();
                var specialist_manpower=$("#specialist_manpower"+k_array).val();
                var presence=$("#presence"+k_array).val();
               
              	if(total_manpower=='' || specialist_manpower=='' || presence=='' || total_manpower==null || specialist_manpower==null || presence==null )
          		{  
          			$('#total_manpower_error'+k_array).next(".text-danger").html("Please enter total manpower details").show();
          			$('#specialist_manpower_error'+k_array).next(".text-danger").html("Please enter specialist manpower details").show();
          			$('#presence_error'+k_array).next(".text-danger").html("Please enter presence details").show();
          		
          		}
          		else
          		{
          		  
              		k_array++; 
              	    //$('#dynamic_field_language').append('<tr  id="rowmanpower'+j+'" data-id="'+k_array+'" class="tbl-row"><td><input maxlength="20"  type="text" name="language[]" required id="language_'+k_array+'" class="form-control mytlang" placeholder="Language" /><span class="text-danger" id="language_error" ></span><div class="text-danger"><?php echo form_error('language[]');?></div></td><td><input type="checkbox" name="read[]"  id="read_'+k_array+'" class="read" placeholder="Read"  value="yes"  /><input type="checkbox" name="read_original[]"  id="read_second" checked class="read_original hideData" value="no"><span class="text-danger" id="read_error" ></span><div class="text-danger"><?php echo form_error('read[]');?></div></td><td><input type="checkbox" name="write[]"  id="write_'+k_array+'" class="write" placeholder="Write" value="yes"   /><input type="checkbox" name="write_original[]" checked class="write_original hideData" value="no" ><span class="text-danger" id="write_error" ></span><div class="text-danger"><?php echo form_error('write[]');?></div></td><td> <input type="checkbox" name="speak[]"  id="speak_'+k_array+'" class="speak" placeholder="Speak"  value="yes" /><input type="checkbox" checked name="speak_original[]" class="speak_original hideData" value="no" ><span class="text-danger" id="speak_error" ></span><div class="text-danger"><?php echo form_error('speak[]');?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_financial_remove_class">-</button> </td></tr>');
              	    $('#dynamic_field_manpower').append('<tr id="rowmanpower'+j+'" data-id="'+k_array+'" class="tbl-row"><td><input class="form-control  validate" type="text" name="total_manpower[]" id="total_manpower'+k_array+'" placeholder="" value=""><span class="text-danger" id="total_manpower_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("total_manpower[]");?></div></td><td><input class="form-control  validate" type="text" name="specialist_manpower[]" id="specialist_manpower'+k_array+'" placeholder="" value=""><span class="text-danger" id="specialist_manpower_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("specialist_manpower[]");?></div></td><td><input class="form-control  validate" type="text" name="presence[]" id="presence'+k_array+'" placeholder="" value=""><span class="text-danger" id="presence_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("presence[]");?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_remove_manpower">-</button> </td></tr>');
               }
         
            } 
            else 
            { 
               	k_array++; 
                $('#dynamic_field_manpower').append('<tr  id="rowmanpower'+j+'" data-id="'+k_array+'" class="tbl-row"><td><input class="form-control  validate" type="text" name="total_manpower[]" id="total_manpower'+k_array+'" placeholder="" value=""><span class="text-danger" id="total_manpower_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("total_manpower[]");?></div></td><td><input class="form-control  validate" type="text" name="specialist_manpower[]" id="specialist_manpower'+k_array+'" placeholder="" value=""><span class="text-danger" id="specialist_manpower_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("specialist_manpower[]");?></div></td><td><input class="form-control  validate" type="text" name="presence[]" id="presence'+k_array+'" placeholder="" value=""><span class="text-danger" id="presence_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("presence[]");?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_remove_manpower">-</button> </td></tr>');
            } 
            
        
            
     });
     
     $(document).on('click', '.btn_remove_manpower', function(){  
         var button_id_lang = $(this).attr("id");
        swal({

                  title: "Are you sure ?",
                  text: "Do you realy want to remove this record?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonColor: "#0aa89e",
                  confirmButtonText: "Yes",
                  cancelButtonText: "No",
                  closeOnConfirm: true,
                  closeOnCancel: true
                },
                function(isConfirm)
                {
                    if(isConfirm==true)
                    {
                        $('#rowmanpower'+button_id_lang+'').remove();  
                        $('#'+button_id_lang+'').remove();  
                    }
               });
         });


         /*Alreday existing delete */
      $(document).on('click', '.mnapower_details', function(){  
          var button_id = $(this).attr("data-id"); 
          swal({

                  title: "Are you sure ?",
                  text: "Do you realy want to delete this record?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonColor: "#0aa89e",
                  confirmButtonText: "Yes",
                  cancelButtonText: "No",
                  closeOnConfirm: true,
                  closeOnCancel: true
                },
                function(isConfirm)
                {
                    if(isConfirm==true)
                    {
                            var base_url = $('#base').val();
                            var url=base_url+'nes_empanelment_type/remove_manpower';
                            $.ajax({
                                url:url,
                                method:"POST",
                                data:{button_id:button_id},
                                success:function(data)
                                {

                                    if(data == 'success')
                                    {

                                        $('.row_lang_'+button_id+'').remove();  
                                    }
                                    else
                                    {
                                        swal('Oops,something went wrong,please try again later');
                                    }
                                }
                           });  
                    }
               });
           
         
      });  
  
    });
    
  
  
  
    
      $(document).ready(function(){     
      var j=100;  

        var k_array = 0;
      $('#addassignment').click(function(){  
           j++; 
          
            var element = !!document.getElementById("assignment_name"+k_array); 
            if (element) 
            { 
                
                var assignment_name=$("#assignment_name"+k_array).val();
                var consultancy_fees=$("#consultancy_fees"+k_array).val();
                var survey_sample=$("#survey_sample"+k_array).val();
                var assignment_year=$("#assignment_year"+k_array).val();
                var survey_location=$("#survey_location"+k_array).val();
                //var empanelled=$("#empanelled"+k_array).val();
               
              	if(assignment_name=='' || consultancy_fees=='' || survey_sample=='' || assignment_name==null || consultancy_fees==null || survey_sample==null 
              	|| assignment_year==null || assignment_year=='' || survey_location==null || survey_location=='' )
          		{  
          			$('#assignment_name_error'+k_array).next(".text-danger").html("Please enter assignment name details").show();
          			$('#consultancy_fees_error'+k_array).next(".text-danger").html("Please enter consultancy fees details").show();
          			$('#survey_sample_error'+k_array).next(".text-danger").html("Please enter survey sample details").show();
          			$('#assignment_year_error'+k_array).next(".text-danger").html("Please enter start end date details").show();
          			$('#survey_location_error'+k_array).next(".text-danger").html("Please enter survey location details").show();
          			//$('#empanelled_error'+k_array).next(".text-danger").html("Please select empanelled").show();
          		
          		}
          		else
          		{
          		  
              		k_array++; 
              	   $('#dynamic_field_assignment').append('<tr  id="rowassignment'+j+'" data-id="'+k_array+'" class="tbl-row"><td><input class="form-control  validate" type="text" name="assignment_name[]" id="assignment_name'+k_array+'" placeholder="" value=""><span class="text-danger" id="assignment_name_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("assignment_name[]");?></div></td><td><input class="form-control  validate" type="text" onkeypress="return isNumberKey(event)" name="consultancy_fees[]" id="consultancy_fees'+k_array+'" placeholder="" value=""><span class="text-danger" id="consultancy_fees_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("consultancy_fees[]");?></div></td><td><input class="form-control  validate" type="text" name="survey_sample[]" id="survey_sample'+k_array+'" placeholder="" value=""><span class="text-danger" id="presence_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("survey_sample[]");?></div></td><td><input class="form-control  validate" type="text" name="assignment_year[]" id="assignment_year'+k_array+'" placeholder="" value=""><span class="text-danger" id="assignment_year_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("assignment_year[]");?></div></td><td><input class="form-control  validate" type="text" name="survey_location[]" id="survey_location'+k_array+'" placeholder="" value=""><span class="text-danger" id="survey_location_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("survey_location[]");?></div></td><td style="display:none"><select name="empanelled[]" id="empanelled'+k_array+'" class="form-control validate requireds" onchange="empanelled_fun(this.value,'+k_array+');"><option value="">-- Select --</option><option value="yes" >Yes</option>  <option value="no" selected>No</option>  </select><div class="text-danger"></div><span class="text-danger" id="empanelled_error'+k_array+'" ></span><textarea class="form-control validate " type="text" disabled name="empanelled_desc[]" id="empanelled_desc'+k_array+'" placeholder="Description" ></textarea><span class="text-danger" id="empanelled_desc_error'+k_array+'" ></span><div class="text-danger"></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_remove_assignment">-</button> </td></tr>');
          		    
          		}
         
            } 
            else 
            { 
               	k_array++; 
                   $('#dynamic_field_assignment').append('<tr  id="rowassignment'+j+'" data-id="'+k_array+'" class="tbl-row"><td><input class="form-control  validate" type="text" name="assignment_name[]" id="assignment_name'+k_array+'" placeholder="" value=""><span class="text-danger" id="assignment_name_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("assignment_name[]");?></div></td><td><input class="form-control  validate" type="text" onkeypress="return isNumberKey(event)" name="consultancy_fees[]" id="consultancy_fees'+k_array+'" placeholder="" value=""><span class="text-danger" id="consultancy_fees_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("consultancy_fees[]");?></div></td><td><input class="form-control  validate" type="text" name="survey_sample[]" id="survey_sample'+k_array+'" placeholder="" value=""><span class="text-danger" id="presence_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("survey_sample[]");?></div></td><td><input class="form-control  validate" type="text" name="assignment_year[]" id="assignment_year'+k_array+'" placeholder="" value=""><span class="text-danger" id="assignment_year_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("assignment_year[]");?></div></td><td><input class="form-control  validate" type="text" name="survey_location[]" id="survey_location'+k_array+'" placeholder="" value=""><span class="text-danger" id="survey_location_error'+k_array+'" ></span><div class="text-danger"><?php echo form_error("survey_location[]");?></div></td><td style="display:none"><select name="empanelled[]" id="empanelled'+k_array+'" class="form-control validate requireds" onchange="empanelled_fun(this.value,'+k_array+');"><option value="">-- Select --</option><option value="yes" >Yes</option>  <option value="no" selected>No</option>  </select><div class="text-danger"></div><span class="text-danger" id="empanelled_error'+k_array+'" ></span><textarea class="form-control validate " type="text" disabled name="empanelled_desc[]" id="empanelled_desc'+k_array+'" placeholder="Description" ></textarea><span class="text-danger" id="empanelled_desc_error'+k_array+'" ></span><div class="text-danger"></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_remove_assignment">-</button> </td></tr>');
          		    
            } 
            
        
            
     });
     
     $(document).on('click', '.btn_remove_assignment', function(){  
         var button_id_lang = $(this).attr("id");
        swal({

                  title: "Are you sure ?",
                  text: "Do you realy want to remove this record?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonColor: "#0aa89e",
                  confirmButtonText: "Yes",
                  cancelButtonText: "No",
                  closeOnConfirm: true,
                  closeOnCancel: true
                },
                function(isConfirm)
                {
                    if(isConfirm==true)
                    {
                        $('#rowassignment'+button_id_lang+'').remove();  
                        $('#'+button_id_lang+'').remove();  
                    }
               });
         });


         /*Alreday existing delete */
      $(document).on('click', '.assignment_details', function(){  
          var button_id = $(this).attr("data-id"); 
          swal({

                  title: "Are you sure ?",
                  text: "Do you realy want to delete this record?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonColor: "#0aa89e",
                  confirmButtonText: "Yes",
                  cancelButtonText: "No",
                  closeOnConfirm: true,
                  closeOnCancel: true
                },
                function(isConfirm)
                {
                    if(isConfirm==true)
                    {
                            var base_url = $('#base').val();
                            var url=base_url+'nes_empanelment_type/remove_name_of_assignment';
                            $.ajax({
                                url:url,
                                method:"POST",
                                data:{button_id:button_id},
                                success:function(data)
                                {

                                    if(data == 'success')
                                    {

                                        $('.row_lang_'+button_id+'').remove();  
                                    }
                                    else
                                    {
                                        swal('Oops,something went wrong,please try again later');
                                    }
                                }
                           });  
                    }
               });
           
         
      });  
  
  
    });
    
    
    
    
     $(document).ready(function(){
        $('input[type="checkbox"]').click(function(){
            if($(this).prop("checked") == true){
                var address=$("#address").val();
                $("#corraddress").val(address);
                
                 var state=$("#state").val();
                $("#corr_state").val(state);
                
                 var pincode=$("#pincode").val();
                $("#corr_pincode").val(pincode);
                
            }
            else if($(this).prop("checked") == false){
                
                $("#corraddress").val('');
                $("#corr_state").val('');
                $("#corr_pincode").val('');
            }
        });
    });
    
    
    // active/inactive tabs
//     $( document ).ready(function() {


//               $('#step1').show();
//               //$(".step1").removeClass("active");
//               $('#financial-details').hide();
//               $(".step2").removeClass("active");
//               $('#manpower-details').hide();
//               $(".step3").removeClass("active");
              
       
//     $('.nxtsp').click(function(){
//         var tab = $(this).attr('data-cur-tab');
 
//         if(tab == 'tab2')
//         {
//               $('#general-details').hide();
//               $(".step1").removeClass("active");
//               $('#financial-details').show();
//               $(".step2").addClass("active");
//               $('#manpower-details').hide();
//               $(".step3").removeClass("active");
//         }
        
//         if(tab == 'tab3')
//         {
//               $('#general-details').hide();
//               $(".step1").removeClass("active");
//               $('#financial-details').hide();
//               $(".step2").removeClass("active");
//               $('#manpower-details').show();
//               $(".step3").addClass("active");
//         }
//     });
// });
/////////////////////////////////


// Below scripts are for Consultant Individual

$(document).ready(function()
{

    
$('select[name=have_membership]').change(function() {
    if (this.value == 'yes') 
    {
    
        $("#mem_det_div").show();
    } 
    else
    {
        $("#mem_det_div").hide();
    }
});

$('select[name=have_past_exp_consultancy]').change(function() {
    if (this.value == 'yes') 
    {
    
        $("#pastexp_in_consultancy_div").show();
    } 
    else
    {
        $("#pastexp_in_consultancy_div").hide();
    }
});

//$('input[type=radio][name=have_past_exp_research]').change(function() {
$('select[name=have_past_exp_research]').change(function() {
    if (this.value == 'yes') 
    {
    
        $("#past_research_exp_detail_div").show();
    } 
    else
    {
        $("#past_research_exp_detail_div").hide();
    }
});
  


});


<!--Add Language and Experience-->


    $(document).ready(function(){  
        $(".step1").addClass("active");
      var i=1;  
   
      $('.addeducationaldetails').click(function(){  
          i++;
          
          $('#dynamic_field').append('<tr  id="row'+i+'"><td><select name="coursedetails[]" id="coursedetails" class="form-control coursedetails" required=""><option value="Under Graduation">Under Graduation</option><option value="Graduation">Graduation</option><option value="Post Grdauation">Post Grdauation</option><option value="Professional">Professional</option><option value="PHD">PHD</option><option value="Diploma">Diploma</option></select><span class="text-danger" id="coursedetails_error" ></span><div class="text-danger"><?php echo form_error("coursedetails[]");?></div></td><td><input   type="text" name="passingyear[]" required id="passingyear" class="form-control monthAndYear" autocomplete="off" placeholder="Passing Year (Year Only)" maxlength="4"><span class="text-danger" id="passingyear_error" ></span><div class="text-danger"><?php echo form_error("passingyear[]");?></div></td><td><input maxlength="100" type="text" name="university_or_institute[]" required id="university_or_institute" class="form-control university_or_institute" placeholder="University/Institute"  ><span class="text-danger" id="university_or_institute_error" ></span><div class="text-danger"><?php echo form_error("university_or_institute[]");?></div></td><td><input  maxlength="100" type="text"  name="duration[]" required id="duration" class="form-control duration" placeholder="Duration"><span class="text-danger" id="duration_error" ></span><div class="text-danger"><?php echo form_error("duration[]");?></div></td><td> <input maxlength="20" type="text" name="percentage_or_grade[]" required id="percentage_or_grade" class="form-control" placeholder="Percentage/Grade" ><span class="text-danger" id="percentage_or_grade_error" maxlength="2" ></span><div class="text-danger"><?php echo form_error("percentage_or_grade[]");?></div></td> <td><input type="file" name="educ_document[]" id="educ_document " required class="form-control checkSize100KB uploadDoc" placeholder="Other" /><div class="text-danger"><?php echo form_error("educ_document");?></div></td></td><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">-</button></td></tr>');            
                                            
     
          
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
     
     $(document).on('click', '.btn_remove', function(){  
          var button_id = $(this).attr("id"); 
          swal({

                  title: "Are you sure ?",
                  text: "Do you realy want to delete this record?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonColor: "#0aa89e",
                  confirmButtonText: "Yes",
                  cancelButtonText: "No",
                  closeOnConfirm: true,
                  closeOnCancel: true
                },
                function(isConfirm)
                {
                    if(isConfirm==true)
                    {
                        $('#row'+button_id+'').remove();  
                        $('#'+button_id+'').remove();  
                    }
               });
           
         
      });


      /*Alreday existing delete */
      $(document).on('click', '.educ_details', function(){  
          var button_id = $(this).attr("data-id"); 
          swal({

                  title: "Are you sure ?",
                  text: "Do you realy want to delete this record?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonColor: "#0aa89e",
                  confirmButtonText: "Yes",
                  cancelButtonText: "No",
                  closeOnConfirm: true,
                  closeOnCancel: true
                },
                function(isConfirm)
                {
                    if(isConfirm==true)
                    {
                            var base_url = $('#base').val();
                            var url=base_url+'nes_empanelment_type/remove_educ';
                            $.ajax({
                                url:url,
                                method:"POST",
                                data:{button_id:button_id},
                                success:function(data)
                                {

                                    if(data == 'success')
                                    {

                                        $('.row_educ_'+button_id+'').remove();  
                                    }
                                    else
                                    {
                                        swal('Oops,something went wrong,please try again later');
                                    }
                                }
                           });  
                    }
               });
           
         
      });  
      
      /*Alreday existing delete */  
  
    });  
    
    
    
    
    
    $(document).ready(function(){     
      var j=100;  
      var k_array = 0;
      $('.addlanguage').click(function()
      {  
        j++; 
      	if($("#read_"+k_array).is(":checked") == false && $("#write_"+k_array).is(":checked")== false && $("#speak_"+k_array).is(":checked") == false  && $("#read_"+k_array).length ==1  )
  		{  
  			$('#language_'+k_array).next(".text-danger").html("please select language option").show();
  		}
  		else
  		{
      		k_array++; 
          	$('#dynamic_field_language').append('<tr  id="rowlang'+j+'" data-id="'+k_array+'" class="tbl-row"><td><input maxlength="20"  type="text" name="language[]" required id="language_'+k_array+'" class="form-control mytlang" placeholder="Language" /><span class="text-danger" id="language_error" ></span><div class="text-danger"><?php echo form_error("language[]");?></div></td><td><input type="checkbox" name="read[]"  id="read_'+k_array+'" class="read" placeholder="Read"  value="yes"  /><input type="checkbox" name="read_original[]"  id="read_second" checked class="read_original hideData" value="no" hidden><span class="text-danger" id="read_error" ></span><div class="text-danger"><?php echo form_error("read[]");?></div></td><td><input type="checkbox" name="write[]"  id="write_'+k_array+'" class="write" placeholder="Write" value="yes"   /><input type="checkbox" name="write_original[]" checked class="write_original hideData" value="no" hidden ><span class="text-danger" id="write_error" ></span><div class="text-danger"><?php echo form_error("write[]");?></div></td><td> <input type="checkbox" name="speak[]"  id="speak_'+k_array+'" class="speak" placeholder="Speak"  value="yes" /><input type="checkbox" checked name="speak_original[]" class="speak_original hideData" value="no" hidden><span class="text-danger" id="speak_error" ></span><div class="text-danger"><?php echo form_error("speak[]");?></div></td><td><button type="button" name="remove" id="'+j+'" class="btn btn-danger btn_remove_language">-</button> </td></tr>');
        }

     });
     
     $(document).on('click', '.btn_remove_language', function(){  
         var button_id_lang = $(this).attr("id");
        swal({

                  title: "Are you sure ?",
                  text: "Do you realy want to remove this record?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonColor: "#0aa89e",
                  confirmButtonText: "Yes",
                  cancelButtonText: "No",
                  closeOnConfirm: true,
                  closeOnCancel: true
                },
                function(isConfirm)
                {
                    if(isConfirm==true)
                    {
                        $('#rowlang'+button_id_lang+'').remove();  
                        $('#'+button_id_lang+'').remove();  
                    }
               });
         });


         /*Alreday existing delete */
      $(document).on('click', '.lang_details', function(){  
          var button_id = $(this).attr("data-id"); 
          swal({

                  title: "Are you sure ?",
                  text: "Do you realy want to delete this record?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonColor: "#0aa89e",
                  confirmButtonText: "Yes",
                  cancelButtonText: "No",
                  closeOnConfirm: true,
                  closeOnCancel: true
                },
                function(isConfirm)
                {
                    if(isConfirm==true)
                    {
                        
                        var base_url = $('#base').val();
                        var url=base_url+'nes_empanelment_type/remove_lang';
                        //alert(url);
                            $.ajax({
                                url:url,
                                method:"POST",
                                data:{button_id:button_id},
                                success:function(data)
                                {

                                    if(data == 'success')
                                    {

                                        $('.row_lang_'+button_id+'').remove();  
                                    }
                                    else
                                    {
                                        swal('Oops,something went wrong,please try again later');
                                    }
                                }
                           });  
                    }
               });
           
         
      });  
      
      /*Alreday existing delete */   
  
    });
    
    
    



    
    
    
    
    
    
    $(document).ready(function(){ 
      
      $('#correspondenceaddressyes').click(function()
      {
          
         var correspondenceaddressyes = $('#correspondenceaddressyes').val();
         var permanentaddress = $('#permanentaddress').val();
        
        if($('#correspondenceaddressyes').prop("checked") == true)
         {
          $('#correspondenceaddress').empty();
          $( "#correspondenceaddress" ).append( $( "#permanentaddress" ).val() );
         }
         else
         {
             $('#correspondenceaddress').empty();
         }
          
     });
  
    });  

 

$(document).ready(function(){
       $('.checkSize').bind('change', function() {
     //this.files[0].size gets the size of your file.
      var file_size = this.files[0].size;
      if(file_size>2097152) {
         $(this).next(".text-danger").html("File size is greater than 2MB").show();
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
});




function validateeducationaldetailsForm() 
{
    
	 
  $("#coursedetails_error").hide();
  $("#passingyear_error").hide();
  $("#university_or_institute_error").hide();
  $("#duration_error").hide();
  $("#language_error").hide();
  $("#read_error").hide();
  $("#write_error").hide();
  $("#speak_error").hide();
  $(".text-danger").html('');
    
  var isFlag = true;
  console.log('flag at start'+isFlag)
  $('[name*="coursedetails"]').each(function() {

    var coursedetails = $(this).val();
    if(coursedetails == '' || coursedetails ==null)
    {
          $(this).next(".text-danger").html("Please Select Course Details").show();
          isFlag = false;
            console.log(isFlag+'coursedetails');
    }
  });


  $('[name*="passingyear"]').each(function() {
    var val = $(this).val();


    var passingyear = $(this).val();
    if(passingyear == '' || passingyear ==null)
    {
        $(this).next(".text-danger").html("Please Enter Passing Year.").show();
        isFlag = false;   
        console.log(isFlag+'passingyear');
    }        
             
  });


  $('.university_or_institute').each(function() {
   
    var university_or_institute = $(this).val();
    console.log(university_or_institute+' in data ');
    if(university_or_institute == '' || university_or_institute ==null)
    {
      $(this).next(".text-danger").html("Please Enter University/institute.").show();
      isFlag = false;
      console.log(isFlag+'university_or_institute');
    }
  });


  $('.duration').each(function() {

    var duration123 = $(this).val();
    console.log(duration123+' in data ');
    if($.trim(duration123) == '' || $.trim(duration123) == null)
    {
       console.log(duration123+'in data');
       $(this).next(".text-danger").html("Please Enter Duration.").show();
        
        isFlag = false;
         console.log(isFlag+'duration');

    }
  });




  $('[name*="percentage_or_grade"]').each(function() {

    var percentage_or_grade = $(this).val();
    if(percentage_or_grade == '' || percentage_or_grade ==null)
    {
         $(this).next(".text-danger").html("Please Enter Percentage/Grade.").show();
         isFlag = false;
           console.log(isFlag+'percentage_or_grade');
    }
  });

  $('[name*="educ_document"]').each(function(){


  var educ_document =   $(this).val();
  if (educ_document == '' || educ_document ==null) 
  {
     $(this).next(".text-danger").html("Please upload certificate.").show();
     
    isFlag = false;
    console.log(isFlag+'educ_document_error');
    
  }
  });


  $('[name*="language"]').each(function(){
   var lang = $(this).val();
    if (lang == '' || lang ==null) 
    {
      $(this).next(".text-danger").html("Please Enter Language.").show();
      isFlag = false;
      console.log(isFlag+'lang');
    }
  });

  if(isFlag == false)
  {
  console.log('end in if'+isFlag);
   return isFlag;
  }

  
}
