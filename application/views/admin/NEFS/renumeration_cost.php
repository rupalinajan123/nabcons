<?php 

  $short_duration_array = array("CN" => "Concept Note", "DPR" => "DPR", "S" => "Surveys", "OTM" => "One Time Monitoring/ Evaluation Studies", "FS" => "Feasibility Study", "CB" => "Capacity Building /exposure visits/ Training Program", "O" => "Others");

  $long_duration_array = array("PMC" => "PMC", "PMA" => "PMA", "PMU" => "PMU", "CM" => "Concurrent Monitoring", "E" => "Evaluation", "T" => "TSA /CTSA/RSA", "U" => "Unit based projects /Verification", "MH" => "Manpower Hiring", "OTH" => "Others");

?>

<?php 
$tot=0;
if(isset($activity_chart) && !empty($activity_chart) && !empty($staff_loading_chart_details)) {
            //print_r($staff_loading_chart_info);
            //print_r($staff_loading_chart_details); ?>
              <form role="form" method="post" id="add_project_chart_loading_staff_form">
               <input type="hidden" name="project_id" value="<?php echo $project_id; ?>">  
               <input type="hidden" id="<?php echo $this->security->get_csrf_token_name(); ?>" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">



       <div class="mainDiv">
        <table id="activity-table" class="table table-bordered table-striped">
      <thead>
        <tr>
         
          <th style="display: none;">Main Objective <span style="color:red">*</span></th>
          <th>Type of Professional <span style="color:red">*</span></th>
          <th style="display: none;">Name <span style="color:red">*</span></th>
          <th>Position <span style="color:red">*</span></th>
          <th style="display: none;">Work Type <span style="color:red">*</span></th>
          <th>Unit <span style="color:red">*</span></th>
          <th>Quantity <span style="color:red">*</span></th>
          <th>Rate <span style="color:red">*</span></th>
          <th style="display: block;">Annual Increament(%) </th>
          <th>Total <span style="color:red">*</span></th>
          
        </tr>
      </thead>
      <tbody id="tbody-activity">
        <?php
                $mainobj='';
                  if(isset($activity_chart) && !empty($activity_chart)) { ?>
                  
                    <?php foreach($activity_chart as $chart){
                        if(!empty($staff_loading_chart_details)){

                    foreach ($staff_loading_chart_details as $key => $value) { 
                        
                    if($chart['main_objective']==$value['main_objective'] or empty($value['main_objective'])){
                     

                    //=======	
                    $totPayment=0;
					
					$end_data = date('Y-m-d',strtotime(' + '.$value['total'].' '.$value['unit']));

						$unit = $value['unit'];
						$qty = $value['total'];
						$rate = $value['rate'];
						$annual_increament = $value['annual_increament'];


						$ts1 = strtotime(date('Y-m-d'));
            $ts2 = strtotime($end_data);

            $year1 = date('Y', $ts1);
            $year2 = date('Y', $ts2);

            $month1 = date('m', $ts1);
            $month2 = date('m', $ts2);

            $months = (($year2 - $year1) * 12) + ($month2 - $month1);

            //echo '>>'.$months;exit;
            $monthsalaryinc=0;
            for($i=0;$i<$months;$i++)
            {
              if ($i % 12 == 0 && $i!=0) 
              {
                $salaryinc = $rate/100*$annual_increament;
                $monthsalaryinc = $salaryinc/12;
              }
              $totPayment = $monthsalaryinc+$totPayment;
            }
          
          $totPayment = $totPayment+$rate;
          $totPayment = round($totPayment); 
          $tot= $tot + $totPayment; 
          $tot = round($tot); //

                    //=======
                    //$tot= $tot + $value['tot']; 

            ?>
                <tr class="mydiv<?=$key?>">
                  <td style="display: none;">
                    <?php 
                    
                    if($value['main_objective']!=$mainobj)
                    {
                    ?>
                              <select class="form-control"  disabled>
                                <?
                                foreach($main_objective_array as $res) 
                        {
                          ?>
                          <option value="<?php echo $res['id']?>" <? if($value['main_objective']==$res['id']) echo 'selected'; ?>><?php echo $res['name']?></option>
                          <?
                        } 
                                ?>
                                
                              </select>
                              <input type="hidden" name="main_objective[]" value="<?=$value['main_objective']?>">
                            
                    <?php }else{?>
                      <input type="hidden" name="main_objective[]" value="<?=$value['main_objective']?>">
                    <? }?>




        
          </td>
          
          <td>
            
                  <select class="form-control type_cls"  disabled title="<?php echo $value['type']?>">
                                <option value="">-- Please Select --</option>
                                <option value="key_official" <?php if($value['type'] == 'key_official') { echo 'selected'; } ?> >Key Official</option>
                                <option value="non_key_official" <?php if($value['type'] == 'non_key_official') { echo 'selected'; } ?>>Non-Key Official</option>
                                <option value="agency" <?php if($value['type'] == 'agency') { echo 'selected'; } ?>>Agency</option>
                                
                    </select>
                    <input type="hidden" name="type[]" value="<?=$value['type']?>">
                    <input type="hidden" name="staff_loading_id[]" value="<?=$value['id']?>">
                  <span class="error-red"><?php echo form_error('type'); ?></span>
                            
          </td>
          <td style="display: none;">
                              <input readonly="" type="text" name="name[]" class="form-control name_cls" placeholder="Enter Name" value="<?php echo $value['name'] ?>" title="<?php echo $value['name']?>">
                              <span class="error-red"><?php echo form_error('name'); ?></span>
                            
          </td>
          <td>
            
                              <input type="text" readonly="" name="position[]" class="form-control position_cls" placeholder="Enter Position" value="<?php echo $value['position'] ?>" title="<?php echo $value['position']?>">
                              <span class="error-red"><?php echo form_error('position'); ?></span>
                            
          </td>
          <td style="display: none;">
            
                <select class="form-control work_type_cls" name="work_type[]" id="workType0">
                                <option value="">-- Please Select --</option>
                                <option value="home" <?php if($value['work_type'] == 'home') { echo 'selected'; } ?> >Desk</option>
                                <option value="field" <?php if($value['work_type'] == 'field') { echo 'selected'; } ?> >Field</option>
                  </select>
                              <span class="error-red"><?php echo form_error('work_type'); ?></span>
                            
          </td>
          <td>
            
                <select class="form-control unit_cls"  id="unit<?=$key?>" disabled="">
                                    <option value="">-- Please Select --</option>
                                    <option value="day" <?php if($value['unit'] == 'day') { echo 'selected'; } ?>>Day</option>
                                    <option value="month" <?php if($value['unit'] == 'month') { echo 'selected'; } ?>>Month</option>
                                    <option value="week" <?php if($value['unit'] == 'week') { echo 'selected'; } ?>>Week</option>
                                    <option value="year" <?php if($value['unit'] == 'year') { echo 'selected'; } ?>>Year</option>
                                    <option value="lump sum" <?php if($value['unit'] == 'lump sum') { echo 'selected'; } ?>>Lump Sum</option>
                                  </select>
                                  <input type="hidden" name="unit[]" value="<?=$value['unit']?>">
                                  <span class="error-red"><?php echo form_error('unit'); ?></span>
                            
          </td>
          <td>
            
                <input readonly="" type="text" name="qty[]" class="form-control qty_cls" id="qty<?=$key?>" value="<?php echo $value['total'] ?>" onkeypress="return isNumber(event); ">
                <span class="error-red"><?php echo form_error('total[]'); ?></span>
                            
          </td>
          <td>
            
                <input  type="text" value="<?php echo round($value['rate']) ?>" onkeypress="return isNumber(event); "  name="rate[]" class="form-control rate_cls" id="rate<?=$key?>" onchange="calculate_tot(this.value,<?=$key?>);" >
                           
          </td>
          
          <td style="display: block;">
            
                <input <?php if($value['unit'] == 'lump sum') { echo 'readonly'; } ?>  type="text" value="<?php if($value['unit'] == 'lump sum') echo 0;else echo round($value['annual_increament']); ?>" onkeypress="return isNumber(event); "  name="annual_increament[]" class="form-control annual_increament_cls" id="annual_increament<?=$key?>" onchange="calculate_tot(this.value,<?=$key?>);" >
                           
          </td>
          
          <td>
            <input type="text" readonly="" class="form-control total_cls" name="total[]" value="<?php echo $totPayment ?>" id="total<?=$key?>">
          </td>
        </tr>  
      
                    
                    
                    
                      
                       
                      
                    <?php 
                    
                    } } }
                    else
                    {
                        ?>
                        <!--<tr class="mydiv<?=$chart['main_objective']?>">
                          <td>
                            
                            <select class="form-control" disabled>
                            <?
                            foreach($main_objective_array as $res) 
                            {
                              ?>
                              <option value="<?php echo $res['id']?>" <? if($chart['main_objective']==$res['id']) echo 'selected';?>><?php echo $res['name']?></option>
                              <?
                            } 
                                    ?>
                                    
                                  </select>
                          <input type="hidden" name="main_objective[]" value="<?=$chart['main_objective']?>">
                                

                       </td>
                       <td>
                          
                            <select class="form-control type_cls" name="type[]">
                                    <option value="">-- Please Select --</option>
                                    <option value="key_official">Key Official</option>
                                    <option value="non_key_official">Non-Key Official</option>
                                    <option value="agency">Agency</option>
                            </select>
                            <span class="error-red"><?php echo form_error('type'); ?></span>
                                

                       </td> 
                       <td>
                        
                              <input type="text" name="name[]" class="form-control name_cls" placeholder="Enter Name">
                              <span class="error-red"><?php echo form_error('name'); ?></span>
                                
                       </td> 
                       <td>
                         
                                  <input type="text" name="position[]" class="form-control position_cls" placeholder="Enter Position">
                                  <span class="error-red"><?php echo form_error('position'); ?></span>
                        

                       </td> 
                       <td>
                         
                                  <select class="form-control work_type_cls" name="work_type[]" id="workType0">
                                    <option value="">-- Please Select --</option>
                                    <option value="home">Desk</option>
                                    <option value="field">Field</option>
                                  </select>
                                  <span class="error-red"><?php echo form_error('work_type'); ?></span>
                                
                       </td> 
                       <td>
                         
                                 <select class="form-control unit_cls" name="unit[]" id="unit">
                                    <option value="">-- Please Select --</option>
                                    <option value="day">Day</option>
                                    <option value="month">Month</option>
                                    <option value="week" >Week</option>
                                    <option value="year">Year</option>
                                  </select>
                                  <span class="error-red"><?php echo form_error('unit'); ?></span>
                               
                       </td> 
                       <td>
                         
                                  <input type="text" name="total[]" class="form-control total_cls" id="total" onkeypress="return isNumber(event); ">
                                  <span class="error-red"><?php echo form_error('total[]'); ?></span>
                            
                       </td> 
                       <td>
                        
                                  <textarea name="remark[]" class="form-control remark_cls" id="remark"  ></textarea>
                                
                       </td> 
                      
                       <td>
                         
                          
                                <button type="button" class="btn btn-success addNewBtn" onclick="addNewBtn(<?=$chart['main_objective']?>,<?=$chart['main_objective']?>)"><i class="fa fa-plus"></i></button>
                    
                       </td>
                      
                       </tr>-->
                          
                       
                        <?
                    }
                    
                    }?>

              </tbody>
              <tfoot>
            <tr>
               <td><b>Total</b></td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
               <td style=""></td>
               <td><span id="totamt"><?=$tot?></span></td>
               
               
            </tr>
         </tfoot>
    </table>      
                    
                <!--<div class="row mt-3">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="exampleInputEmail1">Total Days (Desk) <font color="red">*</font></label>
                      <input type="text" name="total_days_home" class="form-control" id="totalHomeDays" placeholder="Enter Total Days (Desk)" readonly="readonly" value="<?php if(isset($staff_loading_chart_info[0]['total_days_home'])) { echo $staff_loading_chart_info[0]['total_days_home']; } ?>" >
                      <span class="error-red"><?php echo form_error('total_days_home'); ?></span>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="exampleInputEmail1">Total Days (Field) <font color="red">*</font></label>
                      <input type="text" name="total_days_field" class="form-control" id="totalFieldDays" placeholder="Enter Total Days (Field)" readonly="readonly" value="<?php if(isset($staff_loading_chart_info[0]['total_days_field'])) { echo $staff_loading_chart_info[0]['total_days_field']; } ?>" >
                      <span class="error-red"><?php echo form_error('total_days_field'); ?></span>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="exampleInputEmail1">Remuneration <font color="red">*</font></label>
                      <input type="text" name="renumeration" class="form-control" placeholder="Enter Renumeration" value="<?php if(isset($staff_loading_chart_info[0]['renumeration'])) { echo $staff_loading_chart_info[0]['renumeration']; } ?>" >
                      <span class="error-red"><?php echo form_error('renumeration'); ?></span>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="exampleInputEmail1">Remarks </label>
                      <input type="text" name="remarks" class="form-control" placeholder="Enter Remarks" value="<?php if(isset($staff_loading_chart_info[0]['remarks'])) { echo $staff_loading_chart_info[0]['remarks']; } ?>" >
                      <span class="error-red"><?php echo form_error('remarks'); ?></span>
                    </div>
                  </div>
                </div>-->
                    
                    
                    
                  <?php } else { ?>
                  
                  <!--<div class="card card-primary p-4">
                        <div class="row">
                          <div class="col-md-4">
                            <div class="form-group">
                              <label for="exampleInputEmail1">Main Objective <font color="red">*</font></label>
                              <select class="form-control" name="type[]">
                                <?
                                foreach($main_objective_array as $res) 
                        {
                          ?>
                          <option value="<?php echo $res['id']?>"><?php echo $res['name']?></option>
                          <?
                        } 
                                ?>
                                
                              </select>
                              <span class="error-red"><?php echo form_error('type'); ?></span>
                            </div>
                          </div>
                        </div>
                    </div>
                  
                    <div class="card card-primary p-4">
                        <div class="row">
                          <div class="col-md-4">
                            <div class="form-group">
                              <label for="exampleInputEmail1">Type of Professional <font color="red">*</font></label>
                              <select class="form-control type_cls" name="type[]">
                                <option value="">-- Please Select --</option>
                                <option value="key_official">Key Official</option>
                                <option value="non_key_official">Non-Key Official</option>
                              </select>
                              <span class="error-red"><?php echo form_error('type'); ?></span>
                            </div>
                          </div>
                          <div class="col-md-4">
                            <div class="form-group">
                              <label for="exampleInputEmail1">Name</label>
                              <input type="text" name="name[]" class="form-control name_cls" placeholder="Enter Name">
                              <span class="error-red"><?php echo form_error('name'); ?></span>
                            </div>
                          </div>
                          <div class="col-md-4">
                            <div class="form-group">
                              <label for="exampleInputEmail1">Position <font color="red">*</font></label>
                              <input type="text" name="position[]" class="form-control position_cls" placeholder="Enter Position">
                              <span class="error-red"><?php echo form_error('position'); ?></span>
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-md-4">
                            <div class="form-group">
                              <label for="exampleInputEmail1">Work Type <font color="red">*</font></label>
                              <select class="form-control work_type_cls" name="work_type[]" id="workType0">
                                <option value="">-- Please Select --</option>
                                <option value="home">Desk</option>
                                <option value="field">Field</option>
                              </select>
                              <span class="error-red"><?php echo form_error('work_type'); ?></span>
                            </div>
                          </div>
                          <div class="col-md-4">
                            <div class="form-group">
                              <label for="exampleInputEmail1">From Date <font color="red">*</font></label>
                              <input type="date" name="from_date[]" class="form-control fdate_cls" id="fromDate0" onchange="get_days_new(0)">
                              <span class="error-red"><?php echo form_error('from_date[]'); ?></span>
                            </div>
                          </div>
                          <div class="col-md-4">
                            <div class="form-group">
                              <label for="exampleInputEmail1">To Date <font color="red">*</font></label>
                              <input type="date" name="to_date[]" class="form-control todate_cls" id="toDate0" onchange="get_days_new(0)">
                              <span class="error-red"><?php echo form_error('to_date[]'); ?></span>
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-md-4">
                            <div class="form-group">
                              <label for="exampleInputEmail1">Days (Desk)<font color="red">*</font></label>
                              <input type="text" name="days_home[]" class="form-control" id="homeDays0"  readonly="readonly">
                            </div>
                          </div>
                          <div class="col-md-4">
                            <div class="form-group">
                              <label for="exampleInputEmail1">Days (Field) <font color="red">*</font></label>
                              <input type="text" name="days_field[]" class="form-control" id="fieldDays0" readonly="readonly">
                            </div>
                          </div>
                        </div>
                      </div>
                      
                    <div class="mydiv0"></div>
                      <div class="col-md-12 " >
                            <button type="button" class="btn btn-success addNewBtn" onclick="addNewBtn(0)">Add New2</button>
                        </div>  
                      
                <div class="row mt-3">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="exampleInputEmail1">Total Days (Desk) <font color="red">*</font></label>
                      <input type="text" name="total_days_home" class="form-control" id="totalHomeDays" placeholder="Enter Total Days (Desk)" readonly="readonly" value="<?php if(isset($staff_loading_chart_info[0]['total_days_home'])) { echo $staff_loading_chart_info[0]['total_days_home']; } ?>" >
                      <span class="error-red"><?php echo form_error('total_days_home'); ?></span>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="exampleInputEmail1">Total Days (Field) <font color="red">*</font></label>
                      <input type="text" name="total_days_field" class="form-control" id="totalFieldDays" placeholder="Enter Total Days (Field)" readonly="readonly" value="<?php if(isset($staff_loading_chart_info[0]['total_days_field'])) { echo $staff_loading_chart_info[0]['total_days_field']; } ?>" >
                      <span class="error-red"><?php echo form_error('total_days_field'); ?></span>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="exampleInputEmail1">Remuneration <font color="red">*</font></label>
                      <input type="text" name="renumeration" class="form-control" placeholder="Enter Renumeration" value="<?php if(isset($staff_loading_chart_info[0]['renumeration'])) { echo $staff_loading_chart_info[0]['renumeration']; } ?>" >
                      <span class="error-red"><?php echo form_error('renumeration'); ?></span>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="exampleInputEmail1">Remarks </label>
                      <input type="text" name="remarks" class="form-control" placeholder="Enter Remarks" value="<?php if(isset($staff_loading_chart_info[0]['remarks'])) { echo $staff_loading_chart_info[0]['remarks']; } ?>" >
                      <span class="error-red"><?php echo form_error('remarks'); ?></span>
                    </div>
                  </div>
                </div>-->
                  <?php } ?>

                </div>
                <div class="col-md-12">
                  <!--<?php if(empty($staff_loading_chart_info)) { ?>
                    <button type="button" class="btn btn-success addNewBtn">Add New</button>
                  <?php } ?>-->
                </div>
                <!--<div class="row mt-3">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="exampleInputEmail1">Total Days (Desk) <font color="red">*</font></label>
                      <input type="text" name="total_days_home" class="form-control" id="totalHomeDays" placeholder="Enter Total Days (Desk)" readonly="readonly" value="<?php if(isset($staff_loading_chart_info[0]['total_days_home'])) { echo $staff_loading_chart_info[0]['total_days_home']; } ?>" >
                      <span class="error-red"><?php echo form_error('total_days_home'); ?></span>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="exampleInputEmail1">Total Days (Field) <font color="red">*</font></label>
                      <input type="text" name="total_days_field" class="form-control" id="totalFieldDays" placeholder="Enter Total Days (Field)" readonly="readonly" value="<?php if(isset($staff_loading_chart_info[0]['total_days_field'])) { echo $staff_loading_chart_info[0]['total_days_field']; } ?>" >
                      <span class="error-red"><?php echo form_error('total_days_field'); ?></span>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="exampleInputEmail1">Remuneration <font color="red">*</font></label>
                      <input type="text" name="renumeration" class="form-control" placeholder="Enter Renumeration" value="<?php if(isset($staff_loading_chart_info[0]['renumeration'])) { echo $staff_loading_chart_info[0]['renumeration']; } ?>" >
                      <span class="error-red"><?php echo form_error('renumeration'); ?></span>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="exampleInputEmail1">Remarks </label>
                      <input type="text" name="remarks" class="form-control" placeholder="Enter Remarks" value="<?php if(isset($staff_loading_chart_info[0]['remarks'])) { echo $staff_loading_chart_info[0]['remarks']; } ?>" >
                      <span class="error-red"><?php echo form_error('remarks'); ?></span>
                    </div>
                  </div>
                </div>-->

                <div class="box-footer">
                  <?php //if(empty($staff_loading_chart_info)) { ?>
                  <?php if(isset($activity_chart) && !empty($activity_chart)) { ?>
                  <?php if($arr_data[0]['vertical_status']!='Approve'){?>
                    <button type="submit" class="btn btn-primary sub_but" name="submit" id="btn_submit" value="submit" onclick="return validation()">Submit</button>
                  <?php } ?>
                  <?php } ?>
                </div>
              </form>
          <? }?>
      







              
         <!--    </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</div> -->

