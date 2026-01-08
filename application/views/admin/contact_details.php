<?php $this->load->view('admin/admin_sidebar'); ?>
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->

  <section class="content-header p-3">
    <h1>
      Feedback Details

      <div style="float:right; padding:2px;"><a href="<?php echo base_url();?>webmanager/contact"><button class="btn bg-info margin ">Back</button></a></div>
    </h1>

  </section>




  <!-- Main content -->
  <section class="content">
    <div class="row">
      <!-- left column -->
      <div class="col-md-12">
        <!-- general form elements -->
        <div class="card card-warning card-outline ">
           <!-- <div class="box-header with-border">
              <h3 class="box-title">Quick Example</h3>
            </div>-->
            <!-- /.box-header -->
            <!-- form start -->
            
            <div class="card-body table-responsive" style="overflow:hidden;">
              <table id="example1" class="table table-bordered table-striped">
                <tr>
                  <tr>Name</tr>
                  <td><?php echo $contact_info[0]['name']; ?></td>
                </tr>
                <tr>Email</tr>
                <td><?php echo $contact_info[0]['email']; ?></td>
              </tr>
                <tr>Company Name</tr>
                <td><?php echo $contact_info[0]['company_name']; ?></td>
              </tr>

               <tr>Address</tr>
                <td><?php echo $contact_info[0]['address']; ?></td>
              </tr>
              <tr>Country</tr>
                <td><?php echo $contact_info[0]['country']; ?></td>
              </tr>

               <tr>State</tr>
                <td><?php echo $contact_info[0]['state']; ?></td>
              </tr>
              <tr>ISD</tr>
                <td><?php echo $contact_info[0]['ISD']; ?></td>
              </tr>
              <tr>STD</tr>
                <td><?php echo $contact_info[0]['std']; ?></td>
              </tr>
               <tr>FAX</tr>
                <td><?php echo $contact_info[0]['fax']; ?></td>
              </tr>


              <tr>
                <tr>Mobile No</tr>
                <td><?php echo $contact_info[0]['mobile_no']; ?></td>
              </tr>
              <tr>Message</tr>
              <td><?php echo $contact_info[0]['message']; ?></td>
            </tr>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>  
</div>