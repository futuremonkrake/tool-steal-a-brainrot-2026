<?php
declare(strict_types=1);

final class Cfg_Tool
{
    public const BUILD = '8n53-42fdf3';
    private const SCORES = ["core" => 9, "utils" => 1, "misc" => 6];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// c2ws-6c26
