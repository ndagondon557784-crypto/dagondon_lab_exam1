<?php

session_start();
include "Student.php";

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];

$student = new Student($id,$name,$email,$course);

$_SESSION['students'][] = $student->displayStudent();

header("Location: index.php");

?>