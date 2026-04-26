<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Students Report</title>

    <style>
        body {
            font-family: Tahoma;
            direction: rtl;
            text-align: center;
        }

        table {
            width: 75%;
            margin: 20px auto;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #444;
            padding: 10px;
        }

        th {
            background-color: #eee;
        }

        .stats {
            width: 75%;
            margin: auto;
            text-align: right;
        }
    </style>
</head>
<body>

<h2>جدول الطلاب</h2>

<table>
    <tr>
        <th>الاسم</th>
        <th>العمر</th>
        <th>الدرجة</th>
        <th>الحالة</th>
    </tr>

<?php

$total = 0;
$highest = $students[0]["student_grade"];
$lowest = $students[0]["student_grade"];
$successCount = 0;

foreach ($students as $item) {

    $grade = $item["student_grade"];
    $total += $grade;

    if ($grade > $highest) {
        $highest = $grade;
    }

    if ($grade < $lowest) {
        $lowest = $grade;
    }

    if ($grade >= 60) {
        $successCount++;
    }

    echo "<tr>";
    echo "<td>" . $item["student_name"] . "</td>";
    echo "<td>" . $item["student_age"] . "</td>";
    echo "<td>" . $grade . "</td>";
    echo "<td>" . calculateStatus($grade) . "</td>";
    echo "</tr>";
}

$average = $total / count($students);

?>

</table>

<div class="stats">
    <h3>الإحصائيات</h3>

    <p> أعلى درجة: <?php echo $highest; ?></p>
    <p> أقل درجة: <?php echo $lowest; ?></p>
    <p> معدل الدرجات: <?php echo $average; ?></p>
    <p> عدد الناجحين: <?php echo $successCount; ?></p>
</div>

</body>
</html>