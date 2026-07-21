<?php
/* @var $this UserController */
/* @var $model User */

$this->breadcrumbs=array(
	'People'=>array('index'),
	$model->user_id=>array('view','id'=>$model->user_id),
	'Update',
);

$this->menu=array(
	array('label'=>'List People', 'url'=>array('index')),
	array('label'=>'Add Person', 'url'=>array('create')),
	array('label'=>'View Peson', 'url'=>array('view', 'id'=>$model->user_id)),
	array('label'=>'Manage People', 'url'=>array('admin')),
);
?>

<h1>Update Person <?php echo $model->user_id; ?></h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>