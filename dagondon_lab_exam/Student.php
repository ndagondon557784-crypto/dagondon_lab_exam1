<?php

class Student {

    public $id;
    public $name;
    public $email;
    public $course;

    function __construct($id, $name, $email, $course){
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->course = $course;
    }

    function displayStudent(){
        return $this->id . " - " . $this->name . " - " . $this->email . " - " . $this->course;
    }

}

?>