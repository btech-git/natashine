<?php

/**
 * @property integer $id
 * @property string $name
 * @property integer $specification_package_id
 * @property integer $is_inactive
 *
 * @property BookingSpecification[] $bookingSpecifications
 * @property ServiceSpecification[] $serviceSpecifications
 * @property SpecificationPackage $specificationPackage
 */
class SpecificationBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_specification';
	}

	public function rules()
	{
		return array(
			array('name, specification_package_id', 'required'),
			array('specification_package_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('name', 'length', 'max'=>100),
			// The following rule is used by search().
			array('id, name, specification_package_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'bookingSpecifications' => array(self::HAS_MANY, 'BookingSpecification', 'specification_id'),
			'serviceSpecifications' => array(self::HAS_MANY, 'ServiceSpecification', 'specification_id'),
			'specificationPackage' => array(self::BELONGS_TO, 'SpecificationPackage', 'specification_package_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'specification_package_id' => 'Specification Package',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('name', $this->name, true);
		$criteria->compare('specification_package_id', $this->specification_package_id);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}