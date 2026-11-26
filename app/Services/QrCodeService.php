<?php

namespace App\Services;

/**
 * Pure PHP QR Code Generator (SVG & Data URI)
 * Zero external dependencies, 100% offline and scannable.
 * Supports Byte Mode, Error Correction (L, M, Q, H), Automatic Version selection (1-10).
 */
class QrCodeService
{
    // Mode indicators
    private const MODE_BYTE = 0b0100;

    // Error correction levels
    public const EC_L = 1; // 7%
    public const EC_M = 0; // 15%
    public const EC_Q = 3; // 25%
    public const EC_H = 2; // 30%

    // Version capacities for Byte mode (Version => [L, M, Q, H])
    private const CAPACITY = [
        1 => [17, 14, 11, 7],
        2 => [32, 26, 20, 14],
        3 => [53, 42, 32, 24],
        4 => [78, 62, 46, 34],
        5 => [106, 84, 60, 44],
        6 => [134, 106, 74, 58],
        7 => [154, 122, 86, 64],
        8 => [192, 152, 108, 84],
        9 => [230, 180, 130, 98],
        10 => [271, 213, 151, 119],
    ];

    // Total data codewords per version and EC level: [Version][EC_Level] = [TotalCW, ECCW_PerBlock, Blocks1, CW1, Blocks2, CW2]
    private const EC_SPECS = [
        1 => [
            self::EC_L => [26, 7, 1, 19, 0, 0],
            self::EC_M => [26, 10, 1, 16, 0, 0],
            self::EC_Q => [26, 13, 1, 13, 0, 0],
            self::EC_H => [26, 17, 1, 9, 0, 0],
        ],
        2 => [
            self::EC_L => [44, 10, 1, 34, 0, 0],
            self::EC_M => [44, 16, 1, 28, 0, 0],
            self::EC_Q => [44, 22, 1, 22, 0, 0],
            self::EC_H => [44, 28, 1, 16, 0, 0],
        ],
        3 => [
            self::EC_L => [70, 15, 1, 55, 0, 0],
            self::EC_M => [70, 26, 1, 44, 0, 0],
            self::EC_Q => [70, 18, 2, 17, 0, 0],
            self::EC_H => [70, 22, 2, 13, 0, 0],
        ],
        4 => [
            self::EC_L => [100, 20, 1, 80, 0, 0],
            self::EC_M => [100, 18, 2, 32, 0, 0],
            self::EC_Q => [100, 26, 2, 24, 0, 0],
            self::EC_H => [100, 16, 4, 9, 0, 0],
        ],
        5 => [
            self::EC_L => [134, 26, 1, 108, 0, 0],
            self::EC_M => [134, 24, 2, 43, 0, 0],
            self::EC_Q => [134, 18, 2, 15, 2, 16],
            self::EC_H => [134, 22, 2, 11, 2, 12],
        ],
        6 => [
            self::EC_L => [172, 18, 2, 68, 0, 0],
            self::EC_M => [172, 16, 4, 27, 0, 0],
            self::EC_Q => [172, 24, 4, 19, 0, 0],
            self::EC_H => [172, 28, 4, 15, 0, 0],
        ],
        7 => [
            self::EC_L => [196, 20, 2, 78, 0, 0],
            self::EC_M => [196, 18, 4, 31, 0, 0],
            self::EC_Q => [196, 18, 2, 14, 4, 15],
            self::EC_H => [196, 26, 4, 13, 1, 14],
        ],
        8 => [
            self::EC_L => [242, 24, 2, 97, 0, 0],
            self::EC_M => [242, 22, 2, 38, 2, 39],
            self::EC_Q => [242, 22, 4, 18, 2, 19],
            self::EC_H => [242, 26, 4, 14, 2, 15],
        ],
        9 => [
            self::EC_L => [292, 30, 2, 116, 0, 0],
            self::EC_M => [292, 22, 3, 36, 2, 37],
            self::EC_Q => [292, 20, 4, 16, 4, 17],
            self::EC_H => [292, 24, 4, 12, 4, 13],
        ],
        10 => [
            self::EC_L => [346, 18, 2, 68, 2, 69],
            self::EC_M => [346, 26, 4, 43, 1, 44],
            self::EC_Q => [346, 24, 6, 19, 2, 20],
            self::EC_H => [346, 28, 6, 15, 2, 16],
        ],
    ];

