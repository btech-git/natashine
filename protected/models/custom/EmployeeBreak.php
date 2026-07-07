<?php

class EmployeeBreak extends EmployeeBreakBase
{
	public $hour;
	public $minute;
	public $second;
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function afterFind()
	{
		$this->hour = substr($this->check_out, 0, 2);
		$this->minute = substr($this->check_out, 3, 2);
		$this->second = substr($this->check_out, 6, 2);
	}
}