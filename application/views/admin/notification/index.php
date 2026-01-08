<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
      <?php echo $module_title; ?>
      <div style="float:right; padding:2px;">
      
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
                  <form name="frm" id="frm" action=""  method="post">
                  <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                  <thead>
                    <tr>
                      <th>No.</th>
                      <th>Full Name </th>
                      <th>Email Id </th>
                      <th>Mobile </th>
                      <th>Action<br/> <input type="checkbox" name="check_all"    id="check_all"  ></th>
                    </tr>
                  </thead>
                  <tbody>
                   <?php  
                   $i=1; 
                   foreach($arr_data as $info) 
                   { 

                     ?>
                     <tr>
                      <td><?php echo $i; ?> </td>
                      
                      <td><?php
                      echo isset($info['name'])&&$info['name']!=''?cut_str($info['name'],50):''; ?></td>
                
                      <td><?php  
                      echo isset($info['email'])&&$info['email']!=''?
                      $info['email']:'';
                      ?></td>


                      <td><?php  
                      echo isset($info['mobile_no'])&&$info['mobile_no']!=''?
                      $info['mobile_no']:'';
                      ?></td>

                      <td><input type="checkbox" class="checkbox"  name="arr_email[]" value="<?php echo $info['id']; ?>"></td>
                      

                   
                    </tr>
                    <?php $i++; } ?>
                    <tr><td  colspan="4"></td> <td><input type="submit" name="submit" class="btn btn-primary sub_but"  /></td></tr>
                  </tfoot>
                </form>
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