<?php

namespace App\Services;

/**
 * Pure PHP Barcode Generator (Code 128 & Code 39 SVG)
 * Zero external dependencies, 100% offline and scannable.
 */
class BarcodeService
{
    // Code 128B patterns
    private const CODE128_PATTERNS = [
        "212222", "222122", "222221", "121223", "121322", "131222", "122213", "122312", "132212", "221213",
        "221312", "231212", "112232", "122132", "122231", "113222", "123122", "123221", "223211", "221132",
        "221231", "213212", "223112", "312131", "311222", "321122", "321221", "312212", "322112", "322211",
        "212123", "212321", "232121", "111323", "131123", "131321", "112313", "132113", "132311", "211313",
        "231113", "231311", "112133", "112331", "132131", "113123", "113321", "133121", "313121", "211331",
        "231131", "213113", "213311", "213131", "311123", "311321", "331121", "312113", "312311", "332111",
        "314111", "221411", "431111", "111224", "111422", "121124", "121421", "141122", "141221", "112214",
        "112412", "122114", "122411", "142112", "142211", "241211", "221114", "413111", "241112", "134111",
        "111242", "121142", "121241", "114212", "124112", "124211", "411212", "421112", "421211", "212141",
        "214121", "412121", "111143", "111341", "131141", "114113", "114311", "411113", "411311", "113141",
        "114131", "311141", "411131", "211412", "211214", "211232", "2331112"
    ];

    private const START_B = 104;
    private const STOP = 106;

    /**
     * Generate Code 128 SVG string
     */
    public function generateSvg(string $text, int $width = 240, int $height = 60, string $color = '#0F172A', string $bgColor = 'transparent'): string
    {
        $text = strtoupper(preg_replace('/[^A-Za-z0-9_\-\.\s]/', '', $text));
        if ($text === '') {
            $text = 'PROD-01';
        }

        // Calculate values and checksum
        $values = [self::START_B];
        $sum = self::START_B;

        $len = strlen($text);
        for ($i = 0; $i < $len; $i++) {
            $ascii = ord($text[$i]);
            $val = $ascii - 32;
            if ($val < 0 || $val > 95) {
                $val = 0;
            }
            $values[] = $val;
            $sum += $val * ($i + 1);
        }

        $checksum = $sum % 103;
        $values[] = $checksum;
        $values[] = self::STOP;

        // Convert values to bar/space sequence
        $pattern = '';
        foreach ($values as $val) {
            $pattern .= self::CODE128_PATTERNS[$val] ?? '';
        }

        // Total module width
        $totalModules = 0;
        $patLen = strlen($pattern);
        for ($i = 0; $i < $patLen; $i++) {
            $totalModules += (int)$pattern[$i];
        }

        $quietZone = 10;
        $viewBoxWidth = $totalModules + ($quietZone * 2);
        $barHeight = 45;
        $viewBoxHeight = 60;

        $x = $quietZone;
        $rects = '';

        for ($i = 0; $i < $patLen; $i++) {
            $moduleWidth = (int)$pattern[$i];
            $isBar = ($i % 2 === 0);
            if ($isBar) {
                $rects .= "<rect x=\"{$x}\" y=\"4\" width=\"{$moduleWidth}\" height=\"{$barHeight}\" fill=\"{$color}\" />";
            }
            $x += $moduleWidth;
        }

        // Add text below barcode
        $textX = $viewBoxWidth / 2;
        $rects .= "<text x=\"{$textX}\" y=\"57\" font-family=\"monospace\" font-size=\"8\" font-weight=\"bold\" fill=\"{$color}\" text-anchor=\"middle\">{$text}</text>";

        $bgRect = ($bgColor !== 'transparent') ? "<rect width=\"100%\" height=\"100%\" fill=\"{$bgColor}\" />" : '';

        return "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 {$viewBoxWidth} {$viewBoxHeight}\" width=\"{$width}\" height=\"{$height}\">" .
            $bgRect .
            $rects .
            "</svg>";
    }

    /**
     * Generate Data URI (base64 SVG) for inline <img>
     */
    public function generateDataUri(string $text, int $width = 240, int $height = 60, string $color = '#0F172A', string $bgColor = '#FFFFFF'): string
    {
        $svg = $this->generateSvg($text, $width, $height, $color, $bgColor);
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
