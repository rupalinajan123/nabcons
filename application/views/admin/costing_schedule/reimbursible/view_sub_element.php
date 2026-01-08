<div class="content-wrapper" style="min-height: 946px;">
   <!-- Content Header (Page header) -->
   <section class="content-header p-3">
      <h1>
         <?php echo $module_title; ?>
         <div style="float:right; padding:2px;">
             <a href="<?php echo $module_url_path;?>"><button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp;Back</button></a>
            <!--<a  href="<?php  if(count($record) > 0 ) { echo $module_url_path; ?>/add_subelements/<?php echo $record[0]['id']; } else { echo "#"; }?>/">
            <button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp;Add <?php echo $module_title;?> Sub Elements </button></a>-->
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
                     <?php $this->load->view('admin/layout/admin_alert'); ?>
                     <?php  if(count($record) > 0 ) 
                        { ?>

                      <div class="form-group">
                    <label for="exampleInputEmail1">
                      Reimbursible Cost Elements: <font color="red"></font>
                    </label>

                   <?php echo !empty($record)&&$record[0]['main_element']!=''?$record[0]['main_element']:set_value('main_element'); ?>

                  </div>     
                     <table id="example1" class="table table-bordered table-striped">
                        <thead>
                           <tr>
                              <th>No.</th>
                              <th>Sub Elements </th>
                              <th>Unit</th>
                              <!--<th>Action</th>-->
                           </tr>
                        </thead>
                        <tbody>
                           <?php  
                              $i=1; 
                              foreach($record as $data) 
                              { 
                                ?>
                           <tr>
                              <td><?php echo $i; ?></td>
                              <td><?php echo $data['sub_elements']; ?></td>
                              <td><?php echo $data['unit']; ?></td>
                              <!--<td>
                                 <a href="<?php echo $module_url_path;?>/edit_subelements/<?php echo $data['sub_elements_id'];  ?>" ><button class="btn btn-success btn-sm">Edit</button></a>
                              </td>-->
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