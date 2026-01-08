
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
      <?php echo $page_title; ?>
     
  </h1>
</section>

    <section class="content">
  <div class="data-repository">

    <div class="row" >


      <!-- left column -->
            <div class="col-md-6">
          <section class="content pb-3">
            <div class="container-fluid h-100">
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
                        <a href="<?php echo base_url(); ?>webmanager/advisory/index/Advisories" class="btn btn-success btn-sm mt-5" >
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
            <div class="container-fluid h-100">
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
                        <a href="<?php echo base_url(); ?>webmanager/advisory/index/Policies" class="btn btn-success btn-sm mt-5" >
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
                      <div class="container-fluid h-100">
                      <div class="card card-row card-primary">
                                <div class="card-header ">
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
                        <a href="<?php echo base_url(); ?>webmanager/advisory/index/Guidelines" class="btn btn-success btn-sm mt-5" >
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
                  <div class="container-fluid h-100">
                  <div class="card card-row card-primary">
                            <div class="card-header ">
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
                        <a href="<?php echo base_url(); ?>webmanager/advisory/index/Publications" class="btn btn-success btn-sm mt-5" >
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
                  <div class="container-fluid h-100">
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
                            <a href="<?php echo base_url(); ?>webmanager/advisory/index/Other_Resources" class="btn btn-success btn-sm mt-5" >
                             More
                            </a>
                           <?php } ?>
                        </div>
                      </div>
                    </div>

                  </div>
                </section>
              </div>


       
             

 </div>
 </div>
</div>

<script src="<?php echo base_url(); ?>assets/admin/js/plugins/jquery/jquery.min.js"></script>

<script type="text/javascript">
$(document).ready(function(){       
  $('.showhide').click(function() {
      $(this).toggleClass('fa fa-minus');
      $(this).toggleClass('fa fa-plus');
  });
});
</script>