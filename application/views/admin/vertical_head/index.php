<div class="content-wrapper" style="min-height: 946px;">


  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
        <?php echo 'Vertical Head'; ?>
        <div style="float:right; padding:2px;">
          <a  href="<?php echo $module_url_path; ?>module_setting"><button class="btn bg-info margin">Module Settings</button></a>
        </div>
    </h1> 
</section>
<!-- Content Header (Page header) -->


<!-- Main content -->
<section class="content">
 <div class="container-fluid">
  <div class="row">
    <!-- left column -->
    <div class="col-md-12">
      <!-- general form elements -->
      <div class="card card-primary card-outline">
       
        <?php $this->load->view('admin/layout/admin_alert'); ?>
        
        <div class="card-body table-responsive">
         

            
          <div class="card card-primary p-3">
             <!--<form method="post" id="assignForm" onsubmit="return validateForm()">-->
             <form role="form" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
              
              <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" id="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>"> 
                
                <table id="" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>No.</th>
                        <th>Vertical</th>
                        <th>Vertical Head <span style="color:red">*</span></th>
                        <th>Vertical Maker
                        (<span class="text-danger">Note: Enter employee id separated by comma</span>)
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                     <?php  
                     $i=1;
                     foreach($corpo_dept_data as $data) 
                     { 
                       ?>
                       <tr>
                        <td><?php echo $i; ?></td>
                        
                        <td>
                            <input type="hidden" name="department<?php echo $data["id"];?>" id="department<?php echo $data["id"];?>" value="<?php echo $data["id"];?>"><?php echo $data["title"];  ?>
                            <span class="text-danger" id="department_error<?php echo $data["id"];?>" style="display:none"></span>
                        </td>
                        <td>
                            <input type="text" onblur="assign_vertical_head(this.value,<?php echo $data["id"];?>)" name="assign_vertical_head<?php echo $data["id"];?>" id="assign_vertical_head<?php echo $data["id"];?>" class="form-control"  placeholder="Assign Employee" value="<?php echo $data["vertical_head"];?>" >
                            <span class="text-danger" id="assign_vertical_head_error<?php echo $data["id"];?>" style="display:none"></span>
                            <?php
                            $str = '';
                            if($data['vertical_head']!='')
                            {
                                $emp_nm = $this->master_model->getRecords("nabcons_employee_master",array('emp_id'=>$data['vertical_head']));
                                $str = $emp_nm[0]['full_name'];
                            }
                            ?>
                            <input type="text" name="assign_vertical_head_name<?php echo $data["id"];?>" class="form-control assign_vertical_head_name<?php echo $data["id"];?>" placeholder="Employee Name" value="<?php echo $str; ?>" readonly>
                        </td>
                        <td>
                            <input type="text" onblur="assign_vertical_maker(this.value,<?php echo $data["id"];?>)"  name="assign_vertical_maker<?php echo $data["id"];?>" id="assign_vertical_maker<?php echo $data["id"];?>" class="form-control"  placeholder="Assign Employee" value="<?php echo $data["vertical_maker"];?>" >
                             <span class="text-danger" id="assign_vertical_maker_error<?php echo $data["id"];?>" style="display:none"></span>
                             <?php 
                             $str = '';
                             if($data['vertical_maker']!=''){
                             $vertical_maker=$data['vertical_maker'];
		                     $vertical_maker = explode(',',$vertical_maker);
		                     $vertical_maker = implode('","',$vertical_maker);
		                     $this->db->where('emp_id in ("'.$vertical_maker.'") ');
                             $arr_data = $this->master_model->getRecords("nabcons_employee_master");
                             
                                if(!empty($arr_data))
                        		{
                        		    $k=0;
                        		    foreach($arr_data as $str_arr)
                        		    {
                        		        if($k==0)
                        		        {
                        		            $str.= $str_arr['full_name'];
                        		        }
                        		        else
                        		        {
                        			        $str.= ', '.$str_arr['full_name'];
                        		        }
                        		        $k++;
                        		    }
                        		}
                            }
                             ?>
                             <input type="text" name="assign_vertical_maker_name<?php echo $data["id"];?>" class="form-control assign_vertical_maker_name<?php echo $data["id"];?>" placeholder="Employee Name" value="<?php echo $str;?>" readonly>
                        </td>
                      </tr>
                      <?php $i++; } ?>
                    </tfoot>
                  </table>
                
                <div class="row">
                <div class="col-md-12">
                    
                        <input type="submit" name="submit" class="btn btn-success" value="Submit">
                        
                        <a href="<?php echo base_url(); ?>webmanager/employee_master/user_directory" class="btn btn-primary" target="_blank"><b>Search Employee</b></a><!--/1/office--->
                </div>
              </div>
            </form>
          </div>
          
        </div>
      </div>
    </div>
  </div>
