<?php
namespace wuyuxifeng\api\controllers;
use yii;  
use yii\helpers\Url;  
use yii\web\Response as BResponse;  
use wuyuxifeng\api\ApiPackage;
use wuyuxifeng\api\IApi;
use wuyuxifeng\api\ErrorHandler;
use wuyuxifeng\api\Response;
use wuyuxifeng\api\Config;
use wuyuxifeng\api\exception\InvalidApiException;

/**
 * 负责调用的控制器
 */
class DocController extends \yii\web\Controller{ 
    public $title;

	/**
	 * 注册异常捕获类，用于接管抛出的异常
	 *
	 * @return void
	 */
	function init(){
	    $this->layout="main";
	}
	/**
	 * invoke method
	 *
	 * @return void
	 */
	function actionIndex(){       
         
        return $this->title('首页')->render($this->module->overviewHtml);
    }
    function actionGroup(){       
        $list=Config::getActiveGroupList();
        
        $g=Yii::$app->request->get('g');  
        return $this->title($list['gname'].' 相关接口')->render('group',[
            'list'=>$list,
            'g'=>$g,
            'gname'=>$list['gname'],
            'count'=>count($list['list']),
            'v'=>$this->getNowv(),
        ]);
    }


    function actionInfo($view='info'){
        $info=Config::getMethodInfo();      
        $method=Yii::$app->request->get('method');  
        $g=Yii::$app->request->get('g');  
 

        return $this->title($method.'接口的详情')->render($view,[            
            'class'=>$info['class'],
            'method'=>$method,
            'apiUrl'=>Yii::$app->request->hostInfo .Url::to(['index/index','v'=>$this->getNowv(),'method'=>$method]),
            'v'=>$this->getNowv(),
            'gname'=>$info['gname'],
            'g'=>$g,
            'verbs'=>$info['class']->verbs,
        ]);
    }


    function actionTest(){  
        return $this->title('测试：'.$method)->actionInfo('test'); 
    } 
    function actionSearch(){
        $key=Yii::$app->request->get('key');
        $all=Yii::$app->controller->module->apiConfig;

        foreach($all as $v=>$methods){
            foreach($methods as $method=>$params){

            }
        }
        dump(Config::getGnames());

        return $this->title("搜索 $key")->render('search',[
            'v'=>$this->getNowv()
        ]);
    }

    /**
     * 执行测试
     *
     * @return void
     */
    function actionDotest(){
        $data=$_REQUEST;     
        $start = \microtime(true);
        $curl = curl_init(true);
        curl_setopt($curl, CURLOPT_HEADER, 0);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        $reqUrl='';
        if(preg_match("/get/",strtolower($data['verbs']))){
            $url=http_build_query($data['data']);     
            $reqUrl=$data['apiurl'].'&'.$url;
            curl_setopt($curl, CURLOPT_URL,$reqUrl);
        }else{
            $reqUrl=$data['apiurl'];
            curl_setopt($curl, CURLOPT_URL,$data['apiurl']);
            curl_setopt($curl, CURLOPT_POST, 1);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $data['data']);  
        } 
        $data = curl_exec($curl);
        $end = \microtime(true);
        // 检查是否有错误发生
        if(curl_errno($curl)){
            $return='curl error:'.curl_error($curl);            
        }else{
            $return=$data;
        }
        curl_close($curl);        
        return $this->asJson([
            'return'=>$return,
            'returnJson'=>json_decode($return),
            'time'=>round($end-$start,4),
            'reqUrl'=>$reqUrl
        ]);
 
    }


    /**
     * 设置title
     *
     * @param [type] $title
     * @return void
     */
    public function title($title){
        $this->title=$title;
        return $this;
    }
    /**
     * 获取当前的 版本号
     *
     * @return void
     */
    private function getNowv(){
        return Yii::$app->request->get('v',$this->module->defaultVersion);
    }
    private function getGname(){
        $g=Yii::$app->request->get('g'); 
        dump($g);
    }
 
/** Json数据格式化

* @param  Mixed  $data   数据

* @param  String $indent 缩进字符，默认4个空格

* @return JSON

*/

function jsonFormat($data, $indent=null){

    // 对数组中每个元素递归进行urlencode操作，保护中文字符

    array_walk_recursive($data, 'jsonFormatProtect');

    // json encode

    $data = json_encode($data);

    // 将urlencode的内容进行urldecode

    $data = urldecode($data);

    // 缩进处理

    $ret = '';

    $pos = 0;

    $length = strlen($data);

    $indent = isset($indent)? $indent : '    ';

    $newline = "\n";

    $prevchar = '';

    $outofquotes = true;

    for($i=0; $i<=$length; $i++){

        $char = substr($data, $i, 1);

        if($char=='"' && $prevchar!='\\'){

            $outofquotes = !$outofquotes;

        }elseif(($char=='}' || $char==']') && $outofquotes){

            $ret .= $newline;

            $pos --;

            for($j=0; $j<$pos; $j++){

                $ret .= $indent;

            }

        }

        $ret .= $char;

         

        if(($char==',' || $char=='{' || $char=='[') && $outofquotes){

            $ret .= $newline;

            if($char=='{' || $char=='['){

                $pos ++;

            }

            for($j=0; $j<$pos; $j++){

                $ret .= $indent;

            }

        }

        $prevchar = $char;

    }

    return $ret;

}    
    function beforeAction(){
        return true;
    }
}
