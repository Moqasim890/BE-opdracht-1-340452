<?php

namespace App\Http\Controllers;

use App\Models\ProductModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    private ProductModel $productModel;

    public function __construct(ProductModel $productModel)
    {
        $this->productModel = $productModel;
    }

    /**
     * Overzicht Magazijn Jamin
     */
    public function index()
    {
        // إذا عندك SP جاهز في ProductModel خلّه كما هو
        $products = $this->productModel->sp_GetAllProducts();

        return view('product.index', [
            'title'    => 'Overzicht Magazijn Jamin',
            'products' => $products,
        ]);
    }

    /**
     * User Story 2 - Allergeneninformatie
     * GET /product/{id}/allergenenInfo
     */
    public function allergenenInfo(int $id)
    {
        $product = DB::table('product')->where('id', $id)->first();

        if (! $product) {
            abort(404);
        }

        $allergenen = DB::table('productperallergeen as pa')
            ->join('allergeen as a', 'a.Id', '=', 'pa.AllergeenId')
            ->where('pa.ProductId', $id)
            ->orderBy('a.Naam', 'asc')
            ->select('a.Naam', 'a.Omschrijving')
            ->get();

        if ($allergenen->isEmpty()) {
            // لا توجد حساسيّات -> رسالة + رجوع بعد 4 ثوانٍ
            return view('product.allergenenInfoEmpty', [
                'title'   => 'Allergenen Info',
                'product' => $product,
            ]);
        }

        return view('product.allergenenInfo', [
            'title'      => 'Allergenen Info',
            'product'    => $product,
            'allergenen' => $allergenen,
        ]);
    }

    /**
     * User Story 1 - Leveringsinformatie
     * GET /product/{id}/leverantieInfo
     */
   public function leverantieInfo(int $id)
{
    $product = DB::table('product')->where('id', $id)->first();
    if (! $product) abort(404);

    $magazijn = DB::table('magazijn')
        ->where('ProductId', $id)
        ->select('AantalAanwezig')
        ->first();

    $leveringen = DB::table('productperleverancier as ppl')
        ->join('leverancier as l', 'l.Id', '=', 'ppl.LeverancierId')
        ->where('ppl.ProductId', $id)
        ->orderBy('ppl.DatumLevering', 'asc')
        ->select(
            'ppl.DatumLevering','ppl.Aantal','ppl.DatumEerstVolgendeLevering',
            'l.Naam as LeverancierNaam','l.Contactpersoon','l.Leveranciernummer','l.Mobiel'
        )
        ->get();

    $volgendeLevering = DB::table('productperleverancier')
        ->where('ProductId', $id)
        ->whereNotNull('DatumEerstVolgendeLevering')
        ->orderBy('DatumEerstVolgendeLevering', 'asc')
        ->value('DatumEerstVolgendeLevering');

    // use the last levering (sorted asc) for the supplier header; null if none
    $leverancierHeader = $leveringen->last();

    $aantal = (int) ($magazijn->AantalAanwezig ?? 0);
    if ($aantal <= 0) {
        return view('product.leverantieInfoEmpty', [
            'title'             => 'Leverantie Info',
            'product'           => $product,
            'volgendeLevering'  => $volgendeLevering,
            'leverancierHeader' => $leverancierHeader,   // ✅ pass it here
        ]);
    }

    return view('product.leverantieInfo', [
        'title'             => 'Leverantie Info',
        'product'           => $product,
        'leveringen'        => $leveringen,
        'leverancierHeader' => $leverancierHeader,
        'volgendeLevering'  => $volgendeLevering,
    ]);
}


    // بقية الـ CRUD غير مطلوبة الآن

}
