<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $valid_date
 * @property string $name
 * @property string $company
 * @property string $address
 * @property string $email
 * @property integer $zip_code
 * @property string $phone
 * @property string $mobile
 * @property string $tax
 * @property integer $admin_id
 * @property integer $is_inactive
 *
 * @property QuotationDetail[] $quotationDetails
 * @property Admin $admin
 */
class QuotationHeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblns_quotation_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, valid_date, name, admin_id', 'required'),
			array('email', 'email'),
			array('cn_ordinal, cn_month, cn_year, zip_code, admin_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('name, company, email, phone, mobile', 'length', 'max'=>60),
			array('tax', 'length', 'max'=>10),
			array('address', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, valid_date, name, company, address, email, zip_code, phone, mobile, tax, admin_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'quotationDetails' => array(self::HAS_MANY, 'QuotationDetail', 'quotation_header_id'),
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
			'valid_date' => 'Valid Date',
			'name' => 'Name',
			'company' => 'Company',
			'address' => 'Address',
			'email' => 'Email',
			'zip_code' => 'Zip Code',
			'phone' => 'Phone',
			'mobile' => 'Mobile',
			'tax' => 'Tax',
			'admin_id' => 'Admin',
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
		$criteria->compare('valid_date', $this->valid_date, true);
		$criteria->compare('name', $this->name, true);
		$criteria->compare('company', $this->company, true);
		$criteria->compare('address', $this->address, true);
		$criteria->compare('email', $this->email, true);
		$criteria->compare('zip_code', $this->zip_code);
		$criteria->compare('phone', $this->phone, true);
		$criteria->compare('mobile', $this->mobile, true);
		$criteria->compare('tax', $this->tax, true);
		$criteria->compare('admin_id', $this->admin_id);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}