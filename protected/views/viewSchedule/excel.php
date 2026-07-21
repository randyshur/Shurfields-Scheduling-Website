<?php
/* @var $this ViewScheduleController */
/* @var $model ViewSchedule */

Yii::app()->clientScript->registerScript('search', "
    $('#exportToExcel').click(function(){
       // window.location = '". $this->createUrl('excel')  . "?' + $(this).parents('form').serialize() + '&export=true';
       // return false;
          window.location = '". $this->createUrl('excel')  . "' + '&export=true';
          return false;
    });
    $('.search-form form').submit(function(){
        $.fn.yiiGridView.update('some-grid', {
            data: $(this).serialize()
        });
        return false;
    });
");

?>

<div class="form" style="display:block">
    <?php //$this->renderPartial('_excel', array('model' => $model)); ?>
</div><!-- search-form -->

<?php
    //$this->widget('application.widgets.Excel.ExcelSheetView', $properties);
    //$this->widget('ThemedGridView', array(
    $this->widget('application.widgets.tlbExcelView', array(
	'id'=>'view-schedule-grid',
	'dataProvider'=>$model->excel(),
	//'filter'=>$model,
    'enablePagination'=>false,
    'grid_mode'            => $production, // Same usage as EExcelView v0.33
    'columns'=>array(
		'id',
		'event_id',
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
	),
)); ?>
