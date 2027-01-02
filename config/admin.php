<?php

$emails = env('ADMIN_EMAILS', '');

return [
    'admin_emails' => array_values(array_filter(array_map(
        'trim',
        is_string($emails) ? explode(',', $emails) : []
    ))),
];