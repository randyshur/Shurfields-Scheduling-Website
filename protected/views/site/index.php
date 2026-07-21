<?php
/* @var $this SiteController */

$this->pageTitle=Yii::app()->name;
?>

<h1>Welcome to <i><?php echo CHtml::encode(Yii::app()->name); ?></i></h1>
<?php if(!Yii::app()->user->isGuest):?>
<p>
   You last logged in on <?php echo Yii::app()->user->lastLogin; ?>.  
</p>
<?php endif;?>

 <script type='text/javascript' src='http://code.jquery.com/jquery-1.8.3.js'></script>
  
  <style type='text/css'>
    body {
    font: 12px/16px sans-serif;
    margin: 10px;
    padding: 0;
}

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
<script type='text/javascript'>//<![CDATA[ 
$(function(){
// Hide all the elements in the DOM that have a class of "box"
$('.monthbox').hide();
$('.daybox').hide();
$('.clickmonth').click(function (evt) {
	$myid = '#' + evt.target.id + 'row';
	//alert($myid);
      $($myid).slideToggle("fast");
    });
$('.clickday').click(function (evt) {
	$myid = '#' + evt.target.id + 'day';
	//alert($myid);
      $($myid).slideToggle("fast");
    });
});



//]]>  

</script>


<?php
//Get the Months
$sql = 'select monthname(start_date_time) as gamemonth, ';
$sql = $sql . 'count(*) as gamecount ';
$sql = $sql . 'from vw_view_schedule ';
$sql = $sql . 'where event_type like "%game%" ';
$sql = $sql . ' and start_date_time >= utc_date' . ' ';
$sql = $sql . 'group by gamemonth ';
$sql = $sql . 'order by start_date_time';
$connection=Yii::app()->db;
$command=$connection->createCommand($sql);
$months=$command->queryAll();

$currentMonth = "FirstMonth";

