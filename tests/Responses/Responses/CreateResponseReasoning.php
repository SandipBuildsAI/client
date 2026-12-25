<?php

use OpenAI\Responses\Responses\CreateResponse;
use OpenAI\Responses\Responses\CreateResponseReasoning;
use OpenAI\Responses\Responses\RetrieveResponse;

test('from with all settings', function () {
    $payload = createResponseResource();
    $payload['reasoning'] = [
        'effort' => 'high',
        'generate_summary' => null,
        'summary' => 'detailed',
        'context' => 'all_turns',
        'mode' => 'pro',
        'experimental' => ['persistent' => ['deadline' => '24h']],
    ];

    foreach ([CreateResponse::class, RetrieveResponse::class] as $class) {
        $response = $class::from($payload, meta());

        expect($response->reasoning)
            ->toBeInstanceOf(CreateResponseReasoning::class)
            ->effort->toBe('high')
            ->generateSummary->toBeNull()
            ->summary->toBe('detailed')
            ->context->toBe('all_turns')
            ->mode->toBe('pro')
            ->experimental->toBe(['persistent' => ['deadline' => '24h']]);

        expect($response->toArray()['reasoning'])->toBe($payload['reasoning']);
    }
});

test('from without context, mode and experimental', function () {
    $response = CreateResponseReasoning::from([
        'effort' => 'medium',
        'summary' => null,
        'context' => null,
    ]);

    expect($response)
        ->context->toBeNull()
        ->mode->toBeNull()
        ->experimental->toBeNull();

    expect($response->toArray())->toBe([
        'effort' => 'medium',
        'generate_summary' => null,
        'summary' => null,
    ]);
});
