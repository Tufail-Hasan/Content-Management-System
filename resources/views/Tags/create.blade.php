@extends('dashboard')

@section('content')

<div class="container mt-4">

    <h2>Add Tag ➕</h2>

    <div class="card shadow">
        <div class="card-body">

            <form action="{{ route('tags.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <button class="btn btn-success">Save</button>
                <a href="{{ route('tags.index') }}" class="btn btn-secondary">Back</a>

            </form>

        </div>
    </div>

</div>

@endsection
