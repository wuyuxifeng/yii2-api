<?php
namespace wuyuxifeng\api\controllers;
use yii;  
use wuyuxifeng\api\ApiPackage;
use wuyuxifeng\api\IApi;
use wuyuxifeng\api\ErrorHandler;
use wuyuxifeng\api\Response;
use wuyuxifeng\api\exception\InvalidApiException;

/**
 * 负责调用的控制器
 */
class IndexController extends \yii\base\Controller{ 

	/**
	 * 注册异常捕获类，用于接管抛出的异常
	 *
	 * @return void
	 */
	function init(){
		$this->layout=false;			
		$handler=new ErrorHandler();
		$handler->register();	 
	}

	/**
	 * invoke method
	 *
	 * @return void
	 */
	function actionIndex(){    		
		$method=Yii::$app->request->get('method',null);
		$v=Yii::$app->request->get('v',$this->module->defaultVersion);		
		if($method===null){
			throw new InvalidApiException('请传入方法');
		}
		$apis=$this->module->apiConfig;
		if(!isset($apis[$v])){
			throw new InvalidApiException('版本号不存在');
		} 
		if(!isset($apis[$v][$method])){
			throw new InvalidApiException('找不到API:'.$method);
		}
		$classz=$apis[$v][$method];
		if(is_string($classz)){
			$classz=['class'=>$classz];
		}
		if(!class_exists($classz['class'])){
			throw new InvalidApiException('找不到class:'.$classz['class']);
		}

		$class=Yii::createObject($classz);
		if(! $class instanceof IApi){
			throw new InvalidApiException('这不是一个IApi的实例');
		}	 
		if($classz['auth']===true){
			$identity=$this->module->getAuth()->findIdentityByAccessToken();
			if(!$identity) throw new InvalidApiException('无效的会话');
			$class->setIdentity($identity);
		}
		$return=$class->prepareCheck(); 	 
		$return=$class->handle($class->attributes); 	 
		echo $this->module->getResponse()->renderSuccess($return); 	 
		exit;
	}

  

}
