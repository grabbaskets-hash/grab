<x-app-layout>
    <div class="max-w-xl mx-auto py-8">
        <h2 class="text-2xl font-bold mb-6">Edit Product</h2>
        <form method="POST" action="{{ route('seller.updateProduct', $product) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <x-input-label for="name" :value="__('Product Name')" />
                <x-text-input id="name" name="name" type="text" class="block w-full mt-1" required value="{{ old('name', $product->name) }}" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
            <div class="mb-4">
                <x-input-label for="category_id" :value="__('Category')" />
                <select id="category_id" name="category_id" class="block w-full mt-1" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
            </div>
            <div class="mb-4">
                <x-input-label for="subcategory_id" :value="__('Subcategory')" />
                <select id="subcategory_id" name="subcategory_id" class="block w-full mt-1" required>
                    <option value="">Select Subcategory</option>
                    @foreach($subcategories as $subcategory)
                        <option value="{{ $subcategory->id }}" data-category-id="{{ $subcategory->category_id }}" {{ old('subcategory_id', $product->subcategory_id) == $subcategory->id ? 'selected' : '' }}>
                            {{ $subcategory->name }}
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('subcategory_id')" class="mt-2" />
            </div>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const categorySelect = document.getElementById('category_id');
                    const subcategorySelect = document.getElementById('subcategory_id');

                    function filterSubcategories(catId) {
                        let hasAny = false;
                        for (let i = 0; i < subcategorySelect.options.length; i++) {
                            const opt = subcategorySelect.options[i];
                            if (!opt.dataset || !('categoryId' in opt.dataset)) { continue; }
                            const match = String(opt.dataset.categoryId) === String(catId);
                            opt.hidden = !match;
                            opt.disabled = !match;
                            if (match) { hasAny = true; }
                        }
                        subcategorySelect.disabled = !catId || !hasAny;
                        const selected = subcategorySelect.selectedOptions[0];
                        if (!catId || !selected || selected.disabled) {
                            subcategorySelect.selectedIndex = 0;
                        }
                    }

                    categorySelect.addEventListener('change', function () {
                        filterSubcategories(this.value);
                    });

                    filterSubcategories(categorySelect.value);
                });
            </script>
            <div class="mb-4">
                <x-input-label for="description" :value="__('Description')" />
                <textarea id="description" name="description" class="block w-full mt-1" required>{{ old('description', $product->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>
            <div class="mb-4">
                <x-input-label for="price" :value="__('Price')" />
                <x-text-input id="price" name="price" type="number" step="0.01" class="block w-full mt-1" required value="{{ old('price', $product->price) }}" />
                <x-input-error :messages="$errors->get('price')" class="mt-2" />
            </div>
            <div class="mb-4">
                <x-input-label for="discount" :value="__('Discount (%)')" />
                <x-text-input id="discount" name="discount" type="number" step="0.01" class="block w-full mt-1" value="{{ old('discount', $product->discount) }}" />
                <x-input-error :messages="$errors->get('discount')" class="mt-2" />
            </div>
            <div class="mb-4">
                <x-input-label for="delivery_charge" :value="__('Delivery Charge')" />
                <x-text-input id="delivery_charge" name="delivery_charge" type="number" step="0.01" class="block w-full mt-1" value="{{ old('delivery_charge', $product->delivery_charge) }}" />
                <x-input-error :messages="$errors->get('delivery_charge')" class="mt-2" />
            </div>
            <div class="mb-4">
                <x-input-label for="image" :value="__('Product Image')" />
                <input id="image" name="image" type="file" class="block w-full mt-1" accept="image/*" />
                <x-input-error :messages="$errors->get('image')" class="mt-2" />
                @if($product->image)
                    <div class="mt-2">
                        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" style="max-height: 120px;">
                    </div>
                @endif
            </div>
            <x-primary-button class="w-full">Update Product</x-primary-button>
        </form>
    </div>
</x-app-layout>
