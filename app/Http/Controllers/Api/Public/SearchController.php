<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\MedicineResource;
use App\Http\Resources\PharmacyResource;
use App\Http\Resources\StockResource;
use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class SearchController extends Controller
{
    // GET /api/search?q=doliprane&city=Dakar&neighborhood=Plateau
    // Renvoie les pharmacies VALIDÉES qui ont le médicament en stock, du moins cher au plus cher
    public function search(Request $request)
    {
        $q = $request->query('q');
        $city = $request->query('city');
        $neighborhood = $request->query('neighborhood');
        $latitude = $request->query('latitude');
        $longitude = $request->query('longitude');
        $onDuty = $request->query('on_duty');

        $query = Stock::with(['medicine', 'pharmacy'])->where('quantity', '>', 0);

        $query->whereHas('pharmacy', function ($pharmacy) use ($city, $neighborhood, $onDuty) {
            $pharmacy->where('is_approved', true);

            if ($city != null && $city != '') {
                $pharmacy->where('city', 'like', '%' . $city . '%');
            }

            if ($neighborhood != null && $neighborhood != '') {
                $pharmacy->where('neighborhood', 'like', '%' . $neighborhood . '%');
            }

            // Seulement les pharmacies de garde en ce moment
            if ($onDuty != null && $onDuty != '') {
                $pharmacy->whereHas('dutyPeriods', function ($periode) {
                    $periode->where('starts_at', '<=', now())
                        ->where('ends_at', '>=', now());
                });
            }
        });

        // Recherche par nom commercial OU par nom générique (DCI)
        if ($q != null && $q != '') {
            $query->whereHas('medicine', function ($medicine) use ($q) {
                $medicine->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', '%' . $q . '%')
                        ->orWhere('generic_name', 'like', '%' . $q . '%');
                });
            });
        }

        // On part d'un tri par prix
        $stocks = $query->orderBy('price')->get();

        // Si l'utilisateur a partagé sa position, on calcule la distance
        // et on trie du plus proche au plus loin
        if ($latitude != null && $latitude != '' && $longitude != null && $longitude != '') {
            foreach ($stocks as $stock) {
                $stock->distance = $this->distanceKm(
                    (float) $latitude,
                    (float) $longitude,
                    $stock->pharmacy->latitude,
                    $stock->pharmacy->longitude
                );
            }

            $stocks = $stocks->sortBy(function ($stock) {
                // Les pharmacies sans coordonnées passent en dernier
                return $stock->distance == null ? 999999 : $stock->distance;
            })->values();
        }

        // Pagination manuelle (20 résultats par page)
        $page = Paginator::resolveCurrentPage();
        $parPage = 20;
        $elements = $stocks->forPage($page, $parPage)->values();

        $paginateur = new LengthAwarePaginator($elements, $stocks->count(), $parPage, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);

        return StockResource::collection($paginateur);
    }

    // Distance en km entre deux points (formule de Haversine)
    private function distanceKm($lat1, $lng1, $lat2, $lng2): ?float
    {
        if ($lat2 == null || $lng2 == null) {
            return null;
        }

        $rayonTerre = 6371; // km

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $rayonTerre * $c;
    }

    // GET /api/medicines?q=para
    public function medicines(Request $request)
    {
        $q = $request->query('q');

        $query = Medicine::orderBy('name');

        if ($q != null && $q != '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', '%' . $q . '%')
                    ->orWhere('generic_name', 'like', '%' . $q . '%');
            });
        }

        return MedicineResource::collection($query->get());
    }

    // GET /api/pharmacies?city=Thiès&neighborhood=Médina
    public function pharmacies(Request $request)
    {
        $city = $request->query('city');
        $neighborhood = $request->query('neighborhood');

        $query = Pharmacy::where('is_approved', true)->orderBy('name');

        if ($city != null && $city != '') {
            $query->where('city', 'like', '%' . $city . '%');
        }

        if ($neighborhood != null && $neighborhood != '') {
            $query->where('neighborhood', 'like', '%' . $neighborhood . '%');
        }

        return PharmacyResource::collection($query->get());
    }
}
