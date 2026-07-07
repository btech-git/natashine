<?php

/**
 * @property integer $id
 * @property string $updated_time
 * @property string $name
 * @property string $email
 * @property integer $admin_id
 * @property integer $is_inactive
 *
 * @property Admin $admin
 */
class NewsletterBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_newsletter';
	}

	public function rules()
	{
		return array(
			array('updated_time, name, email, admin_id', 'required'),
			array('email', 'email'),
			array('admin_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('name, email', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, updated_time, name, email, admin_id, is_inactive', 'safe', 'on'=>'search'),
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
			'name' => 'Name',
			'email' => 'Email',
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
		$criteria->compare('email', $this->email, true);
		$criteria->compare('admin_id', $this->admin_id);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}