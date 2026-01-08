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
        <div class="card card-primary card-outline">
          <?php $this->load->view('admin/layout/admin_alert'); ?>

          <div class="card-body table-responsive">
            <form role="form" method="post" enctype="multipart/form-data">
              <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>"> 
              <div class="box-body">

               <div class="form-group">
                <label for="exampleInputEmail1">
                 Page Type <font color="red">*</font>
               </label>
               <!--  <input type="text" name="page_type" class="form-control" id="page_type"   value="<?php echo $page_info[0]['page_type']; ?>"> -->
               <select name="page_type" class="form-control" onchange="enablepageoptions(this.value)">
                <option value="">--Select Page Type--</option>
                <?php foreach ($page_type_list as $key => $value): ?>
                  <option value="<?php echo $key; ?>" <?php if($page_info[0]['page_type']==$key){echo 'selected="selected"'; }?> ><?php echo $value; ?></option>
                <?php endforeach ?>

              </select>

            </div>


<?php //print_r($page_info) ; ?>
            <div class="form-group">
              <label for="exampleInputEmail1">
                English Title <font color="red">*</font>
              </label>
              <input type="text" name="title_english" class="form-control" id="title_english"  value="<?php echo $page_info[0]['title_english']; ?>">
            </div>
            <div class="form-group">
              <label for="exampleInputPassword1">
               Hindi Title <font color="red">*</font>
             </label>
             <input type="text" name="title_hindi" class="form-control" id="title_hindi"   value="<?php echo $page_info[0]['title_hindi']; ?>">
           </div>

           <div class="form-group">
            <label for="exampleInputEmail1">
              Url Title <font color="red">*</font>
            </label>
            <input type="text" name="url_word" class="form-control" id="url_word"   value="<?php echo $page_info[0]['url_word']; ?>">
          </div>




          <div <?php if($page_info[0]['page_type'] != 'innerpage'){ ?> style= "display: none;" <?php  }?> >
            <div class="form-group" >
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
          Page Description (Hindi ) <font color="red">*</font>
        </label>
        <textarea type="text" id="desc_hindi" name="desc_hindi" class="form-control ckeditor" 
        ><?php echo $page_info[0]['desc_hindi']; ?></textarea>
      </div>


      <div class="form-group"  <?php if($page_info[0]['page_type'] != 'innerpage'){ ?> style= "display: none;" <?php  }?>>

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
          { if($i!=0){ echo ' / '; } 
        echo '<a href='.base_url().'information/details/'.$url.' target="_blank">'.$getbread[0]['breadcrum'].'     </a>';
      }
    }
    $i++;
  }
  ?>
  <div style="clear:both;"></div><br/>
  <div id="only_for_innerpage"  >   
 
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


  <div style="clear:both;"></div><br/>

  <?php if($page_info[0]['page_type'] == 'innerpage'){ ?>


   <input type="checkbox" name="is_sidebar" onclick="show_sidebar_feature('sidebar')" id="is_sidebar" value="yes"   <?php if( $page_info[0]['is_sidebar'] == 'yes' ){ ?> checked="checked" <?php } ?>> Contain Sidebar
    <input type="checkbox" name="is_feature"  id="is_feature"   <?php if( $page_info[0]['is_feature'] == 'yes' ){ ?> checked="checked" <?php } ?> onclick="show_sidebar_feature('feature')"   value="yes"> Contain Feature Details
    <input type="checkbox" name="is_key_resource_person"  id="is_key_resource_person"   <?php if( $page_info[0]['is_key_resource_person'] == 'yes' ){ ?> checked="checked" <?php } ?> onclick="show_sidebar_feature('key_resource')"   value="yes">  Contain Key Resource Person
    <div style="clear:both;"></div><br/>

   <div   <?php if( $page_info[0]['is_sidebar'] == 'yes' ){ ?>  style="display: block;" <?php }else{ ?>   style="display: none;" <?php  } ?>  class="form-group selected_sidebar">
    <label for="exampleInputFile">
     Select Status <font color="red">*</font>
   </label>
  
   <select     name="selected_sidebar" id="selected_sidebar" style="width:30% " class="form-control">
    <option value="">--Select Required Sidebar--</option>
    <?php foreach ($sidebarlist as $sidebars): ?>
     <option value="<?php echo $sidebars['url_word']; ?>" <?php if($page_info[0]['selected_sidebar'] ==$sidebars['url_word']) { echo 'selected="selected"'; } ?> ><?php echo $sidebars['title_english']; ?></option>

   <?php endforeach   ?>

   
   
 </select>
</div>

<div   <?php if( $page_info[0]['is_feature'] == 'yes' ){ ?>  style="display: block;" <?php }else{ ?>   style="display: none;" <?php  } ?> class="feature_english  feature_hindi"  >
<div   class="form-group feature_english" >
  <label for="exampleInputPassword1">
    Feature (English) <font color="red">*</font>
  </label>
  <textarea type="text" placeholder="Feature (English)" id="feature_english" name="feature_english" class="form-control ckeditor"  ><?php echo isset($page_info[0]['feature_english'])&&$page_info[0]['feature_english']!=''?$page_info[0]['feature_english']:set_value('feature_english');   ?></textarea>
</div>

<div    class="form-group feature_hindi">
  <label for="exampleInputPassword1">
    Feature (Hindi) <font color="red">*</font>
  </label>
  <textarea type="text" placeholder="Feature (Hindi)" id="feature_hindi" name="feature_hindi" class="form-control ckeditor"  ><?php echo isset($page_info[0]['feature_hindi'])&&$page_info[0]['feature_hindi']!=''?$page_info[0]['feature_hindi']:set_value('feature_hindi'); ?></textarea>
</div>
</div>


<div   <?php if( $page_info[0]['is_key_resource_person'] == 'yes' ){ ?>  style="display: block;" <?php }else{ ?>   style="display: none;" <?php  } ?> class="key_resource_english  key_resource_hindi"  >
<div   class="form-group key_resource_english" >
  <label for="exampleInputPassword1">
    Key Resource Person (English) <font color="red">*</font>
  </label>
  <textarea type="text" placeholder="Key Resource Person (English)" id="key_resource_english" name="key_resource_english" class="form-control ckeditor"  ><?php echo isset($page_info[0]['resource_person_english'])&&$page_info[0]['resource_person_english']!=''?$page_info[0]['resource_person_english']:set_value('resource_person_english');   ?></textarea>
</div>

<div    class="form-group key_resource_hindi">
  <label for="exampleInputPassword1">
    Key Resource Person (Hindi) <font color="red">*</font>
  </label>
  <textarea type="text" placeholder="Feature (Hindi)" id="key_resource_hindi" name="key_resource_hindi" class="form-control ckeditor"  ><?php echo isset($page_info[0]['resource_person_hindi'])&&$page_info[0]['resource_person_hindi']!=''?$page_info[0]['resource_person_hindi']:set_value('resource_person_hindi'); ?></textarea>
</div>
</div>

<?php } ?>

