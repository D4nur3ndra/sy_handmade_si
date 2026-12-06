@extends('layouts.admin')

@section('title', 'Manajemen Kategori - Admin')
@section('header_title', 'Kelola Kategori Produk & Snack')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8" x-data="{ editing: false, editId: null, editName: '', editType: 'handmade', editDesc: '', editUrl: '' }">
    <!-- Add / Edit Category Form (4 cols) -->
    <div class="lg:col-span-4">
        <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-xs sticky top-28">
            <h3 class="font-heading font-bold text-base text-brand-navy mb-4 flex items-center gap-2">
                <i data-lucide="tag" class="w-4 h-4 text-brand-ocean"></i>
                <span x-text="editing ? 'Edit Kategori' : 'Tambah Kategori Baru'"></span>
            </h3>

            <!-- Form Create -->
            <form x-show="!editing" action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-brand-navy mb-1">
                        Nama Kategori <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" required placeholder="Contoh: Tas Rajut Mini"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-xs outline-none focus:border-brand-ocean">
                </div>

                <div>
                    <label class="block text-xs font-bold text-brand-navy mb-1">
                        Jenis Kategori <span class="text-rose-500">*</span>
                    </label>
                    <select name="type" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-xs outline-none bg-white">
                        <option value="handmade">Kerajinan Handmade Rajut</option>
                        <option value="snack">Snack Catering</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-brand-navy mb-1">Deskripsi Singkat</label>
                    <textarea name="description" rows="3" placeholder="Penjelasan isi kategori..."
                              class="w-full px-3.5 py-2 rounded-xl border border-brand-border text-xs outline-none focus:border-brand-ocean"></textarea>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-brand-ocean hover:bg-brand-navy text-white font-bold text-xs shadow-xs transition-all flex items-center justify-center gap-2">
                    <i data-lucide="plus" class="w-4 h-4"></i> Tambah Kategori
                </button>
            </form>

            <!-- Form Edit -->
            <form x-show="editing" x-cloak :action="editUrl" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-brand-navy mb-1">
                        Nama Kategori <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" x-model="editName" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-xs outline-none focus:border-brand-ocean">
                </div>

                <div>
                    <label class="block text-xs font-bold text-brand-navy mb-1">
                        Jenis Kategori <span class="text-rose-500">*</span>
                    </label>
                    <select name="type" x-model="editType" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-xs outline-none bg-white">
                        <option value="handmade">Kerajinan Handmade Rajut</option>
                        <option value="snack">Snack Catering</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-brand-navy mb-1">Deskripsi Singkat</label>
                    <textarea name="description" x-model="editDesc" rows="3"
                              class="w-full px-3.5 py-2 rounded-xl border border-brand-border text-xs outline-none focus:border-brand-ocean"></textarea>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" @click="editing = false" class="flex-1 py-2 rounded-xl border border-brand-border text-xs font-bold text-brand-secondary hover:bg-brand-iceblue">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 py-2 rounded-xl bg-brand-navy hover:bg-brand-ocean text-white font-bold text-xs transition-all">
                        Simpan Edit
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Category List Table (8 cols) -->
    <div class="lg:col-span-8 bg-white rounded-3xl border border-brand-border overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-brand-iceblue/50 border-b border-brand-border text-brand-navy font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-4">Nama Kategori</th>
                        <th class="py-3 px-4">Jenis</th>
                        <th class="py-3 px-4">Total Item Terhubung</th>
                        <th class="py-3 px-4">Deskripsi</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($categories as $cat)
                        <tr class="hover:bg-brand-bg/60 transition-colors">
                            <td class="py-3 px-4 font-bold text-brand-navy">
                                <span class="block">{{ $cat->name }}</span>
                                <span class="text-[10px] text-gray-400 font-normal">Slug: {{ $cat->slug }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $cat->type === 'snack' ? 'bg-amber-100 text-amber-800' : 'bg-brand-iceblue text-brand-ocean' }}">
                                    {{ $cat->type === 'snack' ? 'Snack Catering' : 'Handmade Rajut' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-bold text-brand-navy">
                                {{ $cat->type === 'snack' ? $cat->snacks_count : $cat->products_count }} item
                            </td>
                            <td class="py-3 px-4 text-brand-secondary max-w-xs truncate">
                                {{ $cat->description ?: '-' }}
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button type="button"
                                            @click="editing = true; editId = {{ $cat->id }}; editName = '{{ addslashes($cat->name) }}'; editType = '{{ $cat->type }}'; editDesc = '{{ addslashes($cat->description ?? '') }}'; editUrl = '{{ route('admin.categories.update', $cat->id) }}'"
                                            class="p-1.5 rounded-lg text-brand-ocean hover:bg-brand-iceblue" title="Edit">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </button>
                                    <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-rose-500 hover:bg-rose-50" title="Hapus">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-400">Belum ada kategori yang dibuat</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $categories->links() }}
        </div>
    </div>
</div>
@endsection

