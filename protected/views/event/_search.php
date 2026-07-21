<?php
/* @var $this EventController */
/* @var $model Event */
/* @var $form CActiveForm */
?>

<div class="wide form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'action'=>Yii::app()->createUrl($this->route),
	'method'=>'get',
)); ?>

	<div class="row">
		<?php echo $form->label($model,'id'); ?>
		<?php echo $form->textField($model,'id'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'event'); ?>
		<?php echo $form->textField($model,'event',array('size'=>50,'maxlength'=>50)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'event_type_id'); ?>
		<?php echo $form->textField($model,'event_type_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'status'); ?>
		<?php echo $form->textField($model,'status',array('size'=>10,'maxlength'=>10)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'requested_by_id'); ?>
		<?php echo $form->textField($model,'requested_by_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'start_date'); ?>
		<?php echo $form->textField($model,'start_date'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'end_date'); ?>
		<?php echo $form->textField($model,'end_date'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'start_time'); ?>
		<?php echo $form->textField($model,'start_time'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'time_blocks'); ?>
		<?php echo $form->textField($model,'time_blocks'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'field_id'); ?>
		<?php echo $form->textField($model,'field_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'home_team_id'); ?>
		<?php echo $form->textField($model,'home_team_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'away_team_id'); ?>
		<?php echo $form->textField($model,'away_team_id'); ?>
	</div>
  
    <div class="row">
		<?php echo $form->label($model,'away_team_text'); ?>
		<?php echo $form->textField($model,'away_team_text'); ?>
	</div>
      
    <div class="row">
		<?php echo $form->label($model,'email'); ?>
		<?php echo $form->textField($model,'email'); ?>
	</div>
    
	<div class="row">
		<?php echo $form->label($model,'need_refs'); ?>
		<?php echo $form->textField($model,'need_refs'); ?>
	</div>
    
    <div class="row">
		<?php echo $form->label($model,'game_number'); ?>
		<?php echo $form->textField($model,'game_number'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'mon'); ?>
		<?php echo $form->textField($model,'mon'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'tue'); ?>
		<?php echo $form->textField($model,'tue'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'wed'); ?>
		<?php echo $form->textField($model,'wed'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'thu'); ?>
		<?php echo $form->textField($model,'thu'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'fri'); ?>
		<?php echo $form->textField($model,'fri'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'sat'); ?>
		<?php echo $form->textField($model,'sat'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'sun'); ?>
		<?php echo $form->textField($model,'sun'); ?>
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
		<?php echo $form->label($model,'comments'); ?>
		<?php echo $form->textField($model,'comments'); ?>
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