<?php
class BankAccount{
    private float $balance=0;

    public function deposit(float $amount):void{
        if($amount<=0){
            throw new InvalidArgumentException("Số tiền gửi phải lớn hơn 0");
        }
        $this->balance+=$amount;
    }
    public function getBalance():float{
        return $this->balance;
    }
}
$naptien = new BankAccount();
$naptien->deposit(1000);
$naptien->getBalance();
echo "Số dư hiện tại: ".$naptien->getBalance()." VNĐ";
?>