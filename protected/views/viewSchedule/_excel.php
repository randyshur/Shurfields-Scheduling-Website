<?php
/* @var $this ViewScheduleController */
/* @var $model ViewSchedule */
/* @var $form CActiveForm */
?>

<div class="form"  style="background-color: #ffffff">

<?php $form=$this->beginWidget('CActiveForm', array(
	'action'=>Yii::app()->createUrl($this->route),
	'method'=>'get',
)); ?>



	<div style="background-color: #ffffff">
		<?php //echo CHtml::submitButton('Search'); ?>
        <?php echo CHtml::button(Yii::t('app', 'Export to Excel (xls)'), array('id' => 'exportToExcel')); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- search-form -->