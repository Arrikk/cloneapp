<?php

namespace App\Email;

use Core\Env;
use Core\Http\Res;

class Templates
{
    public static function contactEmail($name, $email, $subject, $message, $type = "Contact Message")
    {
        try {
            $url = dirname(__DIR__) . '/Views/emailTemplates/contact.html';
            $file = file_get_contents($url);
            $file = str_replace('{{ name }}', $name, $file);
            $file = str_replace('{{ email }}', $email, $file);
            $file = str_replace('{{ subject }}', $subject, $file);
            $file = str_replace('{{ message }}', $message, $file);
            $file = str_replace('{{ date }}', date('F j, Y \a\t g:i A'), $file);
            $file = str_replace('{{ type }}', $type, $file);
            $file = str_replace('{{YEAR}}', date('Y'), $file);

            return $file;
        } catch (\Throwable $th) {
            Res::status(404)->throwable($th);
        }
    
    }

    public static function contactAcknowledgment($name, $subject, $reference_id = null, $type = "Contact Acknowledgment")
    {
        try {
            $url = dirname(__DIR__) . '/Views/emailTemplates/contact_acknowledgment.html';
            $file = file_get_contents($url);
            $file = str_replace('{{ name }}', $name, $file);
            $file = str_replace('{{ subject }}', $subject, $file);
            $file = str_replace('{{ date }}', date('F j, Y \a\t g:i A'), $file);
            $file = str_replace('{{ reference_id }}', $reference_id ? $reference_id : 'CT' . date('Ymd') . rand(1000, 9999), $file);
            $file = str_replace('{{ type }}', $type, $file);
            $file = str_replace('{{YEAR}}', date('Y'), $file);
            if (Env::SITE_NAME()) $file = str_replace('{{SITE_NAME}}', Env::SITE_NAME(), $file);
            $file = str_replace('{{PUBLISHER}}', Env::PUBLISHER(), $file);
            if (Env::FE_BASE_URI()) $file = str_replace('{{BASE_URL_FE}}', Env::FE_BASE_URI(), $file);

            return $file;
        } catch (\Throwable $th) {
            Res::status(404)->throwable($th);
        }
    }

    
}
