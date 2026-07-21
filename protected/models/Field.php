<?php

/**
 * This is the model class for table "tbl_field".
 *
 * The followings are the available columns in table 'tbl_field':
 * @property integer $id
 * @property string $field
 * @property integer $location_id
 * @property string $create_time
 * @property integer $create_user_id
 * @property string $update_time
 * @property integer $update_user_id
 * @property string $game_size
 * @property string $mon_status
 * @property string $tue_status
 * @property string $wed_status
 * @property string $thu_status
 * @property string $fri_status
 * @property string $sat_status
 * @property string $sun_status
 * @property string $notes
 *
 * The followings are the available model relations:
 * @property Location $location
 * @property User $createUser
 * @property User $updateUser
 */
class Field extends FieldSchedulerActiveRecord
{
	
	const SIZE_11V11='11v11';
    const SIZE_9V9='9v9';
	const SIZE_7v7='7v7';
	const SIZE_5v5='5v5';
	const SIZE_4V4='4v4';
	
	const STATUS_OPEN='Open';
	const STATUS_GAME='Game';
	const STATUS_PRACTICE='Practice';
	const STATUS_CLOSED='Closed';
	
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return Field the static model class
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
		return 'tbl_field';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('field, location_id, game_size', 'required'),
			array('mon_status, tue_status, wed_status, thu_status, fri_status, sat_status, sun_status', 'required', 'message'=>'Status Required.'),
			array('location_id, create_user_id, update_user_id', 'numerical', 'integerOnly'=>true),
			array('field, mon_status, tue_status, wed_status, thu_status, fri_status, sat_status, sun_status', 'length', 'max'=>10),
			array('game_size', 'length', 'max'=>25),
			array('notes, create_time, update_time', 'safe'),
			array('field', 'UniqueAttributesValidator', 'with'=>'location_id'),
			//array('field', 'unique', 'criteria'=>array('condition'=>'`location_id`=:location_id','params'=>array(':location_id'=>$this->location_id))),
			//array('field,location_id', 'unique'),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, field, location_id, create_time, create_user_id, update_time, update_user_id, game_size', 'safe', 'on'=>'search'),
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
			'location' => array(self::BELONGS_TO, 'Location', 'location_id'),
			'createUser' => array(self::BELONGS_TO, 'User', 'create_user_id'),
			'updateUser' => array(self::BELONGS_TO, 'User', 'update_user_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'field' => 'Field',
			'location_id' => 'Location',
			'create_time' => 'Create Time',
			'create_user_id' => 'Create User',
			'update_time' => 'Update Time',
			'update_user_id' => 'Update User',
			'game_size' => 'Game Size',
			'mon_status' => 'Mon',
			'tue_status' => 'Tue',
			'wed_status' => 'Wed',
			'thu_status' => 'Thu',
			'fri_status' => 'Fri',
			'sat_status' => 'Sat',
			'sun_status' => 'Sun',
			'notes' => 'Notes',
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
		$criteria->with = 'location';
		$criteria->compare('id',$this->id);
		$criteria->compare('field',$this->field,true);
		$criteria->compare('location.location',$this->location_id,true);
		$criteria->compare('create_time',$this->create_time,true);
		$criteria->compare('create_user_id',$this->create_user_id);
		$criteria->compare('update_time',$this->update_time,true);
		$criteria->compare('update_user_id',$this->update_user_id);
		$criteria->compare('game_size',$this->game_size,true);
		$criteria->compare('mon_status',$this->mon_status,true);
		$criteria->compare('tue_status',$this->tue_status,true);
		$criteria->compare('wed_status',$this->wed_status,true);
		$criteria->compare('thu_status',$this->thu_status,true);
		$criteria->compare('fri_status',$this->fri_status,true);
		$criteria->compare('sat_status',$this->sat_status,true);
		$criteria->compare('sun_status',$this->sun_status,true);
		$criteria->compare('notes',$this->notes,true);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
			'pagination' => array(
				'pageSize' => 20
				)
		));
	}
	
	  /**
  * Retrieves a list of field sizes
  * @return array an array of available field sizes.
  */
	public function getSizeOptions()
	{
	  return array(
		self::SIZE_11V11=>'11v11',
        self::SIZE_9V9=>'9V9',
		self::SIZE_7v7=>'7v7',
		self::SIZE_5v5=>'5v5',
		self::SIZE_4V4=>'4V4',
	  );
	}
	
  /**
  * Retrieves a list of field statuses
  * @return array an array of available field statuses.
  */
	public function getFieldStatusOptions()
	{
	  return array(
		self::STATUS_OPEN=>'Open',
		self::STATUS_GAME=>'Game',
		self::STATUS_PRACTICE=>'Practice',
		self::STATUS_CLOSED=>'Closed',
	  );
	}
	
	/**
	 * @return array of valid fields for dropdows, radios etc., indexed by field IDs
	 */ 
	public function getFields()
	{
		/*
	   $filterArr = array();
	   $whereArr = array('condition'=>'event_type like "%game%" or event_type like "%other%"');
	   $paramArr = array('order'=>'sort_order');	
	   $array = CHtml::listData(EventType::model()->findAllByAttributes($filterArr, $whereArr, $paramArr),'event_type_id','event_type');//, 'id', 'last_name'));
	   return  $array;
	   */
	   
	   /*
	   $filterArr = array();
	   $whereArr = array('condition'=>'game_size like "%11v11%"');
	   $paramArr = array('order'=>'game_size, location_id, field ASC');	
	   $array = CHtml::listData(Field::model()->findAllByAttributes($filterArr, $whereArr, $paramArr),'id','field','game_size','location.location');
	   return  $array;
	   */
	   
	   $filterArr = array();
	   $whereArr = array('condition'=>'notes like "%game%"');
	   $paramArr = array('order'=>'game_size, location_id, field ASC');
	   $Fields = Field::model()->findAllByAttributes($filterArr, $whereArr, $paramArr,'id','field','game_size','location.location');
	   foreach ($Fields as $c) {
			$list[$c->id] = $c->location->location . ' ' . $c->field . ' (' . $c->game_size . ')';
		}	   
		return $list;
		
		/*
	   $filterArr = array();
	   $conditionArr = array('order'=>'game_size, location_id, field ASC');	
	   $list = array();
	   $Fields = Field::model()->findAllByAttributes($filterArr, $conditionArr),'id','field','game_size','location.location');
	   foreach ($Fields as $c) {
			$list[$c->id] = $c->location->location . ' ' . $c->field . ' (' . $c->game_size . ')';
		}	   
		return $list;
		*/	   
	}
	/**
	 * @return array of valid fields for dropdows, radios etc., indexed by field IDs
	 */
	public function getAllFields()
	{

		$criteria = new CDbCriteria();
		$criteria->with = array('location');
		//$criteria->condition = 'game_size=:game_size';
		$criteria->order = 'game_size+0 desc, location_id, field ASC';
		//$criteria->params = array(':game_size'=>$gameSize);
		$Fields = Field::model()->findAll($criteria);

		///$attribArr = array();
		///$conditionArr = array('order'=>'game_size, location_id, field ASC');
		///$paramArr = array('id','field','game_size','location.location');
		///$Fields = Field::model()->findAllByAttributes($attribArr, $conditionArr, $paramArr);
		foreach ($Fields as $c) {
			$list[$c->id] = $c->location->location . ' ' . $c->field . ' (' . $c->game_size . ')';
		}
		return $list;


	}
}