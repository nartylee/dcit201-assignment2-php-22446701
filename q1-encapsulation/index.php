<?php
declare(strict_types=1);
// Samuel Nartey Amewuga - 22446701 - Question 1
require 'StudentRecord.php';
$r = new StudentRecord('22446701', 'Samuel Nartey Amewuga');
var_dump($r->addScore('DCIT 201', 85));
var_dump($r->addScore('DCIT 203', 72));
var_dump($r->addScore('MATH 121', 48));
echo "Above 100: "; var_dump($r->addScore('DCIT 205', 105));
echo "Duplicate: "; var_dump($r->addScore('DCIT 201', 90));
echo "Bad code: "; var_dump($r->addScore('dcit201', 70));
echo "Courses: {$r->getCourseCount()}\nAverage: {$r->getAverage()}\n";
echo "DCIT 201 grade: {$r->getGrade('DCIT 201')}\nDCIT 203 grade: {$r->getGrade('DCIT 203')}\nMATH 121 grade: {$r->getGrade('MATH 121')}\nMissing: {$r->getGrade('DCIT 999')}\n";
try { $r->setName('   '); } catch (Throwable $e) { echo "Empty name rejected: {$e->getMessage()}\n"; }
try { echo $r->scores; } catch (Throwable $e) { echo "Private scores blocked: {$e->getMessage()}\n"; }
try { $r->studentId = '12345678'; } catch (Throwable $e) { echo "Readonly ID blocked: {$e->getMessage()}\n"; }
