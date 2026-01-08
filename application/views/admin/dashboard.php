<?php  //if($this->session->userdata('user_id')=="") { redirect(base_url().'webmanager/admin'); }   ?>
  <?php //$this->load->view('admin/layout/admin_sidebar');?>
   <!-- Content Wrapper. Contains page content -->
   
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <style>
    .modal-content{
    position: relative;
    display: flex;
    flex-direction: column;
    margin-top: 50%;
}
</style>
<?php 
$user_details = get_user_details();
if(!isset($user_details) || $user_details['designation'] == NULL ){ ?>
<div id="profile-modal" class="modal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-body">
     <center><b><h4>Your profile is not completed!</h4></b></center>
          <center><a href="<?php echo base_url().$this->config->item('admin_panel_slug')."/profile" ?>"><b>Click Here</b></a> To Complete Profile</center><br/>
      </div>
    </div>
  </div>
  
</div>

<?php } ?>

<?php if(hasPermission(1)) {  ?>
   <section class="content">
      <div class="container-fluid">
<!-- 
<script src="https://code.jquery.com/jquery-3.3.1.min.js" integrity="sha256-FgpCb/KJQlLNfOu91ta32o/NMZxltwRo8QtmkMRdAu8=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script> -->


         <?php /*
     $user_details = get_user_details();
     if(!isset($user_details) || $user_details['designation'] == NULL ){ ?>
          <a href="<?php echo base_url().$this->config->item('admin_panel_slug')."/profile" ?>" class="btn btn-danger btn-block"><b>Please complete your profile!</b></a><br/>
        <?php }*/ ?>
          <div class="row">
          <div class="col-lg-3 col-6">
            
            <div class="small-box bg-info">
              <div class="inner">
                <h3><?php if(isset($active_tender_count) && $active_tender_count > 0){echo $active_tender_count;}else{echo 0;} ?></h3>

                <p>Active Tenders</p>
              </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <a href="<?php echo base_url().$this->config->item('admin_panel_slug')."/tender" ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
           
            <div class="small-box bg-success">
              <div class="inner">
                <h3><?php if(isset($empanelment_count) && $empanelment_count > 0){echo $empanelment_count;}else{echo 0;} ?></h3>

                <p>Total Empanelment</p>
              </div>
              <div class="icon">
                <i class="ion ion-stats-bars"></i>
              </div>
              <a href="<?php echo base_url().$this->config->item('admin_panel_slug')."/nes/consultant_agency" ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
           
            <div class="small-box bg-warning">
              <div class="inner">
                <h3><?php if(isset($lead_count) && $lead_count > 0){echo $lead_count;}else{echo 0;} ?></h3>

                <p>Total Leads</p>
              </div>
              <div class="icon">
                <i class="ion ion-person-add"></i>
              </div>
              <a href="<?php echo base_url().$this->config->item('admin_panel_slug')."/nlms/leads" ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
           
            <div class="small-box bg-danger">
              <div class="inner">
                <h3><?php if(isset($project_count) && $project_count > 0){echo $project_count;}else{echo 0;} ?></h3>

                <p>Total Projects</p>
              </div>
              <div class="icon">
                <i class="ion ion-pie-graph"></i>
              </div>
              <a href="<?php echo base_url().$this->config->item('admin_panel_slug')."/NEFS_Project" ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
        </div>
        </div>
  </section> 
<?php } ?>


<style type="text/css">
  .blog_main p.blog_data { height: 115px;}
  .box.box-primary { background: #fff;}
</style>

  <section class="content blog_main">
    <div class="container-fluid">
      <div class="row">
        
    <?php foreach($arr_data_blog as $info) 
           { 
            ?>
            <div class="col-md-3">
              <div class="box box-primary">

                <div class="card1">
                  <?php if($info['image_name']!=''){?>
                  <img src="<?php echo base_url(); ?>uploads/blog/<?php echo $info['image_name']; ?>" width="330px" height="200px">
                  <?php }?>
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
                    <a href="<?php echo base_url() ?>webmanager/blog/active_inactive/<?php echo $info['id'].'/'.$info['is_active']; ?>"><button class="btn btn-success btn-sm">Active </button> </a><?php } else if($info['is_active']=="no"){ ?>

                    <a href="<?php echo base_url() ?>webmanager/blog/active_inactive/<?php echo $info['id'].'/'.$info['is_active']; ?>"><button class="btn btn-danger btn-sm">Block</button> </a><?php }   } ?>

                    <?php }?>

                    &nbsp;

                    <a href="<?php echo base_url() ?>webmanager/blog/blog_details/<?php echo $info['id']; ?>"><button class="btn btn-success btn-sm">View</button> </a>
                    &nbsp;

                    <?php 
                    if($user_role == 'Admin')
                    { 
                     ?>
                     <a href="<?php echo base_url() ?>webmanager/blog/edit/<?php echo $info['id'];  ?>" ><button class="btn btn-success btn-sm">Edit</button></a>


                     &nbsp;
                     <a href="<?php echo base_url() ?>webmanager/blog/delete/<?php echo $info['id']?>" onclick="return confirm_action(this,event,'Do you really want to delete this record ?')" class="con_delete"><button class="btn btn-danger btn-sm">Delete</button></a>
                     <?php }?>


                   </p>
                 </div>
               </div>
             </div> 
           </div>
           <?php } ?>
 
  </div>
