<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\GalleryImage;
use App\Services\ShopifyAdminService;
use App\Services\ShopifyStorefrontService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ShopifyController extends Controller
{
    /**
     * Slugs of the Shopify tag names shown under each product of the collection.
     *
     * @var array<int, string>
     */
    private const DISPLAYED_TAGS = ['categorie', 'collection-du-kit'];

    public function __construct(
        private ShopifyStorefrontService $storefront,
        private ShopifyAdminService $admin,
    ) {}

    public function index(): View
    {
        $fragments = $this->storefront->fetchProducts(4);
        $galleryImages = GalleryImage::ordered()->limit(3)->get();

        return view('shop.index', compact('fragments', 'galleryImages'));
    }

    public function products(): View
    {
        $products = $this->storefront->fetchProducts();
        $filterGroups = $this->buildFilterGroups($products);

        $products = collect($products)
            ->map(fn (array $product) => [
                ...$product,
                'priceFormatted' => number_format((float) $product['price'], 0, ',', ' ').' €',
                'displayTags' => collect($product['tags'])
                    ->filter(fn (string $value, string $name) => in_array(Str::slug($name), self::DISPLAYED_TAGS, true))
                    ->values()
                    ->all(),
            ])
            ->values()
            ->all();

        return view('shop.products', compact('products', 'filterGroups'));
    }

    public function product(string $id): View
    {
        $product = $this->storefront->fetchProduct($id);

        abort_if(! $product, 404);

        return view('shop.product', compact('product'));
    }

    /**
     * @param  array<int, array{tags: array<string, string>}>  $products
     * @return array<int, array{name: string, values: array<int, string>}>
     */
    private function buildFilterGroups(array $products): array
    {
        $values = [];

        foreach ($products as $product) {
            foreach ($product['tags'] as $name => $value) {
                $values[$name][$value] = true;
            }
        }

        return collect($values)
            ->map(fn (array $tagValues, string $name) => [
                'name' => $name,
                'values' => array_keys($tagValues),
            ])
            ->values()
            ->all();
    }

    public function howItWorks(): View
    {
        $faqs = Faq::active()->ordered()->get();

        return view('shop.how-it-works', compact('faqs'));
    }

    public function workshop(): View
    {
        return view('shop.workshop');
    }

    public function gallery(): View
    {
        $images = GalleryImage::ordered()->get();

        return view('shop.gallery', compact('images'));
    }

    public function custom(): View
    {
        return view('shop.custom-coming-soon');
    }

    public function thankYou(): View
    {
        return view('shop.thank-you');
    }

    public function terms(): View
    {
        return view('shop.legal.terms');
    }

    public function legalNotice(): View
    {
        return view('shop.legal.legal-notice');
    }

    public function shippingReturns(): View
    {
        return view('shop.legal.shipping-returns');
    }

    public function checkout(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.type' => ['required', 'in:variant'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.variantId' => ['required', 'string'],
        ]);

        $invoiceUrl = $this->admin->createDraftOrder($validated['items']);

        return response()->json(['redirect' => $invoiceUrl]);
    }
}
