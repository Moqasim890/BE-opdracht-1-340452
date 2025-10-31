<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class LeverantieModel extends Model
{

    public function sp_GetLeverantieInfo(int $productId): array
    {
        // controleer hoofdletters: in jouw DB heet het "sp_GetLeverantieInfo"
        return DB::select('CALL sp_GetLeverantieInfo(?)', [$productId]);
    }

    /**
     * haalt één product op uit de tabel product
     */
    public function getProductById(int $productId): ?object
    {
        $row = DB::table('product')->where('Id', $productId)->first();
        return $row ?: null;
    }

    /**
     * haalt de actuele voorraad (AantalAanwezig) op uit de tabel magazijn
     */
    public function getMagazijnAantal(int $productId): int
    {
        $row = DB::table('magazijn')
            ->where('ProductId', $productId)
            ->select('AantalAanwezig')
            ->first();

        return $row ? (int) $row->AantalAanwezig : 0;
    }

    /**
     * haalt de eerstvolgende leveringsdatum op (optioneel)
     */
    public function getEerstVolgendeLevering(int $productId): ?string
    {
        return DB::table('productperleverancier')
            ->where('ProductId', $productId)
            ->whereNotNull('DatumEerstVolgendeLevering')
            ->orderBy('DatumEerstVolgendeLevering', 'asc')
            ->value('DatumEerstVolgendeLevering'); // kan NULL zijn
    }
}
