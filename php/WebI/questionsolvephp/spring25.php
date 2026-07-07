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

    if(isset($_POST["submit"])){
        $attend= $_POST["attendance"];
        $cost=$_POST["cost"];
        $capa=$_POST["capa"];
        $total_ven=ceil($attend/$capa);
        $empty_seat=(($total_ven*$capa)-$attend);
        $wasted_money=($empty_seat*$cost);
        echo"the total venu is $attend ,empty seat is $empty_seat and wasted money is $wasted_money";


    }
    
    ?>
   

</body>
</html>