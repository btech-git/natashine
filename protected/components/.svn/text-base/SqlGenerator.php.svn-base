<?php

class SqlGenerator extends CComponent
{
	public static function attendanceData()
	{
		$sql = "SELECT id, date, check_in, check_out, TIMEDIFF(check_out, check_in) AS total, activity_status
				FROM " . EmployeeTimesheet::model()->tableName() . "
				WHERE date = :date AND employee_id = :employee_id AND is_inactive = 0
				ORDER BY check_in ASC";

		return $sql;
	}
	
	public static function attendanceReport()
	{
		$sql = "SELECT date, check_in, TIMEDIFF(check_out, check_in) AS total, activity_status
				FROM " . EmployeeTimesheet::model()->tableName() . "
				WHERE employee_id = :employee_id AND date BETWEEN :start_date AND :end_date AND is_inactive = 0";

		return $sql;
	}
	
	public static function attendanceReportCount()
	{
		$sql = "SELECT COUNT(*) 
				FROM " . EmployeeTimesheet::model()->tableName() . "
				WHERE employee_id = :employee_id AND date BETWEEN :start_date AND :end_date AND is_inactive = 0";

		return $sql;
	}
}
