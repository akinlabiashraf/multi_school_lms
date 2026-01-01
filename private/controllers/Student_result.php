<?php

class Student_result extends Controller
{
    public function index($user_id = '')
    {
        // Student can only view self
        if (Auth::access('student')) {
            $user_id = Auth::getUser_id();
        }

        // Form Master restriction
        if (Auth::getRank() == 'form_master') {

            $db = new Database();
            $check = $db->query(
                "SELECT * FROM class_students 
                 WHERE user_id = :user_id 
                 AND class_id = :class_id",
                [
                    'user_id' => $user_id,
                    'class_id' => Auth::getFormClassId()
                ]
            );

            if (!$check) {
                exit('Access denied');
            }
        }

        $db = new Database();

        // Student info
        $student = (new User())->first('user_id', $user_id);

        // All tests + scores
        $results = $db->query(
            "SELECT t.test, at.score
             FROM answered_tests at
             JOIN tests t ON t.test_id = at.test_id
             WHERE at.user_id = :user_id
             AND at.marked = 1",
            ['user_id' => $user_id]
        );

        ?>
        <h2 style="text-align:center">Student Result</h2>

        <p><b>Name:</b> <?=esc($student->firstname)?> <?=esc($student->lastname)?></p>

        <table border="1" width="100%" cellpadding="6">
            <tr>
                <th>Course</th>
                <th>Score (%)</th>
            </tr>

            <?php foreach ($results as $row): ?>
                <tr>
                    <td><?=esc($row->test)?></td>
                    <td><?=$row->score?>%</td>
                </tr>
            <?php endforeach; ?>
        </table>
        <?php
    }
}
