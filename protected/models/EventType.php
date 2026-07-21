<?php

/**
 * This is the model class for table "tbl_event_type".
 *
 * The followings are the available columns in table 'tbl_event_type':
 * @property integer $event_type_id
 * @property string $event_type
 * @property string $event_type_description
 * @property integer $time_blocks
 * @property integer $sort_order
 * @property string $create_time
 * @property integer $create_user_id
 * @property string $update_time
 * @property integer $update_user_id
 *
 * The followings are the available model relations:
 * @property User $updateUser
 * @property User $createUser
 */
class EventType extends FieldSchedulerActiveRecord
{
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return EventType the static model class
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
		return 'tbl_event_type';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('event_type, sort_order', 'required'),
			array('time_blocks, sort_order, create_user_id, update_user_id', 'numerical', 'integerOnly'=>true),
			array('event_type', 'length', 'max'=>50), 
			array('event_type_abbr', 'length', 'max'=>10),
			array('event_type_color', 'length', 'max'=>6),
			array('time_blocks','numerical',
				'integerOnly'=>true,
				'min'=>2,
				'max'=>96,
				'tooSmall'=>'You can leave blank but minimum number is 2 blocks (30 mins).',
				'tooBig'=>'Maximum Number of Blocks per Day is 96 (4x24).'),
			array('event_type_description', 'safe'),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('event_type_id, event_type, event_type_description, sort_order, create_time, create_user_id, update_time, update_user_id,event_type_abbr, event_type_color', 'safe', 'on'=>'search'),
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
			'updateUser' => array(self::BELONGS_TO, 'User', 'update_user_id'),
			'createUser' => array(self::BELONGS_TO, 'User', 'create_user_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'event_type_id' => 'ID',
			'event_type' => 'Event Type',
			'event_type_abbr' => 'Abbreviation',
			'event_type_color' => 'Color',
			'event_type_description' => 'Description',
			'time_blocks' => 'Time Blocks (15 mins/block)',
			'sort_order' => 'Sort Order',
			'create_time' => 'Create Time',
			'create_user_id' => 'Create User',
			'update_time' => 'Update Time',
			'update_user_id' => 'Update User',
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

		$criteria->compare('event_type_id',$this->event_type_id);
		$criteria->compare('event_type',$this->event_type,true);
		$criteria->compare('event_type_abbr',$this->event_type_abbr,true);
		$criteria->compare('event_type_color',$this->event_type_color,true);
		$criteria->compare('event_type_description',$this->event_type_description,true);
		$criteria->compare('time_blocks',$this->time_blocks);
		$criteria->compare('sort_order',$this->sort_order);
		$criteria->compare('create_time',$this->create_time,true);
		$criteria->compare('create_user_id',$this->create_user_id);
		$criteria->compare('update_time',$this->update_time,true);
		$criteria->compare('update_user_id',$this->update_user_id);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
	
	/**
	 * @return array of valid users for dropdows, radios etc., indexed by club IDs
	 */ 
	public function getEventTypes()
	{
	   $filterArr = array();
	   $conditionArr = array('order'=>'sort_order');	
	   $array = CHtml::listData(EventType::model()->findAllByAttributes($filterArr, $conditionArr),'event_type_id','event_type');//, 'id', 'last_name'));
	   return  $array;
	}	
	
	/**
	 * @return array of valid users for dropdows, radios etc., indexed by club IDs
	 */ 
	public function getPublicRequestEventTypes()
	{
	   $filterArr = array();
	   $whereArr = array('condition'=>'event_type like "%game%" or event_type like "%other%"');
	   $paramArr = array('order'=>'sort_order');	
	   $array = CHtml::listData(EventType::model()->findAllByAttributes($filterArr, $whereArr, $paramArr),'event_type_id','event_type');//, 'id', 'last_name'));
	   return  $array;
	}	
}