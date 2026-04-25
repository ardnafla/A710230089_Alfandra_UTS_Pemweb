@props(['chirp'])

<div class="w-full mb-4"> 
    {{-- Menghapus class 'border', 'border-base-200', dan 'hover:border-base-300' --}}
    <div class="card bg-white shadow-sm transition-all duration-200">
        <div class="card-body p-4 sm:p-5">
            <div class="flex items-center gap-3">
                
                {{-- Bagian Avatar (Menghapus border border-base-100) --}}
                <div class="flex-none">
                    <div class="rounded-full shadow-sm"
                        style="
                            width: 40px; 
                            height: 40px; 
                            background-image: url('{{ $chirp->user ? 'https://avatars.laravel.cloud/' . urlencode($chirp->user->email) : 'https://avatars.laravel.cloud/f61123d5-0b27-434c-a4ae-c653c7fc9ed6?vibe=stealth' }}');
                            background-size: cover;
                            background-position: center;
                        ">
                    </div>
                </div>

                {{-- Bagian Konten --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between">
                        {{-- Nama, Waktu, dan Status Edited --}}
                        <div class="flex items-center text-gray-500 text-[13px]">
                            <span class="font-bold text-gray-900 text-[15px]">
                                {{ $chirp->user ? $chirp->user->name : 'Anonymous' }}
                            </span>
                            
                            <span class="text-gray-400">&nbsp;·&nbsp;</span>
                            
                            <span>
                                {{ $chirp->created_at->diffForHumans() }}
                            </span>

                            {{-- Indikator Edited --}}
                            @if ($chirp->updated_at->gt($chirp->created_at->addSeconds(5)))
                                <span class="text-gray-400">&nbsp;·&nbsp;</span>
                                <span class="italic text-[12px]">edited</span>
                            @endif
                        </div>

                        {{-- Tombol Aksi --}}
                        @can('update', $chirp)
                            <div class="flex items-center gap-1">
                                <a href="/chirps/{{ $chirp->id }}/edit" class="btn btn-ghost btn-xs text-blue-600 px-2 h-7 min-h-0">
                                    Edit
                                </a>
                                <form method="POST" action="/chirps/{{ $chirp->id }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                        onclick="return confirm('Are you sure you want to delete this chirp?')"
                                        class="btn btn-ghost btn-xs text-error px-2 h-7 min-h-0">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        @endcan
                    </div>

                    {{-- Pesan Chirp --}}
                    <p class="mt-1 text-[15px] text-gray-700 leading-normal">
                        {{ $chirp->message }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>