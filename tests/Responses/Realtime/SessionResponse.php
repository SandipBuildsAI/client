<?php

use OpenAI\Responses\Realtime\Session\ClientSecret;
use OpenAI\Responses\Realtime\Session\TurnDetection;
use OpenAI\Responses\Realtime\SessionResponse;
use OpenAI\Responses\Realtime\Tools\FunctionTool;

test('from', function () {
    $response = SessionResponse::from(sessionResponseResource());

    expect($response)
        ->toBeInstanceOf(SessionResponse::class)
        ->clientSecret->toBeInstanceOf(ClientSecret::class)
        ->inputAudioFormat->toBe('pcm16')
        ->inputAudioTranscription->toBeNull()
        ->instructions->toBe('Your knowledge cutoff is 2023-10. You are a helpful assistant.')
        ->maxResponseOutputTokens->toBe('inf')
        ->modalities->toBe(['audio', 'text'])
        ->outputAudioFormat->toBe('pcm16')
        ->temperature->toBe(0.7)
        ->toolChoice->toBe('auto')
        ->tools->toBeArray()
        ->turnDetection->toBeInstanceOf(TurnDetection::class)
        ->voice->toBe('alloy');
});

test('from with a function tool without description and parameters', function () {
    $attributes = sessionResponseResource();
    $attributes['tools'] = [['name' => 'end_call', 'type' => 'function']];

    $response = SessionResponse::from($attributes);

    expect($response->tools[0])
        ->toBeInstanceOf(FunctionTool::class)
        ->name->toBe('end_call')
        ->description->toBeNull()
        ->parameters->toBeNull();
});
