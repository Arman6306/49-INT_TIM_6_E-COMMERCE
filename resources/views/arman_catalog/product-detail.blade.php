<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} | Product Detail</title>
    <link rel="stylesheet" href="{{ asset('ArmanStyleSheet.css') }}">
</head>
<body>

    <h1>Product Detail</h1>

    <a href="{{ route('products.index') }}">Back to Products</a>

    <div class="product">
        <h2>{{ $product->name }}</h2>

        <p>Brand: {{ $product->brand }}</p>
        <p>Price: ${{ number_format($product->price, 2) }}</p>
        <p>Color: {{ $product->color ?? '-' }}</p>
        <p>Size: {{ $product->size ?? '-' }}</p>
        <p>Weight: {{ $product->weight ?? '-' }} g</p>

        <p>
            Dimensions:
            {{ $product->length ?? '-' }} ×
            {{ $product->width ?? '-' }} ×
            {{ $product->height ?? '-' }} cm
        </p>

        <a href="{{ route('products.edit', $product->id) }}">
            Edit Product
        </a>
    </div>

</body>
</html>