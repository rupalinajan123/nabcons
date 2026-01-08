<div class="content-wrapper" style="min-height: 946px;">
   <!-- Content Header (Page header) -->
   <section class="content-header p-3">
      <h1>
         <?php echo $module_title; ?>
         <div style="float:right; padding:2px;">
            <a  href="<?php echo $module_url_path; ?>/add_main_sub_elements/"><button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp;Add <?php echo $module_title; ?></button></a>
         </div>
      </h1>
   </section>
   <span class="clearfix"> </span>
   <!-- Main content -->
   <section class="content">
      <div class="container-fluid">
         <div class="row">
             
            <!-- left column -->
            <div class="col-md-12">
               <!-- general form elements -->
               <div class="card card-primary card-outline">
                  <div class="card-body table-responsive" style="overflow:hidden;">
                         <?php if ($this->session->flashdata('error') != "" || validation_errors()) { ?>
                       <div class="alert alert-danger alert-dismissible"> <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                       <h4><i class="icon fa fa-check"></i> Alert!</h4> <?php echo $this->session->flashdata('error'); echo validation_errors();   ?></div>
                       <?php } ?>
                      <?php if ($this->session->flashdata('success') != "") { ?>
                      <div class="alert alert-success alert-dismissable">
                        <i class="fa fa-ban"></i>
                        <button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>
                      <b>Alert!</b> <?php echo $this->session->flashdata('success'); ?>          </div>
                      <?php }  ?>
          
                     <?php $this->load->view('admin/layout/admin_alert'); ?>
                     <?php  if(count($record) > 0 ) 
                        { ?>
                     <table id="example1" class="table table-bordered table-striped">
                        <thead>
                           <tr>
                              <th>No.</th>
                              <th><?php echo $module_title; ?></th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php  
                              $i=1; 
                              foreach($record as $key=>$data) 
                              { 
                                ?>
                           <tr>
                              <td><?php echo $i; ?></td>
                              <td><?php echo $data['main_element']; ?></td>
                              <td>
                                 <a href="<?php echo $module_url_path;?>/edit_main_elements/<?php echo $data['id'];  ?>" ><button class="btn btn-success btn-sm">Edit</button></a>
                                 <a href="<?php echo $module_url_path;?>/view_subelements/<?php echo $data['id'];  ?>" ><button class="btn btn-success btn-sm">View</button></a>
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