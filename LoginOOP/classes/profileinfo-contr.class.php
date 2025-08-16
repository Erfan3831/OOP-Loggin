<?php


class ProfileinfoContr extends Profileinfo{
    
    private $userId;
    private $userUid;

    public function __construct($userId, $userUid){
        $this->userId = $userId;
        $this->userUid = $userUid;

    }
    
    public function defaultProfileInfo() {
        $profileAbout = "Tell people about yourself ! Your interests , hobbies , or favorite TV show !";
        $profileTitle = "Hi ! I am " . $this->userUid ;
        $profileText = "Welcom to my profile page ! Soon I`ll be able to tell you more about myself , and whate can find on my profile page .";
        $this->setProfileInfo($profileAbout , $profileTitle , $profileText , $this->userId);
    
    }

    public function updateProfileInfo($about , $introTitle ,$introText  ){

        if($this->emptyInputCheck($about , $introTitle ,$introText ) == true){
            
            header("location:../profilesetting.php?error=emptyInput");
            exit();
        }

        $this->setNewProfileInfo($about , $introTitle , $introText , $this->userId );
    }
    private function emptyInputCheck($about , $introTitle ,$introText ){
        $result=null;
        if(empty($about) || empty($introTitle) || empty($introText)){
            $result = true;
        }else{
            $result = false;
        }
        return $result;
    }
}

