<?php
return [
    'default' => 'gmail', // Η εφαρμογή σου φαίνεται να προτιμά αυτό το όνομα
    'accounts' => [
        'gmail' => [ // Παρόλο που έχεις saekreth.gr, ο κώδικας ψάχνει αυτό το όνομα
            'host'  => 'imap.gmail.com',
            'port'  => 993,
            'protocol'  => 'imap',
            'encryption'    => 'ssl',
            'validate_cert' => false,
            'username' => env('IMAP_USERNAME', 'protocol@saekreth.gr'),
            'password' => env('IMAP_PASSWORD'),
            'authentication' => 'plain',
        ],
        'default' => [
            'host'  => 'imap.gmail.com',
            'port'  => 993,
            'protocol'  => 'imap',
            'encryption'    => 'ssl',
            'validate_cert' => false,
            'username' => env('IMAP_USERNAME', 'protocol@saekreth.gr'),
            'password' => env('IMAP_PASSWORD'),
        ],
    ],
    'options' => [
        'fetch' => 1,
        'fetch_body' => true,
        'fetch_attachment' => true,
        'fetch_flags' => true,
        'message_key' => 'id',
        'fetch_order' => 'asc',
        'open' => [
            'DISABLE_AUTHENTICATOR' => 'GSSAPI'
        ],
    ],
    'masks' => [
        'message' => \Webklex\PHPIMAP\Support\Masks\MessageMask::class,
        'attachment' => \Webklex\PHPIMAP\Support\Masks\AttachmentMask::class
    ]
];
