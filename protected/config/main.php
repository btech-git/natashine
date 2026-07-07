<?php

// uncomment the following to define a path alias
// Yii::setPathOfAlias('local','path/to/local-folder');

// This is the main Web application configuration. Any writable
// CWebApplication properties can be configured here.
return array(
	'basePath'=>dirname(__FILE__).DIRECTORY_SEPARATOR.'..',
	'name'=>'C3N - Natashine',
	
	'timezone' => 'Australia/Sydney',
	
	// preloading 'log' component
	'preload'=>array('log'),

	// autoloading model and component classes
	'import'=>array(
		'application.models.*',
		'application.models.base.*',
		'application.models.custom.*',
		'application.components.*',
	),

	'defaultController' => 'public',
	'modules'=>array(
		// uncomment the following to enable the Gii tool
		'admin',
		'public',
		'timesheet',
		
		'gii'=>array(
			'class'=>'system.gii.GiiModule',
			'password'=>'natashine',
		 	// If removed, Gii defaults to localhost only. Edit carefully to taste.
			'ipFilters'=>array('127.0.0.1','::1'),
			'generatorPaths'=>array(
				'application.generators',
			),
		),
	),

	// application components
	'components'=>array(
		'user'=>array(
			// enable cookie-based authentication
			'allowAutoLogin'=>true,
		),
		'authManager' => array(
			'class' => 'CDbAuthManager',
		),
		// uncomment the following to enable URLs in path-format
		
		'urlManager'=>array(
			'urlFormat'=>'path',
			'showScriptName'=>false,
			'rules'=>array(
				'admin'=>'admin/default/index',
'gii'=>'gii/default/index',
//				'admin/<action:\w+>'=>'admin/default/<action>',
//				'admin/<controller:\w+>/<action:\w+>'=>'admin/<controller>/<action>',
				'timesheet'=>'timesheet/default/index',
//				'timesheet/<action:\w+>'=>'timesheet/default/<action>',
//				'timesheet/<controller:\w+>/<action:\w+>'=>'timesheet/<controller>/<action>',
				'<action:\w+>'=>'public/default/<action>',
//				'<controller:\w+>/<action:\w+>'=>'public/<controller>/<action>',
//				'<controller:\w+>/<id:\d+>'=>'public/<controller>/view',
//				'<controller:\w+>/<action:\w+>/<id:\d+>'=>'public/<controller>/<action>',
			),
		),
		
		/*
		'db'=>array(
			'connectionString' => 'sqlite:'.dirname(__FILE__).'/../data/testdrive.db',
		), 
		*/
		// uncomment the following to use a MySQL database
		
		'db'=>array(
			'connectionString' => 'mysql:host=localhost;dbname=natashine',
			'emulatePrepare' => true,
			'username' => 'root',
			'password' => 'Strike*Force1',
			'charset' => 'utf8',
		),
		/*
		'db'=>array(
			'connectionString' => 'mysql:host=localhost;dbname=c3nnatas_natashine',
			'emulatePrepare' => true,
			'username' => 'c3nnatas_wasis',
			'password' => 'Strike*Force',
			'charset' => 'utf8',
		),
		
		'db'=>array(
			'connectionString' => 'mysql:host=localhost;dbname=c3nnatas_natashine',
			'emulatePrepare' => true,
			'username' => 'c3nnatas_wasis',
			'password' => 'Strike-Force',
			'charset' => 'utf8',
		),*/
		
		'errorHandler'=>array(
			// use 'site/error' action to display errors
            'errorAction'=>'site/error',
        ),
		'log'=>array(
			'class'=>'CLogRouter',
			'routes'=>array(
				array(
					'class'=>'CFileLogRoute',
					'levels'=>'error, warning',
				),
				// uncomment the following to show log messages on web pages
				/*
				array(
					'class'=>'CWebLogRoute',
				),
				*/
			),
		),
	),

	// application-level parameters that can be accessed
	// using Yii::app()->params['paramName']
	'params'=>array(
		// this is used in contact page
		'adminEmail'=>'cendra@c3n-natashine.com.au',
	),
);
