<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;

class PearsonGCSE
{
    /**
     * Apply subject-code-based paper filtering for Pearson GCSE / GCSE (9-1) subjects.
     *
     * @param  Builder     $query
     * @param  string      $subjectCode  Full subject code from the request (e.g. "1MA1F")
     * @param  string|null $optCode      Option code from the request
     * @return Builder
     */
    public static function apply(Builder $query, string $subjectCode, ?string $optCode = null): Builder
    {
        //  dd($subjectCode, $optCode);
     



            if (in_array($subjectCode, [
    '1RA0',
    '1RA0 1A-1C',
    '1RA0 2A-2G',
    '1RA0 3A-3C',
    '1RA0 4A-4B',
], true) && !empty($optCode)) {
    $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

    switch ($cleanOptCode) {
        case 'ZZ':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 3A-3C']);
            break;

        case 'ZY':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 4A-4B']);
            break;

        case 'ZW':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 3A-3C']);
            break;

        case 'ZV':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 4A-4B']);
            break;

        case 'ZU':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 3A-3C']);
            break;

        case 'ZT':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 4A-4B']);
            break;

        case 'ZS':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 3A-3C']);
            break;

        case 'ZR':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 4A-4B']);
            break;

        case 'ZQ':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 3A-3C']);
            break;

        case 'ZP':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 4A-4B']);
            break;

        case 'ZN':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 3A-3C']);
            break;

        case 'ZM':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 4A-4B']);
            break;

        case 'ZL':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 3A-3C']);
            break;

        case 'ZK':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 4A-4B']);
            break;

        case 'ZJ':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 3A-3C']);
            break;

        case 'ZH':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 4A-4B']);
            break;

        case 'ZG':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 3A-3C']);
            break;

        case 'ZF':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 4A-4B']);
            break;

        case 'ZE':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 3A-3C']);
            break;

        case 'ZD':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 4A-4B']);
            break;

        case 'ZC':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 3A-3C']);
            break;

        case 'ZB':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 4A-4B']);
            break;

        case 'ZA':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 3A-3C']);
            break;

        case 'YZ':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 4A-4B']);
            break;

        case 'YY':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 3A-3C']);
            break;

        case 'YW':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 4A-4B']);
            break;

        case 'YV':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 3A-3C']);
            break;

        case 'YU':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 4A-4B']);
            break;

        case 'YT':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 3A-3C']);
            break;

        case 'YS':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 4A-4B']);
            break;

        case 'YR':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 3A-3C']);
            break;

        case 'YQ':
            $query->whereIn('subjectCode', ['1RA0 1A-1C', '1RA0 2A-2G', '1RA0 4A-4B']);
            break;
    }

    return $query;
}
                   




if (in_array($subjectCode, [
    '1RB0',
    '1RB0 1A-1G',
    '1RB0 2A-2G',
    '1RB0 3A-3G',
], true) && !empty($optCode)) {
    $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

    switch ($cleanOptCode) {
        case 'ZZ':
        case 'ZY':
        case 'ZW':
        case 'ZV':
        case 'ZU':
        case 'ZN':
        case 'ZM':
        case 'ZL':
        case 'ZK':
        case 'ZJ':
        case 'ZC':
        case 'ZB':
        case 'ZA':
        case 'YZ':
        case 'YY':
        case 'YW':
        case 'YP':
        case 'YN':
        case 'YM':
        case 'YL':
        case 'YK':
        case 'YJ':
        case 'YB':
        case 'YA':
        case 'WZ':
        case 'WY':
        case 'WW':
        case 'WV':
        case 'WN':
        case 'WM':
        case 'WL':
        case 'WK':
        case 'WJ':
        case 'WH':
        case 'WA':
        case 'VZ':
        case 'VY':
        case 'VW':
        case 'VV':
        case 'VU':
            $query->whereIn('subjectCode', ['1RB0 1A-1G', '1RB0 2A-2G']);
            break;

        case 'ZT':
        case 'ZS':
        case 'ZR':
        case 'ZQ':
        case 'ZP':
        case 'ZH':
        case 'ZG':
        case 'ZF':
        case 'ZE':
        case 'ZD':
        case 'YV':
        case 'YU':
        case 'YT':
        case 'YS':
        case 'YR':
        case 'YQ':
        case 'YH':
        case 'YG':
        case 'YF':
        case 'YE':
        case 'YD':
        case 'YC':
        case 'WU':
        case 'WT':
        case 'WS':
        case 'WR':
        case 'WQ':
        case 'WP':
        case 'WG':
        case 'WF':
        case 'WE':
        case 'WD':
        case 'WC':
        case 'WB':
        case 'VT':
        case 'VS':
        case 'VR':
        case 'VQ':
        case 'VP':
        case 'VN':
            $query->whereIn('subjectCode', ['1RB0 1A-1G', '1RB0 3A-3G']);
            break;

        case 'VM':
        case 'VL':
        case 'VK':
        case 'VJ':
        case 'VH':
        case 'VG':
        case 'VF':
        case 'VE':
        case 'VD':
        case 'VC':
        case 'VB':
        case 'VA':
        case 'TZ':
        case 'TY':
        case 'TW':
        case 'TV':
        case 'TU':
        case 'TT':
        case 'TS':
        case 'TR':
        case 'TQ':
        case 'TP':
        case 'TN':
        case 'TM':
        case 'TL':
        case 'TK':
        case 'TJ':
        case 'TH':
        case 'TG':
        case 'TF':
        case 'TE':
        case 'TD':
        case 'TC':
        case 'TB':
        case 'TA':
        case 'SZ':
        case 'SY':
        case 'SW':
        case 'SV':
        case 'SU':
            $query->whereIn('subjectCode', ['1RB0 2A-2G', '1RB0 3A-3G']);
            break;
    }

    return $query;
}



            if (in_array($subjectCode, [
                    '1SP1',
                    '1SP1 2F', '1SP1 2H',
                    '1SP1 3F', '1SP1 3H',
                    '1SP1 4F', '1SP1 4H',
                ], true) && !empty($optCode)) {
                    $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                    switch ($cleanOptCode) {
                        case 'F':
                            $query->whereIn('subjectCode', ['1SP1 2F', '1SP1 3F', '1SP1 4F']);
                            break;

                        case 'H':
                            $query->whereIn('subjectCode', ['1SP1 2H', '1SP1 3H', '1SP1 4H']);
                            break;
                    }

                    return $query;
                }

                // Statistics (1ST0)
                if (in_array($subjectCode, [
                    '1ST0',
                    '1ST0 1F', '1ST0 1H',
                    '1ST0 2F', '1ST0 2H',
                ], true) && !empty($optCode)) {
                    $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                    switch ($cleanOptCode) {
                        case 'F':
                            $query->whereIn('subjectCode', ['1ST0 1F', '1ST0 2F']);
                            break;

                        case 'H':
                            $query->whereIn('subjectCode', ['1ST0 1H', '1ST0 2H']);
                            break;
                    }

                    return $query;
                }

                // Turkish (1TU0)
                if (in_array($subjectCode, [
                    '1TU0',
                    '1TU0 1F', '1TU0 1H',
                    '1TU0 3F', '1TU0 3H',
                    '1TU0 4F', '1TU0 4H',
                ], true) && !empty($optCode)) {
                    $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                    switch ($cleanOptCode) {
                        case 'F':
                            $query->whereIn('subjectCode', ['1TU0 1F', '1TU0 3F', '1TU0 4F']);
                            break;

                        case 'H':
                            $query->whereIn('subjectCode', ['1TU0 1H', '1TU0 3H', '1TU0 4H']);
                            break;
                    }

                    return $query;
                }

                // Urdu (1UR0)
                if (in_array($subjectCode, [
                    '1UR0',
                    '1UR0 1F', '1UR0 1H',
                    '1UR0 3F', '1UR0 3H',
                    '1UR0 4F', '1UR0 4H',
                ], true) && !empty($optCode)) {
                    $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                    switch ($cleanOptCode) {
                        case 'F':
                            $query->whereIn('subjectCode', ['1UR0 1F', '1UR0 3F', '1UR0 4F']);
                            break;

                        case 'H':
                            $query->whereIn('subjectCode', ['1UR0 1H', '1UR0 3H', '1UR0 4H']);
                            break;
                    }

                    return $query;
                }
            
            if (in_array($subjectCode, [
                    '1RU0',
                    '1RU0 1F', '1RU0 1H',
                    '1RU0 3F', '1RU0 3H',
                    '1RU0 4F', '1RU0 4H',
                ], true) && !empty($optCode)) {
                    $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));
// dd($cleanOptCode);
                    switch ($cleanOptCode) {
                        case 'F':
                            $query->whereIn('subjectCode', ['1RU0 1F', '1RU0 3F', '1RU0 4F']);
                            break;

                        case 'H':
                            $query->whereIn('subjectCode', ['1RU0 1H', '1RU0 3H', '1RU0 4H']);
                            break;
                    }

