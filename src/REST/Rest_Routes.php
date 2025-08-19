<?php
namespace TMT\CRM\REST;

class Rest_Routes
{
    const NS = 'tmt-crm/v1';

    public static function boot(): void
    {
        add_action('rest_api_init', [self::class,'routes']);
    }

    public static function routes(): void
    {
        register_rest_route(self::NS, '/ping', [
            'methods'  => 'GET',
            'callback' => function(){ return ['ok'=>true, 'time'=>current_time('mysql')]; },
            'permission_callback' => '__return_true',
        ]);
    }
}