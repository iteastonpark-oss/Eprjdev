<?php
/**
 * PHP QR Code porting for Codeigniter
 *
 * @package            CodeIgniter
 * @subpackage        Libraries
 * @category        Libraries
 * @porting author    dwi.setiyadi@gmail.com
 * @original author    http://phpqrcode.sourceforge.net/
 *
 * @version        1.0
 */


require __DIR__ . '/fileManager/vendor/autoload.php';

use EdSDK\FlmngrServer\FlmngrServer;


class Fm
{
	function __construct($config = array())
	{

		FlmngrServer::flmngrRequest(
			array(
				'dirFiles' => '../../upload',
			)
		);

	}



}

/* end of file */
