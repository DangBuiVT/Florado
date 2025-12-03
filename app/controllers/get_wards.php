<?php
include __DIR__ . '/../../config/db.php';

$city_id = $_GET['city_id'];

$stmt = $db->prepare("SELECT id, ward_name FROM wards WHERE city_id = ? ORDER BY ward_name ASC");
$stmt->bind_param("i", $city_id);
$stmt->execute();
$result = $stmt->get_result();

$wards = [];

while ($row = $result->fetch_assoc()) {
    $wards[] = $row;
}

echo json_encode($wards);
exit;