<?php

namespace App\Livewire;

use Livewire\Component;

class CreateItem extends Component
{
    public function render()
    {
        return view('livewire.assets.create')
            ->layout('components.layouts.app', [
                'title' => 'Tambah Barang',
                 'hideNavbar' => false,
            ]);
    }
}
