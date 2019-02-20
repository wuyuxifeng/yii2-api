
这是一个非严格的restful风格的文档，输出格式仅支持json,请求动作只支持GET和POST.

### 特性

- 接口显式声明
- 接口版本管理
- 基于yii2 自身的 validator 
- 自动生成接口文档
- 在线测试工具
- 自由灵活的配置，关键类都可以自定义实现




### 安装

```
php composer.phar require --prefer-dist wuyuxifeng/yii2-api
```


gitee : https://gitee.com/wuyuxifeng/yii2-api

问题讨论： https://gitee.com/wuyuxifeng/yii2-api/issues

packagist.org : https://packagist.org/packages/wuyuxifeng/yii2-api

### 配置

```
'modules'=>[
    'myapi'=>[
        'class'=>'wuyuxifeng\api\Module',
        'apiConfig'=>require(__DIR__ . '/apiConfig.php'),    		
        'defaultVersion'=>'v1' ,
        'responseClass'=>'' ,
        'overviewHtml'=>'' ,
        'authClass'=>'' ,
        'docTitle：'=>'' ,
    ]
],
'bootstrap' => ['myapi'], 	
```

myapi是module的名字,请自定义

接口文档 请访问  http://domain/myapi/doc

demo 访问 http://api.zzpan.net/api/doc


### 配置选项
- apiConfig : 接口定义的配置
- defaultVersion : 默认的版本号
- overviewHtml： 文档页面overview的模板
- docTitle：     文档中心的标题
- responseClass： 响应的处理类
- authClass：    认证处理的类

### api配置文件
```
// apiConfig.php
return [    
    'v1'=>[		    
        'user'      => '用户',  //key 不含有.符号的，用来分类
        'user.get'  => ['class'=>'wuyuxifeng\demo\v1\user\Get','auth'=>true], 
        'user.get2' => 'wuyuxifeng\demo\v1\user\Get', //等同['class'=>'wuyuxifeng\demo\v1\user\Get']
        'user.get3' => wuyuxifeng\demo\v1\user\Get::class,  
    ]
];
```
每个接口都有如下选项：

- class 类的路径
- auth 是否需要登陆认证
- apiDescription 接口的描述
- verbs 支持的请求的动作，默认是 GET,POST
- [自定义的属性]，每个接口中的 public属性也可以在这里配置