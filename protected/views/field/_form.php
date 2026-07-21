<?php
/* @var $this FieldController */
/* @var $model Field */
/* @var $form CActiveForm */
?>

<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'field-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model,'field'); ?>
		<?php echo $form->textField($model,'field',array('size'=>10,'maxlength'=>10)); ?>
		<?php echo $form->error($model,'field'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'location_id'); ?>
		<?php echo $form->dropDownList($model,'location_id', Location::model()->getLocations(), $htmlOptions=array ('prompt'=>'Select Location')); ?>
		<?php echo $form->error($model,'location_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'game_size'); ?>
		<?php echo $form->dropDownList($model,'game_size', $model->getSizeOptions()); ?>
		<?php echo $form->error($model,'game_size'); ?>
	</div>
    
    <div class="row">
            <table border="1">
            <tr>
            	<td colspan="7"><label>Field Status</label></td>
            </tr>
            <tr>
            	<td><?php echo $form->labelEx($model,'mon_status'); ?></td>
            	<td><?php echo $form->labelEx($model,'tue_status'); ?></td>
                <td><?php echo $form->labelEx($model,'wed_status'); ?></td>
                <td><?php echo $form->labelEx($model,'thu_status'); ?></td>
                <td><?php echo $form->labelEx($model,'fri_status'); ?></td>
                <td><?php echo $form->labelEx($model,'sat_status'); ?></td>
                <td><?php echo $form->labelEx($model,'sun_status'); ?></td>
            </tr>
            <tr>
            	<td><?php echo $form->dropDownList($model,'mon_status',$model->getFieldStatusOptions(), $htmlOptions=array ('prompt'=>'Select Status'));?></td>
                <td><?php echo $form->dropDownList($model,'tue_status',$model->getFieldStatusOptions(), $htmlOptions=array ('prompt'=>'Select Status'));?></td>
                <td><?php echo $form->dropDownList($model,'wed_status',$model->getFieldStatusOptions(), $htmlOptions=array ('prompt'=>'Select Status'));?></td>
                <td><?php echo $form->dropDownList($model,'thu_status',$model->getFieldStatusOptions(), $htmlOptions=array ('prompt'=>'Select Status'));?></td>
                <td><?php echo $form->dropDownList($model,'fri_status',$model->getFieldStatusOptions(), $htmlOptions=array ('prompt'=>'Select Status'));?></td>
                <td><?php echo $form->dropDownList($model,'sat_status',$model->getFieldStatusOptions(), $htmlOptions=array ('prompt'=>'Select Status'));?></td>
                <td><?php echo $form->dropDownList($model,'sun_status',$model->getFieldStatusOptions(), $htmlOptions=array ('prompt'=>'Select Status'));?></td>
            </tr>
            <tr>
            	<td><?php echo $form->error($model,'mon_status'); ?></td>
                <td><?php echo $form->error($model,'tue_status'); ?></td>
                <td><?php echo $form->error($model,'wed_status'); ?></td>
                <td><?php echo $form->error($model,'thu_status'); ?></td>
                <td><?php echo $form->error($model,'fri_status'); ?></td>
                <td><?php echo $form->error($model,'sat_status'); ?></td>
                <td><?php echo $form->error($model,'sun_status'); ?></td>
            </tr>
        </table>
	</div>
    
    <div class="row">
		<?php echo $form->labelEx($model,'notes'); ?>
		<?php echo $form->textField($model,'notes',array('size'=>80)); ?>
		<?php echo $form->error($model,'notes'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->