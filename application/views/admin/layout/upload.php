
<script>
	$(function () { // alert(site_url)
		//site_url = my_site_url

		$("#loading").hide();

		$("#uploader").plupload({


	      // General settings
	      runtimes : 'html5,flash,silverlight,html4',
	      url : site_url,

	      // User can upload no more then 20 files in one go (sets multiple_queues to false)
	      max_file_count: 20,
	      
	      chunk_size: '1mb',

	      // Resize images on clientside if we can
	    /*  resize : {
	        width : 200, 
	        height : 200, 
	        quality : 90,
	        crop: true // crop to exact dimensions
	      },*/
	      
	      filters : {
	        // Maximum file size
	        max_file_size : '1000mb',
	        // Specify what files to browse for
	        mime_types: [
	          {title : "Image files", extensions : "jpeg,jpg,gif,png"},
	          //{title : "Zip files", extensions : "zip"}
	        ]
	      },

	      // Rename files by clicking on their titles
	      rename: true,
	      
	      // Sort files
	      sortable: true,

	      // Enable ability to drag'n'drop files onto the widget (currently only HTML5 supports that)
	      dragdrop: true,

	      // Views to activate
	      views: {
	        list: true,
	        thumbs: true, // Show thumbs
	        active: 'thumbs'
	      },

	      // Flash settings
	      flash_swf_url : '<?php echo base_url(); ?>assets/admin/plupload-3.1.2/js/Moxie.swf',

	      // Silverlight settings
	      silverlight_xap_url : '<?php echo base_url(); ?>assets/admin/plupload-3.1.2/js/Moxie.xap'
	    });

		$('.plupload_add').click(function() {
			$('#btn_submit').prop('disabled', true);
    	});

    	$('.plupload_start').click(function() {
      		$('#btn_submit').attr('disabled',false);
    	});
    });

     function removeImg(img_id, file_path, id){
      $("#loading").show();
      var saveData = $.ajax({
        type: 'POST',
        url: removeImg_url,
        data: {'file_path': file_path },
        dataType: "text",
        success: function(data) { 
        	console.log(data);
          if(data.trim() == 1){
           $('#showimg_'+id).hide();
           $('#ext_img').hide();
           	$("#loading").hide();
            //alert('file Removed Successfully');
          }
          else if(data.trim() == 0){
          	$("#loading").hide();
            alert('error in deletion');
          }
          else{
            $("#loading").hide();
            alert('file not found');
          }
        }
      });
    } 
</script>