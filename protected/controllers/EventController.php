<?php

class EventController extends Controller
{
	/**
	 * @var string the default layout for the views. Defaults to '//layouts/column2', meaning
	 * using two-column layout. See 'protected/views/layouts/column2.php'.
	 */
	public $layout='//layouts/column2';
	
	/**
	 * @return array action filters
	 */
	public function actions()
	{
		return array(
			// captcha action renders the CAPTCHA image displayed on the contact page
			'captcha'=>array(
				'class'=>'CCaptchaAction',
				'backColor'=>0xFFFFFF,
			),
		);
	}
	
	public function filters()
	{
		return array(
			'accessControl', // perform access control for CRUD operations
			'postOnly + delete', // we only allow deletion via POST request
		);
	}

	/**
	 * Specifies the access control rules.
	 * This method is used by the 'accessControl' filter.
	 * @return array access control rules
	 */
	public function accessRules()
	{
		return array(
			array('allow',  // allow all users to perform 'index' and 'view' actions
				'actions'=>array('create','captcha','FilterFieldsByType','FilterFieldsByDay','FilterTeamsByCoach','FilterTeamsByLeague','DisplayFieldSchedule'),
				'users'=>array('*'),
			),
			array('allow',  // allow all users to perform 'index' and 'view' actions
				'actions'=>array('request','view'),
				'users'=>array('*'),
			),
			array('allow', // allow authenticated user to perform 'create' and 'update' actions
				'actions'=>array('create','update','index','view','admin'),
				'users'=>array('@'),
			),
			//array('allow', // allow admin user to perform 'admin' and 'delete' actions
			//	'actions'=>array('admin','delete'),
			//	'users'=>array('admin'),
			//),
			array('deny',  // deny all users
				'users'=>array('*'),
			),
		);
	}

	/**
	 * Displays a particular model.
	 * @param integer $id the ID of the model to be displayed
	 */
	public function actionView($id)
	{
        $model=new Event;
        $model=$this->loadModel($id);
		//$this->render('view',array(
		//	'model'=>$this->loadModel($id),
		//));

        if($model===null) {
            $this->render('error', 'Your event could not be found.');
            //throw new CHttpException(404,'The requested page does not exist.');
        } else {
            $this->render('view',array(
            	'model'=>$this->loadModel($id),
            ));
        }
	}

