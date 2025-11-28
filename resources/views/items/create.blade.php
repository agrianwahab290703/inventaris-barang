@extends('layouts.app')

@section('title', 'Tambah Barang - Inventaris Peminjaman Barang')
@section('page-title', 'Tambah Barang')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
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
.autocomplete-suggestions {
    position: absolute;
    border: 1px solid #ddd;
    background: white;
    max-height: 200px;
    overflow-y: auto;
    width: 100%;
    z-index: 1000;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}
.autocomplete-suggestion {
    padding: 10px;
    cursor: pointer;
    border-bottom: 1px solid #eee;
}
.autocomplete-suggestion:hover {
    background: #f0f0f0;
}
.form-group-autocomplete {
    position: relative;
}
.autosave-indicator {
    position: fixed;
    top: 80px;
    right: 20px;
    padding: 10px 20px;
    background: #28a745;
    color: white;
    border-radius: 4px;
    display: none;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}
.select2-container {
    width: 100% !important;
}
</style>
@endpush

@section('content')
<div id="autosave-indicator" class="autosave-indicator">
    <i class="fas fa-check"></i> Data tersimpan otomatis
</div>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-plus"></i> Tambah Barang Baru</h2>
        <a href="{{ route('items.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data" id="item-form">
        @csrf
        
        <div class="form-row">
            <div class="form-group">
                <label for="code">Kode Barang <span style="color: red;">*</span></label>
                <input type="text" name="code" id="code" class="form-control" value="{{ old('code') }}" required>
                @error('code')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="nup">NUP (Nomor Urut Pencatatan)</label>
                <input type="text" name="nup" id="nup" class="form-control" value="{{ old('nup') }}">
                @error('nup')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group form-group-autocomplete">
                <label for="name">Nama Barang <span style="color: red;">*</span></label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required autocomplete="off">
                <div id="name-suggestions" class="autocomplete-suggestions"></div>
                @error('name')
                    <span class="error-text">{{ $message }}</span>
                @enderror
                <small class="form-text text-muted">Ketik untuk mencari dari database atau tambah nama baru</small>
            </div>

            <div class="form-group">
                <label for="jenis_bmn">Jenis BMN</label>
                <select name="jenis_bmn" id="jenis_bmn" class="form-control select2">
                    <option value="">Pilih Jenis BMN</option>
                    <option value="TANAH" {{ old('jenis_bmn') == 'TANAH' ? 'selected' : '' }}>TANAH</option>
                    <option value="ALAT ANGKUTAN BERMOTOR" {{ old('jenis_bmn') == 'ALAT ANGKUTAN BERMOTOR' ? 'selected' : '' }}>ALAT ANGKUTAN BERMOTOR</option>
                    <option value="MESIN PERALATAN NON TIK" {{ old('jenis_bmn') == 'MESIN PERALATAN NON TIK' ? 'selected' : '' }}>MESIN PERALATAN NON TIK</option>
                    <option value="ASET TETAP LAINNYA" {{ old('jenis_bmn') == 'ASET TETAP LAINNYA' ? 'selected' : '' }}>ASET TETAP LAINNYA</option>
                    <option value="ASET TAK BERWUJUD" {{ old('jenis_bmn') == 'ASET TAK BERWUJUD' ? 'selected' : '' }}>ASET TAK BERWUJUD</option>
                </select>
                @error('jenis_bmn')
                    <span class="error-text">{{ $message }}</span>
                @enderror
                <small class="form-text text-muted">Dapat dicari dengan mengetik</small>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="merek">Merek</label>
                <select name="merek" id="merek" class="form-control select2">
                    <option value="">Pilih Merek</option>
                </select>
                <button type="button" id="add-new-brand" class="btn btn-sm btn-info" style="margin-top: 5px;">
                    <i class="fas fa-plus"></i> Tambah Merek Baru
                </button>
                @error('merek')
                    <span class="error-text">{{ $message }}</span>
                @enderror
                <small class="form-text text-muted">Merek akan menyesuaikan dengan nama barang yang dipilih</small>
            </div>

            <div class="form-group">
                <label for="category_id">Kategori <span style="color: red;">*</span></label>
                <select name="category_id" id="category_id" class="form-control select2" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                <input type="number" name="quantity" id="quantity" class="form-control" value="{{ old('quantity', 0) }}" min="0" required>
                @error('quantity')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="condition">Kondisi <span style="color: red;">*</span></label>
                <select name="condition" id="condition" class="form-control" required>
                    <option value="baik" {{ old('condition') == 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak ringan" {{ old('condition') == 'rusak ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                    <option value="rusak berat" {{ old('condition') == 'rusak berat' ? 'selected' : '' }}>Rusak Berat</option>
                </select>
                @error('condition')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="location">Lokasi</label>
                <input type="text" name="location" id="location" class="form-control" value="{{ old('location') }}">
                @error('location')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="tanggal_akuisisi">Tanggal Akuisisi</label>
                <input type="date" name="tanggal_akuisisi" id="tanggal_akuisisi" class="form-control" value="{{ old('tanggal_akuisisi') }}">
                @error('tanggal_akuisisi')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
            @error('description')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="image">Gambar Barang</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
            @error('image')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2 for dropdowns
    $('.select2').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: function() {
            return $(this).data('placeholder') || 'Pilih...';
        },
        allowClear: true
    });

    // Autocomplete for item name
    let autocompleteTimeout;
    const knownItems = [
        'Tanah Bangunan Kantor Pemerintah', 'Kendaraan Dinas Bermotor Perorangan Lainnya',
        'Mini Bus ( Penumpang 14 Orang Kebawah )', 'Sepeda Motor', 'Mobil Unit Produksi Film',
        'Kursi Roda', 'Lemari Besi/Metal', 'Lemari Kayu', 'Rak Besi', 'Rak Kayu',
        'Filing Cabinet Besi', 'Brandkas', 'Buffet', 'Tabung Pemadam Api',
        'CCTV - Camera Control Television System', 'White Board', 'Peta',
        'Alat Penghancur Kertas', 'Mesin Absensi', 'Overhead Projector',
        'Focusing Screen/Layar LCD Projector', 'Perkakas Kantor Lainnya',
        'Meja Kerja Kayu', 'Kursi Besi/Metal', 'Meja Rapat', 'Meja Komputer',
        'Meja Resepsionis', 'Sofa', 'Jam Mekanis', 'Mesin Penghisap Debu/Vacuum Cleaner',
        'Lemari Es', 'A.C. Split', 'Kipas Angin', 'Televisi', 'Loudspeaker',
        'Wireless', 'Mic Conference', 'Dispenser', 'Mimbar/Podium', 'Karpet',
        'Audio Mixing Console', 'Microphone/Wireless MIC', 'Microphone/Boom Stand',
        'Power Amplifier', 'Digital LED Running Text', 'Lensa Kamera', 'Head Set',
        'Camera Digital', 'Telephone (PABX)', 'P.C Unit', 'Lap Top', 'Note Book',
        'Net Book', 'Tablet PC', 'Hard Disk', 'Printer (Peralatan Personal Komputer)',
        'Scanner (Peralatan Personal Komputer)', 'Hub', 'Lukisan Cat Minyak', 'Software Komputer'
    ];

    $('#name').on('input', function() {
        const value = $(this).val().toLowerCase();
        const $suggestions = $('#name-suggestions');
        
        clearTimeout(autocompleteTimeout);
        
        if (value.length < 2) {
            $suggestions.empty().hide();
            return;
        }
        
        autocompleteTimeout = setTimeout(function() {
            const matches = knownItems.filter(item => 
                item.toLowerCase().includes(value)
            ).slice(0, 10);
            
            if (matches.length > 0) {
                $suggestions.empty().show();
                matches.forEach(function(match) {
                    $suggestions.append(
                        $('<div class="autocomplete-suggestion"></div>')
                            .text(match)
                            .on('click', function() {
                                $('#name').val(match);
                                $suggestions.empty().hide();
                                loadBrands(); // Load brands when name is selected
                            })
                    );
                });
            } else {
                $suggestions.empty().hide();
            }
        }, 300);
    });

    // Hide suggestions when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.form-group-autocomplete').length) {
            $('#name-suggestions').empty().hide();
        }
    });

    // Auto-generate NUP if needed
    $('#nup').on('blur', function() {
        if (!$(this).val()) {
            const currentYear = new Date().getFullYear();
            const randomNum = Math.floor(Math.random() * 10000).toString().padStart(4, '0');
            $(this).val(`NUP-${currentYear}-${randomNum}`);
        }
    });

    // Load brands on page load
    loadBrands();
    
    // Load brands based on category and name changes
    $('#category_id, #name').on('change', function() {
        loadBrands();
    });
    
    // Brand management
    $('#add-new-brand').on('click', function() {
        $('#brandModal').modal('show');
        loadBrandsList();
    });
    
    // Save new brand
    $('#save-brand').on('click', function() {
        var brandName = $('#brand_name').val();
        var itemType = $('#brand_item_type').val() || $('#name').val();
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
                showAutosaveIndicator();
                alert('Merek berhasil ditambahkan!');
            },
            error: function(xhr) {
                alert('Gagal menambahkan merek: ' + (xhr.responseJSON?.message || 'Error tidak diketahui'));
            }
        });
    });
    
    // Load brands for select dropdown
    function loadBrands() {
        var categoryName = $('#category_id option:selected').text();
        var itemName = $('#name').val();
        var itemType = itemName || categoryName;
        
        // Use item name if category is not selected but item name contains keywords
        if (itemName) {
            itemType = itemName;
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
                
                if (response.data && response.data.length > 0) {
                    response.data.forEach(function(brand) {
                        var selected = brand.name === '{{ old('merek') }}' ? 'selected' : '';
                        $select.append('<option value="' + brand.name + '" ' + selected + '>' + brand.name + '</option>');
                    });
                }
                
                // Reinitialize Select2 after updating options
                $select.select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: 'Pilih Merek',
                    allowClear: true
                });
            },
            error: function(xhr) {
                console.error('Failed to load brands:', xhr);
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
                
                if (!response.data || response.data.length === 0) {
                    $list.append('<p class="text-muted">Belum ada merek</p>');
                    return;
                }
                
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
            },
            error: function(xhr) {
                console.error('Failed to load brands list:', xhr);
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
                    showAutosaveIndicator();
                    alert('Merek berhasil dihapus!');
                },
                error: function(xhr) {
                    alert('Gagal menghapus merek!');
                }
            });
        }
    };

    // Show autosave indicator
    function showAutosaveIndicator() {
        $('#autosave-indicator').fadeIn(300).delay(2000).fadeOut(300);
    }

    // Form validation enhancement
    $('#item-form').on('submit', function(e) {
        let isValid = true;
        const requiredFields = ['code', 'name', 'category_id', 'quantity', 'condition'];
        
        requiredFields.forEach(function(field) {
            const $field = $('[name="' + field + '"]');
            if (!$field.val()) {
                isValid = false;
                $field.addClass('is-invalid');
            } else {
                $field.removeClass('is-invalid');
            }
        });

        if (!isValid) {
            e.preventDefault();
            alert('Mohon lengkapi semua field yang wajib diisi (bertanda *)');
            return false;
        }
    });

    // Remove invalid class on input
    $('input, select, textarea').on('change input', function() {
        $(this).removeClass('is-invalid');
    });
});
</script>
@endpush

@endsection