<script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>

<script type="text/javascript">

function addNewBtn(id,main_objective){
    //alert(id);
      var newId = 1;
      var dateId = 1;
      var divInfo='';
      idx= id+50;

     var divInfo = '<tr class="mydiv'+idx+'"><td><input type="hidden" name="main_objective[]" value="'+main_objective+'"></td><td><select class="form-control type_cls" name="type[]"><option value="">-- Please Select --</option><option value="key_official">Key Official</option><option value="non_key_official">Non-Key Official</option><option value="agency">Agency</option></select><span class="error-red"><?php echo form_error('type'); ?></span></td><td><input type="text" name="name[]" class="form-control name_cls" placeholder="Enter Name"><span class="error-red"><?php echo form_error('name'); ?></span></td><td><input type="text" name="position[]" class="form-control position_cls" placeholder="Enter Position"><span class="error-red"><?php echo form_error('position'); ?></span></td><td><select class="form-control work_type_cls" name="work_type[]" id="workType0"><option value="">-- Please Select --</option><option value="home">Desk</option><option value="field">Field</option></select><span class="error-red"><?php echo form_error('work_type'); ?></span></td><td><select class="form-control unit_cls" name="unit[]" id="unit"><option value="">-- Please Select --</option><option value="day">Day</option><option value="month">Month</option><option value="week" >Week</option><option value="year">Year</option></select><span class="error-red"><?php echo form_error('work_type'); ?></span></td><td><input type="text" name="total[]" class="form-control total_cls" id="total" onkeypress="return isNumber(event); "><span class="error-red"><?php echo form_error('total[]'); ?></span></td><td><textarea name="remark[]" class="form-control remark_cls" id="remark"  ></textarea></td><td><button type="button" id="mydiv'+idx+'" class="btn btn-danger removeBtn"><i class="fa fa-minus"></i></button></td></tr>';

    //alert(divInfo);

    var classArr = ["type_cls","position_cls","work_type_cls","unit_cls","total_cls","rate_cls"];
    var is_valid = validate_field(classArr);
    
    if(is_valid){
      $('.mydiv'+id).after(divInfo);
    }
    
    newId++;
    dateId++;
  }

  function validation()
  {
    var classArr = ["type_cls","position_cls","work_type_cls","unit_cls","total_cls","rate_cls"];
    var is_valid = validate_field(classArr);
    
    if(is_valid)
    {
      return true;
    }
    else
    {
      return false;
    } 
  }

