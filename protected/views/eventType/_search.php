<?php
/* @var $this EventTypeController */
/* @var $model EventType */
/* @var $form CActiveForm */
?>

<div class="wide form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'action'=>Yii::app()->createUrl($this->route),
	'method'=>'get',
)); ?>

	<div class="row">
		<?php echo $form->label($model,'event_type_id'); ?>
		<?php echo $form->textField($model,'event_type_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'event_type'); ?>
		<?php echo $form->textField($model,'event_type',array('size'=>50,'maxlength'=>50)); ?>
	</div>
    
    <div class="row">
		<?php echo $form->label($model,'event_type_abbr'); ?>
		<?php echo $form->textField($model,'event_type_abbr',array('size'=>50,'maxlength'=>50)); ?>
	</div>
    
    <div class="row">
		<?php echo $form->label($model,'event_type_color'); ?>
		<?php echo $form->textField($model,'event_type_color',array('size'=>50,'maxlength'=>50)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'event_type_description'); ?>
		<?php echo $form->textArea($model,'event_type_description',array('rows'=>6, 'cols'=>50)); ?>
	</div>
    
    <div class="row">
		<?php echo $form->label($model,'time_blocks'); ?>
		<?php echo $form->textField($model,'time_blocks'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'sort_order'); ?>
		<?php echo $form->textField($model,'sort_order'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'create_time'); ?>
		<?php echo $form->textField($model,'create_time'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'create_user_id'); ?>
		<?php echo $form->textField($model,'create_user_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'update_time'); ?>
		<?php echo $form->textField($model,'update_time'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'update_user_id'); ?>
		<?php echo $form->textField($model,'update_user_id'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton('Search'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- search-form -->