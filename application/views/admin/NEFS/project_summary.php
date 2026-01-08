<?php if(!empty($renum)) { 
                  $renum_total =  $renum[0]['total']; 
                  $renum_weightage = '';
                } elseif(!empty($project_summ_info)) { 
                  $explode = explode('|',$project_summ_info[0]['renumeration']);
                  $renum_total =  $explode[0];
                  $renum_weightage =  $explode[1];
                }else{
                  $renum_total =  '';
                  $renum_weightage = '';
                } 
				
?>

<?php if(!empty($reimb)) { 
                  $reimb_total =  $reimb[0]['total_cost']; 
                  $reimb_weightage = '';
                } elseif(!empty($project_summ_info)) { 
                    $explode = explode('|',$project_summ_info[0]['reimbursable']);
                    $reimb_total =  $explode[0];
                    $reimb_weightage =  $explode[1];
                }else{
                  $reimb_total =  '';
                  $reimb_weightage = '';
                } ?>
<?php if(!empty($misc)) { 
                  $misc_total =  $misc[0]['total_cost']; 
                  $misc_weightage = '';
                } elseif(!empty($project_summ_info)) { 
                    $explode = explode('|',$project_summ_info[0]['miscellaneous']);
                    $misc_total =  $explode[0];
                    $misc_weightage =  $explode[1];
                }else{
                  $misc_total =  '';
                  $misc_weightage = '';
                } ?>


