<?php

    // JSON RPC Request Helper
    function safe_rpc_request($url, $method, $params = [])
    {
        try {
            $data = [
                "jsonrpc" => "2.0",
                "id"      => "0",
                "method"  => $method,
                "params"  => $params
            ];

            $options = [
                "http" => [
                    "header"  => "Content-Type: application/json\r\n",
                    "method"  => "POST",
                    "content" => json_encode($data)
                ]
            ];

            $context  = stream_context_create($options);
            $result   = @file_get_contents($url, false, $context);

            if ($result === false) {
                throw new Exception("RPC request to $url failed wallet-rpc not ready?");
            }

            $json = json_decode($result, true);

            if (isset($json['error'])) {
                echo "[ERROR] RPC Error: " . json_encode($json['error']) . "\n";
            }

            return $json;
        } catch (Exception $e) {
            echo "[EXCEPTION] " . $e->getMessage() . "\n";
            return null;
        }
    }
