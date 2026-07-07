<?php


$server = "localhost";
    $user = "root";
    $password = "";
    $dbname = "uiutech_final";
    $port = 3306;

    $conn = new mysqli($server, $user, $password, $dbname, $port);

    $sql1="SELECT COUNT(EmployeeID) as totalnumber,PerformanceRating
FROM
employee
GROUP by PerformanceRating;";
$result= $conn->query($sql1);

while($row= $result->fetch_assoc()){
    echo $row['totalnumber']. " ". $row['PerformanceRating']."<br>";

}
$sql4="SELECT DepartmentName,COUNT(EmployeeID) as num_of_employ
FROM
employee
GROUP by DepartmentID
ORDER  by num_of_employ DESC;";

$result=$conn->query($sql4);
while($row=$result->fetch_assoc()){
    echo $row['DepartmentName']." ".$row['num_of_employ']."<br>";


}

$sql2="UPDATE employee
SET PerformanceRating='C'
WHERE
salary<40000 and PerformanceRating!='D';";

$result=$conn->query($sql2);

$sql3="UPDATE employee
SET salary=salary+5000
WHERE
salary>50000 and salary=salary+5000<=60000;";
$result=$conn->query($sql3);


?>