<?php 
			$basic_total = 0;
			$basic_total += ($renum_total)?$renum_total:0;
			$basic_total += ($reimb_total)?$reimb_total:0;
			$basic_total += ($misc_total)?$misc_total:0;
			
			$renum_weightage = 	($basic_total > 0)?round(($renum_total*100)/$basic_total,2):"";	
			$reimb_weightage = 	($basic_total > 0)?round(($reimb_total*100)/$basic_total,2):"";	
			$misc_weightage = 	($basic_total > 0)?round(($misc_total*100)/$basic_total,2):"";	
			?>
  <form action="<?php echo base_url(); ?>webmanager/nefs/project_summary/<?php echo $project_id;?>" method="post" enctype="multipart/form-data">
            
    <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

     <input type="hidden"  name="project_id" class="form-control" id="project_id" value="<?php echo $project_id;?>">

        <div class="card card-primary">
          <div class="card-body">
            <?php if($arr_data[0]['vertical_status']=='Approve'){?>  
                <div style="float:right; padding:2px;">
                    <a href="#" onclick="copy_to_print()"><button class="btn bg-info margin">Print</button></a>
                </div>
            <?php }?>

            <div class="form-group row">
              <div class="col-md-4">
                <label for="perticular">Particular</label>
              </div>

              <div class="col-md-4">
                <label for="total_amt">Total Amount</label>
              </div>

              <div class="col-md-4">
                <label for="weightage">Weightage</label>
              </div>
            </div>

            <div class="form-group row">
              <div class="col-md-4">
                <label for="renumeration">Remuneration Cost</label>
              </div>
              
              <div class="col-md-4">
                <input type="text" class="form-control" name="renum_total_amt" id="renum_total_amt"  value="<?php echo set_value('renum_total_amt',$renum_total); ?>" onkeypress="return isNumber(event)" onchange="calculate_values()">
              </div>

              <div class="col-md-4">
                <input type="text" class="form-control" name="renum_weightage" id="renum_weightage" value="<?php echo set_value('renum_weightage',$renum_weightage); ?>"  onkeypress="return isNumber(event)" onchange="calculate_values()">
              </div>
            </div>

            <div class="form-group row">
              <div class="col-md-4">
                <label for="reimbursable">Reimbursable Cost</label>
              </div>
              
              <div class="col-md-4">
                <input type="text" class="form-control" name="reimb_total_amt" id="reimb_total_amt" value="<?php echo set_value('reimb_total_amt',$reimb_total); ?>" onkeypress="return isNumber(event)" onchange="calculate_values()">
              </div>

              <div class="col-md-4">
                <input type="text" class="form-control" name="reimb_weightage" id="reimb_weightage" value="<?php echo set_value('reimb_weightage',$reimb_weightage); ?>" onkeypress="return isNumber(event)" onchange="calculate_values()">
              </div>
            </div>

            <div class="form-group row">
              <div class="col-md-4">
                <label for="miscellaneous">Miscellaneous Cost</label>
              </div>

              
              <div class="col-md-4">
                <input type="text" class="form-control" name="misc_total_amt" id="misc_total_amt" value="<?php echo set_value('misc_total_amt',$misc_total); ?>" onkeypress="return isNumber(event)" onchange="calculate_values()">
              </div>

              <div class="col-md-4">
                <input type="text" class="form-control" name="misc_weightage" id="misc_weightage" value="<?php echo set_value('misc_weightage',$misc_weightage); ?>" onkeypress="return isNumber(event)" onchange="calculate_values()">
              </div>
            </div>
            
            <div class="form-group row">
              <div class="col-md-4">
                <label for="basic_total">Basic Total</label>
              </div> 
              <div class="col-md-4">
                <input type="text" class="form-control" name="basic_total_amt" id="basic_total_amt" value="<?php echo set_value('basic_total_amt',$basic_total); ?>" readonly="readonly">
              </div>

              <div class="col-md-2">
                <label for="contingency_percent">Contingency<span style="color:red">*</span></label>
              <div class="input-group">
                <input type="text" class="form-control" name="contingency_percent" id="contingency_percent" value="<?php echo set_value('contingency_percent', (isset($project_summ_info) && array_key_exists('contingency_percent',$project_summ_info[0])) ? $project_summ_info[0]['contingency_percent'] : '') ?>" onchange="calculate_contingency()" placeholder="Contingency %">
                <div class="input-group-addon">%</div>
                <?php /*?><span class="error"><?php echo form_error('contingency_percent'); ?></span><?php */?>
                </div>
              </div>
              <div class="col-md-2">
                <label for="institutional_percent">Institutional<span style="color:red">*</span></label>      
              <div class="input-group">
                <input type="text" class="form-control" name="institutional_percent" id="institutional_percent" value="<?php echo set_value('institutional_percent', (isset($project_summ_info) && array_key_exists('institutional_percent',$project_summ_info[0])) ? $project_summ_info[0]['institutional_percent'] : '') ?>"  onchange="calculate_institutional()" placeholder="Institutional %">
                <div class="input-group-addon">%</div>
               <?php /*?> <span class="error"><?php echo form_error('institutional_percent'); ?></span><?php */?>
                </div>
              </div>
            </div>

            <div class="form-group row">
              <div class="col-md-4">
                <label for="contingency">Contingency</label>
              </div>

              <div class="col-md-4">
                <input type="text" class="form-control" name="cont_total_amt" id="cont_total_amt" value="<?php echo set_value('cont_total_amt', (isset($project_summ_info) && array_key_exists('contingency_total',$project_summ_info[0])) ? $project_summ_info[0]['contingency_total'] : '') ?>" readonly="readonly">
              </div>

              <div class="col-md-4">
                <input type="text" class="form-control" name="cont_weightage" id="cont_weightage" value="<?php echo set_value('cont_weightage', (isset($project_summ_info) && array_key_exists('contingency_weightage',$project_summ_info[0])) ? $project_summ_info[0]['contingency_weightage'] : '') ?>" readonly="readonly">
              </div>
            </div>

            <div class="form-group row">
              <div class="col-md-4">
                <label for="institutional">Institutional</label>
              </div>

              <div class="col-md-4">
                <input type="text" class="form-control" name="inst_total_amt" id="inst_total_amt" value="<?php echo set_value('inst_total_amt', (isset($project_summ_info) && array_key_exists('institutional_total',$project_summ_info[0])) ? $project_summ_info[0]['institutional_total'] : '') ?>" readonly="readonly">
              </div>

              <div class="col-md-4">
                <input type="text" class="form-control" name="inst_weightage" id="inst_weightage" value="<?php echo set_value('inst_weightage', (isset($project_summ_info) && array_key_exists('institutional_weightage',$project_summ_info[0])) ? $project_summ_info[0]['institutional_weightage'] : '') ?>" readonly="readonly">
              </div>
            </div>

            <!-- <div class="form-group row">
              <div class="col-md-4">
                <label for="total_amt">Total Amount</label>
              </div>

              <div class="col-md-4">
                <input type="text" class="form-control" name="total_amt" id="total_amt" value="" onkeypress="return isNumber(event)">
              </div>

              <div class="col-md-4">
                <input type="text" class="form-control" name="total_weightage" id="total_weightage" value="" onkeypress="return isNumber(event)" >
              </div>
            </div> 

            <div class="form-group row">
              <div class="col-md-4">
                <label for="weightage">Weightage</label>
              </div>

              <div class="col-md-4">
                <input type="text" class="form-control" name="weightage_amt" id="weightage_amt" value="" onkeypress="return isNumber(event)">
              </div>

              <div class="col-md-4">
                <input type="text" class="form-control" name="weightage" id="weightage" value="" onkeypress="return isNumber(event)">
              </div>
            </div>-->

            <div class="form-group row grant-total">
              <div class="col-md-4">
                <label for="grand_total">Grand Total</label>
              </div>

              <div class="col-md-4">
                <input type="text" class="form-control" name="grand_total" id="grand_total" value="" onkeypress="return isNumber(event)" readonly="readonly">
              </div>

              <div class="col-md-4">
                <input type="text" class="form-control" name="grand_weightage" id="grand_weightage" value="" onkeypress="return isNumber(event)" readonly="readonly">
              </div>
            </div>
            
            <div class="form-group row">
              <div class="col-md-4">
                <label for="grand_total">GST(%)<span style="color:red">*</span></label>
              </div>

              <div class="col-md-4">
                <input type="text" class="form-control" autocomplete="off" name="grand_total_gst" id="grand_total_gst" value="<?php echo set_value('grand_total_gst', (isset($project_summ_info) && array_key_exists('grand_total_gst',$project_summ_info[0])) ? $project_summ_info[0]['grand_total_gst'] : '') ?>" onkeypress="return isNumber(event)" onchange="total_gst()" >
              </div>

              <div class="col-md-4">
                <input type="hidden" class="form-control" autocomplete="off" name="grand_weightage_gst" id="grand_weightage_gst" value="<?php echo 0; //echo set_value('grand_weightage_gst', (isset($project_summ_info) && array_key_exists('grand_weightage_gst',$project_summ_info[0])) ? $project_summ_info[0]['grand_weightage_gst'] : '') ?>" onkeypress="return isNumber(event)" onchange="total_gst()">
              </div>
            </div>
            
            <div class="form-group row">
              <div class="col-md-4">
                <label for="grand_total">Grand Total With GST</label>
              </div>

              <div class="col-md-4">
                <input type="text" class="form-control" name="grand_total_with_gst" id="grand_total_with_gst" value="" onkeypress="return isNumber(event)" readonly="readonly">
              </div>

              <div class="col-md-4">
                <input type="hidden" class="form-control" name="grand_weightage_with_gst" id="grand_weightage_with_gst" value="" onkeypress="return isNumber(event)" readonly="readonly">
              </div>
            </div>

            <div class="form-group row">
              <div class="col-md-4">
                <label for="Remark">Remarks</label>
              </div>

              <div class="col-md-8">
                <input type="text" class="form-control" placeholder="Add Remark" name="remark" id="remark" value="<?php if(!empty($project_summ_info)) echo $project_summ_info[0]['remark']; ?>">
              </div>
            </div>

          <div class="box-footer">
            <?php if($arr_data[0]['vertical_status']!='Approve'){?>
            <?php if($arr_data[0]['final_submit']=='0'){?>
           <button type="submit" class="btn btn-success sub_but" name="save_as_draft" id="add_tender" value="save_as_draft">Save as Draft</button>
           <?php }?>
           <!--<input type="submit" class="btn btn-primary sub_but" name="submit"  value="submit" id="btn_submit">-->
           <button type="submit" class="btn btn-primary sub_but" name="submit" id="btn_submit" value="submit">Final Submit</button>
           <?php }?>
          </div>

        </div><!--card-body-->
      </div><!--card-primary-->

  </form>

  <script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>

  <script type="text/javascript">
    $(document).ready(function() {
      /*calculate_total();
      calculate_weightage();*/
	  calculate_values();
    });
	
	function roundToTwo(num) {    
		return +(Math.round(num + "e+2")  + "e-2");
	}

    function calculate_values()
    {
      var renum = Number($('#renum_total_amt').val());
      var reimb = Number($('#reimb_total_amt').val());
      var misc  = Number($('#misc_total_amt').val());
      var cont  = Number($('#cont_total_amt').val());
      var inst  = Number($('#inst_total_amt').val());

      var inst  = 0;
     
	  var basic_total = 0;
	  var basic_total = renum + reimb + misc;
	  $('#basic_total_amt').val(roundToTwo(basic_total));
	  
	  var grand_total = 0;  
	  grand_total = basic_total + cont + inst; 
      $('#grand_total').val(roundToTwo(grand_total)); 
	  
	  	var renumeration_weightage = 0;  
		if(basic_total){
			var renumeration_weightage = (renum*100)/grand_total; 
		} 		 
		 $('#renum_weightage').val(roundToTwo(renumeration_weightage));
		 
		 
		 var reimb_weightage = 0;  
		 if(basic_total){
			var reimb_weightage = (reimb*100)/grand_total; 
		 } 
		 $('#reimb_weightage').val(roundToTwo(reimb_weightage));
		 
		 var misc_weightage = 0;  
		 if(basic_total){
			var misc_weightage = (misc*100)/grand_total; 
		 } 		 
		 $('#misc_weightage').val(roundToTwo(misc_weightage)); 	
		 
		 var contingency_weightage = 0; 
		 if(grand_total){
			var contingency_weightage = (cont*100)/grand_total; 
		}
		$('#cont_weightage').val(roundToTwo(contingency_weightage)); 
		
		var institutional_weightage = 0; 
		if(grand_total){
			//var institutional_weightage = (inst*100)/grand_total; 
		} 		 
		//$('#inst_weightage').val(roundToTwo(institutional_weightage));  
		 
		var total_weightage = renumeration_weightage + reimb_weightage + misc_weightage + contingency_weightage + institutional_weightage;
		  $('#grand_weightage').val(roundToTwo(total_weightage));		 
		    
		total_gst(); 
    }

     
	function calculate_contingency(){      
		var contingency_percent = Number($('#contingency_percent').val());
		var basic_total = Number($('#basic_total_amt').val()); 
		var contingency_total = 0;
		var contingency_weightage = 0; 
		if(basic_total && contingency_percent){
			var contingency_total = (basic_total*contingency_percent)/100; 
		} 
		$('#cont_total_amt').val(roundToTwo(contingency_total)); 
		calculate_values(); 
	}
	
	function calculate_institutional(){   
		var institutional_percent = Number($('#institutional_percent').val());
		var basic_total = Number($('#basic_total_amt').val());
    var contingency_total_amount = Number($('#cont_total_amt').val());
    var final_total = basic_total + contingency_total_amount;
		var institutional_total = 0;
		var institutional_weightage = 0; 
		if(basic_total && institutional_percent){
			var institutional_total = (final_total*institutional_percent)/100;
		} 
		$('#inst_total_amt').val(roundToTwo(institutional_total)); 

    //=======
    var inst_weightage = (100*institutional_percent)/100;
    $('#inst_weightage').val(roundToTwo(inst_weightage)); 

    //=======
		//calculate_values(); 
	}
	
	function total_gst()
	{
	    var grand_total_gst = Number($('#grand_total_gst').val());
		var grand_weightage_gst = Number($('#grand_weightage_gst').val());
		
		if(grand_total_gst!='')
		{
		    var gtot = Number($('#grand_total').val())/100*grand_total_gst;
		    gtot = gtot + Number($('#grand_total').val());
		    $('#grand_total_with_gst').val(roundToTwo(gtot));
		}
		else if(grand_total_gst==0)
		{
		    $('#grand_total_with_gst').val(Number($('#grand_total').val()));
		}
		//===========
		if(grand_weightage_gst!='')
		{
		    var wtot = Number($('#grand_weightage').val())/100*grand_weightage_gst;
		    wtot = wtot + Number($('#grand_weightage').val());
		    $('#grand_weightage_with_gst').val(roundToTwo(wtot));
		}
		else if(grand_weightage_gst==0)
		{
		    $('#grand_weightage_with_gst').val(Number($('#grand_weightage').val()));
		}
		
	}
	
	function copy_to_print()
        {
        	var prtContent = document.getElementById("print_summary");
    		var WinPrint = window.open('', '_blank', 'left=0,top=0,width=1500,height=1500,toolbar=0,scrollbars=0,status=0,visible=none');
    		WinPrint.document.write(prtContent.innerHTML);
    		WinPrint.document.close();
   		    WinPrint.focus();
    		WinPrint.print(false);
    		WinPrint.close(); 
    		
        }
	
