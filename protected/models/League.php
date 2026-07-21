<?php

/**
 * This is the model class for table "tbl_league".
 *
 * The followings are the available columns in table 'tbl_league':
 * @property integer $id
 * @property string $league
 * @property string $league_abbr
 * @property string $address
 * @property string $city
 * @property string $state
 * @property string $zip
 * @property string $primary_contact
 * @property string $phone
 * @property string $email
 * @property string $website
 * @property string $create_time
 * @property integer $create_user_id
 * @property string $update_time
 * @property integer $update_user_id
 * @property string $color
 *
 * The followings are the available model relations:
 * @property User $updateUser
 * @property User $createUser
 */
class League extends FieldSchedulerActiveRecord
{
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return League the static model class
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
		return 'tbl_league';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('league, league_abbr', 'required'),
			array('create_user_id, update_user_id', 'numerical', 'integerOnly'=>true),
			array('league, address, primary_contact, email, website', 'length', 'max'=>80),
			array('league_abbr, zip', 'length', 'max'=>10),
			array('city', 'length', 'max'=>50),
			array('state', 'length', 'max'=>2),
			array('phone', 'length', 'max'=>25),
			array('color', 'length', 'max'=>6),
			array('create_time, update_time', 'safe'),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, league, league_abbr, address, city, state, zip, primary_contact, phone, email, website, create_time, create_user_id, update_time, update_user_id,color', 'safe', 'on'=>'search'),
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
			'id' => 'ID',
			'league' => 'League',
			'league_abbr' => 'League Abbr',
			'color' => 'Color',
			'address' => 'Address',
			'city' => 'City',
			'state' => 'State',
			'zip' => 'Zip',
			'primary_contact' => 'Primary Contact',
			'phone' => 'Phone',
			'email' => 'Email',
			'website' => 'Website',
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

		$criteria->compare('id',$this->id);
		$criteria->compare('league',$this->league,true);
		$criteria->compare('league_abbr',$this->league_abbr,true);
		$criteria->compare('color',$this->color,true);
		$criteria->compare('address',$this->address,true);
		$criteria->compare('city',$this->city,true);
		$criteria->compare('state',$this->state,true);
		$criteria->compare('zip',$this->zip,true);
		$criteria->compare('primary_contact',$this->primary_contact,true);
		$criteria->compare('phone',$this->phone,true);
		$criteria->compare('email',$this->email,true);
		$criteria->compare('website',$this->website,true);
		$criteria->compare('create_time',$this->create_time,true);
		$criteria->compare('create_user_id',$this->create_user_id);
		$criteria->compare('update_time',$this->update_time,true);
		$criteria->compare('update_user_id',$this->update_user_id);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
	
	/**
	 * @return array of valid Leagues for dropdows, radios etc., indexed by league IDs
	 */ 
	public function getLeagues()
	{
	   $array = CHtml::listData(League::model()->findAll(), 'id', 'league');	
	   return  $array;
	}
}