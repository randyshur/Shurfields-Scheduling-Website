<?php
/* @var $this ScheduleController */
/* @var $data Schedule */
?>

<div class="view">
	<?php /*
	<b><?php echo CHtml::encode($data->getAttributeLabel('id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->id), array('view', 'id'=>$data->id)); ?>
	<br />
	*/ ?>
    
	<b><?php echo CHtml::encode($data->getAttributeLabel('event_id')); ?>:</b>
	<?php $homeTeam = !empty($data->event->home_team_id) ?  $data->event->homeTeam->team : '';
		  $location = !empty($data->event->field_id) ? $data->event->field->location->location . ' ' . $data->event->field->field : '';
		  echo CHtml::link(CHtml::encode($data->event->event . ' ' . 
										 $homeTeam . ' ' . 
										 $location. ' ' .' (' . $data->event->status . ')'), array('view', 'id'=>$data->id)); ?>
	<br />
    
	<b><?php echo CHtml::encode($data->getAttributeLabel('start_date_time')); ?>:</b>
	<?php echo CHtml::encode(Yii::app()->dateFormatter->format('EEE MMM d, yyyy h:mm a', $data->start_date_time));?>
	<br />    
        
	<?php /*
	<b><?php echo CHtml::encode($data->getAttributeLabel('create_time')); ?>:</b>
	<?php echo CHtml::encode($data->create_time); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('create_user_id')); ?>:</b>
	<?php echo CHtml::encode($data->create_user_id); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('update_time')); ?>:</b>
	<?php echo CHtml::encode($data->update_time); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('update_user_id')); ?>:</b>
	<?php echo CHtml::encode($data->update_user_id); ?>
	<br />
	*/ ?>

</div>