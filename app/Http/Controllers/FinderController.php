<?php
namespace App\Http\Controllers;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
class FinderController extends Controller {
    public function index() { return response()->view('finder')->header('Cache-Control','private, no-store'); }
    public function search(Request $request) {
        $q = trim($request->validate(['q'=>'required|string|min:2|max:100'])['q']);
        if (mb_strlen($q)<2) return response()->json([]);
        $like = '%'.str_replace(['!','%','_'], ['!!','!%','!_'], $q).'%';
        $rows = Pelanggan::query()->where(function($query) use ($like) {
            foreach (['no_sambungan','nama'] as $field) $query->orWhereRaw("$field LIKE ? ESCAPE '!'", [$like]);
        })->orderByRaw('CASE WHEN no_sambungan = ? THEN 0 WHEN nama = ? THEN 1 ELSE 2 END',[$q,$q])->orderBy('nama')->limit(50)->get(['no_sambungan','no_seri_meter','nama_status','nama','alamat','nama_kecamatan','nama_kelurahan','nama_golongan','kode_golongan','nama_diameter','nama_rayon','kode_rayon','latitude','longitude']);
        return response()->json($rows)->header('Cache-Control','private, no-store');
    }
}
