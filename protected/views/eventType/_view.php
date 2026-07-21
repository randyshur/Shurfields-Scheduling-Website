<?php
/* @var $this EventTypeController */
/* @var $data EventType */
?>

<div class="view">
	<!--
	<b><?php echo CHtml::encode($data->getAttributeLabel('event_type_id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->event_type), array('view', 'id'=>$data->event_type_id)); ?>
	<br />
	-->
	<b><?php echo CHtml::encode($data->getAttributeLabel('event_type')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->event_type), array('view', 'id'=>$data->event_type_id)); ?>
	<br />
    
    <b><?php echo CHtml::encode($data->getAttributeLabel('event_type_abbr')); ?>:</b>
	<?php echo CHtml::encode($data->event_type_abbr); ?>
	<br />
    
    <b><?php echo CHtml::encode($data->getAttributeLabel('event_type_color')); ?>:</b>
	<?php echo CHtml::encode($data->event_type_color); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('event_type_description')); ?>:</b>
	<?php echo CHtml::encode($data->event_type_description); ?>
	<br />
    
    <b><?php echo CHtml::encode($data->getAttributeLabel('time_blocks')); ?>:</b>
	<?php echo CHtml::encode($data->time_blocks); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('sort_order')); ?>:</b>
	<?php echo CHtml::encode($data->sort_order); ?>
	<br />
	<!--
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
	-->
</div>