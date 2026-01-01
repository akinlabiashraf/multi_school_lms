<?php

class Form_master extends Controller
{
    public function index()
    {
        if (!Auth::access('form_master')) {
            $this->redirect('access_denied');
        }

        $class_id = Auth::getFormClassId();
        $school_year = $_SESSION['SCHOOL_YEAR']->year ?? date("Y");

        $classes = new Classes_model();
        $tests = new Tests_model();
        $db = new Database();

        $class = $classes->first('class_id', $class_id);

        if (!$class) {
            $this->redirect('access_denied');
        }

        // Students count
        $student_count = $db->query(
            "SELECT COUNT(*) as total 
             FROM class_students 
             WHERE class_id = :class_id 
             AND disabled = 0",
            ['class_id' => $class_id]
        );

        // Tests count
        $test_count = $tests->query(
            "SELECT COUNT(*) as total 
             FROM tests 
             WHERE class_id = :class_id 
             AND year(date) = :school_year",
            [
                'class_id' => $class_id,
                'school_year' => $school_year
            ]
        );

        $this->view('form-master/dashboard', [
            'class'         => $class,
            'student_total' => $student_count[0]->total ?? 0,
            'test_total'    => $test_count[0]->total ?? 0,
        ]);
    }
}
