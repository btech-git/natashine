<?php

/**
 * @property string $code
 */
class EmployeeTemporaryBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_employee_temporary';
	}

	public function rules()
	{
		return array(
			array('code', 'required'),
			array('code', 'length', 'max'=>4),
			// The following rule is used by search().
			array('code', 'safe', 'on'=>'search'),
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
			'code' => 'Code',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('code', $this->code, true);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}