@extends('layouts.admin')

@section('content')

<div class="page-body">
    <x-alert />
    <form action="{{ URL::current() }}" method="get" class="d-flex justify-content-between mb-2">
        <x-input name="name" placeholder="name" type="text" :value="request('name')" />
        <button type="submit" class="btn btn-primary mx-2">Filter</button>
    </form>

    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card card-table">
                    <div class="card-body">
                        <div class="title-header option-title">
                            <h5>Trashed Categories</h5>
                        </div>

                        <div class="table-responsive category-table">
                            <table class="table all-package theme-table" id="table_id">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>ID</th>
                                        <th>Category Name</th>
                                        <th>Description</th>
                                        <th>Slug</th>
                                        <th>Options</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($categories as $category)
                                    <tr>
                                        <td style="display: flex; justify-content: center; align-items: center;">
                                            <img src="{{ asset('storage/'.$category->image) }}"
                                                alt="{{ $category->name }}"
                                                style="width: 120px; height: 60px; object-fit: cover; border-radius: 5px;">
                                        </td>

                                        <td>{{ $category->id }}</td>
                                        <td>{{ $category->name }}</td>
                                        <td>{{ $category->description }}</td>
                                        <td>{{ $category->slug }}</td>

                                        <td class="d-flex">

                                            {{-- Restore --}}
                                            <form action="{{ route('categories.restore', $category->id) }}"
                                                method="POST" class="me-2"
                                                onsubmit="return confirm('Are you sure you want to restore this category?')">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-success btn-sm">Restore</button>
                                            </form>

                                            {{-- Force Delete --}}
                                            <form action="{{ route('categories.forceDelete', $category->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to permanently delete this category? This cannot be undone.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>

                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center fs-5">
                                            No trashed categories found.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{ $categories->links() }}

                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection