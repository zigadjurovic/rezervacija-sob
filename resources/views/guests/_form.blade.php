<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="first_name" class="label">Ime</label>
        <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $guest->first_name) }}" class="input">
        @error('first_name')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="last_name" class="label">Priimek</label>
        <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $guest->last_name) }}" class="input">
        @error('last_name')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-4">
    <label for="email" class="label">E-naslov</label>
    <input type="text" id="email" name="email" value="{{ old('email', $guest->email) }}" class="input">
    @error('email')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

<div class="mt-4 grid gap-4 sm:grid-cols-2">
    <div>
        <label for="phone" class="label">Telefon</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $guest->phone) }}" class="input">
        @error('phone')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="country" class="label">Država</label>
        <input type="text" id="country" name="country" value="{{ old('country', $guest->country) }}" class="input">
        @error('country')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
</div>
