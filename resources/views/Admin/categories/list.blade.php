@extends('layouts.admin')

@section('content')

<div class="page-body">
    <x-alert />
    <form action="{{ URL::current() }}" method="get" class="d-flex justify-content-between mb-2">
        <x-input name="name" placeholder="name" type="text" :value="request('name')" />

        <button type="submit" class="btn btn-primary mx-2">Filter</button>
    </form>

    <!-- All Category Table Start -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card card-table">
                    <div class="card-body">
                        <div class="title-header option-title">
                            <h5>All Category</h5>
                            <form class="d-inline-flex gap-2">
                                <a href="{{ route('categories.create') }}"
                                    class="btn btn-theme d-flex align-items-center">
                                    <i data-feather="plus-square"></i> Add New
                                </a>

                                <a href="{{ route('categories.trash') }}"
                                    class="btn btn-theme d-flex align-items-center">
                                    <i data-feather="trash-2"></i> Trash
                                </a>
                            </form>
                        </div>

                        <div class="table-responsive category-table">
                            <div>
                                <table class="table all-package theme-table" id="table_id">
                                    <thead>
                                        <tr>
                                            <th>image</th>
                                            <th>id</th>
                                            <th>Category Name</th>
                                            <th>#products</th>
                                            <th>description</th>
                                            <th>parent</th>

                                            <th>slug</th>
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


                                            <td>{{$category->id}}</td>
                                            <td>
                                                <a href="{{ route('categories.show', $category->id) }}">
                                                    {{ $category->name }}
                                                </a>
                                            </td>


                                            <th>{{$category-> products_count}}</th>
                                            <td>{{$category->description}}</td>

                                            <td>{{ $category->parent->name }}</td>

                                            <td>{{$category->slug}}</td>
                                            <td>
                                                <ul>
                                                    <li>
                                                        <a href="#">
                                                            <i class="ri-eye-line"></i>
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <a href="{{ route('categories.edit', $category->id) }}">
                                                            <i class="ri-pencil-line"></i>
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <form action="{{ route('categories.delete', $category->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Are you sure you want to delete this category? This action cannot be undone.')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm"><i
                                                                    class="ri-delete-bin-line"></i></button>
                                                        </form>
                                                    </li>

                                                </ul>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td class="fs-5">
                                                No categories defind
                                            </td>
                                        </tr>

                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{$categories->links()}};
    <!-- All Category Table Ends-->

</div>


@endsection