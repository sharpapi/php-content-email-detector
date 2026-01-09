<?php

declare(strict_types=1);

namespace SharpAPI\ContentEmail;

use GuzzleHttp\Exception\GuzzleException;
use SharpAPI\Core\Client\SharpApiClient;

/**
 * Detect email addresses in text using AI - extracts and validates emails
 *
 * @package SharpAPI\ContentEmail
 * @api
 */
class EmailDetectorClient extends SharpApiClient
{
    public function __construct(
        string $apiKey,
        ?string $apiBaseUrl = 'https://sharpapi.com/api/v1',
        ?string $userAgent = 'SharpAPIPHPContentEmail/1.0.0'
    ) {
        parent::__construct($apiKey, $apiBaseUrl, $userAgent);
    }

    /**
     * Detect email addresses in text using AI - extracts and validates emails
     *
     * @param string $content The text content to process
     * @return string Status URL for polling the job result
     * @throws GuzzleException
     * @api
     */
    public function detectEmails(
        string $content
    ): string {
        $response = $this->makeRequest('POST', '/content/detect_emails', array_filter([
            'content' => $content
        ], fn($v) => $v !== null));

        return $this->parseStatusUrl($response);
    }
}
