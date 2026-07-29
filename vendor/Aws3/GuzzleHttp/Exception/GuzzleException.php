<?php

declare (strict_types=1);
namespace S3IO\Aws3\GuzzleHttp\Exception;

use S3IO\Aws3\Psr\Http\Client\ClientExceptionInterface;
interface GuzzleException extends ClientExceptionInterface
{
}
