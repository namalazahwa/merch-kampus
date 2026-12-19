<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class PesananController extends Controller
{
    private string $baseUrl = 'https://emsifa.github.io/api-wilayah-indonesia/api';

    public function create()
    {
        $provinsi = [];

        try {
            $res = Http::timeout(5)->get("{$this->baseUrl}/provinces.json");
            if ($res->successful()) {
                $provinsi = $res->json();
            }
        } catch (\Throwable $e) {
            // Jika internet mati / API gagal, biarkan dropdown provinsi kosong
            $provinsi = [];
        }

        return view('pesan', compact('provinsi'));
    }

    public function kota($idProvinsi)
    {
        try {
            $res = Http::timeout(5)->get("{$this->baseUrl}/regencies/{$idProvinsi}.json");
            return response()->json($res->successful() ? $res->json() : []);
        } catch (\Throwable $e) {
            return response()->json([]);
        }
    }
}