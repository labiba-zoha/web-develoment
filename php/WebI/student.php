<?php
    class Student{
        public $name;
        public $cg;

        function __construct($name, $cg)
        {
           $this->name = $name;
           $this->cg = $cg;
        }

        function getCG(){
            return $this->cg;
        }
    }

    $s1 = new Student("Rakib", 3.85);
    echo $s1->name. "<br>";
    echo $s1->getCG();
    echo "<br> This is from student.php class <br>";
    
?>