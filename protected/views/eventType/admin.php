<?php
/* @var $this EventTypeController */
/* @var $model EventType */

$this->breadcrumbs=array(
	'Event Types'=>array('index'),
	'Manage',
);

$this->menu=array(
	array('label'=>'List EventType', 'url'=>array('index')),
	array('label'=>'Create EventType', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('event-type-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Event Types</h1>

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

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'event-type-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array(
		array(
			'name'=>'event_type_id',
			'header'=>'ID',
			),
		'event_type',
		'event_type_abbr',
		'event_type_color',
		array(
			'name'=>'event_type_description',
			'header'=>'Description',
			),
		'time_blocks',
		'sort_order',
		//'create_time',
		/*
		array(            // display 'create_time' using an expression
            'name'=>'create_time',
            'value'=>'date_format(new DateTime($data->create_time), "m/d/Y H:i:s") ',
        ),
		//'create_user_id',
		array(            // display 'user.username' using an expression
            'name'=>'create_user_id',
            'value'=>'$data->createUser->first_name . " " . $data->createUser->last_name',
        ),
		//'update_time',
		array(            // display 'update_time' using an expression
            'name'=>'update_time',
            'value'=>'date_format(new DateTime($data->update_time), "m/d/Y H:i:s") ',
        ),		
		//'update_user_id',
		array(            // display 'user.username' using an expression
            'name'=>'update_user_id',
            'value'=>'$data->updateUser->first_name . " " . $data->updateUser->last_name',
        ),	
		*/	
		array(
			'class'=>'CButtonColumn',
		),
	),
)); ?>
