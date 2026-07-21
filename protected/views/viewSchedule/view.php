<?php
/* @var $this ViewScheduleController */
/* @var $model ViewSchedule */

$this->breadcrumbs=array(
	'View Schedule'=>array('index'),
	$model->id,
);

$this->menu=array(
	array('label'=>'View Schedule', 'url'=>array('index')),
	//array('label'=>'Create ViewSchedule', 'url'=>array('create')),
	//array('label'=>'Update ViewSchedule', 'url'=>array('update', 'id'=>$model->id)),
	//array('label'=>'Delete ViewSchedule', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Search Schedule', 'url'=>array('admin')),
);
?>

<h1>View Schedule <?php echo $model->id; ?></h1>

<?php $this->widget('ThemedDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'event_id',
		//'event_id',
		
		'event',
		
		'start_date_time',
		'status',
	array(
		'label'=>'Home Team',
			'type'=>'text',
			'value'=> $model->home_age . ' ' . $model->home_gender . ' ' . $model->home_team),
		//'away_age',
		//'away_gender',
		//'away_team',
		array(
		'label'=>'Away Team',
			'type'=>'text',
			'value'=> $model->away_age . ' ' . $model->away_gender . ' ' . $model->away_team),		
	
		'event_type',
		//'event_type_abbr',
		//'event_type_color',
		//'first_name',
		//'last_name',
		//'location',
		array(
		'label'=>'Location',
			'type'=>'text',
			'value'=> $model->location . ' ' . $model->field),
		'map_link',
		'field_map_link',
		//'field',
		'game_size',
		//'league',
		//'league_abbr',
		array(
		'label'=>'League',
			'type'=>'text',
			'value'=> $model->league_abbr . ' ' . $model->league),
		//'color',
		///'home_age',
		//'home_gender',
		//'home_team',
	
		//'time_blocks',
		array(
		'label'=>'Duration',
			'type'=>'text',
			'value'=> floor($model->time_blocks/4) . ' hr ' . fmod($model->time_blocks,4)*15 . ' min'),
		//'need_refs',
		array(
		'label'=>'Refs?',
			'type'=>'text',
			'value'=> $model->need_refs ? 'Yes' : 'No'),
		'game_number',
	),
)); ?>
