<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
      <?php echo 'My '.$module_title; ?>
      <div style="float:right; padding:2px;">
        <a  href="<?php echo $module_url_path; ?>/add"><button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp;Add <?php echo $module_title; ?></button></a>
      </div>

      <div style="float:right; padding:2px;">
        <a  href="<?php echo $module_url_path; ?>"><button class="btn bg-info margin">Back</button></a>
      </div>   
    </h1>
  </section>
<?php //print_r($arr_data);die; ?>
  <span class="clearfix"> </span>
  <?php $back = $this->uri->segment(3);
  ?>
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
                      <th>Blog English </th>
                      <th>Blog Hindi </th>
                      <th>Blog Type </th>
                      <th>Date </th>
                      <th>Is <br/> Admin <br/> Approved </th>
                      <th>Action</th>
                      <th>Status</th>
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
                      echo isset($info['name_english'])&&$info['name_english']!=''?cut_str($info['name_english'],25):''; ?></td>
                      <td><?php
                      echo isset($info['name_hindi'])&&$info['name_hindi']!=''?cut_str($info['name_hindi'],25):''; ?></td>

                       <td><?php
                      echo isset($info['type'])&&$info['type']!=''?ucfirst($info['type']):''; ?></td>
                  
                      <td><?php  
                      echo isset($info['blog_date'])&&$info['blog_date']!=''?
                      $info['blog_date']:'';
                      ?></td>

                      <td>  <?php echo isset($info['is_admin_approve'])&&$info['is_admin_approve']!=''?ucfirst($info['is_admin_approve']):'-';  ?> </td>
                      <td>
                        <a href="<?php echo $module_url_path ?>/blog_details/<?php echo $info['id']; ?>"><button class="btn btn-success btn-sm">View</button> </a>
                          &nbsp;


                      <?php if($info['is_admin_approve']=="no" or $user_role=='Admin'){ ?>    
                        <a href="<?php echo $module_url_path;?>/edit/<?php echo $info['id'];  ?>" ><button class="btn btn-success btn-sm">Edit</button></a>

                        &nbsp;
                        <a href="<?php echo $module_url_path;?>/delete/<?php echo $info['id']?>" onclick="return confirm_action(this,event,'Do you really want to delete this record ?')" class="con_delete"><button class="btn btn-danger btn-sm">Delete</button></a>
                      <?php }?>


                      </td>
                      <td> 
                        <?php 
                          if($info['is_admin_approve']=="no") 
                          {
                            echo "Not Approved";
                          }
                          else
                          {
                            if($info['is_active']=="yes")
                            {
                              echo "Active";
                            }
                            else if($info['is_active']=="no")
                            {
                              echo "Blocked";
                            }
                          }

                        ?>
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