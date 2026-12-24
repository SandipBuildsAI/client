<?php

use OpenAI\Responses\Responses\Input\AcknowledgedSafetyCheck;
use OpenAI\Responses\Responses\Input\ComputerToolCallOutput;
use OpenAI\Responses\Responses\Input\ComputerToolCallOutputScreenshot;

test('from', function () {
    $response = ComputerToolCallOutput::from(computerToolCallOutputItem());

    expect($response)
        ->toBeInstanceOf(ComputerToolCallOutput::class)
        ->type->toBe('computer_call_output')
        ->callId->toBe('call_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c')
        ->currentUrl->toBe('https://example.com')
        ->output->toBeInstanceOf(ComputerToolCallOutputScreenshot::class)
        ->output->detail->toBe('auto')
        ->acknowledgedSafetyChecks->{0}->toBeInstanceOf(AcknowledgedSafetyCheck::class);
});

test('from a stored item without safety checks or a screenshot url', function () {
    $response = ComputerToolCallOutput::from([
        'id' => 'cuo_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'type' => 'computer_call_output',
        'status' => 'completed',
        'call_id' => 'call_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c',
        'current_url' => null,
        'output' => [
            'type' => 'computer_screenshot',
            'detail' => 'auto',
            'file_id' => null,
            'image_url' => null,
        ],
    ]);

    expect($response)
        ->acknowledgedSafetyChecks->toBe([])
        ->currentUrl->toBeNull()
        ->output->fileId->toBeNull()
        ->output->imageUrl->toBeNull();
});

test('from an acknowledged safety check with a null code and message', function () {
    $attributes = computerToolCallOutputItem();
    $attributes['acknowledged_safety_checks'][0]['code'] = null;
    $attributes['acknowledged_safety_checks'][0]['message'] = null;

    $response = ComputerToolCallOutput::from($attributes);

    expect($response->acknowledgedSafetyChecks[0])
        ->id->toBe('cu_sc_67ccf18f64008190a39b619f4c8455ef087bb177ab789d5c')
        ->code->toBeNull()
        ->message->toBeNull();

    expect($response->toArray())->toBe($attributes);
});

test('from an acknowledged safety check with only an id', function () {
    $attributes = computerToolCallOutputItem();
    $attributes['acknowledged_safety_checks'] = [['id' => 'cu_sc_123']];

    expect(ComputerToolCallOutput::from($attributes)->acknowledgedSafetyChecks[0])
        ->id->toBe('cu_sc_123')
        ->code->toBeNull()
        ->message->toBeNull();
});

it('to array', function () {
    $response = ComputerToolCallOutput::from(computerToolCallOutputItem());

    expect($response->toArray())->toBe(computerToolCallOutputItem());
});
