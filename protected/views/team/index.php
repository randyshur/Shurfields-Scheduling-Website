<?php
/* @var $this TeamController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs=array(
	'Teams',
);

$this->menu=array(
	array('label'=>'Create Team', 'url'=>array('create')),
	array('label'=>'Manage Team', 'url'=>array('admin')),
);
?>

<h1>Teams</h1>

<?php $this->widget('zii.widgets.CListView', array(
	'dataProvider'=>$dataProvider,
	'itemView'=>'_view',
	 'sortableAttributes'=>array(
        'team',
		'age',
		'gender',
		'league_id',
		'coach_id',
		'manager_id',
		'game_size',
    ),
)); ?>
