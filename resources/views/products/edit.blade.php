@extends("layouts.app")

@section("content")
        <div class="card mt-5">
            <div class="card-header"><h4>Product Edit</h4></div>
            <div class="card-body">
                <a href="{{ route('products.index') }}" class="btn btn-info btn-sm mb-3"><i class="fas fa-arrow-left"></i>Back</a>
               
                <form action="{{ route('products.update', $product->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Product Name</label>
                        <input type="text" class="form-control"  name="name" placeholder="Name" value="{{ $product->name }}">
                        @error('name')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="details" class="form-label">Product Details</label>
                        <textarea class="form-control" name="details" rows="3" placeholder="Detials">{{ $product->details }}</textarea>
                        @error('details')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i>Submit</button>
 @endsection