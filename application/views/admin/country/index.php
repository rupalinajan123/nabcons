<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
      <?php echo $module_title; ?>
      <div style="float:right; padding:2px;">
        <a  href="<?php echo $module_url_path; ?>/add/"><button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp;Add <?php echo $module_title; ?></button></a>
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
              <?php  if(count($country_info) > 0 ) 
              { ?>
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>No.</th>
                      <th>Sort Name</th>
                      <th>Country Name</th>
                      <th>Phone Code</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                   <?php  
                   $i=1; 
                   foreach($country_info as $country) 
                   { 
                     ?>
                     <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $country['sortname']; ?></td>
                      <td><?php echo $country['name']; ?></td>
                      <td><?php echo $country['phonecode']; ?></td>
                      <td>
                        <a href="<?php echo $module_url_path;?>/edit/<?php echo $country['id'];  ?>" ><button class="btn btn-success btn-sm">Edit</button></a>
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
        </div>
      </div>
    </div>
  </section>
</div>