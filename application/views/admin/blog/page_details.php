<div class="content-wrapper" style="min-height: 946px;">

  <section class="content-header  p-3">
    <h1>
   <?php echo $module_title; ?>
   <div style="float:right; padding:2px;">
    <a  href="<?php echo $module_url_path; ?>"><button class="btn bg-info margin"><i class="fa fa-arrow"></i>&nbsp;Back </button></a>
  </div>
  </h1>  
</section>


<section class="content blog_details">
 <div class="container-fluid">
  <div class="row">
    
    <div class="col-md-12">
      
      <div class="card card-primary card-outline">
       
        <?php $this->load->view('admin/layout/admin_alert'); ?>
        
        <div class="card-body table-responsive">

      <div class="box box-primary">
        <div class="col-md-8">
      <div class="card1 blog-banner">     
        <img src="<?php echo base_url(); ?>uploads/blog/<?php echo $arr_data[0]['image_name']; ?>" />
      </div>
  </div>

  <div class="col-md-12">
      <div class="card1 mt-4">
     
       
      <?php  if($arr_data[0]['language']=='both'){ ?>
      <a href="javascript:void(0)" onclick="setData('english');"><button class="btn btn-success btn-sm">English Blog </button></a>
      <a href="javascript:void(0)" onclick="setData('hindi');"><button class="btn bg-info btn-sm">Hindi Blog</button></a>
      <?php } ?>
    
      <div class="container1">
        
        
        <?php   $user_role = $this->session->userdata('nabcons_user_role'); ?>
        <?php if($arr_data[0]['language']=='both' || $arr_data[0]['language'] == 'english') { ?>
            <span id="eblog">
              <div>
                <b style="color:green">Title: </b><?php echo ucfirst($arr_data[0]['name_english']); ?>  <br>
                <b style="color:green">Date: </b><?php echo date("d/m/Y",strtotime($arr_data[0]['blog_date'])); ?> <br>
                <b style="color: green">Username: </b><?php echo $emp_data[0]['full_name']; ?> <br>
                <b style="color:green">Type: </b><?php echo ucfirst($arr_data[0]['type']); ?> <br>
              </div>
            </span>
             <span id="edblog">
            <b style="color:green">Blog Details:</b><br>
            <?php echo str_replace('#url#', base_url(), $arr_data[0]['description_english']); ?>
          </span>
       
        <?php } ?>
           <?php if($arr_data[0]['language']=='both' || $arr_data[0]['language'] == 'hindi') { ?>
            <span id="hblog">
              <div>
                <b style="color:green">शीर्षक: </b><?php echo $arr_data[0]['name_hindi']; ?> <br>
                <b style="color:green">तारीख: </b> <?php echo date("d/m/Y",strtotime($arr_data[0]['blog_date'])); ?> <br>
                <b style="color: green">उपयोगकर्ता नाम: </b><?php echo $emp_data[0]['full_name']; ?> <br>
                <b style="color:green">प्रकार: </b><?php echo ucfirst($arr_data[0]['type']); ?> <br>
              </div>
            </span>
              <span id="hdblog">
            <b style="color:green">ब्लॉग विवरण:</b><br>
            <?php echo str_replace('#url#', base_url(), $arr_data[0]['description_hindi']); ?>
          </span>
          <?php } ?>
      </div>
    </div>
    </div>
  </div>


 <div class="col-md-12">
        <div class="owl-carousel news-slider">
           <?php $file_nameArr = explode('|',$arr_data[0]['file_name']);
           for($i=0;$i<sizeof($file_nameArr);$i++) { 
              if(!empty($file_nameArr[$i])){
                if (file_exists($arr_data[0]['file_path'].$file_nameArr[$i])) { ?>
             <div class="item">
                <img src="<?php echo base_url().$arr_data[0]['file_path'].''.$file_nameArr[$i]; ?>" alt="blog-images">
             </div>
            <?php } }
        } ?>
        </div>
      </div>
    </div>
      </div>
    </div>
  </div>
</section>
</div>
<script type="text/javascript">
<?php  if($arr_data[0]['language']=='both'){ ?>

window.onload = function(){ setData('english'); };
<?php }?>

  function setData(lang)
  {
      if(lang=='english')
      {
          $('#eblog').show();
          $('#edblog').show();

          $('#hblog').hide();
          $('#hdblog').hide();
      }
      if(lang=='hindi')
      {
          $('#eblog').hide();
          $('#edblog').hide();

          $('#hblog').show();
          $('#hdblog').show();
      }
  }
</script>