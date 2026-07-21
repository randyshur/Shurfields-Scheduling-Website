<?php
/* @var $this SiteController */
/* @var $error array */

$this->pageTitle=Yii::app()->name . ' - Error';
$this->breadcrumbs=array(
	'Error',
);
?>



<div class="error">
    <?php echo CHtml::encode('Your event could not be found.'); ?>
</div>