                    return $query;
                }

        
        
            if (in_array($subjectCode, [
                '1PG0',
                '1PG0 1F', '1PG0 1H',
                '1PG0 3F', '1PG0 3H',
                '1PG0 4F', '1PG0 4H',
            ], true) && !empty($optCode)) {
                $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                switch ($cleanOptCode) {
                    case 'F':
                        $query->whereIn('subjectCode', ['1PG0 1F', '1PG0 3F', '1PG0 4F']);
                        break;

                    case 'H':
                        $query->whereIn('subjectCode', ['1PG0 1H', '1PG0 3H', '1PG0 4H']);
                        break;
                }

                return $query;
            }

        if (in_array($subjectCode, [
                '1PH0',
                '1PH0 1F', '1PH0 1H',
                '1PH0 2F', '1PH0 2H',
            ], true)) {
                // Determine tier from optCode if present, otherwise fall back to subjectCode suffix (F or H)
                if (!empty($optCode)) {
                    $tier1PH0 = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));
                } elseif (str_ends_with($subjectCode, 'F')) {
                    $tier1PH0 = 'F';
                } elseif (str_ends_with($subjectCode, 'H')) {
                    $tier1PH0 = 'H';
                } else {
                    $tier1PH0 = '';
                }

                switch ($tier1PH0) {
                    case 'F':
                        $query->whereIn('subjectCode', ['1PH0 1F', '1PH0 2F']);
                        break;

                    case 'H':
                        $query->whereIn('subjectCode', ['1PH0 1H', '1PH0 2H']);
                        break;
                }

                return $query;
            }

        if (in_array($subjectCode, [
                '1PN0',
                '1PN0 1F', '1PN0 1H',
                '1PN0 3F', '1PN0 3H',
                '1PN0 4F', '1PN0 4H',
            ], true) && !empty($optCode)) {
                $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                switch ($cleanOptCode) {
                    case 'F':
                        $query->whereIn('subjectCode', ['1PN0 1F', '1PN0 3F', '1PN0 4F']);
                        break;

                    case 'H':
                        $query->whereIn('subjectCode', ['1PN0 1H', '1PN0 3H', '1PN0 4H']);
                        break;
                }

                return $query;
            }
            
        if (in_array($subjectCode, [
            '1MA1F',
            '1MA1H',
                '1MA1',
                '1MA1 1F', '1MA1 1H',
                '1MA1 2F', '1MA1 2H',
                '1MA1 3F', '1MA1 3H',
            ], true) && empty($optCode)) {
                $cleanOptCode = strtoupper(trim(str_contains($subjectCode, '/') ? substr($subjectCode, strrpos($subjectCode, '/') + 1) : $subjectCode));
                switch ($cleanOptCode) {
                    case 'F':
                        $query->whereIn('subjectCode', ['1MA1 1F', '1MA1 2F', '1MA1 3F']);
                        break;

                    case 'H':
                        $query->whereIn('subjectCode', ['1MA1 1H', '1MA1 2H', '1MA1 3H']);
                        break;
                     case '1MA1F':
                        $query->whereIn('subjectCode', ['1MA1 1F', '1MA1 2F', '1MA1 3F']);
                        break;

                    case '1MA1H':
                        $query->whereIn('subjectCode', ['1MA1 1H', '1MA1 2H', '1MA1 3H']);
                        break;
                }

                return $query;
            }

        if (in_array($subjectCode, [
                '1MA1',
                '1MA1 1F', '1MA1 1H',
                '1MA1 2F', '1MA1 2H',
                '1MA1 3F', '1MA1 3H',
            ], true) && !empty($optCode)) {
                $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                switch ($cleanOptCode) {
                    case 'F':
                        $query->whereIn('subjectCode', ['1MA1 1F', '1MA1 2F', '1MA1 3F']);
                        break;

                    case 'H':
                        $query->whereIn('subjectCode', ['1MA1 1H', '1MA1 2H', '1MA1 3H']);
                        break;
                }

                return $query;
            }



        if (in_array($subjectCode, [
                '1JA0',
                '1JA0 1F', '1JA0 1H',
                '1JA0 2H',
                '1JA0 2F',
                '1JA0 3F', '1JA0 3H',
                '1JA0 4F', '1JA0 4H',
            ], true) && !empty($optCode)) {
                $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                switch ($cleanOptCode) {
                    case 'F':
                        $query->whereIn('subjectCode', ['1JA0 1F', '1JA0 2F', '1JA0 3F', '1JA0 4F']);
                        break;

                    case 'H':
                        $query->whereIn('subjectCode', ['1JA0 1H', '1JA0 2H', '1JA0 3H', '1JA0 4H']);
                        break;

                }

                return $query;
            }


        if (in_array($subjectCode, [
                '1IN0',
                '1IN0 1F', '1IN0 1H',
                '1IN0 2F',
                '1IN0 2H',
                '1IN0 3F', '1IN0 3H',
                '1IN0 4F', '1IN0 4H',
            ], true) && !empty($optCode)) {
                $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                switch ($cleanOptCode) {
                    case 'F':
                        $query->whereIn('subjectCode', ['1IN0 1F', '1IN0 2F', '1IN0 3F', '1IN0 4F']);
                        break;

                    case 'H':
                        $query->whereIn('subjectCode', ['1IN0 1H', '1IN0 2H', '1IN0 3H', '1IN0 4H']);
                        break;
                }

                return $query;
            }

        if (in_array($subjectCode, [
                    '1GU0',
                    '1GU0 1F', '1GU0 1H',
                    '1GU0 3F', '1GU0 3H',
                    '1GU0 4F', '1GU0 4H',
                ], true) && !empty($optCode)) {
                    $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                    switch ($cleanOptCode) {
                        case 'F':
                            $query->whereIn('subjectCode', ['1GU0 1F', '1GU0 3F', '1GU0 4F']);
                            break;

                        case 'H':
                            $query->whereIn('subjectCode', ['1GU0 1H', '1GU0 3H', '1GU0 4H']);
                            break;
                    }

                    return $query;
                }
                if (in_array($subjectCode, [
                '1GK0',
                '1GK0 1F', '1GK0 1H',
                '1GK0 3F', '1GK0 3H',
                '1GK0 4F', '1GK0 4H',
            ], true) && !empty($optCode)) {
                $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                switch ($cleanOptCode) {
                    case 'F':
                        $query->whereIn('subjectCode', ['1GK0 1F', '1GK0 3F', '1GK0 4F']);
                        break;

                    case 'H':
                        $query->whereIn('subjectCode', ['1GK0 1H', '1GK0 3H', '1GK0 4H']);
                        break;
                }

                return $query;
            }

        if (in_array($subjectCode, [
                '1GN1',
                '1GN1 2F', '1GN1 2H',
                '1GN1 3F', '1GN1 3H',
                '1GN1 4F', '1GN1 4H',
            ], true) && !empty($optCode)) {
                $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                switch ($cleanOptCode) {
                    case 'F':
                        $query->whereIn('subjectCode', ['1GN1 2F', '1GN1 3F', '1GN1 4F']);
                        break;

                    case 'H':
                        $query->whereIn('subjectCode', ['1GN1 2H', '1GN1 3H', '1GN1 4H']);
                        break;
                }

                return $query;
            }

        if (in_array($subjectCode, [
                '1FR1',
                '1FR1 01',
                '1FR1 2F', '1FR1 2H',
                '1FR1 3F', '1FR1 3H',
                '1FR1 4F', '1FR1 4H',
            ], true) && !empty($optCode)) {
                $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                switch ($cleanOptCode) {
                    case 'F':
                        $query->whereIn('subjectCode', ['1FR1 01', '1FR1 2F', '1FR1 3F', '1FR1 4F']);
                        break;

                    case 'H':
                        $query->whereIn('subjectCode', ['1FR1 01', '1FR1 2H', '1FR1 3H', '1FR1 4H']);
                        break;
                }

                return $query;
            }


         if (in_array($subjectCode, [
            '1SC0',
            '1SC0 1BF', '1SC0 1BH',
            '1SC0 1CF', '1SC0 1CH',
            '1SC0 1PF', '1SC0 1PH',
            '1SC0 2BF', '1SC0 2BH',
            '1SC0 2CF', '1SC0 2CH',
            '1SC0 2PF', '1SC0 2PH',
        ], true) && empty($optCode)) {
            $cleanOptCode = strtoupper(trim(str_contains($subjectCode, '/') ? substr($subjectCode, strrpos($subjectCode, '/') + 1) : $subjectCode));

            switch ($cleanOptCode) {
                case 'F':
                    $query->whereIn('subjectCode', [
                        '1SC0 1BF', '1SC0 1CF', '1SC0 1PF',
                        '1SC0 2BF', '1SC0 2CF', '1SC0 2PF',
                    ]);
                    break;

                case 'H':
                    $query->whereIn('subjectCode', [
                        '1SC0 1BH', '1SC0 1CH', '1SC0 1PH',
                        '1SC0 2BH', '1SC0 2CH', '1SC0 2PH',
                    ]);
                    break;
            }

            return $query;
        }

        if (in_array($subjectCode, [
            '1SC0',
            '1SC0 1BF', '1SC0 1BH',
            '1SC0 1CF', '1SC0 1CH',
            '1SC0 1PF', '1SC0 1PH',
            '1SC0 2BF', '1SC0 2BH',
            '1SC0 2CF', '1SC0 2CH',
            '1SC0 2PF', '1SC0 2PH',
        ], true) && !empty($optCode)) {
            $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

            switch ($cleanOptCode) {
                case 'F':
                    $query->whereIn('subjectCode', [
                        '1SC0 1BF', '1SC0 1CF', '1SC0 1PF',
                        '1SC0 2BF', '1SC0 2CF', '1SC0 2PF',
                    ]);
                    break;

                case 'H':
                    $query->whereIn('subjectCode', [
                        '1SC0 1BH', '1SC0 1CH', '1SC0 1PH',
                        '1SC0 2BH', '1SC0 2CH', '1SC0 2PH',
                    ]);
                    break;
            }

            return $query;
        }

        if (in_array($subjectCode, [
    '1CN0',
    '1CN0 1F', '1CN0 1H',
    '1CN0 3F', '1CN0 3H',
    '1CN0 4F', '1CN0 4H',
], true) && !empty($optCode)) {

    $cleanOptCode = strtoupper(trim(
        str_contains($optCode, '/')
            ? substr($optCode, strrpos($optCode, '/') + 1)
            : $optCode
    ));

    switch ($cleanOptCode) {
        // Foundation Cantonese
        case 'FC':
            $query->whereIn('subjectCode', ['1CN0 1F', '1CN0 3F', '1CN0 4F']);
            break;

        // Foundation Mandarin
        case 'FM':
            $query->whereIn('subjectCode', ['1CN0 1F', '1CN0 3F', '1CN0 4F']);
            break;

        // Foundation Mandarin (transferred speaking from previous series)
        case 'FV':
            $query->whereIn('subjectCode', ['1CN0 1F', '1CN0 3F', '1CN0 4F']);
            break;

        // Higher Cantonese
        case 'HC':
            $query->whereIn('subjectCode', ['1CN0 1H', '1CN0 3H', '1CN0 4H']);
            break;

        // Higher Mandarin
        case 'HM':
            $query->whereIn('subjectCode', ['1CN0 1H', '1CN0 3H', '1CN0 4H']);
            break;

        // Higher Mandarin (transferred speaking from previous series)
        case 'HV':
            $query->whereIn('subjectCode', ['1CN0 1H', '1CN0 3H', '1CN0 4H']);
            break;
    }

    return $query;
}


        if (in_array($subjectCode, [
                '1CH0',
                '1CH0 1F', '1CH0 1H',
                '1CH0 2F', '1CH0 2H',
            ], true) && !empty($optCode)) {
                $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                switch ($cleanOptCode) {
                    case 'F':
                        $query->whereIn('subjectCode', ['1CH0 1F', '1CH0 2F']);
                        break;

                    case 'H':
                        $query->whereIn('subjectCode', ['1CH0 1H', '1CH0 2H']);
                        break;
                }

                return $query;
            }

        if (in_array($subjectCode, [
                    '1BI0',
                    '1BI0 1F', '1BI0 1H',
                    '1BI0 2F', '1BI0 2H',
                ], true) && !empty($optCode)) {
                    $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                    switch ($cleanOptCode) {
                        case 'F':
                            $query->whereIn('subjectCode', ['1BI0 1F', '1BI0 2F']);
                            break;

                        case 'H':
                            $query->whereIn('subjectCode', ['1BI0 1H', '1BI0 2H']);
                            break;
                    }

                    return $query;
                }

        if (in_array($subjectCode, [
                    '1AA0',
                    '1AA0 1F', '1AA0 1H',
                    '1AA0 3F', '1AA0 3H',
                    '1AA0 4F', '1AA0 4H',
                ], true) && !empty($optCode)) {
                    $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                    switch ($cleanOptCode) {
                        case 'F':
                            $query->whereIn('subjectCode', ['1AA0 1F', '1AA0 3F', '1AA0 4F']);
                            break;

                        case 'H':
                            $query->whereIn('subjectCode', ['1AA0 1H', '1AA0 3H', '1AA0 4H']);
                            break;
                    }

                    return $query;
                }

        switch ($subjectCode) {
            case '1AS0':
            case '1AS0 01':
            case '1AS0 02':
                $query->whereIn('subjectCode', ['1AS0 01', '1AS0 02']);
                break;

            case '1BH0':
            case '1BH0 01':
            case '1BH0 02':
                $query->whereIn('subjectCode', ['1BH0 01', '1BH0 02']);
                break;

            case '1BS0':
            case '1BS0 01':
            case '1BS0 02':
                $query->whereIn('subjectCode', ['1BS0 01', '1BS0 02']);
                break;

            case '1CS0':
            case '1CS0 01':
            case '1CS0 02':
                $query->whereIn('subjectCode', ['1CS0 01', '1CS0 02']);
                break;

            case '1CP2':
            case '1CP2 01':
            case '1CP2 02':
                $query->whereIn('subjectCode', ['1CP2 01', '1CP2 02']);
                break;

            case '1DT0':
            case '1DT0 1A':
            case '1DT0 1B':
            case '1DT0 1C':
            case '1DT0 1D':
            case '1DT0 1E':
            case '1DT0 1F':
                $query->whereIn('subjectCode', ['1DT0 1A', '1DT0 1B', '1DT0 1C', '1DT0 1D', '1DT0 1E', '1DT0 1F']);
                break;

            case '1DR0':
            case '1DR0 03':
                $query->whereIn('subjectCode', ['1DR0 03']);
                break;

            case '1EN0':
            case '1EN0 01':
            case '1EN0 02':
            case '1EN0 0E':
                $query->whereIn('subjectCode', ['1EN0 01', '1EN0 02', '1EN0 0E']);
                break;

            case '1EN2':
            case '1EN2 01':
            case '1EN2 02':
            case '1EN2 0E':
                $query->whereIn('subjectCode', ['1EN2 01', '1EN2 02', '1EN2 0E']);
                break;

            case '1ET0':
            case '1ET0 01':
            case '1ET0 02':
                $query->whereIn('subjectCode', ['1ET0 01', '1ET0 02']);
                break;


            case '1GA0':
            case '1GA0 01':
            case '1GA0 02':
            case '1GA0 03':
                $query->whereIn('subjectCode', ['1GA0 01', '1GA0 02', '1GA0 03']);
                break;

            case '1GB0':
            case '1GB0 01':
            case '1GB0 02':
            case '1GB0 03':
                $query->whereIn('subjectCode', ['1GB0 01', '1GB0 02', '1GB0 03']);
                break;

            case '1HI0':
            case '1HI0 10-13':
            case '1HI0 2A-2W':
            case '1HI0 30-33':
                $query->whereIn('subjectCode', ['1HI0 10-13', '1HI0 2A-2W', '1HI0 30-33']);
                break;

            case '1MU0':
            case '1MU0 03':
                $query->whereIn('subjectCode', ['1MU0 03']);
                break;

            case '1PE0':
            case '1PE0 01':
            case '1PE0 02':
                $query->whereIn('subjectCode', ['1PE0 01', '1PE0 02']);
                break;


            case '1PS0':
            case '1PS0 01':
            case '1PS0 02':
                $query->whereIn('subjectCode', ['1PS0 01', '1PS0 02']);
                break;

           
            default:
                $query->where('subjectCode', $subjectCode);
                break;
        }

        return $query;
    }
}
