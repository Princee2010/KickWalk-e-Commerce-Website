<?php
include("db.php");

$action = $_GET['action'] ?? '';

if ($action === "fetch") {
    $res = $conn->query("SELECT * FROM events ORDER BY id DESC");
    $rows = [];
    while($row = $res->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows);
}
elseif ($action === "add") {
    $name = $_POST['name'];
    $date = $_POST['date'];
    $location = $_POST['location'];
    $desc = $_POST['description'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO events(name, date, location, description, status) VALUES(?,?,?,?,?)");
    $stmt->bind_param("sssss", $name, $date, $location, $desc, $status);
    $stmt->execute();
    echo "success";
}
elseif ($action === "update") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $date = $_POST['date'];
    $location = $_POST['location'];
    $desc = $_POST['description'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE events SET name=?, date=?, location=?, description=?, status=? WHERE id=?");
    $stmt->bind_param("sssssi", $name, $date, $location, $desc, $status, $id);
    $stmt->execute();
    echo "success";
}
elseif ($action === "delete") {
    $id = $_POST['id'];
    $stmt = $conn->prepare("DELETE FROM events WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo "success";
}
?>
