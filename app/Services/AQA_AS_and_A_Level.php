<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;

class AQA_AS_and_A_Level
{
    public static function applyALevel(Builder $query, string $subjectCode, ?string $optCode = null): Builder
    {
        // dd($subjectCode,$optCode);

       
       if (explode('/', $subjectCode)[0] === '7517' && !empty($optCode)) {
            // dd('');
            switch ($optCode) {
                case '7517/1A':
                    $query->whereIn('subjectCode', ['7517/1A', '7517/2', '7517/C']);
                    break;

                case '7517/1B':
                    $query->whereIn('subjectCode', ['7517/1B', '7517/2', '7517/C']); 
                    break;

                case '7517/1D':
                    $query->whereIn('subjectCode', ['7517/1D', '7517/2', '7517/C']);
                    break;

                case '7517/1E':
                    $query->whereIn('subjectCode', ['7517/1E', '7517/2', '7517/C']); 
                    break;
            }

            return $query;
        }


       if (trim(explode('/', $subjectCode)[0]) === '7408' && !empty($optCode)) {
            switch ($optCode) {
                case '7408A':
                    $query->whereIn('subjectCode', ['7408/1', '7408/2', '7408/3A']); // Astrophysics
                    break;

                case '7408B':
                    $query->whereIn('subjectCode', ['7408/1', '7408/2', '7408/3B']); // Medical physics[cite: 9]
                    break;

                case '7408C':
                    $query->whereIn('subjectCode', ['7408/1', '7408/2', '7408/3C']); // Engineering physics[cite: 9]
                    break;

                case '7408D':
                    $query->whereIn('subjectCode', ['7408/1', '7408/2', '7408/3D']); // Turning points in physics[cite: 9]
                    break;

                case '7408E':
                    $query->whereIn('subjectCode', ['7408/1', '7408/2', '7408/3E']); // Electronics[cite: 9]
                    break;
            }

            return $query;
        }
       if (trim(explode('/', $subjectCode)[0]) === '7062' && !empty($optCode)) {
            switch ($optCode) {
                case '7062A':
                    $query->whereIn('subjectCode', ['7062/1', '7062/2A']); // Buddhism[cite: 2]
                    break;

                case '7062B':
                    $query->whereIn('subjectCode', ['7062/1', '7062/2B']); // Christianity[cite: 2]
                    break;

                case '7062C':
                    $query->whereIn('subjectCode', ['7062/1', '7062/2C']); // Hinduism[cite: 2]
                    break;

                case '7062D':
                    $query->whereIn('subjectCode', ['7062/1', '7062/2D']); // Islam[cite: 2]
                    break;

                case '7062E':
                    $query->whereIn('subjectCode', ['7062/1', '7062/2E']); // Judaism[cite: 2]
                    break;
            }

            return $query;
        }
       

        if (trim(explode('/', $subjectCode)[0]) === '7712' && !empty($optCode)) {
            switch ($optCode) {
                case '7712A':
                    $query->whereIn('subjectCode', ['7712/1', '7712/2A', '7712/C']);
                    break;
                case '7712B':
                    $query->whereIn('subjectCode', ['7712/1', '7712/2B', '7712/C']);
                    break;
            }

            return $query;
        }


       if (explode('/', $subjectCode)[0] === '7717' && !empty($optCode)) {
                // dd($optCode);
                switch ($optCode) {
                    case '7717BA':
                        $query->whereIn('subjectCode', ['7717/1B', '7717/2A', '7717/C']);
                        break;

                    case '7717BB':
                        $query->whereIn('subjectCode', ['7717/1B', '7717/2B', '7717/C']);
                        break;
                }

                return $query;
            }


           if (trim(explode('/', $subjectCode)[0]) === '7367' && !empty($optCode)) {
                switch ($optCode) {
                    case '7367DS':
                        $query->whereIn('subjectCode', ['7367/1', '7367/2', '7367/3D', '7367/3S']); // Discrete + Statistics[cite: 1]
                        break;

                    case '7367SM':
                        $query->whereIn('subjectCode', ['7367/1', '7367/2', '7367/3S', '7367/3M']); // Statistics + Mechanics[cite: 1]
                        break;

                    case '7367MD':
                        $query->whereIn('subjectCode', ['7367/1', '7367/2', '7367/3M', '7367/3D']); // Mechanics + Discrete[cite: 1]
                        break;
                }

                return $query;
            }

            if ($subjectCode === '7042' && !empty($optCode)) {
                    // dd($optCode);
                    switch ($optCode) {
                        // 2A
                        case '7042AA':
                            $query->whereIn('subjectCode', ['7042/1A', '7042/2A', '7042/C']); // Paper 1 A | Paper 2 A
                            break;
                        case '7042BA':
                            $query->whereIn('subjectCode', ['7042/1B', '7042/2A', '7042/C']); // Paper 1 B | Paper 2 A[cite: 7]
                            break;
                        case '7042EA':
                            $query->whereIn('subjectCode', ['7042/1E', '7042/2A', '7042/C']); // Paper 1 E | Paper 2 A[cite: 7]
                            break;
                        case '7042HA':
                            $query->whereIn('subjectCode', ['7042/1H', '7042/2A', '7042/C']); // Paper 1 H | Paper 2 A[cite: 7]
                            break;
                        case '7042KA':
                            $query->whereIn('subjectCode', ['7042/1K', '7042/2A', '7042/C']); // Paper 1 K | Paper 2 A[cite: 7]
                            break;
                        case '7042LA':
                            $query->whereIn('subjectCode', ['7042/1L', '7042/2A', '7042/C']); // Paper 1 L | Paper 2 A[cite: 7]
                            break;

                        // 2B
                        case '7042AB':
                            $query->whereIn('subjectCode', ['7042/1A', '7042/2B', '7042/C']); // Paper 1 A | Paper 2 B[cite: 7]
                            break;
                        case '7042BB':
                            $query->whereIn('subjectCode', ['7042/1B', '7042/2B', '7042/C']); // Paper 1 B | Paper 2 B[cite: 7]
                            break;
                        case '7042EB':
                            $query->whereIn('subjectCode', ['7042/1E', '7042/2B', '7042/C']); // Paper 1 E | Paper 2 B[cite: 7]
                            break;
                        case '7042HB':
                            $query->whereIn('subjectCode', ['7042/1H', '7042/2B', '7042/C']); // Paper 1 H | Paper 2 B[cite: 7]
                            break;
                        case '7042KB':
                            $query->whereIn('subjectCode', ['7042/1K', '7042/2B', '7042/C']); // Paper 1 K | Paper 2 B[cite: 7]
                            break;
                        case '7042LB':
                            $query->whereIn('subjectCode', ['7042/1L', '7042/2B', '7042/C']); // Paper 1 L | Paper 2 B[cite: 7]
                            break;

                        // 2C
                        case '7042DC':
                            $query->whereIn('subjectCode', ['7042/1D', '7042/2C', '7042/C']); // Paper 1 D | Paper 2 C[cite: 7]
                            break;
                        case '7042FC':
                            $query->whereIn('subjectCode', ['7042/1F', '7042/2C', '7042/C']); // Paper 1 F | Paper 2 C[cite: 7]
                            break;
                        case '7042GC':
                            $query->whereIn('subjectCode', ['7042/1G', '7042/2C', '7042/C']); // Paper 1 G | Paper 2 C[cite: 7]
                            break;
                        case '7042JC':
                            $query->whereIn('subjectCode', ['7042/1J', '7042/2C', '7042/C']); // Paper 1 J | Paper 2 C[cite: 7]
                            break;

                        // 2D
                        case '7042AD':
                            $query->whereIn('subjectCode', ['7042/1A', '7042/2D', '7042/C']); // Paper 1 A | Paper 2 D[cite: 7]
                            break;
                        case '7042BD':
                            $query->whereIn('subjectCode', ['7042/1B', '7042/2D', '7042/C']); // Paper 1 B | Paper 2 D[cite: 7]
                            break;
                        case '7042ED':
                            $query->whereIn('subjectCode', ['7042/1E', '7042/2D', '7042/C']); // Paper 1 E | Paper 2 D[cite: 7]
                            break;
                        case '7042HD':
                            $query->whereIn('subjectCode', ['7042/1H', '7042/2D', '7042/C']); // Paper 1 H | Paper 2 D[cite: 7]
                            break;
                        case '7042KD':
                            $query->whereIn('subjectCode', ['7042/1K', '7042/2D', '7042/C']); // Paper 1 K | Paper 2 D[cite: 7]
                            break;
                        case '7042LD':
                            $query->whereIn('subjectCode', ['7042/1L', '7042/2D', '7042/C']); // Paper 1 L | Paper 2 D[cite: 7]
                            break;

                        // 2E
                        case '7042AE':
                            $query->whereIn('subjectCode', ['7042/1A', '7042/2E', '7042/C']); // Paper 1 A | Paper 2 E[cite: 7]
                            break;
                        case '7042BE':
                            $query->whereIn('subjectCode', ['7042/1B', '7042/2E', '7042/C']); // Paper 1 B | Paper 2 E[cite: 7]
                            break;
                        case '7042EE':
                            $query->whereIn('subjectCode', ['7042/1E', '7042/2E', '7042/C']); // Paper 1 E | Paper 2 E[cite: 7]
                            break;
                        case '7042HE':
                            $query->whereIn('subjectCode', ['7042/1H', '7042/2E', '7042/C']); // Paper 1 H | Paper 2 E[cite: 7]
                            break;
                        case '7042KE':
                            $query->whereIn('subjectCode', ['7042/1K', '7042/2E', '7042/C']); // Paper 1 K | Paper 2 E[cite: 7]
                            break;
                        case '7042LE':
                            $query->whereIn('subjectCode', ['7042/1L', '7042/2E', '7042/C']); // Paper 1 L | Paper 2 E[cite: 7]
                            break;

                        // 2F
                        case '7042CF':
                            $query->whereIn('subjectCode', ['7042/1C', '7042/2F', '7042/C']); // Paper 1 C | Paper 2 F[cite: 7]
                            break;
                        case '7042FF':
                            $query->whereIn('subjectCode', ['7042/1F', '7042/2F', '7042/C']); // Paper 1 F | Paper 2 F[cite: 7]
                            break;
                        case '7042GF':
                            $query->whereIn('subjectCode', ['7042/1G', '7042/2F', '7042/C']); // Paper 1 G | Paper 2 F[cite: 7]
                            break;
                        case '7042JF':
                            $query->whereIn('subjectCode', ['7042/1J', '7042/2F', '7042/C']); // Paper 1 J | Paper 2 F[cite: 7]
                            break;

                        // 2G
                        case '7042CG':
                            $query->whereIn('subjectCode', ['7042/1C', '7042/2G', '7042/C']); // Paper 1 C | Paper 2 G[cite: 7]
                            break;
                        case '7042DG':
                            $query->whereIn('subjectCode', ['7042/1D', '7042/2G', '7042/C']); // Paper 1 D | Paper 2 G[cite: 7]
                            break;
                        case '7042FG':
                            $query->whereIn('subjectCode', ['7042/1F', '7042/2G', '7042/C']); // Paper 1 F | Paper 2 G[cite: 7]
                            break;
                        case '7042GG':
                            $query->whereIn('subjectCode', ['7042/1G', '7042/2G', '7042/C']); // Paper 1 G | Paper 2 G[cite: 7]
                            break;
                        case '7042JG':
                            $query->whereIn('subjectCode', ['7042/1J', '7042/2G', '7042/C']); // Paper 1 J | Paper 2 G[cite: 7]
                            break;

                        // 2H
                        case '7042CH':
                            $query->whereIn('subjectCode', ['7042/1C', '7042/2H', '7042/C']); // Paper 1 C | Paper 2 H[cite: 7]
                            break;
                        case '7042DH':
                            $query->whereIn('subjectCode', ['7042/1D', '7042/2H', '7042/C']); // Paper 1 D | Paper 2 H[cite: 7]
                            break;
                        case '7042FH':
                            $query->whereIn('subjectCode', ['7042/1F', '7042/2H', '7042/C']); // Paper 1 F | Paper 2 H[cite: 7]
                            break;
                        case '7042GH':
                            $query->whereIn('subjectCode', ['7042/1G', '7042/2H', '7042/C']); // Paper 1 G | Paper 2 H[cite: 7]
                            break;
                        case '7042JH':
                            $query->whereIn('subjectCode', ['7042/1J', '7042/2H', '7042/C']); // Paper 1 J | Paper 2 H[cite: 7]
                            break;

                        // 2J
                        case '7042CJ':
                            $query->whereIn('subjectCode', ['7042/1C', '7042/2J', '7042/C']); // Paper 1 C | Paper 2 J[cite: 7]
                            break;
                        case '7042DJ':
                            $query->whereIn('subjectCode', ['7042/1D', '7042/2J', '7042/C']); // Paper 1 D | Paper 2 J[cite: 7]
                            break;
                        case '7042FJ':
                            $query->whereIn('subjectCode', ['7042/1F', '7042/2J', '7042/C']); // Paper 1 F | Paper 2 J[cite: 7]
                            break;
                        case '7042GJ':
                            $query->whereIn('subjectCode', ['7042/1G', '7042/2J', '7042/C']); // Paper 1 G | Paper 2 J[cite: 7]
                            break;
                        case '7042JJ':
                            $query->whereIn('subjectCode', ['7042/1J', '7042/2J', '7042/C']); // Paper 1 J | Paper 2 J[cite: 7]
                            break;

                        // 2K
                        case '7042CK':
                            $query->whereIn('subjectCode', ['7042/1C', '7042/2K', '7042/C']); // Paper 1 C | Paper 2 K[cite: 7]
                            break;
                        case '7042DK':
                            $query->whereIn('subjectCode', ['7042/1D', '7042/2K', '7042/C']); // Paper 1 D | Paper 2 K[cite: 7]
                            break;
                        case '7042FK':
                            $query->whereIn('subjectCode', ['7042/1F', '7042/2K', '7042/C']); // Paper 1 F | Paper 2 K[cite: 7]
                            break;
                        case '7042GK':
                            $query->whereIn('subjectCode', ['7042/1G', '7042/2K', '7042/C']); // Paper 1 G | Paper 2 K[cite: 7]
                            break;
                        case '7042JK':
                            $query->whereIn('subjectCode', ['7042/1J', '7042/2K', '7042/C']); // Paper 1 J | Paper 2 K[cite: 7]
                            break;

                        // 2L
                        case '7042CL':
                            $query->whereIn('subjectCode', ['7042/1C', '7042/2L', '7042/C']); // Paper 1 C | Paper 2 L[cite: 7]
                            break;
                        case '7042DL':
                            $query->whereIn('subjectCode', ['7042/1D', '7042/2L', '7042/C']); // Paper 1 D | Paper 2 L[cite: 7]
                            break;
                        case '7042FL':
                            $query->whereIn('subjectCode', ['7042/1F', '7042/2L', '7042/C']); // Paper 1 F | Paper 2 L[cite: 7]
                            break;
                        case '7042GL':
                            $query->whereIn('subjectCode', ['7042/1G', '7042/2L', '7042/C']); // Paper 1 G | Paper 2 L[cite: 7]
                            break;
                        case '7042JL':
                            $query->whereIn('subjectCode', ['7042/1J', '7042/2L', '7042/C']); // Paper 1 J | Paper 2 L[cite: 7]
                            break;

                        // 2M
                        case '7042AM':
                            $query->whereIn('subjectCode', ['7042/1A', '7042/2M', '7042/C']); // Paper 1 A | Paper 2 M[cite: 7]
                            break;
                        case '7042BM':
                            $query->whereIn('subjectCode', ['7042/1B', '7042/2M', '7042/C']); // Paper 1 B | Paper 2 M[cite: 7]
                            break;
                        case '7042EM':
                            $query->whereIn('subjectCode', ['7042/1E', '7042/2M', '7042/C']); // Paper 1 E | Paper 2 M[cite: 7]
                            break;
                        case '7042HM':
                            $query->whereIn('subjectCode', ['7042/1H', '7042/2M', '7042/C']); // Paper 1 H | Paper 2 M[cite: 7]
                            break;
                        case '7042KM':
                            $query->whereIn('subjectCode', ['7042/1K', '7042/2M', '7042/C']); // Paper 1 K | Paper 2 M[cite: 7]
                            break;
                        case '7042LM':
                            $query->whereIn('subjectCode', ['7042/1L', '7042/2M', '7042/C']); // Paper 1 L | Paper 2 M[cite: 7]
                            break;

                        // 2N
                        case '7042CN':
                            $query->whereIn('subjectCode', ['7042/1C', '7042/2N', '7042/C']); // Paper 1 C | Paper 2 N[cite: 7]
                            break;
                        case '7042DN':
                            $query->whereIn('subjectCode', ['7042/1D', '7042/2N', '7042/C']); // Paper 1 D | Paper 2 N[cite: 7]
                            break;
                        case '7042FN':
                            $query->whereIn('subjectCode', ['7042/1F', '7042/2N', '7042/C']); // Paper 1 F | Paper 2 N[cite: 7]
                            break;
                        case '7042GN':
                            $query->whereIn('subjectCode', ['7042/1G', '7042/2N', '7042/C']); // Paper 1 G | Paper 2 N[cite: 7]
                            break;
                        case '7042JN':
                            $query->whereIn('subjectCode', ['7042/1J', '7042/2N', '7042/C']); // Paper 1 J | Paper 2 N[cite: 7]
                            break;

                        // 2O
                        case '7042CO':
                            $query->whereIn('subjectCode', ['7042/1C', '7042/2O', '7042/C']); // Paper 1 C | Paper 2 O[cite: 7]
                            break;
                        case '7042DO':
                            $query->whereIn('subjectCode', ['7042/1D', '7042/2O', '7042/C']); // Paper 1 D | Paper 2 O[cite: 7]
                            break;
                        case '7042FO':
                            $query->whereIn('subjectCode', ['7042/1F', '7042/2O', '7042/C']); // Paper 1 F | Paper 2 O[cite: 7]
                            break;
                        case '7042GO':
                            $query->whereIn('subjectCode', ['7042/1G', '7042/2O', '7042/C']); // Paper 1 G | Paper 2 O[cite: 7]
                            break;
                        case '7042JO':
                            $query->whereIn('subjectCode', ['7042/1J', '7042/2O', '7042/C']); // Paper 1 J | Paper 2 O[cite: 7]
                            break;

                        // 2P
                        case '7042CP':
                            $query->whereIn('subjectCode', ['7042/1C', '7042/2P', '7042/C']); // Paper 1 C | Paper 2 P[cite: 7]
                            break;
                        case '7042DP':
                            $query->whereIn('subjectCode', ['7042/1D', '7042/2P', '7042/C']); // Paper 1 D | Paper 2 P[cite: 7]
                            break;
                        case '7042FP':
                            $query->whereIn('subjectCode', ['7042/1F', '7042/2P', '7042/C']); // Paper 1 F | Paper 2 P[cite: 7]
                            break;
                        case '7042GP':
                            $query->whereIn('subjectCode', ['7042/1G', '7042/2P', '7042/C']); // Paper 1 G | Paper 2 P[cite: 7]
                            break;
                        case '7042JP':
                            $query->whereIn('subjectCode', ['7042/1J', '7042/2P', '7042/C']); // Paper 1 J | Paper 2 P[cite: 7]
                            break;

                        // 2Q
                        case '7042CQ':
                            $query->whereIn('subjectCode', ['7042/1C', '7042/2Q', '7042/C']); // Paper 1 C | Paper 2 Q[cite: 7]
                            break;
                        case '7042DQ':
                            $query->whereIn('subjectCode', ['7042/1D', '7042/2Q', '7042/C']); // Paper 1 D | Paper 2 Q[cite: 7]
                            break;
                        case '7042FQ':
                            $query->whereIn('subjectCode', ['7042/1F', '7042/2Q', '7042/C']); // Paper 1 F | Paper 2 Q[cite: 7]
                            break;
                        case '7042GQ':
                            $query->whereIn('subjectCode', ['7042/1G', '7042/2Q', '7042/C']); // Paper 1 G | Paper 2 Q[cite: 7]
                            break;
                        case '7042JQ':
                            $query->whereIn('subjectCode', ['7042/1J', '7042/2Q', '7042/C']); // Paper 1 J | Paper 2 Q[cite: 7]
                            break;

                        // 2R
                        case '7042CR':
                            $query->whereIn('subjectCode', ['7042/1C', '7042/2R', '7042/C']); // Paper 1 C | Paper 2 R[cite: 7]
                            break;
                        case '7042DR':
                            $query->whereIn('subjectCode', ['7042/1D', '7042/2R', '7042/C']); // Paper 1 D | Paper 2 R[cite: 7]
                            break;
                        case '7042FR':
                            $query->whereIn('subjectCode', ['7042/1F', '7042/2R', '7042/C']); // Paper 1 F | Paper 2 R[cite: 7]
                            break;
                        case '7042GR':
                            $query->whereIn('subjectCode', ['7042/1G', '7042/2R', '7042/C']); // Paper 1 G | Paper 2 R[cite: 7]
                            break;
                        case '7042JR':
                            $query->whereIn('subjectCode', ['7042/1J', '7042/2R', '7042/C']); // Paper 1 J | Paper 2 R[cite: 7]
                            break;

                        // 2S
                        case '7042AS':
                            $query->whereIn('subjectCode', ['7042/1A', '7042/2S', '7042/C']); // Paper 1 A | Paper 2 S[cite: 7]
                            break;
                        case '7042BS':
                            $query->whereIn('subjectCode', ['7042/1B', '7042/2S', '7042/C']); // Paper 1 B | Paper 2 S[cite: 7]
                            break;
                        case '7042ES':
                            $query->whereIn('subjectCode', ['7042/1E', '7042/2S', '7042/C']); // Paper 1 E | Paper 2 S[cite: 7]
                            break;
                        case '7042HS':
                            $query->whereIn('subjectCode', ['7042/1H', '7042/2S', '7042/C']); // Paper 1 H | Paper 2 S[cite: 7]
                            break;
                        case '7042KS':
                            $query->whereIn('subjectCode', ['7042/1K', '7042/2S', '7042/C']); // Paper 1 K | Paper 2 S[cite: 7]
                            break;
                        case '7042LS':
                            $query->whereIn('subjectCode', ['7042/1L', '7042/2S', '7042/C']); // Paper 1 L | Paper 2 S[cite: 7]
                            break;

                        // 2T
                        case '7042CT':
                            $query->whereIn('subjectCode', ['7042/1C', '7042/2T', '7042/C']); // Paper 1 C | Paper 2 T[cite: 7]
                            break;
                        case '7042DT':
                            $query->whereIn('subjectCode', ['7042/1D', '7042/2T', '7042/C']); // Paper 1 D | Paper 2 T[cite: 7]
                            break;
                        case '7042FT':
                            $query->whereIn('subjectCode', ['7042/1F', '7042/2T', '7042/C']); // Paper 1 F | Paper 2 T[cite: 7]
                            break;
                        case '7042GT':
                            $query->whereIn('subjectCode', ['7042/1G', '7042/2T', '7042/C']); // Paper 1 G | Paper 2 T[cite: 7]
                            break;
                        case '7042JT':
                            $query->whereIn('subjectCode', ['7042/1J', '7042/2T', '7042/C']); // Paper 1 J | Paper 2 T[cite: 7]
                            break;
                    }

                    return $query;
                }

            if (trim(explode('/', $subjectCode)[0]) === '7162' && !empty($optCode)) {
                    // dd($optCode);
                    switch ($optCode) {
                        case '7162A':
                            $query->whereIn('subjectCode', ['7162/1', '7162/2', '7162/3A']); // Option A: Contract
                            break;

                        case '7162B':
                            $query->whereIn('subjectCode', ['7162/1', '7162/2', '7162/3B']); // Option B: Human Rights
                            break;
                    }

                    return $query;
                }

        switch ($subjectCode) {
            case '7127':
            case '7127/1':
            case '7127/2':
                $query->whereIn('subjectCode', ['7127/1', '7127/2']);
                break;

            case '7637':
            case '7637/1':
            case '7637/2':
            case '7637/3':
                $query->whereIn('subjectCode', ['7637/1', '7637/2', '7637/3']);
                break;

            case '7677':
            case '7677/1':
            case '7677/2':
            case '7677/3':
                $query->whereIn('subjectCode', ['7677/1', '7677/2', '7677/3']);
                break;

            case '7402':
            case '7402/1':
            case '7402/2':
            case '7402/3':
            case '7402/C':
                $query->whereIn('subjectCode', ['7402/1', '7402/2', '7402/3', '7402/C']);
                break;
            
            case '7138':
            case '7138/1':
            case '7138/2':
            case '7138/3':
                $query->whereIn('subjectCode', ['7138/1', '7138/2', '7138/3']);
                break;

            case '7132':
            case '7132/1':
            case '7132/2':
            case '7132/3':
                $query->whereIn('subjectCode', ['7132/1', '7132/2', '7132/3']);
                break;


            case '7405':
            case '7405/1':
            case '7405/2':
            case '7405/3':
            case '7405/C':
                $query->whereIn('subjectCode', ['7405/1', '7405/2', '7405/3', '7405/C']);
                break;

            case '7237':
            case '7237/W':
            case '7237/X':
                $query->whereIn('subjectCode', ['7237/W', '7237/X']);
                break;
            
            case '7562':
            case '7562/1':
            case '7562/2':
            case '7562/C':
                $query->whereIn('subjectCode', ['7562/1', '7562/2', '7562/C']);
                break;

            case '7552':
            case '7552/1':
            case '7552/2':
            case '7552/C':
                $query->whereIn('subjectCode', ['7552/1', '7552/2', '7552/C']);
                break;

            case '7262':
            case '7262/C':
            case '7262/W':
            case '7262/X':
                $query->whereIn('subjectCode', ['7262/C', '7262/W', '7262/X']);
                break;

            case '7136':
            case '7136/1':
            case '7136/2':
            case '7136/3':
                $query->whereIn('subjectCode', ['7136/1', '7136/2', '7136/3']);
                break;

            case '7702':
            case '7702/1':
            case '7702/2':
            case '7702/C':
                $query->whereIn('subjectCode', ['7702/1', '7702/2', '7702/C']);
                break;

            case '7707':
            case '7707/1':
            case '7707/2':
            case '7707/C':
                $query->whereIn('subjectCode', ['7707/1', '7707/2', '7707/C']);
                break;

            case '7447':
            case '7447/1':
            case '7447/2':
                $query->whereIn('subjectCode', ['7447/1', '7447/2']);
                break;

            case '7652':
            case '7652/1':
            case '7652/2':
            case '7652/3T':
            case '7652/3V':
                $query->whereIn('subjectCode', ['7652/1', '7652/2', '7652/3T', '7652/3V']);
                break;

            case '7037':
            case '7037/1':
            case '7037/2':
            case '7037/C':
                $query->whereIn('subjectCode', ['7037/1', '7037/2', '7037/C']);
                break;
            
            case '7662':
            case '7662/1':
            case '7662/2':
            case '7662/3T':
            case '7662/3V':
                $query->whereIn('subjectCode', ['7662/1', '7662/2', '7662/3T', '7662/3V']);
                break;

            case '7677':
            case '7677/1':
            case '7677/2':
            case '7677/3':
                $query->whereIn('subjectCode', ['7677/1', '7677/2', '7677/3']);
                break;

            case '7357':
            case '7357/1':
            case '7357/2':
            case '7357/3':
                $query->whereIn('subjectCode', ['7357/1', '7357/2', '7357/3']);
                break;

            case '7572':
            case '7572/1':
            case '7572/2':
            case '7572/C':
                $query->whereIn('subjectCode', ['7572/1', '7572/2', '7572/C']);
                break;

            case '7672':
            case '7672/1':
            case '7672/2':
            case '7672/3':
                $query->whereIn('subjectCode', [
                    '7672/1',
                    '7672/2',
                    '7672/3',
                ]);
                break;

            case '7692':
            case '7692/1':
            case '7692/2':
            case '7692/3T':
            case '7692/3V':
                $query->whereIn('subjectCode', ['7692/1', '7692/2', '7692/3T', '7692/3V']);
                break;

            case '7192':
            case '7192/1':
            case '7192/2':
            case '7192/3':
                $query->whereIn('subjectCode', ['7192/1', '7192/2', '7192/3']);
                break;
            
            case '7182':
            case '7182/1':
            case '7182/2':
            case '7182/3':
                $query->whereIn('subjectCode', ['7182/1', '7182/2', '7182/3']);
                break;

            case '7152':
            case '7152/1':
            case '7152/2':
            case '7152/3':
                $query->whereIn('subjectCode', ['7152/1', '7152/2', '7152/3']);
                break;

            case '7687':
            case '7687/1':
            case '7687/2':
            case '7687/3':
                $query->whereIn('subjectCode', ['7687/1', '7687/2', '7687/3']);
                break;

            case '7172':
            case '7172/1':
            case '7172/2':
            case '7172/C':
                $query->whereIn('subjectCode', ['7172/1', '7172/2', '7172/C']);
                break;
            
            case '7172':
            case '7172/1':
            case '7172/2':
                $query->whereIn('subjectCode', ['7172/1', '7172/2']);
                break;
            
            case '7682':
            case '7682/1':
            case '7682/2':
            case '7682/3':
                $query->whereIn('subjectCode', ['7682/1', '7682/2', '7682/3']);
                break;

            case '7272':
            case '7272/W':
            case '7272/P':
            case '7272/C':
                $query->whereIn('subjectCode', ['7272/W', '7272/P', '7272/C']);
                break;

            case '7582':
            case '7582/1':
            case '7582/2':
            case '7582/C':
                $query->whereIn('subjectCode', ['7582/1', '7582/2', '7582/C']);
                break;
                        
            

            default:
            $query->where('subjectCode', $subjectCode);
            break;


        }

        return $query;

      
    }

