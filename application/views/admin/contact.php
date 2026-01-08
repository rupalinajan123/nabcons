<?php $this->load->view('admin/admin_sidebar'); ?>
<div class="content-wrapper" style="min-height: 946px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
		Feedback
    <small>List</small>
        </h1>
        
 </section>
    <!-- Main content -->
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="card card-warning card-outline">
           <!-- <div class="box-header with-border">
              <h3 class="box-title">Quick Example</h3>
            </div>-->
            <!-- /.box-header -->
            <!-- form start -->
          <?php if ($this->session->flashdata('error_message') != "") 
		 	 { ?>
              <div class="alert alert-danger alert-dismissable">
                <i class="fa fa-ban"></i>
                <button class="close" aria-hidden="true" data-dismiss="alert" type="button">x</button>
              <b>Alert!</b> <?php echo $this->session->flashdata('error_message'); ?>          </div>
    		<?php } ?>
          	<?php if ($this->session->flashdata('success_message') != "") { ?>
            <div class="alert alert-success alert-dismissable">
            <i class="fa fa-ban"></i>
            <button class="close" aria-hidden="true" data-dismiss="alert" type="button">x</button>
          <b>Alert!</b> <?php echo $this->session->flashdata('success_message'); ?>          </div>
          <?php } 
		  ?>
            <div class="card-body table-responsive" style="overflow:hidden;">
                <table id="example1" class="table table-bordered table-striped">
                <thead>
                    <tr>
                    <th>No.</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Number</th>
				           	<th>Message</th>
                    <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php 	
                    $i=1;
                    foreach($contact_info as $info) 
                    {
				?>
                <tr>
					<td><?php echo $i; ?></td>
					<td><?php echo substr($info['name'],0,30); ?></td>
					<td><?php echo $info['email']; ?></td>
					<td><?php echo $info['mobile_no']; ?></td>
					<td><?php echo substr($info['message'],0,40); ?></td>
					<td>
						<a  href="<?php echo base_url();?>webmanager/contact/deletecontact/<?php echo $info['id']; ?>" class="con_delete"><button class="btn btn-danger btn-sm">Delete</button></a>
						<a  href="<?php echo base_url();?>webmanager/contact/detailcontact/<?php echo $info['id']; ?>"><button class="btn btn-success btn-sm">Details</button></a>
					</td>
                </tr>
                <?php $i++; }	?>
                </tfoot>
                </table>
                  </div>
          </div>
        </div>
      </div>
    </section>  
  </div>