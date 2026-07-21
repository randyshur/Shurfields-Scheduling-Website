<?php
/* @var $this ViewScheduleController */
/* @var $model ViewSchedule */

$this->breadcrumbs=array(
	'View Schedule'=>array('index'),
	$model->id=>array('view','id'=>$model->id),
	'Update',
);

$this->menu=array(
	array('label'=>'List ViewSchedule', 'url'=>array('index')),
	//array('label'=>'Create ViewSchedule', 'url'=>array('create')),
	//array('label'=>'View ViewSchedule', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage ViewSchedule', 'url'=>array('admin')),
);
?>

<h1>Update ViewSchedule <?php echo $model->id; ?></h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>