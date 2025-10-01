<?php
session_start();
require_once("../Validator.php");
if($_SERVER['REQUEST_METHOD']=="POST"){

    $rules=[
        "name"=>"required|min:3|max:20|string",
        "email"=>"required|email",
        "phone"=>"number|required",
        "password"=>"required|max:50|min:6|confirmed",
        "link"=>"required|url"
    ];
    $validator=new Validator($_POST);
    foreach($_POST as $field => $value){
        if(isset($rules[$field])){
            $validator->validate($value,$field,$rules[$field]);
        }
    }
    if($validator->hasErrors()){
        $_SESSION['errors']=$validator->getErrors();
        echo"<pre>";
        foreach($validator->getErrors() as$values){
            foreach($values as $value){
                echo " <br>".$value;
            }
        };
        echo"</pre>";
        die;
    }
    $_SESSION['success']= "successful";
    header("location: ../index.php");
}else{
    die("500 | Method not allowed");
}