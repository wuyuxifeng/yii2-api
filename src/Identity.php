<?php 
namespace wuyuxifeng\api;
use Yii;  
class Identity implements \yii\web\IdentityInterface{	 
    public $uid=123;
    
    public static function findIdentity($id){	
        return [
            'uid'=>$id,
            'name'=>'frank',
        ];  
    }

 
    public static function findIdentityByAccessToken($token, $type = null){
        return new Identity();
        return [
            'uid'=>123, 
            'name'=>'frank',
        ];  
    }


    /**
     * Finds user by username
     *
     * @param string $username
     * @return static|null
     */  
    public static function findByUsername($username){
        foreach (self::$users as $user) {
            if (strcasecmp($user['username'], $username) === 0) {
                return new static($user);
            }
        }
        return null;
    }

    /**
     * @inheritdoc,获取该认证实例表示的用户的ID。
     */
    public function getId(){
        return $this->id;
    }

    /**
     * @inheritdoc
     */
    public function getAuthKey()
    {
        return self::$cookieKey;
    }

    /**
     * @inheritdoc
     */
    public function validateAuthKey($authKey)
    {
        return $this->authKey === $authKey;
    }

    /**
     * Validates password
     *
     * @param string $password password to validate
     * @return boolean if password provided is valid for current user
     */
    public function validatePassword($password){		
        return $this->password === $this->getEntryPassword($password,$this->password_salt);
    }
    
  

}
