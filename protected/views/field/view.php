<?php
/* @var $this FieldController */
/* @var $model Field */

$this->breadcrumbs=array(
	'Fields'=>array('index'),
	$model->id,
);

$this->menu=array(
	array('label'=>'List Field', 'url'=>array('index')),
	array('label'=>'Create Field', 'url'=>array('create')),
	array('label'=>'Update Field', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete Field', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage Field', 'url'=>array('admin')),
);
?>

<h1>View Field</h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'field',
		array(
			'label'=>'Location',
			'type'=>'text',
			'value'=>$model->location->location,
			),
		'game_size',
		'mon_status',
		'tue_status',
		'wed_status',
		'thu_status',
		'fri_status',
		'sat_status',
		'sun_status',
		'notes',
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
