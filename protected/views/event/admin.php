<?php
/* @var $this EventController */
/* @var $model Event */

$this->breadcrumbs=array(
	'Events'=>array('index'),
	'Manage',
);

$this->menu=array(
	array('label'=>'List Event', 'url'=>array('index')),
	array('label'=>'Create Event', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('event-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Events</h1>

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

<?php
/*
    $this->widget('ThemedGridView', array(
	'id'=>'event-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array(
		'id',

		'event',
		array(
			'name'=>'event_type_id',
			'value'=>'$data->eventType->event_type',
			),
		'status',

		array(
			'name'=>'field_id',
			'value'=>'(!empty($data->field_id)) ? CHtml::encode($data->field->location->location . " " . $data->field->field) : " " ',
           //'value'=>'$data->field_id',

        ),

		//'requested_by_id',
		//array(
		//	'name'=>'requested_by_id',
		//	//'value'=>'(!empty($data->requested_by_id)) ? CHtml::encode($data->requestedBy->first_name . " " . $data->requestedBy->last_name)',
		//	'value'=>'(!empty($model->requested_by_id)) ? CHtml::encode($model->requestedBy->first_name . " " . $model->requestedBy->last_name) : ""',
		//	),	
		//'start_date',

		array(
			'name'=>'start_date',
			'value'=>'(!empty($data->start_date)) ? CHtml::encode(date_format(new DateTime($data->start_date), "m/d/Y")) : ""'
			),		
		array(
			'name'=>'start_time',
			'value'=>'(!empty($data->start_time)) ? CHtml::encode(date_format(new DateTime($data->start_time), "h:i a")) : ""',
			),
			array(
			'name'=>'end_date',
			'value'=>'(!empty($data->end_date)) ? CHtml::encode(date_format(new DateTime($data->end_date), "m/d/Y")) : ""',
			//'value'=>'date_format(new DateTime($data->end_date), "m/d/Y")',
			),

        'game_number',
    )));

		/*
		'end_date',
		'start_time',
		'time_blocks',
		'field_id',
		'home_team_id',
		'away_team_id',
		'need_refs',
		'mon',
		'tue',
		'wed',
		'thu',
		'fri',
		'sat',
		'sun',
		'create_time',
		'create_user_id',
		'update_time',
		'update_user_id',

		array(
			'class'=>'CButtonColumn',
			),

        ),
		*/



?>
