
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>

     <?php echo $page_title; ?>
     <div style="float:right; padding:2px;">
      <?php if($circular_access) { ?>
        <a  href="<?php echo base_url(); ?>webmanager/circular/add"><button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp;Add New </button></a>
      <?php } ?>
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
                <?php  if(count($circular_info) > 0 ) 
                { ?>
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>No.</th>
                        <th>Ref No</th>
                        <th>Circular No</th>
                        <th>Circular Date</th>
                        <th>Circular Title</th>
                        <th>Description</th>
                        <th>Department</th>
                        <th class="btn-action2">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                     <?php  
                     $i=1;
                     foreach($circular_info as $info) 
                     { 
                       ?>
                       <tr>
                        <td><?php echo $i; ?></td>
                        
                        <td><?php if(strlen($info['ref_no']) > 30){ echo substr($info['ref_no'],0,30).'...'; } else { echo $info['ref_no']; } ; ?></td>
                        <td><?php if(strlen($info['circular_no']) > 30){ echo substr($info['circular_no'],0,30).'...'; } else { echo $info['circular_no']; }  ; ?></td>
                        <td><?php if($info['circular_date']!='0000-00-00') echo date('d-m-Y',strtotime($info['circular_date'])); ?></td>
                        <td><?php if(strlen($info['circular_title']) > 30){ echo substr($info['circular_title'],0,30).'...'; } else { echo $info['circular_title']; }  ; ?></td>
                        <td><?php if(strlen($info['description']) > 30){ echo substr($info['description'],0,30).'...'; } else { echo $info['description']; }  ; ?></td>
                        <td><?php if(strlen($info['deptname']) > 30){ echo substr($info['deptname'],0,30).'...'; } else { echo $info['deptname']; }  ; ?></td>
                        <td>
                          <?php if($circular_access) { ?>
                            <a href="<?php echo base_url();?>webmanager/circular/edit/<?php echo $info['id'];  ?>" ><button class="btn btn-success btn-sm">Edit</button></a>
                          <?php } ?>
                           <a href="<?php echo base_url();?>webmanager/circular/details/<?php echo $info['id'];  ?>"><button class="btn btn-info btn-sm">Details</button></a>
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