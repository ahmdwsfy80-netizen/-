<?php

$students = [
    ["name" => "أحمد", "grade" => 95, "age" => 20],
    ["name" => "سارة", "grade" => 85, "age" => 21],
    ["name" => "محمد", "grade" => 75, "age" => 22],
    ["name" => "ليلى", "grade" => 65, "age" => 23],
    ["name" => "خالد", "grade" => 50, "age" => 24]
];

function calculateStatus($grade) {
    if ($grade >= 90) {
        return "ممتاز";
    } elseif ($grade >= 80) {
        return "جيد جدا";
    } elseif ($grade >= 70) {
        return "جيد";
    } elseif ($grade >= 60) {
        return "مقبول";
    } else {
        return "راسب";
    }
}

// طباعة 
foreach ($students as $student) {
    echo "الاسم: " . $student["name"] . "<br>";
    echo "العمر: " . $student["age"] . "<br>";
    echo "الدرجة: " . $student["grade"] . "<br>";
    echo "التقدير: " . calculateStatus($student["grade"]) . "<br>";
    echo "-----------------------<br>";
}

?>