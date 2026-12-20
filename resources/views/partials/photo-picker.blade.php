<fieldset class="field-group">
    <legend>📷 {{ __('Photos') }}</legend>
    @if ($photos->isNotEmpty())
        <div class="photo-strip">
            @foreach ($photos as $photo)
                <div class="photo-tile">
                    <img src="{{ route('photos.show', $photo) }}" alt="" loading="lazy">
                    <button class="photo-remove" type="submit" form="delete-photo-{{ $photo->id }}" title="{{ __('Remove photo') }}" aria-label="{{ __('Remove photo') }}">✕</button>
                </div>
            @endforeach
        </div>
    @endif
    <label class="upload-box">
        <span>➕ {{ __('Add photos') }}</span>
        <small>{{ $hint }}</small>
        <input type="file" name="photos[]" accept="image/*" multiple data-shrink>
    </label>
    <div class="photo-preview" data-photo-preview></div>
</fieldset>
