<!DOCTYPE html>
<html lang="en">
<body>
    <h1>This is a heading from HTML</h1>

    <form action="" method="post">
        Name: <input type="text" name="name"> <br>
        Email: <input type="text" name="email"> <br>
        <button name="submit">Submit</button>
    </form>

    <?php
        echo "Hello world";
        echo "<h1>Heading from PHP </h1>";

        $name = "Mahmudul Hasan";
        $age = 26;

        echo "My name is $name and age is $age <br>";
        echo "My name is ". $name. " and age is ". $age . "<br>";

        function sum($a,$b){
            return $a+$b;
        }

        echo sum(7,8);
        echo "<br>";

        if($age >=18)
            echo "Adult <br>";
        else
            echo "Child <br>";

        for($i=1; $i<=5; $i++){
            echo "Iteration $i ";
        }
        echo "<br>";

        echo str_replace("Hasan", "Hossain", $name);
        echo "<br>";
        
        $student = [
            "name" =>"Mahmudul",
            "cg" => 3.85,
            "batch" => "18 batch"
        ];

        echo $student["batch"];
        echo "<br>";

        if(isset($_POST["submit"])){
            $name = $_POST["name"];
            $email = $_POST["email"];

            echo "Name is $name and email is $email <br>";
        }
    ?>

</body>
</html>