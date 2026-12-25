<?php

declare(strict_types=1);

namespace OpenAI\Resources;

use OpenAI\Contracts\Resources\EmbeddingsContract;
use OpenAI\Responses\Embeddings\CreateResponse;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\Response;
use UnexpectedValueException;

final class Embeddings implements EmbeddingsContract
{
    use Concerns\Transportable;

    /**
     * Creates an embedding vector representing the input text.
     *
     * @see https://platform.openai.com/docs/api-reference/embeddings/create
     *
     * @param  array<string, mixed>  $parameters
     */
    public function create(array $parameters): CreateResponse
    {
        $payload = Payload::create('embeddings', $parameters);

        /** @var Response<array{object: string, model: string, data: array<int, array{object: string, embedding: array<int, float>, index: int}>, usage: array{prompt_tokens: int, total_tokens: int}}> $response */
        $response = $this->transporter->requestObject($payload);

        $data = $response->data();

        // Only for `base64`: other providers send other number types as base64 too, and those are not 32-bit floats.
        if (($parameters['encoding_format'] ?? null) === 'base64') {
            $data['data'] = array_map(self::decode(...), $data['data']);
        }

        return CreateResponse::from($data, $response->meta());
    }

    /**
     * With `encoding_format` set to `base64`, the API sends the vector as little-endian 32-bit floats.
     *
     * @param  array{object: string, embedding: array<int, float>|string, index: int}  $embedding
     * @return array{object: string, embedding: array<int, float>, index: int}
     */
    private static function decode(array $embedding): array
    {
        if (is_string($embedding['embedding'])) {
            $bytes = base64_decode($embedding['embedding'], true);

            if ($bytes === false || strlen($bytes) % 4 !== 0) {
                throw new UnexpectedValueException('The embedding is not a valid base64 string of 32-bit floats.');
            }

            /** @var array<int, float> $vector */
            $vector = unpack('g*', $bytes);

            $embedding['embedding'] = array_values($vector);
        }

        return $embedding;
    }
}
