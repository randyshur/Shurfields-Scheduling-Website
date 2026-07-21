<?php
/* @var $this ClubController */
/* @var $model Club */

$this->breadcrumbs=array(
	'Clubs'=>array('index'),
	$model->id,
);

$this->menu=array(
	array('label'=>'List Club', 'url'=>array('index')),
	array('label'=>'Create Club', 'url'=>array('create')),
	array('label'=>'Update Club', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete Club', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage Club', 'url'=>array('admin')),
);
?>

<h1>View Club #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'club',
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
