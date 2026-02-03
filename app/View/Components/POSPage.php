<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Models\Order;
use App\Models\MenuItem;
use App\Models\Category;
use Filament\Pages;
use Livewire\Attributes\{OnMount, Url, Locked};
use Livewire\Attributes\{Computed, Renderless};
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class POSPage extends Pages implements \Filament\Contracts\Layout
{
    use OnMount;
    use Url;

    // State
    public $categories = [];
    public $items = [];
    public $selectedCategory = null;
    public $cart = [];
    public $tableId = null;
    public $search = '';
    public $subtotal = 0;
    public $tax = 0;
    public $total = 0;

    // Settings
    public $settings = [];

    public function mount(): void
    {
        $this->loadSettings();
        $this->loadCategories();
        $this->loadItems();
    }

    // ========================================
    // DATA LOADING
    // ========================================

    public function loadSettings(): void
    {
        $settings = \App\Models\RestaurantSettings::first();
        $this->settings = $settings ? $settings->toArray() : [];
    }

    public function loadCategories(): void
    {
        $this->categories = Category::orderBy('display_order')
            ->where('is_active', true)
            ->get()
            ->toArray();
    }

    public function loadItems(): void
    {
        $query = MenuItem::where('is_available', true);

        if ($this->selectedCategory) {
            $query->where('category_id', $this->selectedCategory);
        }

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%')
                ->orWhere('name_ar', 'like', '%' . $this->search . '%');
        }

        $this->items = $query->orderBy('name')->get()->toArray();
    }

    // ========================================
    // ACTIONS
    // ========================================

    public function selectCategory($categoryId): void
    {
        $this->selectedCategory = $categoryId;
        $this->loadItems();
    }

    public function addToCart($itemId): void
    {
        $item = collect($this->items)->firstWhere('id', $itemId);
        if (!$item) return;

        $existing = collect($this->cart)->firstWhere('id', $itemId);
        if ($existing) {
            $existing['quantity']++;
        } else {
            $this->cart[] = [
                'id' => $item['id'],
                'name' => $item['name'],
                'name_ar' => $item['name_ar'],
                'price' => $item['price'],
                'quantity' => 1,
            ];
        }

        $this->calculateTotals();
    }

    public function updateCartQuantity($index, $delta): void
    {
        if (!isset($this->cart[$index])) return;

        $this->cart[$index]['quantity'] += $delta;

        if ($this->cart[$index]['quantity'] <= 0) {
            array_splice($this->cart, $index, 1);
        }

        $this->calculateTotals();
    }

    public function removeFromCart($index): void
    {
        array_splice($this->cart, $index, 1);
        $this->calculateTotals();
    }

    public function clearCart(): void
    {
        $this->cart = [];
        $this->calculateTotals();
    }

    public function calculateTotals(): void
    {
        $this->subtotal = collect($this->cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        $taxRate = $this->settings['tax_rate'] ?? 0.14;
        $this->tax = $this->subtotal * $taxRate;
        $this->total = $this->subtotal + $this->tax;
    }

    public function checkout(): void
    {
        if (empty($this->cart)) {
            $this->notify('warning', 'السلة فارغة');
            return;
        }

        // Create order
        $order = Order::create([
            'order_number' => 'ORD-' . time(),
            'table_id' => $this->tableId,
            'user_id' => auth()->id(),
            'type' => 'dine_in',
            'status' => 'pending',
            'subtotal' => $this->subtotal,
            'tax_amount' => $this->tax,
            'total' => $this->total,
            'payment_status' => 'unpaid',
        ]);

        // Create order items
        foreach ($this->cart as $item) {
            $order->items()->create([
                'menu_item_id' => $item['id'],
                'menu_item_name' => $item['name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
                'status' => 'pending',
            ]);
        }

        // Update table status
        if ($this->tableId) {
            \App\Models\Table::find($this->tableId)->update([
                'status' => 'occupied',
                'current_order_id' => $order->id,
            ]);
        }

        // Clear cart and redirect
        $this->clearCart();
        $this->notify('success', 'تم إنشاء الطلب بنجاح!');
        return redirect()->route('filament.resources.orders.edit', ['record' => $order->id]);
    }

    // ========================================
    // HELPERS
    // ========================================

    public function getCartTotalProperty(): string
    {
        return $this->total;
    }

    public function getCurrencySymbol(): string
    {
        return $this->settings['currency_symbol'] ?? 'ج.م';
    }

    public function getThemeColor(): string
    {
        return $this->settings['theme_color'] ?? '#10b981';
    }

    public function getLanguage(): string
    {
        return $this->settings['language'] ?? 'ar';
    }

    public function isRTL(): bool
    {
        return $this->getLanguage() === 'ar';
    }

    public function notify($type, $message): void
    {
        // Send Livewire notification
        $this->dispatchBrowserEvent('notification', [
            'type' => $type,
            'message' => $message,
        ]);
    }
}
