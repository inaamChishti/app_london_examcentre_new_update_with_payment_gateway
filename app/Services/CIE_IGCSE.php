<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;

class CIE_IGCSE
{
    /**
     * Apply subject-code-based paper filtering for Cambridge IGCSE subjects.
     *
     * @param  Builder     $query
     * @param  string      $subjectCode  Full subject code from the request (e.g. "0610")
     * @param  string|null $optCode      Option code from the request (e.g. "0610FX" or "FX")
     * @return Builder
     */
    public static function apply(Builder $query, string $subjectCode, ?string $optCode = null): Builder
    {
        // dd($subjectCode, $optCode);

        // Normalise the raw opt code:
        //   "0610FX"  → strip leading 4-digit subject prefix → "FX"
        //   "0452/AX" → strip everything up to and including last "/" → "AX"
        //   "BX"      → already clean → "BX"
        $cleanOptCode = '';
        if (!empty($optCode)) {
            $raw = strtoupper(trim($optCode));
            // Strip leading 4-digit numeric prefix (e.g. "0610FX" → "FX")
            $raw = preg_replace('/^\d{4}/', '', $raw);
            // Strip everything up to and including last "/" (e.g. "0452/AX" → "AX")
            if (str_contains($raw, '/')) {
                $raw = substr($raw, strrpos($raw, '/') + 1);
            }
            $cleanOptCode = trim($raw);
        }

        // ── Biology (0610) ────────────────────────────────────────────────────
        if (in_array($subjectCode, [
            '0610',
            '0610/11', '0610/21',
            '0610/31', '0610/41',
            '0610/51', '0610/61',
        ], true) && !empty($optCode)) {
            // dd($cleanOptCode);
            switch ($cleanOptCode) {
                case 'BX':
                    $query->whereIn('subjectCode', ['0610/21', '0610/41', '0610/51']);
                    break;

                case 'CX':
                    $query->whereIn('subjectCode', ['0610/21', '0610/41', '0610/61']);
                    break;

                case 'FX':
                    $query->whereIn('subjectCode', ['0610/11', '0610/31', '0610/51']);
                    break;

                case 'GX':
                    $query->whereIn('subjectCode', ['0610/11', '0610/31', '0610/61']);
                    break;
            }

            return $query;
        }

        // ── Cambridge International Mathematics (0607) ────────────────────────
        if (in_array($subjectCode, [
            '0607',
            '0607/11', '0607/21',
            '0607/31', '0607/41',
            '0607/51', '0607/61',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'AX':
                    $query->whereIn('subjectCode', ['0607/11', '0607/31', '0607/51']);
                    break;

                case 'BX':
                    $query->whereIn('subjectCode', ['0607/21', '0607/41', '0607/61']);
                    break;
            }

            return $query;
        }

        // ── Chemistry (0620) ──────────────────────────────────────────────────
        if (in_array($subjectCode, [
            '0620',
            '0620/11', '0620/21',
            '0620/31', '0620/41',
            '0620/51', '0620/61',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'BX':
                    $query->whereIn('subjectCode', ['0620/21', '0620/41', '0620/51']);
                    break;

                case 'CX':
                    $query->whereIn('subjectCode', ['0620/21', '0620/41', '0620/61']);
                    break;

                case 'FX':
                    $query->whereIn('subjectCode', ['0620/11', '0620/31', '0620/51']);
                    break;

                case 'GX':
                    $query->whereIn('subjectCode', ['0620/11', '0620/31', '0620/61']);
                    break;
            }

            return $query;
        }

        // ── Combined Science (0653) ───────────────────────────────────────────
        if (in_array($subjectCode, [
            '0653',
            '0653/11', '0653/21',
            '0653/31', '0653/41',
            '0653/51', '0653/61',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'BX':
                    $query->whereIn('subjectCode', ['0653/21', '0653/41', '0653/51']);
                    break;

                case 'CX':
                    $query->whereIn('subjectCode', ['0653/21', '0653/41', '0653/61']);
                    break;

                case 'FX':
                    $query->whereIn('subjectCode', ['0653/11', '0653/31', '0653/51']);
                    break;

                case 'GX':
                    $query->whereIn('subjectCode', ['0653/11', '0653/31', '0653/61']);
                    break;
            }

            return $query;
        }

        // ── Co-ordinated Sciences Double Award (0654) ─────────────────────────
        if (in_array($subjectCode, [
            '0654',
            '0654/11', '0654/21',
            '0654/31', '0654/41',
            '0654/51', '0654/61',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'BX':
                    $query->whereIn('subjectCode', ['0654/21', '0654/41', '0654/51']);
                    break;

                case 'CX':
                    $query->whereIn('subjectCode', ['0654/21', '0654/41', '0654/61']);
                    break;

                case 'FX':
                    $query->whereIn('subjectCode', ['0654/11', '0654/31', '0654/51']);
                    break;

                case 'GX':
                    $query->whereIn('subjectCode', ['0654/11', '0654/31', '0654/61']);
                    break;
            }

            return $query;
        }

        // ── Design & Technology (0445) ────────────────────────────────────────
        if (in_array($subjectCode, [
            '0445',
            '0445/02',
            '0445/12',
            '0445/32', '0445/42', '0445/52',
            '0445/82', '0445/92',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'DY':
                    $query->whereIn('subjectCode', ['0445/12', '0445/32', '0445/82', '0445/92']);
                    break;

                case 'EY':
                    $query->whereIn('subjectCode', ['0445/12', '0445/42', '0445/82', '0445/92']);
                    break;

                case 'FY':
                    $query->whereIn('subjectCode', ['0445/12', '0445/52', '0445/82', '0445/92']);
                    break;
            }

            return $query;
        }

        // ── English as a Second Language - Count-in Speaking (0511) ──────────
        if (in_array($subjectCode, [
            '0511',
            '0511/11', '0511/21',
            '0511/31', '0511/81', '0511/91',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'AX':
                    $query->whereIn('subjectCode', ['0511/11', '0511/21', '0511/31']);
                    break;

                case 'BX':
                    $query->whereIn('subjectCode', ['0511/11', '0511/21', '0511/81']);
                    break;

                case 'CX':
                    $query->whereIn('subjectCode', ['0511/11', '0511/21', '0511/91']);
                    break;
            }

            return $query;
        }

        // ── English as a Second Language - Speaking Endorsement (0510) ───────
        if (in_array($subjectCode, [
            '0510',
            '0510/11', '0510/21',
            '0510/31', '0510/81', '0510/91',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'AX':
                    $query->whereIn('subjectCode', ['0510/11', '0510/21', '0510/31']);
                    break;

                case 'BX':
                    $query->whereIn('subjectCode', ['0510/11', '0510/21', '0510/81']);
                    break;

                case 'CX':
                    $query->whereIn('subjectCode', ['0510/11', '0510/21', '0510/91']);
                    break;
            }

            return $query;
        }

        // ── First Language English - Oral Endorsement (0500) ─────────────────
        if (in_array($subjectCode, [
            '0500',
            '0500/11', '0500/21',
            '0500/03', '0500/04',
            '0500/83', '0500/93',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'BR':
                    $query->whereIn('subjectCode', ['0500/11', '0500/21']);
                    break;

                case 'BX':
                    $query->whereIn('subjectCode', ['0500/11', '0500/21', '0500/04']);
                    break;

                case 'CR':
                    $query->whereIn('subjectCode', ['0500/11', '0500/83', '0500/93']);
                    break;

                case 'CX':
                    $query->whereIn('subjectCode', ['0500/11', '0500/04', '0500/83', '0500/93']);
                    break;
            }

            return $query;
        }

        // ── Global Perspectives (0457) ────────────────────────────────────────
        if (in_array($subjectCode, [
            '0457',
            '0457/12',
            '0457/02', '0457/03',
            '0457/82', '0457/83',
            '0457/92', '0457/93',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'GY':
                    $query->whereIn('subjectCode', ['0457/12', '0457/82', '0457/83']);
                    break;

                case 'JY':
                    $query->whereIn('subjectCode', ['0457/12', '0457/92', '0457/93']);
                    break;
            }

            return $query;
        }

        // ── History (0470) ────────────────────────────────────────────────────
        if (in_array($subjectCode, [
            '0470',
            '0470/12', '0470/22', '0470/42',
            '0470/03', '0470/83', '0470/93',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'BY':
                    $query->whereIn('subjectCode', ['0470/12', '0470/22', '0470/42']);
                    break;

                case 'CY':
                    $query->whereIn('subjectCode', ['0470/12', '0470/22', '0470/83']);
                    break;

                case 'DY':
                    $query->whereIn('subjectCode', ['0470/12', '0470/22', '0470/93']);
                    break;
            }

            return $query;
        }

        // ── Information & Communication Technology (0417) ─────────────────────
        if (in_array($subjectCode, [
            '0417',
            '0417/12',
            '0417/21', '0417/22',
            '0417/31', '0417/32',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'AY':
                    $query->whereIn('subjectCode', ['0417/12', '0417/21', '0417/31']);
                    break;

                case 'BY':
                    $query->whereIn('subjectCode', ['0417/12', '0417/22', '0417/31']);
                    break;

                case 'CY':
                    $query->whereIn('subjectCode', ['0417/12', '0417/21', '0417/32']);
                    break;

                case 'DY':
                    $query->whereIn('subjectCode', ['0417/12', '0417/22', '0417/32']);
                    break;
            }

            return $query;
        }

        // ── Literature in English (0475) ──────────────────────────────────────
        if (in_array($subjectCode, [
            '0475',
            '0475/05',
            '0475/12', '0475/22',
            '0475/32', '0475/42',
            '0475/85',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'AY':
                    $query->whereIn('subjectCode', ['0475/12', '0475/22']);
                    break;

                case 'BY':
                    $query->whereIn('subjectCode', ['0475/12', '0475/32', '0475/42']);
                    break;

                case 'DY':
                    $query->whereIn('subjectCode', ['0475/12', '0475/32', '0475/85']);
                    break;
            }

            return $query;
        }

        // ── Mathematics Without Coursework (0580) ────────────────────────────
        if (in_array($subjectCode, [
            '0580',
            '0580/12', '0580/22',
            '0580/32', '0580/42',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'AY':
                    $query->whereIn('subjectCode', ['0580/12', '0580/32']);
                    break;

                case 'BY':
                    $query->whereIn('subjectCode', ['0580/22', '0580/42']);
                    break;
            }

            return $query;
        }

        // ── Physical Education (0413) ─────────────────────────────────────────
        if (in_array($subjectCode, [
            '0413',
            '0413/02', '0413/12',
            '0413/82', '0413/92',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'BY':
                    $query->whereIn('subjectCode', ['0413/12', '0413/82']);
                    break;

                case 'CY':
                    $query->whereIn('subjectCode', ['0413/12', '0413/92']);
                    break;
            }

            return $query;
        }

        // ── Physics (0625) ────────────────────────────────────────────────────
        if (in_array($subjectCode, [
            '0625',
            '0625/11', '0625/21',
            '0625/31', '0625/41',
            '0625/51', '0625/61',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'BX':
                    $query->whereIn('subjectCode', ['0625/21', '0625/41', '0625/51']);
                    break;

                case 'CX':
                    $query->whereIn('subjectCode', ['0625/21', '0625/41', '0625/61']);
                    break;

                case 'FX':
                    $query->whereIn('subjectCode', ['0625/11', '0625/31', '0625/51']);
                    break;

                case 'GX':
                    $query->whereIn('subjectCode', ['0625/11', '0625/31', '0625/61']);
                    break;
            }

            return $query;
        }

        // ── Subjects with no tier / single option code ─────────────────────────
        switch ($subjectCode) {

            // Accounting (0452) — AX
            case '0452':
            case '0452/11':
            case '0452/21':
                $query->whereIn('subjectCode', ['0452/11', '0452/21']);
                break;

            // Additional Mathematics (0606) — AX
            case '0606':
            case '0606/11':
            case '0606/21':
                $query->whereIn('subjectCode', ['0606/11', '0606/21']);
                break;

            // Bahasa Indonesia (0538) — A
            case '0538':
            case '0538/01':
            case '0538/02':
            case '0538/03':
                $query->whereIn('subjectCode', ['0538/01', '0538/02', '0538/03']);
                break;

            // Business (0264) — AX
            case '0264':
            case '0264/11':
            case '0264/21':
                $query->whereIn('subjectCode', ['0264/11', '0264/21']);
                break;

            // Chinese as a Second Language (0523) — AX
            case '0523':
            case '0523/11':
            case '0523/21':
            case '0523/03':
                $query->whereIn('subjectCode', ['0523/11', '0523/21', '0523/03']);
                break;

            // Computer Science (0478) — AX
            case '0478':
            case '0478/11':
            case '0478/21':
                $query->whereIn('subjectCode', ['0478/11', '0478/21']);
                break;

            // Economics (0455) — AX
            case '0455':
            case '0455/11':
            case '0455/21':
                $query->whereIn('subjectCode', ['0455/11', '0455/21']);
                break;

            // English as an Additional Language (0472) — X
            case '0472':
            case '0472/11':
            case '0472/21':
            case '0472/03':
            case '0472/41':
                $query->whereIn('subjectCode', ['0472/11', '0472/21', '0472/03', '0472/41']);
                break;

            // Enterprise (0454) — BY
            case '0454':
            case '0454/02':
            case '0454/12':
            case '0454/82':
                $query->whereIn('subjectCode', ['0454/12', '0454/82']);
                break;

            // Environmental Management (0680) — AX
            case '0680':
            case '0680/11':
            case '0680/21':
                $query->whereIn('subjectCode', ['0680/11', '0680/21']);
                break;

            // First Language Arabic (0508) — A
            case '0508':
            case '0508/01':
            case '0508/02':
                $query->whereIn('subjectCode', ['0508/01', '0508/02']);
                break;

            // First Language Chinese (0509) — AY
            case '0509':
            case '0509/12':
            case '0509/22':
                $query->whereIn('subjectCode', ['0509/12', '0509/22']);
                break;

            // First Language French (0501) — A
            case '0501':
            case '0501/01':
            case '0501/02':
                $query->whereIn('subjectCode', ['0501/01', '0501/02']);
                break;

            // First Language German (0505) — A
            case '0505':
            case '0505/01':
            case '0505/02':
                $query->whereIn('subjectCode', ['0505/01', '0505/02']);
                break;

            // First Language Portuguese (0504) — A
            case '0504':
            case '0504/01':
            case '0504/02':
                $query->whereIn('subjectCode', ['0504/01', '0504/02']);
                break;

            // First Language Spanish (0502) — AX
            case '0502':
            case '0502/11':
            case '0502/21':
            case '0502/03':
                $query->whereIn('subjectCode', ['0502/11', '0502/21']);
                break;

            // First Language Thai (0518) — A
            case '0518':
            case '0518/01':
            case '0518/02':
                $query->whereIn('subjectCode', ['0518/01', '0518/02']);
                break;

            // First Language Turkish (0513) — A
            case '0513':
            case '0513/01':
            case '0513/02':
                $query->whereIn('subjectCode', ['0513/01', '0513/02']);
                break;

            // Food & Nutrition (0648) — BY
            case '0648':
            case '0648/02':
            case '0648/12':
            case '0648/82':
            case '0648/92':
                $query->whereIn('subjectCode', ['0648/12', '0648/82', '0648/92']);
                break;

            // Foreign Language Arabic (0544) — Y
            case '0544':
            case '0544/12':
            case '0544/22':
            case '0544/03':
            case '0544/42':
                $query->whereIn('subjectCode', ['0544/12', '0544/22', '0544/03', '0544/42']);
                break;

            // Foreign Language French (0520) — X
            case '0520':
            case '0520/11':
            case '0520/21':
            case '0520/03':
            case '0520/41':
                $query->whereIn('subjectCode', ['0520/11', '0520/21', '0520/03', '0520/41']);
                break;

            // Foreign Language German (0525) — Y
            case '0525':
            case '0525/12':
            case '0525/22':
            case '0525/03':
            case '0525/42':
                $query->whereIn('subjectCode', ['0525/12', '0525/22', '0525/03', '0525/42']);
                break;

            // Foreign Language Italian (0535) — Y
            case '0535':
            case '0535/12':
            case '0535/22':
            case '0535/03':
            case '0535/42':
                $query->whereIn('subjectCode', ['0535/12', '0535/22', '0535/03', '0535/42']);
                break;

            // Foreign Language Malay (0546) — Y
            case '0546':
            case '0546/12':
            case '0546/22':
            case '0546/03':
            case '0546/42':
                $query->whereIn('subjectCode', ['0546/12', '0546/22', '0546/03', '0546/42']);
                break;

            // Foreign Language Mandarin Chinese (0547) — X
            case '0547':
            case '0547/11':
            case '0547/21':
            case '0547/03':
            case '0547/41':
                $query->whereIn('subjectCode', ['0547/11', '0547/21', '0547/03', '0547/41']);
                break;

            // Foreign Language Spanish (0530) — Y
            case '0530':
            case '0530/12':
            case '0530/22':
            case '0530/03':
            case '0530/42':
                $query->whereIn('subjectCode', ['0530/12', '0530/22', '0530/03', '0530/42']);
                break;

            // Islamiyat (0493) — AX
            case '0493':
            case '0493/11':
            case '0493/21':
                $query->whereIn('subjectCode', ['0493/11', '0493/21']);
                break;

            // Latin (0480) — AY
            case '0480':
            case '0480/12':
            case '0480/22':
                $query->whereIn('subjectCode', ['0480/12', '0480/22']);
                break;

            // Literature in Spanish (0474) — AX
            case '0474':
            case '0474/11':
            case '0474/21':
                $query->whereIn('subjectCode', ['0474/11', '0474/21']);
                break;

            // Marine Science (0697) — AY
            case '0697':
            case '0697/12':
            case '0697/22':
                $query->whereIn('subjectCode', ['0697/12', '0697/22']);
                break;

            // Pakistan Studies (0448) — Leave Blank
            case '0448':
            case '0448/01':
            case '0448/02':
                $query->whereIn('subjectCode', ['0448/01', '0448/02']);
                break;

            // Psychology (0266) — AX
            case '0266':
            case '0266/11':
            case '0266/21':
                $query->whereIn('subjectCode', ['0266/11', '0266/21']);
                break;

            // Sanskrit (0499) — AY
            case '0499':
            case '0499/12':
            case '0499/22':
                $query->whereIn('subjectCode', ['0499/12', '0499/22']);
                break;

            // Sociology (0495) — AY
            case '0495':
            case '0495/12':
            case '0495/22':
                $query->whereIn('subjectCode', ['0495/12', '0495/22']);
                break;

            // Statistics (0479) — AY
            case '0479':
            case '0479/12':
            case '0479/22':
                $query->whereIn('subjectCode', ['0479/12', '0479/22']);
                break;

            // Swahili (0262) — A
            case '0262':
            case '0262/01':
            case '0262/02':
            case '0262/03':
                $query->whereIn('subjectCode', ['0262/01', '0262/02']);
                break;

            // Travel & Tourism (0471) — AY
            case '0471':
            case '0471/12':
            case '0471/22':
                $query->whereIn('subjectCode', ['0471/12', '0471/22']);
                break;

            // Urdu as a Second Language (0539) — A
            case '0539':
            case '0539/01':
            case '0539/02':
            case '0539/05':
                $query->whereIn('subjectCode', ['0539/01', '0539/02']);
                break;

            // World Literature (0408) — BX / CX
            case '0408':
            case '0408/01':
            case '0408/21':
            case '0408/31':
            case '0408/81':
            case '0408/91':
                $query->whereIn('subjectCode', ['0408/21', '0408/31']);
                break;

            default:
                $query->where('subjectCode', $subjectCode);
                break;
        }

        return $query;
    }
}
