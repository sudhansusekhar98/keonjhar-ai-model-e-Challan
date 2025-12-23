<?php

/* @var $this \yii\web\View */
/* @var $content string */

use backend\assets\AppAsset;
use common\widgets\Alert;
use yii\bootstrap4\Breadcrumbs;
use yii\bootstrap4\Html;
use yii\bootstrap4\Nav;
use yii\bootstrap4\NavBar;
use yii\helpers\Url;
use common\models\User;
use backend\models\AuthAssignment;
use backend\models\AuthItemChild;

AppAsset::register($this);
// $assign = AuthAssignment::find()->where(['user_id'=>$url_id])->one();
$url_id = Yii::$app->user->identity->id;
$username = Yii::$app->user->identity->username;
$user_type = AuthAssignment::find()->where(['user_id'=>$url_id])->one();
?>
<link rel="shortcut icon" href="<?=Url::base();?>/theme/assets/faces/Odisha_Police_Logo.png" type="image/x-icon" />
<style type="text/css">
    .bold{
        font-weight: bold;
    }
</style>
<?php ob_start();?>
<script>
$(document).ready(function(){


    $('#sidebar-menu a').on('click', function(e) {
            if($(this).parent().hasClass('submenu')) {
                e.preventDefault();
            }
            if(!$(this).hasClass('subdrop')) {
                $('ul', $(this).parents('ul:first')).slideUp(350);
                $('a', $(this).parents('ul:first')).removeClass('subdrop');
                $(this).next('ul').slideDown('fast');
                $(this).addClass('subdrop');
            } else if($(this).hasClass('subdrop')) {
                $(this).removeClass('subdrop');
                $(this).next('ul').slideUp('fast');
            }
        });


    $(document).on('click', '.collapse-btn', function() {
            if($('body').hasClass('mini-sidebar')) {
                $('.subdrop + ul').slideUp('fast');   
            } else {
                 $('.subdrop + ul').slideDown('fast');
            }
        });

    var active=<?php try {echo $this->params['active'];} catch (Exception $e) {echo 0;}?>;
      switch(active){
        
       case 0: $('.ind').addClass('active');$('.ind').addClass('bold');
       break;
       case 1: $('.create-user').addClass('active');$('.create-user').addClass('bold');
       break; 
       case 2: $('.role').parent().addClass('in').parent('li').addClass('active');$('.role').addClass('active');$('.role').parent().parent('li').addClass('open');
               $('.role').parent().siblings('a').addClass('subdrop');
       break;
       case 3: $('.offence').parent().addClass('in').parent('li').addClass('active');$('.offence').addClass('active');$('.offence').parent().parent('li').addClass('open');
                $('.role').parent().siblings('a').addClass('subdrop');
       break;
       case 4: $('.head-offices').parent().addClass('in').parent('li').addClass('active');$('.head-offices').addClass('active');$('.head-offices').parent().parent('li').addClass('open');$('.role').parent().siblings('a').addClass('subdrop');
       break;
        case 5: $('.challanlit').addClass('active');$('.challanlit').addClass('bold');
       break; 
        case 7: alert();$('.mastermenu').addClass('active');$('.mastermenu').children('a').addClass('subdrop');
        break;
        case 10: $('.settinglist').addClass('active');$('.settinglist').addClass('bold');
       break; 
     }




$(document).on('mouseover', function(e) {
            e.stopPropagation();
            if($('body').hasClass('mini-sidebar')) {
                var targ = $(e.target).closest('.sidebar').length;
                if(targ) {
                    $('body').addClass('expand-menu');
                      $('.subdrop + ul').slideDown();
                } else {
                    $('body').removeClass('expand-menu');
                      $('.subdrop + ul').slideUp();
                }
                return false;
            }
        });

});
</script>
<?php $this->registerJs(preg_replace('~^\s*<script.*>|</script>\s*$~ U', '', ob_get_clean()))?>
<?php $this->beginPage() ?>





<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" >
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <!-- <script type="text/javascript" src="https://www.google-analytics.com/analytics.js"></script> -->
    <?php $this->head() ?>
</head>
<body class="">
<?php $this->beginBody() ?>

