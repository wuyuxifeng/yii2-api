<?php 
namespace wuyuxifeng\demo\v1\user;
 
use yii\helpers\Inflector;
use yii\validators\RequiredValidator;
use yii\validators\Validator;
use yii\base\DynamicModel;

class Login extends \wuyuxifeng\api\IApi{  
    public $apiDescription = "手机登陆,颁发Token";     

    function params(){
        return [           
            'phone' => ['type'=>'string','validate'=>'required,number,in:1|2|3','description'=>'手机号','default'=>'','demo'=>'15996316989'], 
            
            'code' => ['validate'=>'required','description'=>'验证码','default'=>'','demo'=>'1234'], 
        ];
    }
 
    /**
     * @return string token 登陆成功的token  uid-time-sign
     * @return int uid 用户的id
     */
    function handle($params){   
        $uid=123;
        $key="88fef0601999a2f46c2ed0319ceb1695";
        if($params['code']!='1234'){
            throw new \Exception('验证码不正确');
        }
        $time=time();
        $sign=md5($uid.$time.$key);
        $token="$uid-$time-$sign";

        return [
            'token'=>$token,
            'uid'=>$uid,
        ];
    } 

    function returnJson(){
        return '
        {"code":200,"msg":"success","data":{"token":"123-1550515972-01672e6cbcb3833e18800e41284ea78f","uid":123}}';
    }
 
 
}
 