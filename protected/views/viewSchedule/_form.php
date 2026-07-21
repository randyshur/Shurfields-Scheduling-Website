<?php
/* @var $this ViewScheduleController */
/* @var $model ViewSchedule */
/* @var $form CActiveForm */
?>

<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'view-schedule-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model,'id'); ?>
		<?php echo $form->textField($model,'id'); ?>
		<?php echo $form->error($model,'id'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'event_id'); ?>
		<?php echo $form->textField($model,'event_id'); ?>
		<?php echo $form->error($model,'event_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'start_date_time'); ?>
		<?php echo $form->textField($model,'start_date_time'); ?>
		<?php echo $form->error($model,'start_date_time'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'event'); ?>
		<?php echo $form->textField($model,'event',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'event'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'status'); ?>
		<?php echo $form->textField($model,'status',array('size'=>10,'maxlength'=>10)); ?>
		<?php echo $form->error($model,'status'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'time_blocks'); ?>
		<?php echo $form->textField($model,'time_blocks'); ?>
		<?php echo $form->error($model,'time_blocks'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'need_refs'); ?>
		<?php echo $form->textField($model,'need_refs'); ?>
		<?php echo $form->error($model,'need_refs'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'event_type'); ?>
		<?php echo $form->textField($model,'event_type',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'event_type'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'event_type_abbr'); ?>
		<?php echo $form->textField($model,'event_type_abbr',array('size'=>10,'maxlength'=>10)); ?>
		<?php echo $form->error($model,'event_type_abbr'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'event_type_color'); ?>
		<?php echo $form->textField($model,'event_type_color',array('size'=>6,'maxlength'=>6)); ?>
		<?php echo $form->error($model,'event_type_color'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'first_name'); ?>
		<?php echo $form->textField($model,'first_name',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'first_name'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'last_name'); ?>
		<?php echo $form->textField($model,'last_name',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'last_name'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'location'); ?>
		<?php echo $form->textField($model,'location',array('size'=>60,'maxlength'=>80)); ?>
		<?php echo $form->error($model,'location'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'map_link'); ?>
		<?php echo $form->textField($model,'map_link',array('size'=>60,'maxlength'=>80)); ?>
		<?php echo $form->error($model,'map_link'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'field_map_link'); ?>
		<?php echo $form->textField($model,'field_map_link',array('size'=>60,'maxlength'=>80)); ?>
		<?php echo $form->error($model,'field_map_link'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'field'); ?>
		<?php echo $form->textField($model,'field',array('size'=>10,'maxlength'=>10)); ?>
		<?php echo $form->error($model,'field'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'game_size'); ?>
		<?php echo $form->textField($model,'game_size',array('size'=>25,'maxlength'=>25)); ?>
		<?php echo $form->error($model,'game_size'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'league'); ?>
		<?php echo $form->textField($model,'league',array('size'=>60,'maxlength'=>80)); ?>
		<?php echo $form->error($model,'league'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'league_abbr'); ?>
		<?php echo $form->textField($model,'league_abbr',array('size'=>10,'maxlength'=>10)); ?>
		<?php echo $form->error($model,'league_abbr'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'color'); ?>
		<?php echo $form->textField($model,'color',array('size'=>6,'maxlength'=>6)); ?>
		<?php echo $form->error($model,'color'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'home_age'); ?>
		<?php echo $form->textField($model,'home_age',array('size'=>10,'maxlength'=>10)); ?>
		<?php echo $form->error($model,'home_age'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'home_gender'); ?>
		<?php echo $form->textField($model,'home_gender',array('size'=>10,'maxlength'=>10)); ?>
		<?php echo $form->error($model,'home_gender'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'home_team'); ?>
		<?php echo $form->textField($model,'home_team',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'home_team'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'away_age'); ?>
		<?php echo $form->textField($model,'away_age',array('size'=>10,'maxlength'=>10)); ?>
		<?php echo $form->error($model,'away_age'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'away_gender'); ?>
		<?php echo $form->textField($model,'away_gender',array('size'=>10,'maxlength'=>10)); ?>
		<?php echo $form->error($model,'away_gender'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'away_team'); ?>
		<?php echo $form->textField($model,'away_team',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'away_team'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->