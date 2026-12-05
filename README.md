# WordPress AI Content Assistant

An original AI-assisted portfolio plugin that generates a review-only website draft from a deliberately submitted text brief.

## Architecture

Admin form → capability and nonce checks → explicit consent → bounded Responses API request → validated plain-text response → escaped review display. No post creation, automatic publication, database writes, or background provider requests.

## Install and configure

Target WordPress 6.3+ and PHP 8.1+ (not a tested compatibility matrix). Copy this folder to wp-content/plugins/wordpress-ai-content-assistant and activate on a disposable site. Define PORTFOLIO_AI_KEY and PORTFOLIO_AI_MODEL in wp-config.php using an environment-backed secret and a model enabled for your API project. Never commit a key. Open Tools → AI Content Assistant. Use only synthetic or nonconfidential briefs; the text leaves WordPress and may incur charges. Configure provider spending controls and obtain approval before a live request. Output is for manual review and copying only.

## Test

```sh
php -l assistant.php
php -l core.php
php tests/core.php
```

The seven local checks exercise input limits, request construction, completed responses, refusals and invalid output. No live WordPress installation, HTTP mock, API request or browser test has been performed. Before deployment test capability denial, nonce rejection, consent, provider errors, escaped output, timeouts and accessibility on staging. The token cap is per request, not a total spending cap; production needs rate limiting and usage tracking. The store:false request option is not a guarantee of zero provider retention. Prompt instructions do not guarantee factual correctness.

References: https://developer.wordpress.org/plugins/http-api/ and https://platform.openai.com/docs/api-reference/responses/create

New engineering sample, not historical client work. GPL-2.0-or-later.
