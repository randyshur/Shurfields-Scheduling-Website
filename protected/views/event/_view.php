<?php
/* @var $this EventController */
/* @var $data Event */
?>

<div class="view">
	<?php /*
	<b><?php echo CHtml::encode($data->getAttributeLabel('id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->id), array('view', 'id'=>$data->id)); ?>
	<br />
	*/?>

	<b><?php echo CHtml::encode($data->getAttributeLabel('event_id')); ?>:</b>
	<?php $homeTeam = !empty($data->home_team_id) ?  $data->homeTeam->team : '';
		  $location = !empty($data->field_id) ? $data->field->location->location . ' ' . $data->field->field : '';
		  echo CHtml::link(CHtml::encode($data->event . ' ' . 
										 $homeTeam . ' ' . 
										 $location. ' ' .' (' . $data->status . ')'), array('view', 'id'=>$data->id)); ?>
	<br />
    
	<?php /*
	<b><?php echo CHtml::encode($data->getAttributeLabel('event_type_id')); ?>:</b>
	<?php echo CHtml::encode($data->event_type_id); ?>
	<br />
	

	<b><?php echo CHtml::encode($data->getAttributeLabel('status')); ?>:</b>
	<?php echo CHtml::encode($data->status); ?>
	<br />
	*/?>
  
	<b><?php echo CHtml::encode($data->getAttributeLabel('requested_by_id')); ?>:</b>
	<?php echo CHtml::encode(!empty($data->requested_by_id) ? $data->requestedBy->first_name . ' ' . $data->requestedBy->last_name : ''); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('start_date')); ?>:</b>
	<?php echo CHtml::encode(!empty($data->start_date) ? Yii::app()->dateFormatter->format('EEE MMM d, yyyy h:mm a', $data->start_date . $data->start_time) : '');?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('end_date')); ?>:</b>
	<?php echo CHtml::encode(!empty($data->end_date) ? Yii::app()->dateFormatter->format('EEE MMM d, yyyy', $data->end_date) : '');?>
	<br />
    
    <b><?php echo CHtml::encode($data->getAttributeLabel('time_blocks')); ?>:</b>
	<?php echo CHtml::encode(floor($data->time_blocks/4) . ' hr ' . fmod($data->time_blocks,4)*15 . ' min'); ?>
	<br />
    
    <b><?php echo CHtml::encode($data->getAttributeLabel('game_number')); ?>:</b>
	<?php echo CHtml::encode($data->game_number); ?>
	<br />
    
    <b><?php echo CHtml::encode($data->getAttributeLabel('comments')); ?>:</b>
	<?php echo CHtml::encode($data->comments);?>
	<br />

	<?php /*
	<b><?php echo CHtml::encode($data->getAttributeLabel('start_time')); ?>:</b>
	<?php echo CHtml::encode($data->start_time); ?>
	<br />

	

	<b><?php echo CHtml::encode($data->getAttributeLabel('field_id')); ?>:</b>
	<?php echo CHtml::encode($data->field_id); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('home_team_id')); ?>:</b>
	<?php echo CHtml::encode($data->home_team_id); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('away_team_id')); ?>:</b>
	<?php echo CHtml::encode($data->away_team_id); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('need_refs')); ?>:</b>
	<?php echo CHtml::encode($data->need_refs); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('mon')); ?>:</b>
	<?php echo CHtml::encode($data->mon); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('tue')); ?>:</b>
	<?php echo CHtml::encode($data->tue); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('wed')); ?>:</b>
	<?php echo CHtml::encode($data->wed); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('thu')); ?>:</b>
	<?php echo CHtml::encode($data->thu); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('fri')); ?>:</b>
	<?php echo CHtml::encode($data->fri); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('sat')); ?>:</b>
	<?php echo CHtml::encode($data->sat); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('sun')); ?>:</b>
	<?php echo CHtml::encode($data->sun); ?>
	<br />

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