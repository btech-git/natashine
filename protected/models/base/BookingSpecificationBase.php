<?php

/**
 * @property integer $id
 * @property integer $booking_id
 * @property integer $specification_id
 * @property integer $admin_id
 * @property integer $is_inactive
 *
 * @property Booking $booking
 * @property Specification $specification
 */
class BookingSpecificationBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_booking_specification';
	}

	public function rules()
	{
		return array(
			array('booking_id, specification_id', 'required'),
			array('booking_id, specification_id, is_inactive', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			array('id, booking_id, specification_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'booking' => array(self::BELONGS_TO, 'Booking', 'booking_id'),
			'specification' => array(self::BELONGS_TO, 'Specification', 'specification_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'booking_id' => 'Booking',
			'specification_id' => 'Specification',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('booking_id', $this->booking_id);
		$criteria->compare('specification_id', $this->specification_id);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}