foreach($months as $month) {
	
    echo '<div id="' . $month['gamemonth'] . '" class="clickmonth">' . $month['gamemonth'] . ' - ' .  $month['gamecount'] . ' games</div>';
	
	//Get the Days
	$sql = 'select date_format(start_date_time, "%Y-%m") as yearmonth, date_format(start_date_time, "%b %d") as gameday, ';
	$sql = $sql . 'date_format(start_date_time, "%b%d") as idday, ' ;
	$sql = $sql . 'date_format(start_date_time, "%e") as detailday, ' ;
	$sql = $sql . 'left(date_format(start_date_time, "%W"),3) as dayname, ';
	$sql = $sql . 'count(*) as gamecount ';
	$sql = $sql . 'from vw_view_schedule ';
	$sql = $sql . 'where event_type like "%game%" ';
	$sql = $sql . ' and field is not null ';
	$sql = $sql . 'and monthname(start_date_time) like "' . $month['gamemonth'] . '" ';
	$sql = $sql . ' and start_date_time >= utc_date' . ' ';
	$sql = $sql . 'group by gameday order by start_date_time';
	$connection=Yii::app()->db;
	$command=$connection->createCommand($sql);
	$days=$command->queryAll();
	
	//Set block to hold individual days
	echo '<div id="' . $month['gamemonth'] . 'row" class="monthbox">';
	
	//Logic to add blank days at beginning of month
	$detailDay = $days[0]['detailday'];

    $loopDay = 1;
    $divId = $month['gamemonth'] . $loopDay;
	if ((strcmp($currentMonth,$month['gamemonth'])<>0) && ($detailDay>1))
	{
		$loopDay = 1;
		$divId = $month['gamemonth'] . $loopDay;
	
		while ($loopDay < $detailDay)
		{
			$weekDay = Yii::app()->dateFormatter->format("dd (EEE)",$days[0]['yearmonth'] . '-' . $loopDay);
			//$weekDay = $days[0]['yearmonth'] . '-' . $loopDay;
			echo '<div id="' .  $divId . '" class="clickday">' . substr($month['gamemonth'],0,3) . ' '  . $weekDay . ' - No Games Scheduled</div>';
			$loopDay++;
		}
	}
	
	$currentMonth = $month['gamemonth'];
	
	// Main Detail Display Loop
	foreach($days as $day) {
		
		// Logic to add blank days between days
		while ($loopDay < $day['detailday'])
		{
			$weekDay = Yii::app()->dateFormatter->format("dd (EEE)",$days[0]['yearmonth'] . '-' . $loopDay);
			//$weekDay = $days[0]['yearmonth'] . '-' . $loopDay;
			echo '<div id="' .  $divId . '" class="clickday">' . substr($month['gamemonth'],0,3) . ' '  . $weekDay . ' - No Games Scheduled</div>';
			$loopDay++;
		}
		$loopDay++;
		
		echo '<div id="' .  $day['idday'] . '" class="clickday">' . $day['gameday'] . ' (' . $day['dayname'] . ') - ' .  $day['gamecount'] . ' games</div>';
		
		//Get the Detail
		$sql = 'select concat(left(location,3), " " , field) as locabbr, event, event_type,  ';
		$sql = $sql . 'date_format(start_date_time, "%M %e, %Y") as eventdate, ';
		$sql = $sql . 'date_format(start_date_time, "%l:%i %p") as eventtime, ';
		$sql = $sql . 'date_format(start_date_time, "%k%i") as lefttime, ';
		$sql = $sql . 'date_format(start_date_time, "%i") as leftmin, ';
		$sql = $sql . 'event_type_color, color, ';
		$sql = $sql . 'time_blocks,location, field,home_age, home_team, away_team,last_name ';
		$sql = $sql . 'from vw_view_schedule ';
		$sql = $sql . 'where monthname(start_date_time) like "' . $month['gamemonth'] . '" ';
		$sql = $sql . ' and dayofmonth(start_date_time) =' . $day['detailday'] . ' ';
		$sql = $sql . ' and start_date_time >= utc_date' . ' ';
		$sql = $sql . 'order by location, field, start_date_time';
		$connection=Yii::app()->db;
		$command=$connection->createCommand($sql);
		$details=$command->queryAll();
		
		$fieldrow = 1;
		//Set block to hold individual detail
		echo '<div id="' . $day['idday'] . 'day" class="daybox">';
		echo '<img src="./images/TimeChart.png" style="margin-left:68px;">';
		
		//xxxecho '<div style="margin-left:0px;width:908px;height:100px;border-style:solid;border-width:1;background-color:rgb(215,255,213);float:left">';
		//xxxecho '<div style="margin-left:0px;width:68px;height:100px;border-style:solid;border-width:1;background-color:#ccf;float:left;">IND 1</div>';
		//xxxecho '<div style="margin-left:120px;width:68px;height:100px;border-style:solid;border-width:1;background-color:#ccf;float:left;">zzzzz</div>';
		//xxxecho '<div style="margin-left:428px;width:100px;height:100px;border-style:solid;border-width:1;background-color:#ccf;float:left;position:absolute">11 v 11 Soccer Game<br>reqby<br>home<br>away</div>';
		//xxxecho '</div>';
		//echo '<div style="margin-left:428px;width:100px;height:auto;border-style:solid;border-width:1;background-color:#ccf">11 v 11 Soccer Game<br>reqby<br>home<br>away</div><hr>';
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
		// Redisplay as a table temporarily
		echo '<table>';
		foreach($details as $detail) {
			echo '<tr><td>' . $detail['locabbr'] . '</td><td>' . $detail['event_type'] . '</td><td>' . $detail['home_age'] . '</td><td>' . $detail['event'] . '</td><td>';
			echo $detail['eventdate'] . '</td><td>' . $detail['eventtime'] . '</td><td>' . $detail['location'] . ' ' . $detail['field'] . '</td><td>';
			echo $detail['last_name'] . '</td><td>' . $detail['home_team'] . '</td><td>' . $detail['away_team'] . '</td></tr>';
		}
		echo '</table>';
		// Close individual detail block
		echo '</div>';
		
	}
	
	//Logic to add blank days at end of month
	$detailDay = $day['detailday'];
	$detailTime = strtotime($day['yearmonth'] . '-01');
	$lastDay = date("t",$detailTime);
	
	$loopDay = $detailDay + 1;
	$divId = $month['gamemonth'] . $loopDay;

	while ($loopDay <= $lastDay)
	{
		$weekDay = Yii::app()->dateFormatter->format("dd (EEE)",$days[0]['yearmonth'] . '-' . $loopDay);
		//$weekDay = $days[0]['yearmonth'] . '-' . $loopDay;
		echo '<div id="' .  $divId . '" class="clickday">' . substr($month['gamemonth'],0,3) . ' '  . $weekDay . ' - No Games Scheduled</div>';
		$loopDay++;
	}
	
	// Close individual days block
	echo '</div>';
}