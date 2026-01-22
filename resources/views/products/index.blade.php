@extends("layouts.app")

@section("content")
        <div class="card mt-5">
            <div class="card-header"><h4>Product List</h4></div>
            <div class="card-body">

            @session("success")
                <div class="alert alert-success">
                    {{$value }}
                </div>
            @endsession

                <a href="{{ route('products.create') }}" class="btn btn-success btn-sm mb-3"><i class="fas fa-plus"></i> Add Product</a>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th width="50px">ID</th>
                            <th>Name</th>
                            <th>Details</th>
                            <th width="250px">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->details }}</td>
                            <td>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i>view</a>
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-info btn-sm"><i class="fas fa-pencil"></i>edit</a>

                                <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i>delete</button>
                            </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

@endsection             