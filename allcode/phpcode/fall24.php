<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizza Party Calculator</title>
</head>
<body>
    <form action="" method="post">
        num_of_students: <input type="number" name="student" required><br>
        slice_per_std: <input type="number" name="slice" required><br>
        slices_per_pizza: <input type="number" name="pizza" required><br>
        <button name="submit">Calculate</button>
    </form>

    <br>

    <?php 
    
    // 1. Define the calculation function
    function calculatePizzaOrder($student, $slice, $pizza) {
        $total_slices_needed = $student * $slice;
        
        // Calculations
        $total_pizza_need = ceil($total_slices_needed / $pizza);
        $leftover = ($total_pizza_need * $pizza) - $total_slices_needed;
        $per_slice_cost = (1050 / $pizza); // Assuming a flat cost of 1,050 BDT per pizza
        $wasted = $per_slice_cost * $leftover;
        
        // Output results
        echo "Total pizzas to order: " . $total_pizza_need . "<br>";
        echo "Leftover slices: " . $leftover . "<br>";
        echo "Money wasted: " . round($wasted, 2) . " BDT<br>";
    }

    // 2. Check for form submission and call the function
    if(isset($_POST["submit"])){
        $student = $_POST["student"];
        $slice = $_POST["slice"];
        $pizza = $_POST["pizza"];
        
        // Calling the function with the form inputs
        calculatePizzaOrder($student, $slice, $pizza);
    }
    ?>
</body>
</html>