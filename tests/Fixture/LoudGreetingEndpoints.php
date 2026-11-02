<?php

declare(strict_types=1);

namespace ApiPlatform\Tests\Fixture;

/**
 * The decorator of GreetingEndpoints: the endpoints are inherited, they are called via the decorated service.
 */
class LoudGreetingEndpoints extends GreetingEndpoints {
    protected function buildGreeting(string $name): string {
        return strtoupper(parent::buildGreeting($name)) . '!';
    }
}
