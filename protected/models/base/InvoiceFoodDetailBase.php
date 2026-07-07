<?php

/**
 * @property integer $id
 * @property string $item_name
 * @property integer $quantity
 * @property string $unit_price
 * @property integer $invoice_food_header_id
 * @property integer $is_inactive
 *
 * @property InvoiceFoodHeader $invoiceFoodHeader
 */
class InvoiceFoodDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_invoice_food_detail';
	}

	public function rules()
	{
		return array(
			array('item_name, invoice_food_header_id', 'required'),
			array('quantity, invoice_food_header_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('item_name', 'length', 'max'=>100),
			array('unit_price', 'length', 'max'=>18),
			// The following rule is used by search().
			array('id, item_name, quantity, unit_price, invoice_food_header_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'invoiceFoodHeader' => array(self::BELONGS_TO, 'InvoiceFoodHeader', 'invoice_food_header_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'item_name' => 'Item Name',
			'quantity' => 'Quantity',
			'unit_price' => 'Unit Price',
			'invoice_food_header_id' => 'Invoice Food Header',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('item_name', $this->item_name, true);
		$criteria->compare('quantity', $this->quantity);
		$criteria->compare('unit_price', $this->unit_price, true);
		$criteria->compare('invoice_food_header_id', $this->invoice_food_header_id);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}