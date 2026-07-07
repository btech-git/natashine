<?php

class Service extends ServiceBase
{
	public $specs = array();
	
	public $files;
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function afterFind()
	{
		parent::afterFind();
		
		$specs = array();
		foreach ($this->serviceSpecifications as $serviceSpecification)
		{
			$specs[$serviceSpecification->specification_id] = 1;
		}
		
		$this->specs = $specs;
	}
	
	public function afterSave()
	{
		parent::afterSave();
		
		if (!$this->isNewRecord)
		{
			ServiceSpecification::model()->deleteAllByAttributes(array('service_id' => $this->id));
		}
		
		foreach ($this->specs as $specId => $specAllowed)
		{
			if ($specAllowed)
			{
				$serviceSpecification = new ServiceSpecification();
				$serviceSpecification->service_id = $this->id;
				$serviceSpecification->specification_id = $specId;
				$serviceSpecification->save();
			}
		}
	}
}