<?php

namespace App\MP\Elementor;

class CustomQueryBuilder
{

    public const QUERY_ACTION_PREFIX = 'elementor/query/';
    public function addQuery(string $queryId, array $parameters): void
    {
        global $query;
        add_action( static::QUERY_ACTION_PREFIX . $queryId, function($query) use ($parameters) {
            foreach ($parameters as $param => $value) {
                $this->setQueryParam($query, $param, $value);
            }
        });
    }

    public function setQueryParam(&$query, string $key, $value): void
    {
        $query->set( $key, $value);
    }
}