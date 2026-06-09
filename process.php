<?php

if($_SERVER["REQUEST_METHOD"] != "POST")
{
    header("Location: index.php");
    exit();
}

include("db.php");

$allowance = $_POST['allowance'];
$daysLeft = $_POST['days_left'];
$dailyExpense = $_POST['daily_expense'];
$sleepHours = $_POST['sleep_hours'];
$examTomorrow = $_POST['exam_tomorrow'];
$pagesLeft = $_POST['pages_left'];
$foodBudget = $_POST['food_budget'];

/* FINANCIAL AI */

if($allowance >= ($daysLeft * $dailyExpense))
{
    $financialStatus = "Allowance Will Last";
}
else
{
    $financialStatus = "Allowance At Risk";
}

/* SLEEP AI */

if($sleepHours >= 7)
{
    $sleepStatus = "Healthy Sleep";
}
else if($sleepHours >= 5)
{
    $sleepStatus = "Need More Sleep";
}
else
{
    $sleepStatus = "Sleep Deprived";
}

/* CRAMMING AI */

if($examTomorrow == "Yes" && $pagesLeft > 50)
{
    $studyStatus = "High Cramming Risk";
}
else if($examTomorrow == "Yes")
{
    $studyStatus = "Moderate Cramming Risk";
}
else
{
    $studyStatus = "On Track";
}

/* FOOD AI */

if($foodBudget <= 50)
{
    $foodRecommendation = "Siomai Rice";
}
else if($foodBudget <= 100)
{
    $foodRecommendation = "Chicken Meal";
}
else
{
    $foodRecommendation = "Fast Food Combo Meal";
}

/* SCORE */

$score = 100;

if($financialStatus == "Allowance At Risk")
{
    $score -= 30;
}

if($sleepStatus == "Need More Sleep")
{
    $score -= 10;
}

if($sleepStatus == "Sleep Deprived")
{
    $score -= 25;
}

if($studyStatus == "Moderate Cramming Risk")
{
    $score -= 15;
}

if($studyStatus == "High Cramming Risk")
{
    $score -= 30;
}

if($score >= 80)
{
    $overallStatus = "Doing Well";
}
else if($score >= 60)
{
    $overallStatus = "Needs Improvement";
}
else
{
    $overallStatus = "Needs Immediate Attention";
}

$sql = "INSERT INTO survival_history
(
allowance,
days_left,
daily_expense,
sleep_hours,
exam_tomorrow,
pages_left,
food_budget,
financial_status,
sleep_status,
study_status,
food_recommendation
)

VALUES
(
'$allowance',
'$daysLeft',
'$dailyExpense',
'$sleepHours',
'$examTomorrow',
'$pagesLeft',
'$foodBudget',
'$financialStatus',
'$sleepStatus',
'$studyStatus',
'$foodRecommendation'
)";

$conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>

<title>Student Survival Report</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h1>Student Survival Report</h1>

<p class="subtitle">
Personalized analysis based on your current student situation
</p>

<div class="result-card">
    <div class="result-title">Overall Student Score</div>
    <div class="result-value">
        <?php echo $score; ?>/100
    </div>
</div>

<div class="result-card">
    <div class="result-title">Overall Status</div>
    <div class="result-value">
        <?php echo $overallStatus; ?>
    </div>
</div>

<div class="result-card">
    <div class="result-title">Financial Assessment</div>
    <div class="result-value">
        <?php echo $financialStatus; ?>
    </div>
</div>

<div class="result-card">
    <div class="result-title">Sleep Assessment</div>
    <div class="result-value">
        <?php echo $sleepStatus; ?>
    </div>
</div>

<div class="result-card">
    <div class="result-title">Academic Assessment</div>
    <div class="result-value">
        <?php echo $studyStatus; ?>
    </div>
</div>

<div class="result-card">
    <div class="result-title">Recommended Meal</div>
    <div class="result-value">
        <?php echo $foodRecommendation; ?>
    </div>
</div>

<div class="result-card">

<div class="result-title">
Recommendations
</div>

<div class="recommendation">

<?php

if($financialStatus == "Allowance At Risk")
{
    echo "• Reduce unnecessary spending.<br>";
}

if($sleepStatus != "Healthy Sleep")
{
    echo "• Get more rest tonight.<br>";
}

if($studyStatus != "On Track")
{
    echo "• Allocate additional study time today.<br>";
}

echo "• Suggested meal: ".$foodRecommendation;

?>

</div>

</div>

<a href="index.php">
<button>
Analyze Again
</button>
</a>

</div>

</body>
</html>