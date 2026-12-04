<?php

declare(strict_types=1);

namespace FloorfySDK\Requests\Analytics\Visits;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'data',
    ];

    public \FloorfySDK\Requests\Analytics\Visits\Post\VisitsDataRequest $data;
}
