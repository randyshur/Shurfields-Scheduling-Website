<?php
/* @var $this EventController */
/* @var $model Event */
/* @var $form CActiveForm */

?>

<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'event-request-form',
	'enableAjaxValidation'=>false,
)); ?>

	<?php echo $form->errorSummary($model); ?>

	<p class="note">Please use this form to request a game or scrimmage - not for practice/training use.</p>
    
    <p class="errorMessage">Only submit one request per game unless the game has already past (ie. rainout).  Any changes to future games should be emailed to the club office at office@cantonsoccerclub.com with the old AND new information.  We will change it and notify you.<p class="note">
    
    <div id="FieldDisplay">
    	<?php $this->renderPartial('_ajaxFieldDisplay',array('model'=>$model)); ?>
    </div>
    
    <p class="note">Fields with <span class="required">*</span> are required.</p>

	<div class="row">
		<?php echo $form->labelEx($model,'event',array('label' => 'Event (ex. State Cup, MSPSP Game, Friendly, etc.)')); ?>
		<?php echo $form->textField($model,'event',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'event'); ?>
        
           <!-- Instruction Text Box -->
        <div style="left:190px; width:430px; height:100 px; top:-25px; position:relative; float:right; border:thin; border-style:solid; border-color:#030; font-size:10px;">
        <p align="center"><br /><span style="font-weight:bold;">Instructions</span></p>
        <p style="margin-left:5px"><span style="font-weight:bold;">Event</span> – title your event with State Cup Game, MSPSP Game, WSSL Game, etc</p>
		<p style="margin-left:5px"><span style="font-weight:bold;">Event Type</span> – game format of 11v11, 8v8, 7v7, 5v5, 4v4, and other/rental).</p>
        <p style="margin-left:5px"><span style="font-weight:bold;">Date</span> – pick the date the game is to be played (the screen will refresh).</p>
        <p style="margin-left:5px"><span style="font-weight:bold;">Field</span> – The dropdown will show you all available game fields based on the date and the display at the top will show you all of the scheduled games already entered in for that date.</p>
		<p style="margin-left:5px"><span style="font-weight:bold;">Start Time</span> – you MUST use the below time blocks for weekend use (weekday use has flexible time blocks):
        	<ul style="margin-left:15px">
				<li>11v11 (2:00 hour time blocks on the odd hour): 9am, 11am, etc<br /><br /></li>
				<li>9v9 (1:30 hour time blocks starting at 8am): 8am, 9:30am, 11am, 12:30pm, etc.<br /><br /></li>
				<li>7v7 (1:15 hour time blocks starting at 8am): 8am, 9:15am, 10:30am, 11:45am, etc.<br /><br /></li>
				<li>4v4/5v5 (1:00 hour time blocks starting at 8am): 8am, 9am, 10am, etc.<br /></li>
            </ul>
        </p>
		<p style="margin-left:5px"><span style="font-weight:bold;">Requested By</span> – is the head coach of the team. If your name does NOT appear on the list,
									choose “other” and enter in the coaches name and contact information in the comments box.</p>
		<p style="margin-left:5px"><span style="font-weight:bold;">Home Team</span> – your team(s) name should appear in the dropdown. If not listed, choose “other” and put in the information in the comments section. </li>
		<p style="margin-left:5px"><span style="font-weight:bold;">Away Team</span> – use the dropdown if you are playing another Canton team (this way it will show on their schedule too).  If your opponent is not another Canton team, enter in your opponents name in the text box (max 20 characters).</p>
		<p style="margin-left:5px"><span style="font-weight:bold;">Need Refs</span> – if your league schedules the referees, please leave blank. If you need the club to schedule referees, please check the box and the request will be forwarded to our referee scheduler.</p>
		<p style="margin-left:5px"><span style="font-weight:bold;">League Game Number – it’s important that you provide the game number provided by
									your league if given as we use this for the master schedule that we send back to the league.</span></p>
		<p style="margin-left:5px"><span style="font-weight:bold;">Comments</span> – please list any special requests or information here.<br /></p>
    	</div>
    </div>
        
       

	<div class="row">
		<?php echo $form->labelEx($model,'event_type_id'); ?>
		<?php echo $form->DropDownList($model,'event_type_id', EventType::model()->getPublicRequestEventTypes(),
			$htmlOptions=array(
			'prompt'=>'--Select Event Type--',
			'ajax' => array(
			'type'=>'POST',
			'url'=>CController::createUrl('Event/filterFieldsByType'),
			'dataType'=>'json',
			'success'=>"function(data)
			{
					$('#Event_field_id').empty();
					$('#Event_field_id').append(data.fields);
					$('#Event_start_time').empty();
					$('#Event_start_time').append(data.times);
					$.post('" . CController::createUrl('Event/DisplayFieldSchedule') . " ',$('#event-request-form').serialize(), function(data) {
								  $('#FieldDisplay').html(data);
								  //alert('Load was performed.');
								});
			} ",
			)
			)); ?>
		<?php echo $form->error($model,'event_type_id'); ?>
	</div>

    
    <div class="row">
		<?php echo $form->labelEx($model,'start_date',array('label'=>'Date')); ?>
        <?php //echo CHtml::activeLabel($model,'start_date',array('label'=>'Date'))?>
		<?php //echo $form->dateField($model,'start_date'); ?>
        <?php
			$this->widget('zii.widgets.jui.CJuiDatePicker', array(
				'model' => $model,
				'attribute' => 'start_date',
				'options'=>array(
                  	'showAnim'=>'fold',
					'minDate'=>'0',
				  //'dateFormat'=>'yy-mm-dd',
				  //'changeMonth' => 'true',
				  //'changeYear' => 'true',
				  //'duration'=>'fast',
				  //'showButtonPanel' => 'true',

					'onSelect' => "js:
									function(){jQuery.ajax({type:'POST',dataType:'json',data: $('#event-request-form').serialize(),success:function(result) {
											$('#Event_field_id').empty();
											$('#Event_field_id').append(result.fields);
											$('#Event_start_time').empty();
											$('#Event_start_time').append(result.times);
										$.post('" . CController::createUrl('Event/DisplayFieldSchedule') . " ',$('#event-request-form').serialize(), function(data) {
										  $('#FieldDisplay').html(data);
										});
										},url:'" . CController::createUrl('Event/filterFieldsByType') . "',cache:false});return false;}",
				),
				'htmlOptions' => array(
					'size' => '10',         // textField size
					'maxlength' => '10',    // textField maxlength
				),
			));
			?>
		<?php echo $form->error($model,'start_date'); ?>
	</div>
    
	<div class="row">
		<?php echo $form->labelEx($model,'field_id'); ?>
        <?php echo $form->dropDownList($model,'field_id', Event::model()->getEventFields()); ?>
        <?php //echo CHtml::dropDownList('field_id','field_id', array(), $htmlOptions=array ('prompt'=>'--Select Type and Date First--')); ?>
		<?php echo $form->error($model,'field_id'); ?>
	</div> 

	<div class="row">
		<?php echo $form->labelEx($model,'start_time'); ?>
		<?php //echo $form->textField($model,'start_time'); ?>
        <?php echo $form->dropDownList($model,'start_time', array(), $htmlOptions=array ('prompt'=>'--Select Type and Date First--')); ?>
		<?php echo $form->error($model,'start_time'); ?>
	</div>
    
	<div class="row">
    	<?php // *** Default to Scheduled *** ?>
		<?php echo $form->hiddenField($model,'status',array('value'=>'Scheduled')); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'requested_by_id'); ?>
		<?php //echo $form->dropDownList($model,'requested_by_id', User::model()->getCoaches(), $htmlOptions=array ('prompt'=>'--Select Requestor--')); ?>
        <?php echo $form->DropDownList($model,'requested_by_id', User::model()->getCoaches(),
			$htmlOptions=array(
			'prompt'=>'--Select Requestor--',
			'ajax' => array(
			'type'=>'POST',
			'url'=>CController::createUrl('Event/filterTeamsByCoach'),
			'update'=>'#Event_home_team_id',
			)
			)); ?>
		<?php echo $form->error($model,'requested_by_id'); ?>
	</div> 

	<div class="row">
		<?php echo $form->labelEx($model,'home_team_id'); ?>
		<?php //echo $form->dropDownList($model,'home_team_id', array(), $htmlOptions=array ('prompt'=>'--Select Requestor First--')); ?>
        <?php echo $form->DropDownList($model,'home_team_id', array(),
			$htmlOptions=array(
			'prompt'=>'--Select Requestor First--',
			'ajax' => array(
			'type'=>'POST',
			'url'=>CController::createUrl('Event/filterTeamsByLeague'),
			'update'=>'#Event_away_team_id',
			)
			)); ?>
		<?php echo $form->error($model,'home_team_id'); ?>
	</div> 

	<div class="row">
		<?php echo $form->labelEx($model,'away_team_id', array('label' => 'Away Team (if opponent is in our club)')); ?>
		<?php echo $form->dropDownList($model,'away_team_id', array(), $htmlOptions=array ('prompt'=>'--Select Home Team First--')); ?>
		<?php echo $form->error($model,'away_team_id'); ?>
	</div>
    
    <div class="row">
		<?php echo $form->labelEx($model,'away_team_text', array('label' => 'Away Team (all others)')); ?>
		<?php echo $form->textField($model,'away_team_text',array('size'=>35,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'away_team_text'); ?>
	</div> 
    
    <div class="row">
		<?php echo $form->labelEx($model,'email'); ?>
		<?php echo $form->textField($model,'email',array('size'=>35,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'email'); ?>
	</div> 

	<div class="row">
		<?php echo $form->labelEx($model,'need_refs',array('label' => 'Referees<br>(Check here if your league does not schedule referees and you would like us to.)')); ?>
		<?php echo $form->checkBox($model,'need_refs'); ?>
		<?php echo $form->error($model,'need_refs'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'game_number'); ?>
		<?php echo $form->textField($model,'game_number'); ?>
		<?php echo $form->error($model,'game_number'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'comments'); ?>
		<?php echo $form->textArea($model,'comments',array('rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($model,'comments'); ?>
	</div>
    
    <?php if(CCaptcha::checkRequirements()): ?>
	<div class="row">
		<?php echo $form->labelEx($model,'verifyCode'); ?>
		<div>
		<?php $this->widget('CCaptcha'); ?>
		<?php echo $form->textField($model,'verifyCode'); ?>
		</div>
		<div class="hint">Please enter the letters as they are shown in the image above.
		<br/>Letters are not case-sensitive.</div>
		<?php echo $form->error($model,'verifyCode'); ?>
	</div>
	<?php endif; ?>


	<div class="row buttons">
		<?php echo CHtml::submitButton('Submit'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->