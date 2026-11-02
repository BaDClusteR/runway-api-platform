<?php

declare(strict_types=1);

namespace ApiPlatform\Tests\Fixture;

use ApiPlatform\Attribute as Api;

/**
 * An endpoint collection with a decorator (see LoudGreetingEndpoints).
 */
#[Api\Prefix('greetings')]
class GreetingEndpoints {
    #[Api\Get('{name}', public: true)]
    public function greet(string $name): ResultDTO {
        return new ResultDTO(['greeting' => $this->buildGreeting($name)]);
    }

    protected function buildGreeting(string $name): string {
        return "Hello, $name";
    }
}
