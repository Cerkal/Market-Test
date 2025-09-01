<pre>
    <?php

        require_once("Helper.php");

        $testPass = "---";

        // Wallet Setup
        $participants = [
            "buyer"   => ["port" => 18111, "wallet" => "user_00_multi", "password" => $testPass],
            "seller"  => ["port" => 18113, "wallet" => "user_01_multi", "password" => $testPass],
            "escrow"  => ["port" => 18115, "wallet" => "user_02_multi", "password" => $testPass],
        ];

        $daemon = "127.0.0.1:28081";

        // CREATE NEW ORDER
		// $orderSubAddr = safe_rpc_request("http://127.0.0.1:$availablePort/json_rpc", "create_address", [
		// 	"account_index" => 0,
		// 	"label" => $orderNumber
		// ]);
		// print_r($orderSubAddr);

        // Open Wallets
        foreach ($participants as $name => $info) {
            $url = "http://127.0.0.1:{$info['port']}/json_rpc";
            $open = safe_rpc_request($url, "open_wallet", [
                "filename" => $info['wallet'],
                "password" => $info['password']
            ]);
            echo "[$name] open_wallet: "; print_r($open);
        }

        // Prepare Multisig
        $prepared = [];
        foreach ($participants as $name => $info) {
            $url = "http://127.0.0.1:{$info['port']}/json_rpc";

            $prep = safe_rpc_request($url, "prepare_multisig", []);
            $prepared[$name] = $prep['result']['multisig_info'] ?? null;

            echo "[$name] prepared: {$prepared[$name]}\n\n";
        }

        // Exchange Hex
        $allPrepared = array_values($prepared);

        // Make Multisig
        foreach ($participants as $name => $info) {
            $url = "http://127.0.0.1:{$info['port']}/json_rpc";

            $make = safe_rpc_request($url, "make_multisig", [
                "multisig_info" => $allPrepared,
                "threshold" => 2,
                "password" => $info['password']
            ]);
            echo "[$name] make_multisig: "; print_r($make);
        }

        echo "Multisig wallet setup complete!\n";

    ?>
</pre>
