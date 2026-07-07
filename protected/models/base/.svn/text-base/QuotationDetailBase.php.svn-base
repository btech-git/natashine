<?php

/**
 * @property integer $id
 * @property string $amount
 * @property string $memo
 * @property integer $service_id
 * @property integer $quotation_header_id
 * @property integer $is_inactive
 *
 * @property Service $service
 * @property QuotationHeader $quotationHeader
 */
class QuotationDetailBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblns_quotation_detail';
	}

	public function rules()
	{
		return array(
			array('quotation_header_id, is_inactive', 'required'),
			array('service_id, quotation_header_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('amount', 'length', 'max'=>18),
			array('memo', 'safe'),
			// The following rule is used by search().
			array('id, amount, memo, service_id, quotation_header_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'service' => array(self::BELONGS_TO, 'Service', 'service_id'),
			'quotationHeader' => array(self::BELONGS_TO, 'QuotationHeader', 'quotation_header_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'amount' => 'Amount',
			'memo' => 'Memo',
			'service_id' => 'Service',
			'quotation_header_id' => 'Quotation Header',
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
		$criteria->compare('quotation_header_id', $this->quotation_header_id);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}