<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuItemRequest;
use App\Http\Requests\UpdateMenuItemRequest;
use App\Http\Resources\MenuItemResource;
use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class MenuItemController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $menuItems = MenuItem::query()
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return MenuItemResource::collection($menuItems);
    }

    public function store(StoreMenuItemRequest $request): JsonResponse
    {
        $menuItem = MenuItem::create($request->validated());

        return (new MenuItemResource($menuItem))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(MenuItem $menuItem): MenuItemResource
    {
        return new MenuItemResource($menuItem);
    }

    public function update(UpdateMenuItemRequest $request, MenuItem $menuItem): MenuItemResource
    {
        $menuItem->update($request->validated());

        return new MenuItemResource($menuItem->refresh());
    }

    public function destroy(MenuItem $menuItem): Response
    {
        $menuItem->delete();

        return response()->noContent();
    }

    public function byCategory(string $category): AnonymousResourceCollection
    {
        $menuItems = MenuItem::query()
            ->whereRaw('LOWER(category) = ?', [mb_strtolower(urldecode($category))])
            ->orderBy('name')
            ->get();

        return MenuItemResource::collection($menuItems);
    }
}
