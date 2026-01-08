
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1><?php echo $module_title; ?>
    <div style="float:right; padding:2px;">
        
        <a href="<?php echo base_url(); ?>webmanager/nes/consultant_agency_export?start_date=<?php if(isset($_POST['start_date'])) { echo $_POST['start_date']; } ?>&end_date=<?php if(isset($_POST['end_date'])) { echo $_POST['end_date']; } ?>"><button class="btn bg-info margin">Export</a>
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
            
            <form method="post" action="">
			<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">		
            <div class="form-group row">
                  <div class="col-md-5">
                    <label for="start_date">From Date<font color="red"></font></label>
                     <input type="date" placeholder="Start date" name="start_date" class="form-control" id="start_date" value="<?php if(isset($_POST['start_date'])) { echo $_POST['start_date']; } ?>">
                     <span class="text-danger" id="start_date_error" style="display:none"></span>
                  </div>

                  <div class="col-md-5">
                    <label for="end_date">To Date<font color="red"></font></label>
                    <input type="date"  placeholder="End Date" name="end_date" class="form-control" id="end_date" value="<?php if(isset($_POST['end_date'])) { echo $_POST['end_date']; } ?>">
                    <span class="text-danger" id="end_date_error" style="display:none"></span>
                  </div>
                  
                  <div class="col-md-2">
                      <label>&nbsp;</label><br>
                    <input type="submit" name="submit" class="btn btn-success btn-sm" value="Search">
                    <input type="button" name="reset" class="btn btn-info btn-sm" value="Reset" onclick="window.location='<?php echo base_url()?>webmanager/nes/consultant_agency'">
                    <span></span>
                  </div>
            </div>
        </form>
            
                <?php  if(count($record) > 0 ) 
                { ?>
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th> 
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                     <?php 	
                     $i=1;
                     foreach($record as $row) 
                     { 
                       ?>
                       <tr>
                        <td><?php echo $i; ?></td> 
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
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
                        <td>
                        	<a href="<?php echo base_url();?>webmanager/nes/consultant_agency_details/<?php echo $row['id'];  ?>" ><button class="btn btn-info btn-sm">Details</button></a>&nbsp;
                          <a href="<?php echo base_url();?>webmanager/nes/consultant_agency_generate_pdf/<?php echo $row['id'];  ?>" ><i class="far fa-file-pdf" style="font-size:20px"></i></a>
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