</div>
  



</div>
</div>



<div style="clear:both;"></div><br/>



<div class="form-group">
  <label for="exampleInputFile">
     Select Status <font color="red">*</font>
   </label>

   <select name="status" id="status" style="width:30% " class="form-control">

    <option value="Active" <?php if($page_info[0]['status']=='Active') {echo 'selected="selected"' ; }?>>Active</option>
    <option value="Inactive" <?php if($page_info[0]['status']=='Inactive') {echo 'selected="selected"' ; }?>>Inactive</option>
  </select>
</div>

<div class="box-footer">
  <button type="submit" class="btn btn-primary sub_but" name="submit" id="add_tender">Submit</button>
</div>

</div>


</form>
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
        
       $("#selected_sidebar").attr("required", true);
     }
     else
     {
         $('.selected_sidebar').hide();
         $("#selected_sidebar").removeAttr("required");
    }

  }
  if(value == 'feature')
  {
    
     
    if ($('#is_feature').is(":checked"))
    {
       $('.feature_english,.feature_hindi').show();
      /* $("#feature_english").attr("required", true);
       $("#feature_hindi").attr("required", true);*/

   }
   else
   {
      $('.feature_english,.feature_hindi').hide();
/*      $("#feature_english").removeAttr("required");
      $("#feature_hindi").removeAttr("required");*/
     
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