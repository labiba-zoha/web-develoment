<!DOCTYPE html>
<html lang="en">
<body>
    <form action="" method="post">
        CT1: <input type="text" name="ct1"><br>
        CT2: <input type="text" name="ct2"><br>
        CT3: <input type="text" name="ct3"><br>
        Mid: <input type="text" name="mid"><br>
        Final: <input type="text" name="final"><br>

        <button name="submit">Calculate</button>
    </form>

    <?php
        if(isset($_POST["submit"])){
            $ct1 = $_POST["ct1"];
            $ct2 = $_POST["ct2"];
            $ct3 = $_POST["ct3"];
            $mid = $_POST["mid"];
            $final = $_POST["final"];

            $bestTwoAvg = ($ct1+$ct2+$ct3 - min($ct1,$ct2,$ct3))/2;
            $total = $bestTwoAvg + $mid + $final;

            if($total < 54)
                $status = "Failed";
            else 
                $status = "Passed";

            echo "Best 2 CTs $bestTwoAvg <br>";
            echo "Mid: $mid <br>";
            echo "Final: $final <br>";
            echo "<b>Total: $total </b> <br>";
            echo "Status: $status";
        }

    ?>

    <!-- Table creation. Not part of the fall25 solution -->

    <form action="" method="post">
        Number of rows & columns: <input type="text" name="number"><br>
       <button name="submit2">Calculate</button>
    </form>

    <?php
        if(isset($_POST["submit2"])){
            $number = $_POST["number"];

            echo "<table border='1'>";
            for($i=1; $i<=$number; $i++){
                echo "<tr>";
                for($j=1; $j<=$number; $j++){
                    echo "<td style='color:red'>$i $j </td>";
                }

                echo "</tr>";
            }


            echo "</table>";



        }

    ?>

    <table>
        <tr>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    </table>
</body>
</html>