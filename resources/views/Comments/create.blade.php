@extends('dashboard')

@section('content')

<div class="container mt-4">

    <h2>Add Comment ➕</h2>

    <div class="card shadow">
        <div class="card-body">

            <form action="{{ route('comments.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Post</label>
                    <select name="post_id" class="form-control" required>
                        <option value="">-- Select Post --</option>
                        @foreach($posts as $post)
                            <option value="{{ $post->id }}">
                                {{ $post->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Comment</label>
                    <textarea name="comment"
                              class="form-control"
                              rows="4" required></textarea>
                </div>

                <button class="btn btn-success">Save</button>
                <a href="{{ route('comments.index') }}"
                   class="btn btn-secondary">Back</a>

            </form>

        </div>
    </div>

</div>

@endsection
