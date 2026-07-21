<?php

/**
 * This is the model class for table "tbl_team".
 *
 * The followings are the available columns in table 'tbl_team':
 * @property integer $id
 * @property string $team
 * @property string $age
 * @property string $gender
 * @property integer $coach_id
 * @property integer $manager_id
 * @property integer $league_id
 * @property string $game_size
 * @property string $create_time
 * @property integer $create_user_id
 * @property string $update_time
 * @property integer $update_user_id
 * @property integer $club_id
 *
 * The followings are the available model relations:
 * @property League $league
 * @property User $coach
 * @property User $manager
 * @property User $createUser
 * @property User $updateUser
 * @property Club $club
 */
class Team extends FieldSchedulerActiveRecord
{
	
	const GENDER_BOYS='Boys';
	const GENDER_GIRLS='Girls';
	
	const AGE_U05='U05';
	const AGE_U06='U06';
	const AGE_U07='U07';
	const AGE_U08='U08';
	const AGE_U09='U09';
	const AGE_U10='U10';
	const AGE_U11='U11';
	const AGE_U12='U12';
	const AGE_U13='U13';
	const AGE_U14='U14';
	const AGE_U15='U15';
	const AGE_U16='U16';
	const AGE_U17='U17';
	const AGE_U18='U18';
	const AGE_U19='U19';
	const AGE_HIGHSCHOOL='High School';
	const AGE_ADULT='ADULT';
		
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return Team the static model class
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
		return 'tbl_team';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('team, age, gender, club_id', 'required'),
			array('coach_id, manager_id, league_id, create_user_id, update_user_id, club_id', 'numerical', 'integerOnly'=>true),
			array('team', 'length', 'max'=>50),
			array('gender, game_size', 'length', 'max'=>10),
			array('age', 'length', 'max'=>15),
			array('create_time, update_time', 'safe'),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, team, age, gender, coach_id, manager_id, league_id, game_size, create_time, create_user_id, update_time, update_user_id, club_id', 'safe', 'on'=>'search'),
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
			'league' => array(self::BELONGS_TO, 'League', 'league_id'),
			'coach' => array(self::BELONGS_TO, 'User', 'coach_id'),
			'manager' => array(self::BELONGS_TO, 'User', 'manager_id'),
			'createUser' => array(self::BELONGS_TO, 'User', 'create_user_id'),
			'updateUser' => array(self::BELONGS_TO, 'User', 'update_user_id'),
			'club' => array(self::BELONGS_TO, 'Club', 'club_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'team' => 'Team',
			'age' => 'Age',
			'gender' => 'Gender',
			'coach_id' => 'Coach',
			'manager_id' => 'Manager',
			'league_id' => 'League',
			'game_size' => 'Game Size',
			'create_time' => 'Create Time',
			'create_user_id' => 'Create User',
			'update_time' => 'Update Time',
			'update_user_id' => 'Update User',
			'club_id' => 'Club',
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

		//$criteria->compare('id',$this->id);
		$criteria->compare('team',$this->team,true);
		$criteria->compare('age',$this->age,true);
		$criteria->compare('gender',$this->gender,true);
		//$criteria->compare('coach.last_name',$this->coach_id);
		//$criteria->compare('manager_id',$this->manager_id);
		$criteria->compare('league.league_abbr',$this->league_id,true);
		$criteria->compare('game_size',$this->game_size,true);
		$criteria->compare('create_time',$this->create_time,true);
		$criteria->compare('create_user_id',$this->create_user_id);
		$criteria->compare('update_time',$this->update_time,true);
		$criteria->compare('update_user_id',$this->update_user_id);
		$criteria->compare('club_id',$this->club_id);
		$criteria->with = ( array('league','coach') );

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
			'pagination' => array(
				'pageSize' => 100
				)
		));
	}
	
  /**
  * Retrieves a list of genders
  * @return array an array of available genders.
  */
	public function getGenderOptions()
	{
	  return array(
		self::GENDER_BOYS=>'Boys',
		self::GENDER_GIRLS=>'Girls',
	  );
	}
	
  /**
  * Retrieves a list of ages
  * @return array an array of available ages.
  */
	public function getAgeOptions()
	{
	  return array(
		self::AGE_U05=>'U05',
		self::AGE_U06=>'U06',
		self::AGE_U07=>'U07',
		self::AGE_U08=>'U08',
		self::AGE_U09=>'U09',
		self::AGE_U10=>'U10',
		self::AGE_U11=>'U11',
		self::AGE_U12=>'U12',
		self::AGE_U13=>'U13',
		self::AGE_U14=>'U14',
		self::AGE_U15=>'U15',
		self::AGE_U16=>'U16',
		self::AGE_U17=>'U17',
		self::AGE_U18=>'U18',
	  	self::AGE_U19=>'U19',
		self::AGE_HIGHSCHOOL=>'High School',
		self::AGE_ADULT=>'ADULT',
	  );
	}
	
	/**
	 * @return array of valid teams for dropdows, radios etc., indexed by team IDs
	 */ 
	public function getHomeTeams()
	{
	   $filterArr = array();
	   $conditionArr = array('order'=>'age, gender, team ASC');	
	   $list = array();
	   $Teams = Team::model()->findAllByAttributes($filterArr, $conditionArr,'id','team','age','gender');
	   foreach ($Teams as $c) {
			$list[$c->id] = $c->age . ' ' . $c->gender. ' ' . $c->team;
		}	   
		return $list;	   
	}
	
	/**
	 * @return array of valid teams for dropdows, radios etc., indexed by team IDs
	 */ 
	public function getAwayTeams()
	{
	   $filterArr = array();
	   $conditionArr = array('order'=>'age, gender, team ASC');	
	   $list = array();
	   $Teams = Team::model()->findAllByAttributes($filterArr, $conditionArr,'id','team','age','gender');
	   foreach ($Teams as $c) {
			$list[$c->id] = $c->age . ' ' . $c->gender. ' ' . $c->team;
		}	   
		return $list;	   
	}				
}