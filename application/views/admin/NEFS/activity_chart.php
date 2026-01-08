<div id="content-div"></div>
<div id="alert-message" ></div>
<form method="post" enctype="multipart/form-data" id="activity-formx" name="activity_formx" >

	<input type="hidden" id="<?php echo $this->security->get_csrf_token_name(); ?>" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
	<input type="hidden"  name="project_id" class="form-control" id="project_id" value="<?php echo $project_id;?>">
	<div style="float:right; padding:2px;">
		<!--<input type="checkbox" name="only_working_days" id="only_working_days" value="1"> Allow Only Working Days &nbsp;-->
	<button type="button" class="btn btn-success btn-sm" id="add-activity_1" value="1"><i class="fa fa-plus"></i>Add Main Objective</button>&nbsp;
	<!--<button type="button" class="btn btn-success btn-sm" id="add-activity_2x" value="2"><i class="fa fa-plus"></i>Add Sub Objective</button>--><br>
	</div>
    <div id="div-activity">
    <table id="activity-table" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th style="width:10px;">Deliverable</th>
          <th>Main Objective <span style="color:red">*</span></th>
          <th>Sub Objective <span style="color:red">*</span></th>
          <th>Start Date <span style="color:red">*</span></th>
          <th>End Date <span style="color:red">*</span></th>
          <th>Total <span style="color:red">*</span></th>
          <th>Unit <span style="color:red">*</span></th>
          <th style="width: 100px;">Action</th>
        </tr>
      </thead>
      <tbody id="tbody-activity">
      	<?php if(count($record)==0){ ?>
        <tr id="activityrow-0">
          <td style="text-align: center;">
          
          <input type="hidden" name="hidden_id[][value]" value="<?php if(!empty($record) && $record[0]['id'] >0){ echo $record[0]['id'];}else{echo 0;} ?>">
          1</td>
          <td>
            <input type="text" autocomplete="off" onkeyup="return search_box(this.value,0)" id="search-box-0" name="main_objective[][value]" class="form-control activity-main validate" value="<?php echo set_value('', (!empty($record) && array_key_exists('main_objective',$record[0])) ? $record[0]['main_objective'] : '')?>">
			       <div id="suggesstion-box-0"></div>
          </td>
          <td>
            <input type="text" name="sub_objective[][value]" placeholder="" class="form-control activity-sub validate" value="<?php echo set_value('', (!empty($record) && array_key_exists('sub_objective',$record[0])) ? $record[0]['sub_objective'] : '')?>" /> 
          </td>
          
          <td>
            <input type="date" name="start_date[][value]" placeholder="" class="form-control activity-start_date validate" value="<?php echo set_value('', (!empty($record) && array_key_exists('start_date',$record[0])) ? $record[0]['start_date'] : date('Y-m-d'))?>" id="start_date_0" onchange="setStartEndDate(this.value,0);" /> 
          </td>
          <td>
            <input type="date" name="end_date[][value]" placeholder="" class="form-control activity-end_date validate" value="<?php echo set_value('', (!empty($record) && array_key_exists('end_date',$record[0])) ? $record[0]['end_date'] : '')?>" id="end_date_0" readonly /> 
          </td>
          <td>
            <input type="text" name="total[][value]" placeholder="" class="form-control activity-total validate" value="<?php echo set_value('', (!empty($record) && array_key_exists('total',$record[0])) ? $record[0]['total'] : '')?>" onchange="setStartEndDate(this.value,0);" onkeypress="return isNumber(event); " id="total_0" /> 
          </td>
          <td>
            <select name="unit[][value]" id="unit_0" class="form-control activity-unit validate" onchange="setStartEndDate(this.value,0);" style="width: 100px;">
              <!--<option value="">-- Select--</option>
              <option value="quarter" <?php if(!empty($record) && array_key_exists('unit',$record[0]) && $record[0]['unit'] == 'quarter'): ?> selected="selected" <?php endif; ?>>Quarter</option>-->
            <option value="day" <?php if(!empty($record) && array_key_exists('unit',$record[0]) && $record[0]['unit'] == 'day'): ?> selected="selected" <?php endif; ?>>Day</option>
            <option value="month" <?php if(!empty($record) && array_key_exists('unit',$record[0]) && $record[0]['unit'] == 'month'): ?> selected="selected" <?php endif; ?>>Month</option>
            <option value="year" <?php if(!empty($record) && array_key_exists('unit',$record[0]) && $record[0]['unit'] == 'year'): ?> selected="selected" <?php endif; ?>>Year</option>
                
          </select>
          </td>
          
    
          <td>
            <button type="button" class="btn btn-success btn-sm add-activity_2x" id="0"  value=""><i class="fa fa-plus"></i></button>
          </td>
        </tr> 
        
    <? }?>

