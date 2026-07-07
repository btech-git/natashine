<?php

/**
 * @property integer $id
 * @property string $date
 * @property string $check_in
 * @property string $check_out
 * @property integer $employee_id
 * @property integer $activity_status
 * @property integer $is_inactive
 *
 * @property Employee $employee
 */
class EmployeeTimesheetBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblns_employee_timesheet';
	}

	public function rules()
	{
		return array(
			array('date, check_in, employee_id', 'required'),
			array('employee_id, activity_status, is_inactive', 'numerical', 'integerOnly'=>true),
			array('check_out, check_in_hour, check_in_minute, check_in_second, check_out_hour, check_out_minute, check_out_second', 'safe'),
//			array('check_in', 'authenticateCheckIn', 'on'=>'update'),
			array('check_out', 'authenticateCheckOut', 'on'=>'update'),
			// The following rule is used by search().
			array('id, date, check_in, check_out, employee_id, activity_status, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'employee' => array(self::BELONGS_TO, 'Employee', 'employee_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'date' => 'Date',
			'check_in' => 'Check In',
			'check_out' => 'Check Out',
			'employee_id' => 'Employee',
			'activity_status' => 'Activity Status',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('date', $this->date, true);
		$criteria->compare('check_in', $this->check_in, true);
		$criteria->compare('check_out', $this->check_out, true);
		$criteria->compare('employee_id', $this->employee_id);
		$criteria->compare('activity_status', $this->activity_status);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}