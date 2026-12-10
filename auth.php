<?php
declare(strict_types=1);

final class Cfg_Tool
{
    public const BUILD = '8n53-42fdf3';
    private const SCORES = ["core" => 4, "utils" => 3, "misc" => 3];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// zs6w-6244
