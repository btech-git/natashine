<?php

class ActiveRecord extends CActiveRecord
{
	const ACTIVE = 0;
	const INACTIVE = 1;
	const ACTIVE_LITERAL = 'Active';
	const INACTIVE_LITERAL = 'Inactive';
	
	const MALE_LITERAL = 'Male';
	const FEMALE_LITERAL = 'Female';
	
	const TYPE_A_LITERAL = 'Request a Quote';
	const TYPE_B_LITERAL = 'Make a Booking';
	
	const CARPET_Y_LITERAL = 'Yes';
	const CARPET_N_LITERAL = 'No';
	
	const CONTACT_B_LITERAL = 'Email';
	const CONTACT_A_LITERAL = 'Telephone';
	
	public function getStatusType()
	{
		return ($this->type) ? self::TYPE_B_LITERAL : self::TYPE_A_LITERAL;
	}
	
	public function getStatusContact()
	{
		return ($this->type) ? self::CONTACT_B_LITERAL : self::CONTACT_A_LITERAL;
	}
	
	public function getStatusCarpetClean()
	{
		return ($this->gender) ? self::CARPET_N_LITERAL : self::CARPET_Y_LITERAL;
	}
	
	public function getStatusGender()
	{
		return ($this->gender) ? self::FEMALE_LITERAL : self::MALE_LITERAL;
	}
	
	public function getStatus()
	{
		return ($this->is_inactive) ? self::INACTIVE_LITERAL : self::ACTIVE_LITERAL;
	}
	
	public function scopes()
	{
		$alias = $this->getTableAlias();
		
		return array(
			'active'=>array(
				'condition'=>"{$alias}.is_inactive = :is_inactive",
				'params'=>array(':is_inactive'=>self::ACTIVE),
			),
			'inactive'=>array(
				'condition'=>"{$alias}.is_inactive = :is_inactive",
				'params'=>array(':is_inactive'=>self::INACTIVE),
			),
			'latest'=>array(
				'order'=>"{$alias}.id DESC",
			),
			'oldest'=>array(
				'order'=>"{$alias}.id ASC",
			),
		);
	}

	public function limit($num = 10)
	{
		$this->getDbCriteria()->mergeWith(array('limit'=>$num));

		return $this;
	}
	
	public function defaultScope()
	{
		$alias = $this->getTableAlias(false, false);

		return array(
			'condition' => "{$alias}.is_inactive = :is_inactive",
			'params' => array(':is_inactive' => self::ACTIVE),
		);
	}
}