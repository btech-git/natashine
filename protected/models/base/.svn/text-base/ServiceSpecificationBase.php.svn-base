<?php

/**
 * @property integer $id
 * @property integer $service_id
 * @property integer $specification_id
 * @property integer $is_inactive
 *
 * @property Specification $specification
 * @property Service $service
 */
class ServiceSpecificationBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_service_specification';
	}

	public function rules()
	{
		return array(
			array('service_id, specification_id, is_inactive', 'required'),
			array('service_id, specification_id, is_inactive', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			array('id, service_id, specification_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'specification' => array(self::BELONGS_TO, 'Specification', 'specification_id'),
			'service' => array(self::BELONGS_TO, 'Service', 'service_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'service_id' => 'Service',
			'specification_id' => 'Specification',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('service_id', $this->service_id);
		$criteria->compare('specification_id', $this->specification_id);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}