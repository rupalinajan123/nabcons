 <div class="card-body table-responsive" style="overflow:hidden;">

              <?php $this->load->view('admin/layout/admin_alert'); ?>
              <?php  if(count($record) > 0 ) 
              { ?>
                <table id="example" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th></th>
                      <th>Name</th>
                      <th>Designation</th>
                      <th>Email</th>
                      <th>Phone</th>
                      <!--<th>Intercom</th>-->
                       
                    </tr>
                  </thead>
                  <tbody id="user-accordion">
                   <?php  $i = 1;
                   foreach($record as $key => $val) { ?> 
                     <tr>
                     <td>
                     <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse<?php echo $key; ?>" aria-expanded="false">
                     <i class="fa fa-plus-circle text-success"></i>
                     </button>
                     </td>
                      <td>
                        <div id="accordion">
                        <?php echo $val['full_name']; ?>
                             
                          <div class="collapse" id="collapse<?php echo $key; ?>" data-parent="#accordion" style="">
                             <div class="card-body">
                             <div class="col-md-12">
                             	<div class="row">
                					     <div class="col-md-2">
                                    <?php if($val['photo'] != NULL){ ?>
                                  <img class="img-circle img-responsive" src="<?php echo base_url();?>assets/uploads/admin/user_image/<?php echo $val['photo']; ?>">
                                 <?php }else{ ?>
                                    <img class="img-circle img-responsive" src="<?php echo base_url();?>assets/uploads/admin/user_image/user_dummy.png">
                				          <?php } ?>
                                    </div>
                                   <div class="col-md-10 pl-4">
                                   <div class="row">
                                       <div class="col-md-5"><strong>Emp Id</strong></div>
                                       <div class="col-md-7"><?php echo ": ".$val['emp_id']; ?></div>
                                   </div>
                                    <div class="row">
                                       <div class="col-md-5"><strong>Office</strong></div>
                                       <div class="col-md-7"><?php echo ": ".$val['office_name']; ?></div>
                                   </div>
                                    <div class="row">
                                       <div class="col-md-5"><strong>Department</strong></div>
                                       <div class="col-md-7"><?php echo ": ".$val['department']; ?></div>
                                   </div>
                                    <div class="row">
                                       <div class="col-md-5"><strong>Designation</strong></div>
                                       <div class="col-md-7"><?php echo ": ".$val['designation']; ?></div>
                                   </div>
                                    <div class="row">
                                       <div class="col-md-5"><strong>Section</strong></div>
                                       <div class="col-md-7"><?php echo ": ".$val['section']; ?></div>
                                   </div>
                                    <div class="row">
                                       <div class="col-md-5"><strong>Location</strong></div>
                                       <div class="col-md-7"><?php echo ": ".$val['location']; ?></div>
                                   </div>
                                   <div class="row">
                                       <div class="col-md-5"><strong>Alternate Email</strong></div>
                                       <div class="col-md-7"><?php echo ": ".$val['email_alt']; ?></div>
                                   </div>
                                   <div class="row">
                                       <div class="col-md-5"><strong>Alternate Mobile No</strong></div>
                                       <div class="col-md-7"> <?php echo ": ".$val['mobile_alt']; ?></div>
                                   </div>
                                   
                                   
                                   
                                   </div>  
                                     
                                    
                                  
                                </div> 
                                </div>
                             </div>
                          </div>
                        </div>
                      </td>
                      <td><?php echo $val['designation']; ?></td>
                      <td><?php echo $val['email']; ?></td>
                      <td><?php echo $val['phone']; ?></td>
                      <!--<td><?php //echo $val['intercom_no']; ?></td>-->
                       
                    </tr>
                     
                    <?php $i++; }  ?>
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
 



<script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>
 
<script src="<?php echo base_url(); ?>assets/admin/js/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables -->
<script src="<?php echo base_url(); ?>assets/admin/js/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url(); ?>assets/admin/css/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo base_url(); ?>assets/admin/css/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo base_url(); ?>assets/admin/css/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo base_url(); ?>assets/admin/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<!-- <script src="<?php echo base_url(); ?>assets/admin/js/demo.js"></script> -->
<script src="<?php echo base_url(); ?>assets/admin/sweetalert/sweetalert.min.js"></script>
<!-- page script -->

<!--Client Side Validation-->
<script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.validate.min.js"></script>


<!-- File upload library -->
<script type="text/javascript" src="//ajax.googleapis.com/ajax/libs/jqueryui/1.10.2/jquery-ui.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/admin/plupload-2.3.6/js/plupload.full.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/admin/plupload-2.3.6/js/jquery.ui.plupload/jquery.ui.plupload.js"></script> 

<!-- date-range-picker -->
<script src="<?php echo base_url(); ?>assets/admin/daterangepicker/daterangepicker.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/admin/js/bootstrap-datetimepicker.js" charset="UTF-8"></script>
<!--NEFS script file-->
<script type="text/javascript" src="<?php echo base_url(); ?>assets/admin/js/nefs.js"></script>

<script>
$(document).ready(function() {
 $('#example').DataTable( {
      
 } );
} );
</script>
