<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Night Calculator</title>
</head>
<body>

    <form action="" method="post">
        Attendees: <input type="number" name="attendance" required><br>
        Ticket Price: <input type="number" name="cost" required><br>
        Capacity: <input type="number" name="capa" required><br>
        <button name="submit">Calculate</button>
    </form>

    <br>

<?php 

// 1. Define the function to print the exact sample output format
function calculateEventCosts($attend, $cost, $capa) {
    $total_venue = ceil($attend / $capa);
    $empty_seat = (($total_venue * $capa) - $attend);
    $wasted_money = $empty_seat * $cost;

    // Use <pre> to maintain plain text spacing and tabs in HTML
    echo "<pre>";
    echo "Attendees\tSeat Capacity\tTicket Price\tTotal Screens\tEmpty Seats\tWasted Money\n";
    echo $attend . "\t\t" . 
         $capa . "\t\t" . 
         $cost . "\t\t" . 
         $total_venue . "\t\t" . 
         $empty_seat . "\t\t" . 
         number_format($wasted_money) . "\n";
    echo "</pre>";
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