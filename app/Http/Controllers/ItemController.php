<?php

namespace App\Http\Controllers;

use App\Http\Resources\ItemResource;
use App\Models\Item;
use App\Models\ShoppingList;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ItemController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|min:5|max:50',
        ]);

        $list = $request->user()->shoppingList
            ?? ShoppingList::create(['user_id' => $request->user()->id]);

        $item     = $list->items()->create($data);
        $resource = new ItemResource($item);

        return $resource->response()->setStatusCode(201);
    }

    public function update(Request $request, Item $item): ItemResource
    {
        $this->authorizeItem($request, $item);

        $data = $request->validate([
            'name' => 'required|string|min:5|max:50',
        ]);

        $item->update($data);

        return new ItemResource($item);
    }

    public function destroy(Request $request, Item $item): Response
    {
        $this->authorizeItem($request, $item);

        $item->delete();

        return response()->noContent();
    }

    private function authorizeItem(Request $request, Item $item): void
    {
        $userListId = $request->user()->shoppingList?->id;

        abort_if($item->shopping_list_id !== $userListId, 403, 'Action non autorisée.');
    }
}
