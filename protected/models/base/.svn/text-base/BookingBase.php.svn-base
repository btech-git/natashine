<?php

/**
 * @property integer $id
 * @property string $date
 * @property integer $type
 * @property string $requirement
 * @property integer $carpet_clean
 * @property integer $bedroom_quantity
 * @property integer $bathroom_quantity
 * @property string $price
 * @property string $job_start_date
 * @property string $job_start_time
 * @property string $total_hour
 * @property string $first_name
 * @property string $last_name
 * @property integer $gender
 * @property string $address
 * @property string $city
 * @property string $state
 * @property string $post_code
 * @property string $home_phone
 * @property string $mobile_phone
 * @property string $email
 * @property integer $contact_method
 * @property integer $home_clean_id
 * @property integer $membership_id
 * @property integer $country_id
 * @property integer $is_inactive
 *
 * @property HomeClean $homeClean
 * @property Membership $membership
 * @property Country $country
 * @property BookingSpecification[] $bookingSpecifications
 */
class BookingBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_booking';
	}

	public function rules()
	{
		return array(
			array('date, first_name, gender', 'required'),
			array('email', 'email'),
			array('type, carpet_clean, bedroom_quantity, bathroom_quantity, gender, contact_method, home_clean_id, membership_id, country_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('price', 'length', 'max'=>18),
			array('total_hour', 'length', 'max'=>10),
			array('first_name, last_name, city, state, post_code, home_phone, mobile_phone, email', 'length', 'max'=>60),
			array('specs', 'safe'),
			// The following rule is used by search().
			array('id, date, type, requirement, carpet_clean, bedroom_quantity, bathroom_quantity, price, job_start_date, job_start_time, total_hour, first_name, last_name, gender, address, city, state, post_code, home_phone, mobile_phone, email, contact_method, home_clean_id, membership_id, country_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'homeClean' => array(self::BELONGS_TO, 'HomeClean', 'home_clean_id'),
			'membership' => array(self::BELONGS_TO, 'Membership', 'membership_id'),
			'country' => array(self::BELONGS_TO, 'Country', 'country_id'),
			'bookingSpecifications' => array(self::HAS_MANY, 'BookingSpecification', 'booking_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'date' => 'Date',
			'type' => 'Type',
			'requirement' => 'Requirement',
			'carpet_clean' => 'Carpet Clean',
			'bedroom_quantity' => 'Bedroom Quantity',
			'bathroom_quantity' => 'Bathroom Quantity',
			'price' => 'Price',
			'job_start_date' => 'Job Start Date',
			'job_start_time' => 'Job Start Time',
			'total_hour' => 'Total Hour',
			'first_name' => 'First Name',
			'last_name' => 'Last Name',
			'gender' => 'Gender',
			'address' => 'Address',
			'city' => 'City',
			'state' => 'State',
			'post_code' => 'Post Code',
			'home_phone' => 'Home Phone',
			'mobile_phone' => 'Mobile Phone',
			'email' => 'Email',
			'contact_method' => 'Contact Method',
			'home_clean_id' => 'Home Clean',
			'membership_id' => 'Membership',
			'country_id' => 'Country',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('date', $this->date, true);
		$criteria->compare('type', $this->type);
		$criteria->compare('requirement', $this->requirement, true);
		$criteria->compare('carpet_clean', $this->carpet_clean);
		$criteria->compare('bedroom_quantity', $this->bedroom_quantity);
		$criteria->compare('bathroom_quantity', $this->bathroom_quantity);
		$criteria->compare('price', $this->price, true);
		$criteria->compare('job_start_date', $this->job_start_date, true);
		$criteria->compare('job_start_time', $this->job_start_time, true);
		$criteria->compare('total_hour', $this->total_hour, true);
		$criteria->compare('first_name', $this->first_name, true);
		$criteria->compare('last_name', $this->last_name, true);
		$criteria->compare('gender', $this->gender);
		$criteria->compare('address', $this->address, true);
		$criteria->compare('city', $this->city, true);
		$criteria->compare('state', $this->state, true);
		$criteria->compare('post_code', $this->post_code, true);
		$criteria->compare('home_phone', $this->home_phone, true);
		$criteria->compare('mobile_phone', $this->mobile_phone, true);
		$criteria->compare('email', $this->email, true);
		$criteria->compare('contact_method', $this->contact_method);
		$criteria->compare('home_clean_id', $this->home_clean_id);
		$criteria->compare('membership_id', $this->membership_id);
		$criteria->compare('country_id', $this->country_id);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}