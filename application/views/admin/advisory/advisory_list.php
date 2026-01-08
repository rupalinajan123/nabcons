
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>

     <?php echo "Resources";  echo isset($extraTitle)&&$extraTitle!=''?' : '.$extraTitle:'';?>
     <div style="float:right; padding:2px;">
      <?php if($advisory_access) { ?>
        <a  href="<?php echo base_url(); ?>webmanager/advisory/add"><button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp;Add New </button></a>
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
                <?php  if(count($advisory_info) > 0 ) 
                { ?>
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>No.</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Department</th>
                        <th>Date</th>
                        <th class="btn-action2">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                     <?php 	
                     $i=1;
                     foreach($advisory_info as $info) 
                     { 
                       ?>
                       <tr>
                        <td><?php echo $i; ?></td>
                        
                        <td><?php if(strlen($info['title']) > 50){ echo substr($info['title'],0,50).'...'; } else { echo $info['title']; }	; ?></td>
                        <td><?php if(strlen($info['type']) > 40){ echo substr($info['type'],0,40).'...'; } else { echo $info['type']; }	; ?></td>
                        <td><?php if(strlen($info['description']) > 40){ echo substr($info['description'],0,40).'...'; } else { echo $info['description']; } ; ?></td>
                        <td><?php if(strlen($info['deptname']) > 40){ echo substr($info['deptname'],0,40).'...'; } else { echo $info['deptname']; } ; ?></td>
                        <td><?php if($info['date']!='0000-00-00') echo date('d-m-Y',strtotime($info['date'])); ?></td>
                        <td>
                         <?php if($advisory_access) { ?>
                            <a href="<?php echo base_url();?>webmanager/advisory/edit/<?php echo $info['id'];  ?>" ><button class="btn btn-success btn-sm">Edit</button></a>
                          <?php } ?>
                          <a href="<?php echo base_url();?>webmanager/advisory/details/<?php echo $info['id'];  ?>"><button class="btn btn-info btn-sm">Details</button></a>
                          
                        </td>
                      </tr>
                      <?php $i++; }	?>
                    </tbody>
                    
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
  