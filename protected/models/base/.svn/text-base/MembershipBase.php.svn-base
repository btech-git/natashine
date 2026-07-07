<?php

/**
 * @property integer $id
 * @property string $updated_time
 * @property string $name
 * @property string $price
 * @property integer $week
 * @property integer $is_inactive
 *
 * @property Member[] $members
 */
class MembershipBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_membership';
	}

	public function rules()
	{
		return array(
			array('name', 'required'),
			array('week, is_inactive', 'numerical', 'integerOnly'=>true),
			array('name', 'length', 'max'=>60),
			array('price', 'length', 'max'=>18),
			// The following rule is used by search().
			array('id, updated_time, name, price, week, is_inactive', 'safe', 'on'=>'search'),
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
			'name' => 'Name',
			'price' => 'Price',
			'week' => 'Week',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('updated_time', $this->updated_time, true);
		$criteria->compare('name', $this->name, true);
		$criteria->compare('price', $this->price, true);
		$criteria->compare('week', $this->week);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}