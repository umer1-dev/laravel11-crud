@php
    $isEdit = isset($user);
@endphp

<form method="POST" action="{{ $isEdit ? route('users.update', $user->id) : route('users.store') }}">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input
            type="text"
            class="form-control @error('name') is-invalid @enderror"
            id="name"
            name="name"
            value="{{ old('name', $isEdit ? $user->name : '') }}"
            required
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input
            type="email"
            class="form-control @error('email') is-invalid @enderror"
            id="email"
            name="email"
            value="{{ old('email', $isEdit ? $user->email : '') }}"
            required
        >
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">
            Password
            @if($isEdit)
                <small class="text-muted">(Leave blank if you don’t want to change)</small>
            @endif
        </label>
        <input
            type="password"
            class="form-control @error('password') is-invalid @enderror"
            id="password"
            name="password"
            {{ $isEdit ? '' : 'required' }}
        >
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password_confirmation" class="form-label">Confirm Password</label>
        <input
            type="password"
            class="form-control"
            id="password_confirmation"
            name="password_confirmation"
            {{ $isEdit ? '' : 'required' }}
        >
    </div>

    <button type="submit" class="btn btn-success">{{ $isEdit ? 'Update' : 'Create' }}</button>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
</form>
