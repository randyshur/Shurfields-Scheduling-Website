<?php
/* @var $this ViewScheduleController */
/* @var $model ViewSchedule */

$this->breadcrumbs=array(
	'View Schedules'=>array('index'),
	'Create',
);

$this->menu=array(
	array('label'=>'List ViewSchedule', 'url'=>array('index')),
	array('label'=>'Manage ViewSchedule', 'url'=>array('admin')),
);
?>

<h1>Create ViewSchedule</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>