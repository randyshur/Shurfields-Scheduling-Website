<?php

/**
 * This is the model class for table "tbl_user".
 *
 * The followings are the available columns in table 'tbl_user':
 * @property integer $user_id
 * @property string $username
 * @property string $email
 * @property string $password
 * @property string $first_name
 * @property string $middle_name
 * @property string $last_name
 * @property string $home_phone
 * @property string $cell_phone
 * @property string $work_phone
 * @property string $alt_email
 * @property string $text_address
 * @property string $user_type
 * @property string $last_login_time
 * @property string $create_time
 * @property integer $create_user_id
 * @property string $update_time
 * @property integer $update_user_id
 *
 * The followings are the available model relations:
 * @property EventType[] $eventTypes
 * @property EventType[] $eventTypes1
 */
class User extends FieldSchedulerActiveRecord
{
	
	public $password_repeat;
	
	const TYPE_ADMIN='Admin';
	const TYPE_COACH='Coach';
	const TYPE_MANAGER='Manager';
	
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return User the static model class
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
		return 'tbl_user';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('username, email, password, first_name, last_name', 'required'),
			array('username, password, first_name, middle_name, last_name', 'length', 'max'=>50),
			array('email, alt_email, text_address, user_type', 'length', 'max'=>80),
			array('home_phone, cell_phone, work_phone', 'length', 'max'=>25),
			array('email, username', 'unique'),
			array('email, alt_email, text_address', 'email'),
			array('password', 'compare'),
			array('password_repeat', 'safe'),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('user_id, username, email, password, first_name, middle_name, last_name, home_phone, cell_phone, work_phone, alt_email, text_address, user_type, last_login_time, create_time, create_user_id, update_time, update_user_id', 'safe', 'on'=>'search'),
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
			'eventTypes' => array(self::HAS_MANY, 'EventType', 'update_user_id'),
			'eventTypes1' => array(self::HAS_MANY, 'EventType', 'create_user_id'),
			//Fix for later need to join with itelf to lookup user 'updateUser' => array(self::BELONGS_TO, 'User', 'update_user_id'),
			//Fix for later need to join with itelf to lookup user 'createUser' => array(self::BELONGS_TO, 'User', 'create_user_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'user_id' => 'ID',
			'username' => 'Username',
			'email' => 'Email',
			'password' => 'Password',
			'first_name' => 'First Name',
			'middle_name' => 'Middle Name',
			'last_name' => 'Last Name',
			'home_phone' => 'Home Phone',
			'cell_phone' => 'Cell Phone',
			'work_phone' => 'Work Phone',
			'alt_email' => 'Alt Email',
			'text_address' => 'Text Address',
			'user_type' => 'User Type',
			'last_login_time' => 'Last Login Time',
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

		$criteria->compare('user_id',$this->user_id);
		$criteria->compare('username',$this->username,true);
		$criteria->compare('email',$this->email,true);
		$criteria->compare('password',$this->password,true);
		$criteria->compare('first_name',$this->first_name,true);
		$criteria->compare('middle_name',$this->middle_name,true);
		$criteria->compare('last_name',$this->last_name,true);
		$criteria->compare('home_phone',$this->home_phone,true);
		$criteria->compare('cell_phone',$this->cell_phone,true);
		$criteria->compare('work_phone',$this->work_phone,true);
		$criteria->compare('alt_email',$this->alt_email,true);
		$criteria->compare('text_address',$this->text_address,true);
		$criteria->compare('user_type',$this->user_type,true);
		$criteria->compare('last_login_time',$this->last_login_time,true);
		$criteria->compare('create_time',$this->create_time,true);
		$criteria->compare('create_user_id',$this->create_user_id);
		$criteria->compare('update_time',$this->update_time,true);
		$criteria->compare('update_user_id',$this->update_user_id);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
	
 /**
   * apply a hash on the password before we store it in the database
   */
  protected function afterValidate()
  {   
    parent::afterValidate();
  if(!$this->hasErrors())
      $this->password = $this->hashPassword($this->password);
  }
  
  /**
   * Generates the password hash.
   * @param string password
     * @return string hash
   */
    public function hashPassword($password)
  {
    return md5($password);
  }	
	
  /**
   * Checks if the given password is correct.
   * @param string the password to be validated
   * @return boolean whether the password is valid
   */
  public function validatePassword($password)
  {
	//return $this->password;
    return $this->hashPassword($password)===$this->password;
  }
  
  /**
  * Retrieves a list of issue types
  * @return array an array of available issue types.
  */
	public function getTypeOptions()
	{
	  return array(
		self::TYPE_ADMIN=>'Admin',
		self::TYPE_COACH=>'Coach',
		self::TYPE_MANAGER=>'Manager',
	  );
	}
	
	/**
	 * @return array of valid coaches for dropdows, radios etc., indexed by club IDs
	 */ 
	public function getCoaches()
	{
	   $filterArr = array('user_type'=>'Coach');
	   $conditionArr = array('order'=>'last_name ASC');	
	   $list = array();
		$Users = User::model()->findAllByAttributes($filterArr, $conditionArr,'user_id','first_name','last_name');
		foreach ($Users as $c) {
			$list[$c->user_id] = $c->first_name . ' ' . $c->last_name;
		}
		return $list;
	}
	
	/**
	 * @return array of valid managers for dropdows, radios etc., indexed by club IDs
	 */ 
	public function getManagers()
	{
	   $filterArr = array('user_type'=>'Manager');
	   $conditionArr = array('order'=>'last_name ASC');	
	   $list = array();
		$Users = User::model()->findAllByAttributes($filterArr, $conditionArr,'user_id','first_name','last_name');
		foreach ($Users as $c) {
			$list[$c->user_id] = $c->first_name . ' ' . $c->last_name;
		}
		return $list;
	}	
	
	/**
	 * @return array of valid users for dropdows, radios etc., indexed by club IDs
	 */ 
	public function getUsers()
	{
	   $filterArr = array();
	   $conditionArr = array('order'=>'last_name ASC');	
	   //$array = CHtml::listData(User::model()->findAllByAttributes($filterArr, $conditionArr),'user_id','last_name');//, 'id', 'last_name'));
	   //return  $array;
	   
	   
	    $list = array();
		$Users = User::model()->findAllByAttributes($filterArr, $conditionArr,'user_id','first_name','last_name');
		foreach ($Users as $c) {
			$list[$c->user_id] = $c->first_name . ' ' . $c->last_name;
		}
		return $list;
		
	}				
}