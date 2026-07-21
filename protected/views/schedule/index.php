<?php
/* @var $this ScheduleController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs=array(
	'Schedule',
);

$this->menu=array(
	//array('label'=>'Create Schedule', 'url'=>array('create')),
	array('label'=>'Manage Schedule', 'url'=>array('admin')),
);
?>

<h1>Schedule</h1>

<?php 
	$dataProvider->sort->defaultOrder='start_date_time ASC';
	$this->widget('zii.widgets.CListView', array(
	'dataProvider'=>$dataProvider,
	'itemView'=>'_view',
	'enableSorting'=>1,
                'sortableAttributes'=>array(
                        'start_date_time' => 'Date',
                        )
)); ?>
