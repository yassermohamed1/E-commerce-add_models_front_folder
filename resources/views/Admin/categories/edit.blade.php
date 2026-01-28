@extends('layouts.admin')
@section('content')

<div class="page-body">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="row">
                    <div class="col-sm-8 m-auto">
                        <div class="card">
                            <div class="card-body">

                                <div class="card-header-2">
                                    <h5>Edit Category Information</h5>
                                </div>

                                <form method="POST" action="{{ route('categories.update',$category->id) }}"
                                    class="theme-form theme-form-2 mega-form"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    {{-- Category Name --}}
                                    <div class="row align-items-center mb-4">
                                        <label class="form-label-title col-sm-3 mb-0">Category Name</label>
                                        <div class="col-sm-9">
                                            <input class="form-control" type="text"
                                                name="name" placeholder="Category Name"
                                                value="{{$category->name}}" required>
                                        </div>
                                    </div>

                                    {{-- Description --}}
                                    <div class="row align-items-center mb-4">
                                        <label class="form-label-title col-sm-3 mb-0">Category Description</label>
                                        <div class="col-sm-9">
                                            <textarea class="form-control"
                                                name="description"
                                                placeholder="Category Description"
                                                required>{{$category->description}}</textarea>
                                        </div>
                                    </div>

                                    {{-- Parent category --}}
                                    <div class="row align-items-center mb-4">
                                        <label class="form-label-title col-sm-3 mb-0">Category Parent</label>
                                        <div class="col-sm-9">
                                            <select name="parent_id" class="form-control">
                                                <option value="">Primary category</option>
                                                @foreach ($parents as $parent)
                                                <option value="{{ $parent->id }}" @selected($category->parent_id==$parent->id)>{{ $parent->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    {{-- Image --}}
                                    <div class="row align-items-center mb-4">
                                        <label class="form-label-title col-sm-3 mb-0">Category Image</label>
                                        <div class="col-sm-9">
                                            <input class="form-control" type="file" name="image">
                                        </div>
                                        @if($category->image)
                                        <img src="{{ asset('storage/'.$category->image) }}"
                                            alt="{{ $category->name }}"
                                            style="width: 150px; height: 70px; object-fit: cover; border-radius: 5px;">
                                        @endif
                                    </div>

                                    {{-- Submit --}}
                                    <div class="mt-3">
                                        <button type="submit" class="btn btn-primary">Save Change</button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection