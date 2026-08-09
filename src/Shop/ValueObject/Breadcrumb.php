<?php

namespace App\Shop\ValueObject;

class Breadcrumb
{
    public function __construct(
        private readonly string  $name,
        private readonly ?string $url,
    )
    {  }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return ?string
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }
}
