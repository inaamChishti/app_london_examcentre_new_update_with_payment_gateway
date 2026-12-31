<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;

class CIE_IGCSE_9_1
{
    /**
     * Apply subject-code-based paper filtering for Cambridge IGCSE (9–1) subjects.
     *
     * @param  Builder     $query
     * @param  string      $subjectCode  Full subject code from the request (e.g. "0970")
     * @param  string|null $optCode      Option code from the request (e.g. "0970BX" or "BX")
     * @return Builder
     */
    public static function apply(Builder $query, string $subjectCode, ?string $optCode = null): Builder
    {
        // dd($subjectCode, $optCode);

        // Normalise the raw opt code:
        //   "0985AX"  → strip leading 4-digit subject prefix → "AX"
        //   "0985/AX" → strip everything up to and including last "/" → "AX"
        //   "AX"      → already clean → "AX"
        $cleanOptCode = '';
        if (!empty($optCode)) {
            $raw = strtoupper(trim($optCode));
            // Strip leading 4-digit numeric prefix (e.g. "0985AX" → "AX")
            $raw = preg_replace('/^\d{4}/', '', $raw);
            // Strip everything up to and including last "/" (e.g. "0985/AX" → "AX")
            if (str_contains($raw, '/')) {
                $raw = substr($raw, strrpos($raw, '/') + 1);
            }
            $cleanOptCode = trim($raw);
        }

        // ── Biology (0970) ────────────────────────────────────────────────────
        if (in_array($subjectCode, [
            '0970',
            '0970/11', '0970/21',
            '0970/31', '0970/41',
            '0970/51', '0970/61',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'BX':
                    $query->whereIn('subjectCode', ['0970/21', '0970/41', '0970/51']);
                    break;

                case 'CX':
                    $query->whereIn('subjectCode', ['0970/21', '0970/41', '0970/61']);
                    break;

                case 'FX':
                    $query->whereIn('subjectCode', ['0970/11', '0970/31', '0970/51']);
                    break;

                case 'GX':
                    $query->whereIn('subjectCode', ['0970/11', '0970/31', '0970/61']);
                    break;
            }

            return $query;
        }

        // ── Chemistry (0971) ──────────────────────────────────────────────────
        if (in_array($subjectCode, [
            '0971',
            '0971/11', '0971/21',
            '0971/31', '0971/41',
            '0971/51', '0971/61',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'BX':
                    $query->whereIn('subjectCode', ['0971/21', '0971/41', '0971/51']);
                    break;

                case 'CX':
                    $query->whereIn('subjectCode', ['0971/21', '0971/41', '0971/61']);
                    break;

                case 'FX':
                    $query->whereIn('subjectCode', ['0971/11', '0971/31', '0971/51']);
                    break;

                case 'GX':
                    $query->whereIn('subjectCode', ['0971/11', '0971/31', '0971/61']);
                    break;
            }

            return $query;
        }

        // ── Co-ordinated Sciences Double Award (0973) ─────────────────────────
        if (in_array($subjectCode, [
            '0973',
            '0973/11', '0973/21',
            '0973/31', '0973/41',
            '0973/51', '0973/61',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'BX':
                    $query->whereIn('subjectCode', ['0973/21', '0973/41', '0973/51']);
                    break;

                case 'CX':
                    $query->whereIn('subjectCode', ['0973/21', '0973/41', '0973/61']);
                    break;

                case 'FX':
                    $query->whereIn('subjectCode', ['0973/11', '0973/31', '0973/51']);
                    break;

                case 'GX':
                    $query->whereIn('subjectCode', ['0973/11', '0973/31', '0973/61']);
                    break;
            }

            return $query;
        }

        // ── English as a Second Language - Count-in Speaking (0991) ──────────
        if (in_array($subjectCode, [
            '0991',
            '0991/11', '0991/21',
            '0991/31', '0991/81', '0991/91',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'AX':
                    $query->whereIn('subjectCode', ['0991/11', '0991/21', '0991/31']);
                    break;

                case 'BX':
                    $query->whereIn('subjectCode', ['0991/11', '0991/21', '0991/81']);
                    break;

                case 'CX':
                    $query->whereIn('subjectCode', ['0991/11', '0991/21', '0991/91']);
                    break;
            }

            return $query;
        }

        // ── English as a Second Language - Speaking Endorsement (0993) ───────
        if (in_array($subjectCode, [
            '0993',
            '0993/11', '0993/21',
            '0993/31', '0993/81', '0993/91',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'AX':
                    $query->whereIn('subjectCode', ['0993/11', '0993/21', '0993/31']);
                    break;

                case 'BX':
                    $query->whereIn('subjectCode', ['0993/11', '0993/21', '0993/81']);
                    break;

                case 'CX':
                    $query->whereIn('subjectCode', ['0993/11', '0993/21', '0993/91']);
                    break;
            }

            return $query;
        }

        // ── First Language English (0990) ─────────────────────────────────────
        if (in_array($subjectCode, [
            '0990',
            '0990/11', '0990/21',
            '0990/03', '0990/04',
            '0990/83', '0990/93',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'BR':
                    $query->whereIn('subjectCode', ['0990/11', '0990/21']);
                    break;

                case 'BX':
                    $query->whereIn('subjectCode', ['0990/11', '0990/21', '0990/04']);
                    break;

                case 'CR':
                    $query->whereIn('subjectCode', ['0990/11', '0990/83', '0990/93']);
                    break;

                case 'CX':
                    $query->whereIn('subjectCode', ['0990/11', '0990/04', '0990/83', '0990/93']);
                    break;
            }

            return $query;
        }

        // ── History (0977) ────────────────────────────────────────────────────
        if (in_array($subjectCode, [
            '0977',
            '0977/12', '0977/22', '0977/42',
            '0977/03', '0977/83', '0977/93',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'BY':
                    $query->whereIn('subjectCode', ['0977/12', '0977/22', '0977/42']);
                    break;

                case 'CY':
                    $query->whereIn('subjectCode', ['0977/12', '0977/22', '0977/83']);
                    break;

                case 'DY':
                    $query->whereIn('subjectCode', ['0977/12', '0977/22', '0977/93']);
                    break;
            }

            return $query;
        }

        // ── Information & Communication Technology (0983) ─────────────────────
        if (in_array($subjectCode, [
            '0983',
            '0983/12',
            '0983/21', '0983/22',
            '0983/31', '0983/32',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'AY':
                    $query->whereIn('subjectCode', ['0983/12', '0983/21', '0983/31']);
                    break;

                case 'BY':
                    $query->whereIn('subjectCode', ['0983/12', '0983/22', '0983/31']);
                    break;

                case 'CY':
                    $query->whereIn('subjectCode', ['0983/12', '0983/21', '0983/32']);
                    break;

                case 'DY':
                    $query->whereIn('subjectCode', ['0983/12', '0983/22', '0983/32']);
                    break;
            }

            return $query;
        }

        // ── Literature in English (0992) ──────────────────────────────────────
        if (in_array($subjectCode, [
            '0992',
            '0992/05',
            '0992/12', '0992/22',
            '0992/32', '0992/42',
            '0992/85',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'AY':
                    $query->whereIn('subjectCode', ['0992/12', '0992/22']);
                    break;

                case 'BY':
                    $query->whereIn('subjectCode', ['0992/12', '0992/32', '0992/42']);
                    break;

                case 'DY':
                    $query->whereIn('subjectCode', ['0992/12', '0992/32', '0992/85']);
                    break;
            }

            return $query;
        }

        // ── Mathematics (0980) ────────────────────────────────────────────────
        if (in_array($subjectCode, [
            '0980',
            '0980/12', '0980/22',
            '0980/32', '0980/42',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'AY':
                    $query->whereIn('subjectCode', ['0980/12', '0980/32']);
                    break;

                case 'BY':
                    $query->whereIn('subjectCode', ['0980/22', '0980/42']);
                    break;
            }

            return $query;
        }

        // ── Physical Education (0995) ─────────────────────────────────────────
        if (in_array($subjectCode, [
            '0995',
            '0995/02', '0995/12',
            '0995/82', '0995/92',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'BY':
                    $query->whereIn('subjectCode', ['0995/12', '0995/82']);
                    break;

                case 'CY':
                    $query->whereIn('subjectCode', ['0995/12', '0995/92']);
                    break;
            }

            return $query;
        }

        // ── Physics (0972) ────────────────────────────────────────────────────
        if (in_array($subjectCode, [
            '0972',
            '0972/11', '0972/21',
            '0972/31', '0972/41',
            '0972/51', '0972/61',
        ], true) && !empty($optCode)) {
            switch ($cleanOptCode) {
                case 'BX':
                    $query->whereIn('subjectCode', ['0972/21', '0972/41', '0972/51']);
                    break;

                case 'CX':
                    $query->whereIn('subjectCode', ['0972/21', '0972/41', '0972/61']);
                    break;

                case 'FX':
                    $query->whereIn('subjectCode', ['0972/11', '0972/31', '0972/51']);
                    break;

                case 'GX':
                    $query->whereIn('subjectCode', ['0972/11', '0972/31', '0972/61']);
                    break;
            }

            return $query;
        }

        // ── Subjects with no tier / single option code ─────────────────────────
        switch ($subjectCode) {

            // Accounting (0985) — AX
            case '0985':
            case '0985/11':
            case '0985/21':
                $query->whereIn('subjectCode', ['0985/11', '0985/21']);
                break;

            // Arabic (7180) — A
            case '7180':
            case '7180/01':
            case '7180/02':
                $query->whereIn('subjectCode', ['7180/01', '7180/02']);
                break;

            // Business (0774) — AX
            case '0774':
            case '0774/11':
            case '0774/21':
                $query->whereIn('subjectCode', ['0774/11', '0774/21']);
                break;

            // Computer Science (0984) — AX
            case '0984':
            case '0984/11':
            case '0984/21':
                $query->whereIn('subjectCode', ['0984/11', '0984/21']);
                break;

            // Economics (0987) — AX
            case '0987':
            case '0987/11':
            case '0987/21':
                $query->whereIn('subjectCode', ['0987/11', '0987/21']);
                break;

            // English as an Additional Language (0772) — X
            case '0772':
            case '0772/11':
            case '0772/21':
            case '0772/03':
            case '0772/41':
                $query->whereIn('subjectCode', ['0772/11', '0772/21', '0772/03', '0772/41']);
                break;

            // French (7156) — X
            case '7156':
            case '7156/11':
            case '7156/21':
            case '7156/03':
            case '7156/41':
                $query->whereIn('subjectCode', ['7156/11', '7156/21', '7156/03', '7156/41']);
                break;

            // German (7159) — Y
            case '7159':
            case '7159/12':
            case '7159/22':
            case '7159/03':
            case '7159/42':
                $query->whereIn('subjectCode', ['7159/12', '7159/22', '7159/03', '7159/42']);
                break;

            // Italian (7164) — Y
            case '7164':
            case '7164/12':
            case '7164/22':
            case '7164/03':
            case '7164/42':
                $query->whereIn('subjectCode', ['7164/12', '7164/22', '7164/03', '7164/42']);
                break;

            // Spanish (7160) — Y
            case '7160':
            case '7160/12':
            case '7160/22':
            case '7160/03':
            case '7160/42':
                $query->whereIn('subjectCode', ['7160/12', '7160/22', '7160/03', '7160/42']);
                break;

            default:
                $query->where('subjectCode', $subjectCode);
                break;
        }

        return $query;
    }
}
