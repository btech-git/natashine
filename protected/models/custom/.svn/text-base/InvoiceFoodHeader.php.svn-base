<?php

class InvoiceFoodHeader extends InvoiceFoodHeaderBase
{
	const CN_CONSTANT = 'INVF';
	
	const UNPAID = 0;
	const PAID = 1;
	
	const PAID_LITERAL = 'Paid';
	const UNPAID_LITERAL = 'Outstanding';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getStatusInvoice()
	{
		return ($this->is_paid) ? self::PAID_LITERAL : self::UNPAID_LITERAL;
	}
	
	public function normalizeCnMonthBy($romanNum)
	{
        $arr = array_flip(array('I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'));

        if ($romanNum === '')
            $this->cn_month = '';
        else {
            $romanNum = strtoupper($romanNum);
            $this->cn_month = isset($arr[$romanNum]) ? $arr[$romanNum] + 1 : 0;
        }
	}
	
	public function getSubTotal()
	{
		$total = 0.00;
		foreach ($this->invoiceFoodDetails as $detail)
			$total += $detail->total;

		return $total;
	}
	
	public function getCalculatedTax()
	{
		return $this->subTotal * ($this->tax / 100);
	}

	public function getGrandTotal()
	{
		return $this->subTotal + $this->shipping_fee +  $this->calculatedTax;
	}
}