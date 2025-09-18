<?php

namespace Module\Cloudinary;

use AsyncAws\Core\Credentials\Credentials;
use Cloudinary\Configuration\Configuration;
use Core\Env;

class CloudinaryConfig
{

  /**
   * Returns the configuration for Cloudinary.
   *
   * @return array
   */
  protected static function cloudinaryConfig()
  {
    return [
      'cloud' => [
        'cloud_name' => Env::CLOUDINARY_CLOUD_NAME(),
        'api_key' => Env::CLOUDINARY_API_KEY(),
        'api_secret' => Env::CLOUDINARY_API_SECRET()
      ],
      'url' => [
        'secure' => true
      ]
    ];
  }

  public static function configure()
  {
    Configuration::instance(self::cloudinaryConfig());
  }

  private static function awsCredentials()
  {
    return new Credentials(Env::AWS_ACCESS_KEY(), Env::AWS_SECRET_KEY());
  }
}
