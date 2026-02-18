<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h1 class="text-3xl font-bold mb-8">Create New Listing</h1>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <form action="{{ route('listings.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Title -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Title</label>
                    <input type="text" name="title" class="w-full border p-2 rounded" required>
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Description</label>
                    <textarea name="description" rows="4" class="w-full border p-2 rounded" required></textarea>
                </div>

                <!-- Price -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Price (₦)</label>
                    <input type="number" step="0.01" name="price" class="w-full border p-2 rounded">
                </div>

                <!-- Type -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Type</label>
                    <select name="type" class="w-full border p-2 rounded">
                        <option value="sale">For Sale</option>
                        <option value="exchange">Exchange Only</option>
                        <option value="both">Both</option>
                    </select>
                </div>

                <!-- Category -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Category</label>
                    <select name="category" class="w-full border p-2 rounded">
                        <option value="Textbooks">Textbooks</option>
                        <option value="Electronics">Electronics</option>
                        <option value="Furniture">Furniture</option>
                        <option value="Clothing">Clothing</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                 <!-- Condition -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Condition</label>
                    <select name="condition" class="w-full border p-2 rounded">
                        <option value="new">New</option>
                        <option value="fairly_used">Fairly Used</option>
                        <option value="used">Used</option>
                    </select>
                </div>
                
                 <!-- Campus Location -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Campus Location/Meetup Point</label>
                    <input type="text" name="campus_location" class="w-full border p-2 rounded" required>
                </div>


                <!-- Image Upload -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Images</label>
                    <input type="file" name="images[]" multiple class="w-full border p-2 rounded">
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded">Post Listing</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