<!-----show records---->
<?php 
$g=0;
if(!empty($record) && count($record)>0){ 
	$mainobj='';
	
	$activity_id=0;
       		foreach($record as $key => $val){ 
           		//if($key == 0){
                //	continue;
              	//}
                //$activity_id = $activity_id+1;

        if($val['main_objective']!=$mainobj)
        {        
      	?>
      	<tr id="activityrow-<?php echo $activity_id; ?>">
          <td style="text-align: center;">
          
          <input type="hidden" name="hidden_id[][value]" value="<?php echo $val['id']; ?>">
          <?php $g++; echo $g;?></td>
          <td>
            <input type="text" autocomplete="off" onkeyup="return search_box(this.value,<?php echo $activity_id; ?>)" id="search-box-<?php echo $activity_id; ?>" name="main_objective[][value]" class="form-control activity-main validate" value="<?php echo $val['mainname'] ?>" title="<?php echo $val['mainname']; ?>">
			    <div id="suggesstion-box-<?php echo $activity_id; ?>"></div>
          </td>
          <td>
            <input type="text" name="sub_objective[][value]" placeholder="" class="form-control activity-sub validate" value="<?php echo $val['sub_objective']; ?>" title="<?php echo $val['sub_objective']; ?>" /> 
          </td>
          
          <td>
            <input type="date" name="start_date[][value]" placeholder="" class="form-control activity-start_date validate" value="<?php echo $val['start_date']; ?>" id="start_date_<?php echo $activity_id; ?>" onchange="setStartEndDate(this.value,<?php echo $activity_id; ?>);" /> 
          </td>
          <td>
            <input type="date" name="end_date[][value]" placeholder="" class="form-control activity-end_date validate" value="<?php echo $val['end_date']?>" id="end_date_<?php echo $activity_id; ?>" readonly /> 
          </td>
          <td>
            <input type="text" name="total[][value]" placeholder="" class="form-control activity-total validate" value="<?php echo $val['total'] ?>" onchange="setStartEndDate(this.value,<?php echo $activity_id; ?>);" onkeypress="return isNumber(event); " id="total_<?php echo $activity_id; ?>" /> 
          </td>
          <td>
            <select name="unit[][value]" class="form-control activity-unit validate" id="unit_<?php echo $activity_id; ?>" onchange="setStartEndDate(this.value,<?php echo $activity_id; ?>);" style="width: 100px;">
             <!-- <option value="">-- Select--</option>
              <option value="quarter" <?php if($val['unit']=='quarter'): ?> selected="selected" <?php endif; ?>>Quarter</option>-->
            <option value="day" <?php if($val['unit']=='day'): ?> selected="selected" <?php endif; ?>>Day</option>  
            <option value="month" <?php if($val['unit']=='month'): ?> selected="selected" <?php endif; ?>>Month</option>
                <option value="year" <?php if($val['unit']=='year'): ?> selected="selected" <?php endif; ?>>Year</option>
                
          </select>
          </td>
          
    
          <td>
			<? if($key == 0){ ?>
        
            <button type="button" class="btn btn-success btn-sm add-activity_2x" id="<?php echo $activity_id; ?>"  value=""><i class="fa fa-plus"></i></button>
          	
          <? }else{?>

          	<button type="button" id="activityrow_<?php echo $activity_id; ?>" class="btn-sm btn btn-danger btn_remove_1x" value="<?php echo $activity_id; ?>"><i class="fa fa-minus"></i></button>&nbsp;
            <button type="button" class="btn btn-success btn-sm add-activity_2x" id="<?php echo $activity_id; ?>"  value=""><i class="fa fa-plus"></i></button>

          <? }?>
          </td>
        </tr> 
    	<? 	
      $newId = $activity_id;  
    	$activity_id = $activity_id+1;
		}else{
		
		
		?>
        <tr class="row<?=$newId?>" id="activityrow-<?php echo $activity_id; ?>">
          <td style="text-align: center;">
            <input type="hidden" name="hidden_id[][value]" value="<?php echo $val['id']; ?>">
          	<? if($val['main_objective']==$mainobj){?>
          <input type="hidden" name="main_objective[][value]" class="" >
       		<? }?>
          </td>
          <td>
           
      
          </td>
          <td>
            <input type="text" name="sub_objective[][value]" placeholder="" class="form-control activity-sub validate" value="<?php echo $val['sub_objective']; ?>" title="<?php echo $val['sub_objective']; ?>" /> 
          </td>
          
          <td>
            <input type="date" name="start_date[][value]" placeholder="" class="form-control activity-start_date validate" value="<?php echo $val['start_date']; ?>" id="start_date_<?php echo $activity_id; ?>" onchange="setStartEndDate(this.value,<?php echo $activity_id; ?>);" /> 
          </td>
          <td>
            <input type="date" name="end_date[][value]" placeholder="" class="form-control activity-end_date validate" value="<?php echo $val['end_date']?>" id="end_date_<?php echo $activity_id; ?>" readonly /> 
          </td>
          <td>
            <input type="text" name="total[][value]" placeholder="" class="form-control activity-total validate" value="<?php echo $val['total'] ?>" onchange="setStartEndDate(this.value,<?php echo $activity_id; ?>);" onkeypress="return isNumber(event); " id="total_<?php echo $activity_id; ?>" /> 
          </td>
          <td>
            <select name="unit[][value]" class="form-control activity-unit validate" id="unit_<?php echo $activity_id; ?>" onchange="setStartEndDate(this.value,<?php echo $activity_id; ?>);" style="width: 100px;">
             <!-- <option value="">-- Select--</option>
              <option value="quarter" <?php if($val['unit']=='quarter'): ?> selected="selected" <?php endif; ?>>Quarter</option>-->
            <option value="day" <?php if($val['unit']=='day'): ?> selected="selected" <?php endif; ?>>Day</option>  
            <option value="month" <?php if($val['unit']=='month'): ?> selected="selected" <?php endif; ?>>Month</option>
                <option value="year" <?php if($val['unit']=='year'): ?> selected="selected" <?php endif; ?>>Year</option>
                
          </select>
          </td>
          
          <td>
          	<? if($key == 0){ ?>
          	
          <? }else{?>
          	<? if($val['main_objective']==$mainobj){?>
          	<button type="button" id="activityrow_<?php echo $activity_id; ?>" class="btn btn-danger btn_remove_1 btn-sm" value="<?php echo $activity_id; ?>"><i class="fa fa-minus"></i></button>
          <? }?>
          <? }?>
          </td>
        </tr>                                         
                                     
		<?php
    $activity_id = $activity_id+1;
    } 
		$mainobj=$val['main_objective'];
	} } ?>

   <!---show records end---> 
      </tbody>
    </table>
    </div>
    <div class="box-footer">
        <?php if($arr_data[0]['vertical_status']!='Approve'){?>
    	<input type="submit" class="btn btn-primary sub_but" name="submit"  value="Submit" id="btn_submit">
    	<?php }?>
	</div>
