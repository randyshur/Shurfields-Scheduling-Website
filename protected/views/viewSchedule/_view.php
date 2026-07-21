<?php
/* @var $this ViewScheduleController */
/* @var $data ViewSchedule */
?>

<div class="view">
	<?php /*
	<b><?php echo CHtml::encode($data->getAttributeLabel('id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->id), array('view', 'id'=>$data->id)); ?>
	<br />
	*/?>
    
   <b><?php echo CHtml::encode('Event'); ?>:</b>
	<?php $homeTeam = !empty($data->home_team) ?  $data->home_team : '';
		  $awayTeam = !empty($data->away_team) ?  ' vs ' . $data->away_team : '';
		  $location = !empty($data->field) ? $data->location . ' ' . $data->field : '';
		  echo CHtml::link(CHtml::encode($data->event . ' ' . 
										 $homeTeam . ' ' . 
										 $awayTeam . ' ' .
										 $location. ' ' .' (' . $data->status . ')'), array('view', 'id'=>$data->id)); ?>
	<br />

	<?php /*
	<b><?php echo CHtml::encode($data->getAttributeLabel('event_id')); ?>:</b>
	<?php echo CHtml::encode($data->event_id); ?>
	<br />
	*/?>

	<b><?php echo CHtml::encode($data->getAttributeLabel('start_date_time')); ?>:</b>
	<?php echo CHtml::encode(Yii::app()->dateFormatter->format('EEE MMM d, yyyy h:mm a', $data->start_date_time));?>
	<br />
	
    <?php /*
	<b><?php echo CHtml::encode($data->getAttributeLabel('event')); ?>:</b>
	<?php echo CHtml::encode($data->event); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('status')); ?>:</b>
	<?php echo CHtml::encode($data->status); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('time_blocks')); ?>:</b>
	<?php echo CHtml::encode($data->time_blocks); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('need_refs')); ?>:</b>
	<?php echo CHtml::encode($data->need_refs); ?>
	<br />

	
	<b><?php echo CHtml::encode($data->getAttributeLabel('event_type')); ?>:</b>
	<?php echo CHtml::encode($data->event_type); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('event_type_abbr')); ?>:</b>
	<?php echo CHtml::encode($data->event_type_abbr); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('event_type_color')); ?>:</b>
	<?php echo CHtml::encode($data->event_type_color); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('first_name')); ?>:</b>
	<?php echo CHtml::encode($data->first_name); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('last_name')); ?>:</b>
	<?php echo CHtml::encode($data->last_name); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('location')); ?>:</b>
	<?php echo CHtml::encode($data->location); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('map_link')); ?>:</b>
	<?php echo CHtml::encode($data->map_link); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('field_map_link')); ?>:</b>
	<?php echo CHtml::encode($data->field_map_link); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('field')); ?>:</b>
	<?php echo CHtml::encode($data->field); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('game_size')); ?>:</b>
	<?php echo CHtml::encode($data->game_size); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('league')); ?>:</b>
	<?php echo CHtml::encode($data->league); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('league_abbr')); ?>:</b>
	<?php echo CHtml::encode($data->league_abbr); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('color')); ?>:</b>
	<?php echo CHtml::encode($data->color); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('home_age')); ?>:</b>
	<?php echo CHtml::encode($data->home_age); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('home_gender')); ?>:</b>
	<?php echo CHtml::encode($data->home_gender); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('home_team')); ?>:</b>
	<?php echo CHtml::encode($data->home_team); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('away_age')); ?>:</b>
	<?php echo CHtml::encode($data->away_age); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('away_gender')); ?>:</b>
	<?php echo CHtml::encode($data->away_gender); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('away_team')); ?>:</b>
	<?php echo CHtml::encode($data->away_team); ?>
	<br />

	*/ ?>

</div>