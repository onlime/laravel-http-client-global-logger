<?php

declare(strict_types=1);

namespace Onlime\LaravelHttpClientGlobalLogger\Listeners;

use GuzzleHttp\Psr7\Utils;
use Illuminate\Http\Client\Events\ResponseReceived;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Onlime\LaravelHttpClientGlobalLogger\EventHelper;
use Onlime\LaravelHttpClientGlobalLogger\HttpClientLogger;
use Onlime\LaravelHttpClientGlobalLogger\Support\ObfuscatingMessageFormatter;
use Onlime\LaravelHttpClientGlobalLogger\Support\UrlFilter;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Saloon\Laravel\Events\SentSaloonRequest;

class LogResponseReceived
{
    /**
     * Handle the event. Any failure is reported, never breaking the HTTP request.
     */
    public function handle(ResponseReceived|SentSaloonRequest $event): void
    {
        HttpClientLogger::rescue(function () use ($event) {
            $psrRequest = EventHelper::getPsrRequest($event);

            if (! UrlFilter::shouldLog($psrRequest)) {
                return;
            }

            $formatter = new ObfuscatingMessageFormatter(config('http-client-global-logger.format.response'));

            // Trim the body first, so that the obfuscation only processes the trimmed body
            $message = $formatter->format(
                $psrRequest,
                $this->trimBody(EventHelper::getPsrResponse($event), $psrRequest)
            );

            Log::channel(config('http-client-global-logger.channel'))
                ->info($message);
        });
    }

    /**
     * Trim the response body when it's too long. The request may enforce trimming regardless of the content type
     * whitelist, with the X-Global-Logger-Trim-Always header, or with the X-Global-Logger-Trim-Limit header, which
     * also replaces the configured limit.
     */
    private function trimBody(ResponseInterface $psrResponse, RequestInterface $psrRequest): ResponseInterface
    {
        // Check if trimming is enabled
        if (! config('http-client-global-logger.trim_response_body.enabled')) {
            return $psrResponse;
        }

        $trimAlways = $psrRequest->hasHeader('X-Global-Logger-Trim-Always')
            || $psrRequest->hasHeader('X-Global-Logger-Trim-Limit');

        if (! $trimAlways) {
            // E.g.: application/json; charset=utf-8 => application/json
            $contentTypeHeader = Str::of($psrResponse->getHeaderLine('Content-Type'))
                ->before(';')
                ->trim()
                ->lower()
                ->value();

            $whiteListedContentTypes = array_map(
                fn (string $type) => trim(strtolower($type)),
                config('http-client-global-logger.trim_response_body.content_type_whitelist')
            );

            // Check if the content type is whitelisted
            if (in_array($contentTypeHeader, $whiteListedContentTypes, true)) {
                return $psrResponse;
            }
        }

        $limit = $this->requestTrimLimit($psrRequest) ?? config('http-client-global-logger.trim_response_body.limit');

        // Check if the body size exceeds the limit
        return ($psrResponse->getBody()->getSize() <= $limit)
            ? $psrResponse
            : $psrResponse->withBody(Utils::streamFor(
                Str::limit((string) $psrResponse->getBody(), $limit)
            ));
    }

    /**
     * The limit of the X-Global-Logger-Trim-Limit request header, or null if it is missing,
     * or isn't a non-negative integer.
     */
    private function requestTrimLimit(RequestInterface $psrRequest): ?int
    {
        $limit = $psrRequest->getHeaderLine('X-Global-Logger-Trim-Limit');

        return ctype_digit($limit) ? (int) $limit : null;
    }
}
