<?php

/**
 * This is the model class for table "vw_view_schedule".
 *
 * The followings are the available columns in table 'vw_view_schedule':
 * @property integer $id
 * @property integer $event_id
 * @property string $start_date_time
 * @property string $event
 * @property string $status
 * @property integer $time_blocks
 * @property integer $need_refs
 * @property string $event_type
 * @property string $event_type_abbr
 * @property string $event_type_color
 * @property string $first_name
 * @property string $last_name
 * @property string $location
 * @property string $map_link
 * @property string $field_map_link
 * @property string $field
 * @property string $game_size
 * @property string $league
 * @property string $league_abbr
 * @property string $color
 * @property string $home_age
 * @property string $home_gender
 * @property string $home_team
 * @property string $away_age
 * @property string $away_gender
 * @property string $away_team
 * @property integer $game_number
 */
class ViewSchedule extends FieldSchedulerActiveRecord
{
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return ViewSchedule the static model class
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
		return 'vw_view_schedule';
	}
	
	public function primaryKey()
	{
		return 'id';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('event_id, start_date_time', 'required'),
			array('id, event_id, time_blocks, need_refs, game_number', 'numerical', 'integerOnly'=>true),
			array('event, event_type, first_name, last_name, home_team, away_team', 'length', 'max'=>50),
			array('status, event_type_abbr, field, league_abbr, home_age, home_gender, away_age, away_gender', 'length', 'max'=>10),
			array('event_type_color, color', 'length', 'max'=>6),
			array('location, map_link, field_map_link, league', 'length', 'max'=>80),
			array('game_size', 'length', 'max'=>25),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, event_id, start_date_time, event, status, time_blocks, need_refs, game_number, event_type, event_type_abbr, event_type_color, first_name, last_name, location, map_link, field_map_link, field, game_size, league, league_abbr, color, home_age, home_gender, home_team, away_age, away_gender, away_team', 'safe', 'on'=>'search'),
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
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'event_id' => 'Event ID',
			'start_date_time' => 'Date',
			'event' => 'Event',
			'status' => 'Status',
			'time_blocks' => 'Time Blocks',
			'need_refs' => 'Refs?',
			'game_number' => 'Game Number',
			'event_type' => 'Event Type',
			'event_type_abbr' => 'Event Type Abbr',
			'event_type_color' => 'Event Type Color',
			'first_name' => 'First Name',
			'last_name' => 'Requested by',
			'location' => 'Location',
			'map_link' => 'Map Link',
			'field_map_link' => 'Field Map Link',
			'field' => 'Field',
			'game_size' => 'Game Size',
			'league' => 'League',
			'league_abbr' => 'League Abbr',
			'color' => 'Color',
			'home_age' => 'Home Age',
			'home_gender' => 'Home Gender',
			'home_team' => 'Home Team',
			'away_age' => 'Away Age',
			'away_gender' => 'Away Gender',
			'away_team' => 'Away Team',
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
		$criteria->compare('event_id',$this->event_id);
		$criteria->compare('start_date_time',$this->start_date_time,true);
		$criteria->compare('event',$this->event,true);
		$criteria->compare('status',$this->status,true);
		$criteria->compare('time_blocks',$this->time_blocks);
		$criteria->compare('need_refs',$this->need_refs);
		$criteria->compare('game_number',$this->game_number);
		$criteria->compare('event_type',$this->event_type,true);
		$criteria->compare('event_type_abbr',$this->event_type_abbr,true);
		$criteria->compare('event_type_color',$this->event_type_color,true);
		$criteria->compare('first_name',$this->first_name,true);
		$criteria->compare('last_name',$this->last_name,true);
		$criteria->compare('location',$this->location,true);
		$criteria->compare('map_link',$this->map_link,true);
		$criteria->compare('field_map_link',$this->field_map_link,true);
		$criteria->compare('field',$this->field,true);
		$criteria->compare('game_size',$this->game_size,true);
		$criteria->compare('league',$this->league,true);
		$criteria->compare('league_abbr',$this->league_abbr,true);
		$criteria->compare('color',$this->color,true);
		$criteria->compare('home_age',$this->home_age,true);
		$criteria->compare('home_gender',$this->home_gender,true);
		$criteria->compare('home_team',$this->home_team,true);
		$criteria->compare('away_age',$this->away_age,true);
		$criteria->compare('away_gender',$this->away_gender,true);
		$criteria->compare('away_team',$this->away_team,true);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
			'pagination' => array(
				'pageSize' => 50
				)
		));
	}

    public function excel()
    {
        // Warning: Please modify the following code to remove attributes that
        // should not be searched.

        $criteria=new CDbCriteria;


        $criteria->compare('id',$this->id);
        $criteria->compare('event_id',$this->event_id);
        $criteria->compare('start_date_time',$this->start_date_time,true);
        $criteria->compare('event',$this->event,true);
        $criteria->compare('status',$this->status,true);
        $criteria->compare('time_blocks',$this->time_blocks);
        $criteria->compare('need_refs',$this->need_refs);
        $criteria->compare('game_number',$this->game_number);
        $criteria->compare('event_type',$this->event_type,true);
        $criteria->compare('event_type_abbr',$this->event_type_abbr,true);
        $criteria->compare('event_type_color',$this->event_type_color,true);
        $criteria->compare('first_name',$this->first_name,true);
        $criteria->compare('last_name',$this->last_name,true);
        $criteria->compare('location',$this->location,true);
        $criteria->compare('map_link',$this->map_link,true);
        $criteria->compare('field_map_link',$this->field_map_link,true);
        $criteria->compare('field',$this->field,true);
        $criteria->compare('game_size',$this->game_size,true);
        $criteria->compare('league',$this->league,true);
        $criteria->compare('league_abbr',$this->league_abbr,true);
        $criteria->compare('color',$this->color,true);
        $criteria->compare('home_age',$this->home_age,true);
        $criteria->compare('home_gender',$this->home_gender,true);
        $criteria->compare('home_team',$this->home_team,true);
        $criteria->compare('away_age',$this->away_age,true);
        $criteria->compare('away_gender',$this->away_gender,true);
        $criteria->compare('away_team',$this->away_team,true);


        return new CActiveDataProvider($this, array(
            'criteria'=>$criteria,
            'pagination' => array(
                'pageSize' => $this->count()
            )
        ));
    }
}