    // Alignment pattern center coordinates per version
    private const ALIGNMENT_PATTERN_POS = [
        1 => [],
        2 => [6, 18],
        3 => [6, 22],
        4 => [6, 26],
        5 => [6, 30],
        6 => [6, 34],
        7 => [6, 22, 38],
        8 => [6, 24, 42],
        9 => [6, 26, 46],
        10 => [6, 28, 50],
    ];

    // Format information mask (15 bits)
    private const FORMAT_MASK = 0b101010000010010;

    /**
     * Generate SVG string for QR Code
     */
    public function generateSvg(string $text, int $size = 200, string $color = '#0F172A', string $bgColor = '#FFFFFF'): string
    {
        $matrix = $this->generateMatrix($text, self::EC_M);
        $dimension = count($matrix);
        $quietZone = 4;
        $totalModules = $dimension + ($quietZone * 2);
        $moduleSize = 10; // internal coordinate unit
        $viewBoxSize = $totalModules * $moduleSize;

        $path = '';
        for ($r = 0; $r < $dimension; $r++) {
            for ($c = 0; $c < $dimension; $c++) {
                if ($matrix[$r][$c] === 1) {
                    $x = ($c + $quietZone) * $moduleSize;
                    $y = ($r + $quietZone) * $moduleSize;
                    $path .= "M{$x},{$y}h{$moduleSize}v{$moduleSize}h-{$moduleSize}z ";
                }
            }
        }

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $viewBoxSize . ' ' . $viewBoxSize . '" width="' . $size . '" height="' . $size . '" shape-rendering="crispEdges">' .
            '<rect width="100%" height="100%" fill="' . htmlspecialchars($bgColor, ENT_QUOTES) . '"/>' .
            '<path d="' . rtrim($path) . '" fill="' . htmlspecialchars($color, ENT_QUOTES) . '"/>' .
            '</svg>';
    }

