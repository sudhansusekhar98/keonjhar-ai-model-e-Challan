<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap4\ActiveForm */
/* @var $model \common\models\LoginForm */

use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;
use yii\helpers\Url;

$this->title = 'E-Challan System';
?>

<style type="text/css">
  .re-button
  {
    font-size: 4px;
  }
</style>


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
    // alert();
    // $('.alert').fadeOut('slow');
    $(".alert").animate({opacity: 1.0}, 3000).slideUp().fadeOut("slow");
}, 2000);
})
</script>
<?php $this->registerJs(preg_replace('~^\s*<script.*>|</script>\s*$~ U', '', ob_get_clean()))?>


<div class="card">
                    <header class="auth-header">
                        <!-- <h1 class="auth-title"> -->
                           <!--  <div class="logo">
                                <span class="l l1"></span>
                                <span class="l l2"></span>
                                <span class="l l3"></span>
                                <span class="l l4"></span>
                                <span class="l l5"></span>
                            </div> --><img src="<?=Url::base();?>/theme/assets/faces/Odisha_Police_Logo.png" style="width: 120px; height:120px; margin-top: 10px;"><!--  Odisha Police --> 
                        <!-- </h1> -->
                    </header>
                    <div class="auth-content">
                        <p class="text-center">LOGIN TO CONTINUE</p>
                        <!-- <form id="login-form"  method="POST" novalidate=""> -->
                            <?php $form = ActiveForm::begin(); ?>
                            <div class="form-group">
                                <label for="username">Email</label>
                                <?= $form->field($model, 'username')->textInput(['class'=>'form-control ','placeholder'=>'Your email','aria-label'=>'Your email','aria-describedby'=>'basic-addon1','required'=>'','type'=>'email'])->label(false) ?>

                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <?= $form->field($model, 'password')->passwordInput(['class'=>'form-control ','placeholder'=>'Password','aria-label'=>'Your Password','aria-describedby'=>'basic-addon1','required'=>''])->label(false) ?>
                            </div>

                           
                            <div class="form-group">
                                <label for="remember">
                                    <!-- <input class="checkbox" id="remember" type="checkbox">
                                    <span>Remember me</span> -->
                                </label>
                                <a href="request-password-reset" class="forgot-btn pull-right">Forgot password?</a>
                            </div>
                            <div class="form-group">
                              <button class="btn btn-block btn-primary" type="submit">Login</button>
                                <!-- <button type="submit" class="btn btn-block btn-primary">Login</button> -->
                            </div>
                            <!-- <div class="form-group">
                                <p class="text-muted text-center">Do not have an account? <a href="signup.html">Sign Up</a></p>
                            </div> -->
                            <?php ActiveForm::end(); ?>
                        <!-- /</form> -->
                    </div>
                </div>
                   