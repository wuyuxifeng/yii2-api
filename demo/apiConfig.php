<?php
return [    
    'v1'=>[		    
        'user'=>'用户',
        'user2.zget_basic'=>['class'=>'y3721\api\user\GetBasic','auth'=>true],
        'user.get'=>['class'=>'pc\api\v1\user\Get','auth'=>false],

        'user.xcx.decode'=>'wuyuxifeng\demo\v1\user\Decode',        
        'user.login'=>'wuyuxifeng\demo\v1\user\Login',
 


        'account.get.3'=>['class'=>'pc\api\V1_UserGet'],

        'order'=>'用户订单',
        'order.get.3'=>['class'=>'pc\api\V1_UserGet'],

        'cart'=>'购物车'

        
    ],
    'v2'=>[		        
        'user.zget_basic'=>['class'=>'y3721\api\user\GetBasic','auth'=>true],
        'user.get'=>['class'=>'pc\api\v1\user\Get','auth'=>true],
        'user.get.2'=>['class'=>'pc\api\v1\UserGet'],
        'user.get.3'=>['class'=>'pc\api\V1_UserGet'],
    ],
    'v3'=>[		        
        'user.zget_basic'=>['class'=>'y3721\api\user\GetBasic','auth'=>true],
        'user.get'=>['class'=>'pc\api\v1\user\Get','auth'=>true],
        'user.get.2'=>['class'=>'pc\api\v1\UserGet'],
        'user.get.3'=>['class'=>'pc\api\V1_UserGet'],
    ],
    'v4'=>[		        
        'user.zget_basic'=>['class'=>'y3721\api\user\GetBasic','auth'=>true],
        'user.get'=>['class'=>'pc\api\v1\user\Get','auth'=>true],
        'user.get.2'=>['class'=>'pc\api\v1\UserGet'],
        'user.get.3'=>['class'=>'pc\api\V1_UserGet'],
        'order'=>'用户订单',
        'order.get.3'=>['class'=>'pc\api\V1_UserGet'],
        'order.get.3'=>'pc\api\V1_UserGet',
        'cart'=>'购物车'
    ],
];