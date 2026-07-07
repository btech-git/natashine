<?php

class Member extends MemberBase
{
	public $current_password = '';
	public $new_password = '';
	public $confirm_password = '';
	public $verifyCode;
	
	const CN_CONSTANT = 'MEB';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
	public function generateCodeNumber($currentYear)
	{
		$model = Member::model()->find(array(
			'order' => 'id DESC',
		));

		if ($model !== null)
			$this->setCodeNumber($model->cn_ordinal, $model->cn_year);

		$this->setCodeNumberByNext($currentYear);
	}
	
	public function getCodeNumber()
    {
        return sprintf('%04d%04d', $this->cn_year, $this->cn_ordinal);
    }
	
	public function setCodeNumber($cnOrdinal, $cnYear)
    {
		$this->cn_ordinal = $cnOrdinal;
        $this->cn_year = $cnYear;
    }
	
	public function setCodeNumberByNext($currentYear)
    {
        $ordinal = $this->cn_ordinal;
		
        if ($currentYear > $this->cn_year) 
            $ordinal = 0;
        
		$this->setCodeNumber($ordinal + 1, $currentYear);
    }
	
	public function getName()
	{
		return $this->first_name . ' ' . $this->last_name;
	}
	
	public function getInfo()
	{
		return $this->name . '<br/> ( ' . $this->getCodeNumber() . ' ) ';
	}

	public function getHash($word)
	{
		return sha1($this->username . $word . $this->salt);
	}
	
	public function checkPassword($password)
	{
		return $this->password === $this->getHash($password);
	}
	
	protected function beforeSave()
	{
		if (parent::beforeSave())
		{
			if ($this->isNewRecord)
			{
				$this->activation_number = md5(uniqid());
				$this->is_inactive = ActiveRecord::INACTIVE;
			}
			
			$this->salt = md5(uniqid());
			$this->password = $this->getHash($this->new_password);

			return true;
		}
		else
			return false;
	}

	public function authenticatePassword($attribute, $params)
	{
		if (!$this->checkPassword($this->$attribute))
			$this->addError($attribute, 'Password is incorrect');
	}
}