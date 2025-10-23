<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guide;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GuideController extends Controller
{
    public function list(Request $request)
    {
        $request->validate([
            'min_experience' => ['integer']
        ]);

        $guides = Guide::query();

        if (!empty($request->min_experience)) {
            $guides->where('experience_years', '>=', $request->min_experience);
        }

        return new JsonResponse(['guides' => $guides->get()]);
    }
}
