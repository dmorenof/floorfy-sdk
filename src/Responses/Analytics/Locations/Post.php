<?php

declare(strict_types=1);

namespace FloorfySDK\Responses\Analytics\Locations;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public \FloorfySDK\Responses\Analytics\Locations\Post\LocationsDataResponse $data;
    public bool $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'status' => is_bool($value) ? $this->status = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
