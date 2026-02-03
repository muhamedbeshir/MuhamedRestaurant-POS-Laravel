<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS - {{ __('نظام مطعم') }}</title>

    <!-- TailwindCSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Cairo Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: 'var(--primary-color)',
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --primary-color: #10b981;
        }
        body {
            font-family: 'Cairo', sans-serif;
            background: #f3f4f6;
        }
        [dir="rtl"] {
            direction: rtl;
            text-align: right;
        }
        [dir="ltr"] {
            direction: ltr;
            text-align: left;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div x-data="{
        categories: @this.categories,
        items: @this.items,
        cart: @this.cart,
        tableId: @this.tableId,
        search: @this.search,
        subtotal: @this.subtotal,
        tax: @this.tax,
        total: @this.total
    }" x-init="window.livewire.find('App\\\\Filament\\\\Resources\\\\OrderResource\\\\Pages\\\\POSPage').mount()">
        
        <!-- Navbar -->
        <nav class="bg-primary text-white p-4 shadow-md">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold">
                    {{ __('نظام مطعم') }}
                </h1>
                <div class="flex gap-4">
                    <a href="/admin" class="text-white hover:text-gray-200">
                        {{ __('Admin') }}
                    </a>
                    <a href="/kitchen" class="text-white hover:text-gray-200">
                        {{ __('المطبخ') }}
                    </a>
                    <a href="/orders" class="text-white hover:text-gray-200">
                        {{ __('الطلبات') }}
                    </a>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="flex h-screen">
            <!-- Sidebar (Categories) -->
            <aside class="w-64 bg-white shadow-lg p-4 overflow-y-auto">
                <div class="mb-4">
                    <input 
                        type="text" 
                        x-model="search" 
                        placeholder="{{ __('بحث') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                        wire:model.debounce.500ms="search"
                    >
                </div>
                <div class="space-y-2">
                    <button 
                        @click="$wire.selectCategory(null)"
                        :class="tableId === null ? 'bg-primary text-white' : 'bg-gray-100 text-gray-700'"
                        class="w-full text-left px-4 py-2 rounded-lg hover:bg-primary hover:text-white transition"
                    >
                        {{ __('الكل') }}
                    </button>
                    <template x-for="category in categories">
                        <button 
                            @click="$wire.selectCategory(category.id)"
                            class="w-full text-left px-4 py-2 rounded-lg hover:bg-primary hover:text-white transition"
                        >
                            {{ $wire.isRTL() ? category.name_ar : category.name }}
                        </button>
                    </template>
                </div>
            </aside>

            <!-- POS Grid -->
            <main class="flex-1 p-6 overflow-y-auto">
                <!-- Items Grid -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                    <template x-for="item in items" :key="item.id">
                        <div 
                            @click="$wire.addToCart(item.id)"
                            class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition cursor-pointer border-2 hover:border-primary"
                            :style="'border-top-color: ' + (item.color || '#10b981')"
                        >
                            <div class="h-32 bg-gray-100 flex items-center justify-center">
                                <template x-if="item.image">
                                    <img :src="item.image" class="h-full w-full object-cover">
                                </template>
                                <template x-else>
                                    <span class="text-3xl">🍽️</span>
                                </template>
                            </div>
                            <div class="p-4">
                                <h3 class="font-bold text-lg text-gray-800 mb-1">
                                    {{ $wire.isRTL() ? item.name_ar : item.name }}
                                </h3>
                                <p class="text-primary font-bold text-xl">
                                    {{ item.price }} {{ __('ج.م') }}
                                </p>
                                <div class="flex items-center gap-2 mt-2">
                                    <span class="text-sm text-gray-500">
                                        {{ __('مخزون') }}: {{ item.stock_quantity }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </main>

            <!-- Cart Sidebar -->
            <aside class="w-96 bg-white shadow-lg p-4 flex flex-col">
                <div class="flex-1 overflow-y-auto">
                    <h2 class="text-xl font-bold mb-4">
                        {{ __('السلة') }}
                    </h2>
                    
                    <template x-if="cart.length === 0">
                        <div class="text-center text-gray-400 py-12">
                            {{ __('السلة فارغة') }}
                        </div>
                    </template>

                    <template x-for="(item, index) in cart" :key="index">
                        <div class="bg-gray-50 rounded-lg p-3 mb-2">
                            <div class="flex justify-between items-start mb-2">
                                <p class="font-semibold">
                                    {{ $wire.isRTL() ? item.name_ar : item.name }}
                                </p>
                                <button @click="$wire.removeFromCart(index)" class="text-red-500 hover:text-red-700">
                                    ×
                                </button>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 text-sm">
                                    {{ item.quantity }} × {{ item.price }}
                                </span>
                                <div class="flex gap-2">
                                    <button @click="$wire.updateCartQuantity(index, -1)" class="w-8 h-8 bg-white border border-gray-300 rounded hover:bg-red-50 transition">
                                        -
                                    </button>
                                    <button @click="$wire.updateCartQuantity(index, 1)" class="w-8 h-8 bg-white border border-gray-300 rounded hover:bg-green-50 transition">
                                        +
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Totals -->
                <div class="border-t pt-4 mt-4">
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">{{ __('المجموع الفرعي') }}</span>
                        <span class="font-semibold">{{ subtotal.toFixed(2) }} {{ __('ج.م') }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">{{ __('الضريبة') }}</span>
                        <span class="font-semibold">{{ tax.toFixed(2) }} {{ __('ج.م') }}</span>
                    </div>
                    <div class="flex justify-between text-xl font-bold mb-4">
                        <span>{{ __('الإجمالي') }}</span>
                        <span class="text-primary">{{ total.toFixed(2) }} {{ __('ج.م') }}</span>
                    </div>
                    <button 
                        @click="$wire.checkout"
                        :disabled="cart.length === 0"
                        class="w-full bg-primary text-white py-4 rounded-lg font-bold text-lg hover:bg-primary/90 disabled:opacity-50 disabled:cursor-not-allowed transition"
                    >
                        {{ __('دفع') }}
                    </button>
                    <button 
                        @click="$wire.clearCart"
                        class="w-full bg-gray-200 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-300 transition mt-2"
                    >
                        {{ __('مسح السلة') }}
                    </button>
                </div>
            </aside>
        </div>
    </div>

    <!-- Notifications -->
    <script>
        Livewire.on('notification', (event) => {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 ${event.type === 'success' ? 'bg-green-100 border-green-500' : 'bg-red-100 border-red-500'}`;
            notification.innerHTML = `
                <div class="flex items-center gap-3">
                    <span class="${event.type === 'success' ? 'text-green-700' : 'text-red-700'}">
                        ${event.type === 'success' ? '✓' : '⚠'}
                    </span>
                    <span class="font-semibold">${event.message}</span>
                </div>
            `;
            document.body.appendChild(notification);
            setTimeout(() => notification.remove(), 3000);
        });
    </script>
</body>
</html>
