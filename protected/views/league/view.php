<?php
/* @var $this LeagueController */
/* @var $model League */

$this->breadcrumbs=array(
	'Leagues'=>array('index'),
	$model->id,
);

$this->menu=array(
	array('label'=>'List League', 'url'=>array('index')),
	array('label'=>'Create League', 'url'=>array('create')),
	array('label'=>'Update League', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete League', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage League', 'url'=>array('admin')),
);
?>

<h1>View League</h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'league',
		'league_abbr',
		'color',
		'address',
		'city',
		'state',
		'zip',
		'primary_contact',
		'phone',
		'email',
		'website',
		array(
			'label'=>'Created',
			'type'=>'text',
			'value'=>date_format(new DateTime($model->create_time), "m/d/Y H:i:s"),
			),
		array(
			'label'=>'Created By',
			'type'=>'text',
			'value'=>$model->createUser->first_name . " " . $model->createUser->last_name ,
			),
		array(
			'label'=>'Updated',
			'type'=>'text',
			'value'=>date_format(new DateTime($model->update_time), "m/d/Y H:i:s"),
			),
		array(
			'label'=>'Updated By',
			'type'=>'text',
			'value'=>$model->updateUser->first_name . " " . $model->updateUser->last_name ,
			),
	),
)); ?>
