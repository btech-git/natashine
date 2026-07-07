<?php

/**
 * @property integer $id
 * @property string $file_extension
 * @property integer $service_id
 * @property integer $admin_id
 * @property integer $is_inactive
 *
 * @property Admin $admin
 * @property Service $service
 */
class ServiceImageBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_service_image';
	}

	public function rules()
	{
		return array(
			array('file_extension, service_id, admin_id', 'required'),
			array('service_id, admin_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('file_extension', 'length', 'max'=>20),
			// The following rule is used by search().
			array('id, file_extension, service_id, admin_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
			'service' => array(self::BELONGS_TO, 'Service', 'service_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'file_extension' => 'File Extension',
			'service_id' => 'Service',
			'admin_id' => 'Admin',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('file_extension', $this->file_extension, true);
		$criteria->compare('service_id', $this->service_id);
		$criteria->compare('admin_id', $this->admin_id);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}