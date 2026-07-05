<?php

namespace Invoice\Services;

class ProductAliasService
{
    private array $aliases = [];

    public function __construct(
        string $filePath
    ) {
        if (!file_exists($filePath)) {
            return;
        }

        $this->aliases = json_decode(
            file_get_contents($filePath),
            true
        ) ?: [];
    }

    public function resolve(
        string $productName
    ): string {

        return $this->aliases[$productName]
            ?? $productName;
    }
}