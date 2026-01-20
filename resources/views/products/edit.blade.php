@extends('layout')

@section('content')
<div class="card">
    <div class="card-header">
        Edit Product
        <a class="btn btn-secondary btn-sm float-end" href="{{ route('products.index') }}"> Back</a>
    </div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.update',$product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
      
            <div class="mb-3">
                <label class="form-label">Name:</label>
                <input type="text" name="name" value="{{ $product->name }}" class="form-control" placeholder="Name">
            </div>

            <div class="mb-3">
                <label class="form-label">Price:</label>
                <input type="number" step="0.01" name="price" value="{{ $product->price }}" class="form-control" placeholder="Price">
            </div>

            <div class="mb-3">
                <label class="form-label">Description:</label>
                <textarea class="form-control" style="height:150px" name="description" placeholder="Description">{{ $product->description }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Current Image:</label><br>
                <img src="{{ asset('images/'.$product->image) }}" width="100px" class="mb-2">
                <input type="file" name="image" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection