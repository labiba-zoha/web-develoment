<?php
    $server = "localhost";
    $user = "root";
    $password = "";
    $dbname = "campus_library";
    $port = 3306;

    $conn = new mysqli($server, $user, $password, $dbname, $port);

    $sql1 = "SELECT Status, COUNT(LoanID) as totalNo
FROM book_loans
GROUP BY Status
HAVING totalNo > 1;";

    $result = $conn->query($sql1);

    while($row = $result->fetch_assoc()){
        echo $row['Status'] ." ". $row['totalNo']. "<br>";
    }

    $sql4 = "SELECT BookTitle, sum(PenaltyFee) as totalFee
FROM book_loans
GROUP BY BookTitle
ORDER by totalFee DESC;";

    $result = $conn->query($sql4);

    while($row = $result->fetch_assoc()){
        echo $row['BookTitle'] ." ". $row['totalFee']. "<br>";
    }

    $sql3 = "UPDATE book_loans
SET PenaltyFee = PenaltyFee*1.1
WHERE PenaltyFee > 20 AND PenaltyFee*1.1 < 50;";
    $result = $conn->query($sql3);

    $sql2 = "UPDATE book_loans
SET Status = 'Grace Period', PenaltyFee = 0
WHERE Status = 'Overdue' AND DaysOverdue < 7;";
    $result = $conn->query($sql2);
?>