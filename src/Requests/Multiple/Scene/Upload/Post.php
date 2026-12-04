<?php

declare(strict_types=1);

namespace FloorfySDK\Requests\Multiple\Scene\Upload;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'data',
    ];

    public \FloorfySDK\Requests\Multiple\Scene\Upload\Post\UploadDataRequest $data;
}
