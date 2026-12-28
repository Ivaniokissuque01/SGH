<div class="dropdown">
    <button
        class="btn btn-primary light sharp"
        type="button"
        data-bs-toggle="dropdown"
        aria-expanded="false"
        aria-label="Ações para {{ $label }}"
    >
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="5" cy="12" r="2" fill="currentColor"/>
            <circle cx="12" cy="12" r="2" fill="currentColor"/>
            <circle cx="19" cy="12" r="2" fill="currentColor"/>
        </svg>
    </button>
    <ul class="dropdown-menu dropdown-menu-end">
        @foreach ($items as $item)
            <li>
                @if (isset($item['method']))
                    <form
                        action="{{ $item['url'] }}"
                        method="POST"
                        @if (! empty($item['confirmation']))
                            onsubmit="return confirm('{{ $item['confirmation'] }}');"
                        @endif
                    >
                        @csrf
                        @method($item['method'])
                        <button type="submit" class="dropdown-item {{ $item['class'] ?? '' }}">
                            {{ $item['label'] }}
                        </button>
                    </form>
                @else
                    <a class="dropdown-item {{ $item['class'] ?? '' }}" href="{{ $item['url'] }}">
                        {{ $item['label'] }}
                    </a>
                @endif
            </li>
        @endforeach
    </ul>
</div>
