{{--
| Delete button + confirmation dialog, no JavaScript needed.
| Uses the HTML popover attribute; styled by .fx-confirm in facilities.css.
| Usage: @include('facilities._delete', ['facility' => $facility, 'small' => true])
--}}
@php $popId = 'delete-facility-' . $facility->id; @endphp

<button type="button"
        class="fx-btn {{ ($small ?? false) ? 'fx-btn-sm' : '' }} fx-btn-danger"
        popovertarget="{{ $popId }}">
    Delete
</button>

<div id="{{ $popId }}" popover class="fx-confirm">
    <div class="fx-confirm-icon">🗑️</div>
    <h3>Delete this facility?</h3>
    <p><strong>{{ $facility->name }}</strong> will be removed permanently. This cannot be undone.</p>

    <div class="fx-confirm-actions">
        <button type="button" class="fx-btn fx-btn-light"
                popovertarget="{{ $popId }}" popovertargetaction="hide">
            Cancel
        </button>

        <form action="{{ route('facilities.destroy', $facility) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="fx-btn fx-btn-danger-solid">Yes, delete</button>
        </form>
    </div>
</div>
