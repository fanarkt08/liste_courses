<?php

namespace App\Http\Controllers;

use App\Http\Resources\ShoppingListResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShoppingListController extends Controller
{
    public function show(Request $request): JsonResponse|ShoppingListResource
    {
        $list = $request->user()
            ->shoppingList()
            ->select(['id', 'user_id', 'created_at', 'updated_at'])
            ->with(['items' => fn ($q) => $q->select(['id', 'name', 'shopping_list_id'])])
            ->first();

        if (!$list) {
            return response()->json(['message' => 'Aucune liste de courses.'], 404);
        }

        return new ShoppingListResource($list);
    }
}
