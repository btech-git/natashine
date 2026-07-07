<?php

class InvoiceFood extends CComponent
{
	public $header;
	public $details;

	public function __construct($header, array $details)
	{
		$this->header = $header;
		$this->details = $details;
	}
	
	public function generateCodeNumber($currentMonth, $currentYear)
	{
		$invoiceFoodHeader = InvoiceFoodHeader::model()->find(array(
			'order' => 'id DESC',
		));
		
		if ($invoiceFoodHeader !== null)
			$this->header->setCodeNumber($invoiceFoodHeader->cn_ordinal, $invoiceFoodHeader->cn_month, $invoiceFoodHeader->cn_year);
		
		$this->header->setCodeNumberByNext($currentMonth, $currentYear);
	}
	
	public function addDetails()
	{
		$detail = new InvoiceFoodDetail();

		$this->details[] = $detail;
	}
	
	public function removeDetailAt($index)
	{
		array_splice($this->details, $index, 1);
	}

	public function validate()
	{
		$valid = $this->header->validate();

		if (count($this->details) > 0)
		{
			foreach ($this->details as $detail)
			{
				$fields = array('quantity, unit_price, item_name');
				$valid = $detail->validate($fields) && $valid;
			}
		}
		else
			$valid = false;

		return $valid;
	}
    
    public function flush()
	{
		$valid = $this->header->save(false);
		foreach ($this->details as $detail)
		{
			if ($detail->quantity <= 0) continue;
			
			if ($detail->isNewRecord)
				$detail->invoice_food_header_id = $this->header->id;
			
			$valid = $detail->save(false) && $valid;
		}

		return $valid;
	}

	public function save($dbConnection)
	{
		$dbTransaction = $dbConnection->beginTransaction();
		try
		{
			$valid = $this->validate() && $this->flush();
			if ($valid)
				$dbTransaction->commit();
			else
				$dbTransaction->rollback();
		}
		catch (Exception $e)
		{
			$dbTransaction->rollback();
			$valid = false;
		}

		return $valid;
	}
	
	public function getSubTotal()
	{
		$total = 0.00;
		foreach ($this->details as $detail)
			$total += $detail->total;

		return $total;
	}
	
	public function getCalculatedTax()
	{
		return $this->subTotal * ($this->header->tax / 100);
	}

	public function getGrandTotal()
	{
		return $this->subTotal + $this->header->shipping_fee + $this->calculatedTax;
	}
}
