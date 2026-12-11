<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Requests\RegistrationAgents;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class AllRegistrationAgents extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        private string $leiIssuer = '',
        private string $lei = '',
    ) {}

    public function resolveEndpoint(): string
    {
        return '/v1/registration-agents';
    }

    /**
     * @return array<string, string>
     */
    protected function defaultQuery(): array
    {
        $query = [];

        if ($this->leiIssuer !== '') {
            $query['filter[leiIssuer]'] = $this->leiIssuer;
        }

        if ($this->lei !== '') {
            $query['filter[lei]'] = $this->lei;
        }

        return $query;
    }
}
