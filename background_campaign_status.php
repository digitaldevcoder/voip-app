<?php
include("database-connect.php");
include("core.php");


$subscriberResult = mysqli_query(
    $conn,
    "SELECT subscriber_count FROM schedule_campaign LIMIT 1"
);


$countResult = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM schedule_campaign"
);

if ($subscriberResult && $countResult) {

    $subscriberRow = mysqli_fetch_assoc($subscriberResult);
    $countRow = mysqli_fetch_assoc($countResult);

    $data = [
        "subscriber" => (int)$subscriberRow['subscriber_count'],
        "remainder"  => (int)$countRow['total']
    ];

    echo json_encode($data);
} else {
    echo json_encode(["status" => "error"]);
}
?>
