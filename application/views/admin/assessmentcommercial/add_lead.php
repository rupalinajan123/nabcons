<!--Developed by Satish Aurange-->

<div class="content-wrapper" style="min-height: 946px;">


    <!-- Content Header (Page header) -->
    <section class="content-header p-3">
      <h1>
       <?php echo $page_title; ?>
       <div style="float:right; padding:2px;">
        <a  href="<?php echo $module_url_path; ?>"><button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp;View <?php echo $module_title; ?></button></a>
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
            <?php $this->load->view('admin/layout/admin_alert'); ?>
            <div class="card card-primary card-outline">
              <div class="card-body  table-responsive">
                <form role="form" method="post" enctype="multipart/form-data">

           <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>"> 

                  
                    <div class="box-body">
                      <div class="form-group">
                        <label for="exampleInputEmail1">
                                Name <font color="red">*</font>
                        </label>
                        
                        <input type="text" placeholder="Name" name="name" class="form-control" id="name"  value="<?php echo set_value('name'); ?>" >
                        </div>
                      <div class="form-group">
                        <label for="exampleInputPassword1">
                               Email <font color="red">*</font>
                        </label>
                          <input type="text" placeholder="Email" name="emailid" class="form-control" id="emailid" value="<?php echo set_value('emailid'); ?>" >
                        </div>

					   <div class="form-group">
                        <label for="exampleInputEmail1">
                            Mobile <font color="red">*</font>
                        </label>
                        <input type="text" placeholder="Mobile" name="mobile" class="form-control" id="mobile" value="<?php echo set_value('mobile'); ?>" >
                       </div>
                       
                       <div class="form-group">
                            <label for="type_of_lead">
                                Type of Lead <font color="red">*</font>
                            </label>
                            <select name="type_of_lead" id="type_of_lead" class="form-control" >
                                <option value="">Select Type of Lead</option>
                                <option value="EOI">EOI</option>
                                <option value="BID">BID</option>
                                <option value="QUOTE">QUOTE</option>
                                <option value="SAP">SAP</option>
                                <option value="DPR">DPR</option>
                                <option value="ME">ME</option>
                                <option value="IA">Impact Assessment (IA)</option>
                                <option value="PMC">PMC</option>
                                <option value="TPM/IA">TPM/IA</option>
                                <option value="Documentation">Documentation</option>
                            </select>
                       </div>
                        
                        
                        <div class="form-group">
                            <label for="source_of_lead">
                                    Source of Lead <font color="red">*</font>
                            </label>
                            <input type="text" placeholder="Source of Lead" name="source_of_lead" class="form-control" id="source_of_lead"  value="<?php echo set_value('source_of_lead'); ?>" >
                        </div>
                        
                        
                        <div class="form-group">
                            <label for="area_of_operation">
                                Sectors or Area of Operations <font color="red">*</font>
                            </label>
                            <select name="area_of_operation" id="area_of_operation" class="form-control" >
                                <option value="">Select Sectors or Area of Operations</option>
                                <option value="Agriculture">Agriculture</option>
                                <option value="AH">Animal Husbandry</option>
                                <option value="FP">Food Processing</option>
                                <option value="Infrastructure">Infrastructure (Civil)</option>
                                <option value="CC">Climate Change</option>
                                <option value="SES">Socio-economic studies</option>
                                <option value="SL">Skills for livelihood</option>
                                <option value="Banking">Banking others (kindly mention)</option>
                            </select>
                       </div>
                       
                        
                      <div class="form-group">
                        <label for="lead_description">
                                Lead Description <font color="red">*</font>
                        </label>
                        <textarea type="text" placeholder="Lead Description" id="lead_description" name="lead_description" class="form-control ckeditor"  ><?php echo set_value('lead_description'); ?></textarea>
                      </div>
                    
                        <div class="form-group">
                              <label for="document">
                                Document<font color="red">*</font>
                              </label>
                              <br/>
                              <input type="file" name="document" id="document" class="form-control">
            
                              <?php if(!empty($arr_data)){ ?>
                              <br/>
                              <img src="<?php echo base_url(); ?>uploads/leads/internal/<?php echo $arr_data[0]['document']; ?>">
                              <input type="hidden" name="old_document" id="old_document" value="<?php echo $arr_data[0]['document']; ?>">
                              <?php } ?>
                        </div>
 			            
 			            <div class="form-group">
                            <label for="exampleInputEmail1">
                                    Lead Link (If Any) <font color="red"></font>
                            </label>
                            <input type="url" placeholder="Lead Link" name="link" class="form-control" id="link"  value="<?php echo set_value('link'); ?>" >
                        </div>
                        
                        
                     <!--   <div class="form-group">-->
                     <!--   <label for="exampleInputFile">-->
                     <!--Manage BreadCrums-->
                     <!--   </label>-->
                     
                   		<!--	  <div> -->
                     <!--         	 <span style="float:left ; padding-left:10px;">-->
                     <!--         		Home-->
                     <!-- 			</span>-->
                     <!--            <span style="float:left ; padding-left:10px;">-->
                     <!--             <select name="breadcrums1" id="myselect" class="form-control" >-->
                     <!--               <option value="">--Select Breadcrums 1 --</option>-->
                     <!--               <?php //foreach ($firstbread as $first) { ?>-->
                     <!--               <option value="<?php //echo $first['id']; ?>"><?php //echo $first['breadcrum']; ?></option>-->
                     <!--               <?php //} ?>-->
                     <!--               </select>-->
                     <!--           </span>-->
                                <?php // print_r($secondbread);  ?>
                     <!--     <span style="float:left ; padding-left:10px;">-->
                     <!--             <select name="breadcrums2" id="myselect" class="form-control" >-->
                     <!--               <option value="">--Select Breadcrums 2--</option>-->
                     <!--                 <?php //foreach ($secondbread as $sec) {  ?>-->
                     <!--              <option value="<?php //echo $sec['id']; ?>"><?php //echo $sec['breadcrum']; ?></option>-->
                     <!--                <?php //} ?>-->
                     <!--               </select>-->
                     <!--           </span>-->
                                
                     <!--            <span style="float:left ; padding-left:10px;">-->
                     <!--             <select name="breadcrums3" id="myselect" class="form-control" >-->
                     <!--              <option value="">--Select Breadcrums 2--</option>-->
                     <!--                 <?php //foreach ($thirdbread as $third) { ?>-->
                     <!--              <option value="<?php //echo $third['id']; ?>"><?php //echo $third['breadcrum']; ?></option>-->
                     <!--                <?php //} ?>-->
                     <!--                </select>-->
                     <!--           </span>-->
                     <!--           </div>-->
                     <!--   </div>-->
                        
                        <!--<div style="clear:both;"></div><br/>-->
                     <!--  <div class="form-group">-->
                     <!--   <label for="exampleInputEmail1">-->
                     <!--Page Type <font color="red">*</font>-->
                     <!--   </label>-->
                     <!--   <input type="text" placeholder="Page Type"  name="page_type" class="form-control" id="page_type"   value="<?php //echo set_value('page_type'); ?>" >-->
                     <!--       </div>-->
                                             
                      
                     <!--   <div class="form-group">-->
                     <!--   <label for="exampleInputFile">-->
                     <!--Select Status <font color="red">*</font>-->
                     <!--   </label>-->
                     <!--   <select name="status" id="status" style="width:30% " class="form-control" >-->
                      
                     <!--   <option value="Active">Active</option>-->
                     <!--   <option value="Inactive">Inactive</option>-->
                     <!--   </select>-->
                     <!--   </div>-->
                      </div>
                    
                    <div class="box-footer">
                      <button type="submit" class="btn btn-primary sub_but" name="submit" id="add_tender">Submit</button>
                      </div></div>
                    </form>
                </div>
         	 </div>
         </div>
       </div>
      </div>
     </section>
   </div>