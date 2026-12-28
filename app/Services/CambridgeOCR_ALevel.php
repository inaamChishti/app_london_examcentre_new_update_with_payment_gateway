<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;

class CambridgeOCR_ALevel
{
    /**
     * Apply subject-code-based paper filtering for Cambridge OCR A Level subjects.
     *
     * @param  Builder     $query
     * @param  string      $subjectCode  Full subject code from the request
     * @param  string|null $optCode      Option code from the request
     * @return Builder
     */
    public static function apply(Builder $query, string $subjectCode, ?string $optCode = null): Builder
    {
        // dd($query->toSql(), $query->getBindings());
        // dd($subjectCode, $optCode);
      switch ($subjectCode) {
        case 'H567': case 'H567/01': case 'H567/02': case 'H567/03': $query->whereIn('subjectCode', ['H567/01', 'H567/02', 'H567/03']); break;
            case 'H240':
            case 'H240/01':
            case 'H240/02':
            case 'H240/03':
                $query->whereIn('subjectCode', ['H240/01', 'H240/02', 'H240/03']);
                break;

            case 'H407':
            case 'H407/11':
            case 'H407/12':
            case 'H407/13':
            case 'H407/21':
            case 'H407/22':
            case 'H407/23':
                $query->whereIn('subjectCode', ['H407/11', 'H407/12', 'H407/13', 'H407/21', 'H407/22', 'H407/23']);
                break;

            case 'H408':
            case 'H408/11':
            case 'H408/21':
            case 'H408/22':
            case 'H408/23':
            case 'H408/24':
            case 'H408/31':
            case 'H408/32':
            case 'H408/33':
            case 'H408/34':
                $query->whereIn('subjectCode', [
                    'H408/11',
                    'H408/21', 'H408/22', 'H408/23', 'H408/24',
                    'H408/31', 'H408/32', 'H408/33', 'H408/34',
                ]);
                break;

            case 'H418':
            case 'H418/01':
            case 'H418/02':
            case 'H418/03':
            case 'H418/04':
                $query->whereIn('subjectCode', ['H418/01', 'H418/02', 'H418/03', 'H418/04']);
                break;

            case 'H420':
            case 'H420/01':
            case 'H420/02':
            case 'H420/03':
                $query->whereIn('subjectCode', ['H420/01', 'H420/02', 'H420/03']);
                break;

            case 'H422':
            case 'H422/01':
            case 'H422/02':
            case 'H422/03':
                $query->whereIn('subjectCode', ['H422/01', 'H422/02', 'H422/03']);
                break;

            case 'H431':
            case 'H431/01':
            case 'H431/02':
            case 'H431/03':
                $query->whereIn('subjectCode', ['H431/01', 'H431/02', 'H431/03']);
                break;

            case 'H432':
            case 'H432/01':
            case 'H432/02':
            case 'H432/03':
                $query->whereIn('subjectCode', ['H432/01', 'H432/02', 'H432/03']);
                break;

            case 'H433':
            case 'H433/01':
            case 'H433/02':
            case 'H433/03':
                $query->whereIn('subjectCode', ['H433/01', 'H433/02', 'H433/03']);
                break;

            case 'H443':
            case 'H443/01':
            case 'H443/02':
            case 'H443/03':
            case 'H443/04':
                $query->whereIn('subjectCode', ['H443/01', 'H443/02', 'H443/03', 'H443/04']);
                break;

            case 'H444':
            case 'H444/01':
            case 'H444/02':
            case 'H444/03':
            case 'H444/04':
                $query->whereIn('subjectCode', ['H444/01', 'H444/02', 'H444/03', 'H444/04']);
                break;

            case 'H446':
            case 'H446/01':
            case 'H446/02':
                $query->whereIn('subjectCode', ['H446/01', 'H446/02']);
                break;

            case 'H460':
            case 'H460/01':
            case 'H460/02':
            case 'H460/03':
                $query->whereIn('subjectCode', ['H460/01', 'H460/02', 'H460/03']);
                break;

            case 'H470':
            case 'H470/01':
            case 'H470/02':
                $query->whereIn('subjectCode', ['H470/01', 'H470/02']);
                break;

            case 'H472':
            case 'H472/01':
            case 'H472/02':
                $query->whereIn('subjectCode', ['H472/01', 'H472/02']);
                break;

            case 'H474':
            case 'H474/01':
            case 'H474/02':
            case 'H474/03':
                $query->whereIn('subjectCode', ['H474/01', 'H474/02', 'H474/03']);
                break;

            case 'H556':
            case 'H556/01':
            case 'H556/02':
            case 'H556/03':
                $query->whereIn('subjectCode', ['H556/01', 'H556/02', 'H556/03']);
                break;

            case 'H557':
            case 'H557/01':
            case 'H557/02':
            case 'H557/03':
                $query->whereIn('subjectCode', ['H557/01', 'H557/02', 'H557/03']);
                break;

            case 'H573':
            case 'H573/01':
            case 'H573/02':
            case 'H573/03':
            case 'H573/04':
            case 'H573/05':
            case 'H573/06':
            case 'H573/07':
                $query->whereIn('subjectCode', [
                    'H573/01', 'H573/02', 'H573/03', 'H573/04',
                    'H573/05', 'H573/06', 'H573/07',
                ]);
                break;

            case 'H580':
            case 'H580/01':
            case 'H580/02':
            case 'H580/03':
                $query->whereIn('subjectCode', ['H580/01', 'H580/02', 'H580/03']);
                break;

            case 'H640':
            case 'H640/01':
            case 'H640/02':
            case 'H640/03':
                $query->whereIn('subjectCode', ['H640/01', 'H640/02', 'H640/03']);
                break;

            case 'Y321':
            case 'Y101/01':
            case 'Y102/01':
            case 'Y103/01':
            case 'Y104/01':
            case 'Y105/01':
            case 'Y106/01':
            case 'Y107/01':
            case 'Y108/01':
            case 'Y109/01':
            case 'Y110/01':
            case 'Y111/01':
            case 'Y112/01':
            case 'Y113/01':
            case 'Y201/01':
            case 'Y202/01':
            case 'Y203/01':
            case 'Y204/01':
            case 'Y205/01':
            case 'Y206/01':
            case 'Y207/01':
            case 'Y208/01':
            case 'Y209/01':
            case 'Y210/01':
            case 'Y211/01':
            case 'Y212/01':
            case 'Y213/01':
            case 'Y214/01':
            case 'Y215/01':
            case 'Y216/01':
            case 'Y217/01':
            case 'Y218/01':
            case 'Y219/01':
            case 'Y220/01':
            case 'Y221/01':
            case 'Y222/01':
            case 'Y223/01':
            case 'Y224/01':
            case 'Y301/01':
            case 'Y302/01':
            case 'Y303/01':
            case 'Y304/01':
            case 'Y305/01':
            case 'Y306/01':
            case 'Y307/01':
            case 'Y308/01':
            case 'Y309/01':
            case 'Y310/01':
            case 'Y311/01':
            case 'Y312/01':
            case 'Y313/01':
            case 'Y314/01':
            case 'Y315/01':
            case 'Y316/01':
            case 'Y317/01':
            case 'Y318/01':
            case 'Y319/01':
            case 'Y320/01':
            case 'Y321/01':
                $query->whereIn('subjectCode', [
                    'Y101/01', 'Y102/01', 'Y103/01', 'Y104/01', 'Y105/01', 'Y106/01', 'Y107/01', 'Y108/01', 'Y109/01', 'Y110/01',
                    'Y111/01', 'Y112/01', 'Y113/01', 'Y201/01', 'Y202/01', 'Y203/01', 'Y204/01', 'Y205/01', 'Y206/01', 'Y207/01',
                    'Y208/01', 'Y209/01', 'Y210/01', 'Y211/01', 'Y212/01', 'Y213/01', 'Y214/01', 'Y215/01', 'Y216/01', 'Y217/01',
                    'Y218/01', 'Y219/01', 'Y220/01', 'Y221/01', 'Y222/01', 'Y223/01', 'Y224/01', 'Y301/01', 'Y302/01', 'Y303/01',
                    'Y304/01', 'Y305/01', 'Y306/01', 'Y307/01', 'Y308/01', 'Y309/01', 'Y310/01', 'Y311/01', 'Y312/01', 'Y313/01',
                    'Y314/01', 'Y315/01', 'Y316/01', 'Y317/01', 'Y318/01', 'Y319/01', 'Y320/01', 'Y321/01',
                ]);
                break;

            case 'Y545':
            case 'Y420/01':
            case 'Y421/01':
            case 'Y422/01':
            case 'Y431/01':
            case 'Y432/01':
            case 'Y433/01':
            case 'Y434/01':
            case 'Y435/01':
            case 'Y436/01':
            case 'Y540/01':
            case 'Y541/01':
            case 'Y542/01':
            case 'Y543/01':
            case 'Y544/01':
            case 'Y545/01':
                $query->whereIn('subjectCode', [
                    'Y420/01', 'Y421/01', 'Y422/01', 'Y431/01', 'Y432/01',
                    'Y433/01', 'Y434/01', 'Y435/01', 'Y436/01', 'Y540/01',
                    'Y541/01', 'Y542/01', 'Y543/01', 'Y544/01', 'Y545/01',
                ]);
                break;
        }

                // dd($query->get());
        return $query;
    }

