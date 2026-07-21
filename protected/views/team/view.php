<?php
/* @var $this TeamController */
/* @var $model Team */

$this->breadcrumbs=array(
	'Teams'=>array('index'),
	$model->id,
);

$this->menu=array(
	array('label'=>'List Team', 'url'=>array('index')),
	array('label'=>'Create Team', 'url'=>array('create')),
	array('label'=>'Update Team', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete Team', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage Team', 'url'=>array('admin')),
);
?>

<h1>View Team</h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'team',
		'age',
		'gender',
		array(
			'label'=>'Club',
			'type'=>'text',
			'value'=>$model->club->club,
			),
		array(
			'label'=>'League',
			'type'=>'text',
			'value'=>$model->league->league,
			),			
		array(
			'label'=>'Coach',
			'type'=>'text',
			'value'=>$model->coach->first_name . ' ' . $model->coach->last_name,
			),				
		array(
			'label'=>'Manager',
			'type'=>'text',
			'value'=>$model->manager->first_name . ' ' . $model->manager->last_name,
			),	
	
		'game_size',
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
