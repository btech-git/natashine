<?php

/**
 * @property integer $id
 * @property string $updated_time
 * @property string $name
 * @property string $filename
 * @property integer $admin_id
 * @property integer $is_inactive
 *
 * @property Admin $admin
 */
class BannerBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_banner';
	}

	public function rules()
	{
		return array(
			array('name, admin_id', 'required'),
			array('admin_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('name', 'length', 'max'=>60),
			array('filename', 'length', 'max'=>255),
			array('file', 'file', 'types'=>'jpeg, jpg, gif, png', 'maxSize' => 1024 * 1024 * 10, 'allowEmpty' => true,
                            'wrongType'=>'Please upload only images in the format jpg, gif, png', 'on'=>'insert, update',
                            'tooLarge' => 'The file was larger than 10MB. Please upload a smaller file.','on'=>'insert, update'),
			// The following rule is used by search().
			array('id, updated_time, name, filename, admin_id, is_inactive', 'safe', 'on'=>'search'),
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
			'filename' => 'Filename',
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
		$criteria->compare('filename', $this->filename, true);
		$criteria->compare('admin_id', $this->admin_id);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}