<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PortofolioResource;
use App\Models\Portofolio;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PortofolioApiController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $portofolios = Portofolio::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $keyword = '%' . $request->string('search')->trim() . '%';
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('judul', 'like', $keyword)
                        ->orWhere('kategori', 'like', $keyword)
                        ->orWhere('deskripsi', 'like', $keyword);
                });
            })
            ->orderBy('urutan')
            ->orderByDesc('id')
            ->get();

        return PortofolioResource::collection($portofolios);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'tahun' => ['required', 'string', 'max:20'],
            'kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'link_demo' => ['nullable', 'url', 'max:255'],
            'link_github' => ['nullable', 'url', 'max:255'],
            'link_detail' => ['nullable', 'url', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:1'],
        ]);

        $data['profil_id'] = $this->resolveProfilId();
        $data['urutan'] = $data['urutan'] ?? (int) (Portofolio::max('urutan') ?? 0) + 1;

        $portofolio = Portofolio::create($data);

        return (new PortofolioResource($portofolio))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Portofolio $portofolio): PortofolioResource
    {
        return new PortofolioResource($portofolio);
    }

    public function update(Request $request, Portofolio $portofolio): PortofolioResource
    {
        $data = $request->validate([
            'judul' => ['sometimes', 'required', 'string', 'max:150'],
            'tahun' => ['sometimes', 'required', 'string', 'max:20'],
            'kategori' => ['sometimes', 'required', 'string', 'max:100'],
            'deskripsi' => ['sometimes', 'required', 'string', 'max:5000'],
            'link_demo' => ['nullable', 'url', 'max:255'],
            'link_github' => ['nullable', 'url', 'max:255'],
            'link_detail' => ['nullable', 'url', 'max:255'],
            'urutan' => ['sometimes', 'required', 'integer', 'min:1'],
        ]);

        $portofolio->update($data);

        return new PortofolioResource($portofolio);
    }

    public function destroy(Portofolio $portofolio): JsonResponse
    {
        $portofolio->delete();

        return response()->json(null, 204);
    }
}
