@foreach ($photos as $photo)
    <form id="delete-photo-{{ $photo->id }}" method="post" action="{{ route('photos.destroy', $photo) }}" data-confirm="{{ __('Remove this photo?') }}" hidden>
        @csrf
        @method('DELETE')
    </form>
@endforeach
