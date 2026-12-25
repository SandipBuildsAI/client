<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-import-type ToolUsageImageGenTokenDetailsType from CreateResponseToolUsageImageGenTokenDetails
 * @phpstan-import-type ToolUsageImageGenCachedTokenDetailsType from CreateResponseToolUsageImageGenCachedTokenDetails
 *
 * @phpstan-type ToolUsageImageGenType array{input_tokens: int, input_tokens_details: ToolUsageImageGenTokenDetailsType, output_tokens: int, output_tokens_details?: ToolUsageImageGenTokenDetailsType, total_tokens: int, cached_tokens?: int, cached_tokens_details?: ToolUsageImageGenCachedTokenDetailsType}
 *
 * @implements ResponseContract<ToolUsageImageGenType>
 */
final class CreateResponseToolUsageImageGen implements ResponseContract
{
    /**
     * @use ArrayAccessible<ToolUsageImageGenType>
     */
    use ArrayAccessible;

    private function __construct(
        public readonly int $inputTokens,
        public readonly CreateResponseToolUsageImageGenTokenDetails $inputTokensDetails,
        public readonly int $outputTokens,
        public readonly ?CreateResponseToolUsageImageGenTokenDetails $outputTokensDetails,
        public readonly int $totalTokens,
        public readonly ?int $cachedTokens,
        public readonly ?CreateResponseToolUsageImageGenCachedTokenDetails $cachedTokensDetails,
    ) {}

    /**
     * @param  ToolUsageImageGenType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            inputTokens: $attributes['input_tokens'],
            inputTokensDetails: CreateResponseToolUsageImageGenTokenDetails::from($attributes['input_tokens_details']),
            outputTokens: $attributes['output_tokens'],
            outputTokensDetails: isset($attributes['output_tokens_details'])
                ? CreateResponseToolUsageImageGenTokenDetails::from($attributes['output_tokens_details'])
                : null,
            totalTokens: $attributes['total_tokens'],
            cachedTokens: $attributes['cached_tokens'] ?? null,
            cachedTokensDetails: isset($attributes['cached_tokens_details'])
                ? CreateResponseToolUsageImageGenCachedTokenDetails::from($attributes['cached_tokens_details'])
                : null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        $data = [
            'input_tokens' => $this->inputTokens,
            'input_tokens_details' => $this->inputTokensDetails->toArray(),
            'output_tokens' => $this->outputTokens,
            'total_tokens' => $this->totalTokens,
        ];

        if ($this->outputTokensDetails instanceof CreateResponseToolUsageImageGenTokenDetails) {
            $data['output_tokens_details'] = $this->outputTokensDetails->toArray();
        }

        if ($this->cachedTokens !== null) {
            $data['cached_tokens'] = $this->cachedTokens;
        }

        if ($this->cachedTokensDetails instanceof CreateResponseToolUsageImageGenCachedTokenDetails) {
            $data['cached_tokens_details'] = $this->cachedTokensDetails->toArray();
        }

        return $data;
    }
}
