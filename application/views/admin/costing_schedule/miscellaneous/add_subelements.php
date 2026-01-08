<div class="content-wrapper" style="min-height: 946px;">
<!-- Content Header (Page header) -->
<section class="content-header p-3">
   <h1>
      <?php echo $page_title; ?>
      <div style="float:right; padding:2px;">
         <a  href="<?php echo $module_url_path;?>"><button class="btn bg-info margin">Back</button></a>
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
            <div class="box box-primary">
               <? $this->load->view('admin/layout/admin_alert') ?>
               <div class="card card-primary card-outline">
                  <div class="card-body">
                     <div class="box-body">
                        <div id="content-div"></div>
                        <div id="alert-message" ></div>
                        <form method="post" enctype="multipart/form-data" id="costing-form" name="costing_form" action="<?php echo $module_url_path;?>/save_single_element">
                           <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                           <input type="hidden" name="main_element_id" id="main_element_id" value="<?php echo $main_element_id; ?>">
                           <div class="form-group">
                              <label for="exampleInputEmail1">
                              Sub Elements <font color="red">*</font>
                              </label>
                              <input type="text" name="subelements" id="subelements" value="<?php echo set_value('', (!empty($record) && array_key_exists('sub_elements',$record[0])) ? $record[0]['sub_elements'] : '')?>" class="form-control subelements validate" required="">
                           </div>
                           <div class="form-group">
                              <label for="exampleInputEmail1">
                              Unit <font color="red">*</font>
                              </label>
                              <input type="text" name="unit" id="unit" value="<?php echo set_value('', (!empty($record) && array_key_exists('unit',$record[0])) ? $record[0]['unit'] : '')?>" class="form-control unit validate" required="">
                           </div>
                           <div class="box-footer">
                              <input type="submit" class="btn btn-primary sub_but" name="submit"  value="Submit" id="btn_submit">
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
</section>
</div>