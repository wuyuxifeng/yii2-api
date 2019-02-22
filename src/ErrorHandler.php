<?php
namespace wuyuxifeng\api;
use yii;
use yii\web\UnauthorizedHttpException;
use wuyuxifeng\api\exception\Exception;
use wuyuxifeng\api\exception\InvalidApiException;
 
class ErrorHandler extends \yii\web\ErrorHandler
{ 
    /**
     * 输出接管
     *
     * @param Exception $exception
     * @return void
     */
    protected function renderException($e){
        if(Yii::$app->controller===null){
            echo $e->getMessage();die;
        }
        $res=Yii::$app->controller->module->getResponse(); 
        $code=500;
        if($e instanceof UnauthorizedHttpException){
            $code=401;
        } 
        echo $res->renderException($e,$code);  
        exit;
    }
}
