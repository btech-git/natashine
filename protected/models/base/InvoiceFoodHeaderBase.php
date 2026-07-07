<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $name
 * @property string $address
 * @property integer $zip_code
 * @property string $email
 * @property string $phone
 * @property string $mobile
 * @property integer $tax
 * @property string $shipping_fee
 * @property string $note
 * @property integer $bank_id
 * @property integer $admin_id
 * @property integer $is_paid
 * @property integer $is_inactive
 *
 * @property InvoiceFoodDetail[] $invoiceFoodDetails
 * @property Bank $bank
 * @property Admin $admin
 */
class InvoiceFoodHeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblns_invoice_food_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, name, bank_id, admin_id', 'required'),
			array('email', 'email'),
			array('cn_ordinal, cn_month, cn_year, zip_code, tax, bank_id, admin_id, is_paid, is_inactive', 'numerical', 'integerOnly'=>true),
			array('name, email, phone, mobile', 'length', 'max'=>60),
			array('shipping_fee', 'length', 'max'=>18),
			array('address, note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, name, address, zip_code, email, phone, mobile, tax, shipping_fee, note, bank_id, admin_id, is_paid, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'invoiceFoodDetails' => array(self::HAS_MANY, 'InvoiceFoodDetail', 'invoice_food_header_id'),
			'bank' => array(self::BELONGS_TO, 'Bank', 'bank_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'cn_ordinal' => 'Cn Ordinal',
			'cn_month' => 'Cn Month',
			'cn_year' => 'Cn Year',
			'date' => 'Date',
			'name' => 'Name',
			'address' => 'Address',
			'zip_code' => 'Zip Code',
			'email' => 'Email',
			'phone' => 'Phone',
			'mobile' => 'Mobile',
			'tax' => 'Tax',
			'shipping_fee' => 'Shipping Fee',
			'note' => 'Note',
			'bank_id' => 'Bank',
			'admin_id' => 'Admin',
			'is_paid' => 'Is Paid',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('cn_ordinal', $this->cn_ordinal);
		$criteria->compare('cn_month', $this->cn_month);
		$criteria->compare('cn_year', $this->cn_year);
		$criteria->compare('date', $this->date, true);
		$criteria->compare('name', $this->name, true);
		$criteria->compare('address', $this->address, true);
		$criteria->compare('zip_code', $this->zip_code);
		$criteria->compare('email', $this->email, true);
		$criteria->compare('phone', $this->phone, true);
		$criteria->compare('mobile', $this->mobile, true);
		$criteria->compare('tax', $this->tax);
		$criteria->compare('shipping_fee', $this->shipping_fee, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('bank_id', $this->bank_id);
		$criteria->compare('admin_id', $this->admin_id);
		$criteria->compare('is_paid', $this->is_paid);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}