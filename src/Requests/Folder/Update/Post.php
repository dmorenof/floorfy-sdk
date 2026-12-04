<?php

declare(strict_types=1);

namespace FloorfySDK\Requests\Folder\Update;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'data',
    ];

    public \FloorfySDK\Requests\Folder\Update\Post\UpdateDataRequest $data;
}
