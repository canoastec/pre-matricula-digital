<?php

namespace iEducar\Packages\PreMatricula\GraphQL\Queries;

use iEducar\Packages\PreMatricula\Services\SiecSubscriptionService;

class GetSiecSubscriptionByProtocol
{
    public function __invoke(mixed $_, array $args): ?array
    {
        if (!config('prematricula.siec.enabled')) {
            return null;
        }

        return app(SiecSubscriptionService::class)->find($args['protocol']);
    }
}