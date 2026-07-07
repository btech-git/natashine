<?php

/**
 * @property integer $id
 * @property string $name
 * @property string $file_extension
 * @property string $hyperlink
 * @property integer $admin_id
 * @property integer $is_inactive
 *
 * @property Admin $admin
 */
class AffiliateBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_affiliate';
	}

	public function rules()
	{
		return array(
			array('name, file_extension, hyperlink, admin_id', 'required'),
			array('file', 'file', 'types' => 'jpg, gif, png', 'maxSize' => 1024 * 1024 * 10, 'allowEmpty' => true,
				'wrongType' => 'Please upload only images in the format jpg, gif, png', 'on' => 'insert, uploadImage',
				'tooLarge' => 'The file was larger than 10MB. Please upload a smaller file.', 'on' => 'insert, uploadImage'),
			array('admin_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('name, hyperlink', 'length', 'max'=>60),
			array('file_extension', 'length', 'max'=>20),
			// The following rule is used by search().
			array('id, name, file_extension, hyperlink, admin_id, is_inactive', 'safe', 'on'=>'search'),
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
			'name' => 'Name',
			'file_extension' => 'File Extension',
			'hyperlink' => 'Hyperlink',
			'admin_id' => 'Admin',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('name', $this->name, true);
		$criteria->compare('file_extension', $this->file_extension, true);
		$criteria->compare('hyperlink', $this->hyperlink, true);
		$criteria->compare('admin_id', $this->admin_id);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}