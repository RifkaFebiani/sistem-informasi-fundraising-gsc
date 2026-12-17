@php
    $perPage = $perPage ?? 5;
    $listId = $listId ?? 'donor-list';
    $shareUrl = $shareUrl ?? url()->current();
    $shareTitle = $shareTitle ?? 'Gerak Sedekah Cilacap';
    $emptySubtitle = $emptySubtitle ?? 'Mari jadi donatur pertama yang mengalirkan kebaikan hari ini!';
@endphp

@if($donations->isEmpty())
    <div class="p-10 text-center bg-[#F8FAFC] rounded border border-dashed border-[#CBD5E1] space-y-2">
        <p class="text-sm font-bold text-[#0F172A]">Belum Ada Donasi Terverifikasi</p>
        <p class="text-xs text-[#64748B]">{{ $emptySubtitle }}</p>
    </div>
@else
    <div id="{{ $listId }}" class="divide-y divide-[#E2E8F0]">
        @foreach($donations as $index => $donation)
            @php
                $donorDate = ($donation->verified_at ?? $donation->created_at)
                    ->locale('id')
                    ->translatedFormat('d F Y H:i:s');
                $donorShareMsg = $donation->notes
                    ? '"' . \Illuminate\Support\Str::limit($donation->notes, 120) . '" — ' . $shareTitle
                    : 'Mari ikut berdonasi di ' . $shareTitle . ' bersama Gerak Sedekah Cilacap';
            @endphp
            <div class="donor-item py-5 first:pt-1 {{ $index >= $perPage ? 'hidden' : '' }}" data-donor-index="{{ $index }}">
                <div class="flex items-start gap-4">
                    <!-- Avatar Icon Minimalis -->
                    <div class="w-7 h-7 rounded-full border border-[#CBD5E1] text-[#64748B] flex items-center justify-center shrink-0 mt-0.5 bg-white">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="8" r="3.5" />
                            <path d="M5.5 19.5c1.5-3 4-4.5 6.5-4.5s5 1.5 6.5 4.5" />
                        </svg>
                    </div>

                    <!-- Detail Donatur -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <p class="text-sm font-extrabold text-[#0F172A] truncate">
                                    {{ $donation->public_donor_name }}
                                </p>
                                <p class="text-[11px] text-[#64748B] mt-0.5">
                                    {{ $donorDate }}
                                </p>
                            </div>

                            <div class="text-right shrink-0">
                                <p class="text-[11px] text-[#64748B] font-medium">Donasi</p>
                                <p class="text-sm sm:text-[15px] font-extrabold text-[#0F172A] mt-0.5">
                                    Rp {{ number_format($donation->amount, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        @if($donation->notes)
                            <p class="mt-3 text-[13px] text-[#475569] leading-[1.6] break-words">
                                {{ $donation->notes }}
                            </p>
                        @endif

                        <!-- Baris Aksi: Like & Bagikan -->
                        <div class="mt-3.5 flex flex-wrap items-center gap-6 text-xs text-[#64748B]">
                            <button type="button"
                                    onclick="toggleDonorLike(this)"
                                    data-donor-like-id="{{ $donation->id }}"
                                    class="donor-like-btn inline-flex items-center gap-1.5 text-[#64748B] hover:text-[#077A97] transition-colors cursor-pointer">
                                <svg class="donor-like-icon w-4 h-4 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                                </svg>
                                <span class="donor-like-label font-medium">Like</span>
                            </button>

                            <div class="inline-flex items-center gap-2.5">
                                <span class="text-[#64748B]">Bagikan</span>

                                <!-- Facebook -->
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode($shareUrl) }}"
                                   target="_blank" rel="noopener noreferrer" title="Bagikan ke Facebook"
                                   class="text-[#077A97] hover:text-[#095E70] transition-colors">
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5Z"/>
                                    </svg>
                                </a>

                                <!-- X / Twitter -->
                                <a href="https://twitter.com/intent/tweet?text={{ rawurlencode($donorShareMsg) }}&url={{ rawurlencode($shareUrl) }}"
                                   target="_blank" rel="noopener noreferrer" title="Bagikan ke X"
                                   class="text-[#077A97] hover:text-[#095E70] transition-colors">
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                    </svg>
                                </a>

                                <!-- WhatsApp -->
                                <a href="https://api.whatsapp.com/send?text={{ rawurlencode($donorShareMsg . ' ' . $shareUrl) }}"
                                   target="_blank" rel="noopener noreferrer" title="Bagikan ke WhatsApp"
                                   class="text-[#077A97] hover:text-[#095E70] transition-colors">
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23-1.48 0-2.93-.39-4.19-1.15l-.3-.17-3.12.82.83-3.04-.2-.32a8.188 8.188 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24m4.53 10.6c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.44.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.43 1.03 2.6.13.17 1.77 2.71 4.3 3.8.6.26 1.07.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.08.15-1.18-.07-.1-.23-.17-.48-.29Z"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Tombol LIHAT LEBIH (tampil otomatis jika jumlah donatur melebihi batas per halaman) -->
    @if($donations->count() > $perPage)
        <div id="{{ $listId }}-loadmore-wrap" class="pt-6 border-t border-[#E2E8F0] text-center">
            <button type="button"
                    onclick="loadMoreDonors('{{ $listId }}', {{ $perPage }})"
                    class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded bg-white text-[#077A97] border-[1.5px] border-[#077A97] hover:bg-[#EDF6F8] font-bold text-xs uppercase tracking-[0.05em] transition-colors cursor-pointer">
                <span>LIHAT LEBIH</span>
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m6 9 6 6 6-6"/>
                </svg>
            </button>
        </div>
    @endif
@endif

@once
    @push('scripts')
    <script>
        function getLikedDonors() {
            try {
                return JSON.parse(localStorage.getItem('gsc_liked_donors') || '[]');
            } catch (e) {
                return [];
            }
        }

        function applyDonorLikeState(btn, liked) {
            const icon = btn.querySelector('.donor-like-icon');
            const label = btn.querySelector('.donor-like-label');
            if (liked) {
                btn.classList.remove('text-[#64748B]');
                btn.classList.add('text-[#077A97]');
                if (icon) icon.setAttribute('fill', '#077A97');
                if (label) label.textContent = 'Disukai';
            } else {
                btn.classList.remove('text-[#077A97]');
                btn.classList.add('text-[#64748B]');
                if (icon) icon.setAttribute('fill', 'none');
                if (label) label.textContent = 'Like';
            }
        }

        function toggleDonorLike(btn) {
            const id = String(btn.getAttribute('data-donor-like-id'));
            let likedList = getLikedDonors();
            const exists = likedList.includes(id);

            if (exists) {
                likedList = likedList.filter(item => item !== id);
            } else {
                likedList.push(id);
            }

            try {
                localStorage.setItem('gsc_liked_donors', JSON.stringify(likedList));
            } catch (e) {}

            applyDonorLikeState(btn, !exists);
        }

        function loadMoreDonors(listId, perPage) {
            const container = document.getElementById(listId);
            if (!container) return;

            const hiddenItems = container.querySelectorAll('.donor-item.hidden');
            const batch = Array.from(hiddenItems).slice(0, perPage);
            batch.forEach(item => item.classList.remove('hidden'));

            const remaining = container.querySelectorAll('.donor-item.hidden').length;
            if (remaining === 0) {
                const wrap = document.getElementById(listId + '-loadmore-wrap');
                if (wrap) wrap.classList.add('hidden');
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const likedList = getLikedDonors();
            document.querySelectorAll('.donor-like-btn').forEach(function (btn) {
                const id = String(btn.getAttribute('data-donor-like-id'));
                if (likedList.includes(id)) {
                    applyDonorLikeState(btn, true);
                }
            });
        });
    </script>
    @endpush
@endonce
