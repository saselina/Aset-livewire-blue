<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        session()->flash('welcome_popup', true); // FITUR ANDA

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

{{-- CONTAINER UTAMA: Background Biru Penuh (bg-blue-700) --}}
{{-- Class 'min-h-screen' untuk tinggi minimal layar penuh. --}}
{{-- Class 'flex items-center justify-center' untuk menengahkan kartu login secara vertikal dan horizontal. --}}
<div class="min-h-screen flex items-center justify-center bg-blue-400 p-8 sm:p-8">
        {{-- KARTU LOGIN (Warna #F8F8F8) --}}
    {{-- Tambahkan 'max-w-md' dan 'w-full' agar responsif, dan 'rounded-xl' untuk sudut melengkung. --}}
    <div class="max-w-md w-full p-8 bg-[#F8F8F8] rounded-xl shadow-6xl">
        {{-- Warna kartu login disamakan dengan background logo --}}

        {{-- HEADER LOGO & JUDUL --}}
        <div class="flex flex-col items-center justify-center mb-8">

            {{-- BAGIAN LOGO FALENTRA GROUP --}}
            {{-- NOTE: Saya update nama filenya menjadi yang Anda sebutkan di input (FALENTRA.PNG.jpeg) --}}
            <div class="mb-4 w-2/3 max-w-xs">
                <img src="{{ asset('images/FALENTRA.PNG.jpeg') }}"
                    alt="Logo Falentra Group"
                    class="w-full h-auto object-contain"
                    onerror="this.onerror=null; this.src='https://placehold.co/200x60/F8F8F8/000000?text=FALENTRA';"
                />
            </div>
            {{-- AKHIR BAGIAN LOGO FALENTRA GROUP --}}

            {{-- Judul Sistem Informasi --}}
            <h1 class="text-xl font-bold text-gray-900 text-center mt-4">
                Sistem Informasi Data Aset
            </h1>
            <h2 class="text-sm text-gray-600 text-center font-semibold mt-1 mb-6">
                 Perusahaan
            </h2>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form wire:submit="login">

            {{-- FIELD EMAIL / USERNAME --}}
            <div class="mb-5">
                <label for="email" class="sr-only">Username</label>
                <div class="relative">
                    {{-- Ikon Pengguna --}}
                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>

                    {{-- Input --}}
                    <x-text-input wire:model="form.email" id="email" type="email" name="email" required autofocus autocomplete="username"
                        class="pl-11 block w-full border-gray-300 rounded-full shadow-sm placeholder-gray-500 focus:border-indigo-500 focus:ring-indigo-500 transition duration-150 ease-in-out"
                        placeholder="Username" />
                </div>
                <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
            </div>

            {{-- FIELD PASSWORD --}}
            <div class="mb-5">
                <label for="password" class="sr-only">Password</label>
                <div class="relative">
                    {{-- Ikon Kunci --}}
                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>

                    {{-- Input --}}
                    {{-- ID: password-field digunakan untuk target JavaScript --}}
                    <x-text-input wire:model="form.password" id="password-field" type="password" name="password" required autocomplete="current-password"
                        class="pl-11 block w-full border-gray-300 rounded-full shadow-sm placeholder-gray-500 focus:border-indigo-500 focus:ring-indigo-500 transition duration-150 ease-in-out"
                        placeholder="Password" />

                    {{-- Ikon Mata (dengan onclick untuk show/hide) --}}
                    {{-- ID: toggle-password digunakan untuk JavaScript --}}
                    <div id="toggle-password" class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer">
                        {{-- Icon Mata Terbuka (Default) --}}
                        <svg class="w-5 h-5 text-gray-400 hover:text-gray-600" id="icon-show" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        {{-- Icon Mata Tertutup (Hidden by default) --}}
                        <svg class="w-5 h-5 text-gray-400 hover:text-gray-600 hidden" id="icon-hide" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 1.274-4.057 5.064-7 9.542-7 1.133 0 2.228.17 3.25.475M16 12a4 4 0 10-8 0M12 14v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg>
                    </div>
                </div>
                <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
            </div>

            {{-- TOMBOL LOGIN --}}
            <div class="flex flex-col items-center justify-center mt-8">
                <button type="submit"
                    class="w-full justify-center py-3 bg-blue-400 hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 text-white font-bold rounded-full shadow-lg transition duration-150 ease-in-out">
                    {{-- Loading State --}}
                    <span wire:loading.remove wire:target="login">LOGIN</span>
                    <span wire:loading wire:target="login">Loading...</span>
                </button>

                {{-- Forgot Password --}}
                @if (Route::has('password.request'))
                    <a class="mt-4 underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        href="{{ route('password.request') }}" wire:navigate>
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>

            {{-- FOOTER / COPYRIGHT --}}
            <div class="text-center mt-10 text-xs text-gray-500">
                &copy; 2025 - Sistem Informasi.
            </div>

        </form>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // PERBAIKAN: Memastikan background biru memenuhi seluruh layar dengan menambahkan class h-full ke body
        document.body.classList.add('h-full', 'min-h-full');


        const togglePassword = document.getElementById('toggle-password');
        const passwordField = document.getElementById('password-field');
        const iconShow = document.getElementById('icon-show');
        const iconHide = document.getElementById('icon-hide');

        if (togglePassword && passwordField) {
            togglePassword.addEventListener('click', function (e) {
                // Toggle tipe input antara 'password' dan 'text'
                const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordField.setAttribute('type', type);

                // Toggle ikon
                iconShow.classList.toggle('hidden');
                iconHide.classList.toggle('hidden');
            });
        }
    });
</script>
