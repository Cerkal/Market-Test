<pre>
	<?php
		require_once("Helper.php");

		$increment 		= "00";
		$userName   	= "user_" . $increment;
		$orderNumber 	= "order_" . $increment;
		$walletPath 	= "/var/www/market/wallets";
		$walletPass 	= "---";
		$daemonIP   	= "127.0.0.1";
		$daemonPort 	= "28081";

		$port = 18110;
		$portMulti = 18111;

		$result = safe_rpc_request("http://127.0.0.1:$port/json_rpc", "get_balance", []);

		print_r($result);
	?>
</pre>
