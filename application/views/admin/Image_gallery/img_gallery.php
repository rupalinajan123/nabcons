
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
     <?php echo $module_title; ?>
     <div style="float:right; padding:2px;">
      <?php if($show == 'list') {?>
      <a href="<?php echo $module_url_path; ?>/submit/add/0"><button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp;Add <?php echo $module_title; ?></button></a>
    <?php } 
    if($show == 'details'){ ?>
      <a  href="<?php echo base_url(); ?>webmanager/imgGallery"><button class="btn bg-info margin"><i class="fa fa-backward"></i>&nbsp;back</button></a>
    <? }  ?>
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
                <?php  if(count($image_info) > 0 ) { ?>
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>No.</th>
                        <th>Title</th>
                        <th>Title in Hindi</th>
                        <!--<th>File</th>
                        <th>Image</th> -->
                        <?php if($show == 'list') { ?>
                        <th>Action</th>
                        <?php } ?>
                      </tr>
                    </thead>
                    <tbody>
                    <?php 
                      $sr = 1;
                      foreach($image_info as $image_rec) { ?>
                      <?php if ($show == 'list') {?>
                      <tr>
                        <td><?php echo $sr; ?></td>
                        <td><?php echo $image_rec['title']; ?></td>
                        <td><?php echo $image_rec['title_hindi']; ?></td>
                        <!--<td><?php //echo $image_rec['file_name']; ?></td>
                        <td><img src="<?php //echo base_url().$image_rec['file_path']; ?>" width="50" height="40"></td> -->
                        <td>
                          <a href="<?php echo $module_url_path; ?>/submit/edit/<?php echo $image_rec['img_id']; ?>"><button class="btn btn-success btn-sm">Edit</button></a>
                          &nbsp;
                          <a href="<?=$module_url_path?>/details/<?=$image_rec['img_id']?>" ><button class="btn btn-info btn-sm">Details</button></a>
                          &nbsp;
                          <a href="<?=$module_url_path?>/delete/<?=$image_rec['img_id'].'/'.$this->uri->segment(3)?>" onclick="return confirm_action(this,event,'Do you really want to delete this record ?')" class="con_delete"><button class="btn btn-danger btn-sm">Delete</button></a>
                      </td>
                      </tr>
                    <?php  
                        } //if
                        if($show == 'details'){
                      ?>
                        <tr>
                        <td><?php echo $sr; ?></td>
                        <td><?php echo $image_rec['title']; ?></td>
                        <td>
                        <?php 
                          $file_nameArr = explode('|',$image_rec['file_name']);
                          for($i=0;$i<sizeof($file_nameArr);$i++){ 
                            if (!empty($image_rec['file_path'].$file_nameArr[$i])) { ?>

                            <img src="<?php echo base_url().$image_rec['file_path'].$file_nameArr[$i]; ?>" width="50" height="40">
                          <?php } }?>
                        </td>
                      </tr>
                    <?php  
                    }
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