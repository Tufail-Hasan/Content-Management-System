@extends('dashboard')

@section('content')

<div class="container mt-4">

    <h2>Edit Comment ✏️</h2>

    <div class="card shadow">
        <div class="card-body">

            <form action="{{ route('comments.update', $comment->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Post</label>
                    <select name="post_id" class="form-control" required>
                        @foreach($posts as $post)
                            <option value="{{ $post->id }}"
                                {{ $comment->post_id == $post->id ? 'selected' : '' }}>
                                {{ $post->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name"
                           value="{{ $comment->name }}"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email"
                           value="{{ $comment->email }}"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Comment</label>
                    <textarea name="comment"
                              class="form-control"
                              rows="4" required>{{ $comment->comment }}</textarea>
                </div>

                <button class="btn btn-primary">Update</button>
                <a href="{{ route('comments.index') }}"
                   class="btn btn-secondary">Back</a>

            </form>

        </div>
    </div>

</div>

@endsection
