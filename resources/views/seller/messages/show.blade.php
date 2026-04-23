@extends('layouts.market')

@section('enableRealtimeCounters', '1')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    @php
        $userName = $conversation->user->name ?? 'Pembeli';
        $initial = strtoupper(mb_substr($userName, 0, 1));
    @endphp

    {{-- Header --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-4">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-[22px] border border-rose-100 bg-rose-50 text-lg font-black text-[#e63e6d]">
                        {{ $initial }}
                    </div>
                    <div class="min-w-0">
                        <div class="truncate text-lg font-black text-[#16213e]">{{ $userName }}</div>
                        <div class="truncate text-xs text-slate-500">Chat dengan pembeli</div>
                    </div>
                </div>

                <a href="{{ route('seller.messages.index') }}" 
                   class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                    <x-ic name="arrow-left" class="h-4 w-4" />
                    <span class="hidden sm:inline">Kembali</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Chat Box --}}
    <div class="overflow-hidden rounded-[30px] border border-slate-200 bg-white shadow-sm">
        <div id="chatBox" class="h-[60vh] space-y-2 overflow-y-auto bg-gradient-to-b from-slate-50 to-white p-5 md:h-[65vh]">
            @php $prevSender = null; @endphp
            @foreach($conversation->messages as $m)
                @php
                    $mine = $m->sender_id === auth()->id();
                    $newGroup = $prevSender !== $m->sender_id;
                    $prevSender = $m->sender_id;
                @endphp

                <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}" data-mid="{{ $m->id }}">
                    <div class="max-w-[85%] sm:max-w-[75%]">
                        @if($newGroup)
                            <div class="mb-1 text-[11px] {{ $mine ? 'text-right text-slate-500' : 'text-left text-slate-500' }}">
                                {{ $mine ? 'Kamu' : $userName }}
                            </div>
                        @endif

                        <div class="relative rounded-[20px] px-4 py-3 shadow-sm {{ $mine ? 'rounded-tr-md bg-[#e63e6d] text-white' : 'rounded-tl-md border border-slate-200 bg-white text-slate-900' }}">
                            <div class="whitespace-pre-wrap break-words text-sm leading-relaxed">{{ $m->body }}</div>
                            <div class="mt-1 text-[11px] {{ $mine ? 'text-right text-white/70' : 'text-left text-slate-400' }}">
                                {{ $m->created_at->format('d M H:i') }}
                            </div>
                            <span class="absolute bottom-2 h-3 w-3 rotate-45 {{ $mine ? '-right-1 bg-[#e63e6d]' : '-left-1 border border-slate-200 bg-white' }}"></span>
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="h-3"></div>
        </div>

        {{-- Input Form --}}
        <div class="border-t border-slate-200 bg-white p-4">
            <form method="POST" action="{{ route('seller.messages.send', $conversation) }}" class="flex items-end gap-3" id="sendForm">
                @csrf
                <textarea name="body" 
                          id="msgInput" 
                          rows="1" 
                          class="w-full resize-none rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                          placeholder="Tulis pesan..." 
                          required 
                          autocomplete="off"></textarea>

                <button type="submit" 
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#e63e6d] font-bold text-white shadow-lg transition hover:bg-[#d83261]" 
                        aria-label="Kirim">
                    <x-ic name="send" class="h-5 w-5" />
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function(){
  const chatBox = document.getElementById('chatBox');
  const form = document.getElementById('sendForm');
  const input = document.getElementById('msgInput');

  function scrollBottom() {
    chatBox.scrollTop = chatBox.scrollHeight;
  }

  scrollBottom();

  form.addEventListener('submit', function(e) {
    e.preventDefault();
    const body = input.value.trim();
    if (!body) return;

    fetch(form.action, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json'
      },
      body: JSON.stringify({ body })
    })
    .then(res => res.json())
    .then(data => {
      if (data.message) {
        const msgHTML = `
          <div class="flex justify-end" data-mid="${data.message.id}">
            <div class="max-w-[85%] sm:max-w-[75%]">
              <div class="mb-1 text-[11px] text-right text-slate-500">Kamu</div>
              <div class="relative rounded-[20px] px-4 py-3 shadow-sm rounded-tr-md bg-[#e63e6d] text-white">
                <div class="whitespace-pre-wrap break-words text-sm leading-relaxed">${data.message.body}</div>
                <div class="mt-1 text-[11px] text-right text-white/70">Baru saja</div>
                <span class="absolute bottom-2 -right-1 h-3 w-3 rotate-45 bg-[#e63e6d]"></span>
              </div>
            </div>
          </div>
        `;
        chatBox.insertAdjacentHTML('beforeend', msgHTML);
        input.value = '';
        scrollBottom();
      }
    })
    .catch(err => console.error(err));
  });

  input.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      form.dispatchEvent(new Event('submit'));
    }
  });

  if (window.Echo && {{ auth()->id() }}) {
    window.Echo.private('conversation.{{ $conversation->id }}')
      .listen('.message.sent', (data) => {
        if (data.message.sender_id !== {{ auth()->id() }}) {
          const msgHTML = `
            <div class="flex justify-start" data-mid="${data.message.id}">
              <div class="max-w-[85%] sm:max-w-[75%]">
                <div class="mb-1 text-[11px] text-left text-slate-500">{{ $userName }}</div>
                <div class="relative rounded-[20px] px-4 py-3 shadow-sm rounded-tl-md border border-slate-200 bg-white text-slate-900">
                  <div class="whitespace-pre-wrap break-words text-sm leading-relaxed">${data.message.body}</div>
                  <div class="mt-1 text-[11px] text-left text-slate-400">Baru saja</div>
                  <span class="absolute bottom-2 -left-1 h-3 w-3 rotate-45 border border-slate-200 bg-white"></span>
                </div>
              </div>
            </div>
          `;
          chatBox.insertAdjacentHTML('beforeend', msgHTML);
          scrollBottom();
        }
      });
  }
})();
</script>
@endpush
@endsection