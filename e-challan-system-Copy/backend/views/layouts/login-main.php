<?php

/* @var $this \yii\web\View */
/* @var $content string */

use backend\assets\AppAsset;
use yii\helpers\Html;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>

    <?php ob_start();?>
<script type="text/javascript">
$(function() {
   // alert();
  $('.field-loginform-password').removeClass("form-group");

});
</script>
<?php $this->registerJs(preg_replace('~^\s*<script.*>|</script>\s*$~ U', '', ob_get_clean()))?>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>




</head>
<body style="background-color: #343a40;">
<?php $this->beginBody() ?>
<div class="auth-container">
<!-- <main role="main">
    <div class="container"> -->
        <?= $content ?>
  <!--   </div>
</main> -->
</div>

<?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage();
