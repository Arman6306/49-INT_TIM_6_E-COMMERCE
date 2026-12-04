<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Catalog</title>
    <link rel="stylesheet" href="{{ asset('ArmanStyleSheet.css') }}">
</head>
<body>

    <h1>Product Catalog</h1>
    <h2>Welcome!</h2>
    <p>Find our products from different brands.</p>

    <nav>
        <a href="{{ route('products.index') }}">Products</a>
    </nav>

    <div class="crud-container">
        <div class="crud-header">
            <h1>Our Products</h1>
            <p>Manage your product collection.</p>
            <a href="{{ route('products.create') }}" class="btn-crud btn-primary">
                + Add New Product
            </a>
        </div>

        @if(session('success'))
            <p class="success-message">{{ session('success') }}</p>
        @endif

        <div class="product-list">
            @forelse($products as $product)
                <div class="product">
                    <h3>{{ $product->name }}</h3>
                    <p>Brand: {{ $product->brand }}</p>
                    <p>Price: ${{ number_format($product->price, 2) }}</p>
                    <p>Color: {{ $product->color ?? 'N/A' }}</p>
                    <p>Size: {{ $product->size ?? 'N/A' }}</p>

                    <div class="crud-actions">
                        <a href="{{ route('products.show', $product->id) }}"
                           class="btn-crud btn-secondary">View</a>

                        <a href="{{ route('products.edit', $product->id) }}"
                           class="btn-crud btn-primary">Edit</a>

                        <form action="{{ route('products.destroy', $product->id) }}"
                              method="POST"
                              onsubmit="return confirm('Delete this product?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-crud btn-danger">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p>No products available yet. Add your first product!</p>
            @endforelse
        </div>
    </div>

</body>
</html>