<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_year
 * @property string $updated_time
 * @property string $first_name
 * @property string $last_name
 * @property string $username
 * @property string $password
 * @property string $salt
 * @property string $address
 * @property string $city
 * @property string $phone
 * @property string $fax
 * @property string $email
 * @property string $price
 * @property string $code
 * @property string $activation_number
 * @property integer $member_id
 * @property integer $is_inactive
 *
 * @property Member $member
 * @property Member[] $members
 */
class MemberBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_member';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_year, first_name, username, email', 'required'),
			array('email', 'email'),
			array('email', 'exist', 'on'=>'forgotPassword'),
			array('email', 'unique', 'on'=>'insert, update'),
			array('username', 'unique'),
			array('cn_ordinal, cn_year, member_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('first_name, last_name, city, phone, fax, email', 'length', 'max'=>60),
			array('username, code', 'length', 'max'=>20),
			array('password', 'length', 'max'=>40),
			array('salt, activation_number', 'length', 'max'=>32),
			array('new_password, confirm_password', 'required', 'on'=>'insert, changePassword'),
			array('confirm_password', 'compare', 'compareAttribute'=>'new_password', 'on'=>'insert, changePassword'),
			array('current_password', 'required', 'on'=>'changePassword'),
			array('current_password', 'authenticatePassword', 'on'=>'changePassword'),
			array('price', 'length', 'max'=>18),
			array('address', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_year, updated_time, first_name, last_name, username, password, salt, address, city, phone, fax, email, price, code, activation_number, member_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'member' => array(self::BELONGS_TO, 'Member', 'member_id'),
			'members' => array(self::HAS_MANY, 'Member', 'member_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'cn_ordinal' => 'Cn Ordinal',
			'cn_year' => 'Cn Year',
			'updated_time' => 'Updated Time',
			'first_name' => 'First Name',
			'last_name' => 'Last Name',
			'username' => 'Username',
			'password' => 'Password',
			'salt' => 'Salt',
			'address' => 'Address',
			'city' => 'City',
			'phone' => 'Phone',
			'fax' => 'Fax',
			'email' => 'Email',
			'price' => 'Price',
			'code' => 'Code',
			'activation_number' => 'Activation Number',
			'member_id' => 'Member',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('cn_ordinal', $this->cn_ordinal);
		$criteria->compare('cn_year', $this->cn_year);
		$criteria->compare('updated_time', $this->updated_time, true);
		$criteria->compare('first_name', $this->first_name, true);
		$criteria->compare('last_name', $this->last_name, true);
		$criteria->compare('username', $this->username, true);
		$criteria->compare('password', $this->password, true);
		$criteria->compare('salt', $this->salt, true);
		$criteria->compare('address', $this->address, true);
		$criteria->compare('city', $this->city, true);
		$criteria->compare('phone', $this->phone, true);
		$criteria->compare('fax', $this->fax, true);
		$criteria->compare('email', $this->email, true);
		$criteria->compare('price', $this->price, true);
		$criteria->compare('code', $this->code, true);
		$criteria->compare('activation_number', $this->activation_number, true);
		$criteria->compare('member_id', $this->member_id);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}