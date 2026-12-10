<?php
class Student {
    public function __construct(
        public string $name, 
        public int $age, 
        public string $class) {
            if ($age < 0) {
                throw new InvalidArgumentException("Tuổi không hợp lệ");
            }
        }
}   

$student1 = new Student("Nguyễn Văn A", 20, "Lớp 1");
echo "Tên: " . $student1->name . "<br>";
echo "Tuổi: " . $student1->age . "<br>";
echo "Lớp: " . $student1->class . "<br>";

echo "Tên là: ". $student1->name . "Tuổi là: " . $student1->age . "Lớp là: " . $student1->class . "<br>";

?>