    /**
     * Apply subject-code-based paper filtering for Cambridge OCR AS Level subjects.
     *
     * @param  Builder     $query
     * @param  string      $subjectCode  Full subject code from the request
     * @param  string|null $optCode      Option code from the request
     * @return Builder
     */
    public static function applyASLevel(Builder $query, string $subjectCode, ?string $optCode = null): Builder
    {
        // dd($subjectCode, $optCode);

        if ((in_array($subjectCode, ['Y410', 'Y410/01', 'Y411/01', 'Y412/01', 'Y413/01', 'Y414/01', 'Y531/01', 'Y532/01', 'Y533/01', 'Y534/01', 'Y535/01'], true)) && ($optCode === null || $optCode === '')) {
            return $query->whereIn('subjectCode', ['Y410/01', 'Y411/01', 'Y412/01', 'Y413/01', 'Y414/01', 'Y531/01', 'Y532/01', 'Y533/01', 'Y534/01', 'Y535/01']);
        }

        
        switch ($subjectCode) {
            case 'H007': case 'H007/01': case 'H007/02': $query->whereIn('subjectCode', ['H007/01', 'H007/02']); break;

            case 'H008': case 'H008/11': case 'H008/21': case 'H008/22': $query->whereIn('subjectCode', ['H008/11', 'H008/21', 'H008/22']); break;

            case 'H018': case 'H018/01': case 'H018/02': $query->whereIn('subjectCode', ['H018/01', 'H018/02']); break;

            case 'H020': case 'H020/01': case 'H020/02': $query->whereIn('subjectCode', ['H020/01', 'H020/02']); break;

            case 'H031': case 'H031/01': case 'H031/02': $query->whereIn('subjectCode', ['H031/01', 'H031/02']); break;

            case 'H032': case 'H032/01': case 'H032/02': $query->whereIn('subjectCode', ['H032/01', 'H032/02']); break;

            case 'H043': case 'H043/01': case 'H043/02': $query->whereIn('subjectCode', ['H043/01', 'H043/02']); break;

            case 'H044': case 'H044/01': case 'H044/02': $query->whereIn('subjectCode', ['H044/01', 'H044/02']); break;

            case 'H046': case 'H046/01': case 'H046/02': $query->whereIn('subjectCode', ['H046/01', 'H046/02']); break;

            case 'H060': case 'H060/01': case 'H060/02': $query->whereIn('subjectCode', ['H060/01', 'H060/02']); break;

            case 'H072': case 'H072/01': case 'H072/02': $query->whereIn('subjectCode', ['H072/01', 'H072/02']); break;

            case 'H156': case 'H156/01': case 'H156/02': $query->whereIn('subjectCode', ['H156/01', 'H156/02']); break;

            case 'H173': case 'H173/01': case 'H173/02': case 'H173/03': case 'H173/04': case 'H173/05': case 'H173/06': case 'H173/07': $query->whereIn('subjectCode', ['H173/01', 'H173/02', 'H173/03', 'H173/04', 'H173/05', 'H173/06', 'H173/07']); break;

            case 'H180': case 'H180/01': case 'H180/02': $query->whereIn('subjectCode', ['H180/01', 'H180/02']); break;

            case 'H230': case 'H230/01': case 'H230/02': $query->whereIn('subjectCode', ['H230/01', 'H230/02']); break;

            case 'H630': case 'H630/01': case 'H630/02': $query->whereIn('subjectCode', ['H630/01', 'H630/02']); break;

            case 'Y535': case 'Y410/01': case 'Y411/01': case 'Y412/01': case 'Y413/01': case 'Y414/01': case 'Y531/01': case 'Y532/01': case 'Y533/01': case 'Y534/01': case 'Y535/01': $query->whereIn('subjectCode', ['Y410/01', 'Y411/01', 'Y412/01', 'Y413/01', 'Y414/01', 'Y531/01', 'Y532/01', 'Y533/01', 'Y534/01', 'Y535/01']); break;
        }       
         return $query;
    }
}
