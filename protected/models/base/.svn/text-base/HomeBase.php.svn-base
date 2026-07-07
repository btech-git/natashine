<?php

/**
 * @property integer $id
 * @property string $updated_time
 * @property string $description_top
 * @property string $description_lower
 * @property string $what
 * @property string $why
 * @property integer $admin_id
 * @property integer $is_inactive
 */
class HomeBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_home';
	}

	public function rules()
	{
		return array(
			array('description_top, description_lower, what, why, admin_id, is_inactive', 'required'),
			array('admin_id, is_inactive', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			array('id, updated_time, description_top, description_lower, what, why, admin_id, is_inactive', 'safe', 'on'=>'search'),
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
			'updated_time' => 'Updated Time',
			'description_top' => 'Description Top',
			'description_lower' => 'Description Lower',
			'what' => 'What',
			'why' => 'Why',
			'admin_id' => 'Admin',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('updated_time', $this->updated_time, true);
		$criteria->compare('description_top', $this->description_top, true);
		$criteria->compare('description_lower', $this->description_lower, true);
		$criteria->compare('what', $this->what, true);
		$criteria->compare('why', $this->why, true);
		$criteria->compare('admin_id', $this->admin_id);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}