<div class="main-wrapper">
  <div class="app header-fixed sidebar-fixed" id="app">
     <header class="header">
                    <div class="header-block header-block-collapse">
                        <button class="collapse-btn" id="sidebar-collapse-btn">
                            <i class="fa fa-bars"></i>
                        </button>
                    </div>
                    <div class="header-block header-block-search">
                       <!--  <form role="search">
                            <div class="input-container">
                                <i class="fa fa-search"></i>
                                <input type="search" placeholder="Search">
                                <div class="underline"></div>
                            </div>
                        </form> -->
                    </div>
                    <div class="header-block header-block-nav">
                        <ul class="nav-profile">
                            
                            <li class="profile dropdown">
                                <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                                   <!--  <div class="img" style="background-image: url('https://avatars3.githubusercontent.com/u/3959008?v=3&s=40')">
                                    </div> -->
                                    <span class="name"> <?= $username ?> </span>
                                </a>
                                <div class="dropdown-menu profile-dropdown-menu" aria-labelledby="dropdownMenu1">
                                    <a class="dropdown-item" href="<?=Url::base();?>/site/profile">
                                        <i class="fa fa-user icon"></i> Profile </a>
                                   <!--  <a class="dropdown-item" href="#">
                                        <i class="fa fa-bell icon"></i> Notifications </a> -->
                                    <!-- <a class="dropdown-item" href="#">
                                        <i class="fa fa-gear icon"></i> Settings </a>
                                    <div class="dropdown-divider"></div> -->
                                    <a class="dropdown-item"  href="<?=Url::base();?>/site/logout" data-method="post">
                                        <i class="fa fa-power-off icon"></i> Logout </a>
                                </div>
                            </li>
                        </ul>
                    </div>
    </header>

    <?php
    echo "Hi";
    ?>
    <aside class="sidebar">
                    <div class="sidebar-container">
                        <div class="sidebar-header">
                            <div class="brand" style=" color: #4f5f6f; font-weight: bold;">
                                <img src="<?=Url::base();?>/theme/assets/faces/Odisha_Police_Logo.png" style="width: 60px; height:60px;"><strong class="logo-text" style="font-size: 10px;">Odisha Police Keonjhar</strong>
                           </div>
                           <div class="minibrand" style=" color: #4f5f6f; font-weight: bold;">
                                <img src="<?=Url::base();?>/theme/assets/faces/Odisha_Police_Logo.png" style="width: 20px; height:20px;">
                           </div>

                        </div>

                        <nav class="menu">
                            <ul class="sidebar-menu metismenu" id="sidebar-menu">
                                <li class="ind">
                                    <a href="<?=Url::base();?>/index.php">
                                        <i class="fa fa-home"></i> <span class="dashboard">Dashboard<span> </a>
                                </li>
                                
                                <li class="submenu mastermenu">
                                    <a href="#">
                                        <i class="fa fa-th-large"></i> <span class="master">Master<i class="fa arrow"></i></span>
                                    </a>
                                    <ul class="sidebar-nav">
                                        
                                    <?php if($user_type->item_name=='Admin') { ?>
                                            <li class="role">
                                             <a href="<?=Url::base();?>/admin/role/index" class="sidebar-link"
                                              ><i class="mdi mdi-note-plus"></i><span class="hide-menu"> Roles </span></a>
                                            </li>
                                    <?php } else {?>
                                               
                                    <?php } ?>
                                       
                                        
                                               
                                    <?php if(AuthItemChild::find()->where(['parent'=>$user_type->item_name,'child'=>'/master/head-offices/index'])->one()!=''){?>
                                        <li class="head-offices">  
                                            <a href="<?=Url::base();?>/master/head-offices/index" class="sidebar-link"><i class="mdi mdi-note-outline"></i><span class="hide-menu"> Head Offices </span></a>
                                    </li>    
                                    <?php }else {?>

                                    <?php } ?> 


                                    <?php if(AuthItemChild::find()->where(['parent'=>$user_type->item_name,'child'=>'/master/violation-type/index'])->one()!=''){?>
                                        <li class="offence">  
                                            <a href="<?=Url::base();?>/master/violation-type/index" class="sidebar-link"><i class="mdi mdi-note-outline"></i><span class="hide-menu">Violation Types </span></a>
                                    </li>     
                                    <?php }else {?>

                                    <?php } ?>  

                                      
                                         
                                    </ul>
                                </li>
                                <?php if(AuthItemChild::find()->where(['parent'=>$user_type->item_name,'child'=>'/master/user-details/index'])->one()!=''){?>
                                        <li class="create-user">
                                            <a href="<?=Url::base();?>/master/user-details/index" class="sidebar-link"><i class="fa fa-users" aria-hidden="true"></i><span class="userdetails"> Users Details </span></a>
                                        </li>    
                                    <?php }else {?>

                                    <?php } ?>
                                    <?php if(AuthItemChild::find()->where(['parent'=>$user_type->item_name,'child'=>'/master/challanlist/index'])->one()!=''){?>
                                        <li class="challanlit">  
                                             <a href="<?=Url::base();?>/master/challanlist/index" class="sidebar-link"><i class="fa fa-list fa-lg offencicon" aria-hidden="true"></i><span class="offences">Offences</span></a>
                                    </li>     
                                    <?php }else {?>

                                    <?php } ?> 

                                      


                                <?php if(AuthItemChild::find()->where(['parent'=>$user_type->item_name,'child'=>'/master/settings/update'])->one()!=''){?>

                                        <li class="settinglist">
                                            <a href="<?=Url::base();?>/master/settings/update?id=1" class="sidebar-link"><i class="fa fa-cog" aria-hidden="true"></i><span class="settings"> Settings </span></a>
                                        </li>
                                          
                                    <?php }else {?>

                                    <?php } ?>
                                    
                                     <li class="assignlist">
                                            <a href="<?=Url::base();?>/master/vehicle-assignedtype/index" class="sidebar-link"><i class="fa fa-ambulance" aria-hidden="true"></i><span class="assign"> Vehicle Type </span></a>
                                        </li>    

                                <!-- <li>
                                    <a href="">
                                        <i class="fa fa-area-chart"></i> Charts <i class="fa arrow"></i>
                                    </a>
                                    <ul class="sidebar-nav">
                                        <li>
                                            <a href="charts-flot.html"> Flot Charts </a>
                                        </li>
                                        <li>
                                            <a href="charts-morris.html"> Morris Charts </a>
                                        </li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="">
                                        <i class="fa fa-table"></i> Tables <i class="fa arrow"></i>
                                    </a>
                                    <ul class="sidebar-nav">
                                        <li>
                                            <a href="static-tables.html"> Static Tables </a>
                                        </li>
                                        <li>
                                            <a href="responsive-tables.html"> Responsive Tables </a>
                                        </li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="forms.html">
                                        <i class="fa fa-pencil-square-o"></i> Forms </a>
                                </li>
                                <li>
                                    <a href="">
                                        <i class="fa fa-desktop"></i> UI Elements <i class="fa arrow"></i>
                                    </a>
                                    <ul class="sidebar-nav">
                                        <li>
                                            <a href="buttons.html"> Buttons </a>
                                        </li>
                                        <li>
                                            <a href="cards.html"> Cards </a>
                                        </li>
                                        <li>
                                            <a href="typography.html"> Typography </a>
                                        </li>
                                        <li>
                                            <a href="icons.html"> Icons </a>
                                        </li>
                                        <li>
                                            <a href="grid.html"> Grid </a>
                                        </li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="">
                                        <i class="fa fa-file-text-o"></i> Pages <i class="fa arrow"></i>
                                    </a>
                                    <ul class="sidebar-nav">
                                        <li>
                                            <a href="login.html"> Login </a>
                                        </li>
                                        <li>
                                            <a href="signup.html"> Sign Up </a>
                                        </li>
                                        <li>
                                            <a href="reset.html"> Reset </a>
                                        </li>
                                        <li>
                                            <a href="error-404.html"> Error 404 App </a>
                                        </li>
                                        <li>
                                            <a href="error-404-alt.html"> Error 404 Global </a>
                                        </li>
                                        <li>
                                            <a href="error-500.html"> Error 500 App </a>
                                        </li>
                                        <li>
                                            <a href="error-500-alt.html"> Error 500 Global </a>
                                        </li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="">
                                        <i class="fa fa-sitemap"></i> Menu Levels <i class="fa arrow"></i>
                                    </a>
                                    <ul class="sidebar-nav">
                                        <li>
                                            <a href="#"> Second Level Item <i class="fa arrow"></i>
                                            </a>
                                            <ul class="sidebar-nav">
                                                <li>
                                                    <a href="#"> Third Level Item </a>
                                                </li>
                                                <li>
                                                    <a href="#"> Third Level Item </a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="#"> Second Level Item </a>
                                        </li>
                                        <li>
                                            <a href="#"> Second Level Item <i class="fa arrow"></i>
                                            </a>
                                            <ul class="sidebar-nav">
                                                <li>
                                                    <a href="#"> Third Level Item </a>
                                                </li>
                                                <li>
                                                    <a href="#"> Third Level Item </a>
                                                </li>
                                                <li>
                                                    <a href="#"> Third Level Item <i class="fa arrow"></i>
                                                    </a>
                                                    <ul class="sidebar-nav">
                                                        <li>
                                                            <a href="#"> Fourth Level Item </a>
                                                        </li>
                                                        <li>
                                                            <a href="#"> Fourth Level Item </a>
                                                        </li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="screenful.html">
                                        <i class="fa fa-bar-chart"></i> Agile Metrics <span class="label label-screenful">by Screenful</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://github.com/modularcode/modular-admin-html">
                                        <i class="fa fa-github-alt"></i> Theme Docs </a>
                                </li> -->
                            </ul>
                        </nav>
                    </div>
                  
                </aside>
                <div class="sidebar-overlay" id="sidebar-overlay"></div>
                <div class="sidebar-mobile-menu-handle" id="sidebar-mobile-menu-handle"></div>
                <div class="mobile-menu-handle"></div>
                
                <article class="content dashboard-page">
                  <?= $content ?>
                </article>             
  </div>
</div>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage();                