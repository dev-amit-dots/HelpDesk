<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-3xl tracking-tight bg-gradient-to-r from-slate-100 via-slate-300 to-indigo-200 bg-clip-text text-transparent">
                {{ __('Ticket Categories') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12" x-data="{ 
        editMode: false, 
        actionUrl: '{{ route('categories.store') }}',
        catName: '',
        catDesc: '',
        catActive: '1',
        catId: '',
        openModal(mode, category = null) {
            this.editMode = mode === 'edit';
            if (this.editMode && category) {
                this.actionUrl = '/categories/' + category.id;
                this.catName = category.name;
                this.catDesc = category.description || '';
                this.catActive = category.is_active.toString();
                this.catId = category.id;
            } else {
                this.actionUrl = '{{ route('categories.store') }}';
                this.catName = '';
                this.catDesc = '';
                this.catActive = '1';
                this.catId = '';
            }
            $dispatch('open-category-modal');
        }
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="flex justify-end">
                <button @click="openModal('create')" class="inline-flex items-center px-4 py-2.5 bg-indigo-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 shadow-lg shadow-indigo-650/30 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add Category
                </button>
            </div>

            <!-- Table Card -->
            <div class="bg-slate-900/60 backdrop-blur-md overflow-hidden shadow-xl sm:rounded-2xl border border-slate-800">
                <div class="p-6">
                    @if($categories->isEmpty())
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-slate-650" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                            </svg>
                            <h3 class="mt-2 text-sm font-semibold text-slate-300">No categories found</h3>
                            <p class="mt-1 text-sm text-slate-500">Get started by creating a new ticket category.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-850">
                                <thead class="bg-slate-950/20">
                                    <tr>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Name</th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Slug</th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Description</th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Status</th>
                                        <th class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase tracking-widest">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-850">
                                    @foreach($categories as $category)
                                        <tr class="hover:bg-slate-800/10 transition">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-200">{{ $category->name }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400 font-mono text-xs">{{ $category->slug }}</td>
                                            <td class="px-6 py-4 text-sm text-slate-400 max-w-xs truncate">{{ $category->description ?? 'No description' }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                @if($category->is_active)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-bold bg-green-500/10 text-green-400 border border-green-500/20">Active</span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20">Inactive</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-semibold space-x-2">
                                                <button @click="openModal('edit', {{ json_encode($category) }})" class="text-indigo-400 hover:text-indigo-300 transition">Edit</button>
                                                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" onclick="return confirm('Are you sure you want to delete this category?')" class="text-rose-400 hover:text-rose-350 transition">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Add/Edit Category Modal -->
        <x-modal name="open-category-modal" focusable>
            <form :action="actionUrl" method="POST" class="p-6 bg-slate-900 border border-slate-800 rounded-2xl">
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <h2 class="text-lg font-bold text-slate-100 border-b border-slate-850 pb-3" x-text="editMode ? 'Edit Category' : 'Create Category'"></h2>

                <div class="mt-6 space-y-4">
                    <div>
                        <x-input-label for="name" value="Category Name" class="text-slate-450 font-bold uppercase tracking-widest text-xs" />
                        <input id="name" name="name" type="text" class="mt-1.5 block w-full rounded-xl border-slate-800 bg-slate-950/60 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500 text-sm" x-model="catName" required />
                    </div>

                    <div>
                        <x-input-label for="description" value="Description" class="text-slate-450 font-bold uppercase tracking-widest text-xs" />
                        <textarea id="description" name="description" class="mt-1.5 block w-full rounded-xl border-slate-800 bg-slate-950/60 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500 text-sm" rows="3" x-model="catDesc"></textarea>
                    </div>

                    <div>
                        <x-input-label for="is_active" value="Status" class="text-slate-450 font-bold uppercase tracking-widest text-xs" />
                        <select id="is_active" name="is_active" class="mt-1.5 block w-full rounded-xl border-slate-800 bg-slate-950/60 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500 text-sm" x-model="catActive">
                            <option value="1" class="bg-slate-900">Active</option>
                            <option value="0" class="bg-slate-900">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <x-secondary-button x-on:click="$dispatch('close')" class="rounded-xl bg-slate-800 border-slate-700 hover:bg-slate-700 text-slate-205">
                        {{ __('Cancel') }}
                    </x-secondary-button>

                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 shadow-lg shadow-indigo-650/30 transition">
                        {{ __('Save') }}
                    </button>
                </div>
            </form>
        </x-modal>
    </div>
</x-app-layout>
