<?php 


class Signup extends Dbh{

    protected function setUser($uid,$pwd,$email){
        $stmt = $this->connect()->prepare('INSERT INTO `users`(`user_uid`, `user_pwd`, `user_email`)
         VALUES ( ? , ? , ? );' );

        $hashedpwd = password_hash($pwd,PASSWORD_DEFAULT);

        if(!$stmt->execute(array($uid,$hashedpwd,$email))){
            $stmt = null;
            header('location:../index.php?error=stmtfailed');
            exit();
        }
        $stmt = null;
    }
    protected function checkUser($uid,$email){
        $stmt = $this->connect()->prepare("SELECT `user_uid` FROM `users` WHERE `user_uid` = ? OR `user_email` = ? ;" );

        if(!$stmt->execute(array($uid,$email))){
            $stmt = null;
            header('location:../index.php?error=stmtfailed');
            exit();
        }
        $resultCheck = null;
        if($stmt->rowCount()>0){
            $resultCheck = false;
        }else{
            $resultCheck = true;
        }
        return $resultCheck;
    }

    protected function getUserId($uid){

        try{
            $stmt = $this->connect()->query("SELECT `id` FROM `users` WHERE `user_uid` ='{$uid}'");
        }
        catch(Exception $e){
            $stmt = null;
            header('location:../profile.php?error=stmtfailed');
            exit();
        }
        
        $useidget=$stmt->fetchAll(PDO::FETCH_ASSOC)[0]['id'];

        if(!$useidget){
            header('location:../profile.php?error=userNotfound');
            exit();
        }
        session_start();
        $_SESSION['userid2']=$useidget;
        $_SESSION['useruid2']=$uid;
        
        return $useidget;
        
            
    }
}