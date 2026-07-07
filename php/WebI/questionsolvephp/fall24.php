<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        num_of_students: <input type="number" name="student"><br>
        slice_per_std: <input type="number" name="slice"><br>
        slices_per_pizza: <input type="number" name="pizza"><br>
        <button name="submit">Calculate</button>
    </form>

    <?php 
    if(isset($_POST["submit"])){
        $student = $_POST["student"];
        $slice = $_POST["slice"];
        $pizza = $_POST["pizza"];
        
        // Calculations
        $total_pizza_need = ceil(($student * $slice) / $pizza);
        $leftover = ($total_pizza_need * $pizza) - ($student * $slice);
        $per_slice_cost = (1050 / $pizza);
        $wasted = ($per_slice_cost * $leftover);
        
        // Output
        echo "Total pizzas to order: " . $total_pizza_need . "<br>";
        echo "Leftover slices: " . $leftover . "<br>";
        echo "Money wasted: " . round($wasted, 2) . " BDT<br>";
    }
    ?>
</body>
</html>
