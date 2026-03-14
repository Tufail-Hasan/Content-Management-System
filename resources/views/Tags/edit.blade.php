@extends('dashboard')

@section('content')

<div class="container mt-4">

    <h2>Edit Tag ✏️</h2>

    <div class="card shadow">
        <div class="card-body">

            <form action="{{ route('tags.update', $tag->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" value="{{ $tag->name }}" class="form-control" required>
                </div>

                <button class="btn btn-primary">Update</button>
                <a href="{{ route('tags.index') }}" class="btn btn-secondary">Back</a>

            </form>

        </div>
    </div>

</div>

@endsection
