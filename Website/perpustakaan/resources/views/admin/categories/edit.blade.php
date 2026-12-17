@extends('layouts.admin')

@section('title', 'Edit Kategori | Perpustakaan')

@section('content')

<style>
    .category-page {
        padding: 28px;
    }

    .page-header {
        margin-bottom: 22px;
    }

    .page-title {
        margin: 0;
        color: #111827;
        font-size: 24px;
        font-weight: 700;
        letter-spacing: -0.4px;
    }

    .page-subtitle {
        margin: 6px 0 0;
        color: #94A3B8;
        font-size: 13px;
    }

    .form-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
    }

    .form-group {
        margin-bottom: 20px;
        padding: 28px 24px 10px 24px;

    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        color: #334155;
        font-size: 12px;
        font-weight: 600;
    }

    .required {
        color: #DC2626;
    }

    .form-control {
        width: 100%;
        box-sizing: border-box;
        padding: 11px 13px;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        outline: none;
        background: #FFFFFF;
        color: #111827;
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        transition: all .2s ease;
    }

    .form-control::placeholder {
        color: #94A3B8;
    }

    .form-control:focus {
        border-color: #818CF8;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, .08);
    }

    .form-error {
        margin-top: 6px;
        color: #DC2626;
        font-size: 11px;
    }

    .form-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding: 18px 24px;
        border-top: 1px solid #E2E8F0;
        background: #F8FAFC;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 15px;
        border: none;
        border-radius: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: all .2s ease;
    }

    .btn-cancel {
        border: 1px solid #CBD5E1;
        background: #FFFFFF;
        color: #475569;
    }

    .btn-cancel:hover {
        background: #E2E8F0;
        color: #334155;
    }

    .btn-save {
        background: #4F46E5;
        color: #FFFFFF;
    }

    .btn-save:hover {
        background: #4338CA;
        color: #FFFFFF;
        transform: translateY(-1px);
    }

    @media (max-width: 768px) {
        .category-page {
            padding: 16px;
        }

        .page-title {
            font-size: 21px;
        }

        .page-subtitle {
            font-size: 12px;
        }

        .form-card {
            padding: 20px;
            border-radius: 12px;
        }

        .form-actions {
            justify-content: stretch;
        }

        .form-actions .btn {
            flex: 1;
        }
    }
</style>

<div class="category-page">

    <div class="page-header">

        <h1 class="page-title">
            Edit Kategori
        </h1>

        <p class="page-subtitle">
            Perbarui informasi kategori buku
        </p>

    </div>

    <div class="form-card">

        <form
            action="{{ route('admin.categories.update', $category) }}"
            method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">

                <label
                    for="name"
                    class="form-label">
                    Nama Kategori
                    <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $category->name) }}"
                    placeholder="Contoh: Teknologi"
                    maxlength="255"
                    required
                    autofocus>

                @error('name')
                <div class="form-error">
                    {{ $message }}
                </div>
                @enderror

            </div>

            <div class="form-footer">

                <a
                    href="{{ route('admin.categories.index') }}"
                    class="btn btn-cancel">
                    Batal
                </a>

                <button
                    type="submit"
                    class="btn btn-save">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection