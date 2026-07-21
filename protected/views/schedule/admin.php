<?php
/* @var $this ScheduleController */
/* @var $model Schedule */

$this->breadcrumbs=array(
	'Schedule'=>array('index'),
	'Manage',
);

$this->menu=array(
	array('label'=>'List Schedule', 'url'=>array('index')),
	//array('label'=>'Create Schedule', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('schedule-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Schedule</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php echo CHtml::link('Advanced Search','#',array('class'=>'search-button')); ?>
<div class="search-form" style="display:none">
<?php $this->renderPartial('_search',array(
	'model'=>$model,
)); ?>
</div><!-- search-form -->

<?php $this->widget('ThemedGridView', array(
	'id'=>'schedule-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array(
		'id',
		array(
			'name'=>'event_id',
			'value'=>'$data->event_id . " " . $data->event->event. " " . $data->event->field->location->location . " " . $data->event->field->field ',
			),
		array(
			'name'=>'start_date_time',
			'value'=>'Yii::app()->dateFormatter->format("EEE MMM d, yyyy h:mm a", $data->start_date_time)',
			),				
		/*
		'create_time',
		'create_user_id',
		'update_time',
		'update_user_id',
		*/
		//array(
		//	'class'=>'CButtonColumn',
		//),
	),
)); ?>
