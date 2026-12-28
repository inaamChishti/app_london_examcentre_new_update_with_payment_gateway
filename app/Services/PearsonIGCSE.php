<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;

class PearsonIGCSE
{
    /**
     * Apply subject-code-based paper filtering for Pearson International GCSE subjects.
     *
     * @param  Builder     $query
     * @param  string      $subjectCode  Full subject code from the request (e.g. "4MA1F")
     * @param  string|null $optCode      Option code from the request
     * @return Builder
     */
    public static function apply(Builder $query, string $subjectCode, ?string $optCode = null): Builder
    {
        // dd($subjectCode, $optCode);
      if (in_array($subjectCode, ['4RS1', '4RS1 01', '4RS1 2A', '4RS1 2B', '4RS1 2C', '4RS1 2D', '4RS1 2E', '4RS1 2F'], true) && empty($optCode)) {
            $cleanOptCode = strtoupper(trim(str_contains($subjectCode, '/') ? substr($subjectCode, strrpos($subjectCode, '/') + 1) : $subjectCode));

            switch ($cleanOptCode) {
                case 'A':
                    $query->whereIn('subjectCode', ['4RS1 01', '4RS1 2A']);
                    break;

                case 'B':
                    $query->whereIn('subjectCode', ['4RS1 01', '4RS1 2B']);
                    break;

                case 'C':
                    $query->whereIn('subjectCode', ['4RS1 01', '4RS1 2C']);
                    break;

                case 'D':
                    $query->whereIn('subjectCode', ['4RS1 01', '4RS1 2D']);
                    break;

                case 'E':
                    $query->whereIn('subjectCode', ['4RS1 01', '4RS1 2E']);
                    break;

                case 'F':
                    $query->whereIn('subjectCode', ['4RS1 01', '4RS1 2F']);
                    break;
            }

            return $query;
        }

     if (in_array($subjectCode, ['4RS1', '4RS1 01', '4RS1 2A', '4RS1 2B', '4RS1 2C', '4RS1 2D', '4RS1 2E', '4RS1 2F'], true) && !empty($optCode)) {
            $cleanOptCode = strtoupper(trim(str_contains($optCode, '/') ? substr($optCode, strrpos($optCode, '/') + 1) : $optCode));

            switch ($cleanOptCode) {
                case 'A':
                    $query->whereIn('subjectCode', ['4RS1 01', '4RS1 2A']);
                    break;

                case 'B':
                    $query->whereIn('subjectCode', ['4RS1 01', '4RS1 2B']);
                    break;

                case 'C':
                    $query->whereIn('subjectCode', ['4RS1 01', '4RS1 2C']);
                    break;

                case 'D':
                    $query->whereIn('subjectCode', ['4RS1 01', '4RS1 2D']);
                    break;

                case 'E':
                    $query->whereIn('subjectCode', ['4RS1 01', '4RS1 2E']);
                    break;

                case 'F':
                    $query->whereIn('subjectCode', ['4RS1 01', '4RS1 2F']);
                    break;
            }

            return $query;
        }

      
                    
        switch ($subjectCode) {

        case '4SD0':
        case '4SD0 1B':
        case '4SD0 1C':
        case '4SD0 1P':
            $query->whereIn('subjectCode', ['4SD0 1B', '4SD0 1C', '4SD0 1P']);
            break;

        case '4PA1':
        case '4PA1 01':
        case '4PA1 02':
            $query->whereIn('subjectCode', ['4PA1 01', '4PA1 02']);
            break;

        case '4BS1':
        case '4BS1 01':
        case '4BS1 02':
            $query->whereIn('subjectCode', ['4BS1 01', '4BS1 02']);
            break;

            case '4CH1':
            case '4CH1 1C':
            case '4CH1 2C':
                $query->whereIn('subjectCode', ['4CH1 1C', '4CH1 2C']);
                break;


            case '4CN1':
            case '4CN1 01':
            case '4CN1 02':
                $query->whereIn('subjectCode', ['4CN1 01', '4CN1 02']);
                break;

            case '4AC1':
            case '4AC1 01':
            case '4AC1 02':
                $query->whereIn('subjectCode', ['4AC1 01', '4AC1 02']);
                break;

            case '4AA1':
            case '4AA1 01':
            case '4AA1 02':
                $query->whereIn('subjectCode', ['4AA1 01', '4AA1 02']);
                break;

            case '4BA0':
            case '4BA0 01':
                $query->whereIn('subjectCode', ['4BA0 01']);
                break;

            case '4BI1':
            case '4BI1 1B':
            case '4BI1 2B':
                $query->whereIn('subjectCode', ['4BI1 1B', '4BI1 2B']);
                break;
            
            case '4CM1':
            case '4CM1 01':
            case '4CM1 02':
                $query->whereIn('subjectCode', ['4CM1 01', '4CM1 02']);
                break;

            case '4WES1':
            case '4WES1 01':
                $query->whereIn('subjectCode', ['4WES1 01']);
                break;
            
            case '4WES3':
            case '4WES3 01':
                $query->whereIn('subjectCode', ['4WES3 01']);
                break;

            case '4TA1':
            case '4TA1 01':
                $query->whereIn('subjectCode', ['4TA1 01']);
                break;

            case '4SW1':
            case '4SW1 01':
            case '4SW1 02':
                $query->whereIn('subjectCode', ['4SW1 01', '4SW1 02']);
                break;

            case '4SP1':
            case '4SP1 01':
            case '4SP1 02':
                $query->whereIn('subjectCode', ['4SP1 01', '4SP1 02']);
                break;
            
            case '4SI1':
            case '4SI1 01':
                $query->whereIn('subjectCode', ['4SI1 01']);
                break;

            case '4SS0':
            case '4SS0 1B':
            case '4SS0 1C':
                $query->whereIn('subjectCode', ['4SS0 1B', '4SS0 1C']);
                break;

            // case '4PH1':
            // case '4PH1 1P':
            // case '4PH1 2P':
            //     $query->whereIn('subjectCode', ['4PH1 1P', '4PH1 2P']);
            //     break;
            
            case '4PH1':
            case '4PH1 1P':
            case '4PH1 2P':
                $query->whereIn('subjectCode', ['4PH1 1P', '4PH1 2P']);
                break;

            case '4MB1':
            case '4MB1 01':
            case '4MB1 02':
                $query->whereIn('subjectCode', ['4MB1 01', '4MB1 02']);
                break;
            
            case '4IS1':
            case '4IS1 01':
                $query->whereIn('subjectCode', ['4IS1 01']);
                break;

            case '4IT1':
            case '4IT1 01':
            case '4IT1 02':
                $query->whereIn('subjectCode', ['4IT1 01', '4IT1 02']);
                break;

            case '4HB1':
            case '4HB1 01':
            case '4HB1 02':
                $query->whereIn('subjectCode', ['4HB1 01', '4HB1 02']);
                break;
            
            case '4HI1':
            case '4HI1 01':
            case '4HI1 02':
                $query->whereIn('subjectCode', ['4HI1 01', '4HI1 02']);
                break;

            case '4GK1':
            case '4GK1 01':
            case '4GK1 02':
                $query->whereIn('subjectCode', ['4GK1 01', '4GK1 02']);
                break;

            case '4GL1':
            case '4GL1 01':
                $query->whereIn('subjectCode', ['4GL1 01']);
                break;
            
            case '4GN1':
            case '4GN1 01':
            case '4GN1 02':
                $query->whereIn('subjectCode', ['4GN1 01', '4GN1 02']);
                break;

            case '4GE1':
            case '4GE1 01':
            case '4GE1 02':
                $query->whereIn('subjectCode', ['4GE1 01', '4GE1 02']);
                break;
            
            case '4PM1':
            case '4PM1 01':
            case '4PM1 02':
                $query->whereIn('subjectCode', ['4PM1 01', '4PM1 02']);
                break;

            // case '4ET1':
            // case '4ET1 01':
            // case '4ET1 02':
            //     $query->whereIn('subjectCode', ['4ET1 01', '4ET1 02']);
            //     break;

            case '4FR1':
            case '4FR1 01':
            case '4FR1 02':
                $query->whereIn('subjectCode', ['4FR1 01', '4FR1 02']);
                break;
            
            case '4ET1':
            case '4ET1 01':
            case '4ET1 02':
                $query->whereIn('subjectCode', ['4ET1 01', '4ET1 02']);
                break;

            case '4EB1':
            case '4EB1 01':
                $query->whereIn('subjectCode', ['4EB1 01']);
                break;

            case '4EA1':
            case '4EA1 01':
            case '4EA1 02':
                $query->whereIn('subjectCode', ['4EA1 01', '4EA1 02']);
                break;
            
            case '4EC1':
            case '4EC1 01':
            case '4EC1 02':
                $query->whereIn('subjectCode', ['4EC1 01', '4EC1 02']);
                break;

            case '4CP0':
            case '4CP0 01':
            case '4CP0 02':
                $query->whereIn('subjectCode', ['4CP0 01', '4CP0 02']);
                break;

          
            case '4MA1F':
            case '4MA1 1F':
            case '4MA1 2F':
                $query->whereIn('subjectCode', ['4MA1 1F', '4MA1 2F']);
                break;

           
            case '4MA1H':
            case '4MA1 1H':
            case '4MA1 2H':
                $query->whereIn('subjectCode', ['4MA1 1H', '4MA1 2H']);
                break;
         

            default:
                $query->where('subjectCode', $subjectCode);
                break;
        }

        return $query;
    }
}
