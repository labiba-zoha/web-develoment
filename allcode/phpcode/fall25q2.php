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
    <button name="submit">calcuate</button>

    </form>

    <?php 
    if(isset($_POST["submit"])){
        $item= $_POST["item"];
        $days=$_POST["day"];
        $target=$_POST["tar"];

        $total_item_sold=($item*$days);
        echo" toal items sold: $total_item_sold";

        if($total_item_sold>=500)
            echo"<b>Excellent</b>";
        elseif($total_item_sold<500 && $total_item_sold>=300)
             echo"<b>good</b>";
            elseif($total_item_sold<300 && $total_item_sold>=150)
                 echo"<b>averge</b>";
                elseif($total_item_sold<150)
                     echo"<b>poor</b>";

       
                
       if($target==$total_item_sold)
        echo"target meet exactly";
       if($total_item_sold>$target)
        echo" above target by".($total_item_sold-$target); 
    if($total_item_sold<$target)
        echo" below target by".($target-$total_item_sold);  
             



    }
    
    ?>
</body>
</html>