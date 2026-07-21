<?php
/* @var $this ViewScheduleController */
/* @var $model ViewSchedule */

$this->breadcrumbs=array(
	'Schedule'=>array('index'),
	'Search',
);

$this->menu=array(
	array('label'=>'View Schedule', 'url'=>array('index')),
	//array('label'=>'Create ViewSchedule', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('view-schedule-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Search Schedule</h1>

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
	'id'=>'view-schedule-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array(
		'id',
		array(
			'class'=>'CLinkColumn',
			    'header'=>'Event ID',
				'labelExpression'=>'$data->event_id',
				'urlExpression'=>'"index.php?r=event/update&id=" . $data->event_id',
			),
		'event',
		array(
			'name'=>'start_date_time',
			'value'=>'(!empty($data->start_date_time)) ? CHtml::encode(date_format(new DateTime($data->start_date_time), "D M d, Y g:i a")) : ""'
			),
		'status',
		array(
			'name'=>'time_blocks',
			'value'=>'floor($data->time_blocks/4) . " hr " . fmod($data->time_blocks,4)*15 . " min"',
			),
		'location',
		'field',
		'league_abbr',
		'home_age',
		'home_gender',
		'home_team',
		'away_team',
		'last_name',
		'game_number',
		'game_size',

		//array(
		//	'class'=>'CButtonColumn',
		//),
	),
)); ?>
