<?php
/* @var $this EventController */
/* @var $model Event */
/* @var $form CActiveForm */
?>

<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'event-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model,'event',array('label' => 'Event (ex. State Cup, MSPSP Game, Friendly, etc.)')); ?>
		<?php echo $form->textField($model,'event',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'event'); ?>
	</div>
    
	<div class="row">
		<?php echo $form->labelEx($model,'event_type_id'); ?>
		<?php echo $form->dropDownList($model,'event_type_id', EventType::model()->getEventTypes(), $htmlOptions=array ('prompt'=>'--Select Event Type--')); ?>
		<?php echo $form->error($model,'event_type_id'); ?>
	</div>     
    
	<div class="row">
		<?php echo $form->labelEx($model,'status' . '(Must set to Scheduled to put on Schedule)');?>
		<?php echo $form->dropDownList($model,'status', $model->getStatusOptions()); ?>
		<?php echo $form->error($model,'status'); ?>
	</div>    
    
	<div class="row">
		<?php echo $form->labelEx($model,'requested_by_id'); ?>
		<?php echo $form->dropDownList($model,'requested_by_id', User::model()->getUsers(), $htmlOptions=array ('prompt'=>'--Select Requestor--')); ?>
		<?php echo $form->error($model,'requested_by_id'); ?>
	</div> 
 
 	<div class="row">
		<?php echo $form->labelEx($model,'start_date'); ?>
		<?php //echo $form->dateField($model,'start_date'); ?>
        <?php
			$this->widget('zii.widgets.jui.CJuiDatePicker', array(
				'model' => $model,
				'attribute' => 'start_date',
				'htmlOptions' => array(
					'size' => '10',         // textField size
					'maxlength' => '10',    // textField maxlength
				),
			));
			?>
		<?php echo $form->error($model,'start_date'); ?>
	</div>   
   
	<div class="row">
		<?php echo $form->labelEx($model,'start_time'); ?>
		<?php echo $form->dropDownList($model,'start_time', Event::model()->getStartTimes(), $htmlOptions=array ('prompt'=>'--Select Start Time--')); ?>
		<?php echo $form->error($model,'start_time'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'time_blocks',array('label' => 'Time Blocks (15 min/block)')); ?>
		<?php echo $form->textField($model,'time_blocks'); ?>
		<?php echo $form->error($model,'time_blocks'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'field_id'); ?>
		<?php echo $form->dropDownList($model,'field_id', Field::model()->getAllFields(), $htmlOptions=array ('prompt'=>'--Select Field--')); ?>
		<?php echo $form->error($model,'field_id'); ?>
	</div> 
    
    <div class="row">
		<?php echo $form->labelEx($model,'home_team_id'); ?>
		<?php echo $form->dropDownList($model,'home_team_id', Team::model()->getHomeTeams(), $htmlOptions=array ('prompt'=>'--Select Team--')); ?>
		<?php echo $form->error($model,'home_team_id'); ?>
	</div> 



	<div class="row">
		<?php echo $form->labelEx($model,'away_team_text'); ?>
		<?php echo $form->textField($model,'away_team_text',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'away_team_text'); ?>
	</div> 
    
    <div class="row">
		<?php echo $form->labelEx($model,'email'); ?>
		<?php echo $form->textField($model,'email',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'email'); ?>
	</div> 

	<div class="row">
		<?php echo $form->labelEx($model,'need_refs',array('label' => 'Referees<br>(Check here if your league does not schedule referees and you would like us to.)')); ?>
		<?php echo $form->checkBox($model,'need_refs'); ?>
		<?php echo $form->error($model,'need_refs'); ?>
	</div>
    
    <div class="row">
		<?php echo $form->labelEx($model,'game_number'); ?>
		<?php echo $form->textField($model,'game_number'); ?>
		<?php echo $form->error($model,'game_number'); ?>
	</div>
    
    <div class="row">
    	<?php echo 'Note: The following information is only needed for multi-day events (ex. daylight, practices etc).<br>Be sure to indicate which days of the week that the multi-day event applies to.'?>
    </div>
    
	<div class="row">
		<?php echo $form->labelEx($model,'end_date'); ?>
		<?php //echo $form->textField($model,'end_date'); ?>
        <?php
			$this->widget('zii.widgets.jui.CJuiDatePicker', array(
				'model' => $model,
				'attribute' => 'end_date',
				'htmlOptions' => array(
					'size' => '10',         // textField size
					'maxlength' => '10',    // textField maxlength
				),
			));
			?>
		<?php echo $form->error($model,'end_date'); ?>
	</div>    

	<div class="rjsrow">
		<?php echo $form->labelEx($model,'mon'); ?>
		<?php echo $form->checkBox($model,'mon'); ?>
		<?php echo $form->error($model,'mon'); ?>
	</div>

	<div class="rjsrow">
		<?php echo $form->labelEx($model,'tue'); ?>
		<?php echo $form->checkBox($model,'tue'); ?>
		<?php echo $form->error($model,'tue'); ?>
	</div>

	<div class="rjsrow">
		<?php echo $form->labelEx($model,'wed'); ?>
		<?php echo $form->checkBox($model,'wed'); ?>
		<?php echo $form->error($model,'wed'); ?>
	</div>

	<div class="rjsrow">
		<?php echo $form->labelEx($model,'thu'); ?>
		<?php echo $form->checkBox($model,'thu'); ?>
		<?php echo $form->error($model,'thu'); ?>
	</div>

	<div class="rjsrow">
		<?php echo $form->labelEx($model,'fri'); ?>
		<?php echo $form->checkBox($model,'fri'); ?>
		<?php echo $form->error($model,'fri'); ?>
	</div>

	<div class="rjsrow">
		<?php echo $form->labelEx($model,'sat'); ?>
		<?php echo $form->checkBox($model,'sat'); ?>
		<?php echo $form->error($model,'sat'); ?>
	</div>

	<div class="rjsrow">
		<?php echo $form->labelEx($model,'sun'); ?>
		<?php echo $form->checkBox($model,'sun'); ?>
		<?php echo $form->error($model,'sun'); ?>
	</div>
    
    <div class="row">
		<?php echo $form->labelEx($model,'comments'); ?>
		<?php echo $form->textArea($model,'comments',array('rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($model,'comments'); ?>
	</div>
    
    
    
	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->