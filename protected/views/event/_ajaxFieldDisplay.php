  <style type='text/css'>

.clickmonth {
    background-color: #276733;
    border-radius: 4px;
    color: #fff;
    display: block;
    margin-bottom: 5px;
    padding: 5px 10px;
    text-decoration: none;
}
.clickday {
    background-color: #B1D3A4;
    border-radius: 4px;
    color: #666;
    display: block;
    margin-bottom: 5px;
    padding: 5px 10px;
    text-decoration: none;
	
}
.vt {
    color:red;
    border:0px solid red;
    writing-mode:tb-rl;
     filter: flipv fliph;
    -webkit-transform:rotate(270deg);
    -moz-transform:rotate(270deg);
    -o-transform: rotate(270deg);
    white-space:nowrap;
    width:20px;
    height:20px;
    font-size:24px;
    font-weight:bold;
}
.oddrow {
	width:908px;
	height:100px;
	background-color:rgb(213,255,213);
	float:left;
	font-size:16px;
    font-weight:bold;
	position:relative;
}
.evenrow {
	width:908px;
	height:100px;
	background-color:rgb(255,255,255);
	float:left;
	font-size:16px;
    font-weight:bold;
	position:relative;
}
.displaybox {
	margin-left:0px;
	height:100px;
	float:left;
	font-size:10px;
	font-weight:normal;
	overflow:auto;
	position:absolute;
	color:#efefef;
}
</style>
<?php
	if(is_numeric($model->event_type_id))
	{
		if(!empty($model->start_date))
		{
			
		$selectedEventType=EventType::model()->findByPk($model->event_type_id);
		$gameSize = strtok($selectedEventType->event_type, " ");
		$gameDay = Yii::app()->dateFormatter->format('EEE', strtotime($model->start_date));
		$gameStatus = $gameDay . "_status";
		$gameDate = Yii::app()->dateFormatter->format('yyyy-MM-dd', strtotime($model->start_date));	
		$gameMonth = Yii::app()->dateFormatter->format('LLLL', strtotime($model->start_date));
			
		// ****** Begin display ****
		$fieldsDisplayed = FALSE;	
		
		//Get the Days
		$sql = 'select date_format(start_date_time, "%Y-%m") as yearmonth, date_format(start_date_time, "%b %d") as gameday, ';
		$sql = $sql . 'date_format(start_date_time, "%b%d") as idday, ' ;
		$sql = $sql . 'date_format(start_date_time, "%e") as detailday, ' ;
		$sql = $sql . 'left(date_format(start_date_time, "%W"),3) as dayname, ';
		$sql = $sql . 'count(*) as gamecount ';
		$sql = $sql . 'from vw_view_schedule ';
		$sql = $sql . 'where field is not null ';
		//$sql = $sql . 'and event_type like "%Game%" ';
		//$sql = $sql . 'and event_type_abbr like "%' . $gameSize . '%" ';
		$sql = $sql . 'and monthname(start_date_time) like "' . $gameMonth . '" ';
		$sql = $sql . 'and date_format(start_date_time,"%Y-%m-%d") = "' . $gameDate . '"' . ' ';
		$sql = $sql . 'group by gameday order by start_date_time';
		$connection=Yii::app()->db;
		$command=$connection->createCommand($sql);
		$days=$command->queryAll();
	
		//Set block to hold individual days
		echo '<div id="' . $gameMonth . 'row" class="monthbox">';
		//echo $sql;
		$currentMonth = $gameMonth;
	
		// Main Detail Display Loop
		foreach($days as $day) {
			
			$fieldsDisplayed = TRUE;
			
			echo '<div id="' .  $day['idday'] . '" class="clickday">' . $day['gameday'] . ' (' . $day['dayname'] . ') - ' .  $day['gamecount'] . ' games</div>';
			
			//Get the Detail
			$sql = 'select concat(left(location,3), " " , vw_view_schedule.field) as locabbr, vw_view_schedule.event, event_type, start_date_time, ';
			$sql = $sql . 'date_format(start_date_time, "%M %e, %Y") as eventdate, ';
			$sql = $sql . 'date_format(start_date_time, "%l:%i %p") as eventtime, ';
			$sql = $sql . 'date_format(start_date_time, "%k%i") as lefttime, ';
			$sql = $sql . 'date_format(start_date_time, "%i") as leftmin, ';
			$sql = $sql . 'event_type_color, color, ';
			$sql = $sql . 'vw_view_schedule.time_blocks,vw_view_schedule.game_size,location, vw_view_schedule.field, home_age, home_team, away_team, last_name ';
			$sql = $sql . 'from vw_view_schedule ';
			$sql = $sql . 'inner join tbl_event on tbl_event.id = vw_view_schedule.event_id ';
			$sql = $sql . 'inner join tbl_field on tbl_field.id = tbl_event.field_id ';
			$sql = $sql . 'where monthname(start_date_time) like "' . $gameMonth . '" ';
			$sql = $sql . ' and dayofmonth(start_date_time) =' . $day['detailday'] . ' ';
			$sql = $sql . ' and ' . $gameStatus . ' like "Game" ';
			$sql = $sql . ' and start_date_time >= utc_date' . ' ';
			$sql = $sql . ' and vw_view_schedule.game_size like "' . $gameSize . '%" ';
			$sql = $sql . ' union ';
			$sql = $sql . ' select concat(left(location,3), " " , field) as locabbr , ';
			$sql = $sql . '"" as event, "" as event_type, "" as start_date_time, "" as  eventdate, "" as  eventtime, "" as  lefttime, ';
			$sql = $sql . '"" as  leftmin, "" as event_type_color, "" as color, "" as time_blocks,"" as location, '; 
			$sql = $sql . '"" as game_size,"" as field, "" as home_age, "" as home_team, "" as away_team, "" as last_name ';
			$sql = $sql . 'from tbl_field ';
			$sql = $sql . 'inner join tbl_location on tbl_location.id = tbl_field.location_id ';
			$sql = $sql . 'where game_size like "' . $gameSize . '%" ';
			$sql = $sql . ' and ' . $gameStatus . ' like "Game" ';
			$sql = $sql . 'and tbl_field.id not in ';
			$sql = $sql . '( ';
			$sql = $sql . 'select tbl_event.field_id ';
			$sql = $sql . 'from vw_view_schedule ';
			$sql = $sql . 'inner join tbl_event on tbl_event.id = vw_view_schedule.event_id ';
			$sql = $sql . 'inner join tbl_field on tbl_field.id = tbl_event.field_id ';
			$sql = $sql . 'where monthname(start_date_time) like "' . $gameMonth . '" ';
			$sql = $sql . ' and dayofmonth(start_date_time) =' . $day['detailday'] . ' ';
			$sql = $sql . ' and ' . $gameStatus . ' like "Game" ';
			$sql = $sql . ' and start_date_time >= utc_date' . ' ';
			$sql = $sql . ' and vw_view_schedule.game_size like "' . $gameSize . '%") ';
			$sql = $sql . 'order by locabbr, location, field, start_date_time';
			$connection=Yii::app()->db;
			$command=$connection->createCommand($sql);
			$details=$command->queryAll();
			
			//echo $sql;
			
			$fieldrow = 1;
			//Set block to hold individual detail
			echo '<div id="' . $day['idday'] . 'day" class="daybox">';
			echo '<img src="./images/TimeChart.png" style="margin-left:68px;">';
			
			echo '<div style="clear:both;"></div>';
			
			$fieldrow = 1;
			$field = '';
			echo '<div>';
			foreach($details as $detail) {
				if ($field <> $detail['locabbr']) {
					echo '</div>';
					echo '<div style="clear:both;"></div>';
					$fieldrow = $fieldrow + 1;
					$field = $detail['locabbr'];
					if ($fieldrow % 2 == 0) {
						echo '<div class="evenrow">' . '<div style="width:68;position:relative;top:39px;left:10px;float:left;">' . $detail['locabbr'] . '</div>';
					}
					else {
						echo '<div class="oddrow">' .  '<div style="width:68;position:relative;top:39px;left:10px;float:left;">' . $detail['locabbr'] . '</div>';
					}
				}
				
				if ($detail['color'] <> '') {
					$displaycolor = $detail['color'];
				}
				else {
					$displaycolor = $detail['event_type_color'];
				}
				
				echo '<div class="displaybox" style="background-color:#' . $displaycolor . ';width:' . $detail['time_blocks']*15 . 'px;left:' . (((intval($detail['lefttime'])*0.60)-352)+($detail['leftmin']/15)*6) . 'px;">';
				echo $detail['home_age'] . ' ' . str_replace("Soccer","",$detail['event_type']) . '<br>';
				echo $detail['last_name'] . '<br>';
				echo $detail['home_team'] . '<br>';
				echo $detail['away_team'] . '<br>';
				echo $detail['eventtime'] . '<br>';
				echo '</div>';
			}
			echo '</div>';
			echo '</div>';
			
		}
		
		// Display something if nothing scheduled on day
		if (!$fieldsDisplayed)
		{
				$fieldsDisplayed = TRUE;
			
			echo '<div id="' .  $gameMonth . '" class="clickday">' . substr($gameMonth,0,3) . Yii::app()->dateFormatter->format(' dd', strtotime($model->start_date)) . ' (' . $gameDay . ') - 0 games</div>';
			
			//Get the Detail
			$sql =  ' select concat(left(location,3), " " , field) as locabbr , ';
			$sql = $sql . '"" as event, "" as event_type, "" as start_date_time, "" as  eventdate, "" as  eventtime, "" as  lefttime, ';
			$sql = $sql . '"" as  leftmin, "" as event_type_color, "" as color, "" as time_blocks,"" as location, '; 
			$sql = $sql . '"" as game_size,"" as field, "" as home_age, "" as home_team, "" as away_team, "" as last_name ';
			$sql = $sql . 'from tbl_field ';
			$sql = $sql . 'inner join tbl_location on tbl_location.id = tbl_field.location_id ';
			$sql = $sql . 'where game_size like "' . $gameSize . '%" ';
			$sql = $sql . ' and ' . $gameStatus . ' like "Game" ';
			$sql = $sql . 'order by locabbr, location, field, start_date_time';
			$connection=Yii::app()->db;
			$command=$connection->createCommand($sql);
			$details=$command->queryAll();
			
			//echo $sql;
			
			$fieldrow = 1;
			//Set block to hold individual detail
			echo '<div id="' . $gameMonth . 'day" class="daybox">';
			echo '<img src="./images/TimeChart.png" style="margin-left:68px;">';
			
			echo '<div style="clear:both;"></div>';
			
			$fieldrow = 1;
			$field = '';
			echo '<div>';
			foreach($details as $detail) {
				if ($field <> $detail['locabbr']) {
					echo '</div>';
					echo '<div style="clear:both;"></div>';
					$fieldrow = $fieldrow + 1;
					$field = $detail['locabbr'];
					if ($fieldrow % 2 == 0) {
						echo '<div class="evenrow">' . '<div style="width:68;position:relative;top:39px;left:10px;float:left;">' . $detail['locabbr'] . '</div>';
					}
					else {
						echo '<div class="oddrow">' .  '<div style="width:68;position:relative;top:39px;left:10px;float:left;">' . $detail['locabbr'] . '</div>';
					}
				}
				
				if ($detail['color'] <> '') {
					$displaycolor = $detail['color'];
				}
				else {
					$displaycolor = $detail['event_type_color'];
				}
				
				echo '<div class="displaybox" style="background-color:#' . $displaycolor . ';width:' . $detail['time_blocks']*15 . 'px;left:' . (((intval($detail['lefttime'])*0.60)-352)+($detail['leftmin']/15)*6) . 'px;">';
				echo $detail['home_age'] . ' ' . str_replace("Soccer","",$detail['event_type']) . '<br>';
				echo $detail['last_name'] . '<br>';
				echo $detail['home_team'] . '<br>';
				echo $detail['away_team'] . '<br>';
				echo $detail['eventtime'] . '<br>';
				echo '</div>';
			}
			echo '</div>';
			echo '</div>';		
			
		}
	
	
		// Close individual days block
		echo '</div>';
			
			
		//***** End display		
			
			
		//echo '<img src="./images/TimeChart.png" style="margin-left:68px;">';
		//$gameDate = Yii::app()->dateFormatter->format('yyyy-MM-dd', strtotime($model->start_date));
		//echo 'Game Date ' . $gameDate;
		}
	}
?>