<?php
/* @var $this ViewScheduleController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs=array(
	'View Schedule',
);

$this->menu=array(
	//array('label'=>'Create ViewSchedule', 'url'=>array('create')),
	array('label'=>'Search Schedule', 'url'=>array('admin')),
);
?>

<h1>View Schedule</h1>

<?php $this->widget('ThemedListView', array(
	'dataProvider'=>$dataProvider,
	'itemView'=>'_view',
)); ?>
