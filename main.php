<?php

require_once 'functions.php';

try {
    $student1 = new Student("Иван", "Петров");
    $student1->addGrade(5);
    $student1->addGrade(4);
    $student1->addGrade(5);

    $student2 = new Student("Мария", "Сидорова");
    $student2->addGrade(3);
    $student2->addGrade(4);
    $student2->addGrade(5);
    $student2->addGrade(4);

    $student3 = new Student("Алексей", "Иванов");
    $student3->addGrade(5);
    $student3->addGrade(5);
    $student3->addGrade(4);
    $student3->addGrade(5);

    $group = new Group("П-33");
    $group->addStudent($student1);
    $group->addStudent($student2);
    $group->addStudent($student3);

    echo "=== ИНФОРМАЦИЯ О СТУДЕНТАХ ===\n";
    foreach ($group->getStudents() as $student) {
        printStudentInfo($student);
    }

    echo "=== ИНФОРМАЦИЯ О ГРУППЕ ===\n";
    printGroupInfo($group);

    echo "=== ЛУЧШИЙ СТУДЕНТ ===\n";
    $bestStudent = $group->getBestStudent();
    if ($bestStudent) {
        echo "Лучший студент: ";
        printStudentInfo($bestStudent);
    } else {
        echo "В группе нет студентов\n";
    }
} catch (Exception $e) {
    echo "Ошибка: " . $e->getMessage() . "\n";
}
