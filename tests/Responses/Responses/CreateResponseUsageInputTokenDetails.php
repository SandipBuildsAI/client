<?php

use OpenAI\Responses\Responses\CreateResponseUsageInputTokenDetails;

test('from', function () {
    $result = CreateResponseUsageInputTokenDetails::from(createResponseResource()['usage']['input_tokens_details']);

    expect($result)
        ->cachedTokens->toBe(0)
        ->cacheWriteTokens->toBe(128);
});

test('from without cache write tokens', function () {
    $result = CreateResponseUsageInputTokenDetails::from(['cached_tokens' => 5]);

    expect($result)
        ->cachedTokens->toBe(5)
        ->cacheWriteTokens->toBeNull();

    expect($result->toArray())
        ->toBe(['cached_tokens' => 5]);
});

test('to array', function () {
    $result = CreateResponseUsageInputTokenDetails::from(createResponseResource()['usage']['input_tokens_details']);

    expect($result->toArray())
        ->toBe(createResponseResource()['usage']['input_tokens_details']);
});
