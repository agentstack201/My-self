<?php
// Student details stored in variables
$name  = "abdulmonem ayed alshmmari";
$major = "computer science";
$score = 87;

// Determine the grade using conditional statements
if ($score >= 90) {
    $grade = "A";
} elseif ($score >= 80) {
    $grade = "B";
} elseif ($score >= 70) {
    $grade = "C";
} elseif ($score >= 60) {
    $grade = "D";
} else {
    $grade = "F";
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Student Grade</title></head>
<body style="font-family: Arial; padding: 30px;">
  <h1>Student Details</h1>
  <p>Name: <?php echo ucwords($name); ?></p>
  <p>Major: <?php echo strtoupper($major); ?></p>
  <p>Name length: <?php echo strlen($name); ?> characters</p>
  <p>Score: <?php echo $score; ?></p>
  <p>Grade: <strong><?php echo $grade; ?></strong></p>
  <?php
  if ($grade == "F") {
      echo "<p>Result: Failed</p>";
  } else {
      echo "<p>Result: Passed</p>";
  }
  ?>
</body>
</html>
