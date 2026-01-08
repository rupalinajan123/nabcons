<div id="preloader-loader" style="display:none;"></div>
<div id="content-div"></div>
<div id="alert-message" ></div>
<form method="post" enctype="multipart/form-data" id="activity-formx" name="activity_formx" >
   <input class="main_element_count" value="1" type="hidden">
   <input type="hidden" id="<?php echo $this->security->get_csrf_token_name(); ?>" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
   <input type="hidden"  name="project_id" class="form-control" id="project_id" value="<?php echo $project_id;?>">
   <div style="float:right; padding:2px;">
      <button type="button" class="btn btn-success btn-sm" id="add-activity_1" value="1"><i class="fa fa-plus"></i>Add Main Element</button>&nbsp;
      <!--<button type="button" class="btn btn-success btn-sm add-activity_2x" id="" value="2"><i class="fa fa-plus"></i></button><br><br>-->
   </div>
   <div id="div-activity">
      <table id="activity-table" class="table table-bordered table-striped">
         <thead>
            <tr>
               <th>Sr.No</th>
               <th width="15%">Main Element <span style="color:red">*</span></th>
               <th width="15%">Sub Element <span style="color:red">*</span></th>
               <th>Unit <span style="color:red">*</span></th>
               <th>Unit Cost <span style="color:red">*</span></th>
               <th>Quantity <span style="color:red">*</span></th>
               <th>INR <span style="color:red">*</span></th>
               <th>Remark</th>
               <th style="width: 80px;">Action</th>
            </tr>
         </thead>
         <tbody id="tbody-activity">
            <?php if(count($record)==0){ ?>
            <tr id="activityrow-0">
               <td>
                  <input type="hidden" name="hidden_id[][value]" value="<?php if(!empty($record) && $record[0]['id'] >0){ echo $record[0]['id'];}else{echo 0;} ?>">
                  1
               </td>
               <td>
                  <select class="form-control activity-main validate" name="main_element_id[][value]" onchange="getSubElement(this.value,0,0);" id="main_element_id0">
                     <option value="">-- Please Select --</option>
                     <?
                        foreach($main_element as $main)
                        {
                            ?>
                     <option value="<?php echo $main['id']; ?>"><?php echo $main['main_element']; ?></option>
                     <?
                        }
                        ?>
                  </select>
                  <!--<input type="text" autocomplete="off" onkeyup="return search_box(this.value,1)" id="search-box-1" name="main_element_id[][value]" class="form-control activity-main validate" value="<?php echo set_value('', (!empty($record) && array_key_exists('main_element_id',$record[0])) ? $record[0]['main_element_id'] : '')?>">-->
                  <div id="suggesstion-box-1"></div>
               </td>
               <td>
                  <input type="hidden" name="sub_elements[][value]"  id="sub_elements0" value="">
                  <select class="form-control activity-subelement validate" disabled=""  id="sub_sub_elements0" onchange="getSubElementUnit(this.value,0);">
                     <option value="">-- Please Select --</option>
                     <?php 
                        foreach($sub_element as $sub)
                        {
                            ?>
                     <option value="<?php echo $sub['sub_elements_id']; ?>" <?php if($sub['sub_elements'] == $value['sub_elements']) { echo 'selected'; } ?> ><?php echo $sub['sub_elements']; ?></option>
                     <?php 
                        }
                        ?>
                  </select>
               </td>
               <td>
                  <input type="text" name="units[][value]" onblur="getCalc(0);" placeholder="" class="form-control activity-unit validate" value="<?php echo set_value('', (!empty($record) && array_key_exists('units',$record[0])) ? $record[0]['units'] :'')?>" id="units_0" /> 
               </td>
               <td>
                  <input type="text" name="units_cost[][value]" onblur="getCalc(0);" placeholder="" class="form-control activity-unit_cost validate" value="<?php echo set_value('', (!empty($record) && array_key_exists('units_cost',$record[0])) ? $record[0]['units_cost'] : '')?>" id="units_cost_0" onkeypress="return isNumber(event); " /> 
               </td>
               <td>
                  <input type="text" name="quantity[][value]" onblur="getCalc(0);" placeholder="" class="form-control activity-quantity validate" value="<?php echo set_value('', (!empty($record) && array_key_exists('quantity',$record[0])) ? $record[0]['quantity'] : '')?>" onkeypress="return isNumber(event); " id="quantity_0" onkeypress="return isNumber(event); " /> 
               </td>
               <td>
                  <input readonly type="text" name="inr[][value]" onblur="getCalc(0);" placeholder="" class="form-control activity-inr" value="<?php echo set_value('', (!empty($record) && array_key_exists('inr',$record[0])) ? $record[0]['inr'] : '')?>" id="inr_0" onkeypress="return isNumber(event); "/> 
               </td>
               <td>
                  <textarea  name="remark[][value]" class="form-control remark_cls" id="remark"    ></textarea>
               </td>
               <td>
                  
               </td>
            </tr>
            
            <? }?>
            <!-----show records---->
            <?php 
               $g=0;
               $tot=0;
               if(!empty($record) && count($record)>0){ 
                  $mainobj='';
                  
                  $activity_id=0;
                           foreach($record as $key => $val){ 
                              //if($key == 0){
                               //   continue;
                              //}
                              // $activity_id = $activity_id+1;
                              $tot= $tot + $val['inr'];
               
                       if($val['main_element_id']!=$mainobj)
                       {        
                        ?>
            <tr id="activityrow-<?php echo $activity_id; ?>">
               <td>
                  <input type="hidden" name="hidden_id[][value]" value="<?php echo $val['id']; ?>">
                  <?php $g++; echo $g;?>
               </td>
               <td>
                   
                  <select class="form-control activity-main validate" name="main_element_id[][value]" onchange="getSubElement(this.value,<?php echo $activity_id; ?>,<?php echo $activity_id; ?>);" id="main_element_id<?php echo $activity_id; ?>" <?php foreach($main_element as $main) { if($main['id'] == $val['main_element_id']) { ?> title="<?php echo $main['main_element']; ?>" <?php }  } ?> >
                     <option value="">-- Please Select --</option>
                     <?php foreach($main_element as $main) {  ?>
                     <option value="<?php echo $main['id']; ?>" 
                        <?php if($main['id'] == $val['main_element_id']) { echo 'selected'; } ?> >
                        <?php echo $main['main_element']; ?>
                     </option>
                     <?php } ?>
                  </select>
               </td>
               <td>
                  <?php //$ci =& get_instance(); $sub_elementNew=$this->master_model->getRecords("nabcons_costing_schedule_sub_elements",array('costing_element_id'=>$val['main_element_id'])); ?>
                  <input type="hidden" name="sub_elements[][value]"  id="sub_elements<?php echo $activity_id; ?>" value="<?php echo $val['sub_elements']?>">
                  <select class="form-control activity-subelement validate" disabled="" id="sub_sub_elements<?php echo $activity_id; ?>" onchange="getSubElementUnit(this.value,<?php echo $activity_id; ?>);" <?php foreach($sub_elementNew as $subNew)  { if($subNew['sub_elements_id'] == $val['sub_elements']){ ?> title="<?php echo $subNew['sub_elements']; ?>" <?php }  } ?> >
                     <option value="">-- Please Select --</option>
                     <?php foreach($sub_elementNew as $subNew)  { 
                           if($subNew['costing_element_id']==$val['main_element_id'])
                           {
                        ?>
                     <option value="<?php echo $subNew['sub_elements_id']; ?>" 
                        <?php if($subNew['sub_elements_id'] == $val['sub_elements']) { echo 'selected'; } ?> >
                        <?php echo $subNew['sub_elements']; ?>
                     </option>

                     <?php } 
                 } ?>
                  </select>
               </td>
               <td>
                  <input type="text" id="units_<?php echo $activity_id; ?>" name="units[][value]" placeholder="" class="form-control activity-unit validate" value="<?php echo $val['units']; ?>" title="<?php echo $val['units']; ?>"  /> 
               </td>
               <td>
                  <input type="text" id="units_cost_<?php echo $activity_id; ?>" onblur="getCalc(<?php echo $activity_id; ?>);" name="units_cost[][value]" placeholder="" class="form-control activity-unit_cost validate" value="<?php echo $val['units_cost']; ?>" onkeypress="return isNumber(event); "  /> 
               </td>
               <td>
                  <input type="text" id="quantity_<?php echo $activity_id; ?>" onblur="getCalc(<?php echo $activity_id; ?>);" name="quantity[][value]" placeholder="" class="form-control activity-quantity validate" value="<?php echo $val['quantity']; ?>" onkeypress="return isNumber(event); "  /> 
               </td>
               <td>
                  <input type="text" readonly id="inr_<?php echo $activity_id; ?>" onblur="getCalc(<?php echo $activity_id; ?>);" name="inr[][value]" placeholder="" class="form-control activity-inr" value="<?php echo $val['inr']; ?>" onkeypress="return isNumber(event); " /> 
               </td>
               
               <td>
                  <textarea  name="remark[][value]" class="form-control remark_cls" id="remark" ><?php echo $val['remark']; ?></textarea>
               </td>
               <td>
                  
                  <?php if($key == 0){ ?>
                  <?php }else{ ?>
                  <button type="button" id="activityrow_<?php echo $activity_id; ?>" class="btn btn-danger btn_remove_1x btn-sm" value="<?php echo $activity_id; ?>"><i class="fa fa-minus"></i></button>
                  <?php } ?>
               </td>

            </tr>
            <?php 
               $newId = $activity_id;  
               $activity_id = $activity_id+1;
               }else{
               
               
               ?>
            <tr class="row<?php echo $newId; ?>" id="activityrow-<?php echo $activity_id; ?>">
               <td>
                  <input type="hidden" name="hidden_id[][value]" value="<?php echo $val['id']; ?>">
                  <?php if($val['main_element_id']==$mainobj){?>
                  <input type="hidden" name="main_element_id[][value]" class="" id="main_element_id<?php echo $activity_id; ?>">
                  <?php } ?>
               </td>
               <td>
               </td>
               <td>
                  <?php //$ci =& get_instance(); $sub_elementNew=$this->master_model->getRecords("nabcons_costing_schedule_sub_elements",array('costing_element_id'=>$val['main_element_id'])); ?>

                  <input type="hidden" name="sub_elements[][value]" id="sub_elements<?php echo $activity_id; ?>" value="<?php echo $val['sub_elements']?>">
                  <select class="form-control activity-subelement validate" disabled="" id="sub_sub_elements<?php echo $activity_id; ?>" onchange="getSubElementUnit(this.value,<?php echo $activity_id; ?>);" <? foreach($sub_elementNew as $subNew)  { if($subNew['sub_elements_id'] == $val['sub_elements']){ ?> title="<?php echo $subNew['sub_elements']; ?>" <? }  }?>>
                     <option value="">-- Please Select --</option>
                     <?php foreach($sub_elementNew as $subNew) { 
                        if($subNew['costing_element_id']==$val['main_element_id'])
                           {
                        ?>
                     <option value="<?php echo $subNew['sub_elements_id']; ?>" 
                        <?php if($subNew['sub_elements_id'] == $val['sub_elements']) { echo 'selected'; } ?> >
                        <?php echo $subNew['sub_elements']; ?>
                     </option>
                     <?php } } ?>
                  </select>
               </td>
               <td>
                  <input type="text" id="units_<?php echo $activity_id; ?>" name="units[][value]" placeholder="" class="form-control activity-unit validate" value="<?php echo $val['units']; ?>"  title="<?php echo $val['units']; ?>" /> 
               </td>
               <td>
                  <input type="text" id="units_cost_<?php echo $activity_id; ?>" onblur="getCalc(<?php echo $activity_id; ?>);" name="units_cost[][value]" placeholder="" class="form-control activity-unit_cost validate" value="<?php echo $val['units_cost']; ?>" onkeypress="return isNumber(event); "  /> 
               </td>
               <td>
                  <input type="text" id="quantity_<?php echo $activity_id; ?>" onblur="getCalc(<?php echo $activity_id; ?>);" name="quantity[][value]" placeholder="" class="form-control activity-quantity validate" value="<?php echo $val['quantity']; ?>" onkeypress="return isNumber(event); "  /> 
               </td>
               <td>
                  <input type="text" readonly id="inr_<?php echo $activity_id; ?>" onblur="getCalc(<?php echo $activity_id; ?>);" name="inr[][value]" placeholder="" class="form-control activity-inr" value="<?php echo $val['inr']; ?>" onkeypress="return isNumber(event); " /> 
               </td>
               <td>
                  <textarea  name="remark[][value]" class="form-control remark_cls" id="remark"    ><?php echo $val['remark']; ?></textarea>
               </td>
               <td>
                  <?php if($key == 0){ ?>
                  <?php }else{ ?>
                  <?php if($val['main_element_id']==$mainobj) { ?>
                  
                  <?php } ?>
                  <?php } ?>
               </td>
            </tr>
            <?php 
               $activity_id = $activity_id+1;
               }
               $mainobj=$val['main_element_id'];
               } } ?>
            <!---show records end---> 
         </tbody>
         <tfoot>
            <tr>
               <td><b>Total</b></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
               <td><span id="totamt"><?php echo $tot; ?></span></td>
               <td></td>
               <td></td>
            </tr>
         </tfoot>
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
   $(document).on('click', '#add-activity_1', function(){
     // alert('jo')
    
          var is_valid = true;  
         var rowcount = parseInt($('#tbody-activity tr').length);
         //alert(rowcount)      
         var deliverable = rowcount+1;
   
         var classArr = ["activity-main","activity-subelement","activity-unit","activity-unit_cost","activity-quantity","activity-inr"];
          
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
            activity_2 = rowcount;
   
           
           
           // var main_element_count=parseInt($(".main_element_count").val());
           // var total=main_element_count+1
           $(".main_element_count").val(activity_2);
           $('#tbody-activity').append('<tr id="activityrow-'+activity_2+'"><td>'+deliverable+'</td><td><select class="form-control activity-main validate" name="main_element_id[][value]" id="main_element_id'+activity_2+'"  onchange="getSubElement(this.value,'+activity_2+','+activity_2+');"><option value="">-- Please Select --</option><?foreach($main_element as $main){?><option value="<?php echo $main['id']; ?>"><?php echo $main['main_element']; ?></option><?}?></select></td><td><input type="hidden" name="sub_elements[][value]" value="" id="sub_elements'+activity_2+'"><select class="form-control activity-subelement validate" disabled id="sub_sub_elements'+activity_2+'" onchange="getSubElementUnit(this.value,'+activity_2+');"><option value="">-- Please Select --</option><?foreach($sub_element as $sub){?><option value="<?php echo $sub['sub_elements_id']; ?>" <?php if($sub['sub_elements'] == $value['sub_elements']) { echo 'selected'; } ?> ><?php echo $sub['sub_elements']; ?></option><?}?></select></td><td><input type="text" name="units[][value]" placeholder="" id="units_'+activity_2+'" class="form-control activity-unit validate" value="" id="" /></td><td><input type="text" name="units_cost[][value]" id="units_cost_'+activity_2+'" placeholder="" class="form-control activity-unit_cost validate" value="" id="" onkeypress="return isNumber(event); " onblur="getCalc('+activity_2+');" /></td><td><input type="text" name="quantity[][value]" id="quantity_'+activity_2+'" placeholder="" class="form-control activity-quantity validate" value="" onblur="getCalc('+activity_2+');"  onkeypress="return isNumber(event); " id="quantity_1" /></td><td><input type="text" name="inr[][value]" onblur="getCalc('+activity_2+');" readonly id="inr_'+activity_2+'" placeholder="" class="form-control activity-inr" value="" onkeypress="return isNumber(event); " /></td><td><textarea  name="remark[][value]" class="form-control remark_cls" id="remark" ></textarea></td><td><button type="button" id="activityrow_'+activity_2+'" class="btn btn-danger btn_remove_1x btn-sm" value="'+activity_2+'"><i class="fa fa-minus"></i></button>&nbsp;</td></tr>');  
      
           //<button type="button" class="btn btn-success btn-sm" id="add-activity_2x" value="'+activity_2+'"><i class="fa fa-plus"></i></button>
         }
       }); 
   
   
   $(document).on('click', '.add-activity_2x', function(){
     //$('.').click(function(){
   
   // var is_valid = true;  
   //       var rowcount = parseInt($('#tbody-activity tr').length);     
   
   //       var deliverable = rowcount+1;
   //       var classArr = ["activity-main","activity-sub","activity-unit","activity-start_date","activity-end_date","activity-total"];
          
   //       is_valid = validate_field(classArr);      
         
   //       //var activity = parseInt($('#tbody-activity button:last').attr('value')); // increment variable for activity
   //       var activity = rowcount;
   //     
         
   //       if(is_valid){
   //         $('#div-activity .error').remove();// remove error
   
   
   
         var is_valid = true;  
         var rowcount = parseInt($('#tbody-activity tr').length);     
   
         var deliverable = rowcount+1;
         var classArr = ["activity-main","activity-subelement","activity-unit","activity-unit_cost","activity-quantity","activity-inr"];
          
         is_valid = validate_field(classArr);      
         
         //var activity = parseInt($('#tbody-activity button:last').attr('value')); // increment variable for activity
          var activity = rowcount;
          var btn_id = $(this).attr('id');
          if(is_valid){
          
           
           /*$('#activityrow-'+btn_id).after('<tr class="row'+btn_id+'" id="activityrow-'+activity+'"><td></td><td><input type="hidden" name="main_element_id[][value]" class="" id="main_element_id'+activity+'" ></td><td><select class="form-control activity-subelement validate '+btn_id+'" name="sub_elements[][value]" id="sub_sub_elements'+activity+'" onchange="getSubElementUnit(this.value,'+activity+');"><option value="">-- Please Select --</option><option value="">--Select</option></select></td><td><input type="text" name="units[][value]" placeholder="" id="units_'+activity+'" class="form-control activity-unit validate" value="" id="" /></td><td><input type="text" name="units_cost[][value]" id="units_cost_'+activity+'" placeholder="" class="form-control activity-unit_cost validate" value="" id="" onkeypress="return isNumber(event); " onblur="getCalc('+activity+');" /></td><td><input type="text" name="quantity[][value]" id="quantity_'+activity+'" placeholder="" class="form-control activity-quantity validate" value="" onblur="getCalc('+activity+');"  onkeypress="return isNumber(event); " id="quantity_1" /></td><td><input type="text" name="inr[][value]" readonly id="inr_'+activity+'" onblur="getCalc('+activity+');" placeholder="" class="form-control activity-inr" value="" onkeypress="return isNumber(event); " /></td><td><textarea  name="remark[][value]" class="form-control remark_cls" id="remark" ></textarea></td><td></td></tr>');  
           var main_element_count=$(".main_element_count").val();
           getSubElement($("#main_element_id"+btn_id).val(),activity);*/
        }
       
         
       });
   
   $(document).on('click', '.btn_remove_1', function(){
     //  $(document).on("click", ".btn_remove_1" , function() {  
        //alert('dfgf');
         var btn_id = $(this).attr('id');
         var split_arr = btn_id.split("_");
         var pre = split_arr[0];
         var post = split_arr[1];
         var row_id = pre + '-' + post;  
         $('#'+row_id+'').remove(); 
   
       });  
       
   $(document).on('click', '.btn_remove_1x', function(){
     //  $(document).on("click", ".btn_remove_1x" , function() {  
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
         $('.row'+post).remove(); 
         var deliverable = parseInt($('#columnid').val())-1;
         $('#columnid').val(deliverable);
         getCalc('');
   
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
   
        var classArr = ["activity-main","activity-subelement","activity-unit","activity-unit_cost","activity-quantity","activity-inr"];
          
         is_valid = validate_field(classArr);
         if(is_valid){
            
        getCSRFToken();
         e.preventDefault();
         $('#activity-formx .error').remove();// remove error
         $("#alert-message .alert").remove();  
   
            $.ajax({
                  type: "POST",
                  url: ""+site_path+"webmanager/nefs/save_reimbursable_cost", 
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
   
   
      
      function getSubElement(val,id,btn)
      {
          $('#preloader-loader').css("display", "block");
          
          getCSRFToken();
          //var  val= $(".main_element_count").val();
          //alert(val);
          //alert(btn);
        var selvalue;
        
        
       $.ajax({
                 url: "<?php echo base_url('webmanager/nefs/getSubElement'); ?>",
                 type: 'POST',
                 dataType: "text",
                 //async:false,
                 data: { 'val':val,'<?php echo $this->security->get_csrf_token_name(); ?>':$('#<?php echo $this->security->get_csrf_token_name(); ?>').val() },
                 success: function (response) {
                   //alert(response);
                   //alert('sub_sub_elements'+id);
                   var resp = response.split('***');

                   $('.'+btn).html(resp[0]);
                   $('#sub_sub_elements'+id).html(resp[0]);
                   selvalue = document.getElementById("sub_sub_elements"+id).options.item(0).value;
                   getSubElementUnit(selvalue,id);
                   $("#sub_elements"+id).val(selvalue);
                   // $('#add-activity_2x').click();
                   var btn_id=btn;
                   var activity=id;
                   
                   //alert(resp[1]);
                   var ii;
                   $('.row'+btn).remove(); 
                  /*for(i=1;i<resp[1];i++)
                  {
                     //activity++;
                     //$('#activityrow-'+activity).remove(); 
                  }
                  var activity=id;*/
                   for(i=1;i<resp[1];i++)
                   {
                     //btn_id++;
                     activity++;

                     $('#activityrow-'+btn_id).after('<tr class="row'+btn_id+'" id="activityrow-'+activity+'"><td></td><td><input type="hidden" name="main_element_id[][value]" class="" id="main_element_id'+activity+'" ></td><td><input type="hidden" name="sub_elements[][value]" value="" id="sub_elements'+activity+'"><select class="form-control activity-subelement validate '+btn_id+'" id="sub_sub_elements'+activity+'" disabled onchange="getSubElementUnit(this.value,'+activity+');"><option value="">-- Please Select --</option><option value="">--Select</option></select></td><td><input type="text" name="units[][value]" placeholder="" id="units_'+activity+'" class="form-control activity-unit validate" value="" id="" /></td><td><input type="text" name="units_cost[][value]" id="units_cost_'+activity+'" placeholder="" class="form-control activity-unit_cost validate" value="" id="" onkeypress="return isNumber(event); " onblur="getCalc('+activity+');" /></td><td><input type="text" name="quantity[][value]" id="quantity_'+activity+'" placeholder="" class="form-control activity-quantity validate" value="" onblur="getCalc('+activity+');"  onkeypress="return isNumber(event); " id="quantity_1" /></td><td><input type="text" name="inr[][value]" readonly id="inr_'+activity+'" onblur="getCalc('+activity+');" placeholder="" class="form-control activity-inr" value="" onkeypress="return isNumber(event); " /></td><td><textarea  name="remark[][value]" class="form-control remark_cls" id="remark" ></textarea></td><td></td></tr>');  
                        //var main_element_count=$(".main_element_count").val();
                        //getSubElement($("#main_element_id"+btn_id).val(),activity);
                        //alert('>'+i);
            
                        
                        //selvalue = document.getElementById("sub_sub_elements"+activity).options.item(i).value;
                        //alert('>'+selvalue);
                        //$("#sub_sub_elements"+activity).val(selvalue);

                        //var options = document.getElementById("sub_sub_elements"+activity).options;
                        //for (var i = 0; i < options.length; i++) {
                         // if (options[i].text == "Cab") {
                         //   options[i].selected = true;
                         //   break;
                         // }
                        //}

                   }
                   $('.'+btn).html(resp[0]);
                   
                   var btn_id=btn;
                   var activity=id;
                   var selvalue;
                   //alert(resp[1]);
                   var ii;
                   for(i=1;i<resp[1];i++)
                   {
                     //btn_id++;
                     activity++;
                     selvalue = document.getElementById("sub_sub_elements"+activity).options.item(i).value;
                     //alert('>'+selvalue);
                     $("#sub_sub_elements"+activity).val(selvalue);
                     $("#sub_elements"+activity).val(selvalue);
                     
                     getSubElementUnit(selvalue,activity);
                   }
                   getCalc();
                   
                   $('#preloader-loader').css("display", "none");
                   
             }
       });
      }
      
      function getSubElementUnit(val,id)
      {
          getCSRFToken();
        // alert(val+'>'+id)
       $.ajax({
                 url: "<?php echo base_url('webmanager/nefs/getSubElementUnit'); ?>",
                 type: 'POST',
                 dataType: "text",
                 //async:false,
                 data: { 'val':val,'<?php echo $this->security->get_csrf_token_name(); ?>':$('#<?php echo $this->security->get_csrf_token_name(); ?>').val() },
                 success: function (response) {
                  //alert(response);
                   $('#units_'+id).val(response);
                   
                   
             }
       });
      }
      
      function getCalc(idoftextbox)
      {
       var units_cost=$("#units_cost_"+idoftextbox).val();
       //alert(units_cost);
       var quantity=$("#quantity_"+idoftextbox).val();
       //alert(quantity);
        $("#inr_"+idoftextbox).val(units_cost*quantity);

        var rowcount = parseInt($('#tbody-activity tr').length);

        var tot=0;
        var inr;
        for(i=0;i<rowcount;i++){
            inr = $("#inr_"+i).val();
            
            if(inr!='')
            { 
               tot = parseInt(tot) + parseInt(inr); 
               
            }
        }
        
        $('#totamt').html(tot);
      }
      
</script>
<style>
   .frmSearch {border: 1px solid #a8d4b1;background-color: #c6f7d0;margin: 2px 0px;padding:40px;border-radius:4px;}
   #country-list{float:left;list-style:none;margin-top:-3px;padding:0;width:190px;position: absolute;}
   #country-list li{padding: 10px; background: #f0f0f0; border-bottom: #bbb9b9 1px solid;}
   #country-list li:hover{background:#ece3d2;cursor: pointer;}
   #search-box{padding: 10px;border: #a8d4b1 1px solid;border-radius:4px;}

#preloader-loader {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 9999;
    overflow: hidden;
    background: rgba(0,0,0,0.5);
}
#preloader-loader:before {
    content: "";
    position: fixed;
    top: calc(50% - 30px);
    left: calc(50% - 30px);
    border: 6px solid #f2f2f2;
    border-top: 6px solid #c80032;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    -webkit-animation: animate-preloader 1s linear infinite;
    animation: animate-preloader 1s linear infinite;
}
select.activity-subelement {
  /* for Firefox */
  -moz-appearance: none;
  /* for Safari, Chrome, Opera */
  -webkit-appearance: none;
}

/* for IE10 */
select.activity-subelement::-ms-expand {
  display: none;
}
</style>