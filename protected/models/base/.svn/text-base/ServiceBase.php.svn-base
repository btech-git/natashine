<?php

/**
 * @property integer $id
 * @property string $updated_time
 * @property string $name
 * @property string $description
 * @property string $description_sub
 * @property integer $service_category_id
 * @property integer $admin_id
 * @property integer $is_inactive
 *
 * @property InvoiceDetail[] $invoiceDetails
 * @property QuotationDetail[] $quotationDetails
 * @property ServiceCategory $serviceCategory
 * @property Admin $admin
 * @property ServiceImage[] $serviceImages
 * @property ServiceSpecification[] $serviceSpecifications
 */
class ServiceBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_service';
	}

	public function rules()
	{
		return array(
			array('updated_time, name, description, service_category_id, admin_id', 'required'),
			array('service_category_id, admin_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('name', 'length', 'max'=>60),
			array('description_sub', 'safe'),
			// The following rule is used by search().
			array('id, updated_time, name, description, description_sub, service_category_id, admin_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'invoiceDetails' => array(self::HAS_MANY, 'InvoiceDetail', 'service_id'),
			'quotationDetails' => array(self::HAS_MANY, 'QuotationDetail', 'service_id'),
			'serviceCategory' => array(self::BELONGS_TO, 'ServiceCategory', 'service_category_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
			'serviceImages' => array(self::HAS_MANY, 'ServiceImage', 'service_id'),
			'serviceSpecifications' => array(self::HAS_MANY, 'ServiceSpecification', 'service_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'updated_time' => 'Updated Time',
			'name' => 'Name',
			'description' => 'Description',
			'description_sub' => 'Description Sub',
			'service_category_id' => 'Service Category',
			'admin_id' => 'Admin',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('updated_time', $this->updated_time, true);
		$criteria->compare('name', $this->name, true);
		$criteria->compare('description', $this->description, true);
		$criteria->compare('description_sub', $this->description_sub, true);
		$criteria->compare('service_category_id', $this->service_category_id);
		$criteria->compare('admin_id', $this->admin_id);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}