<?php

/**
 * @property integer $id
 * @property string $name
 * @property string $number
 * @property string $bank
 * @property string $bsb
 * @property string $address
 * @property string $phone
 * @property integer $is_inactive
 *
 * @property InvoiceHeader[] $invoiceHeaders
 */
class BankBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_bank';
	}

	public function rules()
	{
		return array(
			array('name, number, bank, bsb', 'required'),
			array('is_inactive', 'numerical', 'integerOnly'=>true),
			array('name, number, bank, bsb, phone', 'length', 'max'=>60),
			array('address', 'safe'),
			// The following rule is used by search().
			array('id, name, number, bank, bsb, address, phone, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'invoiceHeaders' => array(self::HAS_MANY, 'InvoiceHeader', 'bank_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'number' => 'Number',
			'bank' => 'Bank',
			'bsb' => 'Bsb',
			'address' => 'Address',
			'phone' => 'Phone',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('name', $this->name, true);
		$criteria->compare('number', $this->number, true);
		$criteria->compare('bank', $this->bank, true);
		$criteria->compare('bsb', $this->bsb, true);
		$criteria->compare('address', $this->address, true);
		$criteria->compare('phone', $this->phone, true);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}