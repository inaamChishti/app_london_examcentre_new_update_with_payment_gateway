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
        // dd($subjectCode, $optCode);
        if (in_array($subjectCode, [
                '1RB0',
                '1RB0 1A-1G',
                '1RB0 2A-2G',
                '1RB0 3A-3G',
                '1RB0 1A', '1RB0 1B', '1RB0 1C', '1RB0 1D', '1RB0 1E', '1RB0 1F', '1RB0 1G',
                '1RB0 2A', '1RB0 2B', '1RB0 2C', '1RB0 2D', '1RB0 2E', '1RB0 2F', '1RB0 2G',
                '1RB0 3A', '1RB0 3B', '1RB0 3C', '1RB0 3D', '1RB0 3E', '1RB0 3F', '1RB0 3G',
            ], true) && !empty($optCode)) {
                $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                switch ($cleanOptCode) {
                    case 'ZZ':
                        $query->whereIn('subjectCode', ['1RB0 1A', '1RB0 2C']);
                        break;

                    case 'ZY':
                        $query->whereIn('subjectCode', ['1RB0 1A', '1RB0 2D']);
                        break;

                    case 'ZW':
                        $query->whereIn('subjectCode', ['1RB0 1A', '1RB0 2E']);
                        break;

                    case 'ZV':
                        $query->whereIn('subjectCode', ['1RB0 1A', '1RB0 2F']);
                        break;

                    case 'ZU':
                        $query->whereIn('subjectCode', ['1RB0 1A', '1RB0 2G']);
                        break;

                    case 'ZT':
                        $query->whereIn('subjectCode', ['1RB0 1A', '1RB0 3C']);
                        break;

                    case 'ZS':
                        $query->whereIn('subjectCode', ['1RB0 1A', '1RB0 3D']);
                        break;

                    case 'ZR':
                        $query->whereIn('subjectCode', ['1RB0 1A', '1RB0 3E']);
                        break;

                    case 'ZQ':
                        $query->whereIn('subjectCode', ['1RB0 1A', '1RB0 3F']);
                        break;

                    case 'ZP':
                        $query->whereIn('subjectCode', ['1RB0 1A', '1RB0 3G']);
                        break;

                    case 'ZN':
                        $query->whereIn('subjectCode', ['1RB0 1B', '1RB0 2C']);
                        break;

                    case 'ZM':
                        $query->whereIn('subjectCode', ['1RB0 1B', '1RB0 2D']);
                        break;

                    case 'ZL':
                        $query->whereIn('subjectCode', ['1RB0 1B', '1RB0 2E']);
                        break;

                    case 'ZK':
                        $query->whereIn('subjectCode', ['1RB0 1B', '1RB0 2F']);
                        break;

                    case 'ZJ':
                        $query->whereIn('subjectCode', ['1RB0 1B', '1RB0 2G']);
                        break;

                    case 'ZH':
                        $query->whereIn('subjectCode', ['1RB0 1B', '1RB0 3C']);
                        break;

                    case 'ZG':
                        $query->whereIn('subjectCode', ['1RB0 1B', '1RB0 3D']);
                        break;

                    case 'ZF':
                        $query->whereIn('subjectCode', ['1RB0 1B', '1RB0 3E']);
                        break;

                    case 'ZE':
                        $query->whereIn('subjectCode', ['1RB0 1B', '1RB0 3F']);
                        break;

                    case 'ZD':
                        $query->whereIn('subjectCode', ['1RB0 1B', '1RB0 3G']);
                        break;

                    case 'ZC':
                        $query->whereIn('subjectCode', ['1RB0 1C', '1RB0 2A']);
                        break;

                    case 'ZB':
                        $query->whereIn('subjectCode', ['1RB0 1C', '1RB0 2B']);
                        break;

                    case 'ZA':
                        $query->whereIn('subjectCode', ['1RB0 1C', '1RB0 2D']);
                        break;

                    case 'YZ':
                        $query->whereIn('subjectCode', ['1RB0 1C', '1RB0 2E']);
                        break;

                    case 'YY':
                        $query->whereIn('subjectCode', ['1RB0 1C', '1RB0 2F']);
                        break;

                    case 'YW':
                        $query->whereIn('subjectCode', ['1RB0 1C', '1RB0 2G']);
                        break;

                    case 'YV':
                        $query->whereIn('subjectCode', ['1RB0 1C', '1RB0 3A']);
                        break;

                    case 'YU':
                        $query->whereIn('subjectCode', ['1RB0 1C', '1RB0 3B']);
                        break;

                    case 'YT':
                        $query->whereIn('subjectCode', ['1RB0 1C', '1RB0 3D']);
                        break;

                    case 'YS':
                        $query->whereIn('subjectCode', ['1RB0 1C', '1RB0 3E']);
                        break;

                    case 'YR':
                        $query->whereIn('subjectCode', ['1RB0 1C', '1RB0 3F']);
                        break;

                    case 'YQ':
                        $query->whereIn('subjectCode', ['1RB0 1C', '1RB0 3G']);
                        break;

                    case 'YP':
                        $query->whereIn('subjectCode', ['1RB0 1D', '1RB0 2A']);
                        break;

                    case 'YN':
                        $query->whereIn('subjectCode', ['1RB0 1D', '1RB0 2B']);
                        break;

                    case 'YM':
                        $query->whereIn('subjectCode', ['1RB0 1D', '1RB0 2C']);
                        break;

                    case 'YL':
                        $query->whereIn('subjectCode', ['1RB0 1D', '1RB0 2E']);
                        break;

                    case 'YK':
                        $query->whereIn('subjectCode', ['1RB0 1D', '1RB0 2F']);
                        break;

                    case 'YJ':
                        $query->whereIn('subjectCode', ['1RB0 1D', '1RB0 2G']);
                        break;

                    case 'YH':
                        $query->whereIn('subjectCode', ['1RB0 1D', '1RB0 3A']);
                        break;

                    case 'YG':
                        $query->whereIn('subjectCode', ['1RB0 1D', '1RB0 3B']);
                        break;

                    case 'YF':
                        $query->whereIn('subjectCode', ['1RB0 1D', '1RB0 3C']);
                        break;

                    case 'YE':
                        $query->whereIn('subjectCode', ['1RB0 1D', '1RB0 3E']);
                        break;

                    case 'YD':
                        $query->whereIn('subjectCode', ['1RB0 1D', '1RB0 3F']);
                        break;

                    case 'YC':
                        $query->whereIn('subjectCode', ['1RB0 1D', '1RB0 3G']);
                        break;

                    case 'YB':
                        $query->whereIn('subjectCode', ['1RB0 1E', '1RB0 2A']);
                        break;

                    case 'YA':
                        $query->whereIn('subjectCode', ['1RB0 1E', '1RB0 2B']);
                        break;

                    case 'WZ':
                        $query->whereIn('subjectCode', ['1RB0 1E', '1RB0 2C']);
                        break;

                    case 'WY':
                        $query->whereIn('subjectCode', ['1RB0 1E', '1RB0 2D']);
                        break;

                    case 'WW':
                        $query->whereIn('subjectCode', ['1RB0 1E', '1RB0 2F']);
                        break;

                    case 'WV':
                        $query->whereIn('subjectCode', ['1RB0 1E', '1RB0 2G']);
                        break;

                    case 'WU':
                        $query->whereIn('subjectCode', ['1RB0 1E', '1RB0 3A']);
                        break;

                    case 'WT':
                        $query->whereIn('subjectCode', ['1RB0 1E', '1RB0 3B']);
                        break;

                    case 'WS':
                        $query->whereIn('subjectCode', ['1RB0 1E', '1RB0 3C']);
                        break;

                    case 'WR':
                        $query->whereIn('subjectCode', ['1RB0 1E', '1RB0 3D']);
                        break;

                    case 'WQ':
                        $query->whereIn('subjectCode', ['1RB0 1E', '1RB0 3F']);
                        break;

                    case 'WP':
                        $query->whereIn('subjectCode', ['1RB0 1E', '1RB0 3G']);
                        break;

                    case 'WN':
                        $query->whereIn('subjectCode', ['1RB0 1F', '1RB0 2A']);
                        break;

                    case 'WM':
                        $query->whereIn('subjectCode', ['1RB0 1F', '1RB0 2B']);
                        break;

                    case 'WL':
                        $query->whereIn('subjectCode', ['1RB0 1F', '1RB0 2C']);
                        break;

                    case 'WK':
                        $query->whereIn('subjectCode', ['1RB0 1F', '1RB0 2D']);
                        break;

                    case 'WJ':
                        $query->whereIn('subjectCode', ['1RB0 1F', '1RB0 2E']);
                        break;

                    case 'WH':
                        $query->whereIn('subjectCode', ['1RB0 1F', '1RB0 2G']);
                        break;

                    case 'WG':
                        $query->whereIn('subjectCode', ['1RB0 1F', '1RB0 3A']);
                        break;

                    case 'WF':
                        $query->whereIn('subjectCode', ['1RB0 1F', '1RB0 3B']);
                        break;

                    case 'WE':
                        $query->whereIn('subjectCode', ['1RB0 1F', '1RB0 3C']);
                        break;

                    case 'WD':
                        $query->whereIn('subjectCode', ['1RB0 1F', '1RB0 3D']);
                        break;

                    case 'WC':
                        $query->whereIn('subjectCode', ['1RB0 1F', '1RB0 3E']);
                        break;

                    case 'WB':
                        $query->whereIn('subjectCode', ['1RB0 1F', '1RB0 3G']);
                        break;

                    case 'WA':
                        $query->whereIn('subjectCode', ['1RB0 1G', '1RB0 2A']);
                        break;

                    case 'VZ':
                        $query->whereIn('subjectCode', ['1RB0 1G', '1RB0 2B']);
                        break;

                    case 'VY':
                        $query->whereIn('subjectCode', ['1RB0 1G', '1RB0 2C']);
                        break;

                    case 'VW':
                        $query->whereIn('subjectCode', ['1RB0 1G', '1RB0 2D']);
                        break;

                    case 'VV':
                        $query->whereIn('subjectCode', ['1RB0 1G', '1RB0 2E']);
                        break;

                    case 'VU':
                        $query->whereIn('subjectCode', ['1RB0 1G', '1RB0 2F']);
                        break;

                    case 'VT':
                        $query->whereIn('subjectCode', ['1RB0 1G', '1RB0 3A']);
                        break;

                    case 'VS':
                        $query->whereIn('subjectCode', ['1RB0 1G', '1RB0 3B']);
                        break;

                    case 'VR':
                        $query->whereIn('subjectCode', ['1RB0 1G', '1RB0 3C']);
                        break;

                    case 'VQ':
                        $query->whereIn('subjectCode', ['1RB0 1G', '1RB0 3D']);
                        break;

                    case 'VP':
                        $query->whereIn('subjectCode', ['1RB0 1G', '1RB0 3E']);
                        break;

                    case 'VN':
                        $query->whereIn('subjectCode', ['1RB0 1G', '1RB0 3F']);
                        break;

                    case 'VM':
                        $query->whereIn('subjectCode', ['1RB0 2A', '1RB0 3C']);
                        break;

                    case 'VL':
                        $query->whereIn('subjectCode', ['1RB0 2A', '1RB0 3D']);
                        break;

                    case 'VK':
                        $query->whereIn('subjectCode', ['1RB0 2A', '1RB0 3E']);
                        break;

                    case 'VJ':
                        $query->whereIn('subjectCode', ['1RB0 2A', '1RB0 3F']);
                        break;

                    case 'VH':
                        $query->whereIn('subjectCode', ['1RB0 2A', '1RB0 3G']);
                        break;

                    case 'VG':
                        $query->whereIn('subjectCode', ['1RB0 2B', '1RB0 3C']);
                        break;

                    case 'VF':
                        $query->whereIn('subjectCode', ['1RB0 2B', '1RB0 3D']);
                        break;

                    case 'VE':
                        $query->whereIn('subjectCode', ['1RB0 2B', '1RB0 3E']);
                        break;

                    case 'VD':
                        $query->whereIn('subjectCode', ['1RB0 2B', '1RB0 3F']);
                        break;

                    case 'VC':
                        $query->whereIn('subjectCode', ['1RB0 2B', '1RB0 3G']);
                        break;

                    case 'VB':
                        $query->whereIn('subjectCode', ['1RB0 2C', '1RB0 3A']);
                        break;

                    case 'VA':
                        $query->whereIn('subjectCode', ['1RB0 2C', '1RB0 3B']);
                        break;

                    case 'TZ':
                        $query->whereIn('subjectCode', ['1RB0 2C', '1RB0 3D']);
                        break;

                    case 'TY':
                        $query->whereIn('subjectCode', ['1RB0 2C', '1RB0 3E']);
                        break;

                    case 'TW':
                        $query->whereIn('subjectCode', ['1RB0 2C', '1RB0 3F']);
                        break;

                    case 'TV':
                        $query->whereIn('subjectCode', ['1RB0 2C', '1RB0 3G']);
                        break;

                    case 'TU':
                        $query->whereIn('subjectCode', ['1RB0 2D', '1RB0 3A']);
                        break;

                    case 'TT':
                        $query->whereIn('subjectCode', ['1RB0 2D', '1RB0 3B']);
                        break;

                    case 'TS':
                        $query->whereIn('subjectCode', ['1RB0 2D', '1RB0 3C']);
                        break;

                    case 'TR':
                        $query->whereIn('subjectCode', ['1RB0 2D', '1RB0 3E']);
                        break;

                    case 'TQ':
                        $query->whereIn('subjectCode', ['1RB0 2D', '1RB0 3F']);
                        break;

                    case 'TP':
                        $query->whereIn('subjectCode', ['1RB0 2D', '1RB0 3G']);
                        break;

                    case 'TN':
                        $query->whereIn('subjectCode', ['1RB0 2E', '1RB0 3A']);
                        break;

                    case 'TM':
                        $query->whereIn('subjectCode', ['1RB0 2E', '1RB0 3B']);
                        break;

                    case 'TL':
                        $query->whereIn('subjectCode', ['1RB0 2E', '1RB0 3C']);
                        break;

                    case 'TK':
                        $query->whereIn('subjectCode', ['1RB0 2E', '1RB0 3D']);
                        break;

                    case 'TJ':
                        $query->whereIn('subjectCode', ['1RB0 2E', '1RB0 3F']);
                        break;

                    case 'TH':
                        $query->whereIn('subjectCode', ['1RB0 2E', '1RB0 3G']);
                        break;

                    case 'TG':
                        $query->whereIn('subjectCode', ['1RB0 2F', '1RB0 3A']);
                        break;

                    case 'TF':
                        $query->whereIn('subjectCode', ['1RB0 2F', '1RB0 3B']);
                        break;

                    case 'TE':
                        $query->whereIn('subjectCode', ['1RB0 2F', '1RB0 3C']);
                        break;

                    case 'TD':
                        $query->whereIn('subjectCode', ['1RB0 2F', '1RB0 3D']);
                        break;

                    case 'TC':
                        $query->whereIn('subjectCode', ['1RB0 2F', '1RB0 3E']);
                        break;

                    case 'TB':
                        $query->whereIn('subjectCode', ['1RB0 2F', '1RB0 3G']);
                        break;

                    case 'TA':
                        $query->whereIn('subjectCode', ['1RB0 2G', '1RB0 3A']);
                        break;

                    case 'SZ':
                        $query->whereIn('subjectCode', ['1RB0 2G', '1RB0 3B']);
                        break;

                    case 'SY':
                        $query->whereIn('subjectCode', ['1RB0 2G', '1RB0 3C']);
                        break;

                    case 'SW':
                        $query->whereIn('subjectCode', ['1RB0 2G', '1RB0 3D']);
                        break;

                    case 'SV':
                        $query->whereIn('subjectCode', ['1RB0 2G', '1RB0 3E']);
                        break;

                    case 'SU':
                        $query->whereIn('subjectCode', ['1RB0 2G', '1RB0 3F']);
                        break;
                }

                return $query;
            }
        if (in_array($subjectCode, [
                '1RA0',
                '1RA0 1A-1C',
                '1RA0 2A-2G',
                '1RA0 3A-3C',
                '1RA0 4A-4B',
                '1RA0 1A', '1RA0 1B', '1RA0 1C',
                '1RA0 2A', '1RA0 2B', '1RA0 2C', '1RA0 2D', '1RA0 2E', '1RA0 2F', '1RA0 2G',
                '1RA0 3A', '1RA0 3B', '1RA0 3C',
                '1RA0 4A', '1RA0 4B',
            ], true) && !empty($optCode)) {
                $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                switch ($cleanOptCode) {
                    case 'ZZ':
                        $query->whereIn('subjectCode', ['1RA0 1A', '1RA0 2C', '1RA0 3A']);
                        break;

                    case 'ZY':
                        $query->whereIn('subjectCode', ['1RA0 1A', '1RA0 2C', '1RA0 4A']);
                        break;

                    case 'ZW':
                        $query->whereIn('subjectCode', ['1RA0 1A', '1RA0 2D', '1RA0 3A']);
                        break;

                    case 'ZV':
                        $query->whereIn('subjectCode', ['1RA0 1A', '1RA0 2D', '1RA0 4A']);
                        break;

                    case 'ZU':
                        $query->whereIn('subjectCode', ['1RA0 1A', '1RA0 2E', '1RA0 3A']);
                        break;

                    case 'ZT':
                        $query->whereIn('subjectCode', ['1RA0 1A', '1RA0 2E', '1RA0 4A']);
                        break;

                    case 'ZS':
                        $query->whereIn('subjectCode', ['1RA0 1A', '1RA0 2F', '1RA0 3A']);
                        break;

                    case 'ZR':
                        $query->whereIn('subjectCode', ['1RA0 1A', '1RA0 2F', '1RA0 4A']);
                        break;

                    case 'ZQ':
                        $query->whereIn('subjectCode', ['1RA0 1A', '1RA0 2G', '1RA0 3A']);
                        break;

                    case 'ZP':
                        $query->whereIn('subjectCode', ['1RA0 1A', '1RA0 2G', '1RA0 4A']);
                        break;

                    case 'ZN':
                        $query->whereIn('subjectCode', ['1RA0 1B', '1RA0 2C', '1RA0 3B']);
                        break;

                    case 'ZM':
                        $query->whereIn('subjectCode', ['1RA0 1B', '1RA0 2C', '1RA0 4A']);
                        break;

                    case 'ZL':
                        $query->whereIn('subjectCode', ['1RA0 1B', '1RA0 2D', '1RA0 3B']);
                        break;

                    case 'ZK':
                        $query->whereIn('subjectCode', ['1RA0 1B', '1RA0 2D', '1RA0 4A']);
                        break;

                    case 'ZJ':
                        $query->whereIn('subjectCode', ['1RA0 1B', '1RA0 2E', '1RA0 3B']);
                        break;

                    case 'ZH':
                        $query->whereIn('subjectCode', ['1RA0 1B', '1RA0 2E', '1RA0 4A']);
                        break;

                    case 'ZG':
                        $query->whereIn('subjectCode', ['1RA0 1B', '1RA0 2F', '1RA0 3B']);
                        break;

                    case 'ZF':
                        $query->whereIn('subjectCode', ['1RA0 1B', '1RA0 2F', '1RA0 4A']);
                        break;

                    case 'ZE':
                        $query->whereIn('subjectCode', ['1RA0 1B', '1RA0 2G', '1RA0 3B']);
                        break;

                    case 'ZD':
                        $query->whereIn('subjectCode', ['1RA0 1B', '1RA0 2G', '1RA0 4A']);
                        break;

                    case 'ZC':
                        $query->whereIn('subjectCode', ['1RA0 1C', '1RA0 2A', '1RA0 3C']);
                        break;

                    case 'ZB':
                        $query->whereIn('subjectCode', ['1RA0 1C', '1RA0 2A', '1RA0 4B']);
                        break;

                    case 'ZA':
                        $query->whereIn('subjectCode', ['1RA0 1C', '1RA0 2B', '1RA0 3C']);
                        break;

                    case 'YZ':
                        $query->whereIn('subjectCode', ['1RA0 1C', '1RA0 2B', '1RA0 4B']);
                        break;

                    case 'YY':
                        $query->whereIn('subjectCode', ['1RA0 1C', '1RA0 2D', '1RA0 3C']);
                        break;

                    case 'YW':
                        $query->whereIn('subjectCode', ['1RA0 1C', '1RA0 2D', '1RA0 4B']);
                        break;

                    case 'YV':
                        $query->whereIn('subjectCode', ['1RA0 1C', '1RA0 2E', '1RA0 3C']);
                        break;

                    case 'YU':
                        $query->whereIn('subjectCode', ['1RA0 1C', '1RA0 2E', '1RA0 4B']);
                        break;

                    case 'YT':
                        $query->whereIn('subjectCode', ['1RA0 1C', '1RA0 2F', '1RA0 3C']);
                        break;

                    case 'YS':
                        $query->whereIn('subjectCode', ['1RA0 1C', '1RA0 2F', '1RA0 4B']);
                        break;

                    case 'YR':
                        $query->whereIn('subjectCode', ['1RA0 1C', '1RA0 2G', '1RA0 3C']);
                        break;

                    case 'YQ':
                        $query->whereIn('subjectCode', ['1RA0 1C', '1RA0 2G', '1RA0 4B']);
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
                $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                switch ($cleanOptCode) {
                    case 'F':
                        $query->whereIn('subjectCode', ['1CN0 1F', '1CN0 3F', '1CN0 4F']);
                        break;

                    case 'H':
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
