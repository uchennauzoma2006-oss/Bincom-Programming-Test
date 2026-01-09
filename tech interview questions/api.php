<?php
require 'db.php';
header('Content-Type: application/json; charset=utf-8');

$action = isset($_GET['action']) ? $_GET['action'] : null;

if ($action === 'get_lgas') {
    // Return all LGAs (optionally by state)
    $state_id = isset($_GET['state_id']) ? (int)$_GET['state_id'] : null;
    if ($state_id) {
        $query = "SELECT lga_id, lga_name FROM lga WHERE state_id = $state_id ORDER BY lga_name";
    } else {
        $query = "SELECT lga_id, lga_name FROM lga ORDER BY lga_name";
    }
    $result = mysqli_query($conn, $query);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    echo json_encode($data);
    exit;
}

if ($action === 'get_wards') {
    $lga_id = isset($_GET['lga_id']) ? (int)$_GET['lga_id'] : 0;
    $query = "SELECT ward_id, ward_name FROM ward WHERE lga_id = $lga_id ORDER BY ward_name";
    $result = mysqli_query($conn, $query);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    echo json_encode($data);
    exit;
}

if ($action === 'get_polling_units') {
    $ward_id = isset($_GET['ward_id']) ? (int)$_GET['ward_id'] : 0;
    $query = "SELECT uniqueid, polling_unit_name FROM polling_unit WHERE ward_id = $ward_id ORDER BY polling_unit_name";
    $result = mysqli_query($conn, $query);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    echo json_encode($data);
    exit;
}

if ($action === 'get_polling_unit_results') {
    $uniqueid = isset($_GET['uniqueid']) ? (int)$_GET['uniqueid'] : 0;
    $query = "SELECT party_abbreviation, party_score FROM announced_pu_results WHERE polling_unit_uniqueid = $uniqueid ORDER BY party_abbreviation";
    $result = mysqli_query($conn, $query);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    echo json_encode($data);
    exit;
}

if ($action === 'get_lga_totals') {
    $lga_id = isset($_GET['lga_id']) ? (int)$_GET['lga_id'] : 0;
    // Sum party scores across all polling units under the LGA
    $query = "SELECT apr.party_abbreviation, SUM(apr.party_score) AS total_score
            FROM announced_pu_results apr
            JOIN polling_unit pu ON pu.uniqueid = apr.polling_unit_uniqueid
            WHERE pu.lga_id = $lga_id
            GROUP BY apr.party_abbreviation
            ORDER BY apr.party_abbreviation";
    $result = mysqli_query($conn, $query);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    echo json_encode($data);
    exit;
}

echo json_encode(['error' => 'invalid_action']);

