
<div class="content-wrapper" style="min-height: 946px;">


  <!-- Content Header (Page header) -->
  <section class="content-header p-3">
     <h1>
   <?php echo "Data Repository"; ?>
   <div style="float:right; padding:2px;">
    <a  href="<?php echo $module_url_path; ?>"><button class="btn bg-info margin">Back </button></a>
  </div>  
  </h1>
</section>
<!-- Content Header (Page header) -->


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
          
          <table id="ex" class="table table-bordered table-striped">
           <tbody>
            
            <tr>
              <td><strong>Title</strong></td>
              <td><?php if(!empty($arr_data[0]['title'])) echo $arr_data[0]['title']; else echo 'Unavailable'; ?></td>
            </tr>

            <tr>
              <td><strong>Type</strong></td>
              <td><?php if(!empty($arr_data[0]['type'])) echo $arr_data[0]['type']; else echo 'Unavailable'; ?></td>
            </tr>


            <tr>
              <td><strong>Description</strong></td>
              <td><?php if(!empty($arr_data[0]['description'])) echo $arr_data[0]['description']; else echo 'Unavailable'; ?></td>
            </tr>

            <tr>
              <td><strong>Department</strong></td>
              <td><?php if(!empty($arr_data[0]['deptname'])) echo $arr_data[0]['deptname']; else echo 'Unavailable'; ?></td>
            </tr>
          
            <tr>
              <td><strong>Date</strong></td>
              <td><?php echo date('d-m-Y',strtotime($arr_data[0]['date'])); ?></td>
            </tr>

            <tr>
              <td><strong>Documents</strong></td>
              <td>
                <?php 
                
                    if($arr_data[0]['documents'] != '')
                    {
                      $explodeDoc  = explode('***',$arr_data[0]['documents']);
                      for($j=0;$j<count($explodeDoc);$j++)
                      {
                        $docname = explode('_',$explodeDoc[$j]);
                    ?>
                         <a target="_blank" href="<?php echo base_url(); ?>uploads/advisory/<?php echo $explodeDoc[$j]; ?>" title="Download the Document" ><button class="btn btn-primary btn-sm"><span class="fa fa-download"></span> <?php echo $docname[1];?></button> </a>
                         
                    <?php
                      }
                    }
                    else
                    {
                        echo '';
                    }
                        
               ?>
               </td>
            </tr>
            <tr>
              <td><strong>Uploaded Date</strong></td>
              <td><?php echo date('d-m-Y h:i a',strtotime($arr_data[0]['uploaded_date'])); ?></td>
            </tr>

            <tr>
              <td><strong>Uploaded By</strong></td>
              <td><?php echo $arr_data[0]['full_name']; ?></td>
            </tr>



            </tfoot>
          </table>

        </div>
      </div>
    </div>
  </div>
</section>
</div>