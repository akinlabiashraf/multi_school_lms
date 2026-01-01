<?php

/**
 * login controller
 */
class Login extends Controller
{
	
	function index()
	{
		$errors = array();

		if(count($_POST) > 0)
 		{
 			$user = new User();

 			$login = trim($_POST['login']);
 			$password = $_POST['password'];

 			// Detect if input is email or student ID
 			if(filter_var($login, FILTER_VALIDATE_EMAIL)) {
 				$column = 'email';
 			} else {
 				$column = 'user_id';
 			}

 			$row = $user->where($column, $login);

 			if($row)
 			{
 				$row = $row[0];

 				if(password_verify($password, $row->password))
 				{
 					$school = new School();
 					$school_row = $school->first('school_id', $row->school_id);

 					if($school_row){
 						$row->school_name = $school_row->school;
 					}

 					Auth::authenticate($row);
 					$this->redirect('/home');
 				}
 			}

 			$errors['login'] = "Wrong Email / Student ID or Password";
 		}

		$this->view('login',[
			'errors'=>$errors,
		]);
	}
}
