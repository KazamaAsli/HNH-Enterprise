<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Manifest extends CI_Controller {

    public function index() {
        $wl = getWhiteLabel();
        $name = ($wl && !empty($wl->site_name)) ? $wl->site_name : 'HNH Enterprise';

        $manifest = [
            'name'             => $name,
            'short_name'       => $name,
            'start_url'        => base_url('authentication'),
            'display'          => 'standalone',
            'background_color' => '#ffffff',
            'theme_color'      => '#ffffff',
            'icons'            => [
                [
                    'src'   => base_url('assets/icons/icon-192.png'),
                    'sizes' => '192x192',
                    'type'  => 'image/png',
                ],
                [
                    'src'   => base_url('assets/icons/icon-512.png'),
                    'sizes' => '512x512',
                    'type'  => 'image/png',
                ],
            ],
        ];

        header('Content-Type: application/manifest+json');
        echo json_encode($manifest);
    }
}
