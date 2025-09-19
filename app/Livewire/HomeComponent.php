<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class HomeComponent extends Component
{
    use WithPagination;

    public $profile;
    public $categories;
    public $selectedCategory = null;
    public $search = '';

    // Tambahkan properti untuk debouncing pencarian
    protected $queryString = ['search', 'selectedCategory'];

    public function mount()
    {
        $this->profile = User::first();
        $this->categories = Category::get();
    }

    public function selectCategory($categoryId = null)
    {
        $this->selectedCategory = $categoryId;
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Product::orderBy('order');

        // Filter berdasarkan kategori
        if ($this->selectedCategory) {
            $query->where('category_id', $this->selectedCategory);
        }

        // Filter berdasarkan pencarian
        if ($this->search) {
            $query->where('title', 'like', '%' . $this->search . '%');
        }

        $products = $query->get();

        return view('livewire.home-component', [
            'products' => $products
        ]);
    }
}
