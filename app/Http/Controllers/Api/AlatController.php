<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AlatResource;
use App\Models\Alat;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AlatController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return AlatResource::collection(Alat::query()->latest()->paginate(12));
    }

    public function show(Alat $alat): AlatResource
    {
        return new AlatResource($alat);
    }
}
