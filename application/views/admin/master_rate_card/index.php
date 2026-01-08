<?php $career_access = hasPermission(25); ?>
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
      <?php echo $module_title; ?>
      <div style="float:right; padding:2px;">
        <? if($this->uri->segment(4)!='view'){?>
        <a  href="<?php echo $module_url_path; ?>/add/"><button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp;Add <?php echo $module_title; ?></button></a>
      <?php }?>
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
                      <th style="width: 9px;">Category</th>
                      <th style="width: 10px;">Position Name</th>
                      <th style="width: 10px;">Sector</th>
                      <th style="width: 10px;">Specialization</th>
                     <!--  <th style="width: 10px;">Min Experience</th>
                      <th style="width: 10px;">Min Qualification</th> -->
                      <th style="width: 10px;">Location</th>
                      <th style="width: 10px;">Payment Category</th>
                      <th style="width: 10px;">Amount</th>
                      <? if($this->uri->segment(4)!='view'){?>
                      <th style="width: 10px;">Status</th>
                      <th class="career-action-md">Action</th>
                    <?php }?>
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
                      <td><?php echo isset($info['category'])&&$info['category']!=''?$info['category']:''; ?></td>
                      <td><?php echo isset($info['position_name'])&&$info['position_name']!=''?$info['position_name']:''; ?></td>
                      <td><?php echo isset($info['sector'])&&$info['sector']!=''?$info['sector']:''; ?></td>
                      <td><?php echo isset($info['specialization'])&&$info['specialization']!=''?$info['specialization']:''; ?></td>
                      <!-- <td><?php echo isset($info['min_experience'])&&$info['min_experience']!=''?$info['min_experience']:''; ?></td>
                      <td><?php echo isset($info['min_qualification'])&&$info['min_qualification']!=''?$info['min_qualification']:''; ?></td> -->
                      <td><?php echo isset($info['location'])&&$info['location']!=''?$info['location']:''; ?></td>
                      <td><?php echo isset($info['payment_category'])&&$info['payment_category']!=''?$info['payment_category']:''; ?></td>
                      <td><?php echo isset($info['amount'])&&$info['amount']!=''?$info['amount']:''; ?></td>
                      <? if($this->uri->segment(4)!='view'){?>
                      <td> 
                          <?php if($info['is_active']=="yes") { ?>
                            <a href="<?php echo $module_url_path ?>/active_inactive/<?php echo $info['id'].'/'.$info['is_active']; ?>"><button class="btn btn-success btn-sm">Active </button> </a><?php } ?>
                          <?php if($info['is_active']=="no") { ?>
                            <a href="<?php echo $module_url_path ?>/active_inactive/<?php echo $info['id'].'/'.$info['is_active']; ?>"><button class="btn btn-danger btn-sm">Block</button> </a>
                          <?php } ?>
                      </td>

                      <td>
                        <a href="<?php echo $module_url_path ?>/view/<?php echo $info['id']; ?>"><button class="btn btn-info btn-sm">View </button> </a>
                        <a href="<?php echo $module_url_path;?>/edit/<?php echo $info['id'];  ?>" ><button class="btn btn-success btn-sm">Edit</button></a>

                      <?php if($career_access) { ?>
                        <a href="<?php echo $module_url_path;?>/delete/<?php echo $info['id']?>" onclick="return confirm_action(this,event,'Do you really want to delete this record ?')" class="con_delete"><button class="btn btn-danger btn-sm">Delete</button></a>
                      <?php } ?>

                      </td>
                    <?php }?>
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
<? if($this->uri->segment(4)=='view'){?>
<style type="text/css">
  .main-sidebar{ display: none; }
  .main-header{ margin-left: 0 !important; }
  .content-wrapper{ margin-left: 0 !important; }
</style>
<?php }?>