	/**
	 * Creates a new model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 */
	public function actionCreate()
	{
		$model=new Event;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['Event']))
		{
			$model->attributes=$_POST['Event'];
			if($model->save())
				$this->redirect(array('view','id'=>$model->id));
		}

		$this->render('create',array(
			'model'=>$model,
		));
	}
	
	/**
	 * Creates a new model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 */
	public function actionRequest()
	{
		$model=new Event;
		
		// Uncomment the following line if AJAX validation is needed
		//$this->performAjaxValidation($model);

		if(isset($_POST['Event']))
		{
			$model->attributes=$_POST['Event'];
			if($model->save())
				$this->redirect(array('view','id'=>$model->id));
		}

		$this->render('request',array(
			'model'=>$model,
		));
	}

	/**
	 * Updates a particular model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param integer $id the ID of the model to be updated
	 */
	public function actionUpdate($id)
	{
		$model=$this->loadModel($id);

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['Event']))
		{
			$model->attributes=$_POST['Event'];
			if($model->save())
				$this->redirect(array('view','id'=>$model->id));
		}

		$this->render('update',array(
			'model'=>$model,
		));
	}

	/**
	 * Deletes a particular model.
	 * If deletion is successful, the browser will be redirected to the 'admin' page.
	 * @param integer $id the ID of the model to be deleted
	 */
	public function actionDelete($id)
	{
		$this->loadModel($id)->delete();

		// if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
		if(!isset($_GET['ajax']))
			$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
	}

	/**
	 * Lists all models.
	 */
	public function actionIndex()
	{
		$dataProvider=new CActiveDataProvider('Event');
	
		$this->render('index',array(
			'dataProvider'=>$dataProvider,
		));
	}

	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		$model=new Event('search');
		$model->unsetAttributes();  // clear any default values
		if(isset($_GET['Event']))
			$model->attributes=$_GET['Event'];

		$this->render('admin',array(
			'model'=>$model,
		));
	}
	
	/**
	 * Used to reduce fields dropwdown selection based on event_type and possibly date
	 */	
	public function actionFilterFieldsByType()
	{
		
		//Need at least event type to do anything
		if(isset($_POST['Event']))
		{
		
			//Need to get fields size from event type first
			$model=new Event;
			$model->attributes=$_POST['Event'];
			
			if(is_numeric($model->event_type_id)) {
				$selectedEventType = EventType::model()->findByPk($model->event_type_id);
				$gameSize = strtok($selectedEventType->event_type, " ");

				$criteria = new CDbCriteria();
				$criteria->with = array('location');

				//if (strpos($selectedEventType, 'Other') == false) {
				$criteria->condition = 'game_size=:game_size';
				//}

				$criteria->order = 'game_size, location_id, field ASC';
				$criteria->params = array(':game_size'=>$gameSize);
		
				//Add day criteria if available
				if(!empty($model->start_date))
				{
					//bad in 5.2 production server $mydate = DateTime::createFromFormat('m/d/Y', $model->start_date);
					$date = Yii::app()->dateFormatter->format('EEE', $model->start_date);
					if($date)
					{
						$weekDay = strtolower($date) . '_status';
						$criteria->addSearchCondition($weekDay, "Game", true, 'AND', 'LIKE');
					}
				}
		
				$Fields = Field::model()->findAll($criteria);
				
				//echo CHtml::tag('option', array('value'=>''),CHtml::encode('--Select Field---'),true);
				$fieldList = CHtml::tag('option', array('value'=>''),CHtml::encode('--Select Field---'),true);
				
				foreach ($Fields as $c) {
					//echo CHtml::tag('option', array('value'=>$c->id),CHtml::encode($c->location->location . ' ' . $c->field . ' (' . $c->game_size . ')'),true);
				 	$fieldList .= CHtml::tag('option', array('value'=>$c->id),CHtml::encode($c->location->location . ' ' . $c->field . ' (' . $c->game_size . ')'),true);
                        
				}
				
				//Also set start times according to rules only if saturday or sunday
				//Display only if start date has been set	
				
				if (!empty($model->start_date)) {
					
					$timeList = CHtml::tag('option', array('value'=>''),CHtml::encode('--Select Start Time--'),true);
					
					if	(($date == "Sat") || ($date == "Sun")) {
					
						switch ($gameSize) {
						case '11v11' :
						for ($i = 0; $i <= 600; $i+=120) {
							$optionvalue = date('H:i:00', mktime(9, $i, 0, 0, 0, 0));
							$timevalue = date('h:i a', mktime(9, $i, 0, 0, 0, 0));
							$timeList .= CHtml::tag('option', array('value'=>$optionvalue),CHtml::encode($timevalue),true);
						}
						break;
						
						case '9v9' :
						for ($i = 0; $i <= 690; $i+=90) {
							$optionvalue = date('H:i:00', mktime(8, $i, 0, 0, 0, 0));
							$timevalue = date('h:i a', mktime(8, $i, 0, 0, 0, 0));
							$timeList .= CHtml::tag('option', array('value'=>$optionvalue),CHtml::encode($timevalue),true);
						}
						break;
						
						case '7v7' :
						for ($i = 0; $i <= 675; $i+=75) {
							$optionvalue = date('H:i:00', mktime(8, $i, 0, 0, 0, 0));
							$timevalue = date('h:i a', mktime(8, $i, 0, 0, 0, 0));
							$timeList .= CHtml::tag('option', array('value'=>$optionvalue),CHtml::encode($timevalue),true);
						}
						break;
						
						case '5v5' :
						for ($i = 0; $i <= 660; $i+=60) {
							$optionvalue = date('H:i:00', mktime(8, $i, 0, 0, 0, 0));
							$timevalue = date('h:i a', mktime(8, $i, 0, 0, 0, 0));
							$timeList .= CHtml::tag('option', array('value'=>$optionvalue),CHtml::encode($timevalue),true);
						}
						break;
						
						case '4v4' :
						for ($i = 0; $i <= 660; $i+=60) {
							$optionvalue = date('H:i:00', mktime(8, $i, 0, 0, 0, 0));
							$timevalue = date('h:i a', mktime(8, $i, 0, 0, 0, 0));
							$timeList .= CHtml::tag('option', array('value'=>$optionvalue),CHtml::encode($timevalue),true);
						}
						break;
						
						case 'Other/Rental' :
						for ($i = 0; $i <= 840; $i+=15) {
							$optionvalue = date('H:i:00', mktime(7, $i, 0, 0, 0, 0));
							$timevalue = date('h:i a', mktime(7, $i, 0, 0, 0, 0));
							$timeList .= CHtml::tag('option', array('value'=>$optionvalue),CHtml::encode($timevalue),true);
						}
						break;
						} // end switch
					}

					else // not sat or sun
					{
						for ($i = 0; $i <= 840; $i+=15) {
							$optionvalue = date('H:i:00', mktime(7, $i, 0, 0, 0, 0));
							$timevalue = date('h:i a', mktime(7, $i, 0, 0, 0, 0));
							$timeList .= CHtml::tag('option', array('value'=>$optionvalue),CHtml::encode($timevalue),true);
						}
					}
				}
				
				else // do not have date
				{
					$timeList = CHtml::tag('option', array('value'=>''),CHtml::encode('--Select Type and Date First--'),true);
				}
				

			} // if have event_id
			else
				//echo ',--Select Type and Date First--,';
				$fieldList .= CHtml::tag('option', array('value'=>''),CHtml::encode('--Select Type and Date First--'),true);
		} // if have post
		
		echo CJSON::encode(array(
							'error'=>'false',
							'fields'=>$fieldList,
							'times'=>$timeList,
                        ));
                        
        Yii::app()->end();
	}
	
	/**
	 * Used to reduce fields dropwdown selection based on event_type and possibly date
	 */	
	public function actionFilterFieldsByDay()
	{
		//Need at least event type to do anything
		if(isset($_POST['Event']))
		{
		
			//Need to get fields size from event type first
			$model=new Event;
			$model->attributes=$_POST['Event'];
			
			if(is_numeric($model->event_type_id))
			{
				$selectedEventType=EventType::model()->findByPk($model->event_type_id);
				$gameSize = strtok($selectedEventType->event_type, " ");
		
				$criteria = new CDbCriteria();
				$criteria->with = array('location');
				$criteria->condition = 'game_size=:game_size';
				$criteria->params = array(':game_size'=>$gameSize);
		
				//Add day criteria if available
				if(!empty($model->start_date))
				{
					//bad in 5.2 production server $mydate = DateTime::createFromFormat('m/d/Y', $model->start_date);
					$date = Yii::app()->dateFormatter->format('EEE', $model->start_date);
					if($date)
					{
						$weekDay = strtolower($date) . '_status';
						$criteria->addSearchCondition($weekDay, "Game", true, 'AND', 'LIKE');
					}
				}
		
				$Fields = Field::model()->findAll($criteria);
			
				//echo ',--Select Field--' . $date . ',';
				echo ',--Select Field--,';
				
				foreach ($Fields as $c) {
					$id = $c->id;
					$option = $c->location->location . ' ' . $c->field . ' (' . $c->game_size . ')';
					echo $id . ',' . $option . ',';
				} 
				
			}	// if have event_type
			else
				echo ',--Select Type and Date First--,';
		} // if have post
	
	}
	
	/**
	 * Used to reduce team dropwdown selection based on coach
	 */	
	public function actionFilterTeamsByCoach()
	{
		//Need at least event type to do anything
		if(isset($_POST['Event']))
		{
		
			//Need to get fields size from event type first
			$model=new Event;
			$model->attributes=$_POST['Event'];
			
			if(is_numeric($model->requested_by_id))
			{
		
				$criteria = new CDbCriteria();
				$criteria->condition = 'coach_id=:coach_id';
				$criteria->params = array(':coach_id'=>$model->requested_by_id);
		
				$Teams = Team::model()->findAll($criteria);
				
				echo CHtml::tag('option', array('value'=>''),CHtml::encode('--Select Team---'),true);
				
				foreach ($Teams as $c) {
					echo CHtml::tag('option', array('value'=>$c->id),CHtml::encode($c->age . ' ' . $c->gender . ' ' . $c->team),true);
				}
	
			}	// if have event_type
	
		} // if have post
	
	}
	
	/**
	 * Used to reduce team dropwdown selection based on home team league
	 */	
	public function actionFilterTeamsByLeague()
	{
		//Need at least event type to do anything
		if(isset($_POST['Event']))
		{
		
			//Need to get fields size from event type first
			$model=new Event;
			$model->attributes=$_POST['Event'];
			
			if(is_numeric($model->home_team_id))
			{
				$team=new Team;
				$homeTeam=Team::model()->findByPk($model->home_team_id);
						
				$criteria = new CDbCriteria();
				$criteria->condition = 'league_id=:league_id and age=:age and gender=:gender';
				$criteria->params = array(':league_id'=>$homeTeam->league_id,':age'=>$homeTeam->age,':gender'=>$homeTeam->gender);
		
				$Teams = Team::model()->findAll($criteria);
				
				echo CHtml::tag('option', array('value'=>''),CHtml::encode('--Select Team---'),true);
				
				foreach ($Teams as $c) {
					echo CHtml::tag('option', array('value'=>$c->id),CHtml::encode($c->age . ' ' . $c->gender . ' ' . $c->team),true);
				}
	
			}	// if have event_type
	
		} // if have post
	
	}
	
	/**
	 * Displays field schedule if we have date and field type
	 */	
	public function actionDisplayFieldSchedule()
	{
		$model=new Event;
		$model->attributes=$_POST['Event'];
		$this->renderPartial('_ajaxFieldDisplay',array('model'=>$model));
	}
	

	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer the ID of the model to be loaded
	 */
	public function loadModel($id)
	{
		$model=Event::model()->findByPk($id);
		//if($model===null) {
        //    $this->render('error', 'Your event could not be found.');
            //throw new CHttpException(404,'The requested page does not exist.');
        //} else {
            return $model;
        //}

	}

	/**
	 * Performs the AJAX validation.
	 * @param CModel the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='event-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
	
	
}
