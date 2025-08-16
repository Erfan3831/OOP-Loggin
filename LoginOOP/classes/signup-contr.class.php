<?php

class SignupContr extends Signup{

    private $uid;
    private $pwd;
    private $pwdRepeat;
    private $email;

    public function __construct($uid,$pwd,$pwdRepeat,$email)
    {
        $this->uid = $uid;
        $this->pwd = $pwd;
        $this->pwdRepeat = $pwdRepeat;
        $this->email = $email;
    }
    public function signupUser(){
 
        if($this->emptyInput() == false){
            header('location:../index.php?error=emptyInput');
            exit();
        }
        if($this->InvalidUid() == false){
            header('location:../index.php?error=Username');
            exit();
        }
        if($this->InvalidEmail() == false){
            header('location:../index.php?error=email');
            exit();
        }
        if($this->PwdMatch() == false){
            header('location:../index.php?error=passwordRepeat');
            exit();
        }
        if($this->uiTakenCheck() == false){
            header('location:../index.php?error=usernameused');
            exit();
        }
        $this->setUser($this->uid,$this->pwd,$this->email);
    }
    private function emptyInput(){

        $result = null ;

        if(empty($this->uid)||empty($this->pwd)||empty($this->pwdRepeat)||empty($this->email)){
            $result = false;
        }else{
            $result = true;
        }
        return $result;
    }
    private function InvalidUid(){
        $result = null;
        if (!preg_match("/^[a-zA-Z0-9]*$/",$this->uid)) {
            $result = false;
        }else{
            $result = true;
        }
        return $result;
    }
    private function InvalidEmail(){
        $result = null ;
        if (!filter_var($this->email,FILTER_VALIDATE_EMAIL)) {
            $result =false;
        }else{
            $result =true;
        }
        return $result;
    }
    private function PwdMatch(){
        $result = null;
        if ($this->pwd !== $this->pwdRepeat) {
            $result= false;
        }else{
            $result=true;
        }
        return $result;
    }
    private function uiTakenCheck(){
        $result = null;
        if (!$this->checkUser($this->uid,$this->email)) {
            $result= false;
        }else{
            $result=true;
        }
        return $result;
    }
    public function fetchUserId($uid){
        $userId = $this->getUserId($uid);
        return $userId;
    }
}