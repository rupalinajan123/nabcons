<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
      <?php echo $module_title; ?>
      <div style="float:right; padding:2px;">
        <a  href="<?php echo $module_url_path; ?>/add/<?php echo $id; ?>"><button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp;Add <?php echo $module_title; ?></button></a>
      </div> 

       <div style="float:right; padding:2px;">
           
        <a  href="<?php echo base_url().$this->config->item('admin_panel_slug')."/career"; ?>"><button class="btn bg-info margin">Back</button></a>
      </div>  
<?php //echo $module_url_path.'/tender'; die; ?>

<!-- http://115.124.127.130/~devteamgrowth/nabcons/webmanager/tender -->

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
                      <th>No.</th>
                      <th>English Title </th>
                      <th>Hindi Title </th>
                      <th>Document </th>
                       <th>Status</th>
                      <th>Action</th>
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
                      echo isset($info['hindi_title'])&&$info['hindi_title']!=''?$info['english_title']:''; ?></td>
                      
                      <td><?php
                      echo isset($info['hindi_title'])&&$info['hindi_title']!=''?$info['hindi_title']:''; ?></td>

                      <td>
                        <a href="<?php echo base_url(); ?>uploads/careerdocuments/<?php echo $info['document']; ?>" target="_blank">View  </a>
                        
                        
                      </td>
                      <td> 
                        <?php      if($info['is_active']=="yes"){ ?>
                        <a href="<?php echo $module_url_path ?>/active_inactive/<?php echo $info['id'].'/'.$info['is_active'].'/'.$id; ?>"><button class="btn btn-success btn-sm">Active </button> </a><?php }

                        else if($info['is_active']=="no"){ ?>

                        <a href="<?php echo $module_url_path ?>/active_inactive/<?php echo $info['id'].'/'.$info['is_active'].'/'.$id; ?>"><button class="btn btn-danger btn-sm">Block</button> </a><?php }
                        ?>
                      </td>

                      <td>
                    <!--     <a href="<?php echo $module_url_path;?>/edit/<?php echo $info['id'];  ?>" ><button class="btn btn-success btn-sm">Edit</button></a>
 -->
                        
                        &nbsp;
                        <a href="<?php echo $module_url_path;?>/delete/<?php echo $info['id']?>/<?php echo $id;?>" onclick="return confirm_action(this,event,'Do you really want to delete this record ?')" class="con_delete"><button class="btn btn-danger btn-sm">Delete</button></a>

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