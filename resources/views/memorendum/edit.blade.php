@extends('tyro-dashboard::layouts.admin')

@section('title', 'Memorendum')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Memorendum</span>
@endsection

@push('styles')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
    #memorendum-editor {
        min-height: 240px;
        background: var(--background);
    }

    #memorendum-editor .ql-editor {
        color: var(--foreground);
    }

    #memorendum-editor .ql-editor.ql-blank::before {
        color: var(--muted-foreground);
    }

    .dark #memorendum-editor .ql-toolbar.ql-snow,
    .dark #memorendum-editor .ql-container.ql-snow {
        border-color: var(--border);
    }

    .dark #memorendum-editor .ql-toolbar.ql-snow {
        background: color-mix(in srgb, var(--card), black 8%);
    }

    .dark #memorendum-editor .ql-container.ql-snow {
        background: var(--background);
    }

    .dark #memorendum-editor .ql-picker,
    .dark #memorendum-editor .ql-picker-label,
    .dark #memorendum-editor .ql-picker-options,
    .dark #memorendum-editor .ql-picker-item,
    .dark #memorendum-editor .ql-editor,
    .dark #memorendum-editor .ql-snow .ql-picker.ql-expanded .ql-picker-label {
        color: var(--foreground);
    }

    .dark #memorendum-editor .ql-snow .ql-stroke {
        stroke: var(--foreground);
    }

    .dark #memorendum-editor .ql-snow .ql-fill {
        fill: var(--foreground);
    }

    .dark #memorendum-editor .ql-snow .ql-picker-options {
        background: var(--card);
        border-color: var(--border);
    }

    .dark #memorendum-editor .ql-snow .ql-picker-item:hover,
    .dark #memorendum-editor .ql-snow .ql-picker-label:hover,
    .dark #memorendum-editor .ql-snow .ql-picker-item.ql-selected,
    .dark #memorendum-editor .ql-snow .ql-picker-label.ql-active,
    .dark #memorendum-editor .ql-snow .ql-picker-item.ql-selected,
    .dark #memorendum-editor .ql-snow .ql-picker-label:hover .ql-stroke,
    .dark #memorendum-editor .ql-snow button:hover .ql-stroke,
    .dark #memorendum-editor .ql-snow button.ql-active .ql-stroke {
        color: var(--primary);
        stroke: var(--primary);
    }

    .dark #memorendum-editor .ql-snow button:hover .ql-fill,
    .dark #memorendum-editor .ql-snow button.ql-active .ql-fill {
        fill: var(--primary);
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Memorendum</h1>
            <p class="page-description">Set the memorendum content that will be shown to app users.</p>
        </div>
    </div>
</div>

<div class="card">
    @if(empty($hasAppSettingsTable))
        <div class="card-body" style="border-bottom:1px solid var(--border);">
            <div style="padding:.875rem 1rem; border:1px solid #f5c2c7; background:#fff3cd; color:#664d03; border-radius:.5rem;">
                <strong>Setup required:</strong> app settings migration is not run yet, so memorendum cannot be saved.
            </div>
        </div>
    @endif

    <form action="{{ route('memorendum.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">
            <div class="form-group">
                <label for="memorendum-editor" class="form-label">Memorendum Content</label>
                <div id="memorendum-editor"></div>
                <textarea id="memorendum" name="memorendum" class="form-textarea @error('memorendum') is-invalid @enderror" style="display:none;">{{ old('memorendum', $memorendum) }}</textarea>
                <span class="form-hint">Use the rich text editor to format the memorendum for users.</span>
                @error('memorendum')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="card-footer" style="display:flex; gap:.75rem;">
            <button type="submit" class="btn btn-primary">Save Memorendum</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof window.Quill === 'undefined') {
            return;
        }

        var editorEl = document.getElementById('memorendum-editor');
        var textarea = document.getElementById('memorendum');

        if (!editorEl || !textarea) {
            return;
        }

        var quill = new window.Quill(editorEl, {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ header: [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    ['link', 'blockquote'],
                    ['clean'],
                ],
            },
        });

        if (textarea.value) {
            quill.root.innerHTML = textarea.value;
        }

        quill.on('text-change', function () {
            textarea.value = quill.root.innerHTML;
        });
    });
</script>
@endpush
