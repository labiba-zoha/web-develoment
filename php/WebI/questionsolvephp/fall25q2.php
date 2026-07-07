<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        items_sold: <input type="number" name="item"><br>
        number_days: <input type="number" name="day"><br>
        target: <input type="number" name="tar"><br>
        <button type="submit" name="submit">Calculate</button>
    </form>

    <?php 
    if(isset($_POST["submit"])){
        $item = $_POST["item"];
        $days = $_POST["day"];
        $target = $_POST["tar"];

        $total_item_sold = ($item * $days);
        echo "Total items sold: " . $total_item_sold . "<br>";

        // Standardized if/elseif structure with curly braces
        if ($total_item_sold >= 500) {
            echo "<b>Excellent</b><br>";
        } elseif ($total_item_sold >= 300) {
            echo "<b>Good</b><br>";
        } elseif ($total_item_sold >= 150) {
            echo "<b>Average</b><br>";
        } else {
            echo "<b>Poor</b><br>";
        }
                
        if ($target == $total_item_sold) {
            echo "Target met exactly<br>";
        } elseif ($total_item_sold > $target) {
            echo "Above target by " . ($total_item_sold - $target) . "<br>"; 
        } else {
            echo "Below target by " . ($target - $total_item_sold) . "<br>";  
        }
    }
    ?>
</body>
</html>