    public static function applyASLevel(Builder $query, string $subjectCode, ?string $optCode = null): Builder
    { 
        // dd($subjectCode,$optCode);
        // if($subjectCode === '7131')
        //     {
        //         dd('');
        //     }

        if ($subjectCode === '7061' && !empty($optCode)) {
    // dd($optCode);
            switch ($optCode) {
                case '7061A':
                    $query->whereIn('subjectCode', ['7061/1', '7061/2A']); // Buddhism[cite: 5]
                    break;

                case '7061B':
                    $query->whereIn('subjectCode', ['7061/1', '7061/2B']); // Christianity[cite: 5]
                    break;

                case '7061C':
                    $query->whereIn('subjectCode', ['7061/1', '7061/2C']); // Hinduism[cite: 5]
                    break;

                case '7061D':
                    $query->whereIn('subjectCode', ['7061/1', '7061/2D']); // Islam[cite: 5]
                    break;

                case '7061E':
                    $query->whereIn('subjectCode', ['7061/1', '7061/2E']); // Judaism[cite: 5]
                    break;
            }

            return $query;
        }
        if ($subjectCode === '7366' && !empty($optCode)) {
            // dd($optCode);
            switch ($optCode) {
                case '7366DS':
                    $query->whereIn('subjectCode', ['7366/1', '7366/2D', '7366/2S']); // Discrete + Statistics
                    break;

                case '7366SM':
                    $query->whereIn('subjectCode', ['7366/1', '7366/2S', '7366/2M']); // Statistics + Mechanics[cite: 3]
                    break;

                case '7366MD':
                    $query->whereIn('subjectCode', ['7366/1', '7366/2M', '7366/2D']); // Mechanics + Discrete[cite: 3]
                    break;
            }
             return $query;
        }

        if ($subjectCode === '7041' && !empty($optCode)) {

                switch ($optCode) {
                    // 2A
                    case '7041AA':
                        $query->whereIn('subjectCode', ['7041/1A', '7041/2A']); // Paper 1 A | Paper 2 A
                        break;
                    case '7041HA':
                        $query->whereIn('subjectCode', ['7041/1H', '7041/2A']); // Paper 1 H | Paper 2 A[cite: 4]
                        break;
                    case '7041KA':
                        $query->whereIn('subjectCode', ['7041/1K', '7041/2A']); // Paper 1 K | Paper 2 A[cite: 4]
                        break;
                    case '7041LA':
                        $query->whereIn('subjectCode', ['7041/1L', '7041/2A']); // Paper 1 L | Paper 2 A[cite: 4]
                        break;

                    // 2B
                    case '7041AB':
                        $query->whereIn('subjectCode', ['7041/1A', '7041/2B']); // Paper 1 A | Paper 2 B[cite: 4]
                        break;
                    case '7041HB':
                        $query->whereIn('subjectCode', ['7041/1H', '7041/2B']); // Paper 1 H | Paper 2 B[cite: 4]
                        break;
                    case '7041KB':
                        $query->whereIn('subjectCode', ['7041/1K', '7041/2B']); // Paper 1 K | Paper 2 B[cite: 4]
                        break;
                    case '7041LB':
                        $query->whereIn('subjectCode', ['7041/1L', '7041/2B']); // Paper 1 L | Paper 2 B[cite: 4]
                        break;

                    // 2D
                    case '7041AD':
                        $query->whereIn('subjectCode', ['7041/1A', '7041/2D']); // Paper 1 A | Paper 2 D[cite: 4]
                        break;
                    case '7041HD':
                        $query->whereIn('subjectCode', ['7041/1H', '7041/2D']); // Paper 1 H | Paper 2 D[cite: 4]
                        break;
                    case '7041KD':
                        $query->whereIn('subjectCode', ['7041/1K', '7041/2D']); // Paper 1 K | Paper 2 D[cite: 4]
                        break;
                    case '7041LD':
                        $query->whereIn('subjectCode', ['7041/1L', '7041/2D']); // Paper 1 L | Paper 2 D[cite: 4]
                        break;

                    // 2E
                    case '7041AE':
                        $query->whereIn('subjectCode', ['7041/1A', '7041/2E']); // Paper 1 A | Paper 2 E[cite: 4]
                        break;
                    case '7041HE':
                        $query->whereIn('subjectCode', ['7041/1H', '7041/2E']); // Paper 1 H | Paper 2 E[cite: 4]
                        break;
                    case '7041KE':
                        $query->whereIn('subjectCode', ['7041/1K', '7041/2E']); // Paper 1 K | Paper 2 E[cite: 4]
                        break;
                    case '7041LE':
                        $query->whereIn('subjectCode', ['7041/1L', '7041/2E']); // Paper 1 L | Paper 2 E[cite: 4]
                        break;

                    // 2G
                    case '7041CG':
                        $query->whereIn('subjectCode', ['7041/1C', '7041/2G']); // Paper 1 C | Paper 2 G[cite: 4]
                        break;
                    case '7041DG':
                        $query->whereIn('subjectCode', ['7041/1D', '7041/2G']); // Paper 1 D | Paper 2 G[cite: 4]
                        break;
                    case '7041FG':
                        $query->whereIn('subjectCode', ['7041/1F', '7041/2G']); // Paper 1 F | Paper 2 G[cite: 4]
                        break;
                    case '7041GG':
                        $query->whereIn('subjectCode', ['7041/1G', '7041/2G']); // Paper 1 G | Paper 2 G[cite: 4]
                        break;
                    case '7041JG':
                        $query->whereIn('subjectCode', ['7041/1J', '7041/2G']); // Paper 1 J | Paper 2 G[cite: 4]
                        break;

                    // 2J
                    case '7041CJ':
                        $query->whereIn('subjectCode', ['7041/1C', '7041/2J']); // Paper 1 C | Paper 2 J[cite: 4]
                        break;
                    case '7041DJ':
                        $query->whereIn('subjectCode', ['7041/1D', '7041/2J']); // Paper 1 D | Paper 2 J[cite: 4]
                        break;
                    case '7041FJ':
                        $query->whereIn('subjectCode', ['7041/1F', '7041/2J']); // Paper 1 F | Paper 2 J[cite: 4]
                        break;
                    case '7041GJ':
                        $query->whereIn('subjectCode', ['7041/1G', '7041/2J']); // Paper 1 G | Paper 2 J[cite: 4]
                        break;
                    case '7041JJ':
                        $query->whereIn('subjectCode', ['7041/1J', '7041/2J']); // Paper 1 J | Paper 2 J[cite: 4]
                        break;

                    // 2L
                    case '7041CL':
                        $query->whereIn('subjectCode', ['7041/1C', '7041/2L']); // Paper 1 C | Paper 2 L[cite: 4]
                        break;
                    case '7041DL':
                        $query->whereIn('subjectCode', ['7041/1D', '7041/2L']); // Paper 1 D | Paper 2 L[cite: 4]
                        break;
                    case '7041FL':
                        $query->whereIn('subjectCode', ['7041/1F', '7041/2L']); // Paper 1 F | Paper 2 L[cite: 4]
                        break;
                    case '7041GL':
                        $query->whereIn('subjectCode', ['7041/1G', '7041/2L']); // Paper 1 G | Paper 2 L[cite: 4]
                        break;
                    case '7041JL':
                        $query->whereIn('subjectCode', ['7041/1J', '7041/2L']); // Paper 1 J | Paper 2 L[cite: 4]
                        break;

                    // 2M
                    case '7041AM':
                        $query->whereIn('subjectCode', ['7041/1A', '7041/2M']); // Paper 1 A | Paper 2 M[cite: 4]
                        break;
                    case '7041HM':
                        $query->whereIn('subjectCode', ['7041/1H', '7041/2M']); // Paper 1 H | Paper 2 M[cite: 4]
                        break;
                    case '7041KM':
                        $query->whereIn('subjectCode', ['7041/1K', '7041/2M']); // Paper 1 K | Paper 2 M[cite: 4]
                        break;
                    case '7041LM':
                        $query->whereIn('subjectCode', ['7041/1L', '7041/2M']); // Paper 1 L | Paper 2 M[cite: 4]
                        break;

                    // 2N
                    case '7041CN':
                        $query->whereIn('subjectCode', ['7041/1C', '7041/2N']); // Paper 1 C | Paper 2 N[cite: 4]
                        break;
                    case '7041DN':
                        $query->whereIn('subjectCode', ['7041/1D', '7041/2N']); // Paper 1 D | Paper 2 N[cite: 4]
                        break;
                    case '7041FN':
                        $query->whereIn('subjectCode', ['7041/1F', '7041/2N']); // Paper 1 F | Paper 2 N[cite: 4]
                        break;
                    case '7041GN':
                        $query->whereIn('subjectCode', ['7041/1G', '7041/2N']); // Paper 1 G | Paper 2 N[cite: 4]
                        break;
                    case '7041JN':
                        $query->whereIn('subjectCode', ['7041/1J', '7041/2N']); // Paper 1 J | Paper 2 N[cite: 4]
                        break;

                    // 2O
                    case '7041CO':
                        $query->whereIn('subjectCode', ['7041/1C', '7041/2O']); // Paper 1 C | Paper 2 O[cite: 4]
                        break;
                    case '7041DO':
                        $query->whereIn('subjectCode', ['7041/1D', '7041/2O']); // Paper 1 D | Paper 2 O[cite: 4]
                        break;
                    case '7041FO':
                        $query->whereIn('subjectCode', ['7041/1F', '7041/2O']); // Paper 1 F | Paper 2 O[cite: 4]
                        break;
                    case '7041GO':
                        $query->whereIn('subjectCode', ['7041/1G', '7041/2O']); // Paper 1 G | Paper 2 O[cite: 4]
                        break;
                    case '7041JO':
                        $query->whereIn('subjectCode', ['7041/1J', '7041/2O']); // Paper 1 J | Paper 2 O[cite: 4]
                        break;

                    // 2P
                    case '7041CP':
                        $query->whereIn('subjectCode', ['7041/1C', '7041/2P']); // Paper 1 C | Paper 2 P[cite: 4]
                        break;
                    case '7041DP':
                        $query->whereIn('subjectCode', ['7041/1D', '7041/2P']); // Paper 1 D | Paper 2 P[cite: 4]
                        break;
                    case '7041FP':
                        $query->whereIn('subjectCode', ['7041/1F', '7041/2P']); // Paper 1 F | Paper 2 P[cite: 4]
                        break;
                    case '7041GP':
                        $query->whereIn('subjectCode', ['7041/1G', '7041/2P']); // Paper 1 G | Paper 2 P[cite: 4]
                        break;
                    case '7041JP':
                        $query->whereIn('subjectCode', ['7041/1J', '7041/2P']); // Paper 1 J | Paper 2 P[cite: 4]
                        break;

                    // 2Q
                    case '7041CQ':
                        $query->whereIn('subjectCode', ['7041/1C', '7041/2Q']); // Paper 1 C | Paper 2 Q[cite: 4]
                        break;
                    case '7041DQ':
                        $query->whereIn('subjectCode', ['7041/1D', '7041/2Q']); // Paper 1 D | Paper 2 Q[cite: 4]
                        break;
                    case '7041FQ':
                        $query->whereIn('subjectCode', ['7041/1F', '7041/2Q']); // Paper 1 F | Paper 2 Q[cite: 4]
                        break;
                    case '7041GQ':
                        $query->whereIn('subjectCode', ['7041/1G', '7041/2Q']); // Paper 1 G | Paper 2 Q[cite: 4]
                        break;
                    case '7041JQ':
                        $query->whereIn('subjectCode', ['7041/1J', '7041/2Q']); // Paper 1 J | Paper 2 Q[cite: 4]
                        break;

                    // 2R
                    case '7041CR':
                        $query->whereIn('subjectCode', ['7041/1C', '7041/2R']); // Paper 1 C | Paper 2 R[cite: 4]
                        break;
                    case '7041DR':
                        $query->whereIn('subjectCode', ['7041/1D', '7041/2R']); // Paper 1 D | Paper 2 R[cite: 4]
                        break;
                    case '7041FR':
                        $query->whereIn('subjectCode', ['7041/1F', '7041/2R']); // Paper 1 F | Paper 2 R[cite: 4]
                        break;
                    case '7041GR':
                        $query->whereIn('subjectCode', ['7041/1G', '7041/2R']); // Paper 1 G | Paper 2 R[cite: 4]
                        break;
                    case '7041JR':
                        $query->whereIn('subjectCode', ['7041/1J', '7041/2R']); // Paper 1 J | Paper 2 R[cite: 4]
                        break;

                    // 2S
                    case '7041AS':
                        $query->whereIn('subjectCode', ['7041/1A', '7041/2S']); // Paper 1 A | Paper 2 S[cite: 4]
                        break;
                    case '7041HS':
                        $query->whereIn('subjectCode', ['7041/1H', '7041/2S']); // Paper 1 H | Paper 2 S[cite: 4]
                        break;
                    case '7041KS':
                        $query->whereIn('subjectCode', ['7041/1K', '7041/2S']); // Paper 1 K | Paper 2 S[cite: 4]
                        break;
                    case '7041LS':
                        $query->whereIn('subjectCode', ['7041/1L', '7041/2S']); // Paper 1 L | Paper 2 S[cite: 4]
                        break;
                }

                return $query;
            }

        if ($subjectCode === '7516' && !empty($optCode)) {
            // dd($optCode);
            switch ($optCode) 
            {
                case '7516/1A':
                    $query->whereIn('subjectCode', ['7516/1A', '7516/2']);
                    break;

                case '7516/1B':
                    $query->whereIn('subjectCode', ['7516/1B', '7516/2']); 
                    break;

                case '7516/1D':
                    $query->whereIn('subjectCode', ['7516/1D', '7516/2']); 
                    break;

                case '7516/1E':
                    $query->whereIn('subjectCode', ['7516/1E', '7516/2']); 
                    break;
            }
                 return $query;

        }

                
           
        if ($subjectCode === '7716' && !empty($optCode)) {
           
            switch ($optCode) {
                case '7716AA':
                    $query->whereIn('subjectCode', ['7716/1A', '7716/2A']);
                    break;

                case '7716AB':
                    $query->whereIn('subjectCode', ['7716/1A', '7716/2B']);
                    break;

                case '7716BA':
                    $query->whereIn('subjectCode', ['7716/1B', '7716/2A']);
                    break;

                case '7716BB':
                    $query->whereIn('subjectCode', ['7716/1B', '7716/2B']);
                    break;
            }
            return $query;
        }
       
      switch ($subjectCode) {
           
        case '7401':
        case '7401/1':
        case '7401/2':
            $query->whereIn('subjectCode', ['7401/1', '7401/2']);
            break;
        
        case '7137':
        case '7137/1':
        case '7137/2':
            $query->whereIn('subjectCode', ['7137/1', '7137/2']);
            break;
        
        case '7131':
        case '7131/1':
        case '7131/2':
            $query->whereIn('subjectCode', ['7131/1', '7131/2']);
            break;
        
        case '7404':
        case '7404/1':
        case '7404/2':
            $query->whereIn('subjectCode', ['7404/1', '7404/2']);
            break;
        
        case '7135':
        case '7135/1':
        case '7135/2':
            $query->whereIn('subjectCode', ['7135/1', '7135/2']);
            break;
        
        case '7701':
        case '7701/1':
        case '7701/2':
            $query->whereIn('subjectCode', ['7701/1', '7701/2']);
            break;
        
        case '7711':
        case '7711/1':
        case '7711/2':
            $query->whereIn('subjectCode', ['7711/1', '7711/2']);
            break;


        case '7131':
        case '7131/1':
        case '7131/2':
            $query->whereIn('subjectCode', ['7131/1', '7131/2']);
            break;
        
        case '7366':
        case '7366/1':
        case '7366/2D':
        case '7366/2S':
        case '7366/2M':
            $query->whereIn('subjectCode', ['7366/1', '7366/2D', '7366/2S', '7366/2M']);
            break;

        case '7516':
        case '7516/1A':
        case '7516/1B':
        case '7516/1D':
        case '7516/1E':
        case '7516/2':
            $query->whereIn('subjectCode', ['7516/1A', '7516/1B', '7516/1D', '7516/1E', '7516/2']);
            break;
        
        case '7041':
        case '7041/1A':
        case '7041/1C':
        case '7041/1D':
        case '7041/1F':
        case '7041/1G':
        case '7041/1H':
        case '7041/1J':
        case '7041/1K':
        case '7041/1L':
        case '7041/2A':
        case '7041/2B':
        case '7041/2D':
        case '7041/2E':
        case '7041/2G':
        case '7041/2J':
        case '7041/2L':
        case '7041/2M':
        case '7041/2N':
        case '7041/2O':
        case '7041/2P':
        case '7041/2Q':
        case '7041/2R':
        case '7041/2S':
            $query->whereIn('subjectCode', [
                '7041/1A', '7041/1C', '7041/1D', '7041/1F', '7041/1G', '7041/1H', '7041/1J', '7041/1K', '7041/1L',
                '7041/2A', '7041/2B', '7041/2D', '7041/2E', '7041/2G', '7041/2J', '7041/2L', '7041/2M', '7041/2N',
                '7041/2O', '7041/2P', '7041/2Q', '7041/2R', '7041/2S',
            ]);
            break;
        
        case '7061':
        case '7061/1':
        case '7061/2A':
        case '7061/2B':
        case '7061/2C':
        case '7061/2D':
        case '7061/2E':
            $query->whereIn('subjectCode', ['7061/1', '7061/2A', '7061/2B', '7061/2C', '7061/2D', '7061/2E']);
            break;

        case '7716':
        case '7716/1A':
        case '7716/1B':
        case '7716/2A':
        case '7716/2B':
            $query->whereIn('subjectCode', ['7716/1A', '7716/1B', '7716/2A', '7716/2B']);
            break;
        
        case '7691':
        case '7691/1':
        case '7691/2':
        case '7691/3T':
        case '7691/3V':
            $query->whereIn('subjectCode', ['7691/1', '7691/2', '7691/3T', '7691/3V']);
            break;

        case '7191':
        case '7191/1':
        case '7191/2':
            $query->whereIn('subjectCode', ['7191/1', '7191/2']);
        break;

        case '7181':
        case '7181/1':
        case '7181/2':
            $query->whereIn('subjectCode', ['7181/1', '7181/2']);
            break;


        case '7407':
        case '7407/1':
        case '7407/2':
            $query->whereIn('subjectCode', ['7407/1', '7407/2']);
            break;

        case '7356':
        case '7356/1':
        case '7356/2':
            $query->whereIn('subjectCode', ['7356/1', '7356/2']);
            break;
                    
        case '7661':
        case '7661/1':
        case '7661/2':
        case '7661/3T':
        case '7661/3V':
            $query->whereIn('subjectCode', ['7661/1', '7661/2', '7661/3T', '7661/3V']);
            break;

        case '7036':
        case '7036/1':
        case '7036/2':
            $query->whereIn('subjectCode', ['7036/1', '7036/2']);
            break;

        case '7651':
        case '7651/1':
        case '7651/2':
        case '7651/3T':
        case '7651/3V':
            $query->whereIn('subjectCode', ['7651/1', '7651/2', '7651/3T', '7651/3V']);
            break;

        default:
            $query->where('subjectCode', $subjectCode);
            break;
    }


    

    return $query;
    }
}
