@extends('layouts.app')

@section('title', 'Add Category')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                <h4 class="mb-0 text-white">Add Category</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('categories.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="cat_name" class="form-label">Category Name</label>
                        <input type="text" name="cat_name" id="cat_name" class="form-control"
                               placeholder="Category Name" required>
                    </div>

                    <div class="mb-3">
                        <label for="cat_color" class="form-label">Category Color</label>
                        <input type="text" name="cat_color" id="cat_color" class="form-control"
                               placeholder="Category Color" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
