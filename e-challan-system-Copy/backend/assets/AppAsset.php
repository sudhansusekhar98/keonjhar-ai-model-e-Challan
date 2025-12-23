<?php

namespace backend\assets;

use yii\web\AssetBundle;

/**
 * Main backend application asset bundle.
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/site.css',

        // "bootstrap4-glyphicons/css/bootstrap-glyphicons.min.css",
        
        'theme/css/jquery.dataTables.min.css',
        'theme/css/select.dataTables.min.css',
        'theme/css/vendor.css',
        'theme/css/app.css',
        'theme/css/select2.min.css',

        
    ];
    public $js = [
        
        "theme/js/jquery.min.js",
        "theme/js/jquery-ui.js",
        "theme/js/canvasjs.min.js",

        "theme/js/vendor.js",
        "theme/js/chart.js",
        "theme/js/Chart.bundle.js",
        "theme/js/app.js",
        'theme/js/select2.min.js',
        "theme/js/yii.activeForm.js",  
         "theme/js/yii.gridView.js",   
        "theme/js/jquery.dataTables.min.js",

      
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap4\BootstrapAsset',
    ];
}
