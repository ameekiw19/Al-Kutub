@forelse($kitab as $item)
    <div class="home-list-card" onclick="window.location.href='{{ route('kitab.view', $item->id_kitab) }}'">
        <div class="list-cover">
            @if($item->cover && file_exists(public_path('cover/'.$item->cover)))
                <img src="{{ asset('cover/'.$item->cover) }}" alt="{{ $item->judul }}" loading="lazy">
            @else
                @php
                    $gradients = [
                        'linear-gradient(135deg, #1B5E3B, #2E7D32)',
                        'linear-gradient(135deg, #C8A951, #B29544)',
                        'linear-gradient(135deg, #2C3E50, #34495E)',
                        'linear-gradient(135deg, #E67E22, #D35400)',
                        'linear-gradient(135deg, #8E44AD, #9B59B6)',
                    ];
                @endphp
                <div class="premium-placeholder mini" style="background: {{ $gradients[$item->id_kitab % count($gradients)] }}">
                    <span>{{ substr($item->judul, 0, 1) }}</span>
                </div>
            @endif
        </div>
        
        <div class="list-info">
            <h3 class="list-title">{{ $item->judul }}</h3>
            <p class="list-author">{{ $item->penulis }}</p>
            <p class="list-meta">{{ $item->kategori }} • {{ $item->bahasa }}</p>
        </div>

        <button class="btn-bookmark list-bookmark bookmark-btn {{ in_array($item->id_kitab, $bookmarkedIds ?? []) ? 'active' : '' }}" data-id="{{ $item->id_kitab }}" onclick="event.stopPropagation();">
            @if(in_array($item->id_kitab, $bookmarkedIds ?? []))
                <i class="fas fa-bookmark"></i>
            @else
                <i class="far fa-bookmark"></i>
            @endif
        </button>
        <i class="fas fa-chevron-right list-arrow"></i>
    </div>
@empty
    <div class="empty-state">
        <div style="font-size: 3rem; margin-bottom: 10px;">📖</div>
        <h3>Kitab tidak ditemukan</h3>
        <p>Coba kata kunci atau filter lain</p>
    </div>
@endforelse
