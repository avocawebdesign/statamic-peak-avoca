<?php

// Statamic's own control panel text, changed only where this site needs it. Laravel merges these keys over Statamic's.
return [
    // Under Recipient(s) on a form's email: says how to type an address, and how to put the Site Details email back.
    'form_configure_email_to_instructions' => 'Choose a form field, or type an email address and press Enter. To send to the email in Site Details, type {{ site_details:email }}.',
];
