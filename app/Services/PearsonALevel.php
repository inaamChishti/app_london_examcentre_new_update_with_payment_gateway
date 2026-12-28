<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;

class PearsonALevel
{
    /**
     * Apply subject-code-based paper filtering for Pearson A Level subjects.
     *
     * @param  Builder     $query
     * @param  string      $subjectCode  Full subject code from the request (e.g. "9CH0")
     * @param  string|null $optCode      Option code from the request
     * @return Builder
     */
    public static function apply(Builder $query, string $subjectCode, ?string $optCode = null): Builder
    {
        // dd($subjectCode, $optCode);
//         if (in_array($subjectCode, [
//     '9RS0',
//     '9RS0 01',
//     '9RS0 02',
//     '9RS0 03',
//     '9RS0 4A-4F',
// ], true) && !empty($optCode)) {
//     $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

//     switch ($cleanOptCode) {
//         case 'ZZ':
//             $query->whereIn('subjectCode', ['9RS0 01', '9RS0 02', '9RS0 03']);
//             break;

//         case 'ZY':
//         case 'ZW':
//         case 'ZV':
//         case 'ZU':
//         case 'ZT':
//         case 'ZS':
//             $query->whereIn('subjectCode', ['9RS0 01', '9RS0 02', '9RS0 4A-4F']);
//             break;

//         case 'ZR':
//         case 'ZQ':
//         case 'ZP':
//         case 'ZN':
//         case 'ZM':
//             $query->whereIn('subjectCode', ['9RS0 01', '9RS0 03', '9RS0 4A-4F']);
//             break;

//         case 'ZL':
//         case 'ZK':
//         case 'ZJ':
//         case 'ZH':
//         case 'ZG':
//             $query->whereIn('subjectCode', ['9RS0 02', '9RS0 03', '9RS0 4A-4F']);
//             break;
//     }

//     return $query;
// }
        if (in_array($subjectCode, ['9SP0', '9SP0 01', '9SP0 02', '9SP0 03'], true) && !empty($optCode)) {
                $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                switch ($cleanOptCode) {
                    case 'A':
                        $query->whereIn('subjectCode', ['9SP0 01', '9SP0 02', '9SP0 03']);
                        break;

                    case 'B':
                        $query->whereIn('subjectCode', ['9SP0 01', '9SP0 02', '9SP0 03']);
                        break;
                }

                return $query;
            }

        if (in_array($subjectCode, [
                '9RS0','9RS0 4A-4F',
                '9RS0 01', '9RS0 02', '9RS0 03',
                '9RS0 4A', '9RS0 4B', '9RS0 4C', '9RS0 4D', '9RS0 4E', '9RS0 4F',
            ], true) && !empty($optCode)) {
                $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                switch ($cleanOptCode) {
                    case 'ZG':
                        $query->whereIn('subjectCode', ['9RS0 02', '9RS0 03', '9RS0 4A-4F']);
                        break;

                    case 'ZH':
                        $query->whereIn('subjectCode', ['9RS0 02', '9RS0 03', '9RS0 4A-4F']);
                        break;

                    case 'ZJ':
                        $query->whereIn('subjectCode', ['9RS0 02', '9RS0 03', '9RS0 4A-4F']);
                        break;

                    case 'ZK':
                        $query->whereIn('subjectCode', ['9RS0 02', '9RS0 03', '9RS0 4A-4F']);
                        break;

                    case 'ZL':
                        $query->whereIn('subjectCode', ['9RS0 02', '9RS0 03', '9RS0 4A-4F']);
                        break;

                    case 'ZM':
                        $query->whereIn('subjectCode', ['9RS0 01', '9RS0 03', '9RS0 4A-4F']);
                        break;

                    case 'ZN':
                        $query->whereIn('subjectCode', ['9RS0 01', '9RS0 03', '9RS0 4A-4F']);
                        break;

                    case 'ZP':
                        $query->whereIn('subjectCode', ['9RS0 01', '9RS0 03', '9RS0 4A-4F']);
                        break;

                    case 'ZQ':
                        $query->whereIn('subjectCode', ['9RS0 01', '9RS0 03', '9RS0 4A-4F']);
                        break;

                    case 'ZR':
                        $query->whereIn('subjectCode', ['9RS0 01', '9RS0 03', '9RS0 4A-4F']);
                        break;

                    case 'ZS':
                        $query->whereIn('subjectCode', ['9RS0 01', '9RS0 02', '9RS0 4A-4F']);
                        break;

                    case 'ZT':
                        $query->whereIn('subjectCode', ['9RS0 01', '9RS0 02', '9RS0 4A-4F']);
                        break;

                    case 'ZU':
                        $query->whereIn('subjectCode', ['9RS0 01', '9RS0 02', '9RS0 4A-4F']);
                        break;

                    case 'ZV':
                        $query->whereIn('subjectCode', ['9RS0 01', '9RS0 02', '9RS0 4A-4F']);
                        break;

                    case 'ZW':
                        $query->whereIn('subjectCode', ['9RS0 01', '9RS0 02', '9RS0 4A-4F']);
                        break;

                    case 'ZY':
                        $query->whereIn('subjectCode', ['9RS0 01', '9RS0 02', '9RS0 4A-4F']);
                        break;

                    case 'ZZ':
                        $query->whereIn('subjectCode', ['9RS0 01', '9RS0 02', '9RS0 03']);
                        break;
                }

                return $query;
        }

         if (in_array($subjectCode, ['9PL0', '9PL0 01', '9PL0 02', '9PL0 3A', '9PL0 3B'], true) && empty($optCode)) {
            $cleanOptCode = strtoupper(trim(str_contains($subjectCode, '/') ? substr($subjectCode, strrpos($subjectCode, '/') + 1) : $subjectCode));

            switch ($cleanOptCode) {
                case 'A':
                    $query->whereIn('subjectCode', ['9PL0 01', '9PL0 02', '9PL0 3A']);
                    break;

                case 'B':
                    $query->whereIn('subjectCode', ['9PL0 01', '9PL0 02', '9PL0 3B']);
                    break;
            }

            return $query;
        }
        if (in_array($subjectCode, ['9PL0', '9PL0 01', '9PL0 02', '9PL0 3A', '9PL0 3B'], true) && !empty($optCode)) {
            $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

            switch ($cleanOptCode) {
                case 'A':
                    $query->whereIn('subjectCode', ['9PL0 01', '9PL0 02', '9PL0 3A']);
                    break;

                case 'B':
                    $query->whereIn('subjectCode', ['9PL0 01', '9PL0 02', '9PL0 3B']);
                    break;
            }

            return $query;
        }

            if (in_array($subjectCode, ['9CN0', '9CN0 01', '9CN0 02', '9CN0 3C', '9CN0 3M'], true) && !empty($optCode)) {
            $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

            switch ($cleanOptCode) {
                case 'C':
                    $query->whereIn('subjectCode', ['9CN0 01', '9CN0 02', '9CN0 3C']);
                    break;

                case 'M':
                    $query->whereIn('subjectCode', ['9CN0 01', '9CN0 02', '9CN0 3M']);
                    break;
            }

            return $query;
        }

        if (in_array($subjectCode, ['9FR0', '9FR0 01', '9FR0 02', '9FR0 03'], true) && !empty($optCode)) {
            $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

            switch ($cleanOptCode) {
                case 'A':
                    $query->whereIn('subjectCode', ['9FR0 01', '9FR0 02', '9FR0 03']);
                    break;

                case 'B':
                    $query->whereIn('subjectCode', ['9FR0 01', '9FR0 02', '9FR0 03']);
                    break;
            }

            return $query;
        }

        if (in_array($subjectCode, ['9FM0', '9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B', '9FM0 3C', '9FM0 3D', '9FM0 4A', '9FM0 4B', '9FM0 4C', '9FM0 4D'], true) && ($optCode === null || $optCode === '')) {
            return $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B', '9FM0 3C', '9FM0 3D', '9FM0 4A', '9FM0 4B', '9FM0 4C', '9FM0 4D']);
        }
        if (in_array($subjectCode, [
                '9FM0',
                '9FM0 01', '9FM0 02',
                '9FM0 3A', '9FM0 3B', '9FM0 3C', '9FM0 3D',
                '9FM0 4A', '9FM0 4B', '9FM0 4C', '9FM0 4D',
            ], true) && !empty($optCode)) {
                $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

                switch ($cleanOptCode) {
                    // A0 - A9
                    case 'A0':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 4A']);
                        break;
                    case 'A1':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'A2':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'A3':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'A4':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'A5':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3C']);
                        break;
                    case 'A6':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3C']);
                        break;
                    case 'A7':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3C']);
                        break;
                    case 'A8':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3D']);
                        break;
                    case 'A9':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3D']);
                        break;

                    // B0 - B9
                    case 'B0':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'B1':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3B', '9FM0 3C']);
                        break;
                    case 'B2':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3B', '9FM0 3C']);
                        break;
                    case 'B3':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3B', '9FM0 3C']);
                        break;
                    case 'B4':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3B', '9FM0 3D']);
                        break;
                    case 'B5':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3B', '9FM0 3D']);
                        break;
                    case 'B6':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3C', '9FM0 3D']);
                        break;
                    case 'B7':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3C', '9FM0 3D']);
                        break;
                    case 'B8':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'B9':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;

                    // C0 - C9
                    case 'C0':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3C']);
                        break;
                    case 'C1':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'C2':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'C3':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'C4':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'C5':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'C6':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3C']);
                        break;
                    case 'C7':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3C']);
                        break;
                    case 'C8':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3C']);
                        break;
                    case 'C9':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;

                    // D0 - D9
                    case 'D0':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3D']);
                        break;
                    case 'D1':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3C']);
                        break;
                    case 'D2':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3D']);
                        break;
                    case 'D3':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3B', '9FM0 3C']);
                        break;
                    case 'D4':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3B', '9FM0 3D']);
                        break;
                    case 'D5':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3B', '9FM0 3C']);
                        break;
                    case 'D6':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3B', '9FM0 3C']);
                        break;
                    case 'D7':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3B', '9FM0 3C']);
                        break;
                    case 'D8':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3C', '9FM0 3D']);
                        break;
                    case 'D9':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;

                    // E0 - E9
                    case 'E0':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3B', '9FM0 3C']);
                        break;
                    case 'E1':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'E2':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'E3':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'E4':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'E5':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'E6':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'E7':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'E8':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'E9':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;

                    // F0 - F9
                    case 'F0':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3B', '9FM0 3D']);
                        break;
                    case 'F1':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3C']);
                        break;
                    case 'F2':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3C']);
                        break;
                    case 'F3':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3C']);
                        break;
                    case 'F4':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3B', '9FM0 3C']);
                        break;
                    case 'F5':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3B', '9FM0 3C']);
                        break;
                    case 'F6':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3B', '9FM0 3C']);
                        break;
                    case 'F7':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'F8':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'F9':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;

                    // G0 - G9
                    case 'G0':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3B', '9FM0 4B']);
                        break;
                    case 'G1':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'G2':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'G3':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'G4':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3B', '9FM0 3C']);
                        break;
                    case 'G5':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3B', '9FM0 3C']);
                        break;
                    case 'G6':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3B', '9FM0 3C']);
                        break;
                    case 'G7':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3C']);
                        break;
                    case 'G8':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3B', '9FM0 3C']);
                        break;
                    case 'G9':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3B', '9FM0 3C']);
                        break;

                    // H0 - H3, J0, K0
                    case 'H0':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3C', '9FM0 3D']);
                        break;
                    case 'H1':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'H2':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'H3':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3A', '9FM0 3B']);
                        break;
                    case 'J0':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3C', '9FM0 4C']);
                        break;
                    case 'K0':
                        $query->whereIn('subjectCode', ['9FM0 01', '9FM0 02', '9FM0 3D', '9FM0 4D']);
                        break;
                }

                return $query;
        }
         if (in_array($subjectCode, ['9GN0', '9GN0 01', '9GN0 02', '9GN0 03'], true) && empty($optCode)) {
            $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

            switch ($cleanOptCode) {
                case 'A':
                    $query->whereIn('subjectCode', ['9GN0 01', '9GN0 02', '9GN0 03']);
                    break;

                case 'B':
                    $query->whereIn('subjectCode', ['9GN0 01', '9GN0 02', '9GN0 03']);
                    break;
            }

            return $query;
        }

        if (in_array($subjectCode, ['9GN0', '9GN0 01', '9GN0 02', '9GN0 03'], true) && !empty($optCode)) {
            $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

            switch ($cleanOptCode) {
                case 'A':
                    $query->whereIn('subjectCode', ['9GN0 01', '9GN0 02', '9GN0 03']);
                    break;

                case 'B':
                    $query->whereIn('subjectCode', ['9GN0 01', '9GN0 02', '9GN0 03']);
                    break;
            }

            return $query;
        }

        // ── Pearson A Level History (9HI0) ───────────────────────────────────
        // All option codes (A0–A9, B0–B9, ... H0–H6) share the same 3 DB papers.
        // The route letter (A–H) determines Paper 1 & Paper 2 topic, but the DB
        // subject codes are identical for every combination — only the student's
        // history_paper2 selection distinguishes Paper 2 topic at display time.
        if (in_array($subjectCode, ['9HI0', '9HI0 1A-1H', '9HI0 2A-2H', '9HI0 30-39'], true)) {
            $query->whereIn('subjectCode', ['9HI0 1A-1H', '9HI0 2A-2H', '9HI0 30-39']);
            return $query;
        }

        switch ($subjectCode) {
            case '9AA0':
            case '9AA0 01':
            case '9AA0 02':
            case '9AA0 03':
                $query->whereIn('subjectCode', ['9AA0 01', '9AA0 02', '9AA0 03']);
                break;

            case '9BN0':
            case '9BN0 01':
            case '9BN0 02':
            case '9BN0 03':
                $query->whereIn('subjectCode', ['9BN0 01', '9BN0 02', '9BN0 03']);
                break;

            case '9BI0':
            case '9BI0 01':
            case '9BI0 02':
            case '9BI0 03':
                $query->whereIn('subjectCode', ['9BI0 01', '9BI0 02', '9BI0 03']);
                break;

            case '9CH0':
            case '9CH0 01':
            case '9CH0 02':
            case '9CH0 03':
                $query->whereIn('subjectCode', ['9CH0 01', '9CH0 02', '9CH0 03']);
                break;    
            
            case '9EC0':
            case '9EC0 01':
            case '9EC0 02':
            case '9EC0 03':
                $query->whereIn('subjectCode', ['9EC0 01', '9EC0 02', '9EC0 03']);
                break;

            case '9EB0':
            case '9EB0 01':
            case '9EB0 02':
            case '9EB0 03':
                $query->whereIn('subjectCode', ['9EB0 01', '9EB0 02', '9EB0 03']);
                break;

            case '9EN0':
            case '9EN0 01':
            case '9EN0 02':
            case '9EN0 03':
            case '9EN0 04':
                $query->whereIn('subjectCode', ['9EN0 01', '9EN0 02', '9EN0 03', '9EN0 04']);
                break;

            case '9EL0':
            case '9EL0 01':
            case '9EL0 02':
            case '9EL0 03':
                $query->whereIn('subjectCode', ['9EL0 01', '9EL0 02', '9EL0 03']);
                break;

            case '9ET0':
            case '9ET0 01':
            case '9ET0 02':
            case '9ET0 03':
            case '9ET0 04':
                $query->whereIn('subjectCode', ['9ET0 01', '9ET0 02', '9ET0 03', '9ET0 04']);
                break;

            case '9GK0':
            case '9GK0 01':
            case '9GK0 02':
            case '9GK0 03':
                $query->whereIn('subjectCode', ['9GK0 01', '9GK0 02', '9GK0 03']);
                break;

            case '9GU0':
            case '9GU0 01':
            case '9GU0 02':
            case '9GU0 03':
                $query->whereIn('subjectCode', ['9GU0 01', '9GU0 02', '9GU0 03']);
                break;

            case '9IN0':
            case '9IN0 01':
            case '9IN0 02':
            case '9IN0 03':
                $query->whereIn('subjectCode', ['9IN0 01', '9IN0 02', '9IN0 03']);
                break;

            case '9JA0':
            case '9JA0 01':
            case '9JA0 02':
            case '9JA0 03':
                $query->whereIn('subjectCode', ['9JA0 01', '9JA0 02', '9JA0 03']);
                break;

            case '9MA0':
            case '9MA0 01':
            case '9MA0 02':
            case '9MA0 03':
            case '9MA0 31':
            case '9MA0 32':
                $query->whereIn('subjectCode', ['9MA0 01', '9MA0 02', '9MA0 03', '9MA0 31', '9MA0 32']);
                break;

            case '9PN0':
            case '9PN0 01':
            case '9PN0 02':
            case '9PN0 03':
                $query->whereIn('subjectCode', ['9PN0 01', '9PN0 02', '9PN0 03']);
                break;

            case '9PH0':
            case '9PH0 01':
            case '9PH0 02':
            case '9PH0 03':
                $query->whereIn('subjectCode', ['9PH0 01', '9PH0 02', '9PH0 03']);
                break;

            // case '9PG0':
            // case '9PG0 01':
            // case '9PG0 02':
            //     $query->whereIn('subjectCode', ['9PG0 01', '9PG0 02']);
            //     break;

            case '9PS0':
            case '9PS0 01':
            case '9PS0 02':
            case '9PS0 03':
                $query->whereIn('subjectCode', ['9PS0 01', '9PS0 02', '9PS0 03']);
            break;

            case '9PG0':
            case '9PG0 01':
            case '9PG0 02':
            case '9PG0 03':
                $query->whereIn('subjectCode', ['9PG0 01', '9PG0 02', '9PG0 03']);
                break;

            case '9PS0':
            case '9PS0 01':
            case '9PS0 02':
            case '9PS0 03':
                $query->whereIn('subjectCode', ['9PS0 01', '9PS0 02', '9PS0 03']);
                break;

            case '9RU0':
            case '9RU0 01':
            case '9RU0 02':
            case '9RU0 03':
                $query->whereIn('subjectCode', ['9RU0 01', '9RU0 02', '9RU0 03']);
                break;

            case '9ST0':
            case '9ST0 01':
            case '9ST0 02':
            case '9ST0 03':
                $query->whereIn('subjectCode', ['9ST0 01', '9ST0 02', '9ST0 03']);
                break;

            case '9TU0':
            case '9TU0 01':
            case '9TU0 02':
            case '9TU0 03':
                $query->whereIn('subjectCode', ['9TU0 01', '9TU0 02', '9TU0 03']);
                break;

            case '9UR0':
            case '9UR0 01':
            case '9UR0 02':
            case '9UR0 03':
                $query->whereIn('subjectCode', ['9UR0 01', '9UR0 02', '9UR0 03']);
                break;

            case '9BS0':
            case '9BS0 01':
            case '9BS0 02':
            case '9BS0 03':
                $query->whereIn('subjectCode', ['9BS0 01', '9BS0 02', '9BS0 03']);
                break;

            case '9DT0':
            case '9DT0 01':
                $query->whereIn('subjectCode', ['9DT0 01']);
                break;

            case '9DR0':
            case '9DR0 03':
                $query->whereIn('subjectCode', ['9DR0 03']);
                break;

            case '9GE0':
            case '9GE0 01':
            case '9GE0 02':
            case '9GE0 03':
                $query->whereIn('subjectCode', ['9GE0 01', '9GE0 02', '9GE0 03']);
                break;

            case '9MU0':
            case '9MU0 03':
                $query->whereIn('subjectCode', ['9MU0 03']);
                break;

            case '9MT0':
            case '9MT0 03':
            case '9MT0 04':
                $query->whereIn('subjectCode', ['9MT0 03', '9MT0 04']);
                break;
                
            case '9PE0':
            case '9PE0 01':
            case '9PE0 02':
                $query->whereIn('subjectCode', ['9PE0 01', '9PE0 02']);
                break;

            default:
                $query->where('subjectCode', $subjectCode);
                break;
        }

        return $query;
    }
}
