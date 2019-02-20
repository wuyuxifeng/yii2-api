<?php
namespace wuyuxifeng\api;
use yii;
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
        $res=Yii::$app->controller->module->getResponse(); 
        if($e instanceof Exception){
            echo $res->renderException($e);
        }else{
            echo $res->renderException($e);
        }     
        exit;
    }
}
