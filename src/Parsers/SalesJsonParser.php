<?php

namespace Invoice\Parsers;

class SalesJsonParser
{
    public function parse(string $filePath): array
    {
        $json = file_get_contents($filePath);

        return json_decode($json, true);
    }
}