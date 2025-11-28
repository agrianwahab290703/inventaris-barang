@extends('layouts.app')

@section('title', 'Edit Barang - Inventaris Peminjaman Barang')
@section('page-title', 'Edit Barang')

@push('styles')
<style>
.dynamic-fields-container {
    margin-top: 20px;
}
.field-row {
    display: flex;
    gap: 10px;
    margin-bottom: 10px;
    align-items: center;
}
.field-row input {
    flex: 1;
}
.field-row button {
    flex-shrink: 0;
}
.add-field-btn, .remove-field-btn {
    margin-top: 10px;
}
.date-picker-group {
    display: flex;
    gap: 10px;
    align-items: center;
}
.date-picker-group select {
    flex: 1;
}
.custom-checkbox {
    margin-top: 5px;
}
.brand-management {
    margin-top: 20px;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
}
.brand-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px 0;
    border-bottom: 1px solid #eee;
}
.brand-item:last-child {
    border-bottom: none;
}
.brand-item button {
    margin-left: 10px;
}
</style>
@endpush

@section('content')
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-edit"></i> Edit Barang</h2>
        <a href="{{ route('items.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('items.update', $item) }}" method="POST" enctype="multipart/form-data" id="item-form">
        @csrf
        @method('PUT')
        
        <div class="form-row">
            <div class="form-group">
                <label for="code">Kode Barang <span style="color: red;">*</span></label>
                <input type="text" name="code" id="code" class="form-control" value="{{ old('code', $item->code) }}" required>
                @error('code')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="nup">NUP (Nomor Urut Pencatatan)</label>
                <input type="text" name="nup" id="nup" class="form-control" value="{{ old('nup', $item->nup) }}">
                @error('nup')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="name">Nama Barang <span style="color: red;">*</span></label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $item->name) }}" required>
                @error('name')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="jenis_bmn">Jenis BMN</label>
                <select name="jenis_bmn" id="jenis_bmn" class="form-control">
                    <option value="">Pilih Jenis BMN</option>
                    <option value="TANAH" {{ old('jenis_bmn', $item->jenis_bmn) == 'TANAH' ? 'selected' : '' }}>TANAH</option>
                    <option value="ALAT ANGKUTAN BERMOTOR" {{ old('jenis_bmn', $item->jenis_bmn) == 'ALAT ANGKUTAN BERMOTOR' ? 'selected' : '' }}>ALAT ANGKUTAN BERMOTOR</option>
                    <option value="MESIN PERALATAN NON TIK" {{ old('jenis_bmn', $item->jenis_bmn) == 'MESIN PERALATAN NON TIK' ? 'selected' : '' }}>MESIN PERALATAN NON TIK</option>
                    <option value="ASET TETAP LAINNYA" {{ old('jenis_bmn', $item->jenis_bmn) == 'ASET TETAP LAINNYA' ? 'selected' : '' }}>ASET TETAP LAINNYA</option>
                    <option value="ASET TAK BERWUJUD" {{ old('jenis_bmn', $item->jenis_bmn) == 'ASET TAK BERWUJUD' ? 'selected' : '' }}>ASET TAK BERWUJUD</option>
                </select>
                @error('jenis_bmn')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="merek">Merek</label>
                <select name="merek" id="merek" class="form-control">
                    <option value="">Pilih Merek</option>
                </select>
                <button type="button" id="add-new-brand" class="btn btn-sm btn-info" style="margin-top: 5px;">
                    <i class="fas fa-plus"></i> Tambah Merek Baru
                </button>
                @error('merek')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="category_id">Kategori <span style="color: red;">*</span></label>
                <select name="category_id" id="category_id" class="form-control" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="quantity">Jumlah <span style="color: red;">*</span></label>
                <input type="number" name="quantity" id="quantity" class="form-control" value="{{ old('quantity', $item->quantity) }}" min="0" required>
                @error('quantity')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="condition">Kondisi <span style="color: red;">*</span></label>
                <select name="condition" id="condition" class="form-control" required>
                    <option value="baik" {{ old('condition', $item->condition) == 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak ringan" {{ old('condition', $item->condition) == 'rusak ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                    <option value="rusak berat" {{ old('condition', $item->condition) == 'rusak berat' ? 'selected' : '' }}>Rusak Berat</option>
                </select>
                @error('condition')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="location">Lokasi</label>
                <input type="text" name="location" id="location" class="form-control" value="{{ old('location', $item->location) }}">
                @error('location')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="tanggal_akuisisi">Tanggal Akuisisi</label>
                <input type="date" name="tanggal_akuisisi" id="tanggal_akuisisi" class="form-control" value="{{ old('tanggal_akuisisi', $item->tanggal_akuisisi) }}">
                @error('tanggal_akuisisi')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea name="description" id="description" class="form-control">{{ old('description', $item->description) }}</textarea>
            @error('description')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="image">Gambar Barang</label>
            @if($item->image)
                <div style="margin-bottom: 1rem;">
                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" style="max-width: 200px; border-radius: 8px;">
                </div>
            @endif
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
            @error('image')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('items.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>

<!-- Brand Management Modal -->
<div class="modal fade" id="brandModal" tabindex="-1" aria-labelledby="brandModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="brandModalLabel">
                    <i class="fas fa-tags"></i> Kelola Merek Barang
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="fas fa-plus"></i> Tambah Merek Baru</h6>
                        <div class="form-group">
                            <label for="brand_name">Nama Merek</label>
                            <input type="text" id="brand_name" class="form-control" placeholder="Contoh: Asus, Canon, Nike">
                        </div>
                        <div class="form-group">
                            <label for="brand_item_type">Jenis Barang (opsional)</label>
                            <select id="brand_item_type" class="form-control">
                                <option value="">Semua Jenis Barang</option>
                                <option value="Elektronik">Elektronik</option>
                                <option value="Laptop">Laptop</option>
                                <option value="Proyektor">Proyektor</option>
                                <option value="Multimedia">Multimedia</option>
                                <option value="Kamera">Kamera</option>
                                <option value="Microphone">Microphone</option>
                                <option value="Olahraga">Olahraga</option>
                                <option value="Laboratorium">Laboratorium</option>
                                <option value="Mikroskop">Mikroskop</option>
                                <option value="Alat Tulis">Alat Tulis</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" id="brand_is_active" class="form-check-input" checked>
                                <label class="form-check-label" for="brand_is_active">
                                    Aktif
                                </label>
                            </div>
                        </div>
                        <button type="button" id="save-brand" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Merek
                        </button>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="fas fa-list"></i> Daftar Merek</h6>
                        <div id="brands-list" class="brand-list">
                            <!-- Brands will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Load brands on page load
    loadBrands();
    
    // Load brands based on category and name changes
    $('#category_id, #name').on('change', function() {
        loadBrands();
    });
    
    // Brand management
    $('#add-new-brand').on('click', function() {
        $('#brandModal').modal('show');
    });
    
    // Save new brand
    $('#save-brand').on('click', function() {
        var brandName = $('#brand_name').val();
        var itemType = $('#brand_item_type').val();
        var isActive = $('#brand_is_active').is(':checked');
        
        if (!brandName) {
            alert('Nama merek harus diisi!');
            return;
        }
        
        $.ajax({
            url: '{{ route("brands.store") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                name: brandName,
                item_type: itemType,
                is_active: isActive
            },
            success: function(response) {
                $('#brand_name').val('');
                loadBrands();
                loadBrandsList();
                alert('Merek berhasil ditambahkan!');
            },
            error: function(xhr) {
                alert('Gagal menambahkan merek: ' + xhr.responseJSON.message);
            }
        });
    });
    
    // Load brands for select dropdown
    function loadBrands() {
        var categoryName = $('#category_id option:selected').text();
        var itemName = $('#name').val();
        var itemType = categoryName;
        
        // Use item name if category is not selected but item name contains keywords
        if (!categoryName && itemName) {
            if (itemName.toLowerCase().includes('laptop')) {
                itemType = 'Laptop';
            } else if (itemName.toLowerCase().includes('kamera')) {
                itemType = 'Kamera';
            } else if (itemName.toLowerCase().includes('mikroskop')) {
                itemType = 'Mikroskop';
            }
        }
        
        $.ajax({
            url: '{{ route("brands.by-item-type") }}',
            method: 'GET',
            data: {
                item_type: itemType
            },
            success: function(response) {
                var $select = $('#merek');
                $select.empty();
                $select.append('<option value="">Pilih Merek</option>');
                
                response.data.forEach(function(brand) {
                    var selected = brand.name === '{{ old('merek', $item->merek) }}' ? 'selected' : '';
                    $select.append('<option value="' + brand.name + '" ' + selected + '>' + brand.name + '</option>');
                });
            }
        });
    }
    
    // Load brands list for management
    function loadBrandsList() {
        $.ajax({
            url: '{{ route("brands.index") }}',
            method: 'GET',
            success: function(response) {
                var $list = $('#brands-list');
                $list.empty();
                
                response.data.forEach(function(brand) {
                    var activeStatus = brand.is_active ? 
                        '<span class="badge bg-success">Aktif</span>' : 
                        '<span class="badge bg-secondary">Tidak Aktif</span>';
                    
                    var deleteBtn = '<button class="btn btn-sm btn-danger" onclick="deleteBrand(' + brand.id + ')"><i class="fas fa-trash"></i></button>';
                    
                    $list.append(`
                        <div class="brand-item">
                            <div>
                                <strong>${brand.name}</strong>
                                ${brand.item_type ? '<br><small class="text-muted">Jenis: ' + brand.item_type + '</small>' : ''}
                            </div>
                            <div>
                                ${activeStatus}
                                ${deleteBtn}
                            </div>
                        </div>
                    `);
                });
            }
        });
    }
    
    // Delete brand
    window.deleteBrand = function(brandId) {
        if (confirm('Apakah Anda yakin ingin menghapus merek ini?')) {
            $.ajax({
                url: '{{ route("brands.destroy", ":brand") }}'.replace(':brand', brandId),
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function() {
                    loadBrands();
                    loadBrandsList();
                    alert('Merek berhasil dihapus!');
                },
                error: function() {
                    alert('Gagal menghapus merek!');
                }
            });
        }
    };
});
</script>
@endpush

@endsection
