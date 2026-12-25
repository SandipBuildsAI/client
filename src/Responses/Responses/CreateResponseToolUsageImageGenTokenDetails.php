<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Concerns\ArrayAccessible;

/**
 * @phpstan-type ToolUsageImageGenTokenDetailsType array{image_tokens: int, text_tokens: int}
 *
 * @implements ResponseContract<ToolUsageImageGenTokenDetailsType>
 */
final class CreateResponseToolUsageImageGenTokenDetails implements ResponseContract
{
    /**
     * @use ArrayAccessible<ToolUsageImageGenTokenDetailsType>
     */
    use ArrayAccessible;

    private function __construct(
        public readonly int $imageTokens,
        public readonly int $textTokens,
    ) {}

    /**
     * @param  ToolUsageImageGenTokenDetailsType  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            imageTokens: $attributes['image_tokens'],
            textTokens: $attributes['text_tokens'],
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'image_tokens' => $this->imageTokens,
            'text_tokens' => $this->textTokens,
        ];
    }
}
