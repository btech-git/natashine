<?php

class Content extends ContentBase
{
	public $file;
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getFilenameImage()
	{
		return $this->id . '.' . $this->filename;
	}
	
	protected function beforeValidate()
	{
		if (parent::beforeValidate())
		{
			if ($this->file)
				$this->filename = $this->file->extensionName;

			return true;
		}
		else
		{
			return false;
		}
	}
}