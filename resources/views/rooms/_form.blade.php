<div class="grid gap-4 sm:grid-cols-3">
    <div>
        <label for="number" class="label">Številka sobe</label>
        <input type="text" id="number" name="number" value="{{ old('number', $room->number) }}" class="input">
        @error('number')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
    <div class="sm:col-span-2">
        <label for="name" class="label">Ime</label>
        <input type="text" id="name" name="name" value="{{ old('name', $room->name) }}" class="input">
        @error('name')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-4 grid gap-4 sm:grid-cols-2">
    <div>
        <label for="capacity" class="label">Kapaciteta (št. oseb)</label>
        <input type="number" id="capacity" name="capacity" value="{{ old('capacity', $room->capacity) }}" class="input">
        @error('capacity')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="price_per_night" class="label">Cena na noč (€)</label>
        <input type="text" id="price_per_night" name="price_per_night" value="{{ old('price_per_night', $room->price_per_night) }}" class="input">
        @error('price_per_night')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-4">
    <label for="description" class="label">Opis</label>
    <textarea id="description" name="description" rows="3" class="input">{{ old('description', $room->description) }}</textarea>
    @error('description')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

<input type="hidden" name="has_balcony" value="0">
<label class="mt-4 flex items-center gap-2 text-sm">
    <input type="checkbox" name="has_balcony" value="1" @checked(old('has_balcony', $room->has_balcony)) class="rounded border-slate-300">
    Soba ima balkon
</label>
