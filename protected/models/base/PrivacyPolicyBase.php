<?php

/**
 * @property integer $id
 * @property string $updated_time
 * @property string $description
 * @property integer $admin_id
 * @property integer $is_inactive
 *
 * @property Admin $admin
 */
class PrivacyPolicyBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_privacy_policy';
	}

	public function rules()
	{
		return array(
			array('updated_time, description, admin_id', 'required'),
			array('admin_id, is_inactive', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			array('id, updated_time, description, admin_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'updated_time' => 'Updated Time',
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
		$criteria->compare('description', $this->description, true);
		$criteria->compare('admin_id', $this->admin_id);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}