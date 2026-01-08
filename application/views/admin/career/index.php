<?php $career_access = hasPermission(25); ?>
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
              <?php  if(count($arr_data) > 0 ) 
              { ?>
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th style="width: 1px;">No.</th>
                      <th style="width: 439px;">Career Title in English </th>
                      <th style="width: 55px;">Start Date</th>
                      <th style="width: 40px;">Document</th>
                      <th style="width: 20px;">Status</th>
                      <th class="career-action-md">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                   <?php  
                   $i=1; 
                   foreach($arr_data as $info) 
                   { 
                     ?>
                     <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php
                      echo isset($info['name_english'])&&$info['name_english']!=''?$info['name_english']:''; ?></td>
                  
                      
                      <td><?php  
                      echo isset($info['career_start_date'])&&$info['career_start_date']!=''?
                      $info['career_start_date']:'';
                      ?></td>
                     

                      <td>
                        <a href="<?php echo base_url(); ?>uploads/career/<?php echo $info['document']; ?>" target="_blank">View</a>
                        
                      </td>
                      <td> 
                          <?php if($career_access) { ?>
                            <?php if($info['is_approve'] == 'Pending') { ?>
                              <a href="<?php echo $module_url_path ?>/update_approval/<?php echo $info['id'].'/'.$info['is_approve']; ?>" onclick="return confirm_action(this,event,'Once you approve, you will not be able to revert again !')"><button class="btn btn-danger btn-sm">Approve</button> </a>
                              <?php } else { ?>
                        
                                <?php if($info['is_active']=="yes"){ ?>
                                <a href="<?php echo $module_url_path ?>/active_inactive/<?php echo $info['id'].'/'.$info['is_active']; ?>"><button class="btn btn-success btn-sm">Active </button> </a><?php }

                                else if($info['is_active']=="no"){ ?>

                                <a href="<?php echo $module_url_path ?>/active_inactive/<?php echo $info['id'].'/'.$info['is_active']; ?>"><button class="btn btn-danger btn-sm">Block</button> </a>
                              <?php } ?>
                            <?php } ?>  
                          <?php } else { ?>
                            <?php if($info['is_approve'] == 'Pending') { ?>
                            <button class="btn btn-danger btn-sm">Pending</button>
                            <?php } else { ?>
                              <button class="btn btn-success btn-sm">Approved</button>
                            <?php } ?>
                          <?php } ?>
                      </td>

                      <td>
                        <a href="<?php echo base_url();?>webmanager/careerdocument/document/<?php echo $info['id'];  ?>" ><button class="btn btn-info btn-sm">Documents</button></a>
                        <a href="<?php echo $module_url_path ?>/details/<?php echo $info['id']; ?>"><button class="btn btn-success btn-sm">Detail </button> </a>
                        <a href="<?php echo $module_url_path;?>/edit/<?php echo $info['id'];  ?>" ><button class="btn btn-success btn-sm">Edit</button></a>

                      <?php if($career_access) { ?>
                        <a href="<?php echo $module_url_path;?>/delete/<?php echo $info['id']?>" onclick="return confirm_action(this,event,'Do you really want to delete this record ?')" class="con_delete"><button class="btn btn-danger btn-sm">Delete</button></a>
                      <?php } ?>

                      </td>
                    </tr>
                    <?php $i++; } ?>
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
          <!-- /.box -->







        </div>
      </div>
      <!--/.col (left) -->
      <!-- right column -->

      <!--/.col (right) -->
    </div>
    <!-- /.row -->
  </section>
  <!-- /.content -->
</div>