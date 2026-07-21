<?php
/* @var $this EventTypeController */
/* @var $model EventType */
/* @var $form CActiveForm */
?>

<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'event-type-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model,'event_type'); ?>
		<?php echo $form->textField($model,'event_type',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'event_type'); ?>
	</div>
    
    <div class="row">
		<?php echo $form->labelEx($model,'event_type_abbr'); ?>
		<?php echo $form->textField($model,'event_type_abbr',array('size'=>10, 'maxlength'=>10)); ?>
		<?php echo $form->error($model,'event_type_abbr'); ?>
	</div>
    
    <div class="row">
		<?php echo $form->labelEx($model,'event_type_color'. ' (html hex color code)'); ?>
		<?php echo $form->textField($model,'event_type_color',array('size'=>6, 'maxlength'=>6)); ?>
		<?php echo $form->error($model,'event_type_color'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'event_type_description'); ?>
		<?php echo $form->textArea($model,'event_type_description',array('rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($model,'event_type_description'); ?>
	</div>
    
	<div class="row">
		<?php echo $form->labelEx($model,'time_blocks'); ?>
		<?php echo $form->textField($model,'time_blocks'); ?>
		<?php echo $form->error($model,'time_blocks'); ?>
	</div>    

	<div class="row">
		<?php echo $form->labelEx($model,'sort_order'); ?>
		<?php echo $form->textField($model,'sort_order'); ?>
		<?php echo $form->error($model,'sort_order'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->