<?php

namespace RedJasmine\Socialite\Application\Services\Queries;

use RedJasmine\Support\Domain\Contracts\UserInterface;
use RedJasmine\Support\Domain\Queries\Query;

class GetUsersByOwnerQuery extends Query
{
    public string $appId;

    public UserInterface $owner;

    public ?string $provider;

}