<?php
/**
 * Eighteentech_OrderIntegration — Raw REST body provider.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Service;

use Magento\Framework\Webapi\Rest\Request as RestRequest;

/**
 * Returns the exact raw JSON body of the current REST request so it can be logged
 * verbatim. The REST request is injected as a proxy (see di.xml) so that CLI/cron
 * contexts, where no HTTP request exists, never eagerly construct it.
 */
class RawRequestProvider
{
    /**
     * @param RestRequest $request
     */
    public function __construct(
        private readonly RestRequest $request
    ) {
    }

    /**
     * @return string|null Raw body, or null when unavailable (e.g. CLI/cron).
     */
    public function getRawBody(): ?string
    {
        try {
            $content = $this->request->getContent();
            return is_string($content) && trim($content) !== '' ? $content : null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
