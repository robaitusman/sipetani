<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class KomoditasPriceApiController extends Controller
{
    /**
     * Return latest komoditas price data joined with komoditas name.
     */
    public function latest(): JsonResponse
    {
        $latestDate = DB::table('komoditas_price')
            ->whereNotNull('tanggal')
            ->max('tanggal');

        if (!$latestDate) {
            return response()->json([
                'tanggal' => null,
                'data' => [],
            ]);
        }

        $records = DB::table('komoditas')
            ->join('komoditas_price', 'komoditas.id', '=', 'komoditas_price.id_komoditas')
            ->select(
                'komoditas.id as id_komoditas',
                'komoditas.nama',
                'komoditas_price.tanggal',
                'komoditas_price.kebutuhan',
                'komoditas_price.ketersediaan',
                'komoditas_price.harga',
                'komoditas_price.id_trans'
            )
            ->where('komoditas_price.tanggal', $latestDate)
            ->orderBy('komoditas.nama', 'asc')
            ->get();

        return response()->json([
            'tanggal' => $latestDate,
            'data' => $records,
        ]);
    }
}
