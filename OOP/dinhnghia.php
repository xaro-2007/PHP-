<?php
class Xe {
    public string $ten;
    public string $mau;

    public function showInfo(): void {
        echo "{$this->ten} - {$this->mau}";
    }
}

$xe1 = new Xe();
$xe1->ten = "Xe máy";
$xe1->mau = "Đỏ";

$xe1->showInfo();   

echo "Xe có tên là: " . $xe1->ten;
echo "Xe có màu là: " . $xe1->mau;

?>





































