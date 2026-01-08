
<div class="content-wrapper" style="min-height: 946px;">


    <!-- Content Header (Page header) -->
    <section class="content-header p-3">
      <h1>
       <?php echo $page_title; ?>
       <div style="float:right; padding:2px;">
        <a  href="<?php echo $module_url_path; ?>"><button class="btn bg-info margin">Back</button></a>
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
                     Page Type <font color="red">*</font>
                        </label>
                      
                        <select name="page_type" class="form-control" old_onchange="enablepageoptions(this.value)">
                          <option value="">--Select Page Type--</option>
                           <?php foreach ($page_type_list as $key => $value): ?>
                              <option value="<?php echo $key; ?>"><?php echo $value; ?></option>
                           <?php endforeach ?>

                        </select>
                       </div>



                      <div class="form-group">
                        <label for="exampleInputEmail1">
                      English Title <font color="red">*</font>
                        </label>
                        
                        <input type="text" placeholder="English Title" name="title_english" class="form-control" id="title_english"  value="<?php echo set_value('title_english'); ?>" required>
                        </div>
                      


                      <div class="form-group">
                        <label for="exampleInputPassword1">
                       Hindi Title <font color="red">*</font>
                        </label>
                          <input type="text" placeholder="Hindi Title" name="title_hindi" class="form-control" id="title_hindi"   value="<?php echo set_value('title_hindi'); ?>" required>
                        </div>

					          <div class="form-group">
                        <label for="exampleInputEmail1">
                      Url Title <font color="red">*</font>
                        </label>
                        <input type="text" placeholder="Url Title" name="url_word" class="form-control" id="url_word"   value="<?php echo set_value('url_word'); ?>" required>
                            </div>
                           
                      <div class="form-group">
                        <label for="exampleInputPassword1">
                      Page Description (English) <font color="red">*</font>
                        </label>
                      <textarea type="text" placeholder="Page Description (English)" id="desc_english" name="desc_english" class="form-control ckeditor"  required><?php echo set_value('desc_english'); ?></textarea>
                       </div>

 			           <div class="form-group">
                        <label for="exampleInputPassword1">
                      Page Description (Hindi) <font color="red">*</font>
                        </label>
                      <textarea type="text" placeholder="Page Description (Hindi)" id="desc_hindi" name="desc_hindi" required class="form-control ckeditor" 
                      ><?php echo set_value('desc_hindi'); ?></textarea>
                       </div>
                        
                     <div id="only_for_innerpage" style="display:none;">    
                            <div class="form-group">
                                <label for="exampleInputFile">
                             Manage BreadCrums
                                </label>
                             
                           			  <div> 
                                      	 <span style="float:left ; padding-left:10px;">
                                      		Home
                              			</span>
                                         <span style="float:left ; padding-left:10px;">
                                          <select name="breadcrums1" id="myselect" class="form-control" >
                                            <option value="">--Select Breadcrums 1 --</option>
                                            <?php foreach ($firstbread as $first) { ?>
                                            <option value="<?php echo $first['id']; ?>"><?php echo $first['breadcrum']; ?></option>
                                            <?php } ?>
                                            </select>
                                        </span>
                                        <?php // print_r($secondbread);  ?>
                                  <span style="float:left ; padding-left:10px;">
                                          <select name="breadcrums2" id="myselect" class="form-control" >
                                            <option value="">--Select Breadcrums 2--</option>
                                              <?php foreach ($secondbread as $sec) {  ?>
                                           <option value="<?php echo $sec['id']; ?>"><?php echo $sec['breadcrum']; ?></option>
                                             <?php } ?>
                                            </select>
                                        </span>
                                        
                                         <span style="float:left ; padding-left:10px;">
                                          <select name="breadcrums3" id="myselect" class="form-control" >
                                           <option value="">--Select Breadcrums 2--</option>
                                              <?php foreach ($thirdbread as $third) { ?>
                                           <option value="<?php echo $third['id']; ?>"><?php echo $third['breadcrum']; ?></option>
                                             <?php } ?>
                                             </select>
                                        </span>
                                        </div>
                                </div>
                                  <div style="clear:both;"></div><br/>
                               <input type="checkbox" name="is_sidebar" onclick="show_sidebar_feature('sidebar')" id="is_sidebar" value="yes" > Contain Sidebar
                                <input type="checkbox" name="is_feature"  id="is_feature"   onclick="show_sidebar_feature('feature')"   value="yes"> Contain Feature Details
                                <input type="checkbox" name="is_key_resource_person"  id="is_key_resource_person"   onclick="show_sidebar_feature('key_resource')"   value="yes"> Contain Key Resource Person


                                <div style="clear:both;"></div><br/>

                                  <div style="display: none;" class="form-group selected_sidebar">
                                <label for="exampleInputFile">
                             Select Status <font color="red">*</font>
                                </label>
                                <select name="selected_sidebar" id="selected_sidebar" style="width:30% " class="form-control" >
                                  <option value="">--Select Required Sidebar--</option>
                                <?php foreach ($sidebarlist as $sidebars): ?>
                                   <option value="<?php echo $sidebars['url_word']; ?>"><?php echo $sidebars['title_english']; ?></option>

                                <?php endforeach ?>
                               
                               
                                </select>
                                </div>



                                  <div  style="display: none;" class="form-group feature_english" >
                                      <label for="exampleInputPassword1">
                                    Feature (English) <font color="red">*</font>
                                      </label>
                                    <textarea type="text" placeholder="Feature (English)" id="feature_english" name="feature_english" class="form-control ckeditor"  ><?php echo set_value('feature_english'); ?></textarea>
                                     </div>

                                      <div  style="display: none;" class="form-group feature_hindi">
                                      <label for="exampleInputPassword1">
                                    Feature (Hindi) <font color="red">*</font>
                                      </label>
                                    <textarea type="text" placeholder="Feature (Hindi)" id="feature_hindi" name="feature_hindi" class="form-control ckeditor"  ><?php echo set_value('feature_hindi'); ?></textarea>
                                     </div>


                                     <div  style="display: none;" class="form-group key_resource_english" >
                                      <label for="exampleInputPassword1">
                                        Key Resource Person (English) <font color="red">*</font>
                                      </label>
                                        <textarea type="text" placeholder="Feature (English)" id="key_resource_english" name="key_resource_english" class="form-control ckeditor"  ><?php echo set_value('key_resource_english'); ?></textarea>
                                     </div>

                                      <div  style="display: none;" class="form-group key_resource_hindi">
                                        <label for="exampleInputPassword1">
                                          Key Resource Person (Hindi) <font color="red">*</font>
                                        </label>
                                        <textarea type="text" placeholder="Feature (Hindi)" id="key_resource_hindi" name="key_resource_hindi" class="form-control ckeditor"  ><?php echo set_value('key_resource_hindi'); ?></textarea>
                                     </div>

                                </div>

                                <div class="form-group">
                                <label for="exampleInputFile">
                             Select Status <font color="red">*</font>
                                </label>
                                <select name="status" id="status" style="width:30% " class="form-control" required>
                              
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                                </select>
                                </div>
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

   <script>

    function enablepageoptions(val)
    { 
        if(val == 'innerpage')
        {
          $("#only_for_innerpage").css("display", "block")
        }
        else
        {
          $("#only_for_innerpage").css("display", "none")
        }
    }

    function show_sidebar_feature(value)
    {
      if(value == 'sidebar')
      {

        if ($('#is_sidebar').is(":checked"))
        {
           $('.selected_sidebar').show();
        }
        else
        {
            $('.selected_sidebar').hide();
        }

      }
      if(value == 'feature')
      {
         
          if ($('#is_feature').is(":checked"))
          {
             $('.feature_english,.feature_hindi').show();
          }
          else
          {
              $('.feature_english,.feature_hindi').hide();
          }
      }

      if(value == 'key_resource')
      {
         
          if ($('#is_key_resource_person').is(":checked"))
          {
             $('.key_resource_english,.key_resource_hindi').show();
          }
          else
          {
              $('.key_resource_english,.key_resource_hindi').hide();
          }
      }
    }

   </script>