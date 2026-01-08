  <?php 

  $short_duration_array = array("CN" => "Concept Note", "DPR" => "DPR", "S" => "Surveys", "OTM" => "One Time Monitoring/ Evaluation Studies", "FS" => "Feasibility Study", "CB" => "Capacity Building /exposure visits/ Training Program", "O" => "Others");

  $long_duration_array = array("PMC" => "PMC", "PMA" => "PMA", "PMU" => "PMU", "CM" => "Concurrent Monitoring", "E" => "Evaluation", "T" => "TSA /CTSA/RSA", "U" => "Unit based projects /Verification", "MH" => "Manpower Hiring", "OTH" => "Others");
?>

<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
      <?php echo $module_title; ?>
      <div style="float:right; padding:2px;">
        <a  href="<?php echo $module_url_path; ?>/add/"><button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp;Add <?php echo $module_title; ?></button></a>
      </div>
    </h1>
  </section>

  <span class="clearfix"> </span>
  <?php $back = $this->uri->segment(3);?>
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="card card-primary card-outline">


            <div class="card-body table-responsive" style="overflow:hidden;">

              <?php $this->load->view('admin/layout/admin_alert'); ?>
              <?php  if(count($project_info) > 0 ) 
              { ?>
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>Sr. No</th>
                      <th>Project ID</th>
                      <th>Project Name</th>
                      <th>project Type</th>
                      <th>Nature of Project</th>
                      <th>Created Date</th>
                      <!--<th>Status</th>-->
                      <th>Status</th>
                      <th width="22%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                   <?php  
                   $i=1; 
                   foreach($project_info as $project) 
                   { 

                    $created_at_after3months = date('Y-m-d',strtotime('+3 months '.$project['created_at']));
                    //echo $created_at_after3months;exit;
                       //conditions started 
                       //or $this->session->userdata('nabcons_user_role')=='Admin'
                       if($project['created_by']==$this->session->userdata('nabcons_id') 
                       or (in_array($project['dept'],$assign_idepartments) and $project['final_submit']=="1") or 
                       ($project['dept']==$current_dept and $project['vertical_status']=="Approve" and $created_at_after3months<=date('Y-m-d')) )
                       {
                       
                    ?>
                     <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo 'NP'.$project['id'] ?></td>
                      <td><?php echo $project['name']; ?></td>
                      <td><?php echo $project['type']; ?></td>
                      <?php 
                        $other_details = '';
                        if($project['type']=='short')
                        {
                          if(array_key_exists($project['duration_details'],$short_duration_array))
                          {
                            $other_details = $short_duration_array[$project['duration_details']];
                          }
                        }
                        if($project['type']=='long')
                        {
                          if(array_key_exists($project['duration_details'],$long_duration_array))
                          {
                            $other_details = $long_duration_array[$project['duration_details']];
                          }
                        }
                      ?>
                      <?php 
                        if($other_details == 'Others')
                        {
                          $other_details = $project['other_duration_details'];
                        }
                      ?>
                      <td><?php echo $other_details; ?></td>
                      <!--<td>
                        <?php 
                        //if($project['status']=="1"){ ?>
                          <a href="<?php //echo $module_url_path ?>/change_status/<?php //echo $project['id'].'/'.$project['status']; ?>"><button class="btn btn-success btn-sm">Active </button> </a>
                        <?php //}
                      //  else if($project['status']=="0"){ ?>
                          <a href="<?php //echo $module_url_path ?>/change_status/<?php //echo $project['id'].'/'.$project['status']; ?>"><button class="btn btn-danger btn-sm">Block</button> </a>
                      <?php // } ?>
                      </td>-->
                      
                      <td><?php echo date('d-m-Y',strtotime($project['created_at'])) ?></td>
                      
                       <td>
                           <?php  
                           //or ($this->session->userdata('nabcons_user_role')=='Admin' and $project['final_submit']=="1")
                           if((in_array($project['dept'],$assign_idepartments) and $project['final_submit']=="1") ){ 
                            ?>
                                <?php  if($project['vertical_status']=="Approve"){ ?>
                                <a href="javascript:void(0)"><button class="btn btn-success btn-sm">Approved </button> </a><?php }

                                else if($project['vertical_status']=="Reject"){ ?>

                                <a href="<?php echo $module_url_path ?>/changeStatus/<?php echo $project['id'].'/'.$project['vertical_status']; ?>"><button class="btn btn-danger btn-sm">Rejected</button> </a><?php }

                                else if($project['vertical_status']=="Pending"){ ?>

                                <a href="<?php echo $module_url_path ?>/changeStatus/<?php echo $project['id'].'/'.$project['vertical_status']; ?>"><button class="btn btn-info btn-sm">Pending</button> </a><?php }
                                ?>
                            <?php 
                               
                           }
                           //or $this->session->userdata('nabcons_user_role')=='Admin'
                           else if($project['created_by']==$this->session->userdata('nabcons_id')  or
                           ($project['dept']==$current_dept and $project['vertical_status']=="Approve"))
                            { 
                                if($project['final_submit']=="1")
                                {
                                    if($project['vertical_status']=="Approve")
                                    {
                                        echo 'Approved';
                                    }
                                    if($project['vertical_status']=="Reject")
                                    {
                                        echo 'Rejected';
                                    }
                                    if($project['vertical_status']=="Pending")
                                    {
                                        echo 'Pending';
                                    }
                                }
                            } 
                            ?> 
                            
                        </td>
                    
                      <td>
                          <?php if($project['vertical_status']!="Approve"){?>
                        <a href="<?php echo $module_url_path;?>/edit/<?php echo $project['id'];  ?>" ><button class="btn btn-success btn-sm">Edit</button></a>&nbsp;
                        <?php }else{?>
                        <a title="Download Excel" href="<?php echo base_url(); ?>webmanager/nefs/generate_excel/<?php echo $project['id'];  ?>"><i class="far fa-file-excel" style="font-size:20px"></i></a>&nbsp;
                        <a title="Download PDF" href="<?php echo base_url(); ?>webmanager/nefs/generate_pdf/<?php echo $project['id'];  ?>"><i class="far fa-file-pdf" style="font-size:20px"></i></a>&nbsp;
                        <?php }?>
                        <a href="<?php echo base_url('webmanager/nefs/index/'.$project['id']) ?>" class="btn btn-info btn-sm">Process</a>&nbsp;
                        <?php /*?><a href="<?php echo $module_url_path ?>/add_project_staff_loading_chart/<?php echo $project['id']; ?>" class="btn btn-secondary btn-sm">Staff Loading Chart</a><?*/?>
                        <a href="javascript:void(0)" onclick="copy_project(<?php echo $project['id']; ?>)" class="btn btn-secondary btn-sm">Copy Project</a>
                      </td>
                    </tr>
                    <?php
                     $i++;  }
                    ?>
                    <?php  } ?>
                  </tfoot>
                </table>
                <?php } else
                {echo '<div class="alert alert-danger alert-dismissable">
                <i class="fa fa-ban"></i>
                <b>Alert!</b>
                Sorry No records available
              </div>' ; } ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>
<script type="text/javascript">
function copy_project(id)
{
      
      swal({

                   title: "Are you sure ?",
                   text: "Do you really want to copy this project?",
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
                         window.location='<?php echo base_url() ?>webmanager/nefs/copy_project/'+id;
                     }
               });
      
}
  </script>