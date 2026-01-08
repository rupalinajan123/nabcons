<div class="content-wrapper" style="min-height: 946px;">
<!-- Content Header (Page header) -->
<section class="content-header p-3">
   <h1>
      <?php echo $page_title; ?>
      <div style="float:right; padding:2px;">
         <a target="_blank" href="<?php echo base_url(); ?>webmanager/master_rate_card/index/view"><button class="btn bg-info margin">Master Rate Card</button></a>
         <a  href="<?php echo $module_url_path; ?>"><button class="btn bg-info margin">Back</button></a>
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
               <? $this->load->view('admin/layout/admin_alert') ?>
               <div class="card card-primary card-outline">
                  <div class="card-body">
                     <div class="box-body">
                        <div id="content-div"></div>
                        <div id="alert-message" ></div>
                        <form method="post" enctype="multipart/form-data" id="costing-form" name="costing_form" action="<?php echo $module_url_path; ?>/save_main_sub_elements">
                           <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                           
                           <div class="form-group">
                              <label for="exampleInputEmail1">
                             <?php echo $module_title; ?> Elements <font color="red">*</font>
                              </label>
                              <input type="text" style="width:50%" name="main_element" id="main_element" value="" class="form-control main_element validate" required="">
                           </div>
                           <div id="div-activity">
                              <table id="activity-table" class="table table-bordered table-striped">
                                 <thead>
                                    <tr>
                                       <th>Sr. No.</th>
                                       <th>Sub Elements </th>
                                       <th>Unit</th>
                                       <th>Action</th>
                                    </tr>
                                 </thead>
                                 <tbody id="tbody-activity">
                                    <tr>
                                       <td>
                                          <input type="hidden" name="hidden_id[][value]" value="<?php if(!empty($record) && $record[0]['id'] >0){ echo $record[0]['id'];}else{echo 0;} ?>">
                                          1
                                       </td>
                                       <td>
                                          <input type="text" name="subelements[][value]" placeholder="" class="form-control subelements validate" value="<?php echo set_value('', (!empty($record) && array_key_exists('sub_elements',$record[0])) ? $record[0]['sub_elements'] : '')?>" required="" /> 
                                       </td>
                                       <td>
                                          <input type="text" name="unit[][value]" placeholder="" class="form-control unit validate" value="<?php echo set_value('', (!empty($record) && array_key_exists('unit',$record[0])) ? $record[0]['unit'] : '')?>" required=""/> 
                                       </td>
                                       <td><button type="button" class="btn btn-success btn-sm" id="add-activitycostingschedule" value="1"><i class="fa fa-plus"></i></button></td>
                                    </tr>
                                  
                                 </tbody>
                              </table>
                           </div>
                           <div class="box-footer">
                              <input type="submit" class="btn btn-primary sub_but" name="submit"  value="Submit" id="btn_submit">
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
</section>
</div>
<script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>
<script>
   $( document ).ready(function() {
     
       $('#add-activitycostingschedule').click(function(){
   			var is_valid = true;  
   			var rowcount = parseInt($('#tbody-activity tr').length);			
   			var deliverable = rowcount+1;
   			var classArr = ["main_element","subelements","unit"];
   			 
   			is_valid = validate_field(classArr); 			
   		 	
   			var activity = parseInt($('#tbody-activity button:last').attr('value')); // increment variable for activity
   			  
   			
   			if(is_valid){
   				$('#div-activity .error').remove();// remove error
   				//$("#alert-message .error").remove(); 					 
   				activity++; 
   				$('#tbody-activity').append('<tr id="activityrow-'+activity+'"><td>'+deliverable+'</td><td><input type="text" name="subelements[][value]" placeholder="" class="form-control subelements validate" value="<?php echo set_value('', (!empty($record) && array_key_exists('subelements',$record[0])) ? $record[0]['subelements'] : '')?>" required="" /></td><td><input type="text" name="unit[][value]" placeholder="" class="form-control unit validate" value="<?php echo set_value('', (!empty($record) && array_key_exists('unit',$record[0])) ? $record[0]['unit'] : '')?>" required="" /><td><button type="button" id="activityrow_'+activity+'" class="btn btn-danger btn_remove" value="'+activity+'"><i class="fa fa-minus"></i></button></td></tr>');  
   			}
   		});
   
   
   });
</script>