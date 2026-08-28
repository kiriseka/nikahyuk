<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP — TemanHidup</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/brand/favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;1,400&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body class="min-h-full bg-stone-50 flex items-center justify-center px-4 py-12">

<div class="w-full max-w-md">
    {{-- Logo --}}
    <div class="text-center mb-8 flex flex-col items-center">
        <a href="{{ route('home') }}" class="inline-block hover:opacity-90 transition-opacity">
            <img src="{{ asset('assets/brand/logo.png') }}" alt="TemanHidup" class="h-16 sm:h-20 w-auto object-contain mx-auto">
        </a>
        <p class="text-xs tracking-widest uppercase text-stone-400 mt-2">Verifikasi Email Anda</p>
    </div>

    {{-- Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-stone-200/70 px-8 py-10" x-data="otpComponent({
        cooldown: {{ $cooldown ?? 60 }}
    })">
        <div class="text-center mb-6">
            <div class="w-12 h-12 bg-amber-50 rounded-full flex items-center justify-center mx-auto mb-3 text-amber-800 border border-amber-200">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>
            <h2 class="text-base font-semibold text-stone-800 tracking-tight">Masukkan Kode Verifikasi</h2>
            <p class="text-xs text-stone-500 mt-1">
                Kami telah mengirimkan 6-digit kode OTP ke:
            </p>
            <p class="text-xs font-semibold text-stone-800 mt-0.5 font-mono">
                {{ $email }}
            </p>
        </div>

        @if(session('status'))
        <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 rounded-lg flex items-center gap-2 text-xs text-emerald-800">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('status') }}</span>
        </div>
        @endif

        @if($errors->any())
        <div class="mb-5 p-3.5 bg-red-50 border border-red-200 rounded-lg">
            @foreach($errors->all() as $error)
            <p class="text-xs text-red-600">{{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('register.verify-otp') }}" @submit="handleSubmit($event)" class="space-y-6" id="otp-form">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            <input type="hidden" name="otp" :value="otpCode">

            {{-- 6-Box Pin Input --}}
            <div>
                <div class="flex justify-center items-center gap-2 sm:gap-2.5" @paste="handlePaste($event)">
                    @for($i = 0; $i < 6; $i++)
                    <input
                        type="text"
                        inputmode="numeric"
                        autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
                        pattern="[0-9]*"
                        maxlength="1"
                        id="otp-input-{{ $i }}"
                        x-ref="box{{ $i }}"
                        :value="digits[{{ $i }}]"
                        @input="handleInput({{ $i }}, $event)"
                        @keydown="handleKeyDown({{ $i }}, $event)"
                        @focus="$event.target.select()"
                        class="w-11 h-13 sm:w-12 sm:h-14 text-center text-xl font-bold font-mono text-stone-900 border-2 rounded-lg border-stone-200 focus:border-amber-600 focus:ring-2 focus:ring-amber-500/20 focus:outline-none transition-all"
                        :class="{'border-amber-600 bg-amber-50/20': digits[{{ $i }}] !== ''}"
                    >
                    @endfor
                </div>
                <p class="text-[11px] text-center text-stone-400 mt-2.5">
                    Ketik atau tempel (paste) 6 digit kode yang Anda terima.
                </p>
            </div>

            <button type="submit" id="verify-submit"
                    :disabled="otpCode.length !== 6 || isSubmitting"
                    class="w-full py-3.5 px-4 bg-stone-900 text-white text-xs font-semibold tracking-widest uppercase rounded-lg hover:bg-stone-800 disabled:opacity-50 disabled:cursor-not-allowed transition-all shadow-sm flex items-center justify-center gap-2">
                <span x-text="isSubmitting ? 'Memverifikasi...' : 'Verifikasi &amp; Buat Undangan'"></span>
                <svg x-show="!isSubmitting" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </button>
        </form>

        {{-- Resend OTP Section --}}
        <div class="mt-6 pt-5 border-t border-stone-100 text-center">
            <p class="text-xs text-stone-500 mb-2">Belum menerima kode OTP?</p>
            
            <form method="POST" action="{{ route('register.resend-otp') }}" class="inline-block">
                @csrf
                <button type="submit"
                        :disabled="timer > 0"
                        class="text-xs font-semibold text-amber-800 hover:text-amber-900 disabled:text-stone-400 disabled:cursor-not-allowed transition-colors">
                    <span x-show="timer > 0">Kirim ulang dalam (<span x-text="timer"></span> detik)</span>
                    <span x-show="timer === 0">Kirim Ulang Kode OTP</span>
                </button>
            </form>
            <div class="mt-3">
                <a href="{{ route('register') }}" class="text-[11px] text-stone-400 hover:text-stone-600 transition-colors">
                    &larr; Ganti alamat email atau ubah data
                </a>
            </div>
        </div>
    </div>

    <p class="text-center text-xs text-stone-400 mt-6">
        © {{ date('Y') }} TemanHidup · temanhidup.my.id
    </p>
</div>

<script>
    function otpComponent(config) {
        return {
            digits: ['', '', '', '', '', ''],
            timer: config.cooldown,
            isSubmitting: false,
            init() {
                this.$nextTick(() => {
                    this.focusBox(0);
                });
                if (this.timer > 0) {
                    const interval = setInterval(() => {
                        if (this.timer > 0) {
                            this.timer--;
                        } else {
                            clearInterval(interval);
                        }
                    }, 1000);
                }
            },
            get otpCode() {
                return this.digits.join('');
            },
            focusBox(index) {
                if (index >= 0 && index < 6) {
                    const el = this.$refs['box' + index] || document.getElementById('otp-input-' + index);
                    if (el) {
                        el.focus();
                        el.select();
                    }
                }
            },
            handleInput(index, event) {
                const inputVal = event.target.value;
                const numbers = inputVal.replace(/[^0-9]/g, '');

                if (!numbers) {
                    this.digits[index] = '';
                    return;
                }

                // If user pasted/typed multiple digits into a single box
                if (numbers.length > 1) {
                    const chars = numbers.slice(0, 6).split('');
                    chars.forEach((char, i) => {
                        if (index + i < 6) {
                            this.digits[index + i] = char;
                        }
                    });
                    const nextIndex = Math.min(index + chars.length, 5);
                    this.focusBox(nextIndex);
                    return;
                }

                // Single character entered
                this.digits[index] = numbers.charAt(numbers.length - 1);

                // Auto-advance to next input
                if (index < 5) {
                    this.focusBox(index + 1);
                }
            },
            handleKeyDown(index, event) {
                if (event.key === 'Backspace') {
                    if (this.digits[index] === '' && index > 0) {
                        event.preventDefault();
                        this.digits[index - 1] = '';
                        this.focusBox(index - 1);
                    } else {
                        this.digits[index] = '';
                    }
                } else if (event.key === 'ArrowLeft' && index > 0) {
                    event.preventDefault();
                    this.focusBox(index - 1);
                } else if (event.key === 'ArrowRight' && index < 5) {
                    event.preventDefault();
                    this.focusBox(index + 1);
                }
            },
            handlePaste(event) {
                event.preventDefault();
                const pasteData = (event.clipboardData || window.clipboardData).getData('text');
                const clean = pasteData.replace(/[^0-9]/g, '').slice(0, 6);
                if (clean) {
                    const chars = clean.split('');
                    for (let i = 0; i < 6; i++) {
                        this.digits[i] = chars[i] || '';
                    }
                    const targetIndex = Math.min(chars.length, 5);
                    this.focusBox(targetIndex);
                }
            },
            handleSubmit(event) {
                if (this.otpCode.length !== 6) {
                    event.preventDefault();
                    return;
                }
                this.isSubmitting = true;
            }
        };
    }
</script>

</body>
</html>
