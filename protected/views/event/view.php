<?php
/* @var $this EventController */
/* @var $model Event */


if(!Yii::app()->user->isGuest) {
	
$this->breadcrumbs=array(
	'Events'=>array('index'),
	$model->id,
);

$this->menu=array(
	array('label'=>'List Event', 'url'=>array('index')),
	array('label'=>'Create Event', 'url'=>array('create')),
	array('label'=>'Update Event', 'url'=>array('update', 'id'=>$model->id)),
	//array('label'=>'Delete Event', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage Event', 'url'=>array('admin')),
);
}
?>

<h1>View Event <?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'event',
		array(
			'label'=>'Event Type',
			'type'=>'text',
			'value'=>$model->eventType->event_type,
			),
		'status',
		array(
			'label'=>'Field',
			'type'=>'text',
			//'value'=>$model->field->location->location . ' ' . $model->field->field . ' (' . $model->field->game_size . ')',
			'value'=>(!empty($model->field)) ? CHtml::encode($model->field->location->location . ' ' . $model->field->field. ' ('. $model->field->game_size . ')' ) : '',
			),		
	
		array(
			'label'=>'Start Date',
			'type'=>'text',
			'value'=>Yii::app()->dateFormatter->format('EEE MMM d, yyyy', $model->start_date),
			),		
			
		array(
			'label'=>'Start Time',
			'type'=>'text',
			'value'=>Yii::app()->dateFormatter->format('h:mm a', $model->start_time),
			),
		array(
			'label'=>'Time',
			'type'=>'text',
			'value'=>CHtml::encode(floor($model->time_blocks/4) . ' hr ' . fmod($model->time_blocks,4)*15 . ' min'),
			),
	
		array(
			'label'=>'Requested By',
			'type'=>'text',
			'value'=>(!empty($model->requested_by_id)) ? CHtml::encode($model->requestedBy->first_name . ' ' . $model->requestedBy->last_name) : '',
			),			
		array(
			'label'=>'Home Team',
			'type'=>'text',
			'value'=>(!empty($model->home_team_id)) ? CHtml::encode($model->homeTeam->team) : '',
			),
		array(
			'label'=>'Away Team',
			'type'=>'text',
			'value'=>(!empty($model->away_team_id)) ? CHtml::encode($model->awayTeam->team) : '',
			),	
 		'away_team_text',
		'email',				
		'need_refs:boolean',
		'game_number',
		array(
			'label'=>'<hr>Multi-Day Info',
			'type'=>'html',
			'value'=>'<hr>',
			),
		array(
			'label'=>'End Date',
			'type'=>'text',
			'value'=>Yii::app()->dateFormatter->format('EEE MMM d, yyyy', $model->end_date),
			),			
		'mon:boolean',
		'tue:boolean',
		'wed:boolean',
		'thu:boolean',
		'fri:boolean',
		'sat:boolean',
		'sun:boolean',
		'comments',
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
