<?php

require __DIR__ . '/vendor/autoload.php';

use EdSDK\FlmngrServer\FlmngrServer;

FlmngrServer::flmngrRequest(
	array(
		'dirFiles' => '../upload/post',
		//'dirFiles' => '/home/u1306817/public_html/fileManager/upload',
		//'dirFiles' => 'http://eprjatinangor.com/fileManager/upload',
		//'dirTmp' => 'tmp',
		//'dirCache' => 'cache'
	)
);