</form>
<input type="hidden" id="columnid" value="<?php if($g==0) echo 1; else echo $g; ?>">
<script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>

<script type="text/javascript">
  $('#add-activity_1').click(function(){


      var is_valid = true;  
      var rowcount = parseInt($('#tbody-activity tr').length);      
      var deliverable = rowcount+1;

      var classArr = ["activity-main","activity-sub","activity-unit","activity-start_date","activity-end_date","activity-total"];
       
      is_valid = validate_field(classArr);      
      
      var activity = parseInt($('#tbody-activity button:last').attr('value')); // increment variable for activity
      //alert(activity);
      
      if(is_valid){

      	deliverable = parseInt($('#columnid').val())+1;
        $('#columnid').val(deliverable);


        $('#div-activity .error').remove();// remove error
        //$("#alert-message .error").remove();           
        //activity++; 
        var activity_2 = activity+1; 
        var curdate = '<?=date('Y-m-d')?>';

        activity = rowcount;



        $('#tbody-activity').append('<tr id="activityrow-'+activity+'"><td style="text-align: center;">'+deliverable+'</td><td> <input type="text" autocomplete="off" onkeyup="return search_box(this.value,'+activity+')" id="search-box-'+activity+'" name="main_objective[][value]" class="form-control activity-main validate"><div id="suggesstion-box-'+activity+'"></div></td><td><input type="text" name="sub_objective[][value]" placeholder="" class="form-control activity-sub validate" value="" /></td><td><input type="date" onchange="setStartEndDate(this.value,'+activity+');" id="start_date_'+activity+'" name="start_date[][value]" placeholder="" class="form-control activity-start_date validate" value="'+curdate+'" /></td><td><input type="date" name="end_date[][value]" id="end_date_'+activity+'" placeholder="" class="form-control activity-end_date validate" value="" readonly /></td><td><input id="total_'+activity+'" type="text" name="total[][value]" placeholder="" class="form-control activity-total validate" value="" onchange="setStartEndDate(this.value,'+activity+');" onkeypress="return isNumber(event)" /></td><td><select id="unit_'+activity+'" name="unit[][value]" class="form-control activity-unit validate" onchange="setStartEndDate(this.value,'+activity+');" style="width: 100px;"><option value="day">Day</option><option value="month">Month</option><option value="year">Year</option></select></td><td><button type="button" id="activityrow_'+activity+'" class="btn btn-danger btn-sm btn_remove_1x" value="'+activity+'"><i class="fa fa-minus"></i></button>&nbsp;<button type="button" class="btn btn-success btn-sm add-activity_2x" id="'+activity+'"  value="'+activity+'"><i class="fa fa-plus"></i></button></td></tr>');  

        //<button type="button" class="btn btn-success btn-sm" id="add-activity_2x" value="'+activity_2+'"><i class="fa fa-plus"></i></button>
      }
    }); 

  $(document).on("click", ".add-activity_2x" , function() {  
     
     var btn_id = $(this).attr('id');
     
     //alert('dfgf'); 
      var is_valid = true;  
      var rowcount = parseInt($('#tbody-activity tr').length);     

      var deliverable = rowcount+1;
      var classArr = ["activity-main","activity-sub","activity-unit","activity-start_date","activity-end_date","activity-total"];
       
      is_valid = validate_field(classArr);      
      
      //var activity = parseInt($('#tbody-activity button:last').attr('value')); // increment variable for activity
       var activity = rowcount;
       var curdate = '<?=date('Y-m-d')?>';  

      
      if(is_valid){
        //alert('>>'+btn_id);
        $('#div-activity .error').remove();// remove error
        //$("#alert-message .error").remove();           
        //activity++; 
        
        //$('#activityrow-'+btn_id).
        //alert($( "tr .row"+btn_id ).last())

        var isMobileVersion = document.getElementsByClassName("row"+btn_id);
      if (isMobileVersion.length > 0) {

        $(".row"+btn_id).last().after('<tr class="row'+btn_id+'" id="activityrow_'+activity+'"><td></td><td><input type="hidden" name="main_objective[][value]" class="" ></td>  <td><input type="text" name="sub_objective[][value]" placeholder="" class="form-control activity-sub validate" value="" /></td><td><input type="date" onchange="setStartEndDate(this.value,'+activity+');" id="start_date_'+activity+'" name="start_date[][value]" placeholder="" class="form-control activity-start_date validate" value="'+curdate+'" /></td><td><input type="date" name="end_date[][value]" id="end_date_'+activity+'" placeholder="" class="form-control activity-end_date validate" value="" readonly /></td><td><input type="text" id="total_'+activity+'" name="total[][value]" placeholder="" class="form-control activity-total validate" value="" onchange="setStartEndDate(this.value,'+activity+');" onkeypress="return isNumber(event)" /></td><td><select id="unit_'+activity+'" name="unit[][value]" class="form-control activity-unit validate" onchange="setStartEndDate(this.value,'+activity+');" style="width: 100px;"><option value="day">Day</option><option value="month">Month</option><option value="year">Year</option></select></td><td><button type="button" id="activityrow_'+activity+'" class="btn btn-danger btn-sm btn_remove_1" value="'+activity+'"><i class="fa fa-minus"></i></button></td></tr>');
      }else{
        
        $('#activityrow-'+btn_id).after('<tr class="row'+btn_id+'" id="activityrow_'+activity+'"><td></td><td><input type="hidden" name="main_objective[][value]" class="" ></td>  <td><input type="text" name="sub_objective[][value]" placeholder="" class="form-control activity-sub validate" value="" /></td><td><input type="date" id="start_date_'+activity+'" name="start_date[][value]" onchange="setStartEndDate(this.value,'+activity+');" placeholder="" class="form-control activity-start_date validate" value="'+curdate+'" /></td><td><input type="date" name="end_date[][value]" id="end_date_'+activity+'" placeholder="" class="form-control activity-end_date validate" value="" readonly /></td><td><input type="text" id="total_'+activity+'" name="total[][value]" placeholder="" class="form-control activity-total validate" value="" onchange="setStartEndDate(this.value,'+activity+');" onkeypress="return isNumber(event)" /></td><td><select id="unit_'+activity+'" name="unit[][value]" class="form-control activity-unit validate" onchange="setStartEndDate(this.value,'+activity+');" style="width: 100px;"><option value="day">Day</option><option value="month">Month</option><option value="year">Year</option></select></td><td><button type="button" id="activityrow_'+activity+'" class="btn btn-danger btn-sm btn_remove_1" value="'+activity+'"><i class="fa fa-minus"></i></button></td></tr>');  
      }
    
      }
   });

  /*$('#add-activity_2x').click(function(){
    
  //alert('dfgf'); 
      var is_valid = true;  
      var rowcount = parseInt($('#tbody-activity tr').length);     

      var deliverable = rowcount+1;
      var classArr = ["activity-main","activity-sub","activity-unit","activity-start_date","activity-end_date","activity-total"];
       
      is_valid = validate_field(classArr);      
      
      //var activity = parseInt($('#tbody-activity button:last').attr('value')); // increment variable for activity
       var activity = rowcount;
       var curdate = '<?=date('Y-m-d')?>';  
      
      if(is_valid){
        $('#div-activity .error').remove();// remove error
        //$("#alert-message .error").remove();           
        //activity++; 
        $('#tbody-activity').append('<tr id="activityrow-'+activity+'"><td></td><td><input type="hidden" name="main_objective[][value]" class="" ></td>  <td><input type="text" name="sub_objective[][value]" placeholder="" class="form-control activity-sub validate" value="" /></td><td><input type="date" id="start_date_'+activity+'" name="start_date[][value]" placeholder="" class="form-control activity-start_date validate" value="'+curdate+'" /></td><td><input type="date" name="end_date[][value]" id="end_date_'+activity+'" placeholder="" class="form-control activity-end_date validate" value="" readonly /></td><td><input type="text" id="total_'+activity+'" name="total[][value]" placeholder="" class="form-control activity-total validate" value="" onchange="setStartEndDate(this.value,'+activity+');" onkeypress="return isNumber(event)" /></td><td><select id="unit_'+activity+'" name="unit[][value]" class="form-control activity-unit validate" onchange="setStartEndDate(this.value,'+activity+');" style="width: 100px;"><option value="day">Day</option><option value="month">Month</option><option value="year">Year</option></select></td><td><button type="button" id="activityrow_'+activity+'" class="btn btn-danger btn_remove_1" value="'+activity+'"><i class="fa fa-minus"></i></button></td></tr>');  
    
      }
    });*/

    $(document).on("click", ".btn_remove_1" , function() {  
     //alert('dfgf');
      var btn_id = $(this).attr('id');
      var split_arr = btn_id.split("_");
      var pre = split_arr[0];
      var post = split_arr[1];
      var row_id = pre + '-' + post;  
      //$('#'+row_id+'').remove(); 
      //$(this).remove();
      $(this).closest("tr").remove();

    });  
    $(document).on("click", ".btn_remove_1x" , function() {  
     //alert('dfgf');
      var btn_id = $(this).attr('id');
      var split_arr = btn_id.split("_");
      var pre = split_arr[0];
      var post = split_arr[1];
      var row_id = pre + '-' + post;  
      $('#'+row_id+'').remove(); 
      //var post = parseInt(split_arr[1])+1;
      //var row_id = pre + '-' + post; 
     // alert(row_id); 
      //$('#'+row_id+'').remove();
      $('.row'+post).remove();  
      var deliverable = parseInt($('#columnid').val())-1;
      $('#columnid').val(deliverable);

    });  

