<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
      <?php echo $module_title; ?>
      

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
                      <th class="career-action">Name </th>
                      <th>Company Name </th>
                      <th>Country </th>
                      <th>State </th>
                      <th>Message </th>
                      <th class="btn-action2">Action</th>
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
                      echo isset($info['name'])&&$info['name']!=''?
                      $info['prefix'].' '.$info['name']:''; ?></td>
                      <td><?php  
                      echo isset($info['company_name'])&&$info['company_name']!=''?$info['company_name']:'';
                      ?></td>

                      <td><?php  
                      echo isset($info['country'])&&$info['country']!=''?
                      $info['country']:'';
                      ?></td>



                      <td><?php  
                      echo isset($info['state'])&&$info['state']!=''?
                      $info['state']:'';
                      ?></td>

                      


                      <td><?php  
                      echo isset($info['message'])&&$info['message']!=''?
                      cut_str($info['message'],50):'';
                      ?></td>

                     
                      

                      <td>
                        <a href="<?php echo $module_url_path;?>/detail/<?php echo $info['id'];  ?>" ><button class="btn btn-success btn-sm">View</button></a>

                        
                        &nbsp;
                        <a href="<?php echo $module_url_path;?>/delete/<?php echo $info['id']?>" onclick="return confirm_action(this,event,'Do you really want to delete this record ?')" class="con_delete"><button class="btn btn-danger btn-sm">Delete</button></a>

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