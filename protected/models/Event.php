<?php

/**
 * This is the model class for table "tbl_event".
 *
 * The followings are the available columns in table 'tbl_event':
 * @property integer $id
 * @property string $event
 * @property integer $event_type_id
 * @property string $status
 * @property integer $requested_by_id
 * @property string $start_date
 * @property string $end_date
 * @property string $start_time
 * @property integer $time_blocks
 * @property integer $field_id
 * @property integer $home_team_id
 * @property integer $away_team_id
 * @property string $away_team_text
 * @property string $email
 * @property integer $need_refs
 * @property integer $mon
 * @property integer $tue
 * @property integer $wed
 * @property integer $thu
 * @property integer $fri
 * @property integer $sat
 * @property integer $sun
 * @property string $create_time
 * @property integer $create_user_id
 * @property string $update_time
 * @property integer $update_user_id
 * @property string $comments
 * @property integer $game_number
 *
 * The followings are the available model relations:
 * @property Field $field
 * @property EventType $eventType
 * @property User $requestedBy
 * @property User $createUser
 * @property User $updateUser
 * @property Schedule[] $schedules
 */
class Event extends FieldSchedulerActiveRecord
{
	
	const STATUS_PENDING='Pending';
	const STATUS_SCHEDULED='Scheduled';
	const STATUS_CANCELLED='Cancelled';
	
