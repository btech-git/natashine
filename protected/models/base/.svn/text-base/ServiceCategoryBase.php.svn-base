<?php

/**
 * @property integer $id
 * @property string $updated_time
 * @property string $name
 * @property string $description
 * @property integer $admin_id
 * @property integer $is_inactive
 *
 * @property Service[] $services
 * @property Admin $admin
 */
class ServiceCategoryBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_service_category';
	}

	public function rules()
	{
		return array(
			array('name, description, admin_id', 'required'),
			array('admin_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('name', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, updated_time, name, description, admin_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'services' => array(self::HAS_MANY, 'Service', 'service_category_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'updated_time' => 'Updated Time',
			'name' => 'Name',
			'description' => 'Description',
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
		$criteria->compare('admin_id', $this->admin_id);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}