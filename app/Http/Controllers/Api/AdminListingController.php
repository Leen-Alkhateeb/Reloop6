<?php

namespace App\Http\Controllers\Api;

use App\Models\Product;
use App\Models\ProductComment;
use App\Models\ProductImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminListingController extends AdminApiController
{
    public function index(Request $request): JsonResponse
    {
        $term = $this->searchTerm($request);
        $filters = $request->validate([
            'status' => ['sometimes', Rule::in(['all', 'draft', 'available', 'sold_out'])],
            'condition' => ['sometimes', Rule::in(['all', 'new', 'excellent', 'good', 'fair', 'poor'])],
            'category_id' => ['sometimes', 'nullable', 'integer', 'exists:categories,id'],
        ]);

        $products = Product::query()
            ->with(['seller:id,name', 'category:id,name_en,name_ar', 'primaryImage', 'images'])
            ->withCount(['orders'])
            ->when($term, function ($query, string $term): void {
                $query->where(function ($query) use ($term): void {
                    $query->where('name_en', 'like', "%{$term}%")
                        ->orWhere('name_ar', 'like', "%{$term}%")
                        ->orWhere('slug', 'like', "%{$term}%")
                        ->orWhereHas('seller', fn ($seller) => $seller->where('name', 'like', "%{$term}%"));
                });
            })
            ->when(isset($filters['status']) && $filters['status'] !== 'all', function ($query) use ($filters): void {
                $query->where('status', $filters['status']);
            })
            ->when(isset($filters['condition']) && $filters['condition'] !== 'all', function ($query) use ($filters): void {
                $query->where('condition', $filters['condition']);
            })
            ->when(! empty($filters['category_id']), function ($query) use ($filters): void {
                $query->where('category_id', $filters['category_id']);
            })
            ->latest()
            ->paginate($this->pageSize($request))
            ->withQueryString();

        return $this->paginated($products, fn (Product $product): array => $this->serialize($product));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules(creating: true));
        $photo = $data['photo'] ?? null;
        $photos = $data['photos'] ?? [];
        unset($data['photo'], $data['photos']);
        $product = Product::create($data);
        if ($photo) {
            $this->replacePrimaryImage($product, $photo->store('products', 'public'));
        }
        $this->appendImages($product, $photos);
        $this->audit('listing.created', $product, $data);

        return response()->json([
            'data' => $this->serialize($product->load(['seller:id,name', 'category:id,name_en,name_ar', 'primaryImage', 'images'])
                ->loadCount('orders')),
            'message' => __('admin.listing_saved'),
        ], 201);
    }

    public function show(Product $product): JsonResponse
    {
        return response()->json([
            'data' => $this->serialize($product->load(['seller:id,name', 'category:id,name_en,name_ar', 'primaryImage', 'images'])
                ->loadCount('orders')),
        ]);
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        $data = $request->validate($this->rules($product));
        $photo = $data['photo'] ?? null;
        $photos = $data['photos'] ?? [];
        $imageIdsToDelete = $data['images_to_delete'] ?? [];
        unset($data['photo'], $data['photos'], $data['images_to_delete']);
        $before = $product->only(array_keys($data));
        $product->update($data);
        $this->deleteImages($product, $imageIdsToDelete);
        if ($photo) {
            $this->replacePrimaryImage($product, $photo->store('products', 'public'));
        }
        $this->appendImages($product, $photos);
        $this->audit('listing.updated', $product, ['before' => $before, 'after' => $data]);

        return response()->json([
            'data' => $this->serialize($product->refresh()
                ->load(['seller:id,name', 'category:id,name_en,name_ar', 'primaryImage', 'images'])
                ->loadCount('orders')),
            'message' => __('admin.listing_updated'),
        ]);
    }

    public function destroyImage(Product $product, ProductImage $image): JsonResponse
    {
        abort_unless($image->product_id === $product->id, 404);
        $this->deleteImages($product, [$image->id]);

        return response()->json([
            'data' => $this->serialize($product->refresh()
                ->load(['seller:id,name', 'category:id,name_en,name_ar', 'primaryImage', 'images'])
                ->loadCount('orders')),
            'message' => __('admin.listing_image_deleted'),
        ]);
    }

    public function destroy(Product $product): JsonResponse
    {
        abort_if(
            $product->orders()->exists() || ProductComment::where('product_id', $product->id)->exists(),
            409,
            __('admin.listing_in_use')
        );

        $id = $product->id;
        $this->audit('listing.deleted', $product);
        $product->delete();

        return response()->json(['data' => ['id' => $id], 'message' => __('admin.listing_deleted')]);
    }

    private function rules(?Product $product = null, bool $creating = false): array
    {
        return [
            'category_id' => [$creating ? 'required' : 'sometimes', 'integer', 'exists:categories,id'],
            'seller_id' => $creating
                ? ['nullable', 'integer', Rule::exists('users', 'id')->where(fn ($query) => $query
                    ->where('role', 'user')
                    ->where('is_active', true))]
                : ['prohibited'],
            'inspection_id' => $creating ? ['nullable', 'integer', 'exists:maintenance_inspections,id'] : ['prohibited'],
            'name_en' => [$creating ? 'required' : 'sometimes', 'string', 'max:255'],
            'name_ar' => [$creating ? 'required' : 'sometimes', 'string', 'max:255'],
            'slug' => $product
                ? ['sometimes', 'string', 'alpha_dash', Rule::unique('products', 'slug')->ignore($product->id)]
                : [$creating ? 'required' : 'sometimes', 'string', 'alpha_dash', Rule::unique('products', 'slug')],
            'description' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'description_ar' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'price' => [$creating ? 'required' : 'sometimes', 'numeric', 'min:0', 'max:99999999.99'],
            'grade' => [$creating ? 'required' : 'sometimes', Rule::in(['A', 'B', 'C', 'D'])],
            'condition' => [$creating ? 'required' : 'sometimes', Rule::in(['new', 'excellent', 'good', 'fair', 'poor'])],
            'stock' => [$creating ? 'required' : 'sometimes', 'integer', 'min:0', 'max:1000000'],
            'status' => [$creating ? 'required' : 'sometimes', Rule::in(['draft', 'available', 'sold_out'])],
            'photo' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'photos' => ['sometimes', 'array', 'max:8'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'images_to_delete' => ['sometimes', 'array', 'max:8'],
            'images_to_delete.*' => ['integer', 'distinct'],
        ];
    }

    private function deleteImages(Product $product, array $imageIds): void
    {
        if ($imageIds === []) {
            return;
        }

        $images = $product->images()->whereIn('id', $imageIds)->get();
        $images->each(fn (ProductImage $image) => $image->delete());

        foreach ($images as $image) {
            if (
                ! filter_var($image->path, FILTER_VALIDATE_URL)
                && ! str_starts_with($image->path, 'images/')
                && ! str_starts_with($image->path, '/images/')
                && Storage::disk('public')->exists($image->path)
            ) {
                Storage::disk('public')->delete($image->path);
            }
        }

        $remaining = $product->images()->orderBy('sort_order')->orderBy('id')->get();
        if ($remaining->isNotEmpty() && ! $remaining->contains(fn (ProductImage $image) => $image->is_primary)) {
            $remaining->first()->update(['is_primary' => true]);
        }
    }

    private function appendImages(Product $product, array $photos): void
    {
        $currentMax = $product->images()->max('sort_order');
        $nextOrder = $currentMax === null ? 0 : (int) $currentMax + 1;
        $hasImages = $product->images()->exists();
        foreach ($photos as $photo) {
            $product->images()->create([
                'path' => $photo->store('products', 'public'),
                'is_primary' => ! $hasImages,
                'sort_order' => $nextOrder++,
            ]);
            $hasImages = true;
        }
    }

    private function replacePrimaryImage(Product $product, string $newPath): void
    {
        $image = $product->primaryImage()->first();
        if (! $image) {
            $product->images()->create([
                'path' => $newPath,
                'is_primary' => true,
                'sort_order' => 0,
            ]);

            return;
        }

        $oldPath = $image->path;
        $image->update(['path' => $newPath, 'is_primary' => true]);

        if (
            ! filter_var($oldPath, FILTER_VALIDATE_URL)
            && ! str_starts_with($oldPath, 'images/')
            && ! str_starts_with($oldPath, '/images/')
            && Storage::disk('public')->exists($oldPath)
        ) {
            Storage::disk('public')->delete($oldPath);
        }
    }

    private function serialize(Product $product): array
    {
        return [
            'id' => $product->id,
            'category_id' => $product->category_id,
            'category' => $product->category?->localized_name,
            'seller_id' => $product->seller_id,
            'seller' => $product->seller?->name,
            'inspection_id' => $product->inspection_id,
            'name_en' => $product->name_en,
            'name_ar' => $product->name_ar,
            'localized_name' => $product->localized_name,
            'slug' => $product->slug,
            'description' => $product->description,
            'description_ar' => $product->description_ar,
            'price' => $product->price,
            'grade' => $product->grade,
            'condition' => $product->condition,
            'primary_image_url' => $product->primaryImage?->url,
            'images' => $product->images->map(fn (ProductImage $image): array => [
                'id' => $image->id,
                'url' => $image->url,
                'is_primary' => $image->is_primary,
            ])->values(),
            'stock' => $product->stock,
            'status' => $product->status,
            'orders_count' => $product->orders_count ?? 0,
            'created_at' => $product->created_at?->toIso8601String(),
        ];
    }
}
