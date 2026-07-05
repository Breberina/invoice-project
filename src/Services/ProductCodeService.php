<?php

namespace Invoice\Services;

class ProductCodeService
{
    private array $codes = [];

    private array $missingProducts = [];

    private ProductAliasService $aliasService;

    public function __construct(string $filePath, productAliasService $aliasService)
    {
        $this->aliasService = $aliasService;
        $data = json_decode(
            file_get_contents($filePath),
            true
        );

        foreach ($data as $name => $code) {
            $this->codes[$this->normalize($name)] = $code;
        }
    }

    public function getCode(string $productName): string
    {
        $productName = $this->aliasService->resolve(
            $productName
        );

        $normalized = $this->normalize(
            $productName
        );

        if (!isset($this->codes[$normalized])) {

            $this->missingProducts[$productName] = true;

            return '';
        }

        return $this->codes[$normalized];
    }

    public function getMissingProducts(): array
    {
        return array_keys($this->missingProducts);
    }

    private function normalize(string $value): string
    {
        $value = mb_strtoupper($value, 'UTF-8');

        $value = str_replace(
            ['Š', 'Đ', 'Č', 'Ć', 'Ž'],
            ['S', 'DJ', 'C', 'C', 'Z'],
            $value
        );

        $value = preg_replace('/\s+/', ' ', $value);

        return trim($value);
    }
}