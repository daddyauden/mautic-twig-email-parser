<?php

declare(strict_types=1);

namespace MauticPlugin\TwigEmailParserBundle\EventListener;

use Throwable;
use Twig\Environment;
use Twig\Loader\ArrayLoader;
use Psr\Log\LoggerInterface;
use Mautic\EmailBundle\EmailEvents;
use Mautic\EmailBundle\Event\EmailSendEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;


class EmailTwigSubscriber implements EventSubscriberInterface
{
    private ?Environment $twig = null;

    public function __construct(
        private ?LoggerInterface $logger = null
    ) {}

    // Negative priority: Ensures that Twig is executed after Mautic’s native token, dynamic content, and tracking link replacements have taken place.
    public static function getSubscribedEvents(): array
    {
        return [
            EmailEvents::EMAIL_ON_SEND => ['onEmailSend', -100],
        ];
    }

    public function onEmailSend(EmailSendEvent $event): void
    {
        $subject = $event->getSubject();
        $content = $event->getContent();

        if (!$this->containsTwigSyntax($subject) && !$this->containsTwigSyntax($content)) {
            return;
        }

        $rawTokens = $event->getTokens();
        $dynamicVars = [];

        foreach ($rawTokens as $key => $value) {
            $cleanKey = trim((string) $key, '{} ');
            if ($cleanKey !== '' && $cleanKey !== 'contact') {
                $dynamicVars[$cleanKey] = $value;
            }
        }

        $context = array_merge($dynamicVars, [
            'contact' => $this->extractContactContext($event),
        ]);

        try {
            $twig = $this->getTwigEnvironment();

            if ($this->containsTwigSyntax($subject)) {
                $event->setSubject($twig->createTemplate($subject)->render($context));
            }

            if ($this->containsTwigSyntax($content)) {
                $event->setContent($twig->createTemplate($content)->render($context));
            }
        } catch (Throwable $e) {
            $this->logger?->error('TwigEmailParserBundle failed to render email', [
                'error'   => $e->getMessage(),
                'subject' => $subject,
                'content' => $content,
            ]);
        }
    }

    private function containsTwigSyntax(?string $value): bool
    {
        if (!is_string($value) || $value === '') {
            return false;
        }

        return str_contains($value, '{{')
            || str_contains($value, '{%')
            || str_contains($value, '{#');
    }

    private function extractContactContext(EmailSendEvent $event): array
    {
        $lead = $event->getLead();
        if (!is_array($lead) || $lead === []) {
            return [];
        }

        $flattened = [];

        foreach ($lead as $key => $val) {
            if (is_scalar($val) || $val === null) {
                $flattened[(string) $key] = $val;
            }
        }

        if (isset($lead['fields']) && is_array($lead['fields'])) {
            foreach ($lead['fields'] as $groupFields) {
                if (!is_array($groupFields)) {
                    continue;
                }
                foreach ($groupFields as $alias => $fieldData) {
                    if (is_array($fieldData) && array_key_exists('value', $fieldData)) {
                        $flattened[(string) $alias] = $fieldData['value'];
                    }
                }
            }
        }

        return $flattened;
    }

    private function getTwigEnvironment(): Environment
    {
        if ($this->twig !== null) {
            return $this->twig;
        }

        $twig = new Environment(new ArrayLoader(), [
            'autoescape'       => false,
            'strict_variables' => false,
            'auto_reload'      => true,
            'cache'            => false,
        ]);

        return $this->twig = $twig;
    }
}
