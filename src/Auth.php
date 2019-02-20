<?php
namespace wuyuxifeng\api;
use Yii;
use yii\base\Component;
use yii\helpers\Json;
use wuyuxifeng\api\exception\InvalidApiException;
 
/**
 * 令牌检测和验证处理器
 */
class Auth extends Component {  
    private $_identity;

    /**
     * 检测是否是有效的accesstoken
     *
     * @return void
     */
    function findIdentityByAccessToken(){
        $token=Yii::$app->request->get('token');
        if(empty($token)) throw new InvalidApiException('请传入token');
        $this->_identity=Yii::$app->user->loginByAccessToken($token);       
        if(empty($this->_identity)){
            throw new InvalidApiException('无效的token');
        }
        return $this->_identity;
    }
    /**
     * get getIdentity
     *
     * @return void
     */
    function getIdentity(){
        return $this->_identity;
    }

 
}
