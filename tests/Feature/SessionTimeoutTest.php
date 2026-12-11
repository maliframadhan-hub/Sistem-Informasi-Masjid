<?php

it('expires sessions after thirty minutes of inactivity', function () {
    expect(config('session.lifetime'))->toBe(30);
});
