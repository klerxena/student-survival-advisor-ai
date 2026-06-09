<!DOCTYPE html>
<html>

<head>

<title>Student Survival Advisor</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h1>Student Survival Advisor</h1>

<p class="subtitle">
Analyze your allowance, sleep, study habits, and food budget.
</p>

<form action="process.php" method="POST">

<h3>Allowance Information</h3>

<label>Current Allowance (₱)</label>
<input type="number" name="allowance" required>

<label>Days Until Next Allowance</label>
<input type="number" name="days_left" required>

<label>Average Daily Expense (₱)</label>
<input type="number" name="daily_expense" required>

<h3>Sleep Information</h3>

<label>Hours Slept Last Night</label>
<input type="number" name="sleep_hours" required>

<h3>Academic Information</h3>

<label>Do You Have an Exam Tomorrow?</label>

<select name="exam_tomorrow">
    <option value="Yes">Yes</option>
    <option value="No">No</option>
</select>

<label>Pages Left To Study</label>
<input type="number" name="pages_left" required>

<h3>Food Budget</h3>

<label>Food Budget Today (₱)</label>
<input type="number" name="food_budget" required>

<button type="submit">
Generate Report
</button>

</form>

</div>

</body>

</html>