$(document).ready(function () {
  var newId = 1;
  var dateId = 1;

   
  /*$(document).on('click', '.addNewBtn', function(){
  
  
    var divInfo = '<div class="card card-primary p-4"><div class="row"><div class="col-md-4"><div class="form-group"><label for="exampleInputEmail1">Type of Professional <font color="red">*</font></label><select class="form-control type_cls" name="type[]"><option value="">-- Please Select --</option><option value="key_official">Key Official</option><option value="non_key_official">Non-Key Official</option></select><span class="error-red"><?php echo form_error('type'); ?></span></div></div><div class="col-md-4"><div class="form-group"><label for="exampleInputEmail1">Name</label><input type="text" name="name[]" class="form-control name_cls" placeholder="Enter Name"><span class="error-red"><?php echo form_error('name'); ?></span></div></div><div class="col-md-4"><div class="form-group"><label for="exampleInputEmail1">Position <font color="red">*</font></label><input type="text" name="position[]" class="form-control position_cls" placeholder="Enter Position"><span class="error-red"><?php echo form_error('position'); ?></span></div></div></div><div class="row"><div class="col-md-4"><div class="form-group"><label for="exampleInputEmail1">Work Type <font color="red">*</font></label><select class="form-control work_type_cls" name="work_type[]" id="workType'+newId+'"><option value="">-- Please Select --</option><option value="home">Desk</option><option value="field">Field</option></select><span class="error-red"><?php echo form_error('work_type'); ?></span></div></div><div class="col-md-4"><div class="form-group"><label for="exampleInputEmail1">From Date <font color="red">*</font></label><input type="date" name="from_date[]" class="form-control fdate_cls" id="fromDate'+dateId+'" onchange="get_days_new('+dateId+')"><span class="error-red"><?php echo form_error('from_date[]'); ?></span></div></div><div class="col-md-4"><div class="form-group"><label for="exampleInputEmail1">To Date <font color="red">*</font></label><input type="date" name="to_date[]" class="form-control todate_cls" id="toDate'+dateId+'" onchange="get_days_new('+dateId+')"><span class="error-red"><?php echo form_error('to_date[]'); ?></span></div></div></div><div class="row"><div class="col-md-4"><div class="form-group"><label for="exampleInputEmail1">Days (Desk)<font color="red">*</font></label><input type="text" name="days_home[]" class="form-control" id="homeDays'+newId+'" readonly="readonly"></div></div><div class="col-md-4"><div class="form-group"><label for="exampleInputEmail1">Days (Field) <font color="red">*</font></label><input type="text" name="days_field[]" class="form-control" id="fieldDays'+newId+'" readonly="readonly"></div></div><div class="col-md-4 pt-4 text-right"><button type="button" class="btn btn-danger removeBtn">Remove</button></div></div></div>';

    //$('.mainDiv').append(divInfo);

    //$('#fromDate'+dateId).attr('min', minDate);
    //$('#toDate'+dateId).attr('min', minDate);

    var classArr = ["type_cls","name_cls","position_cls","work_type_cls","fdate_cls","todate_cls"];
    var is_valid = validate_field(classArr);
    
    if(is_valid){
      $('.mydiv'+id).insertBefore(divInfo);
    }
    
    newId++;
    dateId++;
  
  });*/



  $(document).on('click', '.removeBtn', function(){
   // $(this).parents().eq(2).remove();
   // newId--;
    //dateId--;
    //var btn_id = $(this).attr('id');
    //$('.'+btn_id+'').remove();
    $(this).closest('tr').remove() 
  });

  /*$(document).on('click', '#btn_submit', function(){
    var classArr = ["type_cls","name_cls","position_cls","work_type_cls","fdate_cls","todate_cls"];
    var is_valid = validate_field(classArr);
    
    if(is_valid){
      $('.mainDiv').append(divInfo);
    }
  });*/


  $('#add_project_chart_loading_staff_form').validate({
    rules: {

        total_days_home: {
            required: true,
        },
        total_days_field: {
            required: true,
        },
        renumeration: {
            required: true,
        },
    },
    messages: {
        total_days_home: {
            required: "Please Enter Total Days Desk",
        },
        total_days_field: {
            required: "Please Enter Total Days Field",
        },
        renumeration: {
            required: "Please Enter Renumeration",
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
});

function get_days_new(dateId)
{

  var fromdate = $('#fromDate'+dateId).val();
  var todate = $('#toDate'+dateId).val();

  if(fromdate != ''){
   $('#toDate0').attr('min', fromdate);
  }

  if(fromdate != '' && todate != '')
  {
    if(fromdate <= todate)
    {
      var type_of_work = $('#workType'+dateId).val();
      if(type_of_work == 'home')
      {
        var actualDays = daysBetween(fromdate, todate)

        function treatAsUTC(date) {
          var result = new Date(date);
          result.setMinutes(result.getMinutes() - result.getTimezoneOffset());
          return result;
        }

        function daysBetween(startDate, endDate) {
            var millisecondsPerDay = 24 * 60 * 60 * 1000;
            return (treatAsUTC(endDate) - treatAsUTC(startDate)) / millisecondsPerDay;
        }
        $('#homeDays'+dateId).val(actualDays);
        $('#fieldDays'+dateId).val('0');
        
        var previousHomeValue = $('#totalHomeDays').val();
        if(previousHomeValue > 0)
        {
          actualDays = parseInt(actualDays) + parseInt(previousHomeValue);
        }
        $('#totalHomeDays').val(actualDays);
        var total_field_days_value = $('#totalFieldDays').val();
        if(total_field_days_value == '')
        {
          $('#totalFieldDays').val('0');
        }

      }
      if(type_of_work == 'field')
      {
        var actualDays = daysBetween(fromdate, todate)

        function treatAsUTC(date) {
          var result = new Date(date);
          result.setMinutes(result.getMinutes() - result.getTimezoneOffset());
          return result;
        }

        function daysBetween(startDate, endDate) {
            var millisecondsPerDay = 24 * 60 * 60 * 1000;
            return (treatAsUTC(endDate) - treatAsUTC(startDate)) / millisecondsPerDay;
        }
        $('#homeDays'+dateId).val('0');
        $('#fieldDays'+dateId).val(actualDays);

        var previousFieldValue = $('#totalFieldDays').val();
        if(previousFieldValue > 0)
        {
          actualDays = parseInt(actualDays) + parseInt(previousFieldValue);
        }
        $('#totalFieldDays').val(actualDays);
        var total_home_days_value = $('#totalHomeDays').val();
        if(total_home_days_value == '')
        {
          $('#totalHomeDays').val('0');
        } 
      }
      
    }
    else {
      alert('Please Select Greater To Date than From Date');
    }
  }    
}


function calculate_tot(val,id)
{
  getCSRFToken();

  var unit = $('#unit'+id).val();
  var qty = $('#qty'+id).val();
  var rate = $('#rate'+id).val();
  var annual_increament = $('#annual_increament'+id).val();
  var amt = qty*rate;

  $.ajax({
	    type: "POST",
	    async:false,
	    url: "<?php echo base_url('webmanager/nefs/annual_increament_salary/'); ?>",
	    //data:'keyword='+$(this).val(),
	    data: { 'qty': qty, 'rate':rate, 'unit':unit, 'annual_increament': annual_increament,'<?php echo $this->security->get_csrf_token_name(); ?>':$('#<?php echo $this->security->get_csrf_token_name(); ?>').val() } ,
	    beforeSend: function(){
	      
	    },
	    success: function(data){
	    	//alert(data);
	    	
	      $('#total'+id).val(data);
	    }
	    });
  //$('#total'+id).val(amt);

  var rowcount = parseInt($('#tbody-activity tr').length);

        var tot=0;
        var inr;
        for(i=0;i<rowcount;i++){
            inr = $("#total"+i).val();
            
            if(inr!='')
            { 
               tot = parseInt(tot) + parseInt(inr); 
               
            }
        }
        
        $('#totamt').html(tot);

        getCSRFToken();

}
/*function getCalc(idoftextbox)
      {
       var units_cost=$("#units_cost_"+idoftextbox).val();
       //alert(units_cost);
       var quantity=$("#quantity_"+idoftextbox).val();
       //alert(quantity);
        $("#inr_"+idoftextbox).val(units_cost*quantity);

        
      }*/
</script>