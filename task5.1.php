<?php
//Task 5: Variable Scope

$course = "Web Development";
function showCourse() {
	global $course; 
	echo $course;
}
showCourse();

?>