<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Trusted Proxies
    |--------------------------------------------------------------------------
    |
    | Set to a comma-separated list of proxy IPs or CIDR ranges (for example,
    | Docker bridge subnets "10.0.0.0/8,172.16.0.0/12,192.168.0.0/16") or "*"
    | when running behind a reverse proxy like Caddy or Nginx.
    |
    */

    'proxies' => env('TRUSTED_PROXIES'),

];
