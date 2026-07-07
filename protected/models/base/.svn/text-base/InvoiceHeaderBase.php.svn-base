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
 * @property string $tax
 * @property string $note
 * @property integer $admin_id
 * @property integer $bank_id
 * @property integer $is_paid
 * @property integer $is_inactive
 *
 * @property InvoiceDetail[] $invoiceDetails
 * @property Admin $admin
 * @property Bank $bank
 */
class InvoiceHeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblns_invoice_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, name, admin_id, bank_id', 'required'),
			array('email', 'email'),
			array('cn_ordinal, cn_month, cn_year, zip_code, admin_id, bank_id, is_paid, is_inactive', 'numerical', 'integerOnly'=>true),
			array('name, email, phone, mobile', 'length', 'max'=>60),
			array('tax', 'length', 'max'=>10),
			array('address, note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, name, address, zip_code, email, phone, mobile, tax, note, sadmin_id, bank_id, is_paid, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'invoiceDetails' => array(self::HAS_MANY, 'InvoiceDetail', 'invoice_header_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
			'bank' => array(self::BELONGS_TO, 'Bank', 'bank_id'),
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
			'note' => 'Note',
			'admin_id' => 'Admin',
			'bank_id' => 'Bank',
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
		$criteria->compare('tax', $this->tax, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('admin_id', $this->admin_id);
		$criteria->compare('bank_id', $this->bank_id);
		$criteria->compare('is_paid', $this->is_paid);
		$criteria->compare('is_inactive', $this->is_inactive);
		$criteria->order = 'id DESC';

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}