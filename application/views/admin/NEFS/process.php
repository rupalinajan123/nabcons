
<div class="content-wrapper" style="min-height: 946px;">
  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
    <h1>
     <?php echo $page_title; ?>
     <div style="float:right; padding:2px;">
      <a  href="<?php echo base_url(); ?>webmanager/NEFS_Project"><button class="btn bg-info margin">Back</button></a>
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

					<ul class="nav nefs-tabs">
						<li class="nav-item">
							<?php if($menu == 'activity') { 
								$class = "btn btn-primary active"; 
							} 
							else { $class = "btn btn-primary"; } ?>
							<a href="<?php echo  base_url();?>webmanager/nefs/activity_chart/<?php echo $project_id; ?>" class="<?php echo $class; ?>">Activity Chart</a> 
						</li>
						<li class="nav-item">
							<?php if($menu == 'staff') { 
								$class = "btn btn-primary active"; 
							} 
							else { $class = "btn btn-primary"; }?>
							<a href="<?php echo  base_url();?>webmanager/nefs/project_staff_loading_chart/<?php echo $project_id; ?>" class="<?php echo $class; ?>">Project Staff Loading Chart</a>
						</li>
						<li class="nav-item">
							<?php if($menu == 'renum') { 
								$class = "btn btn-primary active";  
							} 
							else { $class = "btn btn-primary"; } ?>
							<a href="<?php echo  base_url();?>webmanager/nefs/renumeration_cost/<?php echo $project_id; ?>" class="<?php echo $class; ?>">Remuneration Cost</a> 
						</li>
						<li class="nav-item">
							<?php if($menu == 'reimb') { 
								$class = "btn btn-primary active"; 
							} 
							else { $class = "btn btn-primary"; } ?>
							<a href="<?php echo  base_url();?>webmanager/nefs/reimbursable_cost/<?php echo $project_id; ?>" class="<?php echo $class; ?>">Reimbursable Cost</a>
						</li>
						<li class="nav-item">
							<?php if($menu == 'misc') { 
								$class = "btn btn-primary active";  
							} 
							else { $class = "btn btn-primary"; } ?>
							<a href="<?php echo  base_url();?>webmanager/nefs/miscellaneous_cost/<?php echo $project_id; ?>" class="<?php echo $class; ?>">Miscellaneous Cost</a>
						</li>
						<li class="nav-item">
							<?php if($menu == 'prj_summ') { 
								$class = "btn btn-primary active";  
							} 
							else { $class = "btn btn-primary"; } ?>
							<a href="<?php echo  base_url();?>webmanager/nefs/project_summary/<?php echo $project_id; ?>" class="<?php echo $class;?>">Project Summary</a>
						</li>
						<li class="nav-item">
							<?php if($menu == 'gantt') { 
								$class = "btn btn-primary active";  
							} 
							else { $class = "btn btn-primary"; } ?>
							<a href="<?php echo  base_url();?>webmanager/nefs/gantt_chart/<?php echo $project_id; ?>" class="<?php echo $class;?>">Gantt Chart</a>
						</li>
					</ul>

					<br/>
					<?php $this->load->view("admin/".$view_content); ?> 
					

           		</div><!--box body-->
       
	           </div>
              </div>
            </div>
          </div>
        </div>
      </div>
  </section>
</div>


