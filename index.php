<?php

class BankAccount
{

    private $balance = 0;
    private string $warning;


    public function deposit(int $amount)
    {


        if ($amount < 0) {
            $this->warning = "You can't Deposit a negative amount.";
            return;
        }
        $this->balance += $amount;
    }
    public function withdraw(int $amount)
    {
        if ($amount < 0) {
            $this->warning = "You can't withdraw a negative amount.";
            return;
        }

        if ($amount > $this->balance) {
            $this->warning = "Insufficient balance.";
            return;
        }

        $this->balance -= $amount;
    }
    public function currentBalance()
    {
        return $this->balance;
    }
    public function getWarning()
    {

        return $this->warning;
    }
}

$bankAccount1 = new BankAccount;

$bankAccount1->deposit(100);
$bankAccount1->withdraw(50);

echo $bankAccount1->currentBalance() . "\n";
echo $bankAccount1->getWarning();
