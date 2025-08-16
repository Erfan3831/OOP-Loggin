<?php


class ProfileinfoView extends Profileinfo{

    private $userId;

    function __construct($userId) {

        $this->userId = $userId;
    }
    

    public function fetchAbout(){


        $Profileinfo = $this->getProfileInfo($this->userId);
        
        return $Profileinfo[0]['profiles_about'];

    }
    public function fetchTitle(){
        $Profileinfo = $this->getProfileInfo($this->userId);
        return $Profileinfo[0]['profiles_introtitle'];
    }
    public function fetchText(){
        $Profileinfo = $this->getProfileInfo($this->userId);
        return $Profileinfo[0]['profiles_introtext'];
    }
    
}

