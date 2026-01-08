
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>

     <?php echo $module_title; ?>
     <div style="float:right; padding:2px;">
      <a  href="<?php echo $module_url_path; ?>/add"><button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp;Add <?php echo $module_title; ?></button></a>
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
                <?php  if(count($page_info) > 0 ) 
                { ?>
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>No.</th>
                        <th>English Title</th>
                        <th>URL Word</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                     <?php 	
                     $i=1;
                     foreach($page_info as $info) 
                     { 
                       ?>
                       <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php if(strlen($info['title_english']) > 50){ echo substr($info['title_english'],0,50).'...'; } else { echo $info['title_english']; }	; ?></td>
                        <td><?php if(strlen($info['url_word']) > 40){ echo substr($info['url_word'],0,40).'...'; } else { echo $info['url_word']; }	; ?></td>


                        <td> 
                          <?php   	 if($info['status']=="Active"){ ?>
                          <a href="<?php echo $module_url_path ?>/changeStatus/<?php echo $info['pageid'].'/'.$info['status']; ?>"><button class="btn btn-success btn-sm">Active </button> </a><?php }

                          else if($info['status']=="Inactive"){ ?>

                          <a href="<?php echo $module_url_path ?>/changeStatus/<?php echo $info['pageid'].'/'.$info['status']; ?>"><button class="btn btn-danger btn-sm">Block</button> </a><?php }
                          ?>
                        </td>

                        <td>
                          <a href="<?php echo $module_url_path;?>/edit/<?php echo $info['pageid'];  ?>" ><button class="btn btn-success btn-sm">Edit</button></a>

                          &nbsp;

                          <a href="<?php echo $module_url_path;?>/details/<?php echo $info['pageid'];  ?>" ><button class="btn btn-info btn-sm">Details</button></a>
                          &nbsp;
                          <a href="<?php echo $module_url_path;?>/delete/<?php echo $info['pageid'].'/'.$this->uri->segment(3);  ?>" class="con_delete" onclick="return confirm_action(this,event,'Do you really want to delete this record ?')" ><button class="btn btn-danger btn-sm">Delete</button></a>

                        </td>
                      </tr>
                      <?php $i++; }	?>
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