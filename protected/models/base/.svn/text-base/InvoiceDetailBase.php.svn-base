<?php

/**
 * @property integer $id
 * @property string $amount
 * @property string $memo
 * @property integer $service_id
 * @property integer $invoice_header_id
 * @property integer $is_inactive
 *
 * @property Service $service
 * @property InvoiceHeader $invoiceHeader
 */
class InvoiceDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_invoice_detail';
	}

	public function rules()
	{
		return array(
			array('invoice_header_id, is_inactive', 'required'),
			array('service_id, invoice_header_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('amount', 'length', 'max'=>18),
			array('memo', 'safe'),
			// The following rule is used by search().
			array('id, amount, memo, service_id, invoice_header_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'service' => array(self::BELONGS_TO, 'Service', 'service_id'),
			'invoiceHeader' => array(self::BELONGS_TO, 'InvoiceHeader', 'invoice_header_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'amount' => 'Amount',
			'memo' => 'Memo',
			'service_id' => 'Service',
			'invoice_header_id' => 'Invoice Header',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('amount', $this->amount, true);
		$criteria->compare('memo', $this->memo, true);
		$criteria->compare('service_id', $this->service_id);
		$criteria->compare('invoice_header_id', $this->invoice_header_id);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}