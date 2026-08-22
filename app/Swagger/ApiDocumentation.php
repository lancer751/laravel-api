<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Info(title: 'Laravel Products API', version: '1.0.0', description: 'CRUD API for products and categories.')]
#[OA\Server(url: '/api', description: 'Application API')]
#[OA\Tag(name: 'Products')]
#[OA\Tag(name: 'Categories')]
#[OA\Schema(
    schema: 'Category',
    required: ['id', 'name'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', format: 'int64', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Electronics'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
)]
#[OA\Schema(
    schema: 'Product',
    required: ['id', 'name', 'description', 'price', 'stock', 'category_id'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', format: 'int64', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Wireless Keyboard'),
        new OA\Property(property: 'description', type: 'string', example: 'Bluetooth mechanical keyboard'),
        new OA\Property(property: 'price', type: 'number', format: 'float', example: 49.99),
        new OA\Property(property: 'stock', type: 'integer', example: 25),
        new OA\Property(property: 'category_id', type: 'integer', example: 1),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
)]
class ApiDocumentation
{
    #[OA\Get(path: '/products', tags: ['Products'], summary: 'List products', responses: [
        new OA\Response(response: 200, description: 'Product list', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Product'))),
    ])]
    public function listProducts(): void {}

    #[OA\Post(path: '/products', tags: ['Products'], summary: 'Create a product', requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(example: ['name' => 'Wireless Keyboard', 'description' => 'Bluetooth mechanical keyboard', 'price' => 49.99, 'stock' => 25, 'category_id' => 1])), responses: [
        new OA\Response(response: 201, description: 'Product created', content: new OA\JsonContent(ref: '#/components/schemas/Product')),
        new OA\Response(response: 422, description: 'Validation error'),
    ])]
    public function createProduct(): void {}

    #[OA\Get(path: '/products/{product}', tags: ['Products'], summary: 'Get a product', parameters: [new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [
        new OA\Response(response: 200, description: 'Product', content: new OA\JsonContent(ref: '#/components/schemas/Product')),
        new OA\Response(response: 404, description: 'Product not found'),
    ])]
    public function showProduct(): void {}

    #[OA\Put(path: '/products/{product}', tags: ['Products'], summary: 'Update a product', parameters: [new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/Product')), responses: [new OA\Response(response: 200, description: 'Product updated', content: new OA\JsonContent(ref: '#/components/schemas/Product')), new OA\Response(response: 422, description: 'Validation error')])]
    #[OA\Patch(path: '/products/{product}', tags: ['Products'], summary: 'Partially update a product', parameters: [new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/Product')), responses: [new OA\Response(response: 200, description: 'Product updated', content: new OA\JsonContent(ref: '#/components/schemas/Product'))])]
    public function updateProduct(): void {}

    #[OA\Delete(path: '/products/{product}', tags: ['Products'], summary: 'Delete a product', parameters: [new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 204, description: 'Product deleted')])]
    public function deleteProduct(): void {}

    #[OA\Get(path: '/categories', tags: ['Categories'], summary: 'List categories', responses: [new OA\Response(response: 200, description: 'Category list', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Category')))])]
    public function listCategories(): void {}

    #[OA\Post(path: '/categories', tags: ['Categories'], summary: 'Create a category', requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(example: ['name' => 'Electronics'])), responses: [new OA\Response(response: 201, description: 'Category created', content: new OA\JsonContent(ref: '#/components/schemas/Category')), new OA\Response(response: 422, description: 'Validation error')])]
    public function createCategory(): void {}

    #[OA\Get(path: '/categories/{category}', tags: ['Categories'], summary: 'Get a category', parameters: [new OA\Parameter(name: 'category', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'Category', content: new OA\JsonContent(ref: '#/components/schemas/Category')), new OA\Response(response: 404, description: 'Category not found')])]
    public function showCategory(): void {}

    #[OA\Put(path: '/categories/{category}', tags: ['Categories'], summary: 'Update a category', parameters: [new OA\Parameter(name: 'category', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(example: ['name' => 'Home Electronics'])), responses: [new OA\Response(response: 200, description: 'Category updated', content: new OA\JsonContent(ref: '#/components/schemas/Category')), new OA\Response(response: 422, description: 'Validation error')])]
    #[OA\Patch(path: '/categories/{category}', tags: ['Categories'], summary: 'Partially update a category', parameters: [new OA\Parameter(name: 'category', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(example: ['name' => 'Home Electronics'])), responses: [new OA\Response(response: 200, description: 'Category updated', content: new OA\JsonContent(ref: '#/components/schemas/Category'))])]
    public function updateCategory(): void {}

    #[OA\Delete(path: '/categories/{category}', tags: ['Categories'], summary: 'Delete a category', parameters: [new OA\Parameter(name: 'category', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 204, description: 'Category deleted')])]
    public function deleteCategory(): void {}
}
