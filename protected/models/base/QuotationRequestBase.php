<?php

/**
 * @property integer $id
 * @property string $date
 * @property string $first_name
 * @property string $last_name
 * @property string $address_1
 * @property string $address_2
 * @property string $city
 * @property string $state
 * @property integer $zip_code
 * @property string $country
 * @property string $phone_number
 * @property string $email
 * @property string $comment
 * @property integer $is_inactive
 */
class QuotationRequestBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_quotation_request';
	}

	public function rules()
	{
		return array(
			array('date, first_name', 'required'),
			array('email', 'email'),
			array('zip_code, is_inactive', 'numerical', 'integerOnly'=>true),
			array('first_name, last_name, city, state, country, phone_number, email', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, date, first_name, last_name, address_1, address_2, city, state, zip_code, country, phone_number, email, comment, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'date' => 'Date',
			'first_name' => 'First Name',
			'last_name' => 'Last Name',
			'address_1' => 'Address 1',
			'address_2' => 'Address 2',
			'city' => 'City',
			'state' => 'State',
			'zip_code' => 'Zip Code',
			'country' => 'Country',
			'phone_number' => 'Phone Number',
			'email' => 'Email',
			'comment' => 'Comment',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('date', $this->date, true);
		$criteria->compare('first_name', $this->first_name, true);
		$criteria->compare('last_name', $this->last_name, true);
		$criteria->compare('address_1', $this->address_1, true);
		$criteria->compare('address_2', $this->address_2, true);
		$criteria->compare('city', $this->city, true);
		$criteria->compare('state', $this->state, true);
		$criteria->compare('zip_code', $this->zip_code);
		$criteria->compare('country', $this->country, true);
		$criteria->compare('phone_number', $this->phone_number, true);
		$criteria->compare('email', $this->email, true);
		$criteria->compare('comment', $this->comment, true);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}