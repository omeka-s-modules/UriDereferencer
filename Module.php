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
        return include sprintf('%s/config/module.config.php', __DIR__);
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
