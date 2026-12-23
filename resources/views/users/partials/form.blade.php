{{-- Expects: $user (nullable), $roles --}}
@php $user = $user ?? null; @endphp
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <div>
        <label class="label" for="name">নাম *</label>
        <input id="name" name="name" class="input" value="{{ old('name', $user?->name) }}" required>
        <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
    </div>
    <div>
        <label class="label" for="email">ইমেইল *</label>
        <input id="email" name="email" type="email" class="input" value="{{ old('email', $user?->email) }}" required>
        <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
    </div>
    <div>
        <label class="label" for="u_role">রোল *</label>
        <select id="u_role" name="u_role" class="input" required>
            <option value="">রোল বাছুন</option>
            @foreach ($roles as $role)
                <option value="{{ $role->role_id }}" @selected((string) old('u_role', $user?->u_role) === (string) $role->role_id)>{{ $role->role_name }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('u_role')" class="mt-1.5" />
    </div>
    <div>
        <label class="label" for="password">পাসওয়ার্ড {{ $user ? '(খালি রাখলে আগেরটাই থাকবে)' : '*' }}</label>
        <input id="password" name="password" type="password" class="input" {{ $user ? '' : 'required' }}>
        <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
    </div>
    <div>
        <label class="label" for="password_confirmation">পাসওয়ার্ড আবার লিখুন</label>
        <input id="password_confirmation" name="password_confirmation" type="password" class="input">
    </div>
</div>
