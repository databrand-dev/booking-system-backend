<?php

test('the health endpoint returns a successful response', function () {
    $response = $this->get('/api/v1/health');
    $response->assertStatus(200);
});
