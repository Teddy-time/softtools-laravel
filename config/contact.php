<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Public support email
    |--------------------------------------------------------------------------
    |
    | Shown on the contact page and in legal copy for users to reach support.
    |
    */

    'email' => env('CONTACT_EMAIL', 'support@softtools.com'),

    /*
    |--------------------------------------------------------------------------
    | Contact form recipient
    |--------------------------------------------------------------------------
    |
    | Inbox that receives submissions from the contact form.
    |
    */

    'form_to' => env('CONTACT_FORM_TO', 'support-form@softtools.dev'),

];
