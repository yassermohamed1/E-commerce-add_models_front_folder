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
                                    <h5>Category Information</h5>
                                </div>
                                @if($errors->any())
                                <div class="alert alert-danger">
                                    <h3>Error Occured !</h3>
                                    <ul>
                                        @foreach($errors->all() as $error)
                                        <li>{{$error}}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif

                                <form method="POST" action="{{ route('categories.store') }}"
                                    class="theme-form theme-form-2 mega-form"
                                    enctype="multipart/form-data">
                                    @csrf

                                    {{-- Category Name --}}
                                    <div class="row align-items-center mb-4">
                                        <label class="form-label-title col-sm-3 mb-0">Category Name</label>
                                        <div class="col-sm-9">
                                            <x-input class="form-control" name="name" type="text" />
                                        </div>
                                    </div>

                                    {{-- Description --}}
                                    <div class="row align-items-center mb-4">
                                        <label class="form-label-title col-sm-3 mb-0">Category Description</label>
                                        <div class="col-sm-9">
                                            <x-textarea class="form-control"
                                                name="description"
                                                placeholder="Category Description" />
                                        </div>
                                    </div>

                                    {{-- Parent category --}}
                                    <div class=" row align-items-center mb-4">
                                        <label class="form-label-title col-sm-3 mb-0">Category Parent</label>
                                        <div class="col-sm-9">
                                            <select name="parent_id" class="form-control">
                                                <option value="">Primary category</option>
                                                @foreach ($parents as $parent)
                                                <option value="{{ $parent->id }}">{{ $parent->name }}</option>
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
                                    </div>

                                    {{-- Submit --}}
                                    <div class="mt-3">
                                        <button type="submit" class="btn btn-primary">Add</button>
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