function selectCountry(val,id) {
$("#search-box-"+id).val(val);
$("#suggesstion-box-"+id).hide();
}

function search_box(val,id)
{
    getCSRFToken();
  $.ajax({
    type: "POST",
    url: "<?php echo base_url('webmanager/nefs/getMainCategory/'); ?>",
    //data:'keyword='+$(this).val(),
    data: { 'keyword': val, 'id' : id,'<?php echo $this->security->get_csrf_token_name(); ?>':$('#<?php echo $this->security->get_csrf_token_name(); ?>').val()} ,
    beforeSend: function(){
      
    },
    success: function(data){
      $("#suggesstion-box-"+id).show();
      $("#suggesstion-box-"+id).html(data);
      $("#search-box-"+id).css("background","#FFF");
    }
    });
}

function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    return true;
}

function setStartEndDate(val,id) {
	if(val!='')
	{
	    getCSRFToken();
	    
	    var tt = $('#start_date_'+id).val();
	    var val = $('#total_'+id).val();
	    var unit = $('#unit_'+id).val();

	    $.ajax({
	    type: "POST",
	    async:false,
	    url: "<?php echo base_url('webmanager/nefs/getEndDate/'); ?>",
	    //data:'keyword='+$(this).val(),
	    data: { 'start_date': tt, 'val':val, 'unit':unit,'<?php echo $this->security->get_csrf_token_name(); ?>':$('#<?php echo $this->security->get_csrf_token_name(); ?>').val() } ,
	    beforeSend: function(){
	      
	    },
	    success: function(data){
	    	//alert(data);
	    	
	      $('#end_date_'+id).val(data);
	    }
	    });
	}
}


