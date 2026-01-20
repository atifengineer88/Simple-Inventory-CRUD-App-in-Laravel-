@extends('layout')

@section('content')
<div class="card">
    <div class="card-header">
        Add New Product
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

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
          
            <div class="mb-3">
                <label class="form-label">Name:</label>
                <input type="text" name="name" class="form-control" placeholder="Name">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Price:</label>
                <input type="number" step="0.01" name="price" class="form-control" placeholder="Price">
            </div>

            <div class="mb-3">
                <label class="form-label">Description:</label>
                <textarea class="form-control" style="height:150px" name="description" placeholder="Description"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Image:</label>
                <input type="file" name="image" class="form-control">
            </div>

            <button type="submit" class="btn btn-success">Submit</button>
        </form>
    </div>
</div>
@endsection