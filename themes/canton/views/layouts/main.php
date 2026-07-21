<?php /* @var $this Controller */ ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="language" content="en" />

	<!-- blueprint CSS framework -->
	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->theme->baseUrl; ?>/css/screen.css" media="screen, projection" />
	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->theme->baseUrl; ?>/css/print.css" media="print" />
	<!--[if lt IE 8]>
	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->theme->baseUrl; ?>/css/ie.css" media="screen, projection" />
	<![endif]-->

	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->theme->baseUrl; ?>/css/main.css" />
	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->theme->baseUrl; ?>/css/form.css" />

	<title><?php echo CHtml::encode($this->pageTitle); ?></title>
</head>

<body>

<div class="container" id="page">

	<div id="header">
		<div id="logo"><img src="<?php echo Yii::app()->theme->baseUrl; ?>/images/HeaderBG.png" width="950" height="75" alt=""/></div>
	</div><!-- header -->

	<div id="superfishmenu">
		<?php $this->widget('application.extensions.superfish.RSuperfish',array(
			'items'=>array(
				array('label'=>'Home', 'url'=>array('/site/index')),
                //array('label'=>'Home', 'url'=>array('/test/test')),
				array('label'=>'Request', 'url'=>array('/event/request')),
				
				array('label'=>'Events', 'url'=>array('/event/admin'), 'visible'=>!Yii::app()->user->isGuest),
				array('label'=>'Schedule', 'url'=>array('/viewSchedule/admin')),
				
				array('label'=>'Upload/Download', 'url' => '#', 'items'=>array(
					array('label'=>'Download_Schedule', 'url'=>array('/viewSchedule/Excel'), 'visible'=>!Yii::app()->user->isGuest),
					array('label'=>'Upload Coaches', 'url'=>'#', 'visible'=>!Yii::app()->user->isGuest),
					array('label'=>'Upload Teams', 'url'=>'#', 'visible'=>!Yii::app()->user->isGuest),
					
					), 'visible'=>!Yii::app()->user->isGuest),
				
				array('label'=>'SetUp', 'url' => '#', 'items'=>array(
					array('label'=>'People', 'url'=>array('/user/admin'), 'visible'=>!Yii::app()->user->isGuest),
					array('label'=>'Teams', 'url'=>array('/team/admin'), 'visible'=>!Yii::app()->user->isGuest),
					array('label'=>'Locations', 'url'=>array('/location/index'), 'visible'=>!Yii::app()->user->isGuest),
					array('label'=>'Fields', 'url'=>array('/field/admin'), 'visible'=>!Yii::app()->user->isGuest),
					
					array('label'=>'Clubs', 'url'=>array('/club/index'), 'visible'=>!Yii::app()->user->isGuest),
					array('label'=>'Leagues', 'url'=>array('/league/admin'), 'visible'=>!Yii::app()->user->isGuest),
					array('label'=>'Event Types', 'url'=>array('/eventType/admin'), 'visible'=>!Yii::app()->user->isGuest),
					), 'visible'=>!Yii::app()->user->isGuest),
					
				array('label'=>'Support', 'url' => '#', 'items'=>array(
					array('label'=>'Documentation', 'url'=>'#', 'visible'=>!Yii::app()->user->isGuest),
					array('label'=>'Issue Tracking', 'url'=>'#', 'visible'=>!Yii::app()->user->isGuest),
					), 'visible'=>!Yii::app()->user->isGuest),
				
				array('label'=>'About', 'url'=>array('/site/page', 'view'=>'about'), 'visible'=>Yii::app()->user->isGuest),
				array('label'=>'Contact', 'url'=>array('/site/contact'), 'visible'=>Yii::app()->user->isGuest),
				array('label'=>'Login', 'url'=>array('/site/login'), 'visible'=>Yii::app()->user->isGuest),
				array('label'=>'Logout ('.Yii::app()->user->name.')', 'url'=>array('/site/logout'), 'visible'=>!Yii::app()->user->isGuest)
			),
		)); ?>
        
	</div><!-- mainmenu -->
    <div id="superfishmenu">
    <br /><br />
    </div>
    
    <div class="clear"></div>
	<?php if(isset($this->breadcrumbs)):?>
		<?php $this->widget('zii.widgets.CBreadcrumbs', array(
			'links'=>$this->breadcrumbs,
		)); ?><!-- breadcrumbs -->
	<?php endif?>

	<?php echo $content; ?>

	<div class="clear"></div>

	<div id="footer">
		Copyright &copy; <?php echo date('Y'); ?> by Randy Shurzinske.<br/>
		All Rights Reserved.<br/>
		<?php echo Yii::powered(); ?>
	</div><!-- footer -->

</div><!-- page -->

</body>
</html>
