<?php $event_access = hasPermission(24); ?>
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
     <?php echo $page_title; ?>
     <div style="float:right; padding:2px;">
      <a href="<?php echo $module_url_path; ?>/submit/add/0"><button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp;Add <?php echo $page_title; ?></button></a>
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
            <? $this->load->view('admin/layout/admin_alert'); ?>
                <? if(count($event_info) > 0 ) { ?>
                  <table id="example1" class="table table-bordered table-striped" width="100%">
                    <thead>
                      <tr>
                        <th>No.</th>
                        <th>Title in English</th>
                        <th>Title in Hindi</th>
                        <th>Status</th>
                        <th class="event-action">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?  $sr = 1;
                      foreach($event_info as $event) { ?>
                      <tr>
                        <td><?php echo $sr; ?></td>
                        <td><?php if(strlen($event['title_english']) > 50){ echo mb_substr($event['title_english'],0,50).'...'; } else { echo $event['title_english']; }  ; ?></td>
                        <td><?php if(strlen($event['title_hindi']) > 50){ echo mb_substr($event['title_hindi'],0,50).'...'; } else { echo $event['title_hindi']; }  ; ?></td>
                        <td>
                          <?php if($event_access) { ?>
                              <?php if($event['is_approve'] == 'Pending') { ?>
                                <a href="<?php echo $module_url_path ?>/update_approval/<?php echo $event['event_id'].'/'.$event['is_approve']; ?>" onclick="return confirm_action(this,event,'Once you approve, you will not be able to revert again !')"><button class="btn btn-danger btn-sm">Approve</button> </a>
                              <?php } else { ?>
                                <?php if($event['status']=="1"){ ?>
                                    <a href="<?php echo $module_url_path ?>/change_status/<?php echo $event['event_id'].'/'.$event['status']; ?>"><button class="btn btn-success btn-sm">Active </button> </a>
                                  <?php }
                                  else if($event['status']=="0"){ ?>
                                    <a href="<?php echo $module_url_path ?>/change_status/<?php echo $event['event_id'].'/'.$event['status']; ?>"><button class="btn btn-danger btn-sm">Block</button> </a>
                                <?php } ?>
                              <?php } ?>
                          <?php } else { ?>
                            <?php if($event['is_approve'] == 'Pending') { ?>
                            <button class="btn btn-danger btn-sm">Pending</button>
                            <?php } else { ?>
                              <button class="btn btn-success btn-sm">Approved</button>
                            <?php } ?>
                          <?php } ?>
                      </td>
                        <td>
                          <a href="<?php echo $module_url_path?>/submit/edit/<?php echo $event['event_id'];  ?>" ><button class="btn btn-success btn-sm">Edit</button></a>
                          <?php if($event_access) { ?>
                            <a href="<?php echo $module_url_path?>/delete/<?php echo $event['event_id'].'/'.$this->uri->segment(3) ?>" class="con_delete" onclick="return confirm_action(this,event,'Do you really want to delete this record ?')"><button class="btn btn-danger btn-sm con_delete" >Delete</button></a>
                          <?php } ?>
                            <a href="<?php echo $module_url_path?>/details/<?php echo $event['event_id']; ?>" ><button class="btn btn-info btn-sm">Details</button></a>
                        </td>
                      </tr>
                    <?php  $sr++;
                    } ?>
                    </tbody>
                  </table>
                  <? } 
                  else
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