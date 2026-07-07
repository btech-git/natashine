<?php

/**
 * @property integer $id
 * @property string $name
 * @property integer $admin_id
 * @property integer $is_inactive
 *
 * @property Content[] $contents
 */
class ContentTypeBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_content_type';
	}

	public function rules()
	{
		return array(
			array('name, admin_id', 'required'),
			array('admin_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('name', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, name, admin_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'contents' => array(self::HAS_MANY, 'Content', 'content_type_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'admin_id' => 'Admin',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('name', $this->name, true);
		$criteria->compare('admin_id', $this->admin_id);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}