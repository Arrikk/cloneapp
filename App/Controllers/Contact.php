<?php
namespace App\Controllers;

use App\Email\Emails;
use Core\Controller;
use Core\Http\Res;
use Core\Pipes\Pipes;

class Contact extends Controller {

    public function emailSender($pipe) {
        $payload = $pipe->pipe([
            "email" => $pipe->email()->email,
            "name" => $pipe->name()->isrequired()->isstring()->name,
            "company" => $pipe->company()->isstring()->company,
            "message" => $pipe->message()->isstring()->message,
            "service" => $pipe->service()->isstring()->service,
            "phone" => $pipe->phone()->isstring()->phone
        ]);

        try {
            Emails::contactUs(
                email: $payload->email, 
                phone: $payload->phone, 
                name: $payload->name, 
                company: $payload->company, 
                message: $payload->message, 
                service: $payload->service
            );
            Res::send(['message' => "Email Sent"], true);
        } catch (\Throwable $th) {
            Res::status(500)->throwable($th);
        }

    }

}