</div>
</section>


<section class="content">
  <div class="container-fluid">

    <div class="row">


      <!-- left column -->
            <div class="col-md-6">
          <section class="content pb-3">
            <div class="h-100">
            <div class="card card-row card-primary">
                      <div class="card-header">
                        <h3 class="card-title">
                         Advisories
                        </h3>
                        <div class="box-tools pull-right ">
                          <a href="javascript:void(0)" class=" showhide fa fa-minus" data-toggle="collapse" data-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample"></a>
                        </div>
                      </div>
                      <div class="collapse show" id="collapseExample">
                      <div class="card-body">
                        <?php
                         if(count($advisories_info) > 0 ) 
                           {
                        ?>
                        <div class="card card-outline">
                          <?php  

                         
                              foreach($advisories_info as $info) 
                              { 
                                 ?>
                                    <div class="card-header">
                                      <h5 class="card-title">
                                        <a href="<?php echo base_url(); ?>webmanager/advisory/details/<?php echo $info['id'];?>">
                                          <?php echo $info['title'];?>
                                          </a>
                                        </h5>
                                    </div>
                              <?php
                              }
                            
                            ?>
                      
                        </div>
                        <a href="<?php echo base_url(); ?>webmanager/advisory/index/Advisories" class="btn float-right btn-success btn-sm mt-5" >
                        More
                        </a>
                        <?php
                      }
                         ?>
                      </div>
                     </div>
                    </div>

            </div>
          </section>
        </div>



        <div class="col-md-6">
          <section class="content pb-3">
            <div class="h-100">
            <div class="card card-row card-primary">
                      <div class="card-header">
                        <h3 class="card-title">
                         Policies
                        </h3>
                        <div class="box-tools pull-right ">
                          <a href="javascript:void(0)" class="showhide fa fa-minus" data-toggle="collapse" data-target="#collapseExample1" aria-expanded="false" aria-controls="collapseExample" ></a>
                        </div>
                      </div>
                      <div class="collapse show" id="collapseExample1">
                     <div class="card-body">
                      <?php
                      if(count($policies_info) > 0 ) 
                           {
                      ?>
                        <div class="card card-outline">
                          <?php  

                          
                              foreach($policies_info as $info) 
                              { 
                                 ?>
                                    <div class="card-header">
                                      <h5 class="card-title">
                                        <a href="<?php echo base_url(); ?>webmanager/advisory/details/<?php echo $info['id'];?>">
                                        <?php echo $info['title'];?>
                                        </a>
                                      </h5>
                                    </div>
                              <?php
                              }
                            
                            ?>
                      
                        </div>
                        <a href="<?php echo base_url(); ?>webmanager/advisory/index/Policies" class="btn btn-success float-right btn-sm mt-5" >
                        More
                        </a>
                      <?php }?>
                      </div>
                      </div>
                    </div>

            </div>
          </section>
        </div>



          <div class="col-md-6">
                    <section class="content pb-3">
                      <div class="h-100">
                      <div class="card card-row card-primary">
                                <div class="card-header">
                                  <h3 class="card-title">
                                    Guidelines
                                  </h3>
                                  <div class="box-tools pull-right ">
                                    <a href="javascript:void(0)" class="showhide fa fa-minus" data-toggle="collapse" data-target="#collapseExample2" aria-expanded="false" aria-controls="collapseExample" ></a>
                                  </div>
                                </div>
                                <div class="collapse show" id="collapseExample2">
                                <div class="card-body">
                        <?php
                        if(count($guidelines_info) > 0 ) 
                           {
                        ?>          
                        <div class="card card-outline">
                          <?php  

                          
                              foreach($guidelines_info as $info) 
                              { 
                                 ?>
                                    <div class="card-header">
                                      <h5 class="card-title">
                                        <a href="<?php echo base_url(); ?>webmanager/advisory/details/<?php echo $info['id'];?>">
                                          <?php echo $info['title'];?>
                                          </a>
                                        </h5>
                                    </div>
                              <?php
                              }
                            
                            ?>
                      
                        </div>
                        <a href="<?php echo base_url(); ?>webmanager/advisory/index/Guidelines" class="btn btn-success float-right btn-sm mt-5" >
                        More
                        </a>
                        <?php
                              
                            }
                            ?>
                      </div>
                        </div>
                        </div>      

                      </div>
                    </section>
                  </div>



                  <div class="col-md-6">
                <section class="content pb-3">
                  <div class="h-100">
                  <div class="card card-row card-primary">
                            <div class="card-header card-primary">
                              <h3 class="card-title">
                                Publications
                              </h3>
                              <div class="box-tools pull-right ">
                                    <a href="javascript:void(0)" class="showhide fa fa-minus" data-toggle="collapse" data-target="#collapseExample3" aria-expanded="false" aria-controls="collapseExample" ></a>
                                  </div>
                            </div>
                            <div class="collapse show" id="collapseExample3">
                            <div class="card-body">
                        <?php
                        if(count($publications_info) > 0 ) 
                           {
                        ?>      
                        <div class="card card-outline">
                          <?php  

                          
                              foreach($publications_info as $info) 
                              { 
                                 ?>
                                    <div class="card-header">
                                      <h5 class="card-title">
                                        <a href="<?php echo base_url(); ?>webmanager/advisory/details/<?php echo $info['id'];?>">
                                          <?php echo $info['title'];?>
                                          </a>
                                        </h5>
                                    </div>
                              <?php
                              }
                            
                            ?>
                      
                        </div>
                        <a href="<?php echo base_url(); ?>webmanager/advisory/index/Publications" class="btn btn-success float-right btn-sm mt-5" >
                        More
                        </a>
                      <?php
                       }
                       ?>
                      </div>
                          </div>
                          </div>

                  </div>
                </section>
              </div>



              <div class="col-md-6">
                <section class="content pb-3">
                  <div class="h-100">
                    <div class="card card-row card-primary">
                      <div class="card-header">
                        <h3 class="card-title">
                          Other Resources
                        </h3>
                        <div class="box-tools pull-right ">
                          <a href="javascript:void(0)" class="showhide fa fa-minus" data-toggle="collapse" data-target="#collapseExample4" aria-expanded="false" aria-controls="collapseExample" ></a>
                        </div>
                      </div>
                      <div class="collapse show" id="collapseExample4">
                        <div class="card-body">
                          <?php if(count($otherresources_info) > 0 ) { ?>      
                            <div class="card card-outline">
                              <?php foreach($otherresources_info as $info) { ?>
                                <div class="card-header">
                                  <h5 class="card-title">
                                    <a href="<?php echo base_url(); ?>webmanager/advisory/details/<?php echo $info['id'];?>">
                                      <?php echo $info['title'];?>
                                      </a>
                                    </h5>
                                </div>
                              <?php } ?>
                            </div>
                            <a href="<?php echo base_url(); ?>webmanager/advisory/index/Other_Resources" class="btn btn-success float-right btn-sm mt-5" >
                              More
                            </a>
                           <?php } ?>
                        </div>
                      </div>
                    </div>

                  </div>
                </section>
              </div>

              
