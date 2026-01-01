<?php

class Class_results extends Controller
{
    public function index()
    {
        if (!Auth::access('form_master')) {
            exit('Access denied');
        }

        $class_id = Auth::getFormClassId();
        $school_year = $_SESSION['SCHOOL_YEAR']->year ?? date("Y");

        $db = new Database();

        // Get students in class
        $students = $db->query(
            "SELECT u.user_id, u.firstname, u.lastname
             FROM users u
             JOIN class_students cs ON cs.user_id = u.user_id
             WHERE cs.class_id = :class_id AND cs.disabled = 0",
            ['class_id' => $class_id]
        );

        // Get tests for class
        $tests = $db->query(
            "SELECT * FROM tests 
             WHERE class_id = :class_id 
             AND year(date) = :school_year",
            [
                'class_id' => $class_id,
                'school_year' => $school_year
            ]
        );

        ?>
        <style>
            table { width:100%; border-collapse: collapse; }
            th, td { border:1px solid #000; padding:6px; }
            th { background:#333; color:#fff; }
        </style>

        <h2 style="text-align:center">Class Result Sheet</h2>

        <table>
            <tr>
                <th>Student</th>
                <?php foreach ($tests as $test): ?>
                    <th><?=esc($test->test)?></th>
                <?php endforeach; ?>
            </tr>

            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?=esc($student->firstname)?> <?=esc($student->lastname)?></td>

                    <?php foreach ($tests as $test): ?>
                        <?php
                        $score = $db->query(
                            "SELECT score FROM answered_tests 
                             WHERE user_id = :user_id AND test_id = :test_id 
                             AND marked = 1 LIMIT 1",
                            [
                                'user_id' => $student->user_id,
                                'test_id' => $test->test_id
                            ]
                        );
                        ?>
                        <td><?= $score[0]->score ?? '-' ?>%</td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </table>
        <?php
    }
}
