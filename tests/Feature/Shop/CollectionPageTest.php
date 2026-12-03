<?php

namespace Tests\Feature\Shop;

use App\Services\ShopifyStorefrontService;
use Mockery\MockInterface;
use Tests\TestCase;

class CollectionPageTest extends TestCase
{
    public function test_collection_displays_whole_product_images_on_a_mat(): void
    {
        $this->withoutVite();

        $this->mock(ShopifyStorefrontService::class, function (MockInterface $mock): void {
            $mock->shouldReceive('fetchProducts')->andReturn([[
                'id' => 'gid://shopify/Product/1',
                'title' => 'Vague',
                'price' => '1200.00',
                'currency' => 'EUR',
                'image' => 'https://cdn.shopify.com/vague.jpg',
                'imageAlt' => 'Vague',
                'variantId' => 'gid://shopify/ProductVariant/1',
                'category' => 'Tableau',
                'tags' => ['Catégorie' => 'Mural'],
            ]]);
        });

        $this->get(route('shop.products'))
            ->assertOk()
            ->assertViewIs('shop.products')
            ->assertViewHas('products', fn (array $products) => $products[0]['image'] === 'https://cdn.shopify.com/vague.jpg')
            ->assertSee('aspect-square rounded-lg overflow-hidden bg-muted p-[13%]', false)
            ->assertSee('w-full h-full object-contain', false);
    }

    public function test_collection_shows_only_category_and_kit_collection_tags_under_products(): void
    {
        $this->withoutVite();

        $this->mock(ShopifyStorefrontService::class, function (MockInterface $mock): void {
            $mock->shouldReceive('fetchProducts')->andReturn([[
                'id' => 'gid://shopify/Product/1',
                'title' => 'Vague',
                'price' => '1200.00',
                'currency' => 'EUR',
                'image' => null,
                'imageAlt' => 'Vague',
                'variantId' => 'gid://shopify/ProductVariant/1',
                'category' => 'Tableau',
                'tags' => ['Catégorie' => 'Mural', 'Taille' => '60 × 90 cm', 'Collection du Kit' => 'Océan'],
            ]]);
        });

        $this->get(route('shop.products'))
            ->assertOk()
            ->assertSee("product.displayTags.join(' · ')", false)
            ->assertViewHas('products', fn (array $products) => $products[0]['displayTags'] === ['Mural', 'Océan'])
            ->assertViewHas('filterGroups', fn (array $groups) => collect($groups)->pluck('name')->contains('Taille'));
    }
}