<div class="col-md-6">
                <section class="content pb-3">
                  <div class="h-100">
                  <div class="card card-row card-primary">
                            <div class="card-header ">
                              <h3 class="card-title">
                                Circular
                              </h3>
                              <div class="box-tools pull-right ">
                                    <a href="javascript:void(0)" class="showhide fa fa-minus" data-toggle="collapse" data-target="#collapseExample5" aria-expanded="false" aria-controls="collapseExample" ></a>
                                  </div>
                            </div>
                            <div class="collapse show" id="collapseExample5">
                            <div class="card-body">
                        <?php
                        if(count($circular_info) > 0 ) 
                           {
                        ?>      
                        <div class="card card-outline">
                          <?php  

                          
                              foreach($circular_info as $info) 
                              { 
                                 ?>
                                    <div class="card-header">
                                      <h5 class="card-title">
                                        <a href="<?php echo base_url(); ?>webmanager/circular/details/<?php echo $info['id'];?>">
                                          <?php echo $info['circular_title'];?>
                                          </a>
                                        </h5>
                                    </div>
                              <?php
                              }
                            
                            ?>
                      
                        </div>
                        
                        <a href="<?php echo base_url(); ?>webmanager/circular" class="btn btn-success float-right btn-sm mt-5">
                        More
                        </a>
                      <?php
                       }
                       ?>
                      </div>
                      </div>
                      </div>

                  </div>
                </section>
              </div>

              <div class="col-md-6">
                <section class="content pb-3">
                  <div class="h-100">
                  <div class="card card-row card-primary">
                            <div class="card-header card-primary">
                              <h3 class="card-title">
                                HRMS
                              </h3>
                              <div class="box-tools pull-right ">
                                    <a href="javascript:void(0)" class="showhide fa fa-minus" data-toggle="collapse" data-target="#collapseExample3" aria-expanded="false" aria-controls="collapseExample" ></a>
                                  </div>
                            </div>
                            <div class="collapse show" id="collapseExample3">
                            <div class="card-body">
                        
                           HRMS Link -<a href="http://nabconshrms.com/HR/Registration/Login">http://nabconshrms.com/HR/Registration/Login</a>

                      </div>
                          </div>
                          </div>

                  </div>
                </section>
              </div>
              
              
              <div class="col-md-6">
                <section class="content pb-3">
                  <div class="h-100">
                  <div class="card card-row card-primary">
                            <div class="card-header card-primary">
                              <h3 class="card-title">
                                NRICH ERP
                              </h3>
                              <div class="box-tools pull-right ">
                                    <a href="javascript:void(0)" class="showhide fa fa-minus" data-toggle="collapse" data-target="#collapseExample3" aria-expanded="false" aria-controls="collapseExample" ></a>
                                  </div>
                            </div>
                            <div class="collapse show" id="collapseExample3">
                            <div class="card-body">
                        
                           NRICH ERP Link -<a href="http://1.6.38.31:48080/">http://1.6.38.31:48080/</a>

                      </div>
                          </div>
                          </div>

                  </div>
                </section>
              </div>




