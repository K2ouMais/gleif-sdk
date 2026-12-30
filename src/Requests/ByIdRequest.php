<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;

abstract class ByIdRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(protected string $id) {}

    public function id(): string
    {
        return $this->id;
    }

    abstract protected function endpointTemplate(): string;

    public function resolveEndpoint(): string
    {
        return str_replace('{id}', rawurlencode($this->id), $this->endpointTemplate());
    }
}