// NEFS: 
	//Activity chart form submit
	 
	$("#activity-formx").submit(function (e) {

	  var classArr = ["activity-main","activity-sub","activity-unit","activity-start_date","activity-end_date","activity-total"];
       
      is_valid = validate_field(classArr);
      if(is_valid){

        getCSRFToken();
		e.preventDefault();
		$('#activity-formx .error').remove();// remove error
		$("#alert-message .alert").remove();  

			$.ajax({
					type: "POST",
					url: ""+site_path+"webmanager/nefs/save_activity_chart", 
					data:new FormData(this),
                    processData:false,
                    contentType:false,
                    cache:false,
                    async:false,
					beforeSend: function(){
                       $('#preloader-loader').css("display", "block");
                       //alert('ddd');
                    },
					success: function(response){
						//alert('dfd'+response);

						if(response.status == 'success') {  
							//swal("Success!", response.message, "success"); 
                            location.reload();
						}else{ 
						$("#alert-message").append('<div class="alert alert-danger alert-dismissable"><button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>'+response.message+'</div>');
							$.each(response.errors, function(k, v) {
								$.each(v, function(key, value) { 
									//$("#alert-message").append("<span class='error'>" + value + "</span>");
									//$("#alert-message").append('<div class="alert alert-danger">'+response.message+'</div>'); 
									$("#"+k+"").append("<span class='error'>" + value + "</span>");
									//$("#"+k+"").css("border","1px solid red");
								});
							});
							  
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
				else{ 
					return false;
				}
		}); 

</script>

<style>
.frmSearch {border: 1px solid #a8d4b1;background-color: #c6f7d0;margin: 2px 0px;padding:40px;border-radius:4px;}
#country-list{float:left;list-style:none;margin-top:-3px;padding:0;width:190px;position: absolute;}
#country-list li{padding: 10px; background: #f0f0f0; border-bottom: #bbb9b9 1px solid;}
#country-list li:hover{background:#ece3d2;cursor: pointer;}
#search-box{padding: 10px;border: #a8d4b1 1px solid;border-radius:4px;}

</style>

