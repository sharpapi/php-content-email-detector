![SharpAPI GitHub cover](https://sharpapi.com/sharpapi-github-laravel-bg.jpg "SharpAPI PHP Client")

# Content Email Detector API for PHP

## 📝 Detect email addresses in text using AI - extracts and validates emails

[![Latest Version on Packagist](https://img.shields.io/packagist/v/sharpapi/php-content-email-detector.svg?style=flat-square)](https://packagist.org/packages/sharpapi/php-content-email-detector)
[![Total Downloads](https://img.shields.io/packagist/dt/sharpapi/php-content-email-detector.svg?style=flat-square)](https://packagist.org/packages/sharpapi/php-content-email-detector)

Check the full documentation on the [Content Email Detector API for PHP API](https://sharpapi.com/en/catalog/ai/content-marketing-automation/emails-detector) page.

---

## Quick Links

| Resource | Link |
|----------|------|
| **Main API Documentation** | [Authorization, Webhooks, Polling & More](https://documenter.getpostman.com/view/31106842/2s9Ye8faUp) |
| **Postman Documentation** | [View Docs](https://documenter.getpostman.com/view/31106842/2sBXVeGsRQ) |
| **Product Details** | [SharpAPI.com](https://sharpapi.com/en/catalog/ai/content-marketing-automation/emails-detector) |
| **SDK Libraries** | [GitHub - SharpAPI SDKs](https://github.com/sharpapi) |

---

## Requirements

- PHP >= 8.0

---

## Installation

### Step 1. Install the package via Composer:

```bash
composer require sharpapi/php-content-email-detector
```

### Step 2. Visit [SharpAPI](https://sharpapi.com/) to get your API key.

---
## Laravel Integration

Building a Laravel application? Check the Laravel package version for better integration.

---

## What it does

Detect email addresses in text using AI - extracts and validates emails

---

## Usage
```php
<?php

require __DIR__ . '/vendor/autoload.php';

use SharpAPI\ContentEmail\EmailDetectorClient;
use GuzzleHttp\Exception\GuzzleException;

$apiKey = 'your_api_key_here';
$client = new EmailDetectorClient(apiKey: $apiKey);

try {
    $statusUrl = $client->detectEmails(
        content: 'Your text content here',
        language: 'English'
    );

    // Optional: Configure polling
    $client->setApiJobStatusPollingInterval(10);
    $client->setApiJobStatusPollingWait(180);

    // Fetch results (polls automatically)
    $result = $client->fetchResults($statusUrl);
    $resultData = $result->getResultJson();

    echo $resultData;
} catch (GuzzleException $e) {
    echo "API error: " . $e->getMessage();
}
```

---

## Example Response
```json

{
    "data": {
        "type": "api_job_result",
        "id": "06f4a1ba-b6b1-48b3-b071-807e3d41db4d",
        "attributes": {
            "status": "success",
            "type": "content_detect_emails",
            "result": [
                "example@email.com",
                "lorem.ipsum@email.com"
            ]
        }
    }
}

```
---

## Links

The endpoint behind this package is retired on 2027-06-16. Learn more about [SharpAPI Content & Marketing Automation APIs](https://sharpapi.com/en/catalog/ai/content-marketing-automation) on SharpAPI.com.

Related APIs on SharpAPI.com:

- [Address Detector API](https://sharpapi.com/en/catalog/ai/content-marketing-automation/address-detector)
- [Spam Detector API](https://sharpapi.com/en/catalog/ai/content-marketing-automation/spam-detector)
- [AI Content Detector API](https://sharpapi.com/en/catalog/ai/content-marketing-automation/ai-content-detector)

SharpAPI is a product of [A2Z WEB PTE. LTD.](https://a2zweb.co/).

---

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

---

## Credits

- [A2Z WEB LTD](https://github.com/a2zwebltd)
- [Dawid Makowski](https://github.com/makowskid)
- Boost your [PHP AI](https://sharpapi.com/) capabilities!

---

## License

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE.md)

> **Deprecated:** the SharpAPI endpoint behind this package stops working on **2027-06-16**. Until then `detectEmails()` keeps working and raises an `E_USER_DEPRECATED` notice. Plan a replacement before that date.

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

---

## Social Media

🚀 For the latest news, tutorials, and case studies, don't forget to follow us on:
- [SharpAPI X (formerly Twitter)](https://x.com/SharpAPI)
- [SharpAPI YouTube](https://www.youtube.com/@SharpAPI)
- [SharpAPI Vimeo](https://vimeo.com/SharpAPI)
- [SharpAPI LinkedIn](https://www.linkedin.com/products/a2z-web-ltd-sharpapicom-automate-with-aipowered-api/)
- [SharpAPI Facebook](https://www.facebook.com/profile.php?id=61554115896974)
