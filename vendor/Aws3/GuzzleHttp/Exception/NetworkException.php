<?php

declare (strict_types=1);
namespace S3IO\Aws3\GuzzleHttp\Exception;

use S3IO\Aws3\Psr\Http\Client\NetworkExceptionInterface;
use S3IO\Aws3\Psr\Http\Message\RequestInterface;
/**
 * Base exception for transfer failures without a response.
 */
class NetworkException extends TransferException implements NetworkExceptionInterface
{
    public function __construct(string $message, RequestInterface $request, ?\Throwable $previous = null)
    {
        parent::__construct($message, $request, 0, $previous);
    }
}
