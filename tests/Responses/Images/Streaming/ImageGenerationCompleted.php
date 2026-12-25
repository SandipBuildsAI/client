<?php

use OpenAI\Responses\Images\Streaming\ImageGenerationCompleted;

test('from with model and safety identifier', function () {
    $attributes = [
        'type' => 'image_generation.completed',
        'b64_json' => 'iVBORw0KGgoAAAAN...',
        'created_at' => 1719946520,
        'size' => '1024x1024',
        'quality' => 'high',
        'background' => 'transparent',
        'output_format' => 'png',
        'model' => 'gpt-image-1.5',
        'safety_identifier' => 'user-1234',
    ];

    $response = ImageGenerationCompleted::from($attributes, meta());

    expect($response->toArray())
        ->toBe($attributes)
        ->and($response)
        ->model->toBe('gpt-image-1.5')
        ->safetyIdentifier->toBe('user-1234');
});
