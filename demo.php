<?php
include 'db.php';

if(isset($_POST['name'])){
    $id = $_POST['id'];
    $name   = $_POST['name'];
    $salary = $_POST['salary'];
    $department     = $_POST['department'];

    $stmt = $conn->prepare("INSERT INTO employee_db (id, name, salary, department) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isds", $id, $name, $salary, $department);

    if($stmt->execute()){
        echo "Employee added successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
}

if(isset($_POST['delete_id'])){
    $id = $_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM employee_db WHERE id=?");
    $stmt->bind_param("i", $id);

    if($stmt->execute()){
        echo "Employee deleted successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>