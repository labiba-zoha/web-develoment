<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
         attendes: <input type="number" name="attendance"><br>
    cost_per: <input type="number" name="cost"><br>
    capacirt: <input type="number" name="capa"><br>
    <button name="submit">calcuate</button>

    </form>

   <?php 

// 1. Define the function
function calculateEventCosts($attend, $cost, $capa) {
    $total_venue = ceil($attend / $capa);
    $empty_seat = (($total_venue * $capa) - $attend);
    $wasted_money = ($empty_seat * $cost);

    echo "The total attendance is $attend, empty seat count is $empty_seat, and wasted money is $$wasted_money";
}

// 2. Check for form submission and call the function
if(isset($_POST["submit"])){
    $attend = $_POST["attendance"];
    $cost = $_POST["cost"];
    $capa = $_POST["capa"];
    
    // Calling the function with the form inputs
    calculateEventCosts($attend, $cost, $capa);
}

?>
   

</body>
</html>