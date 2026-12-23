<?php
namespace UriDereferencer;

use Omeka\Module\AbstractModule;
use Laminas\EventManager\Event;
use Laminas\EventManager\SharedEventManagerInterface;
use Laminas\Mvc\MvcEvent;

class Module extends AbstractModule
{
    public function getConfig()
    {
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
    }

    public function onBootstrap(MvcEvent $event)
    {
        parent::onBootstrap($event);

        // Add ACL rules for this module.
        $acl = $this->getServiceLocator()->get('Omeka\Acl');
        $acl->allow(null, 'UriDereferencer\Controller\Index');
    }

    public function attachListeners(SharedEventManagerInterface $sharedEventManager)
    {
        $sharedEventManager->attach(
            'Omeka\Controller\Site\Item',
            'view.show.before',
            function (Event $event) {
                $view = $event->getTarget();
                $view->headlink()->prependStylesheet($view->assetUrl('css/uri-dereferencer.css', 'UriDereferencer'));
                $view->headScript()->prependFile($view->assetUrl('js/uri-dereferencer.js', 'UriDereferencer'));
                $view->headScript()->appendFile($view->assetUrl('js/uri-dereferencer-services.js', 'UriDereferencer'));
                $view->headScript()->appendFile($view->assetUrl('js/uri-dereferencer-module.js', 'UriDereferencer'));
                $view->headScript()->appendScript(
                    sprintf(
                        'UriDereferencer.proxyUrl = "%s";',
                        $view->escapeJs($view->url('uri-dereferencer'))
                    )
                );
            }
        );
    }
}
