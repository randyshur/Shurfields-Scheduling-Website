<?php
/* @var $this ScheduleController */
/* @var $model Schedule */

$this->breadcrumbs=array(
	'Schedule'=>array('index'),
	$model->id,
);

$this->menu=array(
	array('label'=>'List Schedule', 'url'=>array('index')),
	//array('label'=>'Create Schedule', 'url'=>array('create')),
	//array('label'=>'Update Schedule', 'url'=>array('update', 'id'=>$model->id)),
	//array('label'=>'Delete Schedule', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage Schedule', 'url'=>array('admin')),
);
?>

<h1>View Schedule <?php echo $model->id; ?></h1>
<?php 
//$homeTeam = !empty($data->event->home_team_id) ?  $data->event->homeTeam->team : '';
//$location = !empty($data->event->field_id) ? $data->event->field->location->location . ' ' . $data->event->field->field : '';
//echo CHtml::link(CHtml::encode($data->event->event . ' ' . 
//$homeTeam . ' ' . 
//$location. ' ' .' (' . $data->event->status . ')'), array('view', 'id'=>$data->id)); ?>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		array(
			'label'=>'Event',
			'type'=>'text',
			'value'=>$model->event_id . ' ' . 
					 $model->event->event . ' ' .
					 (!empty($model->event->home_team_id) ?  $model->event->homeTeam->team : '') . ' ' .
					 (!empty($model->event->field_id) ? $model->event->field->location->location . ' ' . $model->event->field->field : '') . ' ' .
					 ' (' . $model->event->status . ')',
			),		
		array(
			'label'=>'Date',
			'type'=>'text',
			'value'=>Yii::app()->dateFormatter->format('EEE MMM d, yyyy h:mm a', $model->start_date_time),
			),
		array(
			'label'=>'Created',
			'type'=>'text',
			'value'=> $model->createUser->first_name . " " . $model->createUser->last_name . ' ' . Yii::app()->dateFormatter->format('EEE MMM d, yyyy h:mm a', $model->create_time),
			),
		array(
			'label'=>'Updated',
			'type'=>'text',
			'value'=> $model->updateUser->first_name . " " . $model->updateUser->last_name . ' ' . Yii::app()->dateFormatter->format('EEE MMM d, yyyy h:mm a', $model->update_time),
			),						
	),
)); ?>
