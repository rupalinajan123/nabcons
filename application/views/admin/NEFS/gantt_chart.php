<?php if(count($record)>0){?>
<style type="text/css">
	.anychart-credits{ display: none; }

    #container {
      width: 100%;
      height: 100%;
      margin: 0;
      padding: 0;
    }
</style>

<div id="container" style="height: 500px;"></div>

<script src="https://cdn.anychart.com/releases/v8/js/anychart-base.min.js"></script>
<script src="https://cdn.anychart.com/releases/v8/js/anychart-ui.min.js"></script>
<script src="https://cdn.anychart.com/releases/v8/js/anychart-exports.min.js"></script>
<script src="https://cdn.anychart.com/releases/v8/js/anychart-gantt.min.js"></script>
<script src="https://cdn.anychart.com/releases/v8/js/anychart-data-adapter.min.js"></script>
<link href="https://cdn.anychart.com/releases/v8/css/anychart-ui.min.css" type="text/css" rel="stylesheet">
<link href="https://cdn.anychart.com/releases/v8/fonts/css/anychart-font.min.css" type="text/css" rel="stylesheet">

<script>
anychart.onDocumentReady(function () {

    // create data
    var data = [
        
        <?php 
        $mainid='';
        $lastrecord = count($record)-1;
        $mainobj = '';
        for($i=0;$i<count($record);$i++){ 
        if($record[$i]['main_objective']!=$mainobj){  
          $mainid =  $record[$i]['id'];
          $this->db->order_by('id desc');
          $last_enddate = $this->master_model->getRecords("nabcons_nefs_activity_chart",array('project_id'=>$this->uri->segment('4'), 'is_deleted'=>0,'main_objective'=>$record[$i]['main_objective']),array('MIN(start_date) as start_date,MAX(end_date) as end_date'));
        
        ?>
        
      {
        id: "<?php echo $mainid; ?>",
        name: "<?php echo $record[$i]['mainname']; ?>",
        actualStart: '<?php echo $last_enddate[0]['start_date']; ?>',//
		actualEnd: '<?php echo $last_enddate[0]['end_date']; //echo $record[count($record)-1]['end_date']; ?>',
        children: [
        <?php }?>  
			{
				id: "<?php echo $mainid; ?>_<?php echo $i; ?>",
				name: "<?php echo $record[$i]['sub_objective']; ?>",
				actualStart: '<?php echo $record[$i]['start_date']; ?>',
				actualEnd: '<?php echo $record[$i]['end_date']; ?>'
			},

		
	<?php if(count($record)==1 or $lastrecord==$i or (isset($record[$i+1]['main_objective']) and $record[$i+1]['main_objective']!=$record[$i]['main_objective'])){?>	
      ]
      },
      <?php }?>
      <?php 
      $mainobj= $record[$i]['main_objective'];
       } ?>
      
    ];
    
    <?php
    $last_enddate1 = $this->master_model->getRecords("nabcons_nefs_activity_chart",array('project_id'=>$this->uri->segment('4'), 'is_deleted'=>0),array('MAX(end_date) as end_date'));
    $latDate = date('Y-m-d',strtotime('+30 days '.$last_enddate1[0]['end_date']));
    ?>
   
    // create a data tree
    var treeData = anychart.data.tree(data, "as-tree"); //as-table // as-tree

    // create project gantt chart
      var chart = anychart.ganttProject();
      
      // configure the scale
	  chart.getTimeline().scale().maximum('<?php echo $latDate; ?>');

      // set default row height
      chart.defaultRowHeight(25);

      // set splitter position
      chart.splitterPosition(220);

      // get timeline
      var timeLine = chart.getTimeline();

      // set settings for timeline
      timeLine.groupingTasks().height('50%');
      timeLine
        .elements()
        .height('40%')
        .anchor('left-center')
        .position('left-center');
      timeLine.tasks().progress().height('50%');
      timeLine.baselines().anchor('left-top').position('left-top');
      timeLine.groupingTasks().progress().stroke(null);

      // set settings for base labels
      timeLine.elements().labels().anchor('left-bottom').offsetY(3);

      // set settings for milestone labels
      timeLine
        .milestones()
        .labels()
        .offsetX(10)
        .anchor('right-center')
        .position('left-center');

      // set container id for the chart
      chart.container('container');

      // set data for the chart
      chart.data(treeData);

      // initiate chart drawing
      chart.draw();

      // zoom chart all dates range
      chart.fitAll();
    
    // enable and configure the chart title
    var title = chart.title();
    title.enabled(true);
    title.text("<?php echo $arr_data[0]['name']?> - Activity Chart");
    title.fontColor("#64b5f6");
    title.fontSize(16);
    title.fontWeight(600);
    title.padding(5);
    
    // configure tooltips of the timeline
        chart.getTimeline().tooltip().useHtml(true);    
        chart.getTimeline().tooltip().format(
          "" +
          "{%actualStart}{dateTimeFormat:dd MMM yyyy} - " +
          "{%actualEnd}{dateTimeFormat:dd MMM yyyy}"
        );
    
    
    // create and configure a custom data grid column
        var newColumn = chart.dataGrid().column(0);
        newColumn.width(40);
        newColumn.title("Sr No.");
        //newColumn.title().fontColor("#64b5f6");
       // newColumn.title().fontWeight(60);
        //newColumn.labels().fontColor("#64b5f6");
        
        var newColumn = chart.dataGrid().column(1);
        newColumn.width(200);
        newColumn.title("Activity");
        //newColumn.title().fontColor("#64b5f6");
       // newColumn.title().fontWeight(60);
        //newColumn.labels().fontColor("#64b5f6");
        
        // configure the visual settings of the data grid
        //var dataGrid = chart.dataGrid();
        //dataGrid.rowEvenFill("gray 0.3");
        //dataGrid.rowOddFill("gray 0.1");
        //dataGrid.rowHoverFill("#ffd54f 0.3");
        //dataGrid.rowSelectedFill("#ffd54f 0.3");
        //dataGrid.columnStroke("2 #64b5f6");
        //dataGrid.headerFill("#64b5f6 0.2");
        
// configure tasks
var tasks = chart.getTimeline().tasks();
tasks.normal().fill("#455a64 0.5");
tasks.selected().fill("#008000");
tasks.normal().stroke("#455a64");
tasks.selected().stroke("#008000");

// configure parent tasks
var parentTasks = chart.getTimeline().groupingTasks();
parentTasks.normal().fill("#00838f");
parentTasks.selected().fill("#008000");
parentTasks.normal().stroke("#00838f");
parentTasks.selected().stroke("#008000");

// configure milestones
var milestones = chart.getTimeline().milestones();
milestones.normal().fill("#008000 0.5");
milestones.selected().fill("#008000");
milestones.normal().stroke("#008000");
milestones.selected().stroke("#008000");

milestones.markerType("circle");
milestones.preview(true);

/*// configure timeline elements
var elements = chart.getTimeline().elements();
elements.normal().fill("#455a64 0.5");
elements.selected().fill("#008000");
elements.normal().stroke("#455a64");
elements.selected().stroke("#008000");*/
        
        
    
});

//$('#ac_layer_w').html('Sr No.');
</script>
<?php }?>
