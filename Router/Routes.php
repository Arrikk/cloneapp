<?php

use App\Controllers\Contact;
use Core\Router\Router;

// URL/email/send
Router::post('email/send', [Contact::class, 'email-sender']);