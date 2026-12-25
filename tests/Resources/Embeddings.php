<?php

use OpenAI\Responses\Embeddings\CreateResponse;
use OpenAI\Responses\Embeddings\CreateResponseEmbedding;
use OpenAI\Responses\Embeddings\CreateResponseUsage;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\ValueObjects\Transporter\Response;

test('create', function () {
    $client = mockClient('POST', 'embeddings', [
        'model' => 'text-similarity-babbage-001',
        'input' => 'The food was delicious and the waiter...',
    ], Response::from(embeddingList(), metaHeaders()));

    $result = $client->embeddings()->create([
        'model' => 'text-similarity-babbage-001',
        'input' => 'The food was delicious and the waiter...',
    ]);

    expect($result)
        ->toBeInstanceOf(CreateResponse::class)
        ->object->toBe('list')
        ->embeddings->toBeArray()->toHaveCount(2)
        ->embeddings->each->toBeInstanceOf(CreateResponseEmbedding::class)
        ->usage->toBeInstanceOf(CreateResponseUsage::class);

    expect($result->embeddings[0])
        ->object->toBe('embedding')
        ->index->toBe(0)
        ->embedding->toBeArray()->toBe([
            -0.008906792,
            -0.013743395,
            0.009874112,
        ]);

    expect($result->usage)
        ->promptTokens->toBe(8)
        ->totalTokens->toBe(8);

    expect($result->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('create with base64 encoding', function () {
    $parameters = [
        'model' => 'text-embedding-3-small',
        'input' => 'The food was delicious and the waiter...',
        'encoding_format' => 'base64',
    ];

    $client = mockClient('POST', 'embeddings', $parameters, Response::from([
        ...embeddingList(),
        'data' => [[...embedding(), 'embedding' => 'A1fLvaC4Bb0QB7w8']],
    ], metaHeaders()));

    $result = $client->embeddings()->create($parameters);

    expect($result->embeddings[0]->embedding)
        ->toBe([
            -0.09928705543279648,
            -0.032646775245666504,
            0.02295258641242981,
        ]);
});

test('create with a broken base64 string', function (string $embedding) {
    $parameters = [
        'model' => 'text-embedding-3-small',
        'input' => 'The food was delicious and the waiter...',
        'encoding_format' => 'base64',
    ];

    $client = mockClient('POST', 'embeddings', $parameters, Response::from([
        ...embeddingList(),
        'data' => [[...embedding(), 'embedding' => $embedding]],
    ], metaHeaders()));

    $client->embeddings()->create($parameters);
})->with([
    'not base64' => ['!!!!'],
    'cut off' => ['A1fLvaC4Bb0QB7w='],
])->throws(UnexpectedValueException::class);

test('create does not decode a string that was not requested as base64', function () {
    $parameters = [
        'model' => 'pplx-embed-v1-0.6b',
        'input' => 'The food was delicious and the waiter...',
    ];

    // Perplexity sends 8-bit integers as base64 by default
    $client = mockClient('POST', 'embeddings', $parameters, Response::from([
        ...embeddingList(),
        'data' => [[...embedding(), 'embedding' => '9ccA9EH1+/M=']],
    ], metaHeaders()));

    $client->embeddings()->create($parameters);
})->throws(TypeError::class);
