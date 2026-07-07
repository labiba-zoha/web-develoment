<?php
    $server = "localhost";
    $user = "root";
    $password = "";
    $dbname = "sundarban";
    $port = 3307;

    //Create connection
    $conn = new mysqli($server, $user, $password, $dbname, $port);

    //Check connection
    if($conn->connect_error){
        die("Connection failed: " . $conn->connect_error);
    }

    //Task 1
    $sql1 = "SELECT CategoryName, sum(Revenue) as totalRevenue
            FROM sales_data
            GROUP BY CategoryName;";
    $result = $conn->query($sql1); 
    while($row = $result->fetch_assoc()){
        echo $row['CategoryName']. " ". $row['totalRevenue']. "<br>";
    }

    //Task 2
    $sql2 = "UPDATE sales_data
            SET CategoryName = 'Low Performing'
            WHERE Revenue < 40000;";
    $conn->query($sql2); 

    //Task 3
    $sql3 = "UPDATE sales_data
            SET Revenue = Revenue + Revenue * .1
            WHERE Revenue > 70000;";
    $conn->query($sql3);

    $sql4 = "Select * from sales_data;";
    $result = $conn->query($sql4);
    $e_count = 0;
    $f_count = 0;
    $l_count = 0;
    $e_revenue = 0;
    $f_revenue = 0;
    $l_revenue = 0;

    while($row = $result->fetch_assoc()){
        if($row['CategoryName'] == 'Electronics'){
            $e_count++;
            $e_revenue += $row['Revenue'];
        }
        if($row['CategoryName'] == 'Furniture'){
            $f_count++;
            $f_revenue += $row['Revenue'];
        }
        if($row['CategoryName'] == 'Low Performing'){
            $l_count++;
            $l_revenue += $row['Revenue'];
        }
    }
    $e_avg = $e_revenue / $e_count;
    $f_avg = $f_revenue / $f_count;
    $l_avg = $l_revenue / $l_count;
    
    $result = $conn->query($sql4);
    while($row = $result->fetch_assoc()){
        if($row['CategoryName'] == 'Electronics'){
            if($row['Revenue'] > $e_avg){
                echo $row['ProductName'] . " " . $row['CategoryName'] . " Top seller <br>";
            } else {
                echo $row['ProductName'] . " " . $row['CategoryName'] . " Regular seller <br>";
            }
        }
        if($row['CategoryName'] == 'Furniture'){
            if($row['Revenue'] > $f_avg){
                echo $row['ProductName'] . " " . $row['CategoryName'] . " Top seller <br>";
            } else {
                echo $row['ProductName'] . " " . $row['CategoryName'] . " Regular seller <br>";
            }
        }
        if($row['CategoryName'] == 'Low Performing'){
            if($row['Revenue'] > $l_avg){
                echo $row['ProductName'] . " " . $row['CategoryName'] . " Top seller <br>";
            } else {
                echo $row['ProductName'] . " " . $row['CategoryName'] . " Regular seller <br>";
            }
        }
    }



?>