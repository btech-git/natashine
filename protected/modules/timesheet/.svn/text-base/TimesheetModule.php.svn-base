<?php

class TimesheetModule extends CWebModule
{
	public function init()
	{
		$this->setImport(array(
			'timesheet.models.*',
			'timesheet.components.*',
		));
	}

	public function beforeControllerAction($controller, $action)
	{
		if (parent::beforeControllerAction($controller, $action))
			return true;
		else
			return false;
	}
}
