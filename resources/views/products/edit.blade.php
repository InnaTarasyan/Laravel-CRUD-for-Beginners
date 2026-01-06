<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Product - Management System</title>
    
    {{-- Include Vite CSS --}}
    @vite(['resources/css/app.css'])
</head>
<body>
    {{-- Main container for the edit product page --}}
    <div class="product-container">
        
        {{-- Page header with title and description --}}
        <div class="page-header">
            <h1>Edit Product</h1>
            <p>Update product information</p>
        </div>

        {{-- Error messages alert --}}
        @if($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form wrapper with card styling --}}
        <div class="form-wrapper">
            <form method="post" action="{{ route('product.update', ['product' => $product]) }}" class="form">
                @csrf 
                @method('put')

                {{-- Product Name Field --}}
                <div class="form-group">
                    <label for="name" class="form-label required">Product Name</label>
                    <input 
                        type="text" 
                        id="name"
                        name="name" 
                        placeholder="Enter product name" 
                        class="form-input @error('name') error @enderror"
                        value="{{ old('name', $product->name) }}"
                        required
                        autofocus
                    />
                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                    <span class="form-help">Enter a descriptive name for your product</span>
                </div>

                {{-- Quantity Field --}}
                <div class="form-group">
                    <label for="qty" class="form-label required">Quantity</label>
                    <input 
                        type="number" 
                        id="qty"
                        name="qty" 
                        placeholder="Enter quantity" 
                        class="form-input @error('qty') error @enderror"
                        value="{{ old('qty', $product->qty) }}"
                        min="0"
                        step="1"
                        required
                    />
                    @error('qty')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                    <span class="form-help">Enter the number of items in stock</span>
                </div>

                {{-- Price Field --}}
                <div class="form-group">
                    <label for="price" class="form-label required">Price</label>
                    <div class="input-group">
                        <span class="input-group-icon">$</span>
                        <input 
                            type="number" 
                            id="price"
                            name="price" 
                            placeholder="0.00" 
                            class="form-input @error('price') error @enderror"
                            value="{{ old('price', $product->price) }}"
                            min="0"
                            step="0.01"
                            required
                        />
                    </div>
                    @error('price')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                    <span class="form-help">Enter the product price in dollars</span>
                </div>

                {{-- Description Field --}}
                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea 
                        id="description"
                        name="description" 
                        placeholder="Enter product description (optional)" 
                        class="form-textarea @error('description') error @enderror"
                        rows="4"
                    >{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                    <span class="form-help">Provide additional details about the product</span>
                </div>

                {{-- Form action buttons --}}
                <div class="form-actions">
                    <a href="{{ route('product.index') }}" class="btn btn-cancel">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-submit">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20" style="margin-right: 0.5rem;">
                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                        </svg>
                        Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
