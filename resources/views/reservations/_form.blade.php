<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="guest_id" class="label">Gost</label>
        <select id="guest_id" name="guest_id" class="input">
            <option value="">Izberite gosta</option>
            @foreach ($guests as $guest)
                <option value="{{ $guest->id }}" @selected(old('guest_id', $reservation->guest_id) == $guest->id)>{{ $guest->last_name }} {{ $guest->first_name }}</option>
            @endforeach
        </select>
        @error('guest_id')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="room_id" class="label">Soba</label>
        <select id="room_id" name="room_id" class="input">
            <option value="">Izberite sobo</option>
            @foreach ($rooms as $room)
                <option value="{{ $room->id }}" @selected(old('room_id', $reservation->room_id) == $room->id)>{{ $room->number }} - {{ $room->name }} ({{ $room->capacity }} os.)</option>
            @endforeach
        </select>
        @error('room_id')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-4 grid gap-4 sm:grid-cols-3">
    <div>
        <label for="check_in" class="label">Prihod</label>
        <input type="date" id="check_in" name="check_in" value="{{ old('check_in', $reservation->check_in?->format('Y-m-d')) }}" class="input">
        @error('check_in')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="check_out" class="label">Odhod</label>
        <input type="date" id="check_out" name="check_out" value="{{ old('check_out', $reservation->check_out?->format('Y-m-d')) }}" class="input">
        @error('check_out')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="guests_count" class="label">Število oseb</label>
        <input type="number" id="guests_count" name="guests_count" value="{{ old('guests_count', $reservation->guests_count) }}" class="input">
        @error('guests_count')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-4">
    <label for="note" class="label">Opomba</label>
    <textarea id="note" name="note" rows="3" class="input">{{ old('note', $reservation->note) }}</textarea>
    @error('note')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

<input type="hidden" name="is_confirmed" value="0">
<label class="mt-4 flex items-center gap-2 text-sm">
    <input type="checkbox" name="is_confirmed" value="1" @checked(old('is_confirmed', $reservation->is_confirmed)) class="rounded border-slate-300">
    Rezervacija je potrjena
</label>
