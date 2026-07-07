<?php

/**
 * @property integer $id
 * @property string $updated_time
 * @property string $description
 * @property string $filename
 * @property integer $content_type_id
 * @property integer $admin_id
 * @property integer $is_inactive
 *
 * @property ContentType $contentType
 * @property Admin $admin
 */
class ContentBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_content';
	}

	public function rules()
	{
		return array(
			array('description, content_type_id, admin_id', 'required'),
			array('content_type_id, admin_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('filename', 'length', 'max'=>255),
			array('file', 'file', 'types'=>'jpeg, jpg, gif, png', 'maxSize' => 1024 * 1024 * 10, 'allowEmpty' => true,
                            'wrongType'=>'Please upload only images in the format jpg, gif, png', 'on'=>'insert, update',
                            'tooLarge' => 'The file was larger than 10MB. Please upload a smaller file.','on'=>'insert, uploadImage'),
			array('file', 'required', 'on'=>'insert, uploadImage'),
			// The following rule is used by search().
			array('id, updated_time, description, filename, content_type_id, admin_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'contentType' => array(self::BELONGS_TO, 'ContentType', 'content_type_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'updated_time' => 'Updated Time',
			'description' => 'Description',
			'filename' => 'Filename',
			'content_type_id' => 'Content Type',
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
		$criteria->compare('filename', $this->filename, true);
		$criteria->compare('content_type_id', $this->content_type_id);
		$criteria->compare('admin_id', $this->admin_id);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}