</section>
</div>

<script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>

 <script>
function validateForm() 
{
    getCSRFToken();
    
    var flag=true;
    
    <?php foreach($corpo_dept_data as $data) 
    { ?>
    
    $('#department_error<?php echo $data["id"];?>').hide();
    $('#assign_vertical_head_error<?php echo $data["id"];?>').hide();
    $('#assign_vertical_maker_error<?php echo $data["id"];?>').hide();
    
  var department = $('#department<?php echo $data["id"];?>').val();
  if (department == '' || department ==null) 
  {
    
    $('#department_error<?php echo $data["id"];?>').text('Please Select Vertical');
    //$( "#department<?php echo $data["id"];?>" ).focus();
    $('#department_error<?php echo $data["id"];?>').show();
    //return false;
    flag=false;
  }
  
  var assign_employee = $('#assign_vertical_head<?php echo $data["id"];?>').val();
  if (assign_employee == '' || assign_employee ==null) 
  {
    
    $('#assign_vertical_head_error<?php echo $data["id"];?>').text('Please Assign for Review');
    //$( "#assign_vertical_head<?php echo $data["id"];?>" ).focus();
    $('#assign_vertical_head_error<?php echo $data["id"];?>').show();
    //return false;
    flag=false;
  }
  
  /*var assign_maker = $('#assign_vertical_maker<?php //echo $data["id"];?>').val();
  if (assign_maker == '' || assign_maker ==null) 
  {
    
    $('#assign_vertical_maker_error<?php //echo $data["id"];?>').text('Please Assign Vetical Maker');
    //$( "#assign_vertical_maker<?php //echo $data["id"];?>" ).focus();
    $('#assign_vertical_maker_error<?php //echo $data["id"];?>').show();
    //return false;
    flag=false;
  }*/
  
  <?php }?>
  
  return flag;

}

//$( "#assign_vertical_head" ).change(function()
function assign_vertical_head(val,id)
{
    getCSRFToken();
    var emp_id = val;
   
    if( emp_id != ''){
        $.ajax({
            url: ""+site_path+"webmanager/vertical_head/get_employee",
            method: 'POST',
            async:false,
            data :  {emp_id:emp_id,'<?php echo $this->security->get_csrf_token_name(); ?>':$('#<?php echo $this->security->get_csrf_token_name(); ?>').val()},
            beforeSend: function(){
                       $('#preloader-loader').css("display", "block");
                     },
            success: function(response){
                
               if(response!='' &&  response !='error')
               {
                  $('.assign_vertical_head_name'+id).val(response);
                  $('#assign_vertical_head_error'+id).hide();
               }
               else
               {
                  $("#assign_vertical_head"+id).val("");
                  $('.assign_vertical_head_name'+id).val('No data found ');
                  $('#assign_vertical_head_error'+id).hide();
               }
               
            },
            complete: function(){
                              $('#preloader-loader').css("display", "none");
                      },
        })
    }
    else
    {
        $('.assign_vertical_head_name'+id).val('');
    }
}

//$( "#assign_vertical_maker" ).change(function()
function assign_vertical_maker(val,id)
{
    getCSRFToken();
    var emp_id = val;
   
    if( emp_id != ''){
        $.ajax({
            url: ""+site_path+"webmanager/vertical_head/get_employee_multiple",
            method: 'POST',
            async:false,
            data :  {emp_id:emp_id,'<?php echo $this->security->get_csrf_token_name(); ?>':$('#<?php echo $this->security->get_csrf_token_name(); ?>').val()},
            beforeSend: function(){
                       $('#preloader-loader').css("display", "block");
                     },
            success: function(response){
                
                var resp = response.split('***');
                
               if(resp[0]!='' &&  resp[0] !='error')
               {
                   $("#assign_vertical_maker"+id).val(resp[1]);
                  $('.assign_vertical_maker_name'+id).val(resp[0]);
                  $('#assign_vertical_maker_error'+id).hide();
               }
               else
               {
                  $("#assign_vertical_maker"+id).val("");
                  $('.assign_vertical_maker_name'+id).val('No data found ');
                  $('#assign_vertical_maker_error'+id).hide();
               }
               
            },
            complete: function(){
                              $('#preloader-loader').css("display", "none");
                      },
        })
    }
    else
    {
        $('.assign_vertical_maker_name'+id).val('');
    }
}


</script>