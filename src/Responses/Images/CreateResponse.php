<?php

declare(strict_types=1);

namespace OpenAI\Responses\Images;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Contracts\ResponseHasMetaInformationContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Concerns\HasMetaInformation;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @implements ResponseContract<array{created: int, data: array<int, array{url?: string, b64_json?: string, revised_prompt?: string, encrypted_edit_state?: string, generation_id?: string}>, model?: string, background?: string, output_format?: string, quality?: string, size?: string, safety_identifier?: string, usage?: array{total_tokens: int, input_tokens: int|null, output_tokens: int|null, input_tokens_details: array{text_tokens: int, image_tokens: int}|null, output_tokens_details?: array{text_tokens: int, image_tokens: int}}}>
 */
final class CreateResponse implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<array{created: int, data: array<int, array{url?: string, b64_json?: string, revised_prompt?: string, encrypted_edit_state?: string, generation_id?: string}>, model?: string, background?: string, output_format?: string, quality?: string, size?: string, safety_identifier?: string, usage?: array{total_tokens: int, input_tokens: int|null, output_tokens: int|null, input_tokens_details: array{text_tokens: int, image_tokens: int}|null, output_tokens_details?: array{text_tokens: int, image_tokens: int}}}>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    /**
     * @param  array<int, CreateResponseData>  $data
     */
    private function __construct(
        public readonly int $created,
        public readonly array $data,
        private readonly MetaInformation $meta,
        public readonly ?ImageResponseUsage $usage = null,
        public readonly ?string $model = null,
        public readonly ?string $background = null,
        public readonly ?string $outputFormat = null,
        public readonly ?string $quality = null,
        public readonly ?string $size = null,
        public readonly ?string $safetyIdentifier = null,
    ) {}

    /**
     * Acts as static factory, and returns a new Response instance.
     *
     * @param  array{created: int, data: array<int, array{url?: string, b64_json?: string, revised_prompt?: string, encrypted_edit_state?: string, generation_id?: string}>, model?: string, background?: string, output_format?: string, quality?: string, size?: string, safety_identifier?: string|null, usage?: array{total_tokens: int, input_tokens?: int, output_tokens?: int, input_tokens_details?: array{text_tokens: int, image_tokens: int}, output_tokens_details?: array{text_tokens: int, image_tokens: int}}}  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        $results = array_map(fn (array $result): CreateResponseData => CreateResponseData::from(
            $result
        ), $attributes['data']);

        return new self(
            $attributes['created'],
            $results,
            $meta,
            isset($attributes['usage']) ? ImageResponseUsage::from($attributes['usage']) : null,
            $attributes['model'] ?? null,
            $attributes['background'] ?? null,
            $attributes['output_format'] ?? null,
            $attributes['quality'] ?? null,
            $attributes['size'] ?? null,
            $attributes['safety_identifier'] ?? null,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return array_filter([
            'created' => $this->created,
            'data' => array_map(
                static fn (CreateResponseData $result): array => $result->toArray(),
                $this->data,
            ),
            'model' => $this->model,
            'background' => $this->background,
            'output_format' => $this->outputFormat,
            'quality' => $this->quality,
            'size' => $this->size,
            'safety_identifier' => $this->safetyIdentifier,
            'usage' => $this->usage?->toArray(),
        ], fn (mixed $value): bool => ! is_null($value));
    }
}
