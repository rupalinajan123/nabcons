
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>

     <?php echo $page_title; ?>
     <div style="float:right; padding:2px;">
      <a  href="<?php echo base_url(); ?>webmanager/internalcircular/add"><button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp;Add New Circular </button></a>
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
                <?php  if(count($internalcircular_info) > 0 ) 
                { ?>
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>No.</th>
                        <th>Circular Name</th>
                        <th>Section Name</th>
                        <th>Date</th>
                        <th>Downloads</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                     <?php 	
                     $i=1;
                     foreach($internalcircular_info as $info) 
                     { 
                       ?>
                       <tr>
                        <td><?php echo $i; ?></td>
                        
                        <td><?php if(strlen($info['circular_name']) > 50){ echo substr($info['circular_name'],0,50).'...'; } else { echo $info['circular_name']; }	; ?></td>
                        <td><?php if(strlen($info['section_name']) > 40){ echo substr($info['section_name'],0,40).'...'; } else { echo $info['section_name']; }	; ?></td>
                        <td><?php if(strlen($info['date']) > 40){ echo substr($info['date'],0,40).'...'; } else { echo $info['date']; }	; ?></td>
                        <td>
                            <?php
                            if($info['document'] != '')
                            {
                            ?>
                                 <a href="<?php echo base_url(); ?>uploads/internalcircular/<?php echo $info['document']; ?>" title="Download the Document" download><button class="btn btn-primary btn-sm"><span class="fa fa-download"></span> Download</button> </a>
                            <?php
                            }
                            else
                            {
                                echo '';
                            }
                            ?>
                        </td>
                        <td>
                          <a href="<?php echo base_url();?>webmanager/internalcircular/edit/<?php echo $info['internalcircularid'];  ?>" ><button class="btn btn-success btn-sm">Edit</button></a>
                          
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