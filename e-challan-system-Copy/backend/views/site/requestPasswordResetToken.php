<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \common\models\LoginForm */

use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\helpers\Html;

$this->title = 'E-Challan System';
$this->params['breadcrumbs'][] = $this->title;
?>
<?php if (Yii::$app->session->hasFlash('success')): ?>
<div class="alert alert-success alert-dismissable" style="width:100%;  text-align: center;">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
     <?= Yii::$app->session->getFlash('success') ?>
</div>
<?php endif; ?>
<?php if (Yii::$app->session->hasFlash('error')): ?>
<div class="alert alert-danger alert-dismissable" style="width:100%; text-align: center;">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
     <?= Yii::$app->session->getFlash('error') ?>
</div>

<?php endif; ?>
<?php ob_start();?>
<script type="text/javascript">
 $(function()
 { 
  setTimeout(function() {
    $(".alert").animate({opacity: 1.0}, 3000).slideUp().fadeOut("slow");
}, 2000);
})
</script>
<?php $this->registerJs(preg_replace('~^\s*<script.*>|</script>\s*$~ U', '', ob_get_clean()))?>


<div class="card">
                    <header class="auth-header">
                        <h1 class="auth-title">
                            <div class="logo">
                                <span class="l l1"></span>
                                <span class="l l2"></span>
                                <span class="l l3"></span>
                                <span class="l l4"></span>
                                <span class="l l5"></span>
                            </div> ModularAdmin
                        </h1>
                    </header>
                    <div class="auth-content">
                        <p class="text-center">PASSWORD RECOVER</p>
                        <p class="text-muted text-center"><small>Enter your registred E-mail address below <br>And we will send you
                instructions how to recover your password.</small></p>
                        <!-- <form id="reset-form" action="/index.html" method="GET" novalidate=""> -->
                          <?php $form = ActiveForm::begin(); ?> 
                            <div class="form-group">
                                <label for="email1">Email</label>
                               <?= $form->field($model, 'email')->textInput(['placeholder'=>"Email here...",'class'=>"form-control form-control-lg",'placeholder'=>'Email Address','aria-label'=>'Username','aria-describedby'=>'basic-addon1'])->label(false) ?>
                            </div>
                            <div class="form-group">
                                <!-- <button type="submit" class="btn btn-block btn-primary">Reset</button> -->
                                <?= Html::submitButton('Recover Pssword', ['class' => 'btn btn-block btn-primary', 'name' => 'action']) ?>
                            </div>
                            <div class="form-group clearfix">
                                <a class="pull-left" href="login">Return to Login</a>
                                <!-- <a class="pull-right" href="signup.html">Sign Up</a> -->
                            </div>
                              <?php ActiveForm::end(); ?>
                        <!-- </form> -->
                    </div>
                </div>

	  
