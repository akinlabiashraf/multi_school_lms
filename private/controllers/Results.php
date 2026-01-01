<?php

class Results extends Controller
{
    public function consolidated()
    {
        if (!Auth::access('students')) {
            $this->redirect('access_denied');
        }

        echo "Consolidated result controller reached suc cessfully";
    }
}
