<?php

namespace App\EventSubscriber;

use App\Entity\User;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\Translation\Translator;
use Symfony\Contracts\Translation\LocaleAwareInterface;

final class SetLocaleEventSubscriber implements EventSubscriberInterface
{

    public function __construct(private Security $security, private LocaleAwareInterface $translator)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::CONTROLLER => [
                ['setLocale', 1]
            ]
        ];
    }

    public function setLocale(ControllerEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }
        $request = $event->getRequest();

        $localeParam = $request->query->get('_locale', null);
        if ($localeParam !== null) {
            $request->setLocale($localeParam);
            $this->translator->setLocale($localeParam);
            return;
        }

        $user = $this->security->getUser();

        if ($user === null || !$user instanceof User) {
            return;
        }

        $locale = $user->getLocale()->value;
        $request->setLocale($locale);
        $this->translator->setLocale($locale);
    }
}
