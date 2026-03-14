@extends('dashboard')

@section('content')

<div class="container mt-4">

    <h2>Add Category ➕</h2>

    <div class="card shadow">
        <div class="card-body">

            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description"
                              class="form-control"></textarea>
                </div>

                <button class="btn btn-success">Save</button>
                <a href="{{ route('categories.index') }}"
                   class="btn btn-secondary">Back</a>

            </form>

        </div>
    </div>

</div>

@endsection
