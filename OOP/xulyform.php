<?php
class Student {
    public string $name;
    public int $age;

    public function __construct(string $name, int $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function showInfo(): void {
        echo "Tên: {$this->name} - Tuổi: {$this->age}";
    }
}
$name = $_POST['name'];
$age = $_POST['age'];
$student = new Student($name, $age);
$student->showInfo();
?>