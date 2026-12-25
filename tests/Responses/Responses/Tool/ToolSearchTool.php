<?php

use OpenAI\Responses\Responses\Tool\ToolSearchTool;

test('from', function () {
    $response = ToolSearchTool::from(toolToolSearch());

    expect($response)
        ->toBeInstanceOf(ToolSearchTool::class)
        ->type->toBe('tool_search')
        ->description->toBe('A tool for searching tools.')
        ->execution->toBe('server')
        ->parameters->toBeArray();
});

test('from with only a type', function () {
    $response = ToolSearchTool::from(['type' => 'tool_search']);

    expect($response)
        ->description->toBeNull()
        ->execution->toBeNull()
        ->parameters->toBeNull();
});

test('as array accessible', function () {
    $response = ToolSearchTool::from(toolToolSearch());

    expect($response['type'])->toBe('tool_search');
});

test('to array', function () {
    $response = ToolSearchTool::from(toolToolSearch());

    expect($response->toArray())
        ->toBeArray()
        ->toBe(toolToolSearch());
});
