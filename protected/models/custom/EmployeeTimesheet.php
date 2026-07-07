<?php

class EmployeeTimesheet extends EmployeeTimesheetBase
{
	public $check_in_hour;
	public $check_in_minute;
	public $check_in_second;
	public $check_out_hour;
	public $check_out_minute;
	public $check_out_second;
	public $previous_record;
	public $next_record;
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function afterFind()
	{
		$this->check_in_hour = substr($this->check_in, 0, 2);
		$this->check_in_minute = substr($this->check_in, 3, 2);
		$this->check_in_second = substr($this->check_in, 6, 2);
		
		$this->check_out_hour = substr($this->check_out, 0, 2);
		$this->check_out_minute = substr($this->check_out, 3, 2);
		$this->check_out_second = substr($this->check_out, 6, 2);
	}
	
	public function afterSave()
	{
		parent::afterSave();
		
		if ($this->scenario === 'update')
		{
			if ($this->previous_record !== null)
			{
				$this->previous_record->check_out = $this->check_in;
				$this->previous_record->save();
			}
			if ($this->next_record !== null)
			{
				$this->next_record->check_in = $this->check_out;
				$this->next_record->save();
			}
		}
	}
	
	public function authenticateCheckIn($attribute, $params)
	{
		if ($this->check_in >= $this->check_out)
			$this->addError($attribute, 'Current check in time must be smaller than current check out time.');
		else if ($this->previous_record !== null && $this->check_in <= $this->previous_record->check_in)
			$this->addError($attribute, 'Current check in time must be larger than previous check in time.');
	}
	
	public function authenticateCheckOut($attribute, $params)
	{
		if ($this->check_out <= $this->check_in)
			$this->addError($attribute, 'Current check out time must be larger than current check in time.');
		else if ($this->next_record !== null && $this->check_out >= $this->next_record->check_out)
			$this->addError($attribute, 'Current check out time must be smaller than next check out time.');
	}
}