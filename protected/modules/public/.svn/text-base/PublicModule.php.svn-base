<?php

class PublicModule extends CWebModule
{
	public function init()
	{
		$this->setImport(array(
			'public.models.*',
			'public.components.*',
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
