<pre>
	<?php

		require_once("Helper.php");

		/**
		 * Command used to execute monerod:
		 * --------------------------------
		 * 
			monerod --testnet --data-dir ./testnet_data \
				--rpc-bind-port 28081 \
				--offline --no-igd --p2p-bind-ip 0.0.0.0 \
				--rpc-bind-ip 127.0.0.1 --allow-local-ip --confirm-external-bind
		*/

		$increment 		= "04";
		$userName   	= "user_" . $increment;
		$walletPath 	= "/var/www/market/wallets";
		$walletPass 	= "---";
		$daemonIP   	= "127.0.0.1";
		$daemonPort 	= "28081";

		$usedPorts = [18110, 18111, 18112, 18113, 18114, 18115, 18116, 18117];
		$range     = range(18110, 18200);

		$availablePort = 0;

		foreach ($range as $port) {
			if (!in_array($port, $usedPorts)) {
				$availablePort = $port;
				break;
			}
		}

		if ($availablePort == 0) {
			die("No available port found\n");
		}

		echo "[DEBUG] Using port $availablePort for single-sig wallet\n";

		// Single Wallet
		$newWalletCmd =
			"monero-wallet-rpc " .
			"--wallet-dir $walletPath " .
			"--rpc-bind-port $availablePort " .
			"--rpc-bind-ip $daemonIP " .
			"--disable-rpc-login " .
			"--daemon-address $daemonIP:$daemonPort " .
			"--testnet " .
			"> /tmp/monero_wallet_{$userName}_single.log 2>&1 &";

		echo "[DEBUG] Running: $newWalletCmd\n";
		exec($newWalletCmd, $output, $ret);
		if ($ret !== 0) {
			echo "[ERROR] Failed to start wallet-rpc (single)\n";
		}

		$usedPorts[] = $availablePort;
		sleep(2);

		$availablePortMulti = $availablePort + 1;

		echo "[DEBUG] Using port $availablePortMulti for multisig wallet\n";

		// Multisig Wallet
		$newWalletCmd =
			"monero-wallet-rpc " .
			"--wallet-dir $walletPath " .
			"--rpc-bind-port $availablePortMulti " .
			"--rpc-bind-ip $daemonIP " .
			"--disable-rpc-login " .
			"--daemon-address $daemonIP:$daemonPort " .
			"--testnet " .
			"> /tmp/monero_wallet_{$userName}_multi.log 2>&1 &";

		echo "[DEBUG] Running: $newWalletCmd\n";
		exec($newWalletCmd, $output, $ret);
		if ($ret !== 0) {
			echo "[ERROR] Failed to start wallet-rpc (multi)\n";
		}

		$usedPorts[] = $availablePortMulti;
		sleep(2);

		// Single Wallet Create
		$result = safe_rpc_request("http://127.0.0.1:$availablePort/json_rpc", "create_wallet", [
			"filename" => $userName,
			"password" => $walletPass,
			"language" => "English"
		]);

		print_r($result);

		// Get Address
		$result = safe_rpc_request("http://127.0.0.1:$availablePort/json_rpc", "get_address", []);

		print_r($result);

		// Create Multisig Wallet
		$result = safe_rpc_request("http://127.0.0.1:$availablePortMulti/json_rpc", "create_wallet", [
			"filename" => $userName . "_multi",
			"password" => $walletPass,
			"language" => "English"
		]);

		print_r($result);

		// Get Address
		$result = safe_rpc_request("http://127.0.0.1:$availablePortMulti/json_rpc", "get_address", []);

		print_r($result);

		print_r($usedPorts);
	?>
</pre>