<!-- 
              <div class="col-md-6">
                <section class="content pb-3">
                  <div class="h-100">
                  <div class="card card-row card-primary">
                            <div class="card-header ">
                              <h3 class="card-title">
                                Circular
                              </h3>
                              <div class="box-tools pull-right ">
                                    <a href="javascript:void(0)" class="showhide fa fa-minus" data-toggle="collapse" data-target="#collapseExample5" aria-expanded="false" aria-controls="collapseExample" ></a>
                                  </div>
                            </div>
                            <div class="collapse show" id="collapseExample5">
                            <div class="card-body">
                        <?php
                        if(count($circular_info) > 0 ) 
                           {
                        ?>      
                        <div class="card card-outline">
                          <?php  

                          
                              foreach($circular_info as $info) 
                              { 
                                 ?>
                                    <div class="card-header">
                                      <h5 class="card-title">
                                        <a href="<?php echo base_url(); ?>webmanager/circular/details/<?php echo $info['id'];?>">
                                          <?php echo $info['circular_title'];?>
                                          </a>
                                        </h5>
                                    </div>
                              <?php
                              }
                            
                            ?>
                      
                        </div>
                        <a href="<?php echo base_url(); ?>webmanager/circular" class="btn btn-success float-right btn-sm" >
                        More
                        </a>
                      <?php
                       }
                       ?>
                      </div>
                      </div>
                      </div>

                  </div>
                </section>
              </div> -->

             

 </div>
 </div>
</div>


  <!-- /.content-wrapper -->

  
<script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>

<script type="text/javascript">
   var base_path = '<?php echo base_url(); ?>';
   
$(document).ready(function(){       
  $('.showhide').click(function() {
      $(this).toggleClass('fa fa-minus');
      $(this).toggleClass('fa fa-plus');
  });
});
</script>




<script>
  $(document).ready(function() {
  $('#profile-modal').modal('show'); //display something
//...

// if you don't want to lose the reference to previous backdrop
$('#profile-modal').modal('hide'); 
$('#profile-modal').data('bs.modal',null); // this clears the BS modal data
//...

// now works as you would expect
$('#profile-modal').modal({backdrop:'static', keyboard:false});
});


// var userdest=$("#userdest").val();
// if(userdest===''|| userdest===null || userdest===NULL)
// {
//     $(".hidemenu").hide();
// }


</script>

<script type="text/javascript">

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


  function ajax_status(id,val)
  {
    if(val!='' && val!='no' && id!='')
    {
      $.ajax({
        url: ""+base_path+"webmanager/blog/approve",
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

 
</script>