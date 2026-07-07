<?php

class Membership extends MembershipBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getMembershipPricing()
	{
		return $this->price * $this->week;
	}


	public function getInfo()
	{
		return $this->name . ' (x ' . $this->week . ' weeks) ';
	}
	
}
?>