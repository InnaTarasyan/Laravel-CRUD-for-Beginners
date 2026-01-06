<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Products - Management System</title>
    
    {{-- Include Vite CSS --}}
    @vite(['resources/css/app.css'])
</head>
<body>
    {{-- Main container for the product page --}}
    <div class="product-container">
        
        {{-- Page header with title and description --}}
        <div class="page-header">
            <h1>Product Management</h1>
            <p>Manage your product inventory with ease</p>
        </div>

        {{-- Success message alert --}}
        @if(session()->has('success'))
            <div class="alert alert-success">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Action bar with create button --}}
        <div class="action-bar">
            <a href="{{ route('product.create') }}" class="btn btn-primary">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20" style="margin-right: 0.5rem;">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
                </svg>
                Create New Product
            </a>
        </div>

        {{-- Products display section --}}
        <div class="products-wrapper">
            @if($products->count() > 0)
                {{-- Desktop table view --}}
                <table class="products-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td><strong>{{ $product->name }}</strong></td>
                                <td>{{ $product->qty }}</td>
                                <td class="price-cell">${{ number_format($product->price, 2) }}</td>
                                <td class="description-cell" title="{{ $product->description }}">
                                    {{ $product->description ?? 'N/A' }}
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('product.edit', ['product' => $product]) }}" class="btn btn-edit">
                                            Edit
                                        </a>
                                        <form method="post" action="{{ route('product.destroy', ['product' => $product]) }}" class="delete-form">
                                            @csrf 
                                            @method('delete')
                                            <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this product?')">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Mobile card view (hidden on desktop) --}}
                <div class="products-grid">
                    @foreach($products as $product)
                        <div class="product-card">
                            {{-- Card header with title and ID --}}
                            <div class="product-card-header">
                                <h3 class="product-card-title">{{ $product->name }}</h3>
                                <span class="product-card-id">#{{ $product->id }}</span>
                            </div>
                            
                            {{-- Card body with product details --}}
                            <div class="product-card-body">
                                <div class="product-card-field">
                                    <span class="product-card-label">Quantity</span>
                                    <span class="product-card-value">{{ $product->qty }}</span>
                                </div>
                                <div class="product-card-field">
                                    <span class="product-card-label">Price</span>
                                    <span class="product-card-value product-card-price">${{ number_format($product->price, 2) }}</span>
                                </div>
                                <div class="product-card-field product-card-description">
                                    <span class="product-card-label">Description</span>
                                    <span class="product-card-value">{{ $product->description ?? 'N/A' }}</span>
                                </div>
                            </div>
                            
                            {{-- Card actions --}}
                            <div class="product-card-actions">
                                <a href="{{ route('product.edit', ['product' => $product]) }}" class="btn btn-edit">
                                    Edit
                                </a>
                                <form method="post" action="{{ route('product.destroy', ['product' => $product]) }}" class="delete-form">
                                    @csrf 
                                    @method('delete')
                                    <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this product?')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                {{-- Empty state when no products exist --}}
                <div class="empty-state">
                    <div class="empty-state-icon">📦</div>
                    <h3>No Products Yet</h3>
                    <p>Get started by creating your first product.</p>
                    <a href="{{ route('product.create') }}" class="btn btn-primary">
                        Create Your First Product
                    </a>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
