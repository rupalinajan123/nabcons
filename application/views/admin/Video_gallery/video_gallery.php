
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
     <?php echo $module_title; ?>
     <div style="float:right; padding:2px;">

      <a href="<?php echo $module_url_path; ?>/submit/add/0"><button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp;Add <?php echo $module_title; ?></button></a>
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
                <?php  if(count($video_info) > 0 ) { ?>
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>No.</th>
                        <th>Title in English</th>
                        <th>Title in Hindi</th>
                        <th>Image</th>
                        <th>Link</th>
                        <th>Status</th>
                        <th class="career-action">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php 
                      $sr = 1;
                      foreach($video_info as $video_rec) { ?>
                      <tr>
                        <td><?php echo $sr; ?></td>
                        <td><?php echo $video_rec['title']; ?></td>
                        <td><?php echo $video_rec['title_hindi']; ?></td>
                        <td><img src="<?php echo base_url().$video_rec['image']; ?>" height="50" width="50"></td>
                        <td><?php echo $video_rec['link']; ?></td>
                        <td> 
                        <?php 
                        if($video_rec['status']=="1"){ ?>
                          <a href="<?php echo $module_url_path ?>/change_status/<?php echo $video_rec['video_id'].'/'.$video_rec['status']; ?>"><button class="btn btn-success btn-sm">Active </button> </a>
                        <?php }
                        else if($video_rec['status']=="0"){ ?>
                          <a href="<?php echo $module_url_path ?>/change_status/<?php echo $video_rec['video_id'].'/'.$video_rec['status']; ?>"><button class="btn btn-danger btn-sm">Block</button> </a>
                      <?php } ?>
                      </td>
                        <td>
                          <a href="<?php echo $module_url_path; ?>/submit/edit/<?php echo $video_rec['video_id']; ?>"><button class="btn btn-success btn-sm">Edit</button></a>
                          &nbsp;
                          <a href="<?=$module_url_path?>/details/<?=$video_rec['video_id']?>" ><button class="btn btn-info btn-sm">Details</button></a>
                          &nbsp;
                          <a href="<?=$module_url_path?>/delete/<?=$video_rec['video_id'].'/'.$this->uri->segment(3)?>" onclick="return confirm_action(this,event,'Do you really want to delete this record ?')" class="con_delete"><button class="btn btn-danger btn-sm">Delete</button></a>
                      </td>
                      </tr>
                    <?php
                      $sr++;
                    } //foreach ?>
                    </tbody>
                    </tfoot>
                  </table>
                  <?php } //if 
                  else { 
                    echo '<div class="alert alert-danger alert-dismissable">
                  <i class="fa fa-ban"></i>
                  <b>Alert!</b>
                  Sorry No records available
                </div>' ;
                 } ?>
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