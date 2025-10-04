<?php
//Task 5: Variable Scope

$course = "Web Development";
function showCourse() {
	echo $course;
}
showCourse();

// The code gives an error because the function can't access the variable defined outside it.

?>