{{-- Global Interactive Toast Notification System --}}
<div x-data="toastComponent()"
     x-init="initToasts()"
     class="fixed top-5 right-4 sm:right-6 z-[9999] flex flex-col gap-2.5 max-w-sm sm:max-w-md w-full pointer-events-none"
     style="display: none;"
     x-show="toasts.length > 0"
     x-cloak>
    
    <template x-for="toast in toasts" :key="toast.id">
        <div x-show="toast.visible"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 translate-y-[-10px] scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-[-10px] scale-95"
             class="pointer-events-auto w-full bg-white rounded-2xl shadow-xl border overflow-hidden p-4 flex items-start gap-3.5 relative transition-all"
             :class="{
                 'border-emerald-200 bg-emerald-50/40 text-emerald-900 ring-1 ring-emerald-500/20': toast.type === 'success',
                 'border-rose-200 bg-rose-50/50 text-rose-950 ring-1 ring-rose-500/20': toast.type === 'error',
                 'border-amber-200 bg-amber-50/50 text-amber-950 ring-1 ring-amber-500/20': toast.type === 'warning',
                 'border-stone-200 bg-stone-50/70 text-stone-900 ring-1 ring-stone-500/20': toast.type === 'info'
             }">
            
            {{-- Icon --}}
            <div class="shrink-0 mt-0.5">
                <template x-if="toast.type === 'success'">
                    <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-sm shadow-2xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                </template>
                <template x-if="toast.type === 'error'">
                    <div class="w-7 h-7 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center font-bold text-sm shadow-2xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                </template>
                <template x-if="toast.type === 'warning'">
                    <div class="w-7 h-7 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center font-bold text-sm shadow-2xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </template>
                <template x-if="toast.type === 'info'">
                    <div class="w-7 h-7 rounded-full bg-stone-200 text-stone-700 flex items-center justify-center font-bold text-sm shadow-2xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </template>
            </div>

            {{-- Text content --}}
            <div class="flex-1 min-w-0 pr-2">
                <p class="text-xs sm:text-sm font-bold tracking-tight"
                   x-text="toast.title"></p>
                <p class="text-xs mt-0.5 opacity-90 leading-relaxed break-words"
                   x-text="toast.message"></p>
            </div>

            {{-- Close Button --}}
            <button @click="remove(toast.id)"
                    type="button"
                    class="shrink-0 text-stone-400 hover:text-stone-700 p-1 rounded-lg hover:bg-stone-100/60 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </template>
</div>

<script>
function toastComponent() {
    return {
        toasts: [],
        initToasts() {
            // Check server flash messages on page load
            @if(session('success'))
                this.add('success', 'Berhasil', '{{ addslashes(session('success')) }}');
            @endif

            @if(session('error'))
                this.add('error', 'Terjadi Kendala', '{{ addslashes(session('error')) }}');
            @endif

            @if(session('warning'))
                this.add('warning', 'Pemberitahuan', '{{ addslashes(session('warning')) }}');
            @endif

            @if($errors->any())
                @php
                    $errorMsg = implode(' • ', $errors->all());
                @endphp
                this.add('error', 'Gagal Memproses Input', '{{ addslashes($errorMsg) }}', 7000);
            @endif

            // Listen for window-level custom events
            window.addEventListener('toast', (e) => {
                const detail = e.detail || {};
                this.add(
                    detail.type || 'info',
                    detail.title || (detail.type === 'error' ? 'Terjadi Kesalahan' : 'Pemberitahuan'),
                    detail.message || '',
                    detail.timeout || 5000
                );
            });

            window.addEventListener('notify', (e) => {
                const detail = e.detail || {};
                this.add(
                    detail.type || 'success',
                    detail.title || 'Informasi',
                    detail.message || (typeof detail === 'string' ? detail : ''),
                    detail.timeout || 5000
                );
            });
        },
        add(type, title, message, timeout = 5000) {
            const id = Date.now() + Math.random();
            const toast = { id, type, title, message, visible: true };
            this.toasts.push(toast);

            setTimeout(() => {
                this.remove(id);
            }, timeout);
        },
        remove(id) {
            const index = this.toasts.findIndex(t => t.id === id);
            if (index !== -1) {
                this.toasts[index].visible = false;
                setTimeout(() => {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                }, 250);
            }
        }
    };
}
</script>
