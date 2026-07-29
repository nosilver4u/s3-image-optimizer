<?php

declare (strict_types=1);
namespace S3IO\Aws3\GuzzleHttp\Exception;

/**
 * Exception thrown for HTTP responses with 4xx status codes.
 */
class ClientException extends BadResponseException
{
}
