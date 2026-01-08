
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
     <?=$module_title?>
     <div style="float:right; padding:2px;">
      <a href="<?php echo $module_url_path; ?>/submit/add/0"><button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp;Add <?=$module_title?></button></a>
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
                <? if(count($testimonials_info) > 0 ) { ?>
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>Sr.</th>
                        <th>Title</th>                      
                        <th>Person Name</th>
                        <th>Designation</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                    <? $sr = 1;
                      foreach($testimonials_info as $testimonials) { ?>
                      <tr>
                        <td><?php echo $sr; ?></td>
                        <td><?php echo $testimonials['title']; ?></td>
                        <td><?php echo $testimonials['person_name']; ?></td>
                        <td><?php echo $testimonials['designation']; ?></td>
                        <td> 
                        <?php 
                        if($testimonials['status']=="1"){ ?>
                          <a href="<?php echo $module_url_path ?>/change_status/<?php echo $testimonials['tstmonial_id'].'/'.$testimonials['status']; ?>"><button class="btn btn-success btn-sm">Active </button> </a>
                        <?php }
                        else if($testimonials['status']=="0"){ ?>
                          <a href="<?php echo $module_url_path ?>/change_status/<?php echo $testimonials['tstmonial_id'].'/'.$testimonials['status']; ?>"><button class="btn btn-danger btn-sm">Block</button> </a>
                      <?php } ?>
                      </td>
                        <td>
                          <a href="<?=$module_url_path?>/submit/edit/<?=$testimonials['tstmonial_id']  ?>" ><button class="btn btn-success btn-sm">Edit</button></a>
                          <a href="<?=$module_url_path?>/details/<?=$testimonials['tstmonial_id']?>" ><button class="btn btn-info btn-sm">Details</button></a>
                          <a href="<?=$module_url_path?>/delete/<?=$testimonials['tstmonial_id'].'/'.$this->uri->segment(3)?>" onclick="return confirm_action(this,event,'Do you really want to delete this record ?')" class="con_delete"><button class="btn btn-danger btn-sm">Delete</button></a>
                        </td>
                      </tr>
                    <?php $sr++; } ?>
                    </tbody>
                    </tfoot>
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