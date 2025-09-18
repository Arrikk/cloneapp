<?php

namespace App\Email;

use App\Email\Configuration;
use App\Models\User;
use Core\Env;
use Core\Http\Res;
use Twig\Template;

class Emails
{

    private ?Configuration $config;
    private static ?Emails $instance = null;

    public  function __construct()
    {
        return $this;
    }

    public static function __callStatic($name, $arguments)
    {
        if(self::$instance === null) {
            self::$instance = new Emails;
            self::$instance->config = Configuration::configure();
        }
        return self::$instance;
    }

    // Alias for contactForm for compatibility
    public static function contactUs(string $email, string $phone, string $name, string $company, string $message, string $service)
    {
        $subject = "Contact Notification";
        $supportEmail = "christopher@thevagroup.com";

        $fullMessage = $message;
        if ($company) {
            $fullMessage .= "\nCompany: $company";
        }
        if ($service) {
            $fullMessage .= "\nService: $service";
        }
        if ($phone) {
            $fullMessage .= "\nPhone: $phone";
        }

        try {
            return self::instance()->config::mail(
                $supportEmail,
                $subject,
                Templates::contactEmail($name, $email, $subject, $fullMessage)
            );
        } catch (\Throwable $th) {
            Res::status(400)->throwable($th);
        }
    }

    public static function acknowledgeContact(string $email, string $name)
    {
        $subject = "We received your message";

        try {
            return self::instance()->config::mail(
                $email,
                $subject,
                Templates::contactAcknowledgment($name, $subject)
            );
        } catch (\Throwable $th) {
            Res::status(400)->throwable($th);
        }
    }
}