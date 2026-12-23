{{--
| Shared form fields for create and edit.
| $facility is optional (null when creating).
--}}
@php $f = $facility ?? null; @endphp

<div class="fx-field">
    <label for="name">Facility name</label>
    <input type="text" id="name" name="name"
           value="{{ old('name', $f->name ?? '') }}"
           placeholder="e.g. Meeting Room 1" required>
    @error('name') <p class="fx-error">{{ $message }}</p> @enderror
</div>

<div class="fx-row">
    <div class="fx-field">
        <label for="location">Location</label>
        <input type="text" id="location" name="location"
               value="{{ old('location', $f->location ?? '') }}"
               placeholder="e.g. Building B, Floor 2" required>
        @error('location') <p class="fx-error">{{ $message }}</p> @enderror
    </div>

    <div class="fx-field">
        <label for="capacity">Capacity (people)</label>
        <input type="number" id="capacity" name="capacity" min="1"
               value="{{ old('capacity', $f->capacity ?? '') }}" required>
        @error('capacity') <p class="fx-error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="fx-field">
    <label for="status">Availability</label>
    <select id="status" name="status" required>
        <option value="available" @selected(old('status', $f->status ?? 'available') === 'available')>Available</option>
        <option value="unavailable" @selected(old('status', $f->status ?? 'available') === 'unavailable')>Unavailable</option>
    </select>
    @error('status') <p class="fx-error">{{ $message }}</p> @enderror
</div>

<div class="fx-field">
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4"
              placeholder="Equipment, rules, or other useful details">{{ old('description', $f->description ?? '') }}</textarea>
    @error('description') <p class="fx-error">{{ $message }}</p> @enderror
</div>
