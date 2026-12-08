<?php

declare(strict_types=1);

namespace MauticPlugin\TwigEmailParserBundle\EventListener;

use Mautic\EmailBundle\EmailEvents;
use Mautic\EmailBundle\Event\EmailEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

final class EmailPreSaveSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            EmailEvents::EMAIL_PRE_SAVE => ['onEmailPreSave', 0],
        ];
    }

    public function onEmailPreSave(EmailEvent $event): void
    {
        $email = $event->getEmail();
        if (!$email) {
            return;
        }

        $html = $email->getCustomHtml();
        if (!is_string($html) || $html === '') {
            return;
        }
    }
}
