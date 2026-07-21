<?php
/* @var $this EventTypeController */
/* @var $model EventType */

$this->breadcrumbs=array(
	'Event Types'=>array('index'),
	$model->event_type_id,
);

$this->menu=array(
	array('label'=>'List EventType', 'url'=>array('index')),
	array('label'=>'Create EventType', 'url'=>array('create')),
	array('label'=>'Update EventType', 'url'=>array('update', 'id'=>$model->event_type_id)),
	array('label'=>'Delete EventType', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->event_type_id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage EventType', 'url'=>array('admin')),
);
?>

<h1>View EventType <?php echo $model->event_type_id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'event_type_id',
		'event_type',
		'event_type_abbr',
		'event_type_color',
		'event_type_description',
		'time_blocks',
		'sort_order',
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