</script>
<!----print preview------------>

<?php
        $pro_html='';
        $summary_html='';
	    
	    $proj_data = $this->master_model->getRecords('nabcons_projects',array('id'=>$project_id));
	    $short_duration_array = array("CN" => "Concept Note", "DPR" => "DPR", "S" => "Surveys", "OTM" => "One Time Monitoring/ Evaluation Studies", "FS" => "Feasibility Study", "CB" => "Capacity Building /exposure visits/ Training Program", "O" => "Others");
        $long_duration_array = array("PMC" => "PMC", "PMA" => "PMA", "PMU" => "PMU", "CM" => "Concurrent Monitoring", "E" => "Evaluation", "T" => "TSA /CTSA/RSA", "U" => "Unit based projects /Verification", "MH" => "Manpower Hiring", "OTH" => "Others");
        $other_details = '';
        if($proj_data[0]['type']=='short')
        {
          if(array_key_exists($proj_data[0]['duration_details'],$short_duration_array))
          {
            $other_details = $short_duration_array[$proj_data[0]['duration_details']];
          }
        }
        if($proj_data[0]['type']=='long')
        {
          if(array_key_exists($proj_data[0]['duration_details'],$long_duration_array))
          {
            $other_details = $long_duration_array[$proj_data[0]['duration_details']];
          }
        }
        if($other_details == 'Others')
        {
          $other_details = $proj_data[0]['other_duration_details'];
        }
	    
	    $pro_html.= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <table border="0" width="100%" style="background-color:#f6f6f6; border: 1px solid black;border-collapse: collapse;padding: 3px;">
                            <tr>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Project Name</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Project Type</b></td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Nature of Project</b> </td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Date</b></td>
                                </tr>';
                                
                                $pro_html.= '<tr>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$proj_data[0]['name'].'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.ucfirst($proj_data[0]['type']).'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$other_details.'</td>
                                    <td style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.date('d-m-Y',strtotime($proj_data[0]['created_at'])).'</td>
                                </tr>'; 
                                
                                
        $pro_html.= '</table></p>'; 


        //summary
		$summary_html.='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <table border="0" width="100%" style="background-color:#f6f6f6;border: 1px solid black;border-collapse: collapse;padding: 3px;">';

		
        
		$logs_data = $this->master_model->getRecords('nabcons_nefs_projectsumm',array('project_id'=>$project_id));
        
		foreach($logs_data as $row)
		{
		    $renumeration = explode('|',$row['renumeration']);
		    $reimbursable = explode('|',$row['reimbursable']);
		    $miscellaneous = explode('|',$row['miscellaneous']);
		    $basic_total = $renumeration[0]+$reimbursable[0]+$miscellaneous[0];
		    
		    $contingency = explode('|',$row['contingency']);
		    $institutional = explode('|',$row['institutional']);
		    
		    $grand_total = explode('|',$row['grand_total']);
		    
		    $grand_total_final = $grand_total[0]/100*$row['grand_total_gst'];
		    
		    $grand_total_final = $grand_total[0]+$grand_total_final;
		    $grand_total_final = number_format($grand_total_final, 2, '.', '');
			
			$summary_html.= '
			                    <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Particular</b></td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Total Amount</b></td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;"><b>Weightage</b></td>
                                </tr>
			                    <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">Remuneration Cost</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$renumeration[0].'</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$renumeration[1].'</td>
                                </tr>
                                <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">Reimbursable Cost</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$reimbursable[0].'</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$reimbursable[1].'</td>
                                </tr>
                                <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">Miscellaneous Cost</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$miscellaneous[0].'</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$miscellaneous[1].'</td>
                                </tr>
                                <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">Basic Total</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$basic_total.'</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">Contingency: '.$row['contingency_percent'].'%<br>Institutional: '.$row['institutional_percent'].'%</td>
                                </tr>
                                <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">Contingency</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$contingency[0].'</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$contingency[1].'</td>
                                </tr>
                                <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">Institutional</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$institutional[0].'</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$institutional[1].'</td>
                                </tr>
                                <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">Grand Total</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$grand_total[0].'</td>
                                    <td width="30%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$grand_total[1].'</td>
                                </tr>
                                <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">GST %</td>
                                    <td colspan="2" width="60%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['grand_total_gst'].'</td>
                                </tr>
                                <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">Grand Total With GST</td>
                                    <td colspan="2" width="60%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$grand_total_final.'</td>
                                </tr>
                                <tr>
                                    <td width="40%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">Remarks</td>
                                    <td colspan="2" width="60%" style="border: 1px solid black;border-collapse: collapse;padding: 3px;">'.$row['remark'].'</td>
                                </tr>
                                '; 
			
		}
		
		$summary_html.= '</table></p>';
        
        
        $layout = '<div class="row" id="print_summary" style="display:none;">
        <span id="filpath"></span>
      <table border="0" cellpadding="0" cellspacing="0" class="body" style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%; ">
      <tr>
        <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;">&nbsp;</td>
        <td class="container" style="font-family: sans-serif; font-size: 14px; vertical-align: top; display: block; Margin: 0 auto;  padding: 10px; ">
          <div class="content" style="box-sizing: border-box; display: block; Margin: 0 auto; max-width: 1000px; padding: 10px;">
            <table border="0" class="main" style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%; background: #ffffff; border-radius: 3px;">
              <tr>
              <td width="50%"><img src="'.base_url().'assets/admin/images/logo.png" alt="Logo" width="300px" height="70px" /></td>
              <td width="50%" style="text-align:center;">
                <b style="color: #293a4a; font-size: 16px;">Project - '.$proj_data[0]['name'].'</b>
            </td> 
              </tr>
              <tr>
                <td colspan="2" style="color: #293a4a;text-align: right;"><hr style="border-bottom:solid #293a4a;"></td>
              </tr>
              <tr>
                <td colspan="2">
                  <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <b>Project Details</b>
                          </p>
                        '.$pro_html.'
                </td>
              </tr>
              <tr>
                <td colspan="2" class="wrapper" style="font-family: sans-serif; font-size: 14px; vertical-align: top; box-sizing: border-box; ">
                  <table border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;">
                    <tr>
                      <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;">
                      <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            &nbsp;
                          </p>
                        <p style="font-family: sans-serif; font-size: 16px; font-weight: normal; margin: 0; Margin-bottom: 15px;">
                            <b>Project Summary</b>
                          </p>
                        '.$summary_html.'
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
          </div>
        </td>
        <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;">&nbsp;</td>
      </tr>
    </table>
    </div>';
    echo $layout;
?>



  


