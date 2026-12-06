<?php
$name = "Nahid";
$id = "24-59062-3";
$dept = "Human";

echo "<h1> $name </h1>";
echo "<h3> $id </h3>";
echo "<h3> $dept </h3>";

$marks = array(
    "Cadd"=>100,
    "Compiler"=>93,
    "CG"=>89,
    "Eco"=>90,
    "Micro"=>90,
);

foreach($marks as $subjects=>$value){
    echo "$subjects : $value <br>";
}

function average(array $marks):float{
    $total = 0;
    foreach($marks as $x=>$y){
        $total += $y;
    }
    return $total/count($marks);
}

echo "<br><br>";
echo "Average: ".average($marks);


$Average = average($marks);
echo "<br>";

if($Average>=90){
    echo "Result : A+";
}
else if($Average>=50){
    echo "Result : PASS";
}
else{
    echo "Result : FAIL";
}

echo "<br><br>";

class Student{
    public $name;
    public $id;
    public $dept;

    function __construct(string $name, string $id, string $dept){
        $this->name = $name;
        $this->id = $id;
        $this->dept = $dept;
    }
    function getDetails(){
        echo $this->name . "<br>";
        echo $this->id . "<br>";
        echo $this->dept . "<br>";
    }
    function getAverage(array $marks):float{
        $total = 0;
        foreach($marks as $x=>$y){
        $total += $y;
        }
        return $total/count($marks);
    }
}

$student = new Student($name, $id, $dept);
echo $student->getDetails();

echo $student->getAverage($marks);


?>