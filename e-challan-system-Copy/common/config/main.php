<?php
return [
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'timeZone' => 'Asia/Kolkata',
    'modules' => [
        'admin' => [

            'class' => 'mdm\admin\Module',
        ],
        'master' => [
            'class' => 'backend\modules\master\Master',
        ],
    ],
    'components' => [
        'formatter' => [
            'dateFormat' => 'dd-MM-Y',
            'datetimeFormat' => 'M-d-Y H:i:s',
            'timeFormat' => 'H:i:s',
            'locale' => 'en', //your language locale
            'defaultTimeZone' => 'Asia/Kolkata', // time zone
            'nullDisplay' => '',
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'authManager' => [
            'class' => 'yii\rbac\DbManager',
        ],
        //'reCaptcha' => [
         //   'name' => 'reCaptcha',
          //  'class' => 'himiklab\yii2\recaptcha\ReCaptchaConfig',
           // 'siteKeyV2' => '6LcaXJ8dAAAAAH54VyfcQrwEndzNa3Jyjpt8mGHo',
           // 'secretV2' => '6LcaXJ8dAAAAAHCSbcEWjtuFNvGdVWPeR5KGa2kt',
        //],
    ],
    'as access' => [
        //This access behavior must be in frontend and backend.
        //The 'as access' behavior will interfere with migrations if put in common.
        'class' => 'mdm\admin\components\AccessControl',
        'allowActions' => [
            'site/*',
            'assets/*',
            'gii/*',
            'master/head-offices/lists',
            'master/challanlist/readjson',
			'master/challanlist/read-xml',
            'master/challanlist/imagedecoder',
			'master/challanlist/demo',
            'master/challanlist/addoriginal',
			'master/challanlist/optimized-read-xml',
            'master/challanlist/deleteoffence',
            'master/challanlist/offencedetails',
            'master/challanlist/demo-edit',
            'master/challanlist/democheck',
            'master/challanlist/checkchallan',
            'master/vehicle-assignedtype/*'

            // 'reports/*',
            // 'admin/role/assign',
            // 'admin/assignment/assign',
            // 'admin/assignment/revoke',
            // 'debug/default/toolbar',
            // 'admin/route/remove',
            // 'admin/route/assign',
            // 'admin/*',


            //Allow by default to all.
            //'debug/*',
            // 'admin/*', //Leave commented out, unless setting up admin roles initially.
            //Allow guests to do:
        ]
    ],
];
