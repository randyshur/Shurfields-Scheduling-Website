<?php
/* @var $this LeagueController */
/* @var $model League */

$this->breadcrumbs=array(
	'Leagues'=>array('index'),
	$model->id=>array('view','id'=>$model->id),
	'Update',
);

$this->menu=array(
	array('label'=>'List League', 'url'=>array('index')),
	array('label'=>'Create League', 'url'=>array('create')),
	array('label'=>'View League', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage League', 'url'=>array('admin')),
);
?>

<h1>Update League</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>