<?php

namespace App\Service\Import\SalesLayer;

use Exception;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class SalesLayerClient
{
    private SalesLayerConnection $salesLayerConnection;

    public function __construct(
        #[Autowire('%app.sales_layer.api_version%')]
        float $apiVersion,
        #[Autowire('%app.sales_layer.connector_id%')]
        string $connectorId,
        #[Autowire('%app.sales_layer.secret_key%')]
        string $secretKey
    ) {
        $this->salesLayerConnection = new SalesLayerConnection($connectorId, $secretKey);
        $this->salesLayerConnection->set_API_version($apiVersion);
    }

    public function get(): array
    {
        $dev = $this->salesLayerConnection->get_info();
        if ($dev === false) {
            throw new Exception('Cannot connect to Sales Layer');
        }
        if ($this->salesLayerConnection->has_response_error()) {
            throw new Exception($this->salesLayerConnection->get_response_error_message());
        }
        return $this->salesLayerConnection->get_response_table_data();
    }
}
