<?php

require_once 'Student.php';
require_once 'Group.php';

function printStudentInfo(Student $student): void
{
    $average = number_format($student->getAverage(), 2);
    echo "Студент: {$student->getFirstName()} {$student->getLastName()}\n";
    echo "Средний балл: {$average}\n";
    echo "Оценки: " . implode(', ', $student->getGrades()) . "\n";
    echo "------------------------\n";
}

function printGroupInfo(Group $group): void
{
    $groupAverage = number_format($group->getGroupAverage(), 2);
    echo "Группа: {$group->getGroupName()}\n";
    echo "Количество студентов: {$group->getStudentCount()}\n";
    echo "Общий средний балл: {$groupAverage}\n";
    echo "========================\n";
}
