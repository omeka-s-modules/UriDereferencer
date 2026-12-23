<?php
namespace UriDereferencer;

return [
    'controllers' => [
        'factories' => [
            'UriDereferencer\Controller\Index' => 'UriDereferencer\Service\IndexControllerFactory',
        ],
    ],
    'router' => [
        'routes' => [
            'uri-dereferencer' => [
                'type' => 'Segment',
                'options' => [
                    'route' => '/uri-dereferencer',
                    'defaults' => [
                        '__NAMESPACE__' => 'UriDereferencer\Controller',
                        'controller' => 'Index',
                        'action' => 'proxy',
                    ],
                ],
            ],
        ],
    ],
    'uri_dereferencer' => [
        // The proxy fetches only from these hosts. Each key is a host
        // and a port, for example "id.loc.gov:443". To use the proxy
        // for another host, add it to this list from another module's
        // config or from config/local.config.php.
        'proxy_hosts' => [
            'id.loc.gov:443' => true,
            'www.geonames.org:80' => true,
            'viaf.org:443' => true,
            // OCLC FAST redirects from port 80 to port 443.
            'id.worldcat.org:80' => true,
            'id.worldcat.org:443' => true,
        ],
    ],
];
