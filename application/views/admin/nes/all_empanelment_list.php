
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1><?php echo $module_title; ?>
   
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
          
                <?php  if(count($all_empanelement_data) > 0 ) 
                { ?>
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Type</th>
                        <th>Core Sector</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                     <?php 	
                     $i=1;
                     foreach($all_empanelement_data as $empanelment_data) { 
                        foreach($empanelment_data as $row) {
                      ?>
                       <tr>
                        <td><?php echo $i++;  ?></td> 
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                        <td>
                          <?php if($row['empanelment_type'] == 1) {
                            echo 'Consultant Agency';
                          } else if($row['empanelment_type'] == 2) {
                            echo 'Consultant Individual';
                          } else if($row['empanelment_type'] == 3) {
                            echo 'Vendor Agency';
                          } else if($row['empanelment_type'] == 4) {
                            echo 'Vendor Individual';
                          } ?>
                        </td>
                        <td>
                          <?php $sectors_data = $this->master_model->getRecords("nes_sector_master",array('id' => $row['coresector'])); ?>
                          <?php echo $sectors_data[0]['title']; ?>
                        </td>
                        <td>
                          <?php if($this->session->userdata('nabcons_user_role')=='User'){?>
                                <?php  if($row['vertical_status']=="Approved"){ ?>
                                <a href="javascript:void(0)"><button class="btn btn-success btn-sm">Approved </button> </a><?php }

                                else if($row['vertical_status']=="Rejected"){ ?>

                                <a href="javascript:void(0)"><button class="btn btn-danger btn-sm">Rejected </button> </a><?php }

                                else if($row['vertical_status']=="Pending"){ ?>

                                <a href="<?php echo $module_url_path ?>/changeStatus/<?php echo $row['id'].'/'.$row['vertical_status']; ?>/<?php echo $this->router->fetch_method()?>"><button class="btn btn-info btn-sm">Pending</button> </a><?php }
                                ?>
                            
                         <?php }else{ echo $row['vertical_status']; } ?>   
                            
                        </td>
                        <td><?php echo date('d-m-Y',strtotime($row['added_date']))?></td>
                        <td><a href="<?php echo base_url();?>webmanager/nes/all_empanelment_details/<?php echo $row['id']; ?>/<?php echo $row['empanelment_type']; ?>" class="btn btn-info">Details</a></td>
                      </tr>
                      <?php } ?>
                      <?php }	?>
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