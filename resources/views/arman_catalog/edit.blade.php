<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="{{ asset('ArmanStyleSheet.css') }}">
</head>
<body>

    <div class="crud-container">
        <div class="crud-header">
            <h1>Edit Product</h1>
            <p>Update the product information below.</p>
        </div>

        @if ($errors->any())
            <div class="form-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.update', $product->id) }}"
              method="POST" class="crud-form">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="name"
                       value="{{ old('name', $product->name) }}" required>
            </div>

            <div class="form-group">
                <label>Brand</label>
                <input type="text" name="brand"
                       value="{{ old('brand', $product->brand) }}" required>
            </div>

            <div class="form-group">
                <label>Price</label>
                <input type="number" name="price" step="0.01" min="0"
                       value="{{ old('price', $product->price) }}" required>
            </div>

            <div class="form-group">
                <label>Color</label>
                <input type="text" name="color"
                       value="{{ old('color', $product->color) }}">
            </div>

            <div class="form-group">
                <label>Size</label>
                <input type="text" name="size"
                       value="{{ old('size', $product->size) }}">
            </div>

            <div class="form-group">
                <label>Weight</label>
                <input type="number" name="weight" step="0.01" min="0"
                       value="{{ old('weight', $product->weight) }}">
            </div>

            <div class="form-group">
                <label>Length</label>
                <input type="number" name="length" step="0.01" min="0"
                       value="{{ old('length', $product->length) }}">
            </div>

            <div class="form-group">
                <label>Width</label>
                <input type="number" name="width" step="0.01" min="0"
                       value="{{ old('width', $product->width) }}">
            </div>

            <div class="form-group">
                <label>Height</label>
                <input type="number" name="height" step="0.01" min="0"
                       value="{{ old('height', $product->height) }}">
            </div>

            <div class="crud-actions">
                <a href="{{ route('products.index') }}"
                   class="btn-crud btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn-crud btn-primary">
                    Update Product
                </button>
            </div>

        </form>
    </div>

</body>
</html>