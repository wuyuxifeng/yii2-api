<?php
$params=$class->params();
if($class->auth){
    $params['token']=[
        'field'=>'token',
        'type'=>'string',
        'validate'=>'required',
        'description'=>'登陆颁发的token',
    ];
}
ksort($params);
?>
<ol class="breadcrumb">
  <li><i class='glyphicon glyphicon-home'></i> <a href="<?=\yii\helpers\Url::to(['doc/index'])?>">Overview</a></li>
  <li><a href="#"><?=$v?></a></li>
  <li><a href="<?=\yii\helpers\Url::to(['doc/group','g'=>$g,'v'=>$v])?>"><?=$gname?></a></li>
  <li class="active"><?=$class->apiDescription?> <?=$method?></li>
</ol>
 
    <a href="<?=\yii\helpers\Url::to(['doc/test','method'=>$method,'g'=>$g,'v'=>$v])?>" class='btn btn-primary '>测试工具</a>

<h3>支持请求动作</h3>
<p><?=$class->verbs?>

</p>



<h3>请求地址</h3>
<p class=apiurl ><?=$apiUrl?></p>
<h3>输入参数</h3>
<table class="table table-striped table-bordered table-condensed">
    <tr>
        <th>字段</th>
        <th>数据类型</th>
        <th>验证条件 <a href="<?=\yii\helpers\Url::to(['doc/index'])?>#validate">？</a></th>
        <th>描述</th>
        <th>示例值</th>
    </tr>
    
    <?php foreach($params as $field=>$val):?>
    <tr>   
        <td><code><?=$field?></code></td>
        <td><?=$val['type']?:'string'?></td>
        <td><?=join(',',(array)$val['validate'])?></td>
        <td><?=$val['description']?></td> 
        <td><?=$val['demo']?></td>
    </tr>
    <?php endforeach?>
</table>
<h3>返回字段</h3>
<table class="table table-striped table-bordered table-condensed" style='width:50%'>
    <tr>
        <th>字段</th>
        <th>返回类型</th>
        <th>说明</th>  
    </tr>    
    <?php foreach($class->ref() as $k=>$val):?>
    <tr>   
        <td><code><?=$val['field']?></code></td>
        <td><?=$val['type']?></td>
        <td><?=$val['description']?></td>
    </tr>
    <?php endforeach?>
</table>
<h3>返回结果示例JSON</h3>
<pre><code  id=well ><?=$class->returnJson()?></code></pre>
 
<style>
h3{color:green}
</style>
 
<script>
$(function(){
    var json=<?=$class->returnJson()?>; 
    var str = JSON.stringify(json, undefined, 2);
    document.getElementById('well').innerHTML = str; 
}) 
</script> 