<?php

/**
 * @property integer $id
 * @property string $code
 * @property string $name
 * @property string $address
 * @property string $phone
 * @property string $mobile
 * @property string $email
 * @property string $salary
 * @property integer $is_inactive
 *
 * @property EmployeeBreak[] $employeeBreaks
 * @property EmployeeTrip[] $employeeTrips
 * @property EmployeeWork[] $employeeWorks
 */
class EmployeeBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_employee';
	}

	public function rules()
	{
		return array(
			array('code, name', 'required'),
			array('email', 'email'),
			array('is_inactive', 'numerical', 'integerOnly'=>true),
			array('code', 'length', 'max'=>4),
			array('name, phone, mobile, email', 'length', 'max'=>60),
			array('salary', 'length', 'max'=>18),
			array('address', 'safe'),
			// The following rule is used by search().
			array('id, code, name, address, phone, mobile, email, salary, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'employeeBreaks' => array(self::HAS_MANY, 'EmployeeBreak', 'employee_id'),
			'employeeTrips' => array(self::HAS_MANY, 'EmployeeTrip', 'employee_id'),
			'employeeWorks' => array(self::HAS_MANY, 'EmployeeWork', 'employee_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'code' => 'Code',
			'name' => 'Name',
			'address' => 'Address',
			'phone' => 'Phone',
			'mobile' => 'Mobile',
			'email' => 'Email',
			'salary' => 'Salary',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('code', $this->code, true);
		$criteria->compare('name', $this->name, true);
		$criteria->compare('address', $this->address, true);
		$criteria->compare('phone', $this->phone, true);
		$criteria->compare('mobile', $this->mobile, true);
		$criteria->compare('email', $this->email, true);
		$criteria->compare('salary', $this->salary, true);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}