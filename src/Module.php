<?php
/**
 * @link http://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license http://www.yiiframework.com/license/
 */
 
namespace wuyuxifeng\api;

use Yii;
use yii\base\Application;
use yii\base\BootstrapInterface;
use yii\helpers\Json;
use yii\web\Response;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\View;
use yii\web\ForbiddenHttpException;

/**
 * module 的存在
 */
class Module extends \yii\base\Module implements BootstrapInterface{ 
    /**
     * 定义的apis
     *
     * @var array
     */ 
    public $apiConfig=[];

    /**
     * 默认的路由
     *
     * @var string
     */
    public $defaultRoute    = 'index';
    /**
     * 默认的版本号
     *
     * @var string
     */
    public $defaultVersion  ='v1';
    public $responseClass   ='wuyuxifeng\api\Response';
    public $authClass       ='wuyuxifeng\api\Auth';
    public $userClass       ='wuyuxifeng\api\User';
    public $debug           =true;

    public $overviewHtml    ='index';
    public $docTitle="接口文档中心";
 
    

    /**  
     * @inheritdoc
     */
    public $controllerNamespace = 'wuyuxifeng\api\controllers';    
 
    /**  
     * @inheritdoc
     */
    public function bootstrap($app){
         
        // delay attaching event handler to the view component after it is fully configured
        // $app->on(Application::EVENT_BEFORE_REQUEST, function () use ($app) {
        //     $app->getView()->on(View::EVENT_END_BODY, [$this, 'renderToolbar']);
        //     $app->getResponse()->on(Response::EVENT_AFTER_PREPARE, [$this, 'setDebugHeaders']);
        // });

        $app->getUrlManager()->addRules([
            [
                'class' => 'yii\web\UrlRule',
                'route' => $this->id,
                'pattern' => $this->id,
            ],
            [
                'class' => 'yii\web\UrlRule',
                'route' => $this->id . '/index/index',
                'pattern' => $this->id . '',
            ],
            [
                'class' => 'yii\web\UrlRule',
                'route' => $this->id . '/<controller>/<action>',
                'pattern' => $this->id . '/<controller:[\w\-]+>/<action:[\w\-]+>',
            ]
        ], true);
    }  

 
    private $_urlManager;
    public function getUrlManager(){
        if($this->_urlManager) return $this->_urlManager;
        $this->_urlManager=Yii::createObject($this->urlManagerClass);
    }

    private $_response;
    public function getResponse(){
        if($this->_response) return $this->_response;
        $this->_response=Yii::createObject($this->responseClass);
        return $this->_response;
    }

    private $_auth;
    public function getAuth(){
        if($this->_auth) return $this->_auth;
        $this->_auth=Yii::createObject($this->authClass);
        return $this->_auth;
    }
 
}
