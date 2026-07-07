<?php

class UserIdentity extends CUserIdentity
{
	private $_id;
	private $_name;

	public function getId()
	{
		return $this->_id;
	}
	
	public function getName()
	{
		return $this->_name;
	}
	
	public function authenticate()
	{
		$record = Employee::model()->active()->findByAttributes(array('code' => $this->username));

		if ($record === null)
			$this->errorCode = self::ERROR_USERNAME_INVALID;
		else
		{
			$this->_id = $record->id;
			$this->_name = $record->name;
			$this->setState('table', $record->tableName());
			$this->errorCode = self::ERROR_NONE;
		}

		return !$this->errorCode;
	}
}