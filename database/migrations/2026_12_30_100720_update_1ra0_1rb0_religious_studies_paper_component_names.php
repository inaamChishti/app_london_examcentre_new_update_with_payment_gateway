<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // -------------------------------------------------------------------------
    // 1RA0 – Religious Studies A (option code suffix => full title)
    // -------------------------------------------------------------------------
    private array $ra0 = [
        'ZZ' => 'Paper 1: 1A Catholic Christianity | Paper 2: 2C Islam | Paper 3: 3A Catholic Christianity',
        'ZY' => 'Paper 1: 1A Catholic Christianity | Paper 2: 2C Islam | Paper 3: 4A Mark\'s Gospel',
        'ZW' => 'Paper 1: 1A Catholic Christianity | Paper 2: 2D Buddhism | Paper 3: 3A Catholic Christianity',
        'ZV' => 'Paper 1: 1A Catholic Christianity | Paper 2: 2D Buddhism | Paper 3: 4A Mark\'s Gospel',
        'ZU' => 'Paper 1: 1A Catholic Christianity | Paper 2: 2E Hinduism | Paper 3: 3A Catholic Christianity',
        'ZT' => 'Paper 1: 1A Catholic Christianity | Paper 2: 2E Hinduism | Paper 3: 4A Mark\'s Gospel',
        'ZS' => 'Paper 1: 1A Catholic Christianity | Paper 2: 2F Judaism | Paper 3: 3A Catholic Christianity',
        'ZR' => 'Paper 1: 1A Catholic Christianity | Paper 2: 2F Judaism | Paper 3: 4A Mark\'s Gospel',
        'ZQ' => 'Paper 1: 1A Catholic Christianity | Paper 2: 2G Sikhism | Paper 3: 3A Catholic Christianity',
        'ZP' => 'Paper 1: 1A Catholic Christianity | Paper 2: 2G Sikhism | Paper 3: 4A Mark\'s Gospel',
        'ZN' => 'Paper 1: 1B Christianity | Paper 2: 2C Islam | Paper 3: 3B Christianity',
        'ZM' => 'Paper 1: 1B Christianity | Paper 2: 2C Islam | Paper 3: 4A Mark\'s Gospel',
        'ZL' => 'Paper 1: 1B Christianity | Paper 2: 2D Buddhism | Paper 3: 3B Christianity',
        'ZK' => 'Paper 1: 1B Christianity | Paper 2: 2D Buddhism | Paper 3: 4A Mark\'s Gospel',
        'ZJ' => 'Paper 1: 1B Christianity | Paper 2: 2E Hinduism | Paper 3: 3B Christianity',
        'ZH' => 'Paper 1: 1B Christianity | Paper 2: 2E Hinduism | Paper 3: 4A Mark\'s Gospel',
        'ZG' => 'Paper 1: 1B Christianity | Paper 2: 2F Judaism | Paper 3: 3B Christianity',
        'ZF' => 'Paper 1: 1B Christianity | Paper 2: 2F Judaism | Paper 3: 4A Mark\'s Gospel',
        'ZE' => 'Paper 1: 1B Christianity | Paper 2: 2G Sikhism | Paper 3: 3B Christianity',
        'ZD' => 'Paper 1: 1B Christianity | Paper 2: 2G Sikhism | Paper 3: 4A Mark\'s Gospel',
        'ZC' => 'Paper 1: 1C Islam | Paper 2: 2A Catholic Christianity | Paper 3: 3C Islam',
        'ZB' => 'Paper 1: 1C Islam | Paper 2: 2A Catholic Christianity | Paper 3: 4B The Qur\'an',
        'ZA' => 'Paper 1: 1C Islam | Paper 2: 2B Christianity | Paper 3: 3C Islam',
        'YZ' => 'Paper 1: 1C Islam | Paper 2: 2B Christianity | Paper 3: 4B The Qur\'an',
        'YY' => 'Paper 1: 1C Islam | Paper 2: 2D Buddhism | Paper 3: 3C Islam',
        'YW' => 'Paper 1: 1C Islam | Paper 2: 2D Buddhism | Paper 3: 4B The Qur\'an',
        'YV' => 'Paper 1: 1C Islam | Paper 2: 2E Hinduism | Paper 3: 3C Islam',
        'YU' => 'Paper 1: 1C Islam | Paper 2: 2E Hinduism | Paper 3: 4B The Qur\'an',
        'YT' => 'Paper 1: 1C Islam | Paper 2: 2F Judaism | Paper 3: 3C Islam',
        'YS' => 'Paper 1: 1C Islam | Paper 2: 2F Judaism | Paper 3: 4B The Qur\'an',
        'YR' => 'Paper 1: 1C Islam | Paper 2: 2G Sikhism | Paper 3: 3C Islam',
        'YQ' => 'Paper 1: 1C Islam | Paper 2: 2G Sikhism | Paper 3: 4B The Qur\'an',
    ];

    // -------------------------------------------------------------------------
    // 1RB0 – Religious Studies B (option code suffix => full title)
    // -------------------------------------------------------------------------
    private array $rb0 = [
        'ZZ' => '1A Catholic Christianity | 2C Islam',
        'ZY' => '1A Catholic Christianity | 2D Buddhism',
        'ZW' => '1A Catholic Christianity | 2E Hinduism',
        'ZV' => '1A Catholic Christianity | 2F Judaism',
        'ZU' => '1A Catholic Christianity | 2G Sikhism',
        'ZT' => '1A Catholic Christianity | 3C Islam',
        'ZS' => '1A Catholic Christianity | 3D Buddhism',
        'ZR' => '1A Catholic Christianity | 3E Hinduism',
        'ZQ' => '1A Catholic Christianity | 3F Judaism',
        'ZP' => '1A Catholic Christianity | 3G Sikhism',
        'ZN' => '1B Christianity | 2C Islam',
        'ZM' => '1B Christianity | 2D Buddhism',
        'ZL' => '1B Christianity | 2E Hinduism',
        'ZK' => '1B Christianity | 2F Judaism',
        'ZJ' => '1B Christianity | 2G Sikhism',
        'ZH' => '1B Christianity | 3C Islam',
        'ZG' => '1B Christianity | 3D Buddhism',
        'ZF' => '1B Christianity | 3E Hinduism',
        'ZE' => '1B Christianity | 3F Judaism',
        'ZD' => '1B Christianity | 3G Sikhism',
        'ZC' => '1C Islam | 2A Catholic Christianity',
        'ZB' => '1C Islam | 2B Christianity',
        'ZA' => '1C Islam | 2D Buddhism',
        'YZ' => '1C Islam | 2E Hinduism',
        'YY' => '1C Islam | 2F Judaism',
        'YW' => '1C Islam | 2G Sikhism',
        'YV' => '1C Islam | 3A Catholic Christianity',
        'YU' => '1C Islam | 3B Christianity',
        'YT' => '1C Islam | 3D Buddhism',
        'YS' => '1C Islam | 3E Hinduism',
        'YR' => '1C Islam | 3F Judaism',
        'YQ' => '1C Islam | 3G Sikhism',
        'YP' => '1D Buddhism | 2A Catholic Christianity',
        'YN' => '1D Buddhism | 2B Christianity',
        'YM' => '1D Buddhism | 2C Islam',
        'YL' => '1D Buddhism | 2E Hinduism',
        'YK' => '1D Buddhism | 2F Judaism',
        'YJ' => '1D Buddhism | 2G Sikhism',
        'YH' => '1D Buddhism | 3A Catholic Christianity',
        'YG' => '1D Buddhism | 3B Christianity',
        'YF' => '1D Buddhism | 3C Islam',
        'YE' => '1D Buddhism | 3E Hinduism',
        'YD' => '1D Buddhism | 3F Judaism',
        'YC' => '1D Buddhism | 3G Sikhism',
        'YB' => '1E Hinduism | 2A Catholic Christianity',
        'YA' => '1E Hinduism | 2B Christianity',
        'WZ' => '1E Hinduism | 2C Islam',
        'WY' => '1E Hinduism | 2D Buddhism',
        'WW' => '1E Hinduism | 2F Judaism',
        'WV' => '1E Hinduism | 2G Sikhism',
        'WU' => '1E Hinduism | 3A Catholic Christianity',
        'WT' => '1E Hinduism | 3B Christianity',
        'WS' => '1E Hinduism | 3C Islam',
        'WR' => '1E Hinduism | 3D Buddhism',
        'WQ' => '1E Hinduism | 3F Judaism',
        'WP' => '1E Hinduism | 3G Sikhism',
        'WN' => '1F Judaism | 2A Catholic Christianity',
        'WM' => '1F Judaism | 2B Christianity',
        'WL' => '1F Judaism | 2C Islam',
        'WK' => '1F Judaism | 2D Buddhism',
        'WJ' => '1F Judaism | 2E Hinduism',
        'WH' => '1F Judaism | 2G Sikhism',
        'WG' => '1F Judaism | 3A Catholic Christianity',
        'WF' => '1F Judaism | 3B Christianity',
        'WE' => '1F Judaism | 3C Islam',
        'WD' => '1F Judaism | 3D Buddhism',
        'WC' => '1F Judaism | 3E Hinduism',
        'WB' => '1F Judaism | 3G Sikhism',
        'WA' => '1G Sikhism | 2A Catholic Christianity',
        'VZ' => '1G Sikhism | 2B Christianity',
        'VY' => '1G Sikhism | 2C Islam',
        'VW' => '1G Sikhism | 2D Buddhism',
        'VV' => '1G Sikhism | 2E Hinduism',
        'VU' => '1G Sikhism | 2F Judaism',
        'VT' => '1G Sikhism | 3A Catholic Christianity',
        'VS' => '1G Sikhism | 3B Christianity',
        'VR' => '1G Sikhism | 3C Islam',
        'VQ' => '1G Sikhism | 3D Buddhism',
        'VP' => '1G Sikhism | 3E Hinduism',
        'VN' => '1G Sikhism | 3F Judaism',
        'VM' => '2A Catholic Christianity | 3C Islam',
        'VL' => '2A Catholic Christianity | 3D Buddhism',
        'VK' => '2A Catholic Christianity | 3E Hinduism',
        'VJ' => '2A Catholic Christianity | 3F Judaism',
        'VH' => '2A Catholic Christianity | 3G Sikhism',
        'VG' => '2B Christianity | 3C Islam',
        'VF' => '2B Christianity | 3D Buddhism',
        'VE' => '2B Christianity | 3E Hinduism',
        'VD' => '2B Christianity | 3F Judaism',
        'VC' => '2B Christianity | 3G Sikhism',
        'VB' => '2C Islam | 3A Catholic Christianity',
        'VA' => '2C Islam | 3B Christianity',
        'TZ' => '2C Islam | 3D Buddhism',
        'TY' => '2C Islam | 3E Hinduism',
        'TW' => '2C Islam | 3F Judaism',
        'TV' => '2C Islam | 3G Sikhism',
        'TU' => '2D Buddhism | 3A Catholic Christianity',
        'TT' => '2D Buddhism | 3B Christianity',
        'TS' => '2D Buddhism | 3C Islam',
        'TR' => '2D Buddhism | 3E Hinduism',
        'TQ' => '2D Buddhism | 3F Judaism',
        'TP' => '2D Buddhism | 3G Sikhism',
        'TN' => '2E Hinduism | 3A Catholic Christianity',
        'TM' => '2E Hinduism | 3B Christianity',
        'TL' => '2E Hinduism | 3C Islam',
        'TK' => '2E Hinduism | 3D Buddhism',
        'TJ' => '2E Hinduism | 3F Judaism',
        'TH' => '2E Hinduism | 3G Sikhism',
        'TG' => '2F Judaism | 3A Catholic Christianity',
        'TF' => '2F Judaism | 3B Christianity',
        'TE' => '2F Judaism | 3C Islam',
        'TD' => '2F Judaism | 3D Buddhism',
        'TC' => '2F Judaism | 3E Hinduism',
        'TB' => '2F Judaism | 3G Sikhism',
        'TA' => '2G Sikhism | 3A Catholic Christianity',
        'SZ' => '2G Sikhism | 3B Christianity',
        'SY' => '2G Sikhism | 3C Islam',
        'SW' => '2G Sikhism | 3D Buddhism',
        'SV' => '2G Sikhism | 3E Hinduism',
        'SU' => '2G Sikhism | 3F Judaism',
    ];

    public function up(): void
    {
        // 1RA0 – entry_code format: 1RA0/XX
        foreach ($this->ra0 as $suffix => $name) {
            DB::table('option_codes')
                ->where('specification_code', '1RA0')
                ->where('entry_code', '1RA0/' . $suffix)
                ->update([
                    'paper_component' => $name,
                    'component_name'  => $name,
                ]);
        }

        // 1RB0 – entry_code format: 1RB0/XX
        foreach ($this->rb0 as $suffix => $name) {
            DB::table('option_codes')
                ->where('specification_code', '1RB0')
                ->where('entry_code', '1RB0/' . $suffix)
                ->update([
                    'paper_component' => $name,
                    'component_name'  => $name,
                ]);
        }
    }

    public function down(): void
    {
        $ra0Codes = array_map(fn($s) => '1RA0/' . $s, array_keys($this->ra0));
        DB::table('option_codes')
            ->where('specification_code', '1RA0')
            ->whereIn('entry_code', $ra0Codes)
            ->update([
                'paper_component' => 'Religious Studies A',
                'component_name'  => 'Religious Studies A',
            ]);

        $rb0Codes = array_map(fn($s) => '1RB0/' . $s, array_keys($this->rb0));
        DB::table('option_codes')
            ->where('specification_code', '1RB0')
            ->whereIn('entry_code', $rb0Codes)
            ->update([
                'paper_component' => 'Religious Studies B',
                'component_name'  => 'Religious Studies B',
            ]);
    }
};
