<?php

/**
 * @property integer $id
 * @property integer $gender
 */
class GenderBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_gender';
	}

	public function rules()
	{
		return array(
			array('gender', 'required'),
			array('gender', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			array('id, gender', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'gender' => 'Gender',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('gender', $this->gender);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}