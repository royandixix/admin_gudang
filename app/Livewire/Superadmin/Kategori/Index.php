<?php

namespace App\Livewire\Superadmin\Kategori;

use App\Models\Kategori;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $paginate = 10;
    public $search = ''; // Pastikan ini string kosong, bukan 10
    public $nama_kategori;
    public $kategori_id;
    public function render()
    {
        // Variabel $data dibuat dalam bentuk array seperti di video
        $data = [
            'title' => 'Data kategori',
            'kategori'  => Kategori::where('nama_kategori', 'like', '%' . $this->search . '%')
                ->orderBy('nama_kategori', 'asc')
                ->paginate($this->paginate)
        ];

        return view('livewire.superadmin.kategori.index', $data);
    }
    public function create()
    {
        $this->resetValidation();
        $this->reset([
            'nama_kategori',
        ]);
    }
    public function store()
    {
        $this->validate([
            'nama_kategori' => 'required|unique:kategoris,nama_kategori',
        ], [
            'nama_kategori.required' => 'Nama kategori tidak boleh kosong',
            'nama_kategori.unique'   => 'Nama kategori sudah terdaftar'
        ]);

        $kategori = new Kategori;
        $kategori->nama_kategori = $this->nama_kategori;
        $kategori->save();
        $this->reset(['nama_kategori']);
        $this->dispatch('closeCreateModal');
    }
    public function updatingSearch()
    {
        $this->resetPage();
    }
    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        $this->resetValidation();
        $this->nama_kategori = $kategori->nama_kategori;
        $this->kategori_id = $kategori->id;
    }
    public function update()
    {
        $this->validate([
            'nama_kategori' => 'required|unique:kategoris,nama_kategori,' . $this->kategori_id,
        ], [
            'nama_kategori.required' => 'Nama kategori tidak boleh kosong',
        ]);

        $kategori = Kategori::findOrFail($this->kategori_id);
        $kategori->nama_kategori = $this->nama_kategori;
        $kategori->save();
        $this->reset(['nama_kategori', 'kategori_id']);
        $this->dispatch('closeEditModal');
    }
    public function confirm($id)
    {
        $kategori = Kategori::findOrFail($id);
        $this->nama_kategori = $kategori->nama_kategori;
        $this->kategori_id = $kategori->id;
    }
    public function destroy($id)
    {
        $Kategori = Kategori::findOrFail($id);
        $Kategori->delete();
        $this->dispatch('closeDeleteModal');
    }
}
