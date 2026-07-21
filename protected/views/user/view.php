<?php
/* @var $this UserController */
/* @var $model User */

$this->breadcrumbs=array(
	'People'=>array('index'),
	$model->user_id,
);

$this->menu=array(
	array('label'=>'List People', 'url'=>array('index')),
	array('label'=>'Add Person', 'url'=>array('create')),
	array('label'=>'Update Person', 'url'=>array('update', 'id'=>$model->user_id)),
	array('label'=>'Delete Person', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->user_id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage People', 'url'=>array('admin')),
);
?>

<h1>View Person <?php echo $model->user_id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'user_id',
		'username',
		'email',
		'password',
		'first_name',
		'middle_name',
		'last_name',
		'home_phone',
		'cell_phone',
		'work_phone',
		'alt_email',
		'text_address',
		'user_type',
		array(
			'label'=>'Last Login Time',
			'type'=>'text',
			'value'=>date_format(new DateTime($model->last_login_time), "m/d/Y H:i:s"),
			),		
		array(
			'label'=>'Created',
			'type'=>'text',
			'value'=>date_format(new DateTime($model->create_time), "m/d/Y H:i:s"),
			),
		'create_user_id',
		array(
			'label'=>'Updated',
			'type'=>'text',
			'value'=>date_format(new DateTime($model->update_time), "m/d/Y H:i:s"),
			),
		'update_user_id',
	),
)); ?>
