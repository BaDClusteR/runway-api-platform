<?php

declare(strict_types=1);

namespace ApiPlatform\DTO;

readonly class ApiEndpointDTO {
    /**
     * @param string                               $path         The path template relative to the API prefix, e.g.
     *                                                           "chats/{chatId}/chunks/{index}".
     * @param string                               $routeName    The name of the router route of the endpoint.
     * @param array<string, string>                $requirements Placeholder name => regexp of its value (see
     *                                                           Runway\Router\Compiler\RouteCompiler).
     * @param array<string, ApiMethodParameterDTO> $parameters   The method arguments by name, with their sources.
     * @param class-string                         $class        The class of the endpoint method.
     * @param string                               $service      The name of the container service of the endpoint
     *                                                           (e.g. the decorated service of a decorator class); empty
     *                                                           for the service named after the class.
     */
    public function __construct(
        public string $path,
        public string $requestMethod,
        public string $class,
        public string $method,
        public bool   $isPublic,
        public string $routeName = '',
        public array  $requirements = [],
        public array  $parameters = [],
        public string $service = ''
    ) {}

    public function withService(string $service): self {
        return new self(
            path: $this->path,
            requestMethod: $this->requestMethod,
            class: $this->class,
            method: $this->method,
            isPublic: $this->isPublic,
            routeName: $this->routeName,
            requirements: $this->requirements,
            parameters: $this->parameters,
            service: $service
        );
    }

    /**
     * The name of the container service to call the endpoint method of.
     */
    public function getServiceName(): string {
        return $this->service !== '' ? $this->service : $this->class;
    }
}
