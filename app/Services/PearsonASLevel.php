<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;

class PearsonASLevel
{
    /**
     * Apply subject-code-based paper filtering for Pearson AS Level subjects.
     *
     * @param  Builder     $query
     * @param  string      $subjectCode  Full subject code from the request (e.g. "8CH0")
     * @param  string|null $optCode      Option code from the request
     * @return Builder
     */
    public static function apply(Builder $query, string $subjectCode, ?string $optCode = null): Builder
    {
        // dd($subjectCode, $optCode);
        if (in_array($subjectCode, [
    '8FM0',
    '8FM0 01',
    '8FM0 2A-2K',
    '8FM0 2A', '8FM0 2B', '8FM0 2C', '8FM0 2D', '8FM0 2E', '8FM0 2F', '8FM0 2G', '8FM0 2H', '8FM0 2J', '8FM0 2K',
    '8FM0 21', '8FM0 22', '8FM0 23', '8FM0 24', '8FM0 25', '8FM0 26', '8FM0 27', '8FM0 28',
], true) && !empty($optCode)) {
    $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

    switch ($cleanOptCode) {
        case 'A':
            $query->whereIn('subjectCode', ['8FM0 01', '8FM0 2A-2K', '8FM0 2A', '8FM0 21', '8FM0 22']);
            break;

        case 'B':
            $query->whereIn('subjectCode', ['8FM0 01', '8FM0 2A-2K', '8FM0 2B', '8FM0 21', '8FM0 23']);
            break;

        case 'C':
            $query->whereIn('subjectCode', ['8FM0 01', '8FM0 2A-2K', '8FM0 2C', '8FM0 21', '8FM0 25']);
            break;

        case 'D':
            $query->whereIn('subjectCode', ['8FM0 01', '8FM0 2A-2K', '8FM0 2D', '8FM0 21', '8FM0 27']);
            break;

        case 'E':
            $query->whereIn('subjectCode', ['8FM0 01', '8FM0 2A-2K', '8FM0 2E', '8FM0 23', '8FM0 25']);
            break;

        case 'F':
            $query->whereIn('subjectCode', ['8FM0 01', '8FM0 2A-2K', '8FM0 2F', '8FM0 23', '8FM0 27']);
            break;

        case 'G':
            $query->whereIn('subjectCode', ['8FM0 01', '8FM0 2A-2K', '8FM0 2G', '8FM0 23', '8FM0 24']);
            break;

        case 'H':
            $query->whereIn('subjectCode', ['8FM0 01', '8FM0 2A-2K', '8FM0 2H', '8FM0 25', '8FM0 27']);
            break;

        case 'J':
            $query->whereIn('subjectCode', ['8FM0 01', '8FM0 2A-2K', '8FM0 2J', '8FM0 25', '8FM0 26']);
            break;

        case 'K':
            $query->whereIn('subjectCode', ['8FM0 01', '8FM0 2A-2K', '8FM0 2K', '8FM0 27', '8FM0 28']);
            break;
    }

    return $query;
}


        if (in_array($subjectCode, [
                '8RS0',
                '8RS0 01',
                '8RS0 02',
                '8RS0 03',
                '8RS0 4A-4F',
            ], true) && !empty($optCode)) {
                $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                switch ($cleanOptCode) {
                    case 'ZZ':
                        $query->whereIn('subjectCode', ['8RS0 01', '8RS0 02', '8RS0 03']);
                        break;

                    case 'ZY':
                    case 'ZW':
                    case 'ZV':
                    case 'ZU':
                    case 'ZT':
                    case 'ZS':
                        $query->whereIn('subjectCode', ['8RS0 01', '8RS0 02', '8RS0 4A-4F']);
                        break;

                    case 'ZR':
                    case 'ZQ':
                    case 'ZP':
                    case 'ZN':
                    case 'ZM':
                        $query->whereIn('subjectCode', ['8RS0 01', '8RS0 03', '8RS0 4A-4F']);
                        break;

                    case 'ZL':
                    case 'ZK':
                    case 'ZJ':
                    case 'ZH':
                    case 'ZG':
                        $query->whereIn('subjectCode', ['8RS0 02', '8RS0 03', '8RS0 4A-4F']);
                        break;
                }

                return $query;
            }

        // ── Pearson AS Level History (8HI0) ──────────────────────────────────
        // Option code format: "8HI0/A", "8HI0/B" etc. — route letter only, no digit.
        // Both papers (1A-1H and 2A-2H) are always included regardless of route.
        if (in_array($subjectCode, ['8HI0', '8HI0 1A-1H', '8HI0 2A-2H'], true)) {
            $query->whereIn('subjectCode', ['8HI0 1A-1H', '8HI0 2A-2H']);
            return $query;
        }

        switch ($subjectCode) {
            case '8BN0':
            case '8BN0 01':
            case '8BN0 02':
                $query->whereIn('subjectCode', ['8BN0 01', '8BN0 02']);
                break;

            case '8BI0':
            case '8BI0 01':
            case '8BI0 02':
                $query->whereIn('subjectCode', ['8BI0 01', '8BI0 02']);
                break;

            case '8BS0':
            case '8BS0 01':
            case '8BS0 02':
                $query->whereIn('subjectCode', ['8BS0 01', '8BS0 02']);
                break;

            
                case '8CH0':
                case '8CH0 01':
                case '8CH0 02':
                    $query->whereIn('subjectCode', ['8CH0 01', '8CH0 02']);
                    break;

                case '8EC0':
                case '8EC0 01':
                case '8EC0 02':
                    $query->whereIn('subjectCode', ['8EC0 01', '8EC0 02']);
                    break;

                case '8EN0':
                case '8EN0 01':
                case '8EN0 02':
                    $query->whereIn('subjectCode', ['8EN0 01', '8EN0 02']);
                    break;

                case '8EL0':
                case '8EL0 01':
                case '8EL0 02':
                    $query->whereIn('subjectCode', ['8EL0 01', '8EL0 02']);
                    break;

                case '8ET0':
                case '8ET0 01':
                case '8ET0 02':
                    $query->whereIn('subjectCode', ['8ET0 01', '8ET0 02']);
                    break;

                case '8MA0':
                case '8MA0 01':
                case '8MA0 02':
                // case '8MA0 22':
                    $query->whereIn('subjectCode', ['8MA0 01', '8MA0 02']);
                    break;

                case '8PH0':
                case '8PH0 01':
                case '8PH0 02':
                    $query->whereIn('subjectCode', ['8PH0 01', '8PH0 02']);
                    break;

                case '8PL0':
                case '8PL0 01':
                case '8PL0 02':
                    $query->whereIn('subjectCode', ['8PL0 01', '8PL0 02']);
                    break;

                case '8PS0':
                case '8PS0 01':
                case '8PS0 02':
                    $query->whereIn('subjectCode', ['8PS0 01', '8PS0 02']);
                    break;
                
                case '8GE0':
                case '8GE0 01':
                case '8GE0 02':
                    $query->whereIn('subjectCode', ['8GE0 01', '8GE0 02']);
                    break;

                case '8MT0':
                case '8MT0 03':
                case '8MT0 04':
                    $query->whereIn('subjectCode', ['8MT0 03', '8MT0 04']);
                    break;

            default:
                $query->where('subjectCode', $subjectCode);
                break;
        }

        return $query;
    }
}
