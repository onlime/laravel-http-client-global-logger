<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Enable logging
    |--------------------------------------------------------------------------
    |
    | Whether or not logging should be enabled/disabled.
    |
    */
    'enabled' => (bool) env('HTTP_CLIENT_GLOBAL_LOGGER_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Mixin variant
    |--------------------------------------------------------------------------
    |
    | Mixin variant enables Http:log($name) feature on Laravel HTTP Client instead
    | of globally logging everything. This will turn off global logging and only
    | log requests/responses that have been initiated by this method call.
    | The only advantage of using this variant is, that you can provide a log
    | channel name.
    |
    */
    'mixin' => (bool) env('HTTP_CLIENT_GLOBAL_LOGGER_MIXIN', false),

    /*
    |--------------------------------------------------------------------------
    | Log to channel
    |--------------------------------------------------------------------------
    |
    | Use the default log channel 'http-client' if you don't want to provide
    | your own. Logging to 'default' channel is not supported as this channel
    | needs to use monolog driver.
    |
    */
    'channel' => env('HTTP_CLIENT_GLOBAL_LOGGER_CHANNEL', 'http-client'),

    /*
    |--------------------------------------------------------------------------
    | Logfile
    |--------------------------------------------------------------------------
    |
    | This is only applied to default log channel 'http-client'.
    |
    */
    'logfile' => env('HTTP_CLIENT_GLOBAL_LOGGER_LOGFILE', storage_path('logs/http-client.log')),

    /*
    |--------------------------------------------------------------------------
    | Except URL patterns
    |--------------------------------------------------------------------------
    |
    | URLs matching any of these patterns will not be logged. Supports wildcard
    | patterns using '*' (e.g. 'https://api.pirsch.io/*'). Matching is done
    | using Illuminate\Support\Str::is().
    |
    */
    'except' => array_filter(explode(',', (string) env('HTTP_CLIENT_GLOBAL_LOGGER_EXCEPT', ''))),

    /*
    |--------------------------------------------------------------------------
    | Log message formats
    |--------------------------------------------------------------------------
    |
    | The following variable substitutions are supported:
    |
    | - {request}:        Full HTTP request message
    | - {response}:       Full HTTP response message
    | - {ts}:             ISO 8601 date in GMT
    | - {date_iso_8601}   ISO 8601 date in GMT
    | - {date_common_log} Apache common log date using the configured timezone.
    | - {host}:           Host of the request
    | - {method}:         Method of the request
    | - {uri}:            URI of the request
    | - {version}:        Protocol version
    | - {target}:         Request target of the request (path + query + fragment)
    | - {hostname}:       Hostname of the machine that sent the request
    | - {code}:           Status code of the response (if available)
    | - {phrase}:         Reason phrase of the response  (if available)
    | - {error}:          Any error messages (if available)
    | - {req_header_*}:   Replace `*` with the lowercased name of a request header to add to the message
    | - {res_header_*}:   Replace `*` with the lowercased name of a response header to add to the message
    | - {req_headers}:    Request headers
    | - {res_headers}:    Response headers
    | - {req_body}:       Request body
    | - {res_body}:       Response body
    |
    | (see https://github.com/guzzle/guzzle/blob/master/src/MessageFormatter.php)
    |
    */
    'format' => [
        'request' => env('HTTP_CLIENT_GLOBAL_LOGGER_REQUEST_FORMAT',
            "REQUEST: {method} {uri}\r\n{req_headers}\r\n{req_body}"
        ),
        'response' => env('HTTP_CLIENT_GLOBAL_LOGGER_RESPONSE_FORMAT',
            "RESPONSE: HTTP/{version} {code} {phrase}\r\n{res_headers}\r\n{res_body}\r\n"
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Obfuscation of credentials in logs
    |--------------------------------------------------------------------------
    |
    | Values of request and response headers, and of JSON-style ("key":"value")
    | and form/query-style (key=value) keys in the URL and body, are replaced
    | if their name matches any of these patterns. Matching is case-insensitive
    | and supports wildcards using '*', see the README's "Sensitive data" section.
    | A password in the URL (https://user:password@example.com) is replaced too.
    */
    'obfuscate' => [
        'enabled' => (bool) env('HTTP_CLIENT_GLOBAL_LOGGER_OBFUSCATE_ENABLED', true),
        'replacement' => env('HTTP_CLIENT_GLOBAL_LOGGER_OBFUSCATE_REPLACEMENT', '[redacted]'),
        'headers' => explode(',', (string) env(
            'HTTP_CLIENT_GLOBAL_LOGGER_OBFUSCATE_HEADERS',
            '*authorization,*cookie,*password*,*token*,*key,*secret*'
        )),
        'body_keys' => explode(',', (string) env(
            'HTTP_CLIENT_GLOBAL_LOGGER_OBFUSCATE_BODY_KEYS',
            'pass,*password*,*token*,*secret*,*key,*signature*,sig'
        )),
    ],

    /*
    |--------------------------------------------------------------------------
    | Trim response body
    |--------------------------------------------------------------------------
    |
    | Trim response body to a certain length. This is useful when you are logging
    | large responses, and you don't want to fill up your log files.
    |
    | NOTE the leading comma in trim_response_body.content_type_whitelist default value:
    | it's there to whitelist empty content types (e.g. when no Content-Type header is set).
    |
    | The content type whitelisting can be ignored by setting the following header in the
    | request: X-Global-Logger-Trim-Always (set it to any value, e.g. 'true').
    |
    | A request may also set its own limit with the header X-Global-Logger-Trim-Limit
    | (e.g. '300'), which ignores the content type whitelisting too. A value that isn't
    | a non-negative integer falls back to trim_response_body.limit. Both headers only
    | apply if trim_response_body.enabled is true.
    */
    'trim_response_body' => [
        'enabled' => (bool) env('HTTP_CLIENT_GLOBAL_LOGGER_TRIM_RESPONSE_BODY_ENABLED', false),
        'limit' => (int) env('HTTP_CLIENT_GLOBAL_LOGGER_TRIM_RESPONSE_BODY_LIMIT', 200),
        'content_type_whitelist' => explode(',', (string) env(
            'HTTP_CLIENT_GLOBAL_LOGGER_TRIM_RESPONSE_BODY_CONTENT_TYPE_WHITELIST',
            ',application/json'
        )),
    ],
];
