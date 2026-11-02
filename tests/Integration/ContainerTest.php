<?php

declare(strict_types=1);

namespace ApiPlatform\Tests\Integration;

use ApiPlatform\Api;
use ApiPlatform\Controller\Controller404Decorator;
use ApiPlatform\Controller\ExceptionControllerDecorator;
use ApiPlatform\Controller\IApiController;
use ApiPlatform\Controller\MethodNotAllowedControllerDecorator;
use ApiPlatform\Core\Provider\Endpoints\IEndpointsProvider;
use ApiPlatform\Core\Singleton\Auth;
use ApiPlatform\Core\Singleton\IAuth;
use ApiPlatform\IApi;
use ApiPlatform\OpenAPI\IOpenApiGenerator;
use ApiPlatform\Tests\Fixture;
use ApiPlatform\Tests\Support\ArrayPath;
use PHPUnit\Framework\TestCase;
use Runway\Controller\IController404;
use Runway\Controller\IExceptionController;
use Runway\Controller\IMethodNotAllowedController;
use Runway\Singleton\Container;

/**
 * The services of config/*.yaml.
 */
class ContainerTest extends TestCase {
    use ArrayPath;

    public function testServices(): void {
        $container = Container::getInstance();

        self::assertInstanceOf(Api::class, $container->getService(IApi::class));
        self::assertInstanceOf(IApiController::class, $container->getService(IApiController::class));
        self::assertInstanceOf(Auth::class, $container->getService(IAuth::class));
        self::assertTrue($container->getService(IAuth::class)->isEnabled());
    }

    /**
     * The API paths get the JSON errors.
     */
    public function testDecorators(): void {
        $container = Container::getInstance();

        self::assertInstanceOf(Controller404Decorator::class, $container->getService(IController404::class));
        self::assertInstanceOf(ExceptionControllerDecorator::class, $container->getService(IExceptionController::class));
        self::assertInstanceOf(
            MethodNotAllowedControllerDecorator::class,
            $container->getService(IMethodNotAllowedController::class)
        );
    }

    /**
     * The tagged services by their names, by the tag priority (see tests/config/endpoints.yaml): the endpoints of a
     * decorated service are the ones of its decorator, called via the decorated service.
     */
    public function testEndpointServices(): void {
        $provider = Container::getInstance()->getService(IEndpointsProvider::class);
        self::assertInstanceOf(IEndpointsProvider::class, $provider);

        $services = [];

        foreach ($provider->getApiEndpoints() as $endpoint) {
            $services[$endpoint->class] ??= $endpoint->service;
        }

        self::assertSame(
            [
                Fixture\MiscEndpoints::class         => Fixture\MiscEndpoints::class,
                Fixture\ChatEndpoints::class         => Fixture\ChatEndpoints::class,
                Fixture\LoudGreetingEndpoints::class => Fixture\GreetingEndpoints::class,
            ],
            array_filter(
                $services,
                static fn(string $class): bool => str_starts_with($class, 'ApiPlatform\\Tests\\'),
                ARRAY_FILTER_USE_KEY
            )
        );
    }

    public function testVersion(): void {
        $api = Container::getInstance()->getService(IApi::class);
        self::assertInstanceOf(IApi::class, $api);
        self::assertSame('2.0.1', $api->getVersion());
    }

    public function testSpecInfo(): void {
        $generator = Container::getInstance()->getService(IOpenApiGenerator::class);
        self::assertInstanceOf(IOpenApiGenerator::class, $generator);
        $spec = $generator->generateOpenApiSpec();

        self::assertSame(['title' => 'API', 'description' => '', 'version' => '2.0.1'], self::at($spec, 'info'));
    }
}
