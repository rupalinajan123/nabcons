<!--<div class="content-wrapper" style="min-height: 946px;">
  
  <section class="content-header p-3">
    <h1>
      <?php echo $module_title; ?>
      <div style="float:right; padding:2px;">
        <a  href="<?php echo $module_url_path; ?>/add"><button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp;Add <?php echo $module_title; ?></button></a>
      </div>
      <div style="float:right; padding:2px;">
        <a  href="<?php echo $module_url_path; ?>/myblog"><button class="btn bg-info margin">My Blogs</button></a>
      </div>  
    </h1>
  </section>

  <span class="clearfix"> </span>
  <?php $back = $this->uri->segment(3);
  ?>
  
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        
        <div class="col-md-12">
          
          <div class="card card-primary card-outline">


            <div class="card-body table-responsive" style="overflow:hidden;">

              <?php $this->load->view('admin/layout/admin_alert'); ?>
              <?php  if(count($arr_data) > 0 ) 
              { ?>
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>No.</th>
                      <th>Blog English </th>
                   
                      <th>Date </th>
                     <?php 
                      if($user_role == 'Admin')
                      { 
                     ?>
                      <th>Status</th> 
                    <?php }?>

                      <th>Action</th>

                    </tr>
                  </thead>
                  <tbody>
                   <?php  
                   $i=1; 
                   foreach($arr_data as $info) 
                   { 
                     ?>
                     <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php
                      echo isset($info['name_english'])&&$info['name_english']!=''?cut_str($info['name_english'],50):''; ?></td>
                    
                      <td><?php  
                      echo isset($info['blog_date'])&&$info['blog_date']!=''?
                      $info['blog_date']:'';
                      ?></td>

                      <?php if($user_role == 'Admin')
                        {
                      ?>
                      <td> 


                     
                        <?php  if($info['is_admin_approve']=="no"){ ?>

                        <select name="status" id="status" class="form-control" onchange="ajax_status(<?php echo $info['id'];?>,this.value)">
                          <option value="no" <?php if($info['is_admin_approve']=="no") echo 'selected';?>>Not Approved</option>
                          <option value="internal" <?php if($info['type']=='internal' && $info['is_admin_approve']=="yes") echo 'selected';?>>Approve for Internal</option>
                          <option value="external" <?php if($info['type']=='external' && $info['is_admin_approve']=="yes") echo 'selected';?>>Approve for External</option>
                        </select>
                        
                        <?php }else{ ?>
                        <?php      if($info['is_active']=="yes"){ ?>
                        <a href="<?php echo $module_url_path ?>/active_inactive/<?php echo $info['id'].'/'.$info['is_active']; ?>"><button class="btn btn-success btn-sm">Active </button> </a><?php } else if($info['is_active']=="no"){ ?>

                        <a href="<?php echo $module_url_path ?>/active_inactive/<?php echo $info['id'].'/'.$info['is_active']; ?>"><button class="btn btn-danger btn-sm">Block</button> </a><?php }   } ?>

                      </td> 

                    <?php }?>

                      <td>
                           
                        <a href="<?php echo $module_url_path ?>/blog_details/<?php echo $info['id']; ?>"><button class="btn btn-success btn-sm">View</button> </a>
                          &nbsp;

                        <?php 
                      if($user_role == 'Admin')
                      { 
                     ?>
                        <a href="<?php echo $module_url_path;?>/edit/<?php echo $info['id'];  ?>" ><button class="btn btn-success btn-sm">Edit</button></a>

                        
                        &nbsp;
                        <a href="<?php echo $module_url_path;?>/delete/<?php echo $info['id']?>" onclick="return confirm_action(this,event,'Do you really want to delete this record ?')" class="con_delete"><button class="btn btn-danger btn-sm">Delete</button></a>
                      <?php }?>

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
  
</div>-->

<!-------------------------------------------->




<style>
.card1 {
  box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
  transition: 0.3s;
  width: 100%;
  border-radius: 5px;
  padding: 5px;
  min-height: 420px;
  margin-bottom: 20px;
}

.card1:hover {
  box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2);
}

.container1 {
  padding: 2px 16px;
}

p.groove {border-top: 3px solid #4c841b; width: 100%}
</style>

<div class="content-wrapper" style="min-height: 946px;">

  <section class="content-header p-3">
    <h1>
      <?php echo $module_title; ?>
      <div style="float:right; padding:2px;">
        <a  href="<?php echo $module_url_path; ?>/add"><button class="btn bg-info margin"><i class="fa fa-plus"></i>&nbsp;Add <?php echo $module_title; ?></button></a>
      </div>
      <div style="float:right; padding:2px;">
        <a  href="<?php echo $module_url_path; ?>/myblog"><button class="btn bg-info margin">My Blogs</button></a>
      </div>  
    </h1>
  </section>

  <span class="clearfix"> </span>
  <?php $back = $this->uri->segment(3);
  ?>
  
  <section class="content blog_main">
    <div class="container-fluid">
      <div class="row">
        <p class="groove">

          <div class="col-md-12">
            <?php $this->load->view('admin/layout/admin_alert'); ?>
          </div>

          <?php  if(count($arr_data) > 0 ) 
          { 
           $i=1; 
           foreach($arr_data as $info) 
           { 
            ?>
            <div class="col-md-4">
              <div class="box box-primary">

                <div class="card1">
                  <?php if($info['image_name']!=''){?>
                  <img src="<?php echo base_url(); ?>uploads/blog/<?php echo $info['image_name']; ?>" width="330px" height="200px">
                  <? }?>
                  <div class="container1">
                    <b class="blog_title">
                      <?php
           
                      if($info['language']=='both' or $info['language']=='english') echo wordwrap($info['name_english'],45,"\n");
                      elseif($info['language']=='both' or $info['language']=='hindi') echo wordwrap($info['name_hindi'],45,"\n");
                      ?>
                    </b>

                    <p class="blog_data">
                      <?php 
                      $info['description_english'] = strip_tags($info['description_english']);
                      $info['description_hindi'] = strip_tags($info['description_hindi']);

                      if($info['language']=='both' or $info['language']=='english')
                      { 
                        if(strlen($info['description_english']) > 150){ echo substr($info['description_english'],0,150).'...'; } else { echo $info['description_english']; }  ; 
                      }
                      elseif($info['language']=='both' or $info['language']=='hindi') 
                      {
                       if(strlen($info['description_hindi']) > 150){ echo substr($info['description_hindi'],0,150).'...'; } else { echo $info['description_hindi']; }  ;
                     }
                     ?>
                   </p> 

                   <?php if($user_role == 'Admin'){?>
                   <p>
                    <?php  if($info['is_admin_approve']=="no"){ ?>

                    <select name="status" id="status" class="form-control " onchange="return confirm_action_new(this,event,'Do you really want to change status ?',<?php echo $info['id'];?>,this.value);" >
                      <option value="no" <?php if($info['is_admin_approve']=="no") echo 'selected';?>>Pending</option>
                      <option value="internal" <?php if($info['type']=='internal' && $info['is_admin_approve']=="yes") echo 'selected';?>>Approve for Internal</option>
                      <option value="external" <?php if($info['type']=='external' && $info['is_admin_approve']=="yes") echo 'selected';?>>Approve for External</option>
                      <option value="both" <?php if($info['type']=='both' && $info['is_admin_approve']=="yes") echo 'selected';?>>Approve for Both</option>
                      <option value="rejected" <?php if($info['is_admin_approve']=="rejected") echo 'selected';?>>Rejected</option>
                    </select><br>

                    <?php }elseif($info['is_admin_approve']=="rejected"){?>

                    <a href="javascript:void(0);"><button class="btn btn-danger btn-sm">Rejected</button></a>

                    <?php }else{ ?>
                    <?php  if($info['is_active']=="yes"){ ?>
                    <a href="<?php echo $module_url_path ?>/active_inactive/<?php echo $info['id'].'/'.$info['is_active']; ?>"><button class="btn btn-success btn-sm">Active </button> </a><?php } else if($info['is_active']=="no"){ ?>

                    <a href="<?php echo $module_url_path ?>/active_inactive/<?php echo $info['id'].'/'.$info['is_active']; ?>"><button class="btn btn-danger btn-sm">Block</button> </a><?php }   } ?>

                    <?php }?>

                    &nbsp;

                    <a href="<?php echo $module_url_path ?>/blog_details/<?php echo $info['id']; ?>"><button class="btn btn-success btn-sm">View</button> </a>
                    &nbsp;

                    <?php 
                    if($user_role == 'Admin')
                    { 
                     ?>
                     <a href="<?php echo $module_url_path;?>/edit/<?php echo $info['id'];  ?>" ><button class="btn btn-success btn-sm">Edit</button></a>


                     &nbsp;
                     <a href="<?php echo $module_url_path;?>/delete/<?php echo $info['id']?>" onclick="return confirm_action(this,event,'Do you really want to delete this record ?')" class="con_delete"><button class="btn btn-danger btn-sm">Delete</button></a>
                     <?php }?>


                   </p>
                 </div>
               </div>
             </div> 
           </div>
           <?php }

         } else{
          echo  '<div class="col-md-12"><div class="alert alert-danger alert-dismissable">
          <i class="fa fa-ban"></i>
          <b>Alert!</b>
          Sorry No records available
          </div></div>' ;
        } ?>

      </p>
    </div>
  </div>
</section>
</div>


<script type="text/javascript">
  function ajax_status(id,val)
  {
    if(val!='' && val!='no' && id!='')
    {
      $.ajax({
        url: "<?php echo $module_url_path ?>/approve",
        type: 'POST',
        dataType: 'json',
        async:true,
        data: { 'id':id,'type':val },
        success: function (response) {
          window.location.reload();
        }
      });
    }

  }

  function confirm_action_new(ref,evt,msg,id,val)
  {

   var msg = msg || false;



   evt.preventDefault();  

   swal({

    title: "Are you sure ?",

    text: msg,

    type: "warning",

    showCancelButton: true,

    confirmButtonColor: "#0aa89e",

    confirmButtonText: "Yes",

    cancelButtonText: "No",

    closeOnConfirm: false,

    closeOnCancel: true

  },

  function(isConfirm)

  {

    if(isConfirm==true)

    {
                        //alert('sdfdsf');
                        ajax_status(id,val);
                        // window.location = $(ref).attr('href');

                      }
                      else
                      {
                        $('#status').val('no');
                      }

                    });

 } 
</script>