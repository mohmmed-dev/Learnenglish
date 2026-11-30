<?php

namespace App\Livewire;

use App\Models\Cart;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layout.app')]
#[Title('My Flashcards')]
class MyFlashcards extends Component
{
    use WithPagination;

    public string $search = '';
    public string $practicePhrase = '';
    public string $practiceTranslation = '';
    public bool $showPractice = false;
    public int $practiceIndex = 0;
    public bool $cardFlipped = false;
    public ?int $deletingId = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function deleteCard(int $id): void
    {
        $cart = Cart::find($id);
        if ($cart && $cart->user_id === auth()->id()) {
            $cart->delete();
            $this->deletingId = null;
        }
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
    }

    public function cancelDelete(): void
    {
        $this->deletingId = null;
    }

    public function render()
    {
        $cards = Cart::where('user_id', auth()->id())
            ->when($this->search, function ($q) {
                $q->where(function ($inner) {
                    $inner->where('phrase', 'like', '%' . $this->search . '%')
                          ->orWhere('translation', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->paginate(12);

        return view('livewire.my-flashcards', compact('cards'));
    }
}
