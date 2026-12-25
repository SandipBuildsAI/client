<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-type PromptCacheDiagnosticsType array{type: 'cache_miss'|'cache_hit'|'comparison_response_not_found'|'unavailable', reason?: string, cache_missed_tokens?: int, comparison_reusable_tokens?: int}
 *
 * @implements ResponseContract<PromptCacheDiagnosticsType>
 */
final class CreateResponsePromptCacheDiagnostics implements ResponseContract
{
    /**
     * @use ArrayAccessible<PromptCacheDiagnosticsType>
     */
    use ArrayAccessible;

    /**
     * @param  'cache_miss'|'cache_hit'|'comparison_response_not_found'|'unavailable'  $type
     */
    private function __construct(
        public readonly string $type,
        public readonly ?string $reason,
        public readonly ?int $cacheMissedTokens,
        public readonly ?int $comparisonReusableTokens,
    ) {}

    /**
     * @param  PromptCacheDiagnosticsType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            type: $attributes['type'],
            reason: $attributes['reason'] ?? null,
            cacheMissedTokens: $attributes['cache_missed_tokens'] ?? null,
            comparisonReusableTokens: $attributes['comparison_reusable_tokens'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'type' => $this->type,
        ];

        if ($this->reason !== null) {
            $data['reason'] = $this->reason;
        }

        if ($this->cacheMissedTokens !== null) {
            $data['cache_missed_tokens'] = $this->cacheMissedTokens;
        }

        if ($this->comparisonReusableTokens !== null) {
            $data['comparison_reusable_tokens'] = $this->comparisonReusableTokens;
        }

        return $data;
    }
}
