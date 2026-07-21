<?php
/* @var $this TeamController */
/* @var $model Team */
/* @var $form CActiveForm */
?>

<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'team-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model,'team'); ?>
		<?php echo $form->textField($model,'team',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'team'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'age'); ?>
		<?php echo $form->dropDownList($model,'age', $model->getAgeOptions()); ?>
		<?php echo $form->error($model,'age'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'gender'); ?>
		<?php echo $form->dropDownList($model,'gender', $model->getGenderOptions()); ?>
		<?php echo $form->error($model,'gender'); ?>
	</div>
    
	<div class="row">
		<?php echo $form->labelEx($model,'club_id'); ?>
		<?php echo $form->dropDownList($model,'club_id', Club::model()->getClubs(), $htmlOptions=array ('prompt'=>'--Select Club--')); ?>
		<?php echo $form->error($model,'club_id'); ?>
	</div>    

	<div class="row">
		<?php echo $form->labelEx($model,'coach_id'); ?>
		<?php echo $form->dropDownList($model,'coach_id', User::model()->getCoaches(), $htmlOptions=array ('prompt'=>'--Select Coach--')); ?>
		<?php echo $form->error($model,'coach_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'manager_id'); ?>
		<?php echo $form->dropDownList($model,'manager_id', User::model()->getManagers(), $htmlOptions=array ('prompt'=>'--Select Manager--')); ?>
		<?php echo $form->error($model,'manager_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'league_id'); ?>
		<?php echo $form->dropDownList($model,'league_id', League::model()->getLeagues(), $htmlOptions=array ('prompt'=>'--Select League--')); ?>
		<?php echo $form->error($model,'league_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'game_size'); ?>
		<?php echo $form->dropDownList($model,'game_size', Field::model()->getSizeOptions()); ?>
		<?php echo $form->error($model,'game_size'); ?>
	</div>


	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->