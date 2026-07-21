<?php
/* @var $this UserController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs=array(
	'People',
);

$this->menu=array(
	array('label'=>'Add Person', 'url'=>array('create')),
	array('label'=>'Manage People', 'url'=>array('admin')),
);
?>

<h1>People</h1>

<?php $this->widget('zii.widgets.CListView', array(
	'dataProvider'=>$dataProvider,
	'itemView'=>'_view',
	 'sortableAttributes'=>array(
        'last_name',
		'user_type',
		'last_login_time',
    ),
)); ?>
