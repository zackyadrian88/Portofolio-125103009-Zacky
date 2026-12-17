<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SkillResource;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SkillApiController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $skills = Skill::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $keyword = '%' . $request->string('search')->trim() . '%';
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('kategori', 'like', $keyword)
                        ->orWhere('nama_skill', 'like', $keyword);
                });
            })
            ->orderBy('urutan')
            ->orderByDesc('id')
            ->get();

        return SkillResource::collection($skills);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'kategori' => ['required', 'string', 'max:100'],
            'nama_skill' => ['required', 'string', 'max:1000'],
            'urutan' => ['nullable', 'integer', 'min:1'],
        ]);

        $data['profil_id'] = $this->resolveProfilId();
        $data['urutan'] = $data['urutan'] ?? (int) (Skill::max('urutan') ?? 0) + 1;

        $skill = Skill::create($data);

        return (new SkillResource($skill))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Skill $skill): SkillResource
    {
        return new SkillResource($skill);
    }

    public function update(Request $request, Skill $skill): SkillResource
    {
        $data = $request->validate([
            'kategori' => ['sometimes', 'required', 'string', 'max:100'],
            'nama_skill' => ['sometimes', 'required', 'string', 'max:1000'],
            'urutan' => ['sometimes', 'required', 'integer', 'min:1'],
        ]);

        $skill->update($data);

        return new SkillResource($skill);
    }

    public function destroy(Skill $skill): JsonResponse
    {
        $skill->delete();

        return response()->json(null, 204);
    }
}
