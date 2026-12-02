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
