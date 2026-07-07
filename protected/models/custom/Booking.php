<?php

class Booking extends BookingBase
{
	public $specs = array();
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getAnnum()
	{
		return ($this->membership === null) ? 0.00 : $this->price * $this->membership->week;
	}
	
	public function afterFind()
	{
		parent::afterFind();
		
		$specs = array();
		foreach ($this->bookingSpecifications as $bookingSpecification)
		{
			$specs[$bookingSpecification->specification_id] = 1;
		}
		
		$this->specs = $specs;
	}
	
	public function afterSave()
	{
		parent::afterSave();
		
		if (!$this->isNewRecord)
		{
			BookingSpecification::model()->deleteAllByAttributes(array('booking_id' => $this->id));
		}
		
		foreach ($this->specs as $specId => $specAllowed)
		{
			if ($specAllowed)
			{
				$bookingSpecification = new BookingSpecification();
				$bookingSpecification->booking_id = $this->id;
				$bookingSpecification->specification_id = $specId;
				$bookingSpecification->save();
			}
		}
	}
}