
<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap4\ActiveForm */
/* @var $model \common\models\LoginForm */

use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;

$this->title = 'E-Challan System';
?>

<style type="text/css">
  .re-button
  {
    font-size: 4px;
  }
</style>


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
                        <!-- <p class="text-center">LOGIN TO CONTINUE</p> -->
                        <!-- <form id="login-form"  method="POST" novalidate=""> -->
                            <?php $form = ActiveForm::begin(); ?>
                            <div class="form-group">
                                <label for="username">New Password</label>

                                <?= $form->field($model, 'password')->passwordInput(['placeholder'=>"Enter New Password...",'class'=>"form-control form-control-lg",'placeholder'=>'Enter New Password...','aria-label'=>'Username','aria-describedby'=>'basic-addon1','style'=>'width:100%'])->label(false) ?>
                            </div>
                            <div class="form-group">
                                <label for="password">Confirm New Password</label>
                                <?= $form->field($model, 'confirm_password')->passwordInput(['placeholder'=>"Email here...",'class'=>"form-control form-control-lg",'placeholder'=>'Confirm Password...','aria-label'=>'Confirm Password','aria-describedby'=>'basic-addon1','style'=>'width:100%'])->label(false) ?>
                            </div>
                            <div class="form-group">
                                <label for="remember">
                                    <!-- <input class="checkbox" id="remember" type="checkbox">
                                    <span>Remember me</span> -->
                                </label>
                                <!-- <a href="request-password-reset" class="forgot-btn pull-right">Forgot password?</a> -->
                            </div>
                            <div class="form-group">
                              <button class="btn btn-block btn-primary" type="submit">Reset Password</button>
                                <!-- <button type="submit" class="btn btn-block btn-primary">Login</button> -->
                            </div>
                            <!-- <div class="form-group">
                                <p class="text-muted text-center">Do not have an account? <a href="signup.html">Sign Up</a></p>
                            </div> -->
                            <?php ActiveForm::end(); ?>
                        <!-- /</form> -->
                    </div>
                </div>
                   



























  