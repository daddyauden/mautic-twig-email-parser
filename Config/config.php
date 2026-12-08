<?php

declare(strict_types=1);

use MauticPlugin\TwigEmailParserBundle\EventListener\EmailTwigSubscriber;
use MauticPlugin\TwigEmailParserBundle\EventListener\EmailPreSaveSubscriber;

return [
    'name'        => 'Twig Email Parser',
    'description' => 'Renders Twig syntax in email subject and body at the final pre-send stage.',
    'version'     => '7.2.3',
    'author'      => 'daddyauden',
    'services'    => [
        'events' => [
            'mautic.twig_email_parser.subscriber' => [
                'class'     => EmailTwigSubscriber::class,
                'arguments' => [
                    '@monolog.logger.mautic',
                ],
            ],
            'mautic.twig_email_parser.email_pre_save_subscriber' => [
                'class'     => EmailPreSaveSubscriber::class,
                'arguments' => [
                    '@monolog.logger.mautic',
                ],
            ],
        ],
    ],
];
