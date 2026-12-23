<?php
namespace UriDereferencer\Service;

use UriDereferencer\Controller\IndexController;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Interop\Container\ContainerInterface;

class IndexControllerFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $services, $requestedName, ?array $options = null)
    {
        // This client refuses every host that is not in the "proxy_hosts"
        // config, on the first request and on each redirect.
        $client = $services->get('Omeka\HttpClientNoPrivate');
        $client->setOptions([
            'privatehostsallowstrict' => true,
            'privatehostsallow' => $services->get('Config')['uri_dereferencer']['proxy_hosts'],
        ]);
        return new IndexController($client);
    }
}