	public $verifyCode;
    public $oldEvent;
	
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return Event the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}

	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'tbl_event';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('event_type_id, status,start_date, start_time, field_id,time_blocks', 'required'),
			array('event_type_id, requested_by_id, time_blocks, field_id, home_team_id, away_team_id, need_refs, mon, tue, wed, thu, fri, sat, sun, create_user_id, update_user_id,game_number', 'numerical', 'integerOnly'=>true),
			array('event,away_team_text', 'length', 'max'=>50),
			array('email', 'length', 'max'=>80),
			array('email', 'email'),
			array('field_id', 'conflictCheck'),
			array('start_time', 'type', 'type'=>'time', 'timeFormat'=>'hh:mm','message' => '{attribute} must be in 24 hour format hh:mm' ),
			array('start_date,end_date', 'type', 'type'=>'date', 'dateFormat' => 'yyyy-mm-dd', 'message' => '{attribute} must be in format yyyy-mm-dd' ),
			array('need_refs, mon,tue,wed,thu,fri,sat,sun', 'default', 'value' => '0'),
			array('start_date, end_date, start_time, create_time, update_time,comments', 'safe'),
			array('requested_by_id',(Yii::app()->user->isGuest)?'required': 'safe'),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, event, event_type_id, status, requested_by_id, start_date, end_date, start_time, time_blocks, field_id, home_team_id, away_team_id, need_refs, mon, tue, wed, thu, fri, sat, sun, create_time, create_user_id, update_time, update_user_id, comments, game_number', 'safe', 'on'=>'search'),
			// verifyCode needs to be entered correctly
			array('verifyCode', 'captcha', 'allowEmpty'=>!(Yii::app()->user->isGuest)),
		);
	}

	/**
	 * @return array relational rules.
	 */
	public function relations()
	{
		// NOTE: you may need to adjust the relation name and the related
		// class name for the relations automatically generated below.
		return array(
			'field' => array(self::BELONGS_TO, 'Field', 'field_id'),
			'eventType' => array(self::BELONGS_TO, 'EventType', 'event_type_id'),
			'requestedBy' => array(self::BELONGS_TO, 'User', 'requested_by_id'),
			'homeTeam' => array(self::BELONGS_TO, 'Team', 'home_team_id'),
			'awayTeam' => array(self::BELONGS_TO, 'Team', 'away_team_id'),
			'createUser' => array(self::BELONGS_TO, 'User', 'create_user_id'),
			'updateUser' => array(self::BELONGS_TO, 'User', 'update_user_id'),
			'schedules' => array(self::HAS_MANY, 'Schedule', 'event_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'event' => 'Event',
			'event_type_id' => 'Event Type',
			'status' => 'Status',
			'requested_by_id' => 'Requested By',
			'start_date' => 'Start Date',
			'end_date' => 'End Date',
			'start_time' => 'Start Time',
			'time_blocks' => 'Time',
			'field_id' => 'Field',
			'home_team_id' => 'Home Team',
			'away_team_id' => 'Away Team',
			'away_team_text' => 'Away Team (Text)',
			'email' => 'Email',
			'need_refs' => 'Need Referees',
			'game_number' => 'League Game Number',
			'mon' => 'Mon',
			'tue' => 'Tue',
			'wed' => 'Wed',
			'thu' => 'Thu',
			'fri' => 'Fri',
			'sat' => 'Sat',
			'sun' => 'Sun',
			'comments' => 'Comments',
			'create_time' => 'Create Time',
			'create_user_id' => 'Create User',
			'update_time' => 'Update Time',
			'update_user_id' => 'Update User',
			'verifyCode'=>'Verification Code',
			
		);
	}

	/**
	 * Retrieves a list of models based on the current search/filter conditions.
	 * @return CActiveDataProvider the data provider that can return the models based on the search/filter conditions.
	 */
	public function search()
	{
		// Warning: Please modify the following code to remove attributes that
		// should not be searched.

		$criteria=new CDbCriteria;

		$criteria->compare('id',$this->id);
		$criteria->compare('event',$this->event,true);
		$criteria->compare('event_type_id',$this->event_type_id);
		$criteria->compare('status',$this->status,true);
		$criteria->compare('requested_by_id',$this->requested_by_id);
		$criteria->compare('start_date',$this->start_date,true);
		$criteria->compare('end_date',$this->end_date,true);
		$criteria->compare('start_time',$this->start_time,true);
		$criteria->compare('time_blocks',$this->time_blocks);
		$criteria->compare('field_id',$this->field_id);
		$criteria->compare('home_team_id',$this->home_team_id);
		$criteria->compare('away_team_id',$this->away_team_id);
		$criteria->compare('away_team_text',$this->away_team_text);
		$criteria->compare('email',$this->email);
		$criteria->compare('need_refs',$this->need_refs);
		$criteria->compare('mon',$this->mon);
		$criteria->compare('tue',$this->tue);
		$criteria->compare('wed',$this->wed);
		$criteria->compare('thu',$this->thu);
		$criteria->compare('fri',$this->fri);
		$criteria->compare('sat',$this->sat);
		$criteria->compare('sun',$this->sun);
		$criteria->compare('create_time',$this->create_time,true);
		$criteria->compare('create_user_id',$this->create_user_id);
		$criteria->compare('update_time',$this->update_time,true);
		$criteria->compare('update_user_id',$this->update_user_id);
		$criteria->compare('comments',$this->comments,true);
		$criteria->compare('game_number',$this->game_number,true);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
			'pagination' => array(
				'pageSize' => 20
				)
		));
	}
	
	  /**
	  * Retrieves a list of issue types
	  * @return array an array of available issue types.
	  */
		public function getStatusOptions()
		{
		  return array(
		  	self::STATUS_SCHEDULED=>'Scheduled',
			self::STATUS_PENDING=>'Pending',
			self::STATUS_CANCELLED=>'Cancelled',
		  );
		}
		
	 /**
	  * Builds array of possible start times
	  * @return array an array of available issue types.
	  */
		public function getStartTimes()
		{
		  $arrayStartTimes=array();
		  //$arr["x"] = 42;
		   for ($i = 0; $i <= 840; $i+=15) {
			    $optionvalue = date('H:i:00', mktime(7, $i, 0, 0, 0, 0));
    			$timevalue = date('h:i a', mktime(7, $i, 0, 0, 0, 0));
           		$arrayStartTimes[$optionvalue] = $timevalue;
			}
		  //$arrayStartTimes = array('7:00 am'=>'7:00 am', '8:00 am'=>'8:00 am');
		  return $arrayStartTimes;
		}
		
		/* Get event fields used because we may have restrictions based on event
		*/
		public function getEventFields()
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
					$criteria->order = 'game_size, location_id, field ASC';
					$criteria->params = array(':game_size'=>$gameSize);
			
					//Add day criteria if available
					$date = DateTime::createFromFormat('m/d/Y', $model->start_date);
					if($date)
					{
						$weekDay = strtolower($date->format('D')) . '_status';
						$criteria->addSearchCondition($weekDay, "Game", true, 'AND', 'LIKE');
					}
			
					$Fields = Field::model()->findAll($criteria);
				
					$list[0] = '--Select Field--';
					
					foreach ($Fields as $c) {
						$list[$c->id] = $c->location->location . ' ' . $c->field . ' (' . $c->game_size . ')';
					} 
				}	// if have event_type
				else
					$list[0] =  '--Select Type and Date First--';
			} // if have post
			else
				$list[0] =  '--Select Type and Date First--';

			return $list;
		
		}
	
		/* Checks for valid date or time
		*/	
		public function myCheckdate($attribute,$params)
		{
			if(!$this->hasErrors())
			{
				if(! strtotime($this->{$attribute}))
				{
					$this->addError($attribute,'The date or time is incorrect.');
				}
			}
		}
		
		/* Main conflict validation
		*/
		public function conflictCheck($attribute, $params)
		{
			//Set start time and end time
			$newStartTime = new DateTime($this->start_time);
			$newMinutes = $this->time_blocks * 15;
			$sttNewStartTime =  strtotime($newStartTime->format('Y-m-d H:i:s'));
			$sttNewEndTime =  strtotime($newStartTime->format('Y-m-d H:i:s') . ' + ' . $newMinutes . ' minutes');

			//Get all events for this date and compare times
			//Compare only with event first
			$criteria = new CDbCriteria();
			$criteria->select = array('start_time', 'time_blocks');
			//$criteria->with = array('schedules');
			$criteria->condition = 'date(start_date)=:start_date';
			$criteria->addCondition('field_id=:field_id');

			if (isset($this->id))
			{

					$criteria->params = array(':start_date'=>$this->start_date,':field_id'=>$this->field_id);
                    //$criteria->addNotInCondition('t.id', array($this->id,$this->id));
                    $criteria->addCondition('t.id!=' .$this->id);
			}
			else
			{
				$criteria->params = array(':start_date'=>$this->start_date,':field_id'=>$this->field_id);
			}
            $criteria->addNotInCondition('status',array("Cancelled"));

			$Events = Event::model()->findAll($criteria);
            //var_dump($Events);

			
			foreach ($Events as $c) 
			{
				$currentEventStartTime = new DateTime($c->start_time);
				$currentMinutes = $c->time_blocks * 15;
				
				$sttEventStartTime = strtotime($currentEventStartTime->format('Y-m-d H:i:s'));
				$sttEventEndTime = strtotime($currentEventStartTime->format('Y-m-d H:i:s') . ' + ' . $currentMinutes . ' minutes');
                //$this->addError($attribute,  $c->id);
				if (($sttNewStartTime >= $sttEventStartTime && $sttNewStartTime < $sttEventEndTime) || ($sttNewEndTime > $sttEventStartTime && $sttNewEndTime <= $sttEventEndTime))
				{
					/*
					$cst = $currentEventStartTime->format('Y-m-d H:i:s');
					$cet = date ('Y-m-d H:i:s', $sttEventEndTime);
					$nst = $newStartTime->format('Y-m-d H:i:s');
					$net = date ('Y-m-d H:i:s', $sttNewEndTime);
					$ck1 = ($sttNewStartTime >= $sttEventStartTime && $sttNewStartTime < $sttEventEndTime);
					$ck2 = ($sttNewEndTime > $sttEventStartTime && $sttNewEndTime <= $sttEventEndTime);
					
					$es = 'cst=' . $cst . ' cet=' . $cet . ' nst=' . $nst . ' net=' . $net . ' ck1=' . $ck1 . ' ck2=' . $ck2 . ' Conflict Event=' . $c->id;
					$this->addError($attribute,  $es);
					*/
					
					$es = 'Field is unavailable at this date and time.';
					$this->addError($attribute,  $es);
					break;
				} //comparison if
				
				//$cst = $currentEventStartTime->format('Y-m-d H:i:s');
				//$cet = date ('Y-m-d H:i:s', $sttEventEndTime);
				//$nst = $newStartTime->format('Y-m-d H:i:s');
				//$net = date ('Y-m-d H:i:s', $sttNewEndTime);
				
				//$es = 'cst=' . $cst . ' cet=' . $cet . ' nst=' . $nst . ' net=' . $net;
				//$this->addError($attribute,  $es);
				
			} //foreach
			
			//Get all events for this date and compare times
			//Compare again with schedule in case of multiday events
			$criteria = new CDbCriteria();
			$criteria->select = array('start_time', 'time_blocks');
			$criteria->with = array('schedules');
			$criteria->condition = 'date(start_date_time)=:start_date';
			$criteria->addCondition('field_id=:field_id');
			if (isset($this->id))
			{
					$criteria->addNotInCondition('t.id', array('t.id=:t.id'));
					$criteria->params = array(':start_date'=>$this->start_date,':field_id'=>$this->field_id,':ycp1'=>$this->id);
			}
			else
			{
				$criteria->params = array(':start_date'=>$this->start_date,':field_id'=>$this->field_id);
			}
	
			$Events = Event::model()->findAll($criteria);
			
			foreach ($Events as $c) 
			{
				$currentEventStartTime = new DateTime($c->start_time);
				$currentMinutes = $c->time_blocks * 15;
				
				$sttEventStartTime = strtotime($currentEventStartTime->format('Y-m-d H:i:s'));
				$sttEventEndTime = strtotime($currentEventStartTime->format('Y-m-d H:i:s') . ' + ' . $currentMinutes . ' minutes');
				
				if (($sttNewStartTime >= $sttEventStartTime && $sttNewStartTime < $sttEventEndTime) || ($sttNewEndTime > $sttEventStartTime && $sttNewEndTime <= $sttEventEndTime))
				{
					$es = 'Field is unavailable at this date and time.';
					$this->addError($attribute,  $es);
					break;
				} //comparison if
				
				//$cst = $currentEventStartTime->format('Y-m-d H:i:s');
				//$cet = date ('Y-m-d H:i:s', $sttEventEndTime);
				//$nst = $newStartTime->format('Y-m-d H:i:s');
				//$net = date ('Y-m-d H:i:s', $sttNewEndTime);
				//$es = $this->id;
				
				//$es = 'cst=' . $cst . ' cet=' . $cet . ' nst=' . $nst . ' net=' . $net;
				//$this->addError($attribute,  $es);
				
			} //foreach
				//			$es = $this->id ;
				
				//$es = 'cst=' . $cst . ' cet=' . $cet . ' nst=' . $nst . ' net=' . $net;
				//$this->addError($attribute,  $es);
		}
	
		/*BEFORe VALIDATE!!!!
		*/
	  protected function beforeValidate()
	  {
		  
		//var_dump(Yii::app()->user->isGuest);
		  
		//Fix format of start date
		if($this->start_date == '0000-00-00' || $this->start_date == '') {
			$this->start_date = NULL;
		}
		
		$this->start_date = Yii::app()->dateFormatter->format('yyyy-MM-dd', strtotime($this->start_date));
	
		  
		// Fix format of start time
		if($this->start_time != '')
		  $this->start_time = Yii::app()->dateFormatter->format('HH:mm', $this->start_time);
		  
		//Fix format of end date
		if($this->end_date == '0000-00-00' || $this->end_date == '') {
			$this->end_date = NULL;
			
		}
		else {
			$this->end_date = Yii::app()->dateFormatter->format('yyyy-MM-dd', strtotime($this->end_date));
		}
		
		//Default status to Pending
		// This is mainly necessary for request form
		// Note: Defualt set in request form
		//if(Yii::app()->user->isGuest) $this->status = 'Scheduled';
		
		//Default time blocks to what event type says
		// This is mainly necessary for request form
		if($this->time_blocks == '' && ($this->event_type_id !== '')) {
				$EventType = EventType::model()->findByPK($this->event_type_id);
				$this->time_blocks = $EventType->time_blocks;
		}
		
		//Default create user to requestor
		// This is mainly necessary for request form
		if(Yii::app()->user->isGuest) $this->create_user_id = $this->requested_by_id;
		
		//Default update user to requestor
		// This is mainly necessary for request form
		if(Yii::app()->user->isGuest) $this->update_user_id = $this->requested_by_id;
		
		//Default email address to requestor email address
		if (empty($this->email))
		{
			$user=User::model()->findByPk($this->requested_by_id);
			if(!($user===null))
				$this->email = $user->email;
		}
		
		
		return parent::beforeValidate();
	  }
	
	
	
	  protected function beforeSave()
	  {
          // Create copy of existing model in case we need to display original before update
          if (isset($this->id)) {
              $this->oldEvent = new ViewSchedule();
              $criteria = new CDbCriteria();
              $criteria->select = array('start_date_time', 'location', 'field');
              $criteria->condition = 'event_id=:event_id';
              $criteria->params = array(':event_id'=>$this->id);
              $oldView = ViewSchedule::model()->findAll($criteria);

              foreach ($oldView as $c)
              {
                  $this->oldEvent->start_date_time  = $c->start_date_time;
                  $this->oldEvent->location = $c->location;
                  $this->oldEvent->field  = $c->field;
                  break;
              }

              /*echo $this->oldEvent->start_date_time  . '<br>';
              echo $this->oldEvent->location  . '<br>';
              echo $this->oldEvent->field  . '<br>';
              die;
              */
          }

		if($this->end_date == '')
		  $this->end_date = NULL;
		return parent::beforeSave();
	  }	
	  
	/*
	* afterSave is the critical area to maintain the actual schedule
	* Schedule is need in addition to Event because of multiday events
	* otherwaise data is same in both tables which is why there is only minimal
	* data in Schedule.
	*/
  	protected function afterSave()
	{
		
		/* Maintain Scchedule based on Event Status
		* Pending - Event on Schedule to secure block may conflict
		* Scheduled - Event on Schedule conflict not allowed
		* Cancelled - Delete all on schedule
		*/	
		
		/* Send emails if necessary
		*/
		switch ($this->status) {
			case 'Pending' :
			$subject = 'Canton Field Request Submitted';
			$body = "A request has been submitted through the field schedule system.\r\n\r\n";
			$body = $body . "Event: " . $this->event . "\r\n\r\n";
			$body = $body . "Event Type: " . $this->eventType->event_type . "\r\n\r\n";
			$body = (!empty($this->field_id)) ? $body . "Field: " . $this->field->location->location . " " . $this->field->field. " (". $this->field->game_size . ")\r\n\r\n"  : $body . "Field: " . "\r\n\r\n";
			$body = $body . "Date: " . date('l M d, Y', strtotime($this->start_date)) . "\r\n\r\n";
			$body = $body . "Time: " . date('h:i a', strtotime($this->start_time)) . "\r\n\r\n";
			$body = (!empty($this->requested_by_id)) ? $body . "Requestor: " . $this->requestedBy->first_name . ' ' . $this->requestedBy->last_name . "\r\n\r\n" : $body . "Requestor: " . "\r\n\r\n";
			
			$body = (!empty($this->home_team_id)) ? $body . "Home Team: " . $this->homeTeam->team . "\r\n\r\n" : $body . "Home Team: " . "\r\n\r\n";
			$body = (!empty($this->away_team_id)) ? $body . "Away Team (Canton): " . $this->awayTeam->team . "\r\n\r\n" : $body . "Away Team (Canton): " . "\r\n\r\n";
			
			$body = $body . "Away Team (Text): " . $this->away_team_text . "\r\n\r\n";
			$body = $body . "Email: " . $this->email . "\r\n\r\n";
			
			if ($this->need_refs) {
				$body = $body . "Referees: Yes\r\n\r\n";
			} else {
				$body = $body . "Referees: No\r\n\r\n";
			}
			
			$body = $body . "League Game Number: " . $this->game_number . "\r\n\r\n";
			$body = $body . "Comments: " . $this->comments . "\r\n\r\n";
			$headers = "From: scheduler@shurfields.com" . "\r\n" .
"CC: ";
			//echo $subject;
			//echo $body;
			mail('scheduler@shurfields.com'. ',' . $this->email,$subject,$body,$headers);
			//die;
			/*
			$name='=?UTF-8?B?'.base64_encode($model->name).'?=';
				$subject='=?UTF-8?B?'.base64_encode($model->subject).'?=';
				$headers="From: $name <{$model->email}>\r\n".
					"Reply-To: {$model->email}\r\n".
					"MIME-Version: 1.0\r\n".
					"Content-type: text/plain; charset=UTF-8";

				mail(Yii::app()->params['adminEmail'],'Field Scheduling: ' . $subject,$model->body,$headers);
				*/
			break;
		case 'Scheduled' :
			$subject = 'Canton Field Request SCHEDULED';
			$body = "A request has been SCHEDULED through the field schedule system.\r\n\r\n";
			$body = $body . "Event: " . $this->event . "\r\n\r\n";
			$body = $body . "Event Type: " . $this->eventType->event_type . "\r\n\r\n";
			$body = (!empty($this->field_id)) ? $body . "Field: " . $this->field->location->location . " " . $this->field->field. " (". $this->field->game_size . ")\r\n\r\n"  : $body . "Field: " . "\r\n\r\n";
			$body = $body . "Date: " . date('l M d, Y', strtotime($this->start_date)) . "\r\n\r\n";
			$body = $body . "Time: " . date('h:i a', strtotime($this->start_time)) . "\r\n\r\n";
			$body = (!empty($this->requested_by_id)) ? $body . "Requestor: " . $this->requestedBy->first_name . ' ' . $this->requestedBy->last_name . "\r\n\r\n" : $body . "Requestor: " . "\r\n\r\n";
			
			$body = (!empty($this->home_team_id)) ? $body . "Home Team: " . $this->homeTeam->team . "\r\n\r\n" : $body . "Home Team: " . "\r\n\r\n";
			$body = (!empty($this->away_team_id)) ? $body . "Away Team (Canton): " . $this->awayTeam->team . "\r\n\r\n" : $body . "Away Team (Canton): " . "\r\n\r\n";
			
			$body = $body . "Away Team (Text): " . $this->away_team_text . "\r\n\r\n";
			$body = $body . "Email: " . $this->email . "\r\n\r\n";
			
			if ($this->need_refs) {
				$body = $body . "Referees: Yes\r\n\r\n";
			} else {
				$body = $body . "Referees: No\r\n\r\n";
			}
			
			$body = $body . "League Game Number: " . $this->game_number . "\r\n\r\n";
			$body = $body . "Comments: " . $this->comments . "\r\n\r\n";
			$headers = "From: scheduler@shurfields.com" . "\r\n" .
"CC: ";
			mail('scheduler@shurfields.com'. ',' . $this->email,$subject,$body,$headers);
			
			break;
			
		}
		
		/* Always do delete of schedule and rewrite new data
		*/
		$query = "delete from `tbl_schedule` where `event_id`= '$this->id'";
		$command = Yii::app()->db->createCommand($query);
		$command->execute();
		
		switch ($this->status) {
			case 'Cancelled' :
				// Nothing to do because we already deleted
				break;
			case 'Pending' :
			
				$Sched = new Schedule;
				$Sched->event_id = $this->id;
				$Sched->create_time = $this->create_time;
				$Sched->create_user_id = $this->create_user_id;
				$Sched->update_time = $this->update_time;
				$Sched->update_user_id = $this->update_user_id;
			
				// End Date Indicates Multi day
				if ($this->end_date != NULL) {
					$start = strtotime($this->start_date);
					$end = strtotime($this->end_date);
					
					//Date loop
					for ( $i = $start; $i <= $end; $i += 86400 ){
						
						// Set the data must do new instance for multiple saves
						$Sched = new Schedule;
						$Sched->event_id = $this->id;
						$Sched->create_time = $this->create_time;
						$Sched->create_user_id = $this->create_user_id;
						$Sched->update_time = $this->update_time;
						$Sched->update_user_id = $this->update_user_id;						
					 	$Sched->start_date_time = date('Y-m-d',$i) . " " . $this->start_time;
	
						//only do save if day of week matches entry form
						if ($this->mon && (date('D',$i) == 'Mon')) {
							$Sched->save();
						}
						if ($this->tue && (date('D',$i) == 'Tue')) {
							$Sched->save();
						}
						if ($this->wed && (date('D',$i) == 'Wed')) {
							$Sched->save();
						}
						if ($this->thu && (date('D',$i) == 'Thu')) {
							$Sched->save();
						}
						if ($this->fri && (date('D',$i) == 'Fri')) {
							$Sched->save();
						}
						if ($this->sat && (date('D',$i) == 'Sat')) {
							$Sched->save();
						}
						if ($this->sun && (date('D',$i) == 'Sun')) {
							$Sched->save();
						}					
					 
					}
				}
				else {
					$Sched->start_date_time = $this->start_date . " " . $this->start_time;
					$Sched->save();
				}
				break;
				
			case 'Scheduled' :
				$Sched = new Schedule;
				$Sched->event_id = $this->id;
				$Sched->create_time = $this->create_time;
				$Sched->create_user_id = $this->create_user_id;
				$Sched->update_time = $this->update_time;
				$Sched->update_user_id = $this->update_user_id;
			
				// End Date Indicates Multi day
				if ($this->end_date != NULL) {
					$start = strtotime($this->start_date);
					$end = strtotime($this->end_date);
					
					//Date loop
					for ( $i = $start; $i <= $end; $i += 86400 ){
						
						// Set the data must do new instance for multiple saves
						$Sched = new Schedule;
						$Sched->event_id = $this->id;
						$Sched->create_time = $this->create_time;
						$Sched->create_user_id = $this->create_user_id;
						$Sched->update_time = $this->update_time;
						$Sched->update_user_id = $this->update_user_id;						
					 	$Sched->start_date_time = date('Y-m-d',$i) . " " . $this->start_time;
	
						//only do save if day of week matches entry form
						if ($this->mon && (date('D',$i) == 'Mon')) {
							$Sched->save();
						}
						if ($this->tue && (date('D',$i) == 'Tue')) {
							$Sched->save();
						}
						if ($this->wed && (date('D',$i) == 'Wed')) {
							$Sched->save();
						}
						if ($this->thu && (date('D',$i) == 'Thu')) {
							$Sched->save();
						}
						if ($this->fri && (date('D',$i) == 'Fri')) {
							$Sched->save();
						}
						if ($this->sat && (date('D',$i) == 'Sat')) {
							$Sched->save();
						}
						if ($this->sun && (date('D',$i) == 'Sun')) {
							$Sched->save();
						}					
					 
					}
				}
				else {
					$Sched->start_date_time = $this->start_date . " " . $this->start_time;
					$Sched->save();
				}
				break;
		}

        /* Send Email to Referee Scheduler for Cancelled and Scheduled
           Need to get League and adjust message based on status
           As of 04/02/2014 Only need to notify for MSDSL, House and MSDSL
           Current Referee Schedule Jamie jekjek5905@att.net
        */

        // Need to check event title or home team to determine league
        // Coaches don't always put league in title
        // and home team not always specified
        $sendRefEmail = FALSE;

        if (stripos($this->event, 'MSDSL') !== false) $sendRefEmail = TRUE;
        if (stripos($this->event, 'WSSL') !== false) $sendRefEmail = TRUE;
        if (stripos($this->event, 'House') !== false) $sendRefEmail = TRUE;

        //echo 'Event=' . $this->event . '<br>';
        //echo 'stripos=' . stripos($this->event, 'WSSL') . '<br>';
        //echo 'RefMail=' . $sendRefEmail . '<br>';
        //die;

        if ($this->home_team_id) {
            $homeTeam = Team::model()->findByPk($this->home_team_id);

            //Get league using league_id from home team
            $league = League::model()->findByPk($homeTeam->league_id);

            //As of 04/02/2014 Only need to notify for MSDSL, House and MSDSL
            if (((trim($league->league_abbr) == 'MSDSL') || (trim($league->league_abbr) == 'WSSL')) || (trim($league->league_abbr) == 'House')) {
                $sendRefEmail = TRUE;
            }
        }

        $eventStatus = $this->status;
        //echo $eventStatus . '<br>';
        //if (isset($this->oldEvent->start_date_time)) {
            //echo date_format(date_create($this->oldEvent->start_date_time), 'm-d-Y g:i A')  . '<br>';
            //echo $this->oldEvent->location  . '<br>';
            //echo $this->oldEvent->field  . '<br>';
        //}
        //echo "Reschedule=" . isset($this->oldEvent->start_date_time) . '<br>';
        //echo 'RefMail=' . $sendRefEmail . '<br>';
        //die;


        if ($sendRefEmail) {

            //Only Send to Ref Scheduler if Scheduled or Cancelled and Process Differently
            if ($eventStatus == 'Scheduled') {
                // Just change scheduler message unless reschedule
                if (isset($this->oldEvent->start_date_time)) {
                    $subject = $league->league_abbr . ' ' . 'Canton Field Request CHANGED';
                    $body = "A request has been CHANGED through the field schedule system.\r\n\r\n";
                    $body = $body . "Event: " . $this->event . "\r\n\r\n";
                    $body = $body . "Event Type: " . $this->eventType->event_type . "\r\n\r\n";
                    $body = $body . "OLD Date: " . date_format(date_create($this->oldEvent->start_date_time), 'l M d, Y') . "\r\n\r\n";
                    $body = $body . "OLD Time: " . date_format(date_create($this->oldEvent->start_date_time), 'g:i a') . "\r\n\r\n";
                    $body = $body . "OLD Field: " . $this->oldEvent->location . " " . $this->oldEvent->field . "\r\n\r\n";
                    $body = (!empty($this->field_id)) ? $body . "NEW Field: " . $this->field->location->location . " " . $this->field->field. " (". $this->field->game_size . ")\r\n\r\n"  : $body . "Field: " . "\r\n\r\n";
                    $body = $body . "NEW Date: " . date('l M d, Y', strtotime($this->start_date)) . "\r\n\r\n";
                    $body = $body . "NEW Time: " . date('h:i a', strtotime($this->start_time)) . "\r\n\r\n";
                    $body = (!empty($this->requested_by_id)) ? $body . "Requestor: " . $this->requestedBy->first_name . ' ' . $this->requestedBy->last_name . "\r\n\r\n" : $body . "Requestor: " . "\r\n\r\n";

                    $body = (!empty($this->home_team_id)) ? $body . "Home Team: " . $this->homeTeam->team . "\r\n\r\n" : $body . "Home Team: " . "\r\n\r\n";
                    $body = (!empty($this->away_team_id)) ? $body . "Away Team (Canton): " . $this->awayTeam->team . "\r\n\r\n" : $body . "Away Team (Canton): " . "\r\n\r\n";

                    $body = $body . "Away Team (Text): " . $this->away_team_text . "\r\n\r\n";
                    $body = $body . "Email: " . $this->email . "\r\n\r\n";

                    if ($this->need_refs) {
                        $body = $body . "Referees: Yes\r\n\r\n";
                    } else {
                        $body = $body . "Referees: No\r\n\r\n";
                    }

                    $body = $body . "League Game Number: " . $this->game_number . "\r\n\r\n";
                    $body = $body . "Comments: " . $this->comments . "\r\n\r\n";

                    //echo $subject;
                    //echo $body;
                    //die;
                    mail('jek5905@att.net',$subject,$body,$headers);
                } else {
                    $subject = $league->league_abbr . ' ' . 'Canton Field Request SCHEDULED';
                    //echo $subject;
                    //die;
                    mail('jek5905@att.net',$subject,$body,$headers);
                }

            }

            if ($eventStatus == 'Cancelled') {
                // Need to update wording as well
                $subject = $league->league_abbr . ' ' . 'Canton Field Request CANCELLED';
                $body = "A request has been CANCELLED through the field schedule system.\r\n\r\n";
                $body = $body . "Event: " . $this->event . "\r\n\r\n";
                $body = $body . "Event Type: " . $this->eventType->event_type . "\r\n\r\n";
                $body = (!empty($this->field_id)) ? $body . "Field: " . $this->field->location->location . " " . $this->field->field. " (". $this->field->game_size . ")\r\n\r\n"  : $body . "Field: " . "\r\n\r\n";
                $body = $body . "Date: " . date('l M d, Y', strtotime($this->start_date)) . "\r\n\r\n";
                $body = $body . "Time: " . date('h:i a', strtotime($this->start_time)) . "\r\n\r\n";
                $body = (!empty($this->requested_by_id)) ? $body . "Requestor: " . $this->requestedBy->first_name . ' ' . $this->requestedBy->last_name . "\r\n\r\n" : $body . "Requestor: " . "\r\n\r\n";

                $body = (!empty($this->home_team_id)) ? $body . "Home Team: " . $this->homeTeam->team . "\r\n\r\n" : $body . "Home Team: " . "\r\n\r\n";
                $body = (!empty($this->away_team_id)) ? $body . "Away Team (Canton): " . $this->awayTeam->team . "\r\n\r\n" : $body . "Away Team (Canton): " . "\r\n\r\n";

                $body = $body . "Away Team (Text): " . $this->away_team_text . "\r\n\r\n";
                $body = $body . "Email: " . $this->email . "\r\n\r\n";

                if ($this->need_refs) {
                    $body = $body . "Referees: Yes\r\n\r\n";
                } else {
                    $body = $body . "Referees: No\r\n\r\n";
                }

                $body = $body . "League Game Number: " . $this->game_number . "\r\n\r\n";
                $body = $body . "Comments: " . $this->comments . "\r\n\r\n";

                //echo $subject;
                //die;
                mail('jek5905@att.net',$subject,$body,$headers);
            }
        }

		return parent::afterSave();
	}		  	
	
}