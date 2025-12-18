<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                    @if(Auth::user() && Auth::user()->role === 'seller')
                        <a href="{{ route('seller.createCategorySubcategory') }}" class="btn btn-warning mt-4">Add Category & Subcategory</a>
                        <a href="{{ route('seller.addMultipleSubcategories') }}" class="btn btn-info mt-4 ms-2">Add Multiple Subcategories</a>
                        <a href="{{ route('seller.createProduct') }}" class="btn btn-outline-primary mt-4 ms-2">Add Product</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
