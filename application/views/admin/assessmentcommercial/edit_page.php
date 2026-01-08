<div class="content-wrapper" style="min-height: 946px;">
    <!-- Content Header (Page header) -->
    <section class="content-header p-3">
      <h1>
       <?php echo $page_title; ?>
       <div style="float:right; padding:2px;">
        <a  href="<?php echo $module_url_path; ?>/add"><button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp;Add <?php echo $module_title; ?></button></a>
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
            <?php $this->load->view('admin/layout/admin_alert'); ?>
            
            <div class="card-body table-responsive">
                <form role="form" method="post" enctype="multipart/form-data">
                <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>"> 
                    <div class="box-body">
                      <div class="form-group">
                        <label for="exampleInputEmail1">
                      English Title <font color="red">*</font>
                        </label>
                        <input type="text" name="title_english" class="form-control" id="title_english"  value="<?php echo $page_info[0]['title_english']; ?>">
                        </div>
                      <div class="form-group">
                        <label for="exampleInputPassword1">
                       Marathi Title <font color="red">*</font>
                        </label>
                          <input type="text" name="title_marathi" class="form-control" id="title_marathi"   value="<?php echo $page_info[0]['title_marathi']; ?>">
                        </div>

					   <div class="form-group">
                        <label for="exampleInputEmail1">
                      Url Title <font color="red">*</font>
                        </label>
                        <input type="text" name="url_word" class="form-control" id="url_word"   value="<?php echo $page_info[0]['url_word']; ?>">
                            </div>
                           
                    
                     <div class="form-group">
                        <label for="exampleInputPassword1">
                   Meta Keywords <font color="red">*</font>
                        </label>
                      <textarea type="text" id="meta_keyword" name="meta_keyword" class="form-control " ><?php echo $page_info[0]['meta_keyword']; ?></textarea>
                       </div>
                       
                        <div class="form-group">
                        <label for="exampleInputPassword1">
                   Meta Description <font color="red">*</font>
                        </label>
                      <textarea type="text" id="meta_desc" name="meta_desc" class="form-control "  ><?php echo $page_info[0]['meta_desc']; ?></textarea>
                       </div>

                    
                    
                      <div class="form-group">
                        <label for="exampleInputPassword1">
                      Page Description (English) <font color="red">*</font>
                        </label>
                      <textarea type="text" id="desc_english" name="desc_english" class="form-control ckeditor" 
                    ><?php echo $page_info[0]['desc_english']; ?></textarea>
                       </div>

 			 <div class="form-group">
                        <label for="exampleInputPassword1">
                      Page Description (Marathi ) <font color="red">*</font>
                        </label>
                      <textarea type="text" id="desc_marathi" name="desc_marathi" class="form-control ckeditor" 
                    ><?php echo $page_info[0]['desc_marathi']; ?></textarea>
                       </div>
                        
                        
                        <div class="form-group">
                        
                        <label for="exampleInputFile">
                     Manage BreadCrums
                        </label><br/><br/>
                     <?php $bread_array =explode('-',$page_info[0]['breadcrums']); 
					 	$i=0;$url="";
						?>
                        Breadcrum already exists as : <a href="<?php echo base_url(); ?>" target="_blank">Home</a> /
                        <?php 
						
						foreach($bread_array as $bread_array )
						{  
							if($bread_array!="")
							{
								$getbread = $this->master_model->getRecords("breadcrums",array("id"=>$bread_array));
								
								$index_val  ="";
								  if(isset($getbread[0]['index'])){
									  $index_val  =  $getbread[0]['index'];
									  }
								  
								if($index_val==1 && $getbread[0]['url1']!="")
								{$url = $getbread[0]['url1'];   $b1 = $getbread[0]['id'];}
								if($index_val==2 && $getbread[0]['url2']!="")
								{$url = $getbread[0]['url2'];  $b2=  $getbread[0]['id'];}
								if($index_val==3 && $getbread[0]['url3']!="")
								{$url =$getbread[0]['url3'];   $b3=  $getbread[0]['id']; }
								
								if($url!="")
								{	if($i!=0){ echo ' / '; } 
									echo '<a href='.base_url().'information/details/'.$url.' target="_blank">'.$getbread[0]['breadcrum'].'     </a>';
								}
							}
							$i++;
						}
					?>
                      <div style="clear:both;"></div><br/>
                   			  <div> 
                              	 <span style="float:left ; padding-left:10px;">
                              		Home
                      			</span>
                                 <span style="float:left ; padding-left:10px;">
                                  <select name="breadcrums1" id="myselect" class="form-control" >
                                    <option value="">--Select Breadcrums 1 --</option>
                                    <?php foreach ($firstbread as $first) { ?>
                                    <option value="<?php echo $first['id']; ?>"  <?php if(isset($b1) && $first['id']==$b1) { echo 'selected="selected"'; } ?>><?php echo $first['breadcrum']; ?></option>
                                    <?php } ?>
                                    </select>
                                </span>
                                <?php // print_r($secondbread);  ?>
                                  <span style="float:left ; padding-left:10px;">
                                  <select name="breadcrums2" id="myselect" class="form-control" >
                                    <option value="">--Select Breadcrums 2--</option>
                                      <?php foreach ($secondbread as $sec) {  ?>
                                   <option value="<?php echo $sec['id']; ?>" <?php if(isset($b2) && $sec['id']==$b2) { echo 'selected="selected"'; } ?>><?php echo $sec['breadcrum']; ?></option>
                                     <?php } ?>
                                    </select>
                                </span>
                                
                                  <span style="float:left ; padding-left:10px;">
                                  <select name="breadcrums3" id="myselect" class="form-control" >
                                   <option value="">--Select Breadcrums 2--</option>
                                      <?php foreach ($thirdbread as $third) { ?>
                                   <option value="<?php echo $third['id']; ?>" <?php if(isset($b3) && $third['id']==$b3) { echo 'selected="selected"'; } ?>><?php echo $third['breadcrum']; ?></option>
                                     <?php } ?>
                                     </select>
                                </span>
                                </div>
                        </div>
                        
                           <div style="clear:both;"></div><br/>
                       <div class="form-group">
                        <label for="exampleInputEmail1">
                     Page Type <font color="red">*</font>
                        </label>
                        <input type="text" name="page_type" class="form-control" id="page_type"   value="<?php echo $page_info[0]['page_type']; ?>">
                            </div>
                                             
                      
                        <div class="form-group">
                        <label for="exampleInputFile">
                     Select Status <font color="red">*</font>
                        </label>
                      
                         <select name="status" id="status" style="width:30% " class="form-control">
                       
                        <option value="Active" <?php if($page_info[0]['status']=='Active') {echo 'selected="selected"' ; }?>>Active</option>
                        <option value="Inactive" <?php if($page_info[0]['status']=='Inactive') {echo 'selected="selected"' ; }?>>Inactive</option>
                        </select>
                        </div>
                      </div>
                    
                    <div class="box-footer">
                      <button type="submit" class="btn btn-primary sub_but" name="submit" id="add_tender">Submit</button>
                      </div>
                    </form>
                </div>
         	 </div>
         </div>
       </div>
      </div>
     </section>

   </div>