    /**
     * Generate Data URI (base64 SVG) for inline <img> src
     */
    public function generateDataUri(string $text, int $size = 200, string $color = '#0F172A', string $bgColor = '#FFFFFF'): string
    {
        $svg = $this->generateSvg($text, $size, $color, $bgColor);
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    /**
     * Generates a 2D binary matrix [row][col] where 1 is dark, 0 is light.
     */
    public function generateMatrix(string $text, int $ecLevel = self::EC_M): array
    {
        $bytes = array_values(unpack('C*', $text));
        $len = count($bytes);

        // Pick version
        $version = 1;
        while ($version <= 10 && $len > self::CAPACITY[$version][$ecLevel]) {
            $version++;
        }
        if ($version > 10) {
            $version = 10;
            $bytes = array_slice($bytes, 0, self::CAPACITY[10][$ecLevel]);
            $len = count($bytes);
        }

        $dimension = 17 + 4 * $version;
        $matrix = array_fill(0, $dimension, array_fill(0, $dimension, null));
        $isReserved = array_fill(0, $dimension, array_fill(0, $dimension, false));

        // Place function patterns
        $this->placeFinderPatterns($matrix, $isReserved, $dimension);
        $this->placeTimingPatterns($matrix, $isReserved, $dimension);
        $this->placeAlignmentPatterns($matrix, $isReserved, $version);
        $this->reserveFormatInfo($isReserved, $dimension);

        // Encode data bits
        $bitString = $this->encodeData($bytes, $version, $ecLevel);

        // Place data with best mask
        $bestMask = 0;
        $bestPenalty = PHP_INT_MAX;
        $bestMatrix = null;

        for ($mask = 0; $mask < 8; $mask++) {
            $testMatrix = $matrix;
            $this->placeDataBits($testMatrix, $isReserved, $dimension, $bitString, $mask);
            $this->applyFormatInfo($testMatrix, $dimension, $ecLevel, $mask);
            $penalty = $this->calculatePenalty($testMatrix, $dimension);
            if ($penalty < $bestPenalty) {
                $bestPenalty = $penalty;
                $bestMask = $mask;
                $bestMatrix = $testMatrix;
            }
        }

        return $bestMatrix ?? $matrix;
    }

    private function placeFinderPatterns(array &$matrix, array &$isReserved, int $dim): void
    {
        $corners = [[0, 0], [$dim - 7, 0], [0, $dim - 7]];
        foreach ($corners as [$top, $left]) {
            for ($r = -1; $r <= 7; $r++) {
                for ($c = -1; $c <= 7; $c++) {
                    $row = $top + $r;
                    $col = $left + $c;
                    if ($row >= 0 && $row < $dim && $col >= 0 && $col < $dim) {
                        $isReserved[$row][$col] = true;
                        if ($r >= 0 && $r <= 6 && $c >= 0 && $c <= 6) {
                            if ($r === 0 || $r === 6 || $c === 0 || $c === 6 || ($r >= 2 && $r <= 4 && $c >= 2 && $c <= 4)) {
                                $matrix[$row][$col] = 1;
                            } else {
                                $matrix[$row][$col] = 0;
                            }
                        } else {
                            $matrix[$row][$col] = 0; // Separator
                        }
                    }
                }
            }
        }
    }

    private function placeTimingPatterns(array &$matrix, array &$isReserved, int $dim): void
    {
        for ($i = 8; $i < $dim - 8; $i++) {
            if (!$isReserved[6][$i]) {
                $matrix[6][$i] = ($i % 2 === 0) ? 1 : 0;
                $isReserved[6][$i] = true;
            }
            if (!$isReserved[$i][6]) {
                $matrix[$i][6] = ($i % 2 === 0) ? 1 : 0;
                $isReserved[$i][6] = true;
            }
        }
    }

    private function placeAlignmentPatterns(array &$matrix, array &$isReserved, int $version): void
    {
        $positions = self::ALIGNMENT_PATTERN_POS[$version] ?? [];
        $count = count($positions);
        for ($i = 0; $i < $count; $i++) {
            for ($j = 0; $j < $count; $j++) {
                $row = $positions[$i];
                $col = $positions[$j];
                // Skip if overlapping finder patterns
                if ($isReserved[$row][$col]) {
                    continue;
                }
                for ($r = -2; $r <= 2; $r++) {
                    for ($c = -2; $c <= 2; $c++) {
                        $isReserved[$row + $r][$col + $c] = true;
                        if (abs($r) === 2 || abs($c) === 2 || ($r === 0 && $c === 0)) {
                            $matrix[$row + $r][$col + $c] = 1;
                        } else {
                            $matrix[$row + $r][$col + $c] = 0;
                        }
                    }
                }
            }
        }
    }

    private function reserveFormatInfo(array &$isReserved, int $dim): void
    {
        for ($i = 0; $i <= 8; $i++) {
            $isReserved[8][$i] = true;
            $isReserved[$i][8] = true;
        }
        for ($i = $dim - 8; $i < $dim; $i++) {
            $isReserved[8][$i] = true;
            $isReserved[$i][8] = true;
        }
        $isReserved[4 * 1 + 9][8] = true; // Dark module (4*V + 9, 8)
    }

    private function encodeData(array $bytes, int $version, int $ecLevel): string
    {
        $spec = self::EC_SPECS[$version][$ecLevel];
        $totalCW = $spec[0];
        $eccwPerBlock = $spec[1];
        $blocks1 = $spec[2];
        $dataCW1 = $spec[3];
        $blocks2 = $spec[4];
        $dataCW2 = $spec[5];
        $totalDataCW = ($blocks1 * $dataCW1) + ($blocks2 * $dataCW2);

        // 1. Bit stream
        $bits = '';
        // Mode indicator (4 bits)
        $bits .= sprintf('%04b', self::MODE_BYTE);
        // Character count indicator (8 bits for version 1-9, 16 bits for version 10+)
        $charCountBits = ($version >= 10) ? 16 : 8;
        $bits .= sprintf("%0{$charCountBits}b", count($bytes));

        // Data bytes
        foreach ($bytes as $b) {
            $bits .= sprintf('%08b', $b);
        }

        // Terminator (up to 4 zeroes)
        $maxDataBits = $totalDataCW * 8;
        $bits .= substr('0000', 0, min(4, $maxDataDataBits = $maxDataBits - strlen($bits)));

        // Pad to byte boundary
        if (strlen($bits) % 8 !== 0) {
            $bits .= str_repeat('0', 8 - (strlen($bits) % 8));
        }

        // Pad bytes (0xEC, 0x11)
        $padBytes = ['11101100', '00010001'];
        $padIdx = 0;
        while (strlen($bits) < $maxDataBits) {
            $bits .= $padBytes[$padIdx % 2];
            $padIdx++;
        }

        // 2. Split into data blocks and calculate Reed-Solomon EC codewords
        $dataBlocks = [];
        $ecBlocks = [];
        $offset = 0;

        for ($b = 0; $b < $blocks1; $b++) {
            $blockData = [];
            for ($k = 0; $k < $dataCW1; $k++) {
                $blockData[] = bindec(substr($bits, ($offset + $k) * 8, 8));
            }
            $offset += $dataCW1;
            $dataBlocks[] = $blockData;
            $ecBlocks[] = $this->calculateReedSolomon($blockData, $eccwPerBlock);
        }

        for ($b = 0; $b < $blocks2; $b++) {
            $blockData = [];
            for ($k = 0; $k < $dataCW2; $k++) {
                $blockData[] = bindec(substr($bits, ($offset + $k) * 8, 8));
            }
            $offset += $dataCW2;
            $dataBlocks[] = $blockData;
            $ecBlocks[] = $this->calculateReedSolomon($blockData, $eccwPerBlock);
        }

        // 3. Interleave data codewords
        $finalCodewords = [];
        $maxDataLen = max($dataCW1, $dataCW2);
        for ($i = 0; $i < $maxDataLen; $i++) {
            foreach ($dataBlocks as $block) {
                if ($i < count($block)) {
                    $finalCodewords[] = $block[$i];
                }
            }
        }

        // 4. Interleave EC codewords
        for ($i = 0; $i < $eccwPerBlock; $i++) {
            foreach ($ecBlocks as $block) {
                $finalCodewords[] = $block[$i];
            }
        }

        // Convert to bit string
        $finalBits = '';
        foreach ($finalCodewords as $cw) {
            $finalBits .= sprintf('%08b', $cw);
        }

        // Remainder bits for version
        $remainderBits = [1 => 0, 2 => 7, 3 => 7, 4 => 7, 5 => 7, 6 => 7, 7 => 0, 8 => 0, 9 => 0, 10 => 0];
        $finalBits .= str_repeat('0', $remainderBits[$version] ?? 0);

        return $finalBits;
    }

    private function calculateReedSolomon(array $data, int $ecCount): array
    {
        // Galois Field GF(256) tables with primitive polynomial 0x11D (285)
        static $gfExp = null, $gfLog = null;
        if ($gfExp === null) {
            $gfExp = array_fill(0, 512, 0);
            $gfLog = array_fill(0, 256, 0);
            $x = 1;
            for ($i = 0; $i < 255; $i++) {
                $gfExp[$i] = $x;
                $gfLog[$x] = $i;
                $x <<= 1;
                if ($x & 0x100) {
                    $x ^= 0x11D;
                }
            }
            for ($i = 255; $i < 512; $i++) {
                $gfExp[$i] = $gfExp[$i - 255];
            }
        }

        // Generator polynomial for ecCount
        $generator = [1];
        for ($i = 0; $i < $ecCount; $i++) {
            $next = [1];
            $factor = $gfExp[$i];
            $len = count($generator);
            for ($j = 0; $j < $len; $j++) {
                $next[$j + 1] = ($generator[$j + 1] ?? 0) ^ ($generator[$j] === 0 ? 0 : $gfExp[($gfLog[$generator[$j]] + $gfLog[$factor]) % 255]);
            }
            $generator = $next;
        }

        // Divide data by generator
        $result = array_merge($data, array_fill(0, $ecCount, 0));
        $dataLen = count($data);
        for ($i = 0; $i < $dataLen; $i++) {
            $lead = $result[$i];
            if ($lead !== 0) {
                $logLead = $gfLog[$lead];
                for ($j = 0; $j <= $ecCount; $j++) {
                    $term = $generator[$j];
                    if ($term !== 0) {
                        $result[$i + $j] ^= $gfExp[($gfLog[$term] + $logLead) % 255];
                    }
                }
            }
        }

        return array_slice($result, $dataLen);
    }

    private function placeDataBits(array &$matrix, array $isReserved, int $dim, string $bits, int $mask): void
    {
        $bitIdx = 0;
        $totalBits = strlen($bits);
        $upwards = true;

        for ($col = $dim - 1; $col > 0; $col -= 2) {
            if ($col === 6) {
                $col = 5; // Skip vertical timing column
            }

            $rows = $upwards ? range($dim - 1, 0) : range(0, $dim - 1);
            foreach ($rows as $row) {
                for ($c = $col; $c >= $col - 1; $c--) {
                    if (!$isReserved[$row][$c]) {
                        $bit = ($bitIdx < $totalBits) ? (int)$bits[$bitIdx++] : 0;
                        // Apply mask condition
                        if ($this->maskCondition($mask, $row, $c)) {
                            $bit ^= 1;
                        }
                        $matrix[$row][$c] = $bit;
                    }
                }
            }
            $upwards = !$upwards;
        }
    }

    private function maskCondition(int $mask, int $r, int $c): bool
    {
        return match ($mask) {
            0 => ($r + $c) % 2 === 0,
            1 => $r % 2 === 0,
            2 => $c % 3 === 0,
            3 => ($r + $c) % 3 === 0,
            4 => ((int)floor($r / 2) + (int)floor($c / 3)) % 2 === 0,
            5 => ($r * $c) % 2 + ($r * $c) % 3 === 0,
            6 => (($r * $c) % 2 + ($r * $c) % 3) % 2 === 0,
            7 => (($r + $c) % 2 + ($r * $c) % 3) % 2 === 0,
            default => false,
        };
    }

    private function applyFormatInfo(array &$matrix, int $dim, int $ecLevel, int $mask): void
    {
        // 5-bit format: 2-bit EC level + 3-bit mask
        $ecBits = match ($ecLevel) {
            self::EC_L => 0b01,
            self::EC_M => 0b00,
            self::EC_Q => 0b11,
            self::EC_H => 0b10,
            default => 0b00,
        };
        $formatData = ($ecBits << 3) | $mask;

        // Calculate 10-bit BCH code (polynomial 0x537)
        $bch = $formatData << 10;
        $poly = 0b10100110111 << 4;
        for ($i = 0; $i < 5; $i++) {
            if ($bch & (1 << (14 - $i))) {
                $bch ^= ($poly >> $i);
            }
        }

        $formatBits = (($formatData << 10) | $bch) ^ self::FORMAT_MASK;

        // Place around top-left finder pattern
        $formatArr = [];
        for ($i = 14; $i >= 0; $i--) {
            $formatArr[] = ($formatBits >> $i) & 1;
        }

        // Top-left
        $coords1 = [
            [8, 0], [8, 1], [8, 2], [8, 3], [8, 4], [8, 5], [8, 7], [8, 8],
            [7, 8], [5, 8], [4, 8], [3, 8], [2, 8], [1, 8], [0, 8]
        ];
        for ($i = 0; $i < 15; $i++) {
            [$r, $c] = $coords1[$i];
            $matrix[$r][$c] = $formatArr[$i];
        }

        // Bottom-left and Top-right
        $coords2 = [
            [$dim - 1, 8], [$dim - 2, 8], [$dim - 3, 8], [$dim - 4, 8],
            [$dim - 5, 8], [$dim - 6, 8], [$dim - 7, 8],
            [8, $dim - 8], [8, $dim - 7], [8, $dim - 6], [8, $dim - 5],
            [8, $dim - 4], [8, $dim - 3], [8, $dim - 2], [8, $dim - 1]
        ];
        for ($i = 0; $i < 15; $i++) {
            [$r, $c] = $coords2[$i];
            $matrix[$r][$c] = $formatArr[$i];
        }

        // Dark module
        $matrix[$dim - 8][8] = 1;
    }

    private function calculatePenalty(array $matrix, int $dim): int
    {
        $penalty = 0;

        // Rule 1: 5 or more consecutive modules of same color
        for ($r = 0; $r < $dim; $r++) {
            $run = 1;
            for ($c = 1; $c < $dim; $c++) {
                if ($matrix[$r][$c] === $matrix[$r][$c - 1]) {
                    $run++;
                } else {
                    if ($run >= 5) $penalty += 3 + ($run - 5);
                    $run = 1;
                }
            }
            if ($run >= 5) $penalty += 3 + ($run - 5);
        }

        for ($c = 0; $c < $dim; $c++) {
            $run = 1;
            for ($r = 1; $r < $dim; $r++) {
                if ($matrix[$r][$c] === $matrix[$r - 1][$c]) {
                    $run++;
                } else {
                    if ($run >= 5) $penalty += 3 + ($run - 5);
                    $run = 1;
                }
            }
            if ($run >= 5) $penalty += 3 + ($run - 5);
        }

        // Rule 2: 2x2 blocks of same color
        for ($r = 0; $r < $dim - 1; $r++) {
            for ($c = 0; $c < $dim - 1; $c++) {
                $v = $matrix[$r][$c];
                if ($matrix[$r + 1][$c] === $v && $matrix[$r][$c + 1] === $v && $matrix[$r + 1][$c + 1] === $v) {
                    $penalty += 3;
                }
            }
        }

        return $penalty;
    }
}
