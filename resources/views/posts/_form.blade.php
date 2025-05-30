@php
    $isEdit = isset($post);
@endphp

<form method="POST" action="{{ $isEdit ? route('posts.update', $post->id) : route('posts.store') }}">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input
            type="text"
            class="form-control @error('title') is-invalid @enderror"
            id="title"
            name="title"
            value="{{ old('title', $isEdit ? $post->title : '') }}"
            required
        >
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="body" class="form-label">Body</label>
        <textarea
            class="form-control @error('body') is-invalid @enderror"
            id="body"
            name="body"
            rows="5"
            required
        >{{ old('body', $isEdit ? $post->body : '') }}</textarea>
        @error('body')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Status</label>
        <div class="form-check">
            <input
                class="form-check-input"
                type="radio"
                name="status"
                id="statusDraft"
                value="0"
                {{ old('status', $isEdit ? $post->status : '1') == '0' ? 'checked' : '' }}
            >
            <label class="form-check-label" for="statusDraft">Draft</label>
        </div>
        <div class="form-check">
            <input
                class="form-check-input"
                type="radio"
                name="status"
                id="statusPublished"
                value="1"
                {{ old('status', $isEdit ? $post->status : '1') == '1' ? 'checked' : '' }}
            >
            <label class="form-check-label" for="statusPublished">Published</label>
        </div>
        @error('status')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>


    <button type="submit" class="btn btn-success">{{ $isEdit ? 'Update' : 'Create' }}</button>
    <a href="{{ route('posts.index') }}" class="btn btn-secondary